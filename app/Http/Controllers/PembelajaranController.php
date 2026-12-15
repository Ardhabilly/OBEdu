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

        // Subbab percontohan: hasil latihan dan aktivitas harus terverifikasi di server.
        if ($subbab->kode_subbab === '1.1') {
            $progres = $mahasiswa->progresBelajar()->where('subbab_id', $subbab->id)->firstOrFail();
            if ($progres->status !== 'selesai'
                && (!($progres->data_latihan['hasil']['selesai'] ?? false)
                    || !($progres->data_aktivitas['hasil']['selesai'] ?? false)
                    || ($progres->data_aktivitas['hasil']['nilai'] ?? 0) < 70)) {
                return redirect()->route('pembelajaran.subbab', $subbab->id)
                    ->with('peringatan', 'Selesaikan latihan dan aktivitas serta pastikan hasilnya tersimpan sebelum melanjutkan.');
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

    public function ambilPengerjaan(Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $progres = ProgresBelajar::where('pengguna_id', auth()->id())
            ->where('subbab_id', $subbab->id)
            ->firstOrFail();
        $data = $progres->{$kolom} ?? [];

        return response()->json([
            'versi' => $data['versi'] ?? 0,
            'jawaban' => $data['draf']['jawaban'] ?? [],
            'hasil' => $data['hasil'] ?? null,
        ])->header('Cache-Control', 'no-store');
    }

    public function simpanPengerjaan(Request $request, Subbab $subbab, string $jenis): JsonResponse
    {
        $kolom = $this->kolomPengerjaan($subbab, $jenis);
        $valid = $request->validate([
            'versi' => ['required', 'integer', 'min:0'],
            'periksa' => ['sometimes', 'boolean'],
            'jawaban' => ['present', 'array', 'max:500'],
            'jawaban.*' => ['nullable', 'string', 'max:500'],
        ]);

        foreach (array_keys($valid['jawaban']) as $kunci) {
            if (!preg_match('/\A[A-Za-z0-9_-]{1,100}\z/', (string) $kunci)) {
                throw ValidationException::withMessages(['jawaban' => 'Identitas kolom jawaban tidak valid.']);
            }
        }

        $hasilBaru = null;
        if ($subbab->kode_subbab === '1.1') {
            $hasilBaru = $this->periksaPengerjaan11($jenis, $valid['jawaban'], (bool) ($valid['periksa'] ?? false));
        }

        return DB::transaction(function () use ($subbab, $kolom, $valid, $hasilBaru) {
            $progres = ProgresBelajar::where('pengguna_id', auth()->id())
                ->where('subbab_id', $subbab->id)
                ->lockForUpdate()
                ->firstOrFail();
            $data = $progres->{$kolom} ?? [];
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

            // Hasil yang sudah diverifikasi tidak ditimpa oleh draf baru.
            if (isset($data['hasil'])) {
                return response()->json(['versi' => $versi, 'hasil' => $data['hasil']]);
            }

            $data['draf'] = ['jawaban' => $valid['jawaban']];
            if ($hasilBaru !== null) {
                $data['hasil'] = $hasilBaru;
            }
            $data['versi'] = $versi + 1;
            $progres->{$kolom} = $data;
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
}
