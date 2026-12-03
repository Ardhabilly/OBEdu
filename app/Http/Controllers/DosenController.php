<?php

namespace App\Http\Controllers;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\HasilRefleksi;
use App\Models\Kelas;
use App\Models\Pengguna;
use App\Models\ProgresBelajar;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use App\Models\PengaturanKuisKelas;
use App\Services\ProgresBelajarService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function __construct(
        protected ProgresBelajarService $progresService
    ) {}

    private function pastikanDosen(): Pengguna
    {
        $user = auth()->user();
        if (!$user || $user->peran !== 'dosen') {
            abort(403, 'Akses khusus untuk akun Dosen.');
        }

        return $user;
    }

    private function daftarKelasDosen(Pengguna $dosen)
    {
        if (Schema::hasTable('dosen_kelas')) {
            return $dosen->kelasDiampu()
                ->with(['dosen' => fn ($q) => $q->orderBy('nama')])
                ->withCount('mahasiswa')
                ->latest('kelas.created_at')
                ->get();
        }

        return Kelas::withCount('mahasiswa')->latest()->get();
    }

    private function pastikanAksesKelas(Pengguna $dosen, int|Kelas $kelas): Kelas
    {
        $kelasModel = $kelas instanceof Kelas ? $kelas : Kelas::findOrFail($kelas);

        if (Schema::hasTable('dosen_kelas')) {
            $terdaftar = $dosen->kelasDiampu()
                ->where('kelas.id', $kelasModel->id)
                ->exists();

            if (!$terdaftar) {
                abort(403, 'Anda tidak terdaftar sebagai dosen pengampu pada kelas ini.');
            }
        }

        return $kelasModel;
    }

    private function ambilKelasAktif(Request $request, $daftarKelas): ?Kelas
    {
        if ($daftarKelas->isEmpty()) {
            return null;
        }

        $kelasId = $request->query('kelas_id') ?? session('dosen_kelas_aktif_id');
        $kelas = $kelasId ? $daftarKelas->firstWhere('id', (int) $kelasId) : null;

        if (!$kelas) {
            $kelas = $daftarKelas->first();
        }

        session(['dosen_kelas_aktif_id' => $kelas->id]);

        return $kelas;
    }

    // =========================================================================
    // 1. DASHBOARD & DETAIL KELAS (MULTI-DOSEN HAK SETARA)
    // =========================================================================

    public function dashboard()
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasIds = $daftarKelas->pluck('id');

        $mahasiswaIds = $kelasIds->isNotEmpty()
            ? Pengguna::where('peran', 'mahasiswa')->whereIn('kelas_id', $kelasIds)->pluck('id')
            : collect();

        $totalSubbab = Subbab::count();
        $belumDiperiksa = 0;
        $rataRataProgres = 0;

        if ($mahasiswaIds->isNotEmpty()) {
            $belumDiperiksa = RiwayatKuis::whereIn('pengguna_id', $mahasiswaIds)
                ->where(function ($q) {
                    $q->whereNull('dikoreksi_oleh')
                      ->orWhere('dikoreksi_oleh', '');
                })
                ->count();

            if ($totalSubbab > 0) {
                $totalSelesaiSemuaMhs = ProgresBelajar::whereIn('pengguna_id', $mahasiswaIds)
                    ->where('status', 'selesai')
                    ->count();

                $rataRataProgres = (int) round(($totalSelesaiSemuaMhs / ($mahasiswaIds->count() * $totalSubbab)) * 100);
            }
        }

        $statistik = [
            'total_kelas' => $daftarKelas->count(),
            'total_mahasiswa' => $mahasiswaIds->count(),
            'belum_diperiksa' => $belumDiperiksa,
            'rata_rata_progres' => $rataRataProgres,
        ];

        return view('dosen.dashboard', compact(
            'dosen',
            'daftarKelas',
            'statistik'
        ));
    }

    public function detailKelas(Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        session(['dosen_kelas_aktif_id' => $kelas->id]);

        $kelas->load(['dosen' => fn ($q) => $q->orderBy('nama')]);

        $dosenTerdaftarIds = $kelas->dosen->pluck('id');
        $daftarDosenTersedia = Pengguna::where('peran', 'dosen')
            ->whereNotIn('id', $dosenTerdaftarIds)
            ->orderBy('nama')
            ->get();

        $daftarBab = Bab::orderBy('nomor_bab')->get();
        $totalSubbab = Subbab::count();

        $mahasiswaKelas = Pengguna::where('peran', 'mahasiswa')
            ->where('kelas_id', $kelas->id)
            ->orderBy('nama')
            ->get();

        $mahasiswaIds = $mahasiswaKelas->pluck('id');

        $progresSelesaiPerMhs = $mahasiswaIds->isNotEmpty()
            ? ProgresBelajar::whereIn('pengguna_id', $mahasiswaIds)
                ->where('status', 'selesai')
                ->selectRaw('pengguna_id, COUNT(*) as jumlah_selesai')
                ->groupBy('pengguna_id')
                ->pluck('jumlah_selesai', 'pengguna_id')
            : collect();

        $refleksiPerMhs = $mahasiswaIds->isNotEmpty()
            ? HasilRefleksi::whereIn('pengguna_id', $mahasiswaIds)
                ->get()
                ->groupBy('pengguna_id')
            : collect();

        $daftarMahasiswa = $mahasiswaKelas->map(function ($mhs) use ($progresSelesaiPerMhs, $refleksiPerMhs, $totalSubbab) {
            $selesai = (int) ($progresSelesaiPerMhs[$mhs->id] ?? 0);
            $mhs->jumlah_selesai = $selesai;
            $mhs->persentase_progres = $totalSubbab > 0 ? round(($selesai / $totalSubbab) * 100) : 0;
            $mhs->refleksi_per_bab = ($refleksiPerMhs->get($mhs->id) ?? collect())->keyBy('bab_id');
            return $mhs;
        });

        $statistikKelas = [
            'total_mahasiswa' => $mahasiswaKelas->count(),
            'total_soal' => BankSoalKuis::where('kelas_id', $kelas->id)->count(),
            'total_pengumpulan' => $mahasiswaIds->isNotEmpty()
                ? RiwayatKuis::whereIn('pengguna_id', $mahasiswaIds)->count()
                : 0,
        ];

        return view('dosen.kelas.detail', compact(
            'dosen',
            'kelas',
            'daftarBab',
            'daftarDosenTersedia',
            'daftarMahasiswa',
            'totalSubbab',
            'statistikKelas'
        ));
    }

    public function simpanKelas(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'nama_kelas' => ['required', 'string', 'max:120'],
            'tahun_akademik' => ['nullable', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
        ]);

        $tokenMahasiswa = Kelas::buatTokenUnik();
        $tokenDosen = Kelas::buatTokenDosenUnik();
        $tahunDefault = date('Y') . '/' . (date('Y') + 1);

        $dataKelas = [
            'nama_kelas' => $request->nama_kelas,
            'tahun_akademik' => trim((string) $request->tahun_akademik) !== ''
                ? trim((string) $request->tahun_akademik)
                : $tahunDefault,
            'token_kelas' => $tokenMahasiswa,
            'token_dosen' => $tokenDosen,
            'deskripsi' => $request->deskripsi,
            'status_aktif' => true,
        ];

        $kelas = DB::transaction(function () use ($dataKelas, $dosen) {
            $kelasBaru = Kelas::create($dataKelas);
            $kelasBaru->dosen()->attach($dosen->id);

            if (method_exists($kelasBaru, 'salinSoalBawaan')) {
                $kelasBaru->salinSoalBawaan();
            }

            return $kelasBaru;
        });

        session(['dosen_kelas_aktif_id' => $kelas->id]);

        return redirect()
            ->route('dosen.kelas.detail', $kelas->id)
            ->with('sukses', 'Kelas "' . $kelas->nama_kelas . '" berhasil dibuat. Token Mahasiswa: ' . $tokenMahasiswa . ' | Token Dosen: ' . $tokenDosen . '. Seluruh 56 soal bawaan telah disalin ke kelas ini.');
    }

    public function perbaruiKelas(Request $request, Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        $request->validate([
            'nama_kelas' => ['required', 'string', 'max:120'],
            'tahun_akademik' => ['required', 'string', 'max:30'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kelas.required' => 'Nama kelas wajib diisi.',
            'tahun_akademik.required' => 'Tahun akademik wajib diisi.',
        ]);

        $kelas->update([
            'nama_kelas' => trim($request->nama_kelas),
            'tahun_akademik' => trim($request->tahun_akademik),
            'deskripsi' => trim((string) $request->deskripsi) !== '' ? trim((string) $request->deskripsi) : null,
        ]);

        return back()->with('sukses', 'Informasi kelas "' . $kelas->nama_kelas . '" berhasil diperbarui.');
    }

    public function hapusKelas(Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        $namaKelas = $kelas->nama_kelas;

        DB::transaction(function () use ($kelas) {
            Pengguna::where('kelas_id', $kelas->id)->update(['kelas_id' => null]);
            $kelas->dosen()->detach();
            $kelas->delete();
        });

        if ((int) session('dosen_kelas_aktif_id') === (int) $kelas->id) {
            session()->forget('dosen_kelas_aktif_id');
        }

        return redirect()
            ->route('dosen.dashboard')
            ->with('sukses', 'Kelas "' . $namaKelas . '" telah dihapus secara permanen.');
    }

    public function regenerasiTokenKelas(Request $request, Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        $request->validate([
            'jenis' => ['required', 'in:mahasiswa,dosen'],
        ]);

        if ($request->jenis === 'dosen') {
            $tokenBaru = Kelas::buatTokenDosenUnik();
            $kelas->update(['token_dosen' => $tokenBaru]);
            return back()->with('sukses', 'Kode Token Tim Dosen berhasil diperbarui menjadi: ' . $tokenBaru);
        }

        $tokenBaru = Kelas::buatTokenUnik();
        $kelas->update(['token_kelas' => $tokenBaru]);
        return back()->with('sukses', 'Kode Token Mahasiswa berhasil diperbarui menjadi: ' . $tokenBaru);
    }

    public function gabungKelasDosen(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'token_dosen' => ['required', 'string', 'max:30'],
        ], [
            'token_dosen.required' => 'Kode token dosen wajib diisi.',
        ]);

        $kode = strtoupper(trim($request->token_dosen));
        $kelas = Kelas::where('token_dosen', $kode)->first();

        if (!$kelas) {
            return back()->with('peringatan', 'Kode token dosen "' . $kode . '" tidak ditemukan. Pastikan Anda memasukkan Kode Token Tim Dosen, bukan Kode Token Mahasiswa.');
        }

        $sudahTergabung = $kelas->dosen()->where('pengguna.id', $dosen->id)->exists();
        if ($sudahTergabung) {
            return redirect()
                ->route('dosen.kelas.detail', $kelas->id)
                ->with('peringatan', 'Anda sudah tergabung sebagai dosen pengampu pada kelas "' . $kelas->nama_kelas . '".');
        }

        $kelas->dosen()->attach($dosen->id);
        session(['dosen_kelas_aktif_id' => $kelas->id]);

        return redirect()
            ->route('dosen.kelas.detail', $kelas->id)
            ->with('sukses', 'Berhasil bergabung ke tim pengajar kelas "' . $kelas->nama_kelas . '" dengan hak akses penuh.');
    }

    public function tambahDosenKelas(Request $request, Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        $request->validate([
            'dosen_id' => ['required', 'integer', 'exists:pengguna,id'],
        ], [
            'dosen_id.required' => 'Silakan pilih dosen yang akan ditambahkan.',
        ]);

        $targetDosen = Pengguna::where('peran', 'dosen')->findOrFail($request->dosen_id);

        if ($kelas->dosen()->where('pengguna.id', $targetDosen->id)->exists()) {
            return back()->with('peringatan', 'Dosen ' . $targetDosen->nama . ' sudah tergabung dalam kelas ini.');
        }

        $kelas->dosen()->attach($targetDosen->id);

        return back()->with('sukses', 'Dosen ' . $targetDosen->nama . ' berhasil ditambahkan ke tim pengajar kelas "' . $kelas->nama_kelas . '".');
    }

    public function keluarkanDosenKelas(Kelas $kelas, Pengguna $targetDosen)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        if (!$kelas->dosen()->where('pengguna.id', $targetDosen->id)->exists()) {
            return back()->with('peringatan', 'Dosen tersebut tidak terdaftar pada kelas ini.');
        }

        if ($kelas->dosen()->count() <= 1) {
            return back()->with('peringatan', 'Tidak dapat menghapus dosen karena setiap kelas wajib memiliki minimal 1 dosen pengampu.');
        }

        $kelas->dosen()->detach($targetDosen->id);

        if ((int) $targetDosen->id === (int) $dosen->id) {
            session()->forget('dosen_kelas_aktif_id');
            return redirect()
                ->route('dosen.dashboard')
                ->with('sukses', 'Anda telah keluar dari tim pengajar kelas "' . $kelas->nama_kelas . '".');
        }

        return back()->with('sukses', 'Dosen ' . $targetDosen->nama . ' telah dihapus dari tim pengajar kelas "' . $kelas->nama_kelas . '".');
    }

    public function ubahStatusKelas(Kelas $kelas)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        if (Schema::hasColumn('kelas', 'is_aktif')) {
            $kelas->update(['is_aktif' => !$kelas->is_aktif]);
        } elseif (Schema::hasColumn('kelas', 'status_aktif')) {
            $kelas->update(['status_aktif' => !$kelas->status_aktif]);
        } elseif (Schema::hasColumn('kelas', 'status')) {
            $kelas->update(['status' => $kelas->status === 'aktif' ? 'nonaktif' : 'aktif']);
        }

        return back()->with('sukses', 'Status keaktifan kelas "' . $kelas->nama_kelas . '" berhasil diperbarui.');
    }

    public function keluarkanMahasiswa(Kelas $kelas, Pengguna $mahasiswa)
    {
        $dosen = $this->pastikanDosen();
        $this->pastikanAksesKelas($dosen, $kelas);

        if ($mahasiswa->peran === 'mahasiswa' && (int) $mahasiswa->kelas_id === (int) $kelas->id) {
            $mahasiswa->update(['kelas_id' => null]);
        }

        return back()->with('sukses', 'Mahasiswa ' . $mahasiswa->nama . ' telah dikeluarkan dari kelas ' . $kelas->nama_kelas . '.');
    }

    // =========================================================================
    // 2. KELOLA BANK SOAL KUIS & EVALUASI AKHIR
    // =========================================================================

    public function indeksBankSoal(Request $request)
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasAktif = $this->ambilKelasAktif($request, $daftarKelas);
        $daftarBab = Bab::orderBy('nomor_bab')->get();

        $filterPaket = $request->query('paket', 'bab_1');
        $daftarSoal = collect();
        $judulPaket = 'Kuis Bab 1';
        $subbabUjianAktif = null;

        if ($kelasAktif) {
            $query = BankSoalKuis::where('kelas_id', $kelasAktif->id);

            if ($filterPaket === 'evaluasi_akhir') {
                $query->where('jenis_ujian', 'evaluasi_akhir');
                $judulPaket = 'Evaluasi Akhir (Komprehensif)';
                $subbabUjianAktif = Subbab::where('jenis', 'evaluasi_akhir')->first();
            } else {
                $nomorBab = (int) str_replace('bab_', '', $filterPaket);
                $bab = $daftarBab->firstWhere('nomor_bab', $nomorBab) ?? $daftarBab->first();
                if ($bab) {
                    $filterPaket = 'bab_' . $bab->nomor_bab;
                    $query->where('jenis_ujian', 'kuis_bab')->where('bab_id', $bab->id);
                    $judulPaket = 'Kuis Bab ' . $bab->nomor_bab . ': ' . $bab->judul_bab;
                    $subbabUjianAktif = Subbab::where('jenis', 'kuis')
                        ->where('bab_id', $bab->id)
                        ->first();
                }
            }

            $daftarSoal = $query->orderBy('nomor_urut')->get();
        }

        $totalBobot = $daftarSoal->sum('bobot');
        $pengaturanUjian = ($kelasAktif && $subbabUjianAktif)
            ? PengaturanKuisKelas::ambilUntukKelasDanSubbab($kelasAktif->id, $subbabUjianAktif)
            : ['alokasi_waktu' => 45, 'batas_lulus' => 70, 'sudah_diatur' => false];

        return view('dosen.bank-soal.index', compact(
            'dosen',
            'daftarKelas',
            'kelasAktif',
            'daftarBab',
            'filterPaket',
            'judulPaket',
            'daftarSoal',
            'totalBobot',
            'subbabUjianAktif',
            'pengaturanUjian'
        ));
    }

    public function simpanPengaturanKuis(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'kelas_id' => ['required', 'integer', 'exists:kelas,id'],
            'subbab_id' => ['required', 'integer', 'exists:subbab,id'],
            'paket' => ['required', 'string', 'max:30'],
            'alokasi_waktu' => ['required', 'integer', 'min:1', 'max:300'],
            'batas_lulus' => ['required', 'integer', 'min:0', 'max:100'],
        ], [
            'alokasi_waktu.required' => 'Alokasi waktu pengerjaan wajib diisi.',
            'alokasi_waktu.integer' => 'Alokasi waktu harus berupa bilangan bulat (menit).',
            'alokasi_waktu.min' => 'Alokasi waktu minimal adalah 1 menit.',
            'alokasi_waktu.max' => 'Alokasi waktu maksimal adalah 300 menit.',
            'batas_lulus.required' => 'Syarat nilai minimal kelulusan wajib diisi.',
            'batas_lulus.integer' => 'Syarat nilai kelulusan harus berupa bilangan bulat (0–100).',
            'batas_lulus.min' => 'Nilai minimal kelulusan tidak boleh kurang dari 0.',
            'batas_lulus.max' => 'Nilai minimal kelulusan tidak boleh lebih dari 100.',
        ]);

        $kelas = $this->pastikanAksesKelas($dosen, (int) $request->kelas_id);
        $subbab = Subbab::whereIn('jenis', ['kuis', 'evaluasi_akhir'])
            ->findOrFail((int) $request->subbab_id);

        PengaturanKuisKelas::updateOrCreate(
            [
                'kelas_id' => $kelas->id,
                'subbab_id' => $subbab->id,
            ],
            [
                'alokasi_waktu' => (int) $request->alokasi_waktu,
                'batas_lulus' => (int) $request->batas_lulus,
            ]
        );

        return redirect()
            ->route('dosen.bank_soal.index', [
                'kelas_id' => $kelas->id,
                'paket' => $request->paket,
            ])
            ->with('sukses', 'Pengaturan alokasi waktu (' . $request->alokasi_waktu . ' menit) dan batas lulus (' . $request->batas_lulus . ') untuk "' . $subbab->judul . '" berhasil disimpan.');
    }

    public function tambahSoal(Request $request)
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasAktif = $this->ambilKelasAktif($request, $daftarKelas);

        if (!$kelasAktif) {
            return redirect()->route('dosen.dashboard')
                ->with('peringatan', 'Silakan buat atau gabung kelas terlebih dahulu sebelum menambahkan soal.');
        }

        $daftarBab = Bab::orderBy('nomor_bab')->get();
        $paketAwal = $request->query('paket', 'bab_1');

        $jenisUjian = $paketAwal === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab';
        $babId = null;

        if ($jenisUjian === 'kuis_bab') {
            $nomorBab = (int) str_replace('bab_', '', $paketAwal);
            $bab = $daftarBab->firstWhere('nomor_bab', $nomorBab) ?? $daftarBab->first();
            $babId = $bab?->id;
        }

        $nomorUrutBerikutnya = BankSoalKuis::where('kelas_id', $kelasAktif->id)
            ->where('jenis_ujian', $jenisUjian)
            ->when($babId, fn ($q) => $q->where('bab_id', $babId))
            ->max('nomor_urut') + 1;

        $soal = new BankSoalKuis([
            'kelas_id' => $kelasAktif->id,
            'bab_id' => $babId,
            'jenis_ujian' => $jenisUjian,
            'nomor_urut' => $nomorUrutBerikutnya,
            'tipe_soal' => 'isian_matriks_solusi',
            'bobot' => $jenisUjian === 'evaluasi_akhir' ? 5 : 10,
        ]);

        return view('dosen.bank-soal.form', [
            'dosen' => $dosen,
            'daftarKelas' => $daftarKelas,
            'kelasAktif' => $kelasAktif,
            'daftarBab' => $daftarBab,
            'soal' => $soal,
            'modeEdit' => false,
            'paketKembali' => $paketAwal,
        ]);
    }

    public function simpanSoal(Request $request)
    {
        $dosen = $this->pastikanDosen();
        $data = $this->validasiDanSusunSoal($request);
        $this->pastikanAksesKelas($dosen, $data['kelas_id']);

        $hasil = $this->simpanAtauPerbaruiDenganUrutan($data);
        $infoPemindahan = $hasil['info_pemindahan'] ?? '';

        $paket = $data['jenis_ujian'] === 'evaluasi_akhir'
            ? 'evaluasi_akhir'
            : 'bab_' . (Bab::find($data['bab_id'])?->nomor_bab ?? 1);

        return redirect()
            ->route('dosen.bank_soal.index', ['kelas_id' => $data['kelas_id'], 'paket' => $paket])
            ->with('sukses', 'Butir soal nomor ' . $data['nomor_urut'] . ' berhasil ditambahkan.' . $infoPemindahan);
    }

    public function editSoal(Request $request, BankSoalKuis $soal)
    {
        $dosen = $this->pastikanDosen();
        if ($soal->kelas_id) {
            $this->pastikanAksesKelas($dosen, $soal->kelas_id);
        }

        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasAktif = Kelas::find($soal->kelas_id) ?? $this->ambilKelasAktif($request, $daftarKelas);
        $daftarBab = Bab::orderBy('nomor_bab')->get();

        $paketKembali = $soal->jenis_ujian === 'evaluasi_akhir'
            ? 'evaluasi_akhir'
            : 'bab_' . ($soal->bab?->nomor_bab ?? 1);

        return view('dosen.bank-soal.form', [
            'dosen' => $dosen,
            'daftarKelas' => $daftarKelas,
            'kelasAktif' => $kelasAktif,
            'daftarBab' => $daftarBab,
            'soal' => $soal,
            'modeEdit' => true,
            'paketKembali' => $paketKembali,
        ]);
    }

    public function perbaruiSoal(Request $request, BankSoalKuis $soal)
    {
        $dosen = $this->pastikanDosen();
        if ($soal->kelas_id) {
            $this->pastikanAksesKelas($dosen, $soal->kelas_id);
        }

        $data = $this->validasiDanSusunSoal($request, $soal->kelas_id);

        $hasil = $this->simpanAtauPerbaruiDenganUrutan($data, $soal);
        $infoPemindahan = $hasil['info_pemindahan'] ?? '';

        $paket = $data['jenis_ujian'] === 'evaluasi_akhir'
            ? 'evaluasi_akhir'
            : 'bab_' . (Bab::find($data['bab_id'])?->nomor_bab ?? 1);

        return redirect()
            ->route('dosen.bank_soal.index', ['kelas_id' => $soal->kelas_id, 'paket' => $paket])
            ->with('sukses', 'Butir soal nomor ' . $soal->nomor_urut . ' berhasil diperbarui.' . $infoPemindahan);
    }

    private function simpanAtauPerbaruiDenganUrutan(array $data, ?BankSoalKuis $soalEdit = null): array
    {
        return DB::transaction(function () use ($data, $soalEdit) {
            $isEdit = $soalEdit !== null;
            $babIdTarget = $data['jenis_ujian'] === 'evaluasi_akhir' ? null : $data['bab_id'];

            $queryPaket = fn () => BankSoalKuis::where('kelas_id', $data['kelas_id'])
                ->where('jenis_ujian', $data['jenis_ujian'])
                ->when(
                    $data['jenis_ujian'] === 'kuis_bab',
                    fn ($q) => $q->where('bab_id', $babIdTarget),
                    fn ($q) => $q->whereNull('bab_id')
                )
                ->when($isEdit, fn ($q) => $q->where('id', '!=', $soalEdit->id));

            $soalBentrok = $queryPaket()
                ->where('nomor_urut', $data['nomor_urut'])
                ->first();

            $infoPemindahan = null;

            if ($soalBentrok) {
                $nomorTerakhir = (int) $queryPaket()->max('nomor_urut') + 1;
                $nomorLamaBentrok = $soalBentrok->nomor_urut;
                $soalBentrok->update(['nomor_urut' => $nomorTerakhir]);

                $infoPemindahan = " Soal nomor {$nomorLamaBentrok} telah dipindahkan ke nomor {$nomorTerakhir}.";
            }

            if ($isEdit) {
                $soalEdit->update($data);
                $hasilSoal = $soalEdit;
            } else {
                $hasilSoal = BankSoalKuis::create($data);
            }

            return [
                'soal' => $hasilSoal,
                'info_pemindahan' => $infoPemindahan,
            ];
        });
    }

    public function hapusSoal(BankSoalKuis $soal)
    {
        $dosen = $this->pastikanDosen();
        if ($soal->kelas_id) {
            $this->pastikanAksesKelas($dosen, $soal->kelas_id);
        }

        $nomor = $soal->nomor_urut;
        $soal->delete();

        return back()->with('sukses', 'Soal nomor ' . $nomor . ' berhasil dihapus.');
    }

    public function resetSoalBawaan(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'kelas_id' => ['required', 'exists:kelas,id'],
        ]);

        $kelas = $this->pastikanAksesKelas($dosen, (int) $request->kelas_id);

        DB::transaction(function () use ($kelas) {
            BankSoalKuis::where('kelas_id', $kelas->id)->delete();
            if (method_exists($kelas, 'salinSoalBawaan')) {
                $kelas->salinSoalBawaan();
            }
        });

        return back()->with('sukses', 'Bank soal kelas "' . $kelas->nama_kelas . '" berhasil dikembalikan ke 56 soal bawaan sistem.');
    }

    private function validasiDanSusunSoal(Request $request, ?int $kelasIdTetap = null): array
    {
        $request->validate([
            'kelas_id' => [$kelasIdTetap ? 'nullable' : 'required', 'exists:kelas,id'],
            'jenis_ujian' => ['required', 'in:kuis_bab,evaluasi_akhir'],
            'bab_id' => ['required_if:jenis_ujian,kuis_bab', 'nullable', 'exists:bab,id'],
            'nomor_urut' => ['required', 'integer', 'min:1', 'max:100'],
            'tipe_soal' => ['required', 'in:checkbox,isian_teks,dropdown,isian_hp,isian_matriks,isian_ax_b,isian_matriks_augmented,isian_obe,isian_matriks_solusi,isian_spl_baris'],
            'pertanyaan' => ['required', 'string'],
            'instruksi_tambahan' => ['nullable', 'string'],
            'embed_geogebra' => ['nullable', 'url', 'max:500'],
            'bobot' => ['required', 'numeric', 'min:1', 'max:100'],
            'konfigurasi_json' => ['required', 'string'],
            'kunci_json' => ['required', 'string'],
        ], [
            'pertanyaan.required' => 'Teks pertanyaan soal wajib diisi.',
            'bobot.required' => 'Bobot soal wajib diisi.',
        ]);

        $konfigurasi = json_decode($request->konfigurasi_json, true);
        $kunci = json_decode($request->kunci_json, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            abort(422, 'Format konfigurasi atau kunci jawaban tidak valid.');
        }

        return [
            'kelas_id' => $kelasIdTetap ?? (int) $request->kelas_id,
            'bab_id' => $request->jenis_ujian === 'kuis_bab' ? (int) $request->bab_id : null,
            'jenis_ujian' => $request->jenis_ujian,
            'nomor_urut' => (int) $request->nomor_urut,
            'tipe_soal' => $request->tipe_soal,
            'pertanyaan' => $request->pertanyaan,
            'instruksi_tambahan' => $request->instruksi_tambahan ?: null,
            'embed_geogebra' => $request->embed_geogebra ?: null,
            'konfigurasi_soal' => $konfigurasi,
            'kunci_jawaban' => $kunci,
            'bobot' => (float) $request->bobot,
        ];
    }

    // =========================================================================
    // 3. REKAP NILAI & KOREKSI LEMBAR JAWABAN MAHASISWA
    // =========================================================================

    public function indeksPenilaian(Request $request)
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasAktif = $this->ambilKelasAktif($request, $daftarKelas);
        $filterStatusPeriksa = $request->query('status_periksa', 'semua');

        $subbabUjian = Subbab::with('bab')
            ->whereIn('jenis', ['kuis', 'evaluasi_akhir'])
            ->orderBy('urutan_global')
            ->get();

        $rekapMahasiswa = collect();
        $riwayatTerbaruKelas = collect();

        if ($kelasAktif) {
            $mahasiswaKelas = Pengguna::where('peran', 'mahasiswa')
                ->where('kelas_id', $kelasAktif->id)
                ->orderBy('nama')
                ->get();

            $mahasiswaIds = $mahasiswaKelas->pluck('id');
            $subbabIds = $subbabUjian->pluck('id');

            $semuaRiwayat = RiwayatKuis::whereIn('pengguna_id', $mahasiswaIds)
                ->whereIn('subbab_id', $subbabIds)
                ->orderByDesc('percobaan_ke')
                ->get();

            $queryLog = RiwayatKuis::with(['pengguna', 'subbab.bab'])
                ->whereIn('pengguna_id', $mahasiswaIds)
                ->latest('waktu_pengerjaan');

            if ($filterStatusPeriksa === 'belum_diperiksa') {
                $queryLog->where(function ($q) {
                    $q->whereNull('dikoreksi_oleh')
                      ->orWhere('dikoreksi_oleh', '');
                });
            } elseif ($filterStatusPeriksa === 'sudah_diperiksa') {
                $queryLog->whereNotNull('dikoreksi_oleh')
                    ->where('dikoreksi_oleh', '!=', '');
            }

            $riwayatTerbaruKelas = $queryLog->get();

            $rekapMahasiswa = $mahasiswaKelas->map(function ($mhs) use ($semuaRiwayat, $subbabUjian) {
                $nilaiPerSubbab = [];
                $totalNilai = 0;
                $jumlahLulus = 0;

                foreach ($subbabUjian as $sb) {
                    $riwayatMhsSubbab = $semuaRiwayat
                        ->where('pengguna_id', $mhs->id)
                        ->where('subbab_id', $sb->id);

                    $terpilih = $riwayatMhsSubbab->firstWhere('status_lulus', true)
                        ?? $riwayatMhsSubbab->first();

                    $nilaiPerSubbab[$sb->id] = $terpilih;

                    if ($terpilih) {
                        $totalNilai += (float) $terpilih->skor;
                        if ($terpilih->status_lulus) {
                            $jumlahLulus++;
                        }
                    }
                }

                $mhs->nilai_per_subbab = $nilaiPerSubbab;
                $mhs->rata_rata = $subbabUjian->count() > 0
                    ? round($totalNilai / $subbabUjian->count(), 2)
                    : 0;
                $mhs->jumlah_ujian_lulus = $jumlahLulus;

                return $mhs;
            });
        }

        return view('dosen.penilaian.index', compact(
            'dosen',
            'daftarKelas',
            'kelasAktif',
            'subbabUjian',
            'rekapMahasiswa',
            'riwayatTerbaruKelas',
            'filterStatusPeriksa'
        ));
    }

    public function eksporRekapNilai(Request $request)
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);
        $kelasAktif = $this->ambilKelasAktif($request, $daftarKelas);

        if (!$kelasAktif) {
            return back()->with('peringatan', 'Tidak ada kelas aktif yang dapat diekspor.');
        }

        $subbabUjian = Subbab::with('bab')
            ->whereIn('jenis', ['kuis', 'evaluasi_akhir'])
            ->orderBy('urutan_global')
            ->get();

        $mahasiswaKelas = Pengguna::where('peran', 'mahasiswa')
            ->where('kelas_id', $kelasAktif->id)
            ->orderBy('nama')
            ->get();

        $semuaRiwayat = RiwayatKuis::whereIn('pengguna_id', $mahasiswaKelas->pluck('id'))
            ->whereIn('subbab_id', $subbabUjian->pluck('id'))
            ->orderByDesc('percobaan_ke')
            ->get();

        $daftarBab = Bab::orderBy('nomor_bab')->get();
        $semuaRefleksi = HasilRefleksi::whereIn('pengguna_id', $mahasiswaKelas->pluck('id'))
            ->get();

        $eksporService = new \App\Services\EksporExcelNilaiService();
        $pathSementara = $eksporService->buatFileRekap(
            $kelasAktif,
            $mahasiswaKelas,
            $subbabUjian,
            $semuaRiwayat,
            $daftarBab,
            $semuaRefleksi,
            $dosen->nama
        );

        $namaFile = 'Rekap_Nilai_' . preg_replace('/[^A-Za-z0-9\-]/', '_', $kelasAktif->nama_kelas) . '_' . date('Ymd') . '.xlsx';

        return response()
            ->download($pathSementara, $namaFile, [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ])
            ->deleteFileAfterSend(true);
    }

    // =========================================================================
    // 4. PROFIL & UBAH KATA SANDI DOSEN
    // =========================================================================

    public function profil()
    {
        $dosen = $this->pastikanDosen();
        $daftarKelas = $this->daftarKelasDosen($dosen);

        return view('dosen.profil', compact('dosen', 'daftarKelas'));
    }

    public function perbaruiProfil(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'nim_nip' => ['nullable', 'string', 'max:50', Rule::unique('pengguna', 'nim_nip')->ignore($dosen->id)],
            'email' => ['required', 'email', 'max:120', Rule::unique('pengguna', 'email')->ignore($dosen->id)],
        ], [
            'nama.required' => 'Nama lengkap dosen wajib diisi.',
            'nim_nip.unique' => 'NIP / NIDN tersebut sudah terdaftar pada akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan oleh akun lain.',
        ]);

        $nipBersih = trim((string) $request->nim_nip);

        $dosen->update([
            'nama' => trim((string) $request->nama),
            'nim_nip' => $nipBersih !== '' ? $nipBersih : null,
            'email' => trim((string) $request->email),
        ]);

        return back()->with('sukses', 'Informasi profil dosen berhasil diperbarui.');
    }

    public function perbaruiKataSandi(Request $request)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'kata_sandi_lama' => ['required', 'string'],
            'kata_sandi_baru' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'kata_sandi_lama.required' => 'Kata sandi saat ini wajib diisi.',
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal terdiri dari 8 karakter.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->kata_sandi_lama, $dosen->kata_sandi)) {
            return back()->withErrors([
                'kata_sandi_lama' => 'Kata sandi saat ini yang Anda masukkan tidak sesuai.',
            ]);
        }

        $dosen->update([
            'kata_sandi' => Hash::make($request->kata_sandi_baru),
        ]);

        return back()->with('sukses', 'Kata sandi akun berhasil diperbarui.');
    }

    public function detailRiwayat(RiwayatKuis $riwayat)
    {
        $dosen = $this->pastikanDosen();
        $riwayat->load(['pengguna', 'subbab.bab', 'detailJawaban']);

        $mahasiswa = $riwayat->pengguna;
        if ($mahasiswa->kelas_id) {
            $this->pastikanAksesKelas($dosen, $mahasiswa->kelas_id);
        }

        $subbab = $riwayat->subbab;

        $daftarSoal = BankSoalKuis::where('kelas_id', $mahasiswa->kelas_id)
            ->when(
                $subbab->jenis === 'evaluasi_akhir',
                fn ($q) => $q->where('jenis_ujian', 'evaluasi_akhir'),
                fn ($q) => $q->where('jenis_ujian', 'kuis_bab')->where('bab_id', $subbab->bab_id)
            )
            ->orderBy('nomor_urut')
            ->get();

        $semuaPercobaan = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
            ->where('subbab_id', $subbab->id)
            ->orderBy('percobaan_ke')
            ->get();

        return view('dosen.penilaian.detail', compact(
            'dosen',
            'riwayat',
            'mahasiswa',
            'subbab',
            'daftarSoal',
            'semuaPercobaan'
        ));
    }

    public function simpanKoreksi(Request $request, RiwayatKuis $riwayat)
    {
        $dosen = $this->pastikanDosen();

        $request->validate([
            'skor_baru' => ['required', 'integer', 'min:0', 'max:100'],
            'catatan_dosen' => ['nullable', 'string', 'max:1000'],
        ], [
            'skor_baru.required' => 'Nilai akhir wajib diisi.',
            'skor_baru.integer' => 'Nilai akhir resmi harus berupa bilangan bulat (tanpa desimal).',
            'skor_baru.min' => 'Nilai minimal adalah 0.',
            'skor_baru.max' => 'Nilai maksimal adalah 100.',
        ]);

        $riwayat->load(['pengguna', 'subbab']);
        $subbab = $riwayat->subbab;
        $mahasiswa = $riwayat->pengguna;

        if ($mahasiswa->kelas_id) {
            $this->pastikanAksesKelas($dosen, $mahasiswa->kelas_id);
        }

        $skorBaru = (int) round((float) $request->skor_baru);
        $pengaturanKelas = PengaturanKuisKelas::ambilUntukKelasDanSubbab($mahasiswa->kelas_id, $subbab);
        $statusLulusBaru = $skorBaru >= (float) $pengaturanKelas['batas_lulus'];

        DB::transaction(function () use ($riwayat, $skorBaru, $statusLulusBaru, $request, $mahasiswa, $subbab) {
            $riwayat->update([
                'skor' => $skorBaru,
                'status_lulus' => $statusLulusBaru,
                'catatan_dosen' => $request->input('catatan_dosen') ?: null,
                'dikoreksi_oleh' => auth()->user()->nama,
            ]);
            $riwayat->touch();

            if ($statusLulusBaru) {
                $this->progresService->selesaikanSubbab($mahasiswa, $subbab, $skorBaru);
            } else {
                $masihAdaYangLulus = RiwayatKuis::where('pengguna_id', $mahasiswa->id)
                    ->where('subbab_id', $subbab->id)
                    ->where('status_lulus', true)
                    ->exists();

                if (!$masihAdaYangLulus) {
                    ProgresBelajar::where('pengguna_id', $mahasiswa->id)
                        ->where('subbab_id', $subbab->id)
                        ->update([
                            'status' => 'terbuka',
                            'skor_terakhir' => $skorBaru,
                        ]);
                }
            }
        });

        return redirect()
            ->route('dosen.penilaian.detail', $riwayat->id)
            ->with('sukses', 'Hasil koreksi nilai (' . $skorBaru . ') dan catatan dosen berhasil disimpan.');
    }
}