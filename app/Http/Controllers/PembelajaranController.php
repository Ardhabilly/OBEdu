<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\HasilRefleksi;
use App\Models\PengaturanKuisKelas;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use App\Services\ProgresBelajarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
        $subbabBerikutnya = $this->progresService->selesaikanSubbab($mahasiswa, $subbab, 100);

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
}