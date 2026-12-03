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
use Illuminate\Support\Facades\Hash;

class DummyMahasiswaSeeder extends Seeder
{
    public function run(): void
    {
        $kelas = Kelas::first();

        if (!$kelas) {
            $this->command?->error('Belum ada kelas di database. Silakan buat kelas terlebih dahulu melalui Dashboard Dosen.');
            return;
        }

        $semuaSubbab = Subbab::with('bab')->orderBy('urutan_global')->get();
        $semuaBab = Bab::orderBy('nomor_bab')->get();

        $daftarDummy = [
            [
                'nama' => 'Ahmad Fauzi (Dummy)',
                'nim_nip' => '2310131299001',
                'email' => 'ahmad.dummy@kampus.ac.id',
                'persentase_benar' => 1.0,
                'pilihan_refleksi' => 'tidak',
            ],
            [
                'nama' => 'Siti Rahmawati (Dummy)',
                'nim_nip' => '2310131299002',
                'email' => 'siti.dummy@kampus.ac.id',
                'persentase_benar' => 0.85,
                'pilihan_refleksi' => 'ya',
            ],
        ];

        DB::transaction(function () use ($kelas, $semuaSubbab, $semuaBab, $daftarDummy) {
            foreach ($daftarDummy as $idxMhs => $profil) {
                $mahasiswa = Pengguna::where('email', $profil['email'])
                    ->orWhere('nim_nip', $profil['nim_nip'])
                    ->first();

                $dataAkun = [
                    'nama' => $profil['nama'],
                    'nim_nip' => $profil['nim_nip'],
                    'email' => $profil['email'],
                    'kata_sandi' => Hash::make('password123'),
                    'peran' => 'mahasiswa',
                    'kelas_id' => $kelas->id,
                ];

                if ($mahasiswa) {
                    $mahasiswa->update($dataAkun);
                } else {
                    $mahasiswa = Pengguna::create($dataAkun);
                }

                RiwayatKuis::where('pengguna_id', $mahasiswa->id)->delete();

                foreach ($semuaSubbab as $urutan => $subbab) {
                    $skorSubbab = 100;

                    if (in_array($subbab->jenis, ['kuis', 'evaluasi_akhir'], true)) {
                        $jenisUjian = $subbab->jenis === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab';

                        $daftarSoal = BankSoalKuis::where('kelas_id', $kelas->id)
                            ->where('jenis_ujian', $jenisUjian)
                            ->when($jenisUjian === 'kuis_bab', fn ($q) => $q->where('bab_id', $subbab->bab_id))
                            ->orderBy('nomor_urut')
                            ->get();

                        if ($daftarSoal->isNotEmpty()) {
                            $jumlahTargetBenar = max(1, (int) ceil($daftarSoal->count() * $profil['persentase_benar']));
                            $totalBobot = 0;
                            $totalSkorDiperoleh = 0;
                            $detailBuffer = [];

                            foreach ($daftarSoal as $idxSoal => $soal) {
                                $isBenar = ($idxSoal < $jumlahTargetBenar);
                                $jawabanSimulasi = $isBenar ? $this->susunJawabanBenar($soal) : null;
                                $poin = $isBenar ? (float) $soal->bobot : 0;

                                $totalBobot += (float) $soal->bobot;
                                $totalSkorDiperoleh += $poin;

                                $detailBuffer[] = [
                                    'bank_soal_kuis_id' => $soal->id,
                                    'jawaban_pengguna' => $jawabanSimulasi,
                                    'is_benar' => $isBenar,
                                    'skor_diperoleh' => $poin,
                                ];
                            }

                            $skorSubbab = $totalBobot > 0
                                ? round(($totalSkorDiperoleh / $totalBobot) * 100, 2)
                                : 100;

                            $riwayat = RiwayatKuis::create([
                                'pengguna_id' => $mahasiswa->id,
                                'subbab_id' => $subbab->id,
                                'skor' => $skorSubbab,
                                'skor_otomatis' => $skorSubbab,
                                'status_lulus' => true,
                                'percobaan_ke' => 1,
                                'file_lembar_jawaban' => null,
                                'waktu_pengerjaan' => now()->subHours(10 - $urutan)->addMinutes($idxMhs * 15),
                                'durasi_detik' => $subbab->jenis === 'evaluasi_akhir' ? 2450 : 1180,
                            ]);

                            foreach ($detailBuffer as $det) {
                                DetailJawabanKuis::create(array_merge($det, [
                                    'riwayat_kuis_id' => $riwayat->id,
                                ]));
                            }
                        }
                    }

                    ProgresBelajar::updateOrCreate(
                        [
                            'pengguna_id' => $mahasiswa->id,
                            'subbab_id' => $subbab->id,
                        ],
                        [
                            'status' => 'selesai',
                            'jumlah_percobaan' => 1,
                            'skor_terakhir' => $skorSubbab,
                        ]
                    );
                }

                foreach ($semuaBab as $bab) {
                    $nomorBab = (int) $bab->nomor_bab;
                    $pertanyaanBab = HasilRefleksi::pertanyaanBab($nomorBab);
                    $jawabanRefleksi = [];

                    foreach ($pertanyaanBab as $no => $meta) {
                        if ($meta['tipe'] === 'pilihan_bersyarat') {
                            $pilih = $profil['pilihan_refleksi'];
                            $jawabanRefleksi[$no] = [
                                'pertanyaan' => $meta['pertanyaan'],
                                'pilihan' => $pilih,
                                'label_pilihan' => $pilih === 'ya' ? $meta['opsi_ya'] : $meta['opsi_tidak'],
                                'uraian' => $pilih === 'ya'
                                    ? 'Saya masih perlu berlatih lebih teliti pada perhitungan pecahan dan tanda negatif saat operasi baris pada Bab ' . $nomorBab . '.'
                                    : null,
                            ];
                        } else {
                            $jawabanRefleksi[$no] = [
                                'pertanyaan' => $meta['pertanyaan'],
                                'uraian' => 'Melalui latihan interaktif di Bab ' . $nomorBab . ', saya memahami bagaimana transformasi baris menjaga kesetaraan himpunan penyelesaian SPL secara sistematis.',
                            ];
                        }
                    }

                    HasilRefleksi::updateOrCreate(
                        [
                            'pengguna_id' => $mahasiswa->id,
                            'bab_id' => $bab->id,
                        ],
                        [
                            'jawaban_refleksi' => json_encode([
                                'versi' => 2,
                                'nomor_bab' => $nomorBab,
                                'jawaban' => $jawabanRefleksi,
                            ], JSON_UNESCAPED_UNICODE),
                            'waktu_kirim' => now()->subHours(5 - $nomorBab),
                        ]
                    );
                }
            }
        });

        $this->command?->info('Berhasil membuat 2 akun mahasiswa dummy pada kelas "' . $kelas->nama_kelas . '".');
    }

    private function susunJawabanBenar(BankSoalKuis $soal): mixed
    {
        $kunci = $soal->kunci_jawaban;

        return match ($soal->tipe_soal) {
            'checkbox', 'isian_hp', 'isian_matriks', 'isian_matriks_augmented', 'isian_ax_b', 'isian_matriks_solusi' => $kunci,
            'isian_teks', 'dropdown' => is_array($kunci) ? ($kunci[0] ?? '') : (string) $kunci,
            'isian_obe' => [
                'notasi' => is_array($kunci['notasi'] ?? null) ? ($kunci['notasi'][0] ?? '') : ($kunci['notasi'] ?? ''),
                'matriks' => $kunci['matriks'] ?? [],
            ],
            'isian_spl_baris' => is_array($kunci)
                ? array_map(fn ($baris) => is_array($baris) ? ($baris[0] ?? '') : (string) $baris, $kunci)
                : [],
            default => $kunci,
        };
    }
}