<?php

namespace App\Http\Controllers;

use App\Models\BankSoalKuis;
use App\Models\DetailJawabanKuis;
use App\Models\HasilRefleksi;
use App\Models\PengaturanKuisKelas;
use App\Models\Pengguna;
use App\Models\ProgresBelajar;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use App\Services\ProgresBelajarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class KuisController extends Controller
{
    public function __construct(protected ProgresBelajarService $progresService)
    {
    }

    public static function kunciSesiCache(int $userId, int $subbabId): string
    {
        return 'cbt_sesi_u' . $userId . '_s' . $subbabId;
    }

    /**
     * Memulai atau mengambil sesi timer CBT yang terkunci di sisi server.
     */
    public function mulaiSesiKuis(Subbab $subbab): JsonResponse
    {
        if (!in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true)) {
            return response()->json(['pesan' => 'Subbab ini bukan merupakan halaman ujian.'], 400);
        }

        $mahasiswa = auth()->user();

        if (!$mahasiswa->kelas_id) {
            return response()->json(['pesan' => 'Anda harus bergabung ke kelas terlebih dahulu.'], 403);
        }

        $sudahLulus = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
            ->where('subbab_id', $subbab->id)
            ->where('status_lulus', true)
            ->exists();

        if ($sudahLulus) {
            return response()->json(['pesan' => 'Anda sudah lulus pada evaluasi ini.'], 403);
        }

        $pengaturanUjian = PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbab);
        $durasiDetik = max(60, ((int) $pengaturanUjian['alokasi_waktu']) * 60);

        $cacheKey = self::kunciSesiCache($mahasiswa->id, $subbab->id);
        $sesi = Cache::get($cacheKey);
        $sekarang = now()->timestamp;

        if (is_array($sesi) && isset($sesi['selesai_timestamp']) && (int) $sesi['selesai_timestamp'] > $sekarang) {
            $sisaDetik = min($durasiDetik, max(1, (int) $sesi['selesai_timestamp'] - $sekarang));

            return response()->json([
                'status' => 'lanjut',
                'sisa_detik' => $sisaDetik,
                'mulai_timestamp' => (int) ($sesi['mulai_timestamp'] ?? $sekarang),
                'selesai_timestamp' => (int) $sesi['selesai_timestamp'],
            ]);
        }

        $sesiBaru = [
            'mulai_timestamp' => $sekarang,
            'selesai_timestamp' => $sekarang + $durasiDetik,
            'durasi_detik' => $durasiDetik,
        ];

        Cache::put($cacheKey, $sesiBaru, now()->addHours(12));

        return response()->json([
            'status' => 'baru',
            'sisa_detik' => $durasiDetik,
            'mulai_timestamp' => $sesiBaru['mulai_timestamp'],
            'selesai_timestamp' => $sesiBaru['selesai_timestamp'],
        ]);
    }

    /**
     * Mencatat otomatis percobaan gagal apabila sesi ujian ditinggalkan hingga waktu habis.
     */
    public static function selesaikanSesiKedaluwarsa(Pengguna $mahasiswa, Subbab $subbab, array $sesiCbt): void
    {
        $cacheKey = self::kunciSesiCache($mahasiswa->id, $subbab->id);

        DB::transaction(function () use ($mahasiswa, $subbab, $sesiCbt, $cacheKey) {
            $percobaanKe = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
                ->where('subbab_id', $subbab->id)
                ->count() + 1;

            RiwayatKuis::create([
                'pengguna_id' => $mahasiswa->id,
                'subbab_id' => $subbab->id,
                'skor' => 0,
                'skor_otomatis' => 0,
                'status_lulus' => false,
                'percobaan_ke' => $percobaanKe,
                'file_lembar_jawaban' => null,
                'waktu_pengerjaan' => now(),
                'durasi_detik' => (int) ($sesiCbt['durasi_detik'] ?? 0),
            ]);

            $progres = ProgresBelajar::firstOrCreate(
                ['pengguna_id' => $mahasiswa->id, 'subbab_id' => $subbab->id],
                ['status' => 'terbuka', 'jumlah_percobaan' => 0]
            );

            $progres->increment('jumlah_percobaan');
            if ($progres->skor_terakhir === null) {
                $progres->update(['skor_terakhir' => 0]);
            }

            Cache::forget($cacheKey);
        });
    }

    /**
     * Memproses pengiriman jawaban Kuis Bab 1-4 atau Evaluasi Akhir.
     */
    public function kirimJawaban(Request $request, Subbab $subbab): RedirectResponse
    {
        if (!in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true)) {
            abort(400, 'Subbab ini bukan merupakan halaman kuis atau evaluasi.');
        }

        $mahasiswa = auth()->user();

        if (!$mahasiswa->kelas_id) {
            return redirect()->route('pembelajaran.subbab', $subbab->id)
                ->with('peringatan', 'Anda harus bergabung ke kelas terlebih dahulu sebelum mengerjakan kuis.');
        }

        $sudahLulus = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
            ->where('subbab_id', $subbab->id)
            ->where('status_lulus', true)
            ->exists();

        if ($sudahLulus) {
            return redirect()->route('pembelajaran.subbab', $subbab->id)
                ->with('peringatan', 'Anda sudah mencapai nilai minimal kelulusan pada ' . $subbab->judul . ' dan tidak dapat mengerjakan ulang.');
        }

        $request->validate([
            'jawaban' => ['required_without:waktu_habis', 'array'],
            'file_lembar_jawaban' => ['required_without:waktu_habis', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:20480'],
        ], [
            'jawaban.required' => 'Jawaban kuis tidak boleh kosong.',
            'file_lembar_jawaban.required_without' => 'Foto atau scan lembar jawaban perhitungan wajib diunggah.',
            'file_lembar_jawaban.mimes' => 'Format file lembar jawaban harus berupa JPG, PNG, WEBP, atau PDF.',
            'file_lembar_jawaban.max' => 'Ukuran file lembar jawaban maksimal 20 MB.',
        ]);

        $jenisUjian = $subbab->jenis === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab';

        $daftarSoal = BankSoalKuis::where('kelas_id', $mahasiswa->kelas_id)
            ->where('jenis_ujian', $jenisUjian)
            ->when($jenisUjian === 'kuis_bab', fn ($query) => $query->where('bab_id', $subbab->bab_id))
            ->orderBy('nomor_urut')
            ->get();

        if ($daftarSoal->isEmpty()) {
            return back()->with('peringatan', 'Soal untuk kuis ini belum tersedia pada kelas Anda.');
        }

        $pengaturanUjian = PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbab);
        $batasLulus = (float) $pengaturanUjian['batas_lulus'];
        $durasiMaksDetik = ((int) $pengaturanUjian['alokasi_waktu']) * 60;

        $cacheKey = self::kunciSesiCache($mahasiswa->id, $subbab->id);
        $sesiCbt = Cache::get($cacheKey);

        $pathLembarJawaban = null;
        if ($request->hasFile('file_lembar_jawaban')) {
            $pathLembarJawaban = $request->file('file_lembar_jawaban')->store(
                'lembar_jawaban/kelas_' . $mahasiswa->kelas_id . '/subbab_' . $subbab->id,
                'public'
            );
        }

        $jawabanInput = $request->input('jawaban', []);
        $waktuMulaiServer = is_array($sesiCbt) && isset($sesiCbt['mulai_timestamp'])
            ? (int) $sesiCbt['mulai_timestamp']
            : (is_numeric($request->input('waktu_mulai')) ? (int) $request->input('waktu_mulai') : null);

        $durasiDetik = $waktuMulaiServer !== null
            ? min($durasiMaksDetik, max(1, now()->timestamp - $waktuMulaiServer))
            : null;

        $hasil = DB::transaction(function () use ($mahasiswa, $subbab, $daftarSoal, $jawabanInput, $pathLembarJawaban, $durasiDetik, $batasLulus, $cacheKey) {
            $totalBobot = 0;
            $totalSkorDiperoleh = 0;
            $detailUntukDisimpan = [];

            foreach ($daftarSoal as $soal) {
                $jawabanUser = $jawabanInput[$soal->id] ?? null;
                $evaluasi = $this->evaluasiSoal($soal, $jawabanUser);

                $totalBobot += $soal->bobot;
                $totalSkorDiperoleh += $evaluasi['skor_diperoleh'];

                $detailUntukDisimpan[] = [
                    'bank_soal_kuis_id' => $soal->id,
                    'jawaban_pengguna' => $jawabanUser,
                    'is_benar' => $evaluasi['is_benar'],
                    'skor_diperoleh' => $evaluasi['skor_diperoleh'],
                ];
            }

            $skorMurni = $totalBobot > 0
                ? round(($totalSkorDiperoleh / $totalBobot) * 100, 2)
                : 0;

            $pernahGagalSebelumnya = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
                ->where('subbab_id', $subbab->id)
                ->where('status_lulus', false)
                ->exists();

            $kenaBatasRemedial = false;
            $skorAkhir = $skorMurni;

            if ($pernahGagalSebelumnya && $skorMurni > $batasLulus) {
                $skorAkhir = $batasLulus;
                $kenaBatasRemedial = true;
            }

            $statusLulus = $skorAkhir >= $batasLulus;

            $percobaanKe = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
                ->where('subbab_id', $subbab->id)
                ->count() + 1;

            $riwayat = RiwayatKuis::create([
                'pengguna_id' => $mahasiswa->id,
                'subbab_id' => $subbab->id,
                'skor' => $skorAkhir,
                'skor_otomatis' => $skorMurni,
                'status_lulus' => $statusLulus,
                'percobaan_ke' => $percobaanKe,
                'file_lembar_jawaban' => $pathLembarJawaban,
                'waktu_pengerjaan' => now(),
                'durasi_detik' => $durasiDetik,
            ]);

            foreach ($detailUntukDisimpan as $detail) {
                DetailJawabanKuis::create(array_merge($detail, [
                    'riwayat_kuis_id' => $riwayat->id,
                ]));
            }

            if ($statusLulus) {
                $this->progresService->selesaikanSubbab($mahasiswa, $subbab, $skorAkhir);
            } else {
                $progres = ProgresBelajar::firstOrCreate(
                    ['pengguna_id' => $mahasiswa->id, 'subbab_id' => $subbab->id],
                    ['status' => 'terbuka', 'jumlah_percobaan' => 0]
                );

                $progres->increment('jumlah_percobaan');
                if ($progres->skor_terakhir === null || $skorAkhir > $progres->skor_terakhir) {
                    $progres->update(['skor_terakhir' => $skorAkhir]);
                }
            }

            Cache::forget($cacheKey);

            return [
                'riwayat' => $riwayat,
                'skor' => $skorAkhir,
                'skor_murni' => $skorMurni,
                'status_lulus' => $statusLulus,
                'kena_batas_remedial' => $kenaBatasRemedial,
            ];
        });

        if ($hasil['status_lulus']) {
            $pesanLulus = $hasil['kena_batas_remedial']
                ? 'Selamat! Anda lulus percobaan ulang (nilai murni: ' . $hasil['skor_murni'] . '). Karena merupakan percobaan perbaikan, nilai akhir Anda disesuaikan menjadi nilai minimal kelulusan yaitu ' . $hasil['skor'] . '. Tahap berikutnya telah terbuka.'
                : 'Selamat! Anda lulus dengan nilai ' . $hasil['skor'] . ' (batas lulus: ' . $batasLulus . '). Tahap berikutnya telah terbuka.';

            return redirect()
                ->route('pembelajaran.subbab', $subbab->id)
                ->with('sukses', $pesanLulus)
                ->with('riwayat_terbaru_id', $hasil['riwayat']->id);
        }

        return redirect()
            ->route('pembelajaran.subbab', $subbab->id)
            ->with('peringatan', 'Nilai Anda ' . $hasil['skor'] . ' (batas lulus: ' . $batasLulus . '). Silakan tinjau kembali pembahasan dan coba kerjakan ulang.')
            ->with('riwayat_terbaru_id', $hasil['riwayat']->id);
    }

    /**
     * Menyimpan refleksi akhir bab dan membuka bab berikutnya.
     */
    public function simpanRefleksi(Request $request, Subbab $subbab): RedirectResponse
    {
        if ($subbab->jenis !== 'refleksi' || !$subbab->bab_id) {
            abort(400, 'Subbab ini bukan merupakan halaman refleksi.');
        }

        $mahasiswa = auth()->user();
        $subbab->loadMissing('bab');
        $nomorBab = (int) ($subbab->bab?->nomor_bab ?? 1);
        $daftarPertanyaan = HasilRefleksi::pertanyaanBab($nomorBab);

        if ($request->has('refleksi_terstruktur') && is_array($request->input('refleksi_terstruktur'))) {
            $request->validate([
                'refleksi_terstruktur.1.pilihan' => ['required', 'in:ya,tidak'],
                'refleksi_terstruktur.1.uraian' => ['required_if:refleksi_terstruktur.1.pilihan,ya', 'nullable', 'string', 'min:5', 'max:2000'],
                'refleksi_terstruktur.2.uraian' => ['required', 'string', 'min:5', 'max:2000'],
                'refleksi_terstruktur.3.uraian' => ['required', 'string', 'min:5', 'max:2000'],
                'refleksi_terstruktur.4.pilihan' => ['required', 'in:ya,tidak'],
                'refleksi_terstruktur.4.uraian' => ['required_if:refleksi_terstruktur.4.pilihan,ya', 'nullable', 'string', 'min:5', 'max:2000'],
            ], [
                'refleksi_terstruktur.1.pilihan.required' => 'Pertanyaan nomor 1 wajib dipilih.',
                'refleksi_terstruktur.1.uraian.required_if' => 'Karena Anda memilih "Ya" pada nomor 1, silakan jelaskan kendala atau pengalaman Anda.',
                'refleksi_terstruktur.1.uraian.min' => 'Penjelasan pada nomor 1 minimal 5 karakter.',
                'refleksi_terstruktur.2.uraian.required' => 'Jawaban pertanyaan nomor 2 wajib diisi.',
                'refleksi_terstruktur.2.uraian.min' => 'Jawaban pertanyaan nomor 2 minimal 5 karakter.',
                'refleksi_terstruktur.3.uraian.required' => 'Jawaban pertanyaan nomor 3 wajib diisi.',
                'refleksi_terstruktur.3.uraian.min' => 'Jawaban pertanyaan nomor 3 minimal 5 karakter.',
                'refleksi_terstruktur.4.pilihan.required' => 'Pertanyaan nomor 4 wajib dipilih.',
                'refleksi_terstruktur.4.uraian.required_if' => 'Karena Anda memilih "Ya" pada nomor 4, silakan tuliskan alasan atau pengalaman Anda.',
                'refleksi_terstruktur.4.uraian.min' => 'Penjelasan pada nomor 4 minimal 5 karakter.',
            ]);

            $input = $request->input('refleksi_terstruktur');
            $jawabanTersusun = [];

            foreach ($daftarPertanyaan as $no => $meta) {
                if ($meta['tipe'] === 'pilihan_bersyarat') {
                    $pilihan = $input[$no]['pilihan'] ?? 'tidak';
                    $uraian = $pilihan === 'ya' ? trim((string) ($input[$no]['uraian'] ?? '')) : null;

                    $jawabanTersusun[$no] = [
                        'pertanyaan' => $meta['pertanyaan'],
                        'pilihan' => $pilihan,
                        'label_pilihan' => $pilihan === 'ya' ? $meta['opsi_ya'] : $meta['opsi_tidak'],
                        'uraian' => $uraian,
                    ];
                } else {
                    $jawabanTersusun[$no] = [
                        'pertanyaan' => $meta['pertanyaan'],
                        'uraian' => trim((string) ($input[$no]['uraian'] ?? '')),
                    ];
                }
            }

            $payloadSimpan = json_encode([
                'versi' => 2,
                'nomor_bab' => $nomorBab,
                'jawaban' => $jawabanTersusun,
            ], JSON_UNESCAPED_UNICODE);
        } elseif ($request->has('refleksi') && is_array($request->input('refleksi'))) {
            $request->validate([
                'refleksi' => ['required', 'array', 'min:1'],
                'refleksi.*' => ['required', 'string', 'min:5'],
            ], [
                'refleksi.*.required' => 'Semua pertanyaan refleksi wajib diisi.',
                'refleksi.*.min' => 'Jawaban refleksi minimal 5 karakter.',
            ]);

            $payloadSimpan = collect($request->input('refleksi'))
                ->map(fn ($jawaban, $nomor) => 'Pertanyaan ' . ($nomor + 1) . ":\n" . trim($jawaban))
                ->implode("\n\n");
        } else {
            $request->validate([
                'jawaban_refleksi' => ['required', 'string', 'min:10'],
            ], [
                'jawaban_refleksi.required' => 'Jawaban refleksi wajib diisi.',
                'jawaban_refleksi.min' => 'Jawaban refleksi minimal 10 karakter.',
            ]);

            $payloadSimpan = trim((string) $request->input('jawaban_refleksi'));
        }

        HasilRefleksi::updateOrCreate(
            [
                'pengguna_id' => $mahasiswa->id,
                'bab_id' => $subbab->bab_id,
            ],
            [
                'jawaban_refleksi' => $payloadSimpan,
                'waktu_kirim' => now(),
            ]
        );

        $subbabBerikutnya = $this->progresService->selesaikanSubbab($mahasiswa, $subbab, 100);

        if (!$subbabBerikutnya) {
            return redirect()->route('pembelajaran.subbab', $subbab->id)
                ->with('sukses', 'Refleksi tersimpan! Seluruh tahapan pembelajaran telah selesai.');
        }

        if ($subbabBerikutnya->bab_id && $subbabBerikutnya->bab_id !== $subbab->bab_id) {
            return redirect()->route('pembelajaran.pengenalan', $subbabBerikutnya->bab_id)
                ->with('sukses', 'Refleksi berhasil disimpan! Bab berikutnya telah terbuka.');
        }

        return redirect()->route('pembelajaran.subbab', $subbabBerikutnya->id)
            ->with('sukses', 'Refleksi berhasil disimpan! Silakan lanjut ke tahap berikutnya.');
    }

    /**
     * Mesin penilaian otomatis untuk 10 tipe soal.
     */
    private function evaluasiSoal(BankSoalKuis $soal, mixed $jawabanUser): array
    {
        $kunci = $soal->kunci_jawaban;
        $benar = false;

        if ($jawabanUser === null || $jawabanUser === '') {
            return ['is_benar' => false, 'skor_diperoleh' => 0];
        }

        switch ($soal->tipe_soal) {
            case 'checkbox':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $userArr = array_values(array_unique(array_map('intval', $jawabanUser)));
                    $kunciArr = array_values(array_unique(array_map('intval', $kunci)));
                    sort($userArr);
                    sort($kunciArr);
                    $benar = ($userArr === $kunciArr);
                }
                break;

            case 'isian_teks':
                if (is_string($jawabanUser) && is_array($kunci)) {
                    $userNorm = $this->normalisasiTeksMatematika($jawabanUser);
                    foreach ($kunci as $opsiKunci) {
                        if ($userNorm === $this->normalisasiTeksMatematika((string) $opsiKunci)) {
                            $benar = true;
                            break;
                        }
                    }
                }
                break;

            case 'dropdown':
                if (is_string($jawabanUser) && is_array($kunci) && isset($kunci[0])) {
                    $benar = mb_strtolower(trim($jawabanUser)) === mb_strtolower(trim((string) $kunci[0]));
                }
                break;

            case 'isian_hp':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $benar = $this->bandingkanVektorAngka($jawabanUser, $kunci);
                }
                break;

            case 'isian_matriks':
            case 'isian_matriks_augmented':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $benar = $this->bandingkanMatriksAngka($jawabanUser, $kunci);
                }
                break;

            case 'isian_ax_b':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $cekA = isset($jawabanUser['A'], $kunci['A']) && $this->bandingkanMatriksAngka($jawabanUser['A'], $kunci['A']);
                    $cekB = isset($jawabanUser['b'], $kunci['b']) && $this->bandingkanVektorAngka($jawabanUser['b'], $kunci['b']);
                    $cekX = false;

                    if (isset($jawabanUser['x'], $kunci['x']) && is_array($jawabanUser['x']) && count($jawabanUser['x']) === count($kunci['x'])) {
                        $cekX = true;
                        foreach ($kunci['x'] as $idx => $varKunci) {
                            $varUser = mb_strtolower(trim((string) ($jawabanUser['x'][$idx] ?? '')));
                            if ($varUser !== mb_strtolower(trim((string) $varKunci))) {
                                $cekX = false;
                                break;
                            }
                        }
                    }

                    $benar = $cekA && $cekX && $cekB;
                }
                break;

            case 'isian_obe':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $cekMatriks = isset($jawabanUser['matriks'], $kunci['matriks'])
                        && $this->bandingkanMatriksAngka($jawabanUser['matriks'], $kunci['matriks']);

                    $cekNotasi = false;
                    $notasiUser = $this->normalisasiNotasiObe((string) ($jawabanUser['notasi'] ?? ''));

                    if ($notasiUser !== '' && isset($kunci['notasi']) && is_array($kunci['notasi'])) {
                        foreach ($kunci['notasi'] as $opsiNotasi) {
                            if ($notasiUser === $this->normalisasiNotasiObe((string) $opsiNotasi)) {
                                $cekNotasi = true;
                                break;
                            }
                        }
                    }

                    $benar = $cekMatriks && $cekNotasi;
                }
                break;

            case 'isian_matriks_solusi':
                if (is_array($jawabanUser) && is_array($kunci)) {
                    $cekMatriks = isset($jawabanUser['matriks'], $kunci['matriks'])
                        && $this->bandingkanMatriksAngka($jawabanUser['matriks'], $kunci['matriks']);
                    $cekSolusi = isset($jawabanUser['solusi'], $kunci['solusi'])
                        && $this->bandingkanVektorAngka($jawabanUser['solusi'], $kunci['solusi']);

                    $benar = $cekMatriks && $cekSolusi;
                }
                break;

            case 'isian_spl_baris':
                if (is_array($jawabanUser) && is_array($kunci) && count($jawabanUser) === count($kunci)) {
                    $semuaBarisCocok = true;
                    foreach ($kunci as $idx => $daftarKunciBaris) {
                        $userBaris = $this->normalisasiTeksMatematika((string) ($jawabanUser[$idx] ?? ''));
                        $cocokBarisIni = false;

                        foreach ((array) $daftarKunciBaris as $opsiBaris) {
                            if ($userBaris === $this->normalisasiTeksMatematika((string) $opsiBaris)) {
                                $cocokBarisIni = true;
                                break;
                            }
                        }

                        if (!$cocokBarisIni) {
                            $semuaBarisCocok = false;
                            break;
                        }
                    }
                    $benar = $semuaBarisCocok;
                }
                break;
        }

        return [
            'is_benar' => $benar,
            'skor_diperoleh' => $benar ? (float) $soal->bobot : 0,
        ];
    }

    private function bandingkanMatriksAngka(array $userMatriks, array $kunciMatriks): bool
    {
        if (count($userMatriks) !== count($kunciMatriks)) {
            return false;
        }

        foreach ($kunciMatriks as $r => $barisKunci) {
            if (!isset($userMatriks[$r]) || !is_array($userMatriks[$r]) || count($userMatriks[$r]) !== count($barisKunci)) {
                return false;
            }

            foreach ($barisKunci as $c => $selKunci) {
                $selUser = $userMatriks[$r][$c] ?? null;
                if (!$this->bandingkanAngka($selUser, $selKunci)) {
                    return false;
                }
            }
        }

        return true;
    }

    private function bandingkanVektorAngka(array $userVektor, array $kunciVektor): bool
    {
        if (count($userVektor) !== count($kunciVektor)) {
            return false;
        }

        foreach ($kunciVektor as $idx => $nilaiKunci) {
            if (!$this->bandingkanAngka($userVektor[$idx] ?? null, $nilaiKunci)) {
                return false;
            }
        }

        return true;
    }

    private function bandingkanAngka(mixed $input, mixed $kunci): bool
    {
        $valUser = $this->ubahKeFloat($input);
        $valKunci = $this->ubahKeFloat($kunci);

        if ($valUser === null || $valKunci === null) {
            return false;
        }

        return abs($valUser - $valKunci) < 0.001;
    }

    private function ubahKeFloat(mixed $nilai): ?float
    {
        if ($nilai === null) {
            return null;
        }

        $str = str_replace([' ', ','], ['', '.'], trim((string) $nilai));
        if ($str === '') {
            return null;
        }

        if (preg_match('/^([+-]?\d+(?:\.\d+)?)\/([+-]?\d+(?:\.\d+)?)$/', $str, $m)) {
            $penyebut = (float) $m[2];
            if ($penyebut == 0.0) {
                return null;
            }
            return (float) $m[1] / $penyebut;
        }

        if (is_numeric($str)) {
            return (float) $str;
        }

        return null;
    }

    private function normalisasiTeksMatematika(string $teks): string
    {
        $bersih = mb_strtolower(trim($teks));
        $bersih = preg_replace('/\s+/', '', $bersih);
        return $bersih ?? '';
    }

    private function normalisasiNotasiObe(string $notasi): string
    {
        $bersih = mb_strtoupper(trim($notasi));
        $bersih = str_replace(['↔', '←', '→', '(', ')', ' '], ['<->', '<-', '->', '', '', ''], $bersih);
        return $bersih;
    }
}