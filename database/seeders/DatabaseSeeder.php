<?php

namespace Database\Seeders;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\Pengguna;
use App\Models\ProgresBelajar;
use App\Models\Subbab;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Kelas;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Default Dosen dan Mahasiswa
        // $dosen = Pengguna::create([
        //     'nama' => 'Dosen Pengampu Aljabar',
        //     'nim_nip' => '198501012010011001',
        //     'email' => 'dosen@obe.test',
        //     'kata_sandi' => Hash::make('password'),
        //     'peran' => 'dosen',
        // ]);

        // $mahasiswa = Pengguna::create([
        //     'nama' => 'Mahasiswa Uji Coba',
        //     'nim_nip' => '2310131210001',
        //     'email' => 'mahasiswa@obe.test',
        //     'kata_sandi' => Hash::make('password'),
        //     'peran' => 'mahasiswa',
        // ]);

        // 1. Akun Default Dosen dan Mahasiswa (Mahasiswa belum tergabung ke kelas)
        $dosen = Pengguna::create([
            'nama' => 'Dosen Pengampu Aljabar',
            'nim_nip' => '198501012010011001',
            'email' => 'dosen@obe.test',
            'kata_sandi' => Hash::make('password'),
            'peran' => 'dosen',
        ]);

        $mahasiswa = Pengguna::create([
            'nama' => 'Mahasiswa Uji Coba',
            'nim_nip' => '2310131210001',
            'email' => 'mahasiswa@obe.test',
            'kata_sandi' => Hash::make('password'),
            'peran' => 'mahasiswa',
            'kelas_id' => null,
        ]);

        // 2. Data Kurikulum 4 Bab & 26 Tahap Berurutan
        $kurikulum = [
            [
                'nomor_bab' => 1,
                'judul_bab' => 'Sistem Persamaan Linear',
                'deskripsi' => 'Konsep dasar persamaan linear, sistem persamaan linear (SPL), kemungkinan himpunan solusi, serta representasi SPL ke dalam bentuk matriks augmented.',
                'tujuan_pembelajaran' => 'Mahasiswa mampu mengidentifikasi persamaan linear, menganalisis tiga kemungkinan solusi SPL, dan mengubah SPL ke dalam matriks augmented secara tepat.',
                'petunjuk_belajar' => 'Baca uraian konsep pada setiap halaman pagination, pelajari contoh bertahap, dan selesaikan latihan terbimbing di halaman terakhir setiap subbab.',
                'urutan' => 1,
                'item' => [
                    ['kode' => '1.1', 'judul' => '1.1 Persamaan Linear', 'jenis' => 'materi', 'view' => 'pembelajaran.bab1.subbab1', 'lulus' => 100],
                    ['kode' => '1.2', 'judul' => '1.2 Sistem Persamaan Linear', 'jenis' => 'materi', 'view' => 'pembelajaran.bab1.subbab2', 'lulus' => 100],
                    ['kode' => '1.3', 'judul' => '1.3 Kemungkinan Solusi Sistem Persamaan Linear', 'jenis' => 'materi', 'view' => 'pembelajaran.bab1.subbab3', 'lulus' => 100],
                    ['kode' => '1.4', 'judul' => '1.4 Metode Penyelesaian SPL Menuju Representasi Matriks', 'jenis' => 'materi', 'view' => 'pembelajaran.bab1.subbab4', 'lulus' => 100],
                    ['kode' => '1.R', 'judul' => 'Rangkuman Bab 1', 'jenis' => 'rangkuman', 'view' => 'pembelajaran.bab1.rangkuman', 'lulus' => 100],
                    ['kode' => '1.K', 'judul' => 'Kuis Penguasaan Bab 1', 'jenis' => 'kuis', 'view' => 'pembelajaran.kuis', 'lulus' => 70],
                    ['kode' => '1.RF', 'judul' => 'Refleksi Bab 1', 'jenis' => 'refleksi', 'view' => 'pembelajaran.bab1.refleksi', 'lulus' => 100],
                ],
            ],
            [
                'nomor_bab' => 2,
                'judul_bab' => 'Operasi Baris Elementer',
                'deskripsi' => 'Pengertian dasar Operasi Baris Elementer (OBE) beserta tiga operasi baku yang mempertahankan ekuivalensi sistem persamaan linear.',
                'tujuan_pembelajaran' => 'Mahasiswa mampu memahami konsep ekuivalensi baris dan menerapkan tiga jenis Operasi Baris Elementer dengan notasi standar secara akurat.',
                'petunjuk_belajar' => 'Perhatikan aturan penulisan notasi operasi baris pada setiap transformasi matriks sebelum mengerjakan latihan interaktif.',
                'urutan' => 2,
                'item' => [
                    ['kode' => '2.1', 'judul' => '2.1 Pengertian Operasi Baris Elementer', 'jenis' => 'materi', 'view' => 'pembelajaran.bab2.subbab1', 'lulus' => 100],
                    ['kode' => '2.2', 'judul' => '2.2 Jenis-jenis Operasi Baris Elementer', 'jenis' => 'materi', 'view' => 'pembelajaran.bab2.subbab2', 'lulus' => 100],
                    ['kode' => '2.R', 'judul' => 'Rangkuman Bab 2', 'jenis' => 'rangkuman', 'view' => 'pembelajaran.bab2.rangkuman', 'lulus' => 100],
                    ['kode' => '2.K', 'judul' => 'Kuis Penguasaan Bab 2', 'jenis' => 'kuis', 'view' => 'pembelajaran.kuis', 'lulus' => 70],
                    ['kode' => '2.RF', 'judul' => 'Refleksi Bab 2', 'jenis' => 'refleksi', 'view' => 'pembelajaran.bab2.refleksi', 'lulus' => 100],
                ],
            ],
            [
                'nomor_bab' => 3,
                'judul_bab' => 'Metode Eliminasi Gauss',
                'deskripsi' => 'Syarat bentuk eselon baris, algoritma reduksi matriks menuju bentuk eselon baris, dan teknik substitusi balik untuk menentukan solusi SPL.',
                'tujuan_pembelajaran' => 'Mahasiswa mampu mereduksi matriks augmented menjadi bentuk eselon baris dan menentukan himpunan penyelesaian menggunakan substitusi balik.',
                'petunjuk_belajar' => 'Ikuti urutan pembentukan 1 utama dari kolom paling kiri ke kanan serta penolan elemen di bawah 1 utama secara sistematis.',
                'urutan' => 3,
                'item' => [
                    ['kode' => '3.1', 'judul' => '3.1 Bentuk Eselon Baris', 'jenis' => 'materi', 'view' => 'pembelajaran.bab3.subbab1', 'lulus' => 100],
                    ['kode' => '3.2', 'judul' => '3.2 Penerapan OBE untuk Memperoleh Bentuk Eselon Baris', 'jenis' => 'materi', 'view' => 'pembelajaran.bab3.subbab2', 'lulus' => 100],
                    ['kode' => '3.3', 'judul' => '3.3 Tahap Substitusi Balik pada Eliminasi Gauss', 'jenis' => 'materi', 'view' => 'pembelajaran.bab3.subbab3', 'lulus' => 100],
                    ['kode' => '3.R', 'judul' => 'Rangkuman Bab 3', 'jenis' => 'rangkuman', 'view' => 'pembelajaran.bab3.rangkuman', 'lulus' => 100],
                    ['kode' => '3.K', 'judul' => 'Kuis Penguasaan Bab 3', 'jenis' => 'kuis', 'view' => 'pembelajaran.kuis', 'lulus' => 70],
                    ['kode' => '3.RF', 'judul' => 'Refleksi Bab 3', 'jenis' => 'refleksi', 'view' => 'pembelajaran.bab3.refleksi', 'lulus' => 100],
                ],
            ],
            [
                'nomor_bab' => 4,
                'judul_bab' => 'Metode Eliminasi Gauss-Jordan',
                'deskripsi' => 'Karakteristik bentuk eselon baris tereduksi, penerapan OBE lanjutan ke atas dan ke bawah, serta pembacaan solusi SPL secara langsung.',
                'tujuan_pembelajaran' => 'Mahasiswa mampu mereduksi matriks hingga bentuk eselon baris tereduksi dan membaca solusi tunggal, tak hingga banyak, maupun tidak ada solusi secara langsung.',
                'petunjuk_belajar' => 'Pastikan setiap kolom yang memuat 1 utama memiliki nilai nol di seluruh posisi lain pada kolom tersebut.',
                'urutan' => 4,
                'item' => [
                    ['kode' => '4.1', 'judul' => '4.1 Bentuk Eselon Baris Tereduksi', 'jenis' => 'materi', 'view' => 'pembelajaran.bab4.subbab1', 'lulus' => 100],
                    ['kode' => '4.2', 'judul' => '4.2 Penerapan OBE untuk Memperoleh Bentuk Eselon Baris Tereduksi', 'jenis' => 'materi', 'view' => 'pembelajaran.bab4.subbab2', 'lulus' => 100],
                    ['kode' => '4.3', 'judul' => '4.3 Tahap Penentuan Solusi Langsung pada Eliminasi Gauss-Jordan', 'jenis' => 'materi', 'view' => 'pembelajaran.bab4.subbab3', 'lulus' => 100],
                    ['kode' => '4.R', 'judul' => 'Rangkuman Bab 4', 'jenis' => 'rangkuman', 'view' => 'pembelajaran.bab4.rangkuman', 'lulus' => 100],
                    ['kode' => '4.K', 'judul' => 'Kuis Penguasaan Bab 4', 'jenis' => 'kuis', 'view' => 'pembelajaran.kuis', 'lulus' => 70],
                    ['kode' => '4.RF', 'judul' => 'Refleksi Bab 4', 'jenis' => 'refleksi', 'view' => 'pembelajaran.bab4.refleksi', 'lulus' => 100],
                ],
            ],
        ];

        $urutanGlobal = 1;
        $babPertama = null;

        foreach ($kurikulum as $dataBab) {
            $bab = Bab::create([
                'nomor_bab' => $dataBab['nomor_bab'],
                'judul_bab' => $dataBab['judul_bab'],
                'deskripsi' => $dataBab['deskripsi'],
                'tujuan_pembelajaran' => $dataBab['tujuan_pembelajaran'],
                'petunjuk_belajar' => $dataBab['petunjuk_belajar'],
                'urutan' => $dataBab['urutan'],
            ]);

            if ($dataBab['nomor_bab'] === 1) {
                $babPertama = $bab;
            }

            foreach ($dataBab['item'] as $sub) {
                $subbab = Subbab::create([
                    'bab_id' => $bab->id,
                    'kode_subbab' => $sub['kode'],
                    'judul' => $sub['judul'],
                    'jenis' => $sub['jenis'],
                    'nama_view_blade' => $sub['view'],
                    'batas_lulus' => $sub['lulus'],
                    'urutan_global' => $urutanGlobal,
                ]);

                ProgresBelajar::create([
                    'pengguna_id' => $mahasiswa->id,
                    'subbab_id' => $subbab->id,
                    'status' => $urutanGlobal === 1 ? 'terbuka' : 'terkunci',
                ]);

                $urutanGlobal++;
            }
        }

        // 3. Tahap Penutup: Evaluasi Akhir (Urutan Global 26)
        $evaluasiAkhir = Subbab::create([
            'bab_id' => null,
            'kode_subbab' => 'EA',
            'judul' => 'Evaluasi Akhir Pembelajaran OBE',
            'jenis' => 'evaluasi_akhir',
            'nama_view_blade' => 'pembelajaran.kuis',
            'batas_lulus' => 75,
            'urutan_global' => $urutanGlobal,
        ]);

        ProgresBelajar::create([
            'pengguna_id' => $mahasiswa->id,
            'subbab_id' => $evaluasiAkhir->id,
            'status' => 'terkunci',
        ]);

        // 4. Mengisi 56 Soal Bawaan (Kuis Bab 1-4 dan Evaluasi Akhir)
        $this->call(BankSoalBawaanSeeder::class);

        // 5. Contoh Kelas Buatan Dosen + Salin Soal Kuis Bawaan Otomatis
        $kelasContoh = Kelas::create([
            'dosen_id' => $dosen->id,
            'nama_kelas' => 'Aljabar Linear 2026',
            'tahun_akademik' => '2026',
            'token_kelas' => 'OBE2026A',
            'deskripsi' => 'Kelas mata kuliah Aljabar Linear tahun 2026 dengan fokus pembelajaran Operasi Baris Elementer.',
            'status_aktif' => true,
        ]);

        $kelasContoh->salinSoalBawaan();
    }
}