<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\HasilRefleksi;
use App\Models\Kelas;
use App\Models\ProgresBelajar;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use App\Models\PengaturanKuisKelas;
use App\Services\ProgresBelajarService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    public function __construct(protected ProgresBelajarService $progresService)
    {
    }

    public function dashboard(): View
    {
        $mahasiswa = auth()->user()->load('kelas.dosen');
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        $totalSubbab = Subbab::count();
        $totalSelesai = ProgresBelajar::where('pengguna_id', $mahasiswa->id)
            ->where('status', 'selesai')
            ->count();

        $rataRataKuis = RiwayatKuis::where('pengguna_id', $mahasiswa->id)->avg('skor');
        $subbabAktif = $this->progresService->ambilSubbabAktif($mahasiswa);

        return view('mahasiswa.dashboard', array_merge($sidebar, [
            'mahasiswa' => $mahasiswa,
            'totalSubbab' => $totalSubbab,
            'totalSelesai' => $totalSelesai,
            'rataRataKuis' => $rataRataKuis ? round($rataRataKuis, 1) : 0,
            'subbabAktif' => $subbabAktif,
        ]));
    }

    public function kelas(): View
    {
        $mahasiswa = auth()->user()->load(['kelas.dosen', 'kelas.mahasiswa']);
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        return view('mahasiswa.kelas', array_merge($sidebar, [
            'mahasiswa' => $mahasiswa,
            'kelas' => $mahasiswa->kelas,
        ]));
    }

    public function gabungKelas(Request $request): RedirectResponse
    {
        $request->validate([
            'token_kelas' => ['required', 'string'],
        ]);

        $token = strtoupper(trim($request->token_kelas));
        $kelas = Kelas::where('token_kelas', $token)
            ->where('status_aktif', true)
            ->first();

        if (!$kelas) {
            return back()->with([
                'judul_peringatan' => 'Verifikasi Kelas Gagal',
                'peringatan' => 'Token kelas tidak valid atau kelas sudah tidak aktif. Periksa kembali token yang diberikan oleh dosen Anda.',
            ]);
        }

        auth()->user()->update(['kelas_id' => $kelas->id]);

        if ($request->filled('redirect_subbab_id')) {
            return redirect()->route('pembelajaran.subbab', $request->redirect_subbab_id)
                ->with('sukses', 'Berhasil bergabung ke kelas ' . $kelas->nama_kelas . '. Akses kuis kini terbuka.');
        }

        return redirect()->route('mahasiswa.kelas')
            ->with('sukses', 'Berhasil bergabung ke kelas ' . $kelas->nama_kelas . ' (Tahun ' . $kelas->tahun_akademik . ').');
    }

    public function nilai(): View
    {
        $mahasiswa = auth()->user();
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        $riwayatKuis = RiwayatKuis::with('subbab.bab')
            ->where('pengguna_id', $mahasiswa->id)
            ->orderByDesc('waktu_pengerjaan')
            ->get();

        $petaRefleksi = HasilRefleksi::where('pengguna_id', $mahasiswa->id)
            ->get()
            ->keyBy('bab_id');

        $daftarBabNilai = Bab::orderBy('urutan')->get()->map(function ($bab) use ($mahasiswa, $petaRefleksi) {
            $subbabKuis = Subbab::where('bab_id', $bab->id)->where('jenis', 'kuis')->first();
            $skorTertinggi = $subbabKuis
                ? RiwayatKuis::where('pengguna_id', $mahasiswa->id)->where('subbab_id', $subbabKuis->id)->max('skor')
                : null;

            $pengaturanKuis = $subbabKuis
                ? PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbabKuis)
                : ['batas_lulus' => 70];

            $bab->skor_kuis = $skorTertinggi;
            $bab->batas_lulus = $pengaturanKuis['batas_lulus'];
            $bab->refleksi = $petaRefleksi->get($bab->id);
            return $bab;
        });

        $subbabEA = Subbab::where('jenis', 'evaluasi_akhir')->first();
        $skorEvaluasiAkhir = $subbabEA
            ? RiwayatKuis::where('pengguna_id', $mahasiswa->id)->where('subbab_id', $subbabEA->id)->max('skor')
            : null;
        $pengaturanEA = $subbabEA
            ? PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbabEA)
            : ['batas_lulus' => 75];

        return view('mahasiswa.nilai', array_merge($sidebar, [
            'riwayatKuis' => $riwayatKuis,
            'daftarBabNilai' => $daftarBabNilai,
            'skorEvaluasiAkhir' => $skorEvaluasiAkhir,
            'batasLulusEA' => $pengaturanEA['batas_lulus'],
        ]));
    }

    public function profil(): View
    {
        $mahasiswa = auth()->user()->load('kelas.dosen');
        $sidebar = $this->progresService->ambilDataSidebar($mahasiswa);

        return view('mahasiswa.profil', array_merge($sidebar, [
            'mahasiswa' => $mahasiswa,
        ]));
    }

    public function perbaruiProfil(Request $request): RedirectResponse
    {
        $mahasiswa = auth()->user();

        $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim_nip' => ['required', 'string', 'max:50', Rule::unique('pengguna', 'nim_nip')->ignore($mahasiswa->id)],
            'email' => ['required', 'email', 'max:120', Rule::unique('pengguna', 'email')->ignore($mahasiswa->id)],
        ], [
            'nama.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'nim_nip.required' => 'NIM wajib diisi.',
            'nim_nip.unique' => 'NIM tersebut sudah terdaftar pada akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
        ]);

        $mahasiswa->update([
            'nama' => trim((string) $request->nama),
            'nim_nip' => trim((string) $request->nim_nip),
            'email' => trim((string) $request->email),
        ]);

        return back()->with('sukses', 'Informasi profil mahasiswa berhasil diperbarui.');
    }

    public function perbaruiKataSandi(Request $request): RedirectResponse
    {
        $mahasiswa = auth()->user();

        $request->validate([
            'kata_sandi_lama' => ['required', 'string'],
            'kata_sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'kata_sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->kata_sandi_lama, $mahasiswa->kata_sandi)) {
            return back()->withErrors([
                'kata_sandi_lama' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.',
            ]);
        }

        $mahasiswa->update([
            'kata_sandi' => Hash::make($request->kata_sandi_baru),
        ]);

        return back()->with('sukses', 'Kata sandi akun berhasil diperbarui.');
    }
}