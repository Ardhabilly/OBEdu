<?php

namespace Database\Seeders;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\DetailJawabanKuis;
use App\Models\HasilRefleksi;
use App\Models\Kelas;
use App\Models\Pengguna;
use App\Models\ProgresBelajar;
use App\Models\RiwayatKuis;
use App\Models\Subbab;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class DataUjiKelasPilkomSeeder extends Seeder
{
    /**
     * Menjalankan pengisian 2 kelas Pilkom beserta akun dosen,
     * akun mahasiswa bypass, dan 10 akun mahasiswa berprogres bertahap.
     */
    public function run(): void
    {
        $pathPdfSumber = $this->cariFileLembarJawaban();

        if (!BankSoalKuis::whereNull('kelas_id')->exists()) {
            $this->call(BankSoalBawaanSeeder::class);
        }

        $semuaBab = Bab::orderBy('nomor_bab')->get()->keyBy('nomor_bab');
        $semuaSubbab = Subbab::orderBy('urutan_global')->get();

        if ($semuaBab->count() < 4 || $semuaSubbab->isEmpty()) {
            throw new RuntimeException('Data Bab atau Subbab belum tersedia. Jalankan seeder struktur kurikulum terlebih dahulu.');
        }

        $konfigurasiKelas = [
            [
                'nama_kelas' => 'Pendidikan Komputer A',
                'tahun_akademik' => '2026/2027',
                'deskripsi' => 'Kelas Pendidikan Komputer A - Pembelajaran Interaktif Aljabar Linear & Operasi Baris Elementer.',
                'dosen' => [
                    'nama' => 'Dosen Pilkom 1',
                    'nim_nip' => '198801152015041001',
                    'email' => 'dosen.pilkom1@gmail.com',
                ],
                'bypass' => [
                    'nama' => 'Billy',
                    'nim_nip' => '2210131310003',
                    'email' => 'billy.pilkom1@gmail.com',
                ],
                'mahasiswa' => [
                    ['nama' => 'Ahmad Rizky Pratama', 'nim_nip' => '2210131210011', 'email' => 'ahmad.rizky@gmail.com', 'tahap_selesai' => 1],
                    ['nama' => 'Siti Nurhaliza Rahmah', 'nim_nip' => '2210131210012', 'email' => 'siti.nurhaliza@gmail.com', 'tahap_selesai' => 2],
                    ['nama' => 'Muhammad Fauzan Hakim', 'nim_nip' => '2210131210013', 'email' => 'muhammad.fauzan@gmail.com', 'tahap_selesai' => 3],
                    ['nama' => 'Nadia Putri Maharani', 'nim_nip' => '2210131210014', 'email' => 'nadia.putri@gmail.com', 'tahap_selesai' => 4],
                    ['nama' => 'Dimas Aditya Nugroho', 'nim_nip' => '2210131210015', 'email' => 'dimas.aditya@gmail.com', 'tahap_selesai' => 5],
                ],
            ],
            [
                'nama_kelas' => 'Pendidikan Komputer B',
                'tahun_akademik' => '2026/2027',
                'deskripsi' => 'Kelas Pendidikan Komputer B - Pembelajaran Interaktif Aljabar Linear & Operasi Baris Elementer.',
                'dosen' => [
                    'nama' => 'Dosen Pilkom 2',
                    'nim_nip' => '198904202016042002',
                    'email' => 'dosen.pilkom2@gmail.com',
                ],
                'bypass' => [
                    'nama' => 'Ardha',
                    'nim_nip' => '2210131310004',
                    'email' => 'ardha.pilkom2@gmail.com',
                ],
                'mahasiswa' => [
                    ['nama' => 'Rina Maulida Sari', 'nim_nip' => '2210131210021', 'email' => 'rina.maulida@gmail.com', 'tahap_selesai' => 1],
                    ['nama' => 'Bagas Prakoso Wijaya', 'nim_nip' => '2210131210022', 'email' => 'bagas.prakoso@gmail.com', 'tahap_selesai' => 2],
                    ['nama' => 'Aulia Rahma Fitriani', 'nim_nip' => '2210131210023', 'email' => 'aulia.rahma@gmail.com', 'tahap_selesai' => 3],
                    ['nama' => 'Rizki Ramadhan Saputra', 'nim_nip' => '2210131210024', 'email' => 'rizki.ramadhan@gmail.com', 'tahap_selesai' => 4],
                    ['nama' => 'Putri Indah Lestari', 'nim_nip' => '2210131210025', 'email' => 'putri.indah@gmail.com', 'tahap_selesai' => 5],
                ],
            ],
        ];

        $passwordHash = Hash::make('pilkom123');

        DB::transaction(function () use ($konfigurasiKelas, $passwordHash, $semuaBab, $semuaSubbab, $pathPdfSumber) {
            foreach ($konfigurasiKelas as $itemKelas) {
                // 1. Buat atau perbarui akun Dosen
                $dosen = Pengguna::updateOrCreate(
                    ['email' => $itemKelas['dosen']['email']],
                    [
                        'nama' => $itemKelas['dosen']['nama'],
                        'nim_nip' => $itemKelas['dosen']['nim_nip'],
                        'kata_sandi' => $passwordHash,
                        'peran' => 'dosen',
                        'kelas_id' => null,
                    ]
                );

                // 2. Buat atau ambil Kelas
                $kelas = Kelas::firstOrCreate(
                    [
                        'nama_kelas' => $itemKelas['nama_kelas'],
                        'tahun_akademik' => $itemKelas['tahun_akademik'],
                    ],
                    [
                        'token_kelas' => Kelas::buatTokenUnik(),
                        'token_dosen' => Kelas::buatTokenDosenUnik(),
                        'deskripsi' => $itemKelas['deskripsi'],
                        'status_aktif' => true,
                    ]
                );

                $kelas->dosen()->syncWithoutDetaching([$dosen->id]);

                if (!$kelas->bankSoal()->exists()) {
                    $kelas->salinSoalBawaan();
                }

                // 3. Buat akun Mahasiswa Bypass (seluruh subbab terbuka)
                $mahasiswaBypass = Pengguna::updateOrCreate(
                    ['email' => $itemKelas['bypass']['email']],
                    [
                        'nama' => $itemKelas['bypass']['nama'],
                        'nim_nip' => $itemKelas['bypass']['nim_nip'],
                        'kata_sandi' => $passwordHash,
                        'peran' => 'mahasiswa',
                        'kelas_id' => $kelas->id,
                    ]
                );

                foreach ($semuaSubbab as $subbab) {
                    ProgresBelajar::updateOrCreate(
                        [
                            'pengguna_id' => $mahasiswaBypass->id,
                            'subbab_id' => $subbab->id,
                        ],
                        [
                            'status' => 'terbuka',
                            'jumlah_percobaan' => 0,
                        ]
                    );
                }

                // 4. Buat 5 akun Mahasiswa dengan progres bertahap
                foreach ($itemKelas['mahasiswa'] as $dataMhs) {
                    $mahasiswa = Pengguna::updateOrCreate(
                        ['email' => $dataMhs['email']],
                        [
                            'nama' => $dataMhs['nama'],
                            'nim_nip' => $dataMhs['nim_nip'],
                            'kata_sandi' => $passwordHash,
                            'peran' => 'mahasiswa',
                            'kelas_id' => $kelas->id,
                        ]
                    );

                    $this->bangunProgresMahasiswa(
                        $mahasiswa,
                        $kelas,
                        $dataMhs['tahap_selesai'],
                        $semuaBab,
                        $semuaSubbab,
                        $pathPdfSumber
                    );
                }
            }
        });
    }

    /**
     * Membangun progres belajar, riwayat kuis, detail jawaban, unggahan PDF,
     * dan refleksi sesuai tahap akhir yang diselesaikan mahasiswa.
     */
    private function bangunProgresMahasiswa(
        Pengguna $mahasiswa,
        Kelas $kelas,
        int $tahapSelesai,
        $semuaBab,
        $semuaSubbab,
        string $pathPdfSumber
    ): void {
        // Bersihkan riwayat lama jika seeder dijalankan ulang
        $riwayatLamaIds = RiwayatKuis::where('pengguna_id', $mahasiswa->id)->pluck('id');
        if ($riwayatLamaIds->isNotEmpty()) {
            DetailJawabanKuis::whereIn('riwayat_kuis_id', $riwayatLamaIds)->delete();
            RiwayatKuis::whereIn('id', $riwayatLamaIds)->delete();
        }
        ProgresBelajar::where('pengguna_id', $mahasiswa->id)->delete();
        HasilRefleksi::where('pengguna_id', $mahasiswa->id)->delete();

        // Tentukan subbab target terakhir yang berstatus 'selesai'
        if ($tahapSelesai <= 4) {
            $babTarget = $semuaBab->get($tahapSelesai);
            $subbabTarget = $semuaSubbab
                ->where('bab_id', $babTarget->id)
                ->where('jenis', 'kuis')
                ->first();
        } else {
            $subbabTarget = $semuaSubbab
                ->where('jenis', 'evaluasi_akhir')
                ->first();
        }

        if (!$subbabTarget) {
            return;
        }

        $urutanBatasSelesai = (int) $subbabTarget->urutan_global;
        $subbabBerikutnya = $semuaSubbab->firstWhere('urutan_global', '>', $urutanBatasSelesai);

        // Simpan Refleksi untuk bab-bab yang sudah terlewati penuh
        $jumlahBabRefleksi = $tahapSelesai <= 4 ? ($tahapSelesai - 1) : 4;
        for ($nomorBab = 1; $nomorBab <= $jumlahBabRefleksi; $nomorBab++) {
            $babRef = $semuaBab->get($nomorBab);
            if (!$babRef) {
                continue;
            }

            HasilRefleksi::create([
                'pengguna_id' => $mahasiswa->id,
                'bab_id' => $babRef->id,
                'jawaban_refleksi' => $this->buatPayloadRefleksi($nomorBab, $babRef->judul_bab),
                'waktu_kirim' => now()->subDays(10 - $nomorBab),
            ]);
        }

        // Proses setiap subbab sesuai urutan kurikulum
        foreach ($semuaSubbab as $indexUrutan => $subbab) {
            $urutan = (int) $subbab->urutan_global;

            if ($urutan <= $urutanBatasSelesai) {
                if (in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true)) {
                    $skor = $this->simpanRiwayatUjianLengkap(
                        $mahasiswa,
                        $kelas,
                        $subbab,
                        $pathPdfSumber,
                        $indexUrutan
                    );

                    ProgresBelajar::create([
                        'pengguna_id' => $mahasiswa->id,
                        'subbab_id' => $subbab->id,
                        'status' => 'selesai',
                        'skor_terakhir' => $skor,
                        'jumlah_percobaan' => 1,
                        'waktu_selesai' => now()->subDays(max(1, 12 - $indexUrutan)),
                    ]);
                } else {
                    ProgresBelajar::create([
                        'pengguna_id' => $mahasiswa->id,
                        'subbab_id' => $subbab->id,
                        'status' => 'selesai',
                        'skor_terakhir' => 100,
                        'jumlah_percobaan' => 1,
                        'waktu_selesai' => now()->subDays(max(1, 12 - $indexUrutan)),
                    ]);
                }
            } elseif ($subbabBerikutnya && $subbab->id === $subbabBerikutnya->id) {
                ProgresBelajar::create([
                    'pengguna_id' => $mahasiswa->id,
                    'subbab_id' => $subbab->id,
                    'status' => 'terbuka',
                    'jumlah_percobaan' => 0,
                ]);
            }
        }
    }

    /**
     * Membuat RiwayatKuis, DetailJawabanKuis, serta menyalin lembar jawaban.pdf
     * ke storage publik agar dapat dipratinjau di panel penilaian dosen.
     */
    private function simpanRiwayatUjianLengkap(
        Pengguna $mahasiswa,
        Kelas $kelas,
        Subbab $subbab,
        string $pathPdfSumber,
        int $offsetHari
    ): float {
        $jenisUjian = $subbab->jenis === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab';

        $daftarSoal = BankSoalKuis::where('kelas_id', $kelas->id)
            ->where('jenis_ujian', $jenisUjian)
            ->when($jenisUjian === 'kuis_bab', fn ($q) => $q->where('bab_id', $subbab->bab_id))
            ->orderBy('nomor_urut')
            ->get();

        // Salin lembar jawaban.pdf ke direktori penyimpanan ujian
        $namaFileTujuan = 'lembar_jawaban/kelas_' . $kelas->id
            . '/subbab_' . $subbab->id
            . '/lembar_jawaban_mhs_' . $mahasiswa->id . '.pdf';

        Storage::disk('public')->put($namaFileTujuan, File::get($pathPdfSumber));

        // Variasikan sedikit soal yang salah (maksimal 1 soal) agar nilai realistis & tetap lulus (85 - 100)
        $indeksSalah = ($daftarSoal->count() >= 10 && ($mahasiswa->id + $subbab->id) % 3 !== 0)
            ? (($mahasiswa->id + $subbab->id) % $daftarSoal->count())
            : -1;

        $totalBobot = 0;
        $totalSkorDiperoleh = 0;
        $detailJawaban = [];

        foreach ($daftarSoal as $idx => $soal) {
            $totalBobot += (float) $soal->bobot;
            $benar = ($idx !== $indeksSalah);
            $skorSoal = $benar ? (float) $soal->bobot : 0;
            $totalSkorDiperoleh += $skorSoal;

            $detailJawaban[] = [
                'bank_soal_kuis_id' => $soal->id,
                'jawaban_pengguna' => $benar ? $this->ekstrakJawabanBenar($soal) : null,
                'is_benar' => $benar,
                'skor_diperoleh' => $skorSoal,
            ];
        }

        $skorAkhir = $totalBobot > 0
            ? round(($totalSkorDiperoleh / $totalBobot) * 100, 2)
            : 100;

        $riwayat = RiwayatKuis::create([
            'pengguna_id' => $mahasiswa->id,
            'subbab_id' => $subbab->id,
            'skor' => $skorAkhir,
            'skor_otomatis' => $skorAkhir,
            'status_lulus' => true,
            'percobaan_ke' => 1,
            'file_lembar_jawaban' => $namaFileTujuan,
            'waktu_pengerjaan' => now()->subDays(max(1, 12 - $offsetHari)),
            'durasi_detik' => $subbab->jenis === 'evaluasi_akhir' ? 3420 : 1680,
        ]);

        foreach ($detailJawaban as $detail) {
            DetailJawabanKuis::create(array_merge($detail, [
                'riwayat_kuis_id' => $riwayat->id,
            ]));
        }

        return $skorAkhir;
    }

    /**
     * Mengekstrak format jawaban pengguna yang valid dari kunci jawaban setiap tipe soal.
     */
    private function ekstrakJawabanBenar(BankSoalKuis $soal): mixed
    {
        $kunci = $soal->kunci_jawaban;

        return match ($soal->tipe_soal) {
            'isian_teks', 'dropdown' => is_array($kunci) ? ($kunci[0] ?? '') : $kunci,
            'isian_obe' => [
                'notasi' => $kunci['notasi'][0] ?? '',
                'matriks' => $kunci['matriks'] ?? [],
            ],
            'isian_spl_baris' => is_array($kunci)
                ? array_map(fn ($baris) => is_array($baris) ? ($baris[0] ?? '') : $baris, $kunci)
                : [],
            default => $kunci,
        };
    }

    /**
     * Menyusun payload JSON refleksi akhir bab yang sesuai dengan format modul.
     */
    private function buatPayloadRefleksi(int $nomorBab, string $judulBab): string
    {
        if (method_exists(HasilRefleksi::class, 'pertanyaanBab')) {
            $daftarPertanyaan = HasilRefleksi::pertanyaanBab($nomorBab);
            $jawaban = [];

            foreach ($daftarPertanyaan as $no => $meta) {
                if (($meta['tipe'] ?? '') === 'pilihan_bersyarat') {
                    $jawaban[$no] = [
                        'pertanyaan' => $meta['pertanyaan'] ?? '',
                        'pilihan' => 'tidak',
                        'label_pilihan' => $meta['opsi_tidak'] ?? 'Tidak',
                        'uraian' => null,
                    ];
                } else {
                    $jawaban[$no] = [
                        'pertanyaan' => $meta['pertanyaan'] ?? '',
                        'uraian' => 'Saya memahami konsep dan langkah penyelesaian pada materi ' . $judulBab . ' melalui latihan interaktif dan contoh matriks yang diberikan.',
                    ];
                }
            }

            return json_encode([
                'versi' => 2,
                'nomor_bab' => $nomorBab,
                'jawaban' => $jawaban,
            ], JSON_UNESCAPED_UNICODE);
        }

        return 'Saya telah mempelajari dan menyelesaikan seluruh latihan pada ' . $judulBab . ' dengan baik.';
    }

    /**
     * Mencari lokasi file lembar jawaban.pdf yang disiapkan pengguna.
     */
    private function cariFileLembarJawaban(): string
    {
        $kandidatPath = [
            database_path('seeders/files/lembar jawaban.pdf'),
            database_path('seeders/files/lembar_jawaban.pdf'),
            storage_path('app/public/lembar jawaban.pdf'),
            storage_path('app/public/lembar_jawaban.pdf'),
        ];

        foreach ($kandidatPath as $path) {
            if (File::exists($path)) {
                return $path;
            }
        }

        throw new RuntimeException(
            'File "lembar jawaban.pdf" tidak ditemukan. Simpan file tersebut ke "database/seeders/files/lembar jawaban.pdf" sebelum menjalankan seeder.'
        );
    }
}