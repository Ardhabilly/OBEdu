<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\PembelajaranController;
use App\Http\Controllers\PengerjaanController;
use App\Models\Bab;
use App\Http\Controllers\KuisController;
use App\Http\Controllers\DosenController;
use Illuminate\Support\Facades\Route;

// Halaman Utama Publik (Landing Page)
Route::get('/', function () {
    $daftarBab = Bab::orderBy('urutan')->get();
    return view('beranda', compact('daftarBab'));
})->name('beranda');

// Rute Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'tampilkanLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'prosesLogin'])->name('login.proses');
    Route::get('/register', [AuthController::class, 'tampilkanRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'prosesRegister'])->name('register.proses');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Rute Portal & Pembelajaran Mahasiswa
Route::middleware(['auth', 'peran:mahasiswa'])->group(function () {
    Route::prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [MahasiswaController::class, 'dashboard'])->name('dashboard');
        Route::get('/kelas', [MahasiswaController::class, 'kelas'])->name('kelas');
        Route::post('/kelas/gabung', [MahasiswaController::class, 'gabungKelas'])->name('gabung_kelas');
        Route::get('/nilai', [MahasiswaController::class, 'nilai'])->name('nilai');
        Route::get('/profil', [MahasiswaController::class, 'profil'])->name('profil');
        Route::put('/profil', [MahasiswaController::class, 'perbaruiProfil'])->name('profil.perbarui');
        Route::put('/profil/kata-sandi', [MahasiswaController::class, 'perbaruiKataSandi'])->name('profil.kata_sandi');
    });

    Route::prefix('pembelajaran')->name('pembelajaran.')->group(function () {
        Route::get('/', [PembelajaranController::class, 'index'])->name('index');
        Route::get('/bab/{bab}/pengenalan', [PembelajaranController::class, 'pengenalanBab'])->name('pengenalan');
        Route::post('/bab/{bab}/mulai', [PembelajaranController::class, 'mulaiBab'])->name('mulai_bab');

        Route::middleware('akses.subbab')->group(function () {
            Route::get('/subbab/{subbab}', [PembelajaranController::class, 'tampilSubbab'])->name('subbab');
            Route::get('/subbab/{subbab}/pengerjaan/{jenis}', [PengerjaanController::class, 'ambil'])
                ->whereIn('jenis', ['latihan', 'aktivitas'])->name('pengerjaan.ambil');
            Route::put('/subbab/{subbab}/pengerjaan/{jenis}', [PengerjaanController::class, 'simpan'])
                ->whereIn('jenis', ['latihan', 'aktivitas'])->name('pengerjaan.simpan');
            Route::post('/subbab/{subbab}/selesai', [PembelajaranController::class, 'selesaikanMateri'])->name('selesai_materi');
            Route::post('/subbab/{subbab}/kuis', [KuisController::class, 'kirimJawaban'])->name('kirim_kuis');
            Route::post('/subbab/{subbab}/mulai-kuis', [KuisController::class, 'mulaiSesiKuis'])->name('mulai_kuis');
            Route::post('/subbab/{subbab}/refleksi', [KuisController::class, 'simpanRefleksi'])->name('simpan_refleksi');
        });
    });
});

// Rute Dosen
Route::middleware(['auth', 'peran:dosen'])->group(function () {
    // =========================================================================
    // PANEL DOSEN (MANAJEMEN KELAS, BANK SOAL & PENILAIAN)
    // =========================================================================
    Route::prefix('dosen')->name('dosen.')->group(function () {
        // Dashboard, Manajemen Kelas & Profil Dosen
        Route::get('/dashboard', [DosenController::class, 'dashboard'])->name('dashboard');
        Route::get('/profil', [DosenController::class, 'profil'])->name('profil');
        Route::put('/profil', [DosenController::class, 'perbaruiProfil'])->name('profil.perbarui');
        Route::put('/profil/kata-sandi', [DosenController::class, 'perbaruiKataSandi'])->name('profil.kata_sandi');
        Route::post('/kelas', [DosenController::class, 'simpanKelas'])->name('kelas.simpan');
        Route::post('/kelas/gabung', [DosenController::class, 'gabungKelasDosen'])->name('kelas.gabung');
        Route::get('/kelas/{kelas}', [DosenController::class, 'detailKelas'])->name('kelas.detail');
        Route::put('/kelas/{kelas}', [DosenController::class, 'perbaruiKelas'])->name('kelas.perbarui');
        Route::delete('/kelas/{kelas}', [DosenController::class, 'hapusKelas'])->name('kelas.hapus');
        Route::patch('/kelas/{kelas}/regenerasi-token', [DosenController::class, 'regenerasiTokenKelas'])->name('kelas.regenerasi_token');
        Route::post('/kelas/{kelas}/dosen', [DosenController::class, 'tambahDosenKelas'])->name('kelas.tambah_dosen');
        Route::delete('/kelas/{kelas}/dosen/{targetDosen}', [DosenController::class, 'keluarkanDosenKelas'])->name('kelas.keluarkan_dosen');
        Route::patch('/kelas/{kelas}/status', [DosenController::class, 'ubahStatusKelas'])->name('kelas.status');
        Route::delete('/kelas/{kelas}/mahasiswa/{mahasiswa}', [DosenController::class, 'keluarkanMahasiswa'])->name('kelas.keluarkan_mahasiswa');

        // Kelola Bank Soal Kuis & Evaluasi Akhir
        Route::get('/bank-soal', [DosenController::class, 'indeksBankSoal'])->name('bank_soal.index');
        Route::get('/bank-soal/tambah', [DosenController::class, 'tambahSoal'])->name('bank_soal.tambah');
        Route::post('/bank-soal', [DosenController::class, 'simpanSoal'])->name('bank_soal.simpan');
        Route::get('/bank-soal/{soal}/edit', [DosenController::class, 'editSoal'])->name('bank_soal.edit');
        Route::put('/bank-soal/{soal}', [DosenController::class, 'perbaruiSoal'])->name('bank_soal.perbarui');
        Route::delete('/bank-soal/{soal}', [DosenController::class, 'hapusSoal'])->name('bank_soal.hapus');
        Route::post('/bank-soal/reset-bawaan', [DosenController::class, 'resetSoalBawaan'])->name('bank_soal.reset');
        Route::post('/bank-soal/pengaturan', [DosenController::class, 'simpanPengaturanKuis'])->name('bank_soal.pengaturan.simpan');

        // Rekap Nilai & Koreksi Lembar Jawaban Mahasiswa
        Route::get('/penilaian', [DosenController::class, 'indeksPenilaian'])->name('penilaian.index');
        Route::get('/penilaian/ekspor', [DosenController::class, 'eksporRekapNilai'])->name('penilaian.ekspor');
        Route::get('/penilaian/riwayat/{riwayat}', [DosenController::class, 'detailRiwayat'])->name('penilaian.detail');
        Route::put('/penilaian/riwayat/{riwayat}', [DosenController::class, 'simpanKoreksi'])->name('penilaian.koreksi');
    });
});