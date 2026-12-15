<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\HasilRefleksi;
use App\Models\PengaturanKuisKelas;
use App\Models\ProgresBelajar;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use App\Services\ProgresBelajarService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PembelajaranController extends Controller
{
    public function __construct(protected ProgresBelajarService $progresService)
    {
    }

    public function index(): RedirectResponse
    {
        $mahasiswa = auth()->user();
        $subbabAktif = $this->progresService->ambilSubbabAktif($mahasiswa);

        if (!$subbabAktif) {
            return redirect()->route('mahasiswa.dashboard');
        }

        $statusSubbabAktif = $mahasiswa->progresBelajar()
            ->where('subbab_id', $subbabAktif->id)
            ->value('status');

        if ($subbabAktif->bab_id && ($statusSubbabAktif === null || $statusSubbabAktif === 'terkunci')) {
            return redirect()->route('pembelajaran.pengenalan', $subbabAktif->bab_id);
        }

        return redirect()->route('pembelajaran.subbab', $subbabAktif->id);
    }

    public function pengenalanBab(Bab $bab): View|RedirectResponse
    {
        $mahasiswa = auth()->user();
        $isBypass = in_array($mahasiswa->email, [
            'bypass@obe.test',
            'billy.pilkom1@gmail.com',
            'ardha.pilkom2@gmail.com',
        ], true);
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        $babData = $sidebar['daftarBab']->firstWhere('id', $bab->id);
        if (!$isBypass && (!$babData || !$babData->bab_terbuka)) {
            return redirect()
                ->route('pembelajaran.index')
                ->with('peringatan', 'Bab ' . $bab->nomor_bab . ' masih terkunci.');
        }

        $subbabPertama = $bab->subbab()->orderBy('urutan_global')->first();

        return view('pembelajaran.pengenalan_bab', array_merge($sidebar, [
            'bab' => $bab,
            'subbabPertama' => $subbabPertama,
            'subbabAktifId' => null,
        ]));
    }

    public function mulaiBab(Bab $bab): RedirectResponse
    {
        $mahasiswa = auth()->user();
        $isBypass = in_array($mahasiswa->email, [
            'bypass@obe.test',
            'billy.pilkom1@gmail.com',
            'ardha.pilkom2@gmail.com',
        ], true);
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        $babData = $sidebar['daftarBab']->firstWhere('id', $bab->id);
        if (!$isBypass && (!$babData || !$babData->bab_terbuka)) {
            return redirect()
                ->route('pembelajaran.index')
                ->with('peringatan', 'Bab ' . $bab->nomor_bab . ' masih terkunci.');
        }

        $subbabPertama = $this->progresService->bukaSubbabPertamaBab($mahasiswa, $bab);

        if (!$subbabPertama) {
            return redirect()->route('pembelajaran.pengenalan', $bab->id);
        }

        return redirect()->route('pembelajaran.subbab', $subbabPertama->id);
    }

    public function tampilSubbab(Subbab $subbab): View
    {
        $mahasiswa = auth()->user();
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        if (in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true) && !$mahasiswa->kelas_id) {
            return view('pembelajaran.wajib_gabung_kelas', array_merge($sidebar, [
                'subbab' => $subbab,
                'subbabAktifId' => $subbab->id,
            ]));
        }

        $statusSaatIni = $mahasiswa->progresBelajar()
            ->where('subbab_id', $subbab->id)
            ->value('status');

        $dataTambahan = [];

        if (in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true)) {
            $jenisUjian = $subbab->jenis === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab';

            $daftarSoal = BankSoalKuis::where('kelas_id', $mahasiswa->kelas_id)
                ->where('jenis_ujian', $jenisUjian)
                ->when($jenisUjian === 'kuis_bab', fn ($query) => $query->where('bab_id', $subbab->bab_id))
                ->orderBy('nomor_urut')
                ->get();

            $pengaturanUjian = PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbab);
            $durasiMaksDetik = ((int) $pengaturanUjian['alokasi_waktu']) * 60;

            $riwayatKuis = RiwayatKuis::with('detailJawaban')
                ->where('pengguna_id', $mahasiswa->id)
                ->where('subbab_id', $subbab->id)
                ->orderByDesc('percobaan_ke')
                ->get();

            $sudahLulus = $riwayatKuis->contains('status_lulus', true);
            $cacheKey = KuisController::kunciSesiCache($mahasiswa->id, $subbab->id);
            $sesiCbt = Cache::get($cacheKey);

            $sesiCbtAktif = false;
            $sisaDetikServer = $durasiMaksDetik;
            $waktuMulaiServer = null;

            if ($sudahLulus && $sesiCbt) {
                Cache::forget($cacheKey);
                $sesiCbt = null;
            } elseif (!$sudahLulus && is_array($sesiCbt) && isset($sesiCbt['selesai_timestamp'])) {
                $sisa = (int) $sesiCbt['selesai_timestamp'] - now()->timestamp;

                if ($sisa <= 0) {
                    KuisController::selesaikanSesiKedaluwarsa($mahasiswa, $subbab, $sesiCbt);
                    session()->flash('peringatan', 'Waktu pengerjaan ujian sebelumnya telah habis dan tercatat sebagai percobaan selesai. Silakan kerjakan ulang.');

                    $riwayatKuis = RiwayatKuis::with('detailJawaban')
                        ->where('pengguna_id', $mahasiswa->id)
                        ->where('subbab_id', $subbab->id)
                        ->orderByDesc('percobaan_ke')
                        ->get();
                } else {
                    $sesiCbtAktif = true;
                    $sisaDetikServer = min($durasiMaksDetik, $sisa);
                    $waktuMulaiServer = (int) ($sesiCbt['mulai_timestamp'] ?? now()->timestamp);
                }
            }

            $riwayatTerbaruId = session('riwayat_terbaru_id');
            $riwayatDitampilkan = $riwayatTerbaruId
                ? $riwayatKuis->firstWhere('id', $riwayatTerbaruId)
                : $riwayatKuis->first();

            $dataTambahan = [
                'daftarSoal' => $daftarSoal,
                'riwayatKuis' => $riwayatKuis,
                'riwayatDitampilkan' => $riwayatDitampilkan,
                'pengaturanUjian' => $pengaturanUjian,
                'durasiMenit' => $pengaturanUjian['alokasi_waktu'],
                'batasLulus' => $pengaturanUjian['batas_lulus'],
                'sesiCbtAktif' => $sesiCbtAktif,
                'sisaDetikServer' => $sisaDetikServer,
                'waktuMulaiServer' => $waktuMulaiServer,
            ];
        }

        if ($subbab->jenis === 'refleksi' && $subbab->bab_id) {
            $dataTambahan['refleksiTersimpan'] = HasilRefleksi::where('pengguna_id', $mahasiswa->id)
                ->where('bab_id', $subbab->bab_id)
                ->first();
        }

        $viewName = view()->exists($subbab->nama_view_blade)
            ? $subbab->nama_view_blade
            : 'pembelajaran.kerangka_sementara';

        return view($viewName, array_merge($sidebar, [
            'subbab' => $subbab,
            'subbabAktifId' => $subbab->id,
            'statusSaatIni' => $statusSaatIni,
        ], $dataTambahan));
    }

    public function selesaikanMateri(Request $request, Subbab $subbab): RedirectResponse
    {
        if (!in_array($subbab->jenis, ['materi', 'rangkuman'], true)) {
            abort(400, 'Jenis aktivitas tidak valid untuk penyelesaian langsung.');
        }

        $mahasiswa = auth()->user();

        // Hasil latihan dan aktivitas yang terintegrasi harus terverifikasi di server.
        if (in_array($subbab->kode_subbab, ['1.1', '1.2', '1.3', '1.4', '2.2'], true)) {
            $progres = $mahasiswa->progresBelajar()->where('subbab_id', $subbab->id)->firstOrFail();
            $latihanSelesai = $progres->data_latihan['hasil']['selesai'] ?? false;
            if (in_array($subbab->kode_subbab, ['1.4', '2.2'], true)) {
                $latihanSelesai = true;
                $daftarBlok = $subbab->kode_subbab === '1.4'
                    ? ['langkah', 'latA', 'latB', 'latC'] : ['22-1', '22-2', '22-3'];
                foreach ($daftarBlok as $blok) {
                    $latihanSelesai = $latihanSelesai && ($progres->data_latihan['blok'][$blok]['hasil']['selesai'] ?? false);
                }
            }
            if ($progres->status !== 'selesai'
                && (!$latihanSelesai
                    || !($progres->data_aktivitas['hasil']['selesai'] ?? false)
                    || ($progres->data_aktivitas['hasil']['nilai'] ?? 0) < 70)) {
                return redirect()->route('pembelajaran.subbab', $subbab->id)
                    ->with('peringatan', 'Selesaikan latihan dan aktivitas serta pastikan hasilnya tersimpan sebelum melanjutkan.');
            }
        }

        // Bab 3 dan 4: latihan wajib selesai; aktivitas terkait harus mencapai batas kelulusan.
        if (in_array($subbab->kode_subbab, ['3.1', '3.2', '3.3', '4.1', '4.2', '4.3'], true)) {
            $progres = $mahasiswa->progresBelajar()->where('subbab_id', $subbab->id)->firstOrFail();
            $latihanSelesai = $progres->data_latihan['hasil']['selesai'] ?? false;
            $aktivitasSelesai = !in_array($subbab->kode_subbab, ['3.3', '4.3'], true)
                || (($progres->data_aktivitas['hasil']['selesai'] ?? false)
                    && ($progres->data_aktivitas['hasil']['nilai'] ?? 0) >= 70);
            if ($progres->status !== 'selesai' && (!$latihanSelesai || !$aktivitasSelesai)) {
                return redirect()->route('pembelajaran.subbab', $subbab->id)
                    ->with('peringatan', 'Selesaikan latihan dan pastikan hasilnya tersimpan sebelum melanjutkan.');
            }
        }

        $subbabBerikutnya = $this->progresService->selesaikanSubbab($mahasiswa, $subbab);

        if (!$subbabBerikutnya) {
            return redirect()->route('pembelajaran.subbab', $subbab->id)
                ->with('sukses', 'Seluruh rangkaian pembelajaran telah selesai!');
        }

        if ($subbabBerikutnya->bab_id && $subbabBerikutnya->bab_id !== $subbab->bab_id) {
            return redirect()->route('pembelajaran.pengenalan', $subbabBerikutnya->bab_id)
                ->with('sukses', 'Subbab selesai! Selamat datang di Bab berikutnya.');
        }

        return redirect()->route('pembelajaran.subbab', $subbabBerikutnya->id)
            ->with('sukses', 'Bagus! Tahap "' . $subbab->judul . '" selesai. Lanjut ke tahap berikutnya.');
    }

    private function kolomPengerjaan(Subbab $subbab, string $jenis): string
    {
        $daftarSubbab = [
            'latihan' => ['1.1', '1.2', '1.3', '1.4', '2.2', '3.1', '3.2', '3.3', '4.1', '4.2', '4.3'],
            'aktivitas' => ['1.1', '1.2', '1.3', '1.4', '2.2', '3.3', '4.3'],
        ];

        abort_unless($subbab->jenis === 'materi'
            && in_array($subbab->kode_subbab, $daftarSubbab[$jenis] ?? [], true), 404);

        return $jenis === 'latihan' ? 'data_latihan' : 'data_aktivitas';
    }

    public function ambilPengerjaan(Request $request, Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $blok = $this->blokPengerjaan($request, $subbab, $jenis);
        $progres = ProgresBelajar::where('pengguna_id', auth()->id())
            ->where('subbab_id', $subbab->id)
            ->firstOrFail();
        $data = $progres->{$kolom} ?? [];
        $data = $blok === null ? $data : ($data['blok'][$blok] ?? []);

        return response()->json([
            'versi' => $data['versi'] ?? 0,
            'jawaban' => $data['draf']['jawaban'] ?? [],
            'hasil' => $data['hasil'] ?? null,
        ])->header('Cache-Control', 'no-store');
    }

    public function simpanPengerjaan(Request $request, Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $blok = $this->blokPengerjaan($request, $subbab, $jenis);
        $bertahap = (in_array($subbab->kode_subbab, ['3.2', '4.2', '4.3'], true) && $jenis === 'latihan')
            || (in_array($subbab->kode_subbab, ['3.3', '4.3'], true) && $jenis === 'aktivitas');
        $valid = $request->validate([
            'versi' => ['required', 'integer', 'min:0'],
            'periksa' => ['sometimes', 'boolean'],
            'reset' => ['sometimes', 'boolean'],
            'jawaban' => ['present', 'array', $bertahap ? 'max:1000' : 'max:500'],
            'jawaban.*' => ['nullable', 'string', 'max:500'],
        ]);

        foreach (array_keys($valid['jawaban']) as $kunci) {
            if (!preg_match('/\A[A-Za-z0-9_-]{1,100}\z/', (string) $kunci)) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas kolom jawaban tidak valid.']);
            }
        }

        $reset = (bool) ($valid['reset'] ?? false);
        abort_if($reset && (!$bertahap || $valid['jawaban'] !== []
            || ($subbab->kode_subbab === '4.3' && $jenis === 'latihan')), 422);
        $hasilBaru = null;
        if ($bertahap && !$reset) {
            $hasilBaru = $this->periksaPengerjaanBertahap3($jenis, $valid['jawaban'], (bool) ($valid['periksa'] ?? false), $subbab->kode_subbab);
        } elseif ($subbab->kode_subbab === '1.1') {
            $hasilBaru = $this->periksaPengerjaan11($jenis, $valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        } elseif (in_array($subbab->kode_subbab, ['1.2', '1.3', '1.4'], true)) {
            $hasilBaru = $this->periksaPengerjaanBab1($subbab->kode_subbab, $jenis, $blok, $valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        } elseif ($subbab->kode_subbab === '2.2') {
            $hasilBaru = $this->periksaPengerjaan22($jenis, $blok, $valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        } elseif ($jenis === 'latihan' && in_array($subbab->kode_subbab, ['3.1', '3.3'], true)) {
            $hasilBaru = $this->periksaLatihanBab3($subbab->kode_subbab, $valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        } elseif ($jenis === 'latihan' && $subbab->kode_subbab === '4.1') {
            $hasilBaru = $this->periksaLatihan41($valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        }

        return DB::transaction(function () use ($subbab, $kolom, $blok, $valid, $hasilBaru, $bertahap, $reset, $jenis) {
            $progres = ProgresBelajar::where('pengguna_id', auth()->id())
                ->where('subbab_id', $subbab->id)
                ->lockForUpdate()
                ->firstOrFail();
            $semuaData = $progres->{$kolom} ?? [];
            $data = $blok === null ? $semuaData : ($semuaData['blok'][$blok] ?? []);
            $versi = (int) ($data['versi'] ?? 0);

            // Tolak draf lama agar tidak menimpa perubahan dari perangkat lain.
            if ((int) $valid['versi'] !== $versi) {
                return response()->json([
                    'pesan' => 'Draf telah diperbarui. Ambil data terbaru sebelum menyimpan kembali.',
                    'versi' => $versi,
                    'jawaban' => $data['draf']['jawaban'] ?? [],
                    'hasil' => $data['hasil'] ?? null,
                ], 409);
            }

            // Reset eksplisit mempertahankan mekanisme ulang dari awal.
            if ($reset) {
                abort_if($jenis === 'aktivitas' && isset($data['hasil']), 422);
                $data = ['versi' => $versi + 1, 'draf' => ['jawaban' => []]];
                $progres->{$kolom} = $data;
                $progres->save();
                return response()->json(['versi' => $data['versi'], 'hasil' => null]);
            }

            // Riwayat percobaan yang telah tersimpan tidak boleh diubah tanpa reset.
            if ($bertahap && !isset($data['hasil'])) {
                foreach ($data['draf']['jawaban'] ?? [] as $id => $nilai) {
                    if (preg_match('/^[mi]-/', $id) && ($valid['jawaban'][$id] ?? null) !== $nilai) {
                        throw ValidationException::withMessages(['jawaban' => 'Riwayat percobaan tidak dapat diubah.']);
                    }
                }
            }

            // Hasil yang sudah diverifikasi tidak ditimpa oleh draf baru.
            if (isset($data['hasil'])) {
                return response()->json(['versi' => $versi, 'hasil' => $data['hasil']]);
            }

            $data['draf'] = ['jawaban' => $valid['jawaban']];
            if ($hasilBaru !== null) {
                $data['hasil'] = $hasilBaru;
            }
            $data['versi'] = $versi + 1;
            if ($blok !== null) {
                $semuaData['blok'][$blok] = $data;
                $dataKolom = $semuaData;
            } else {
                $dataKolom = $data;
            }
            $progres->{$kolom} = $dataKolom;
            $progres->save();

            return response()->json(['versi' => $data['versi'], 'hasil' => $data['hasil'] ?? null]);
        });
    }

    // Validasi jawaban Subbab 1.1 mengikuti ketentuan penilaian pada halaman materi.
    private function periksaPengerjaan11(string $jenis, array $jawaban, bool $periksa): ?array
    {
        if ($jenis === 'latihan') {
            $kunci = [
                'drag-eq-1' => 'zona-linear',
                'drag-eq-2' => 'zona-nonlinear',
                'drag-eq-3' => 'zona-linear',
                'drag-eq-4' => 'zona-nonlinear',
                'drag-eq-5' => 'zona-nonlinear',
                'drag-eq-6' => 'zona-linear',
            ];

            foreach ($jawaban as $id => $zona) {
                if (!array_key_exists($id, $kunci) || !in_array($zona, ['bank-kartu-persamaan', 'zona-linear', 'zona-nonlinear'], true)) {
                    throw ValidationException::withMessages(['jawaban' => 'Penempatan kartu tidak valid.']);
                }
            }

            if (!$periksa) {
                return null;
            }

            foreach ($kunci as $id => $zona) {
                if (($jawaban[$id] ?? null) !== $zona) {
                    return null;
                }
            }

            return ['selesai' => true, 'jawaban' => $jawaban];
        }

        $ids = ['akt11-1a', 'akt11-1b', 'akt11-2a', 'akt11-2b', 'akt11-3a', 'akt11-3b'];
        $pilihan = ['akt11-1a', 'akt11-2a', 'akt11-3a'];

        foreach ($jawaban as $id => $nilai) {
            if (!in_array($id, $ids, true)
                || (in_array($id, $pilihan, true) && !in_array($nilai, [null, '', 'Persamaan Linear', 'Persamaan Non-linear'], true))) {
                throw ValidationException::withMessages(['jawaban' => 'Isian aktivitas tidak valid.']);
            }
        }

        if (!$periksa) {
            return null;
        }

        $wajib = ['akt11-1a', 'akt11-1b', 'akt11-2a', 'akt11-3a'];
        foreach (['2', '3'] as $nomor) {
            if (($jawaban['akt11-' . $nomor . 'a'] ?? '') === 'Persamaan Non-linear') {
                $wajib[] = 'akt11-' . $nomor . 'b';
            }
        }

        $trimJawaban = fn ($nilai) => preg_replace('/\A[\s\x{FEFF}]+|[\s\x{FEFF}]+\z/u', '', (string) $nilai);

        foreach ($wajib as $id) {
            if ($trimJawaban($jawaban[$id] ?? '') === '') {
                return null;
            }
        }

        $normalisasi = fn ($nilai) => mb_strtolower(preg_replace('/[\s\x{FEFF}]+/u', '', (string) $nilai));
        $jumlahBenar = 0;
        $jumlahBenar += (int) (($jawaban['akt11-1a'] ?? '') === 'Persamaan Linear');
        $jumlahBenar += (int) in_array(mb_strtolower($trimJawaban($jawaban['akt11-1b'] ?? '')), ['1', 'satu'], true);

        if (($jawaban['akt11-2a'] ?? '') === 'Persamaan Non-linear') {
            $jumlahBenar++;
            $jumlahBenar += (int) in_array($normalisasi($jawaban['akt11-2b'] ?? ''), ['3√y', '3\sqrt{y}', '3akary', '√y', '\sqrt{y}', 'akary', '3y^(1/2)', 'y^(1/2)'], true);
        }

        if (($jawaban['akt11-3a'] ?? '') === 'Persamaan Non-linear') {
            $jumlahBenar++;
            $jumlahBenar += (int) in_array($normalisasi($jawaban['akt11-3b'] ?? ''), ['xy', 'yx'], true);
        }

        $nilai = (int) round(($jumlahBenar / 6) * 100);

        return $nilai >= 70 ? ['selesai' => true, 'nilai' => $nilai, 'jawaban' => $jawaban] : null;
    }

    private function blokPengerjaan(Request $request, Subbab $subbab, string $jenis): ?string
    {
        $blok = $request->query('blok');
        if ($subbab->kode_subbab === '1.4' && $jenis === 'latihan') {
            abort_unless(in_array($blok, ['langkah', 'latA', 'latB', 'latC'], true), 404);
            return $blok;
        }

        if ($subbab->kode_subbab === '2.2' && $jenis === 'latihan') {
            abort_unless(in_array($blok, ['22-1', '22-2', '22-3'], true), 404);
            return $blok;
        }

        abort_if($blok !== null, 404);
        return null;
    }

    // Kunci dan normalisasi mengikuti aturan pemeriksaan pada halaman materi Bab 1.
    private function periksaPengerjaanBab1(string $kode, string $jenis, ?string $blok, array $jawaban, bool $periksa): ?array
    {
        $exact = [];
        $lower = [];
        $ringkas = [];
        $ordo = [];
        $persamaan = [];
        $cekBenar = [];
        $cekWajib = false;
        $total = 0;

        if ($kode === '1.2' && $jenis === 'latihan') {
            $exact = [
            'latA-baris' => '3',
            'latA-kolom' => '3',
            'latA-a11' => '3',
            'latA-a12' => '-2',
            'latA-a13' => '5',
            'latA-a21' => '1',
            'latA-a22' => '4',
            'latA-a23' => '-1',
            'latA-a31' => '-5',
            'latA-a32' => '0',
            'latA-a33' => '1',
            'latA-jmlvar' => '3',
            'latA-b1' => '14',
            'latA-b2' => '0',
            'latA-b3' => '-7',
            'latA-jenis' => 'Non-homogen',
            'latB-baris' => '3',
            'latB-kolom' => '3',
            'latB-a11' => '4',
            'latB-a12' => '3',
            'latB-a13' => '-2',
            'latB-a21' => '0',
            'latB-a22' => '5',
            'latB-a23' => '7',
            'latB-a31' => '-2',
            'latB-a32' => '1',
            'latB-a33' => '6',
            'latB-jmlvar' => '3',
            'latB-b1' => '0',
            'latB-b2' => '0',
            'latB-b3' => '0',
            'latB-jenis' => 'Homogen',
        ];
            $ordo = ['latA-ordo' => ['3x3'], 'latB-ordo' => ['3x3']];
            $ringkas = ['latA-namavar' => ['x,y,z', 'xyz'], 'latB-namavar' => ['x,y,z', 'xyz']];
        } elseif ($kode === '1.2') {
            $exact = ['akt12-baris' => '3', 'akt12-kolom' => '3', 'akt12-jenis' => 'Homogen'];
            $ordo = ['akt12-ordo' => ['3x3']];
            $ringkas = ['akt12-pers1' => ['x+y+2z=9', '1x+1y+2z=9'], 'akt12-pers2' => ['4y-3z=1', '0x+4y-3z=1']];
            $cekBenar = ['1', '2', '3'];
            $cekWajib = true;
            $total = 9;
        } elseif ($kode === '1.3' && $jenis === 'latihan') {
            $exact = ['lat13-1' => 'Berpotongan', 'lat13-2' => 'Berimpit', 'lat13-3' => 'Tidak Konsisten'];
            $cekBenar = ['0', '1', '3'];
            $cekWajib = true;
        } elseif ($kode === '1.3') {
            $exact = ['akt13-1a' => 'memiliki solusi tunggal', 'akt13-1b' => 'konsisten',
                'akt13-2a' => 'memiliki banyak solusi', 'akt13-2b' => 'konsisten', 'akt13-3' => 'Tidak memiliki solusi'];
            $cekBenar = ['0', '3'];
            $cekWajib = true;
            $total = 7;
        } elseif ($jenis === 'aktivitas') {
            $lower = [
            'akt14-1a-11' => '3',
            'akt14-1a-12' => '1',
            'akt14-1a-13' => '0',
            'akt14-1a-21' => '2',
            'akt14-1a-22' => '2',
            'akt14-1a-23' => '1',
            'akt14-1a-31' => '0',
            'akt14-1a-32' => '4',
            'akt14-1a-33' => '3',
            'akt14-1x-1' => 'x',
            'akt14-1x-2' => 'y',
            'akt14-1x-3' => 'z',
            'akt14-1b-1' => '30',
            'akt14-1b-2' => '80',
            'akt14-1b-3' => '120',
            'akt14-2-11' => '2',
            'akt14-2-12' => '4',
            'akt14-2-13' => '8',
            'akt14-2-14' => '64',
            'akt14-2-21' => '4',
            'akt14-2-22' => '16',
            'akt14-2-23' => '32',
            'akt14-2-24' => '200',
            'akt14-2-31' => '1',
            'akt14-2-32' => '1',
            'akt14-2-33' => '2',
            'akt14-2-34' => '20',
        ];
            $persamaan = [
            'akt14-3-1' => 'x-3y=5',
            'akt14-3-2' => '2x+y+4z=10',
            'akt14-3-3' => '-y+5z=2',
            'akt14-4-1' => '3x-2z=-7',
            'akt14-4-2' => '4y+z=12',
            'akt14-4-3' => '-x+2y=4',
        ];
            $total = count($lower) + count($persamaan);
        } elseif ($blok === 'langkah') {
            $exact = [
            'l3-kanan' => '6',
            'l3-x' => '2',
            'l4-s1-x' => '2',
            'l4-s1-kurang' => '2',
            'l4-y' => '1',
            'l4-s2-x' => '2',
            'l4-s2-y' => '1',
            'l4-s2-hasil' => '1',
            'l4-s2-kurang' => '1',
            'l4-minz' => '1',
            'l4-z' => '-1',
            'l4-hp-x' => '2',
            'l4-hp-y' => '1',
            'l4-hp-z' => '-1',
        ];
            $ringkas = ['l3-kiri' => ['3x']];
        } elseif ($blok === 'latA') {
            $exact = [
            'lat14a-11' => '2',
            'lat14a-12' => '3',
            'lat14a-13' => '-1',
            'lat14a-21' => '4',
            'lat14a-22' => '-1',
            'lat14a-23' => '2',
            'lat14a-31' => '-1',
            'lat14a-32' => '2',
            'lat14a-33' => '3',
        ];
        } elseif ($blok === 'latB') {
            $lower = [
            'lat14b-x1' => 'x',
            'lat14b-x2' => 'y',
            'lat14b-x3' => 'z',
            'lat14b-b1' => '5',
            'lat14b-b2' => '-1',
            'lat14b-b3' => '4',
        ];
        } else {
            $exact = [
            'l14c-1a-11' => '3',
            'l14c-1a-12' => '-2',
            'l14c-1a-13' => '-1',
            'l14c-1a-21' => '4',
            'l14c-1a-22' => '5',
            'l14c-1a-23' => '3',
            'l14c-1a-31' => '7',
            'l14c-1a-32' => '3',
            'l14c-1a-33' => '2',
            'l14c-1b-11' => '2',
            'l14c-1b-12' => '0',
            'l14c-1b-13' => '2',
            'l14c-1b-14' => '1',
            'l14c-1b-21' => '3',
            'l14c-1b-22' => '-2',
            'l14c-1b-23' => '4',
            'l14c-1b-24' => '-1',
            'l14c-1b-31' => '6',
            'l14c-1b-32' => '1',
            'l14c-1b-33' => '-1',
            'l14c-1b-34' => '0',
            'l14c-1c-11' => '2',
            'l14c-1c-12' => '3',
            'l14c-1c-13' => '-1',
            'l14c-1c-14' => '5',
            'l14c-1c-21' => '4',
            'l14c-1c-22' => '-1',
            'l14c-1c-23' => '2',
            'l14c-1c-24' => '-1',
            'l14c-1c-31' => '-1',
            'l14c-1c-32' => '2',
            'l14c-1c-33' => '3',
            'l14c-1c-34' => '4',
            'l14c-1d-11' => '1',
            'l14c-1d-12' => '2',
            'l14c-1d-13' => '0',
            'l14c-1d-14' => '-1',
            'l14c-1d-15' => '2',
            'l14c-1d-16' => '1',
            'l14c-1d-21' => '0',
            'l14c-1d-22' => '3',
            'l14c-1d-23' => '1',
            'l14c-1d-24' => '0',
            'l14c-1d-25' => '-1',
            'l14c-1d-26' => '2',
            'l14c-1d-31' => '0',
            'l14c-1d-32' => '0',
            'l14c-1d-33' => '1',
            'l14c-1d-34' => '7',
            'l14c-1d-35' => '0',
            'l14c-1d-36' => '1',
            'l14c-1e-11' => '1',
            'l14c-1e-12' => '0',
            'l14c-1e-13' => '0',
            'l14c-1e-14' => '1',
            'l14c-1e-21' => '0',
            'l14c-1e-22' => '1',
            'l14c-1e-23' => '0',
            'l14c-1e-24' => '2',
            'l14c-1e-31' => '0',
            'l14c-1e-32' => '0',
            'l14c-1e-33' => '1',
            'l14c-1e-34' => '3',
        ];
            $persamaan = [
            'l14c-2a-1' => '2x=0',
            'l14c-2a-2' => '3x-4y=0',
            'l14c-2a-3' => 'y=1',
            'l14c-2b-1' => '7w+2x+y-3z=5',
            'l14c-2b-2' => 'w+2x+4y=1',
            'l14c-2c-1' => 'x-2y=8',
            'l14c-2c-2' => '3y+z=4',
            'l14c-2c-3' => '2x-5z=-1',
            'l14c-2d-1' => '3x-2z=5',
            'l14c-2d-2' => '7x+y+4z=-3',
            'l14c-2d-3' => '-2y+z=7',
            'l14c-2e-1' => 'w=7',
            'l14c-2e-2' => 'x=-2',
            'l14c-2e-3' => 'y=3',
            'l14c-2e-4' => 'z=4',
        ];
        }

        $ids = array_keys($exact + $lower + $ringkas + $ordo + $persamaan);
        if ($cekWajib) {
            $ids = array_merge($ids, ['cek-0', 'cek-1', 'cek-2', 'cek-3']);
        }
        $pilihan = [
            'latA-jenis' => ['', 'Homogen', 'Non-homogen'],
            'latB-jenis' => ['', 'Homogen', 'Non-homogen'],
            'akt12-jenis' => ['', 'Homogen', 'Non-homogen'],
            'lat13-1' => ['', 'Berpotongan', 'Berimpit', 'Sejajar'],
            'lat13-2' => ['', 'Berpotongan', 'Berimpit', 'Sejajar'],
            'lat13-3' => ['', 'Konsisten', 'Tidak Konsisten'],
            'akt13-1a' => ['', 'memiliki solusi tunggal', 'memiliki banyak solusi', 'tidak memiliki solusi'],
            'akt13-1b' => ['', 'konsisten', 'tidak konsisten'],
            'akt13-2a' => ['', 'memiliki solusi tunggal', 'memiliki banyak solusi', 'tidak memiliki solusi'],
            'akt13-2b' => ['', 'konsisten', 'tidak konsisten'],
            'akt13-3' => ['', 'Memiliki solusi tunggal', 'Memiliki banyak solusi', 'Tidak memiliki solusi'],
        ];
        foreach ($jawaban as $id => $nilai) {
            if (!in_array($id, $ids, true)
                || (isset($pilihan[$id]) && !in_array($nilai ?? '', $pilihan[$id], true))
                || (str_starts_with($id, 'cek-') && !in_array($nilai, ['0', '1'], true))) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas atau pilihan jawaban tidak valid.']);
            }
        }
        if (!$periksa) return null;

        $trim = fn ($v) => preg_replace('/\A[\s\x{FEFF}]+|[\s\x{FEFF}]+\z/u', '', (string) $v);
        $rapat = fn ($v) => mb_strtolower(preg_replace('/[\s\x{FEFF}]+/u', '', (string) $v));
        foreach (array_keys($exact + $lower + $ringkas + $ordo + $persamaan) as $id) {
            if ($trim($jawaban[$id] ?? '') === '') return null;
        }

        $poin = 0;
        foreach ($exact as $id => $nilai) {
            $poin += (int) ($trim($jawaban[$id]) === $nilai);
        }
        foreach ($lower as $id => $nilai) {
            $poin += (int) (mb_strtolower($trim($jawaban[$id])) === $nilai);
        }
        foreach ($ringkas as $id => $nilai) {
            $poin += (int) in_array($rapat($jawaban[$id]), $nilai, true);
        }
        foreach ($ordo as $id => $nilai) {
            $poin += (int) in_array(str_replace('×', 'x', $rapat($jawaban[$id])), $nilai, true);
        }
        foreach ($persamaan as $id => $nilai) {
            $s = preg_replace('/[+\-]?0[vwxyz]/', '', $rapat($jawaban[$id]));
            $s = preg_replace('/^\+/', '', $s);
            $s = preg_replace('/=\+/', '=', $s);
            $s = preg_replace('/(^|[=+\-])1([vwxyz])/', '$1$2', $s);
            $poin += (int) ($s === $nilai);
        }

        $dipilih = [];
        if ($cekWajib) {
            foreach (['0', '1', '2', '3'] as $id) {
                if (($jawaban['cek-' . $id] ?? '0') === '1') $dipilih[] = $id;
            }
            if (!$dipilih) return null;
            if ($jenis === 'latihan' && $dipilih !== $cekBenar) return null;
            if ($jenis === 'aktivitas') {
                $poin += max(0, count(array_intersect($dipilih, $cekBenar)) - count(array_diff($dipilih, $cekBenar)));
            }
        }

        if ($jenis === 'latihan') {
            return $poin === count($exact + $lower + $ringkas + $ordo + $persamaan)
                ? ['selesai' => true, 'jawaban' => $jawaban] : null;
        }

        $nilai = (int) round(($poin / $total) * 100);
        return $nilai >= 70 ? ['selesai' => true, 'nilai' => $nilai, 'jawaban' => $jawaban] : null;
    }

    // Pemeriksaan ulang server untuk Subbab 2.2. Kunci mengikuti isian pada Blade.
    private function periksaPengerjaan22(string $jenis, ?string $blok, array $jawaban, bool $periksa): ?array
    {
        $notasi = [];
        if ($jenis === 'latihan') {
            $angka = match ($blok) {
                '22-1' => [
                    'lat-22-1-1' => '1',
                    'lat-22-1-2' => '2',
                    'lat-22-1-3' => '1',
                    'lat-22-1-4' => '1',
                    'lat-22-1-5' => '1',
                    'lat-22-1-6' => '9',
                ],
                '22-2' => [
                    'lat-22-2-1' => '0',
                    'lat-22-2-2' => '1',
                    'lat-22-2-3' => '4',
                    'lat-22-2-4' => '0',
                    'lat-22-2-5' => '1',
                    'lat-22-2-6' => '4',
                    'lat-22-2-7' => '0',
                    'lat-22-2-8' => '2/3',
                    'lat-22-2-9' => '4',
                    'lat-22-2-10' => '0',
                    'lat-22-2-11' => '1',
                    'lat-22-2-12' => '6',
                    'lat-22-2-13' => '0',
                    'lat-22-2-14' => '1',
                    'lat-22-2-15' => '6',
                ],
                '22-3' => [
                    'lat-22-3-1' => '2',
                    'lat-22-3-2' => '1',
                    'lat-22-3-3' => '-1',
                    'lat-22-3-4' => '3',
                    'lat-22-3-5' => '-2',
                    'lat-22-3-6' => '-2',
                    'lat-22-3-7' => '-2',
                    'lat-22-3-8' => '-12',
                    'lat-22-3-9' => '2',
                    'lat-22-3-10' => '1',
                    'lat-22-3-11' => '-1',
                    'lat-22-3-12' => '3',
                    'lat-22-3-13' => '0',
                    'lat-22-3-14' => '-1',
                    'lat-22-3-15' => '-3',
                    'lat-22-3-16' => '-9',
                    'lat-22-3-17' => '0',
                    'lat-22-3-18' => '-1',
                    'lat-22-3-19' => '-3',
                    'lat-22-3-20' => '-9',
                    'lat-22-3-21' => '1/2',
                    'lat-22-3-22' => '3',
                    'lat-22-3-23' => '1',
                    'lat-22-3-24' => '4',
                    'lat-22-3-25' => '-1/2',
                    'lat-22-3-26' => '-1',
                    'lat-22-3-27' => '1/2',
                    'lat-22-3-28' => '-2',
                    'lat-22-3-29' => '1/2',
                    'lat-22-3-30' => '3',
                    'lat-22-3-31' => '1',
                    'lat-22-3-32' => '4',
                    'lat-22-3-33' => '0',
                    'lat-22-3-34' => '2',
                    'lat-22-3-35' => '3/2',
                    'lat-22-3-36' => '2',
                    'lat-22-3-37' => '0',
                    'lat-22-3-38' => '2',
                    'lat-22-3-39' => '3/2',
                    'lat-22-3-40' => '2',
                ],
                default => [],
            };
        } else {
            $angka = [
                'akt21-s1-b1' => '1',
                'akt21-s1-b2' => '3',
                'akt21-s1-m-0-0' => '1',
                'akt21-s1-m-0-1' => '4',
                'akt21-s1-m-0-2' => '2',
                'akt21-s1-m-0-3' => '7',
                'akt21-s1-m-1-0' => '3',
                'akt21-s1-m-1-1' => '-1',
                'akt21-s1-m-1-2' => '5',
                'akt21-s1-m-1-3' => '2',
                'akt21-s1-m-2-0' => '0',
                'akt21-s1-m-2-1' => '2',
                'akt21-s1-m-2-2' => '-1',
                'akt21-s1-m-2-3' => '4',
                'akt21-s2-bi' => '2',
                'akt21-s2-k' => '-1/3',
                'akt21-s2-l1k' => '-1/3',
                'akt21-s2-l1-0' => '0',
                'akt21-s2-l1-1' => '-3',
                'akt21-s2-l1-2' => '6',
                'akt21-s2-l1-3' => '-9',
                'akt21-s2-l2-0' => '0',
                'akt21-s2-l2-1' => '1',
                'akt21-s2-l2-2' => '-2',
                'akt21-s2-l2-3' => '3',
                'akt21-s2-m-0-0' => '1',
                'akt21-s2-m-0-1' => '3',
                'akt21-s2-m-0-2' => '-4',
                'akt21-s2-m-0-3' => '7',
                'akt21-s2-m-1-0' => '0',
                'akt21-s2-m-1-1' => '1',
                'akt21-s2-m-1-2' => '-2',
                'akt21-s2-m-1-3' => '3',
                'akt21-s2-m-2-0' => '2',
                'akt21-s2-m-2-1' => '1',
                'akt21-s2-m-2-2' => '5',
                'akt21-s2-m-2-3' => '4',
                'akt21-s3-bi' => '2',
                'akt21-s3-k' => '-4/3',
                'akt21-s3-l1k' => '-4/3',
                'akt21-s3-l1-0' => '0',
                'akt21-s3-l1-1' => '-3/4',
                'akt21-s3-l1-2' => '3',
                'akt21-s3-l1-3' => '-6',
                'akt21-s3-l2-0' => '0',
                'akt21-s3-l2-1' => '1',
                'akt21-s3-l2-2' => '-4',
                'akt21-s3-l2-3' => '8',
                'akt21-s3-m-0-0' => '1',
                'akt21-s3-m-0-1' => '2',
                'akt21-s3-m-0-2' => '-1',
                'akt21-s3-m-0-3' => '5',
                'akt21-s3-m-1-0' => '0',
                'akt21-s3-m-1-1' => '1',
                'akt21-s3-m-1-2' => '-4',
                'akt21-s3-m-1-3' => '8',
                'akt21-s3-m-2-0' => '-2',
                'akt21-s3-m-2-1' => '1',
                'akt21-s3-m-2-2' => '4',
                'akt21-s3-m-2-3' => '8',
                'akt21-s4-bi' => '2',
                'akt21-s4-bj' => '1',
                'akt21-s4-k' => '-3',
                'akt21-s4-l1k' => '-3',
                'akt21-s4-l1a-0' => '1',
                'akt21-s4-l1a-1' => '4',
                'akt21-s4-l1a-2' => '2',
                'akt21-s4-l1a-3' => '7',
                'akt21-s4-l1b-0' => '3',
                'akt21-s4-l1b-1' => '-2',
                'akt21-s4-l1b-2' => '1',
                'akt21-s4-l1b-3' => '5',
                'akt21-s4-l2a-0' => '-3',
                'akt21-s4-l2a-1' => '-12',
                'akt21-s4-l2a-2' => '-6',
                'akt21-s4-l2a-3' => '-21',
                'akt21-s4-l2b-0' => '3',
                'akt21-s4-l2b-1' => '-2',
                'akt21-s4-l2b-2' => '1',
                'akt21-s4-l2b-3' => '5',
                'akt21-s4-l3-0' => '0',
                'akt21-s4-l3-1' => '-14',
                'akt21-s4-l3-2' => '-5',
                'akt21-s4-l3-3' => '-16',
                'akt21-s4-m-0-0' => '1',
                'akt21-s4-m-0-1' => '4',
                'akt21-s4-m-0-2' => '2',
                'akt21-s4-m-0-3' => '7',
                'akt21-s4-m-1-0' => '0',
                'akt21-s4-m-1-1' => '-14',
                'akt21-s4-m-1-2' => '-5',
                'akt21-s4-m-1-3' => '-16',
                'akt21-s4-m-2-0' => '0',
                'akt21-s4-m-2-1' => '1',
                'akt21-s4-m-2-2' => '3',
                'akt21-s4-m-2-3' => '-1',
                'akt21-s5-bi' => '3',
                'akt21-s5-bj' => '1',
                'akt21-s5-k' => '2/3',
                'akt21-s5-l1k' => '2/3',
                'akt21-s5-l1a-0' => '1',
                'akt21-s5-l1a-1' => '6',
                'akt21-s5-l1a-2' => '2',
                'akt21-s5-l1a-3' => '-3',
                'akt21-s5-l1b-0' => '-2/3',
                'akt21-s5-l1b-1' => '3',
                'akt21-s5-l1b-2' => '4',
                'akt21-s5-l1b-3' => '2',
                'akt21-s5-l2a-0' => '2/3',
                'akt21-s5-l2a-1' => '4',
                'akt21-s5-l2a-2' => '4/3',
                'akt21-s5-l2a-3' => '-2',
                'akt21-s5-l2b-0' => '-2/3',
                'akt21-s5-l2b-1' => '3',
                'akt21-s5-l2b-2' => '4',
                'akt21-s5-l2b-3' => '2',
                'akt21-s5-l3-0' => '0',
                'akt21-s5-l3-1' => '7',
                'akt21-s5-l3-2' => '16/3',
                'akt21-s5-l3-3' => '0',
                'akt21-s5-m-0-0' => '1',
                'akt21-s5-m-0-1' => '6',
                'akt21-s5-m-0-2' => '2',
                'akt21-s5-m-0-3' => '-3',
                'akt21-s5-m-1-0' => '0',
                'akt21-s5-m-1-1' => '5',
                'akt21-s5-m-1-2' => '1',
                'akt21-s5-m-1-3' => '4',
                'akt21-s5-m-2-0' => '0',
                'akt21-s5-m-2-1' => '7',
                'akt21-s5-m-2-2' => '16/3',
                'akt21-s5-m-2-3' => '0',
            ];
            $notasi = [
                'akt21-s1-notasi' => 'B1<->B3|B3<->B1',
                'akt21-s2-notasi' => 'B2<--1/3B2|B2<-(-1/3)B2',
                'akt21-s3-notasi' => 'B2<--4/3B2|B2<-(-4/3)B2',
                'akt21-s4-notasi' => 'B2<--3B1+B2|B2<-B2-3B1|B2<-B2+(-3)B1',
                'akt21-s5-notasi' => 'B3<-2/3B1+B3|B3<-B3+2/3B1',
            ];
        }

        $kunci = $angka + $notasi;
        foreach ($jawaban as $id => $nilai) {
            if (!array_key_exists($id, $kunci)) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas isian OBE tidak valid.']);
            }
        }

        if (!$periksa) return null;

        foreach ($kunci as $id => $nilai) {
            if (preg_replace('/[\s\x{FEFF}]+/u', '', (string) ($jawaban[$id] ?? '')) === '') {
                return null;
            }
        }

        $benar = 0;
        foreach ($angka as $id => $nilai) {
            $a = $this->angkaPengerjaanObe($jawaban[$id]);
            $b = $this->angkaPengerjaanObe($nilai);
            if ($a !== null && $b !== null && abs($a - $b) < 1e-6) $benar++;
        }
        foreach ($notasi as $id => $nilai) {
            $user = $this->notasiPengerjaanObe($jawaban[$id]);
            $alternatif = array_map(fn ($v) => $this->notasiPengerjaanObe($v), explode('|', $nilai));
            if ($user !== '' && in_array($user, $alternatif, true)) $benar++;
        }

        if ($jenis === 'latihan') {
            return $benar === count($kunci) ? ['selesai' => true, 'jawaban' => $jawaban] : null;
        }

        $nilai = (int) round(($benar / count($kunci)) * 100);
        return $nilai >= 70 ? ['selesai' => true, 'nilai' => $nilai, 'jawaban' => $jawaban] : null;
    }

    // Konversi angka terbatas, tanpa menjalankan ekspresi dari pengguna.
    private function angkaPengerjaanObe(?string $nilai): ?float
    {
        $s = str_replace(',', '.', preg_replace('/[\s\x{FEFF}]+/u', '', (string) $nilai));
        if ($s === '') return null;

        if (preg_match('/\A(-?\d+)\/(-?\d+)\z/', $s, $bagian)) {
            $pembilang = (float) $bagian[1];
            $penyebut = (float) $bagian[2];
            if (!is_finite($pembilang) || !is_finite($penyebut) || $penyebut == 0.0) return null;
            $hasil = $pembilang / $penyebut;
        } elseif (preg_match('/\A0[xX][0-9a-fA-F]+\z/', $s)) {
            $hasil = (float) hexdec(substr($s, 2));
        } elseif (preg_match('/\A0[bB][01]+\z/', $s)) {
            $hasil = (float) bindec(substr($s, 2));
        } elseif (preg_match('/\A0[oO][0-7]+\z/', $s)) {
            $hasil = (float) octdec(substr($s, 2));
        } elseif (is_numeric($s)) {
            $hasil = (float) $s;
        } else {
            return null;
        }

        return is_finite($hasil) ? $hasil : null;
    }

    private function persamaanPengerjaanObe(?string $isi, string $kunci): bool
    {
        $bersihkan = fn ($s) => str_replace(['₁', '₂', '₃', '₄'], ['1', '2', '3', '4'],
            preg_replace('/[\s\x{FEFF}_]+/u', '', mb_strtolower((string) $s)));
        $u = explode('=', $bersihkan($isi));
        $k = explode('=', $bersihkan($kunci));
        if (count($u) !== 2 || count($k) !== 2 || $u[0] !== $k[0]) return false;
        $a = $this->angkaPengerjaanObe($u[1]);
        $b = $this->angkaPengerjaanObe($k[1]);
        return $a !== null && $b !== null && abs($a - $b) < 1e-6;
    }

    private function notasiPengerjaanObe(?string $nilai): string
    {
        $s = mb_strtoupper((string) $nilai);
        $s = preg_replace('/[\s\x{FEFF}_]+/u', '', $s);
        $s = str_replace(['↔', '⇔', '<=>'], '<->', $s);
        $s = str_replace(['←', '⇐', '<='], '<-', $s);
        return preg_replace('/R(\d)/', 'B$1', $s);
    }

    private function periksaLatihanBab3(string $kode, array $jawaban, bool $periksa): ?array
    {
        $kunci = $kode === '3.1'
            ? [
                'A' => 'eselon',
                'B' => 'bukan',
                'C' => 'bukan',
                'D' => 'eselon',
                'E' => 'bukan',
            ]
            : [
                'lat-33-1' => '-21',
                'lat-33-2' => '4',
                'lat-33-3' => '4',
                'lat-33-4' => '4',
                'lat-33-5' => '15',
                'lat-33-6' => '4',
                'lat-33-7' => '11',
                'lat-33-8' => '11',
                'lat-33-9' => '4',
                'lat-33-10' => '11',
                'lat-33-11' => '8',
                'lat-33-12' => '14',
                'lat-33-13' => '15',
                'lat-33-14' => '14',
                'lat-33-15' => '1',
                'lat-33-16' => '1/3',
                'lat-33-17' => '11/3',
                'lat-33-18' => '4/3',
                'lat-33-19' => '5/3',
            ];

        foreach ($jawaban as $id => $nilai) {
            if (!array_key_exists($id, $kunci)
                || ($kode === '3.1' && !in_array($nilai, ['asal', 'eselon', 'bukan'], true))) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas atau isi jawaban latihan tidak valid.']);
            }
        }

        if (!$periksa) return null;

        foreach ($kunci as $id => $nilai) {
            if ($kode === '3.1') {
                if (($jawaban[$id] ?? null) !== $nilai) return null;
            } else {
                $a = $this->angkaPengerjaanObe($jawaban[$id] ?? null);
                $b = $this->angkaPengerjaanObe($nilai);
                if ($a === null || $b === null || abs($a - $b) >= 1e-6) return null;
            }
        }

        return ['selesai' => true, 'jawaban' => $jawaban];
    }

    private function periksaLatihan41(array $jawaban, bool $periksa): ?array
    {
        $kunci = [
            'A' => 'tereduksi',
            'B' => 'bukan',
            'C' => 'tereduksi',
            'D' => 'bukan',
            'E' => 'tereduksi',
        ];

        foreach ($jawaban as $id => $nilai) {
            if (!array_key_exists($id, $kunci)
                || !in_array($nilai, ['asal', 'tereduksi', 'bukan'], true)) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas atau isi jawaban latihan tidak valid.']);
            }
        }

        if (!$periksa) return null;

        foreach ($kunci as $id => $nilai) {
            if (($jawaban[$id] ?? null) !== $nilai) return null;
        }

        return ['selesai' => true, 'jawaban' => $jawaban];
    }

    // Kunci per tahap mengikuti urutan isian Blade, termasuk isian hasil perulangan matriks.
    private function periksaPengerjaanBertahap3(string $jenis, array $jawaban, bool $periksa, string $kode): ?array
    {
        if ($kode === '4.3' && $jenis === 'latihan') {
            $mcq = [];
            $kunci = [
                1 => [
                    ['persamaan', 'x1 = 1/3'],
                    ['persamaan', 'x2 = 11/3'],
                    ['persamaan', 'x3 = 4/3'],
                    ['persamaan', 'x4 = 5/3'],
                    ['angka', '1/3'],
                    ['angka', '11/3'],
                    ['angka', '4/3'],
                    ['angka', '5/3'],
                ],
            ];
            $jumlahTahap = 1;
        } elseif ($kode === '4.3' && $jenis === 'aktivitas') {
            $mcq = [1 => 'a', 2 => 'b', 3 => 'b', 4 => 'a', 5 => 'b'];
            $kunci = [
                2 => [
                    ['notasi', 'B2 <- 1B3 + B2|B2 <- B3 + B2|B2<-1B3+B2|B2<-B3+B2|B2<-B2+B3|B2<-B2+1B3'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                ],
                3 => [
                    ['notasi', 'B1 <- 1/2B3 + B1|B1 <- 0.5B3 + B1|B1<-1/2B3+B1|B1<-0.5B3+B1|B1<-B1+1/2B3|B1<-B1+0.5B3'],
                    ['angka', '1/2'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1/2'],
                    ['angka', '1/2'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                ],
                5 => [
                    ['notasi', 'B1 <- -1B2 + B1|B1 <- -B2 + B1|B1<--1B2+B1|B1<--B2+B1|B1<-B1-B2|B1<-B1-1B2'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '0'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '5/2'],
                    ['angka', '0'],
                    ['angka', '1'],
                ],
            ];
            $jumlahTahap = 5;
        } elseif ($kode === '4.2') {
            $mcq = [1 => 'a', 2 => 'b', 3 => 'a', 4 => 'b', 5 => 'a', 6 => 'b', 7 => 'b', 8 => 'a', 9 => 'b'];
            $kunci = [
                2 => [
                    ['angka', '-5'],
                    ['angka', '5'],
                    ['notasi', 'B3 <- 5B4 + B3|B3<-5B4+B3|B3<-B3+5B4'],
                    ['angka', '5'],
                    ['angka', '5'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '5'],
                    ['angka', '25/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                ],
                4 => [
                    ['angka', '-1'],
                    ['angka', '1'],
                    ['notasi', 'B1 <- 1B4 + B1|B1 <- B4 + B1|B1<-1B4+B1|B1<-B4+B1|B1<-B1+B4|B1<-B1+1B4'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '5/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '2'],
                    ['angka', '0'],
                    ['angka', '20/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '2'],
                    ['angka', '0'],
                    ['angka', '20/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                ],
                6 => [
                    ['angka', '1'],
                    ['angka', '-1'],
                    ['notasi', 'B2 <- -1B3 + B2|B2 <- -B3 + B2|B2<--1B3+B2|B2<--B3+B2|B2<-B2-B3|B2<-B2-1B3'],
                    ['angka', '-1'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '-4/3'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '11/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '2'],
                    ['angka', '0'],
                    ['angka', '20/3'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '11/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                ],
                7 => [
                    ['angka', '2'],
                    ['angka', '-2'],
                    ['notasi', 'B1 <- -2B3 + B1|B1<--2B3+B1|B1<-B1-2B3|B1<-B1+(-2)B3'],
                    ['angka', '-2'],
                    ['angka', '-2'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '2'],
                    ['angka', '0'],
                    ['angka', '20/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '-2'],
                    ['angka', '0'],
                    ['angka', '-8/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '2'],
                    ['angka', '0'],
                    ['angka', '20/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '4'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '4'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '11/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                ],
                9 => [
                    ['angka', '1'],
                    ['angka', '-1'],
                    ['notasi', 'B1 <- -1B2 + B1|B1 <- -B2 + B1|B1<--1B2+B1|B1<--B2+B1|B1<-B1-B2|B1<-B1-1B2'],
                    ['angka', '-1'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '11/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '4'],
                    ['angka', '0'],
                    ['angka', '-1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '-11/3'],
                    ['angka', '1'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '4'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1/3'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1/3'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '11/3'],
                    ['angka', '0'],
                    ['angka', '0'],
                    ['angka', '1'],
                    ['angka', '0'],
                    ['angka', '4/3'],
                ],
            ];
            $jumlahTahap = 9;
        } elseif ($jenis === 'latihan') {
            $mcq = [1 => 'a', 2 => 'b', 3 => 'b', 4 => 'b', 5 => 'b', 6 => 'b', 7 => 'a', 8 => 'b', 9 => 'b', 10 => 'b'];
            $kunci = [
            2 => [
                ['angka', '-1'],
                ['angka', '1'],
                ['notasi', 'B2 <- 1B1 + B2|B2 <- B1 + B2|B2<-1B1+B2|B2<-B1+B2|B2<-B2+B1|B2<-B2+1B1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '2'],
                ['angka', '-1'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '15'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '15'],
            ],
            3 => [
                ['angka', '2'],
                ['angka', '-2'],
                ['notasi', 'B3 <- -2B1 + B3|B3<--2B1+B3|B3<-B3-2B1|B3<-B3+(-2)B1'],
                ['angka', '-2'],
                ['angka', '-2'],
                ['angka', '-2'],
                ['angka', '-2'],
                ['angka', '-4'],
                ['angka', '2'],
                ['angka', '-10'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '-2'],
                ['angka', '5'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '15'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '-2'],
                ['angka', '5'],
                ['angka', '2'],
            ],
            4 => [
                ['angka', '1'],
                ['angka', '-1'],
                ['notasi', 'B4 <- -1B1 + B4|B4 <- -B1 + B4|B4<--1B1+B4|B4<--B1+B4|B4<-B4-B1|B4<-B4-1B1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '-2'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '15'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '-2'],
                ['angka', '5'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            5 => [
                ['angka', '3'],
                ['angka', '1/3'],
                ['notasi', 'B2 <- 1/3B2|B2<-1/3B2|B2<-(1/3)B2'],
                ['angka', '1/3'],
                ['angka', '1/3'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '-2'],
                ['angka', '5'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            6 => [
                ['angka', '-1'],
                ['angka', '1'],
                ['notasi', 'B3 <- 1B2 + B3|B3 <- B2 + B3|B3<-1B2+B3|B3<-B2+B3|B3<-B3+B2|B3<-B3+1B2'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '5'],
                ['angka', '7'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '5'],
                ['angka', '7'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            8 => [
                ['angka', '-1'],
                ['angka', '-1'],
                ['notasi', 'B3 <- -1B3|B3 <- -B3|B3<--1B3|B3<--B3'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '-7'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '-7'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-1'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            9 => [
                ['angka', '-1'],
                ['angka', '1'],
                ['notasi', 'B4 <- 1B3 + B4|B4 <- B3 + B4|B4<-1B3+B4|B4<-B3+B4|B4<-B4+B3|B4<-B4+1B3'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '-7'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '-5'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '-7'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '-5'],
            ],
            10 => [
                ['angka', '-3'],
                ['angka', '-1/3'],
                ['notasi', 'B4 <- -1/3B4|B4<--1/3B4|B4<-(-1/3)B4'],
                ['angka', '-1/3'],
                ['angka', '-1/3'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '5/3'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-5'],
                ['angka', '-7'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '5/3'],
            ],
        ];
            $jumlahTahap = 10;
        } else {
            $mcq = [1 => 'b', 2 => 'b', 3 => 'b', 4 => 'b', 5 => 'b', 6 => 'b'];
            $kunci = [
            1 => [
                ['notasi', 'B1 <- 1/2B1|B1<-1/2B1|B1<-(1/2)B1'],
                ['angka', '1/2'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
            ],
            2 => [
                ['notasi', 'B2 <- -4B1 + B2|B2<--4B1+B2|B2<-B2-4B1|B2<-B2+(-4)B1'],
                ['angka', '-4'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '-4'],
                ['angka', '-4'],
                ['angka', '2'],
                ['angka', '-8'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '3'],
                ['angka', '3'],
            ],
            3 => [
                ['notasi', 'B3 <- 2B1 + B3|B3<-2B1+B3|B3<-B3+2B1'],
                ['angka', '2'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '-1'],
                ['angka', '4'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            4 => [
                ['notasi', 'B2 <- -1/3B2|B2<--1/3B2|B2<-(-1/3)B2'],
                ['angka', '-1/3'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '2'],
                ['angka', '2'],
            ],
            5 => [
                ['notasi', 'B3 <- -3B2 + B3|B3<--3B2+B3|B3<-B3-3B2|B3<-B3+(-3)B2'],
                ['angka', '-3'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '-3'],
                ['angka', '3'],
                ['angka', '3'],
                ['angka', '0'],
                ['angka', '3'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '5'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '5'],
            ],
            6 => [
                ['notasi', 'B3 <- 1/5B3|B3<-1/5B3|B3<-(1/5)B3'],
                ['angka', '1/5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '5'],
                ['angka', '5'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
            ],
            7 => [
                ['angka', '0'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '1'],
                ['angka', '-1'],
                ['angka', '-1'],
                ['angka', '1'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '1'],
                ['angka', '-1/2'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '0'],
                ['angka', '1'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '2'],
                ['angka', '4'],
                ['angka', '5'],
                ['angka', '5/2'],
                ['angka', '0'],
                ['angka', '1'],
            ],
        ];
            $jumlahTahap = 7;
        }

        $terpakai = [];
        $poin = 0;
        $total = count($mcq);
        foreach ($kunci as $fields) $total += count($fields);
        $tuntas = true;
        $trim = fn ($v) => preg_replace('/\A[\s\x{FEFF}]+|[\s\x{FEFF}]+\z/u', '', (string) $v);

        for ($s = 1; $s <= $jumlahTahap; $s++) {
            if (isset($mcq[$s])) {
                $lulusMcq = false;
                for ($n = 1; $n <= 2; $n++) {
                    $id = "m-$s-$n";
                    if (!array_key_exists($id, $jawaban)) break;
                    $pilihan = $jawaban[$id];
                    abort_unless(in_array($pilihan, ['a', 'b'], true), 422);
                    $terpakai[$id] = true;
                    if ($pilihan === $mcq[$s]) {
                        $poin++;
                        $lulusMcq = true;
                        break;
                    }
                    if ($n === 2) $lulusMcq = true;
                }
                if (!$lulusMcq) {
                    $tuntas = false;
                    break;
                }
            }

            $fields = $kunci[$s] ?? [];
            if (!$fields) continue;
            $benar = [];
            $nilaiTerkunci = [];
            $lulusIsian = false;

            for ($n = 1; $n <= 2; $n++) {
                if (!array_key_exists("i-$s-$n-0", $jawaban)) break;

                foreach ($fields as $idx => [$tipe, $nilai]) {
                    $id = "i-$s-$n-$idx";
                    $isi = $jawaban[$id] ?? null;
                    abort_if($trim($isi) === '', 422);
                    $terpakai[$id] = true;
                    if (isset($benar[$idx])) {
                        abort_unless($isi === $nilaiTerkunci[$idx], 422);
                        continue;
                    }

                    if ($tipe === 'persamaan') {
                        $cocok = $this->persamaanPengerjaanObe($isi, $nilai);
                    } elseif ($tipe === 'notasi') {
                        $normal = $this->notasiPengerjaanObe($isi);
                        $alternatif = array_map(fn ($v) => $this->notasiPengerjaanObe($v), explode('|', $nilai));
                        $cocok = $normal !== '' && in_array($normal, $alternatif, true);
                    } else {
                        $a = $this->angkaPengerjaanObe($isi);
                        $b = $this->angkaPengerjaanObe($nilai);
                        $cocok = $a !== null && $b !== null && abs($a - $b) < 1e-6;
                    }

                    if ($cocok) {
                        $benar[$idx] = true;
                        $nilaiTerkunci[$idx] = $isi;
                        $poin++;
                    }
                }

                if (count($benar) === count($fields) || $n === 2) {
                    $lulusIsian = true;
                    break;
                }
            }

            if (!$lulusIsian) {
                // Hanya isian aktif yang belum dikunci boleh menjadi draf.
                foreach ($fields as $idx => $field) {
                    $id = "d-$s-$idx";
                    if (!isset($benar[$idx]) && array_key_exists($id, $jawaban)) $terpakai[$id] = true;
                }
                $tuntas = false;
                break;
            }
        }

        // Tolak data langkah mendatang, percobaan tambahan, dan kunci yang tidak dikenal.
        abort_if(count($terpakai) !== count($jawaban), 422);
        if (!$periksa || !$tuntas) return null;

        if ($jenis === 'latihan') {
            return ['selesai' => true, 'jawaban' => $jawaban];
        }
        $nilai = (int) round(($poin / $total) * 100);
        return $nilai >= 70 ? ['selesai' => true, 'nilai' => $nilai, 'jawaban' => $jawaban] : null;
    }
}
