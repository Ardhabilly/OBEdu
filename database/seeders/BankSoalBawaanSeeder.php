<?php

namespace Database\Seeders;

use App\Models\Bab;
use App\Models\BankSoalKuis;
use App\Models\Kelas;
use Illuminate\Database\Seeder;

class BankSoalBawaanSeeder extends Seeder
{
    public function run(): void
    {
        if (BankSoalKuis::whereNull('kelas_id')->exists()) {
            return;
        }

        $petaBab = Bab::pluck('id', 'nomor_bab');

        $semuaSoal = array_merge(
            self::soalKuisBab1($petaBab[1] ?? null),
            self::soalKuisBab2($petaBab[2] ?? null),
            self::soalKuisBab3($petaBab[3] ?? null),
            self::soalKuisBab4($petaBab[4] ?? null),
            self::soalEvaluasiAkhir()
        );

        foreach ($semuaSoal as $item) {
            BankSoalKuis::create(array_merge($item, [
                'kelas_id' => null,
            ]));
        }

        foreach (Kelas::all() as $kelas) {
            if (!$kelas->bankSoal()->exists()) {
                $kelas->salinSoalBawaan();
            }
        }
    }

    private static function soalKuisBab1(?int $babId): array
    {
        return [
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 1,
                'tipe_soal' => 'checkbox',
                'pertanyaan' => 'Perhatikan bentuk-bentuk persamaan di bawah ini. Berikan tanda centang pada setiap bentuk yang merupakan persamaan linear!',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'opsi' => [
                        '\(x_1 - 2x_2 - 3x_3 + x_4 = 7\)',
                        '\(x + 3\sqrt{y} = 5\)',
                        '\(3x + 2y + z = 14\)',
                        '\(2x + 3y - z + xz = 4\)',
                    ],
                ],
                'kunci_jawaban' => [0, 2],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 2,
                'tipe_soal' => 'isian_teks',
                'pertanyaan' => 'Perhatikan nilai konstanta pada sistem persamaan linear di bawah ini: $$\begin{array}{rcrcrcr} x & + & y & + & z & = & 6 \\\\ 2x & - & y & + & z & = & 3 \\\\ x & + & 2y & - & z & = & 2 \end{array}$$ Berdasarkan hasil pengamatan Anda terhadap nilai konstantanya, tentukan istilah spesifik untuk klasifikasi sistem persamaan linear tersebut.',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => ['placeholder' => 'Masukkan istilah klasifikasi SPL...'],
                'kunci_jawaban' => ['Non-Homogen', 'Non Homogen', 'Nonhomogen'],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 3,
                'tipe_soal' => 'checkbox',
                'pertanyaan' => 'Secara geometris, grafik dari sebuah Sistem Persamaan Linear membentuk dua garis lurus yang saling sejajar. Berdasarkan karakteristik tersebut, berikan tanda centang pada SEMUA pernyataan di bawah ini yang bernilai BENAR, jawaban boleh lebih dari satu:',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'opsi' => [
                        'Sistem persamaan tersebut memiliki solusi tunggal pada titik asal \((0,0)\).',
                        'Sistem persamaan tersebut diklasifikasikan sebagai sistem yang tidak konsisten.',
                        'Sistem persamaan tersebut memiliki penyelesaian yang tak terhingga banyaknya.',
                        'Sistem persamaan tersebut tidak memiliki solusi sama sekali.',
                    ],
                ],
                'kunci_jawaban' => [1, 3],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 4,
                'tipe_soal' => 'isian_teks',
                'pertanyaan' => 'Perhatikan bentuk matriks di bawah ini: $$\left[\begin{array}{ccc:c} 2 & -1 & 3 & 5 \\\\ 4 & 2 & -2 & -1 \\\\ -3 & 1 & 4 & 8 \end{array}\right]$$ Tuliskan istilah matematika (dalam bahasa Inggris) dari jenis matriks di atas!',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => ['placeholder' => 'Masukkan istilah bahasa Inggris...'],
                'kunci_jawaban' => ['Augmented Matrix', 'Matrix Augmented'],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 5,
                'tipe_soal' => 'isian_teks',
                'pertanyaan' => 'Diberikan sebuah matriks yang memuat variabel \(x, y,\) dan \(z\) berikut: $$\left[\begin{array}{ccc:c} 0 & 3 & -1 & 8 \end{array}\right]$$ Tuliskan persamaan linear yang bersesuaian dengan baris matriks di atas!',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => ['placeholder' => 'Contoh: 2x + y - z = 5'],
                'kunci_jawaban' => ['3y - z = 8', '3y - 1z = 8', '0x + 3y - z = 8'],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 6,
                'tipe_soal' => 'dropdown',
                'pertanyaan' => 'Perhatikan grafik sistem persamaan linear di bawah ini. Tentukan kedudukan dua garis tersebut dengan memilih jawaban yang tepat!',
                'instruksi_tambahan' => null,
                'embed_geogebra' => 'https://www.geogebra.org/classic/qrryysgu?embed',
                'konfigurasi_soal' => [
                    'opsi' => ['Berpotongan', 'Berhimpit', 'Sejajar'],
                ],
                'kunci_jawaban' => ['Berhimpit'],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 7,
                'tipe_soal' => 'isian_hp',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut: $$\begin{array}{rcrcrcr} x & + & y & + & z & = & 6 \\\\ 2x & - & y & + & z & = & 3 \\\\ x & + & 2y & - & z & = & 2 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => ['1', '2', '3'],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 8,
                'tipe_soal' => 'isian_matriks',
                'pertanyaan' => 'Perhatikan Sistem Persamaan Linear berikut! $$\begin{array}{rcrcrcr} 2x & + & 3y & - & z & = & 5 \\\\ x & & & + & 2z & = & 4 \\\\ -x & + & y & + & z & = & 0 \end{array}$$ Susunlah matriks koefisien dari sistem persamaan di atas dengan melengkapi isian yang kosong berikut:',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_kiri' => '\(A =\)',
                    'baris' => 3,
                    'kolom' => 3,
                ],
                'kunci_jawaban' => [
                    ['2', '3', '-1'],
                    ['1', '0', '2'],
                    ['-1', '1', '1'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 9,
                'tipe_soal' => 'isian_ax_b',
                'pertanyaan' => 'Perhatikan sistem persamaan linear berikut: $$\begin{array}{rcrcrcr} 4x & - & y & + & 2z & = & 7 \\\\ -x & + & 3y & - & z & = & -2 \\\\ 2x & + & y & + & 5z & = & 10 \end{array}$$ Susunlah sistem persamaan tersebut ke dalam notasi \(A\mathbf{x} = \mathbf{b}\) di bawah ini:',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 3,
                ],
                'kunci_jawaban' => [
                    'A' => [
                        ['4', '-1', '2'],
                        ['-1', '3', '-1'],
                        ['2', '1', '5'],
                    ],
                    'x' => ['x', 'y', 'z'],
                    'b' => ['7', '-2', '10'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 10,
                'tipe_soal' => 'isian_matriks_augmented',
                'pertanyaan' => 'Perhatikan sistem persamaan linear berikut: $$\begin{array}{rcrcrcr} x & - & 2y & + & 3z & = & 9 \\\\ -x & + & 3y & & & = & -4 \\\\ 2x & - & 5y & + & 5z & = & 17 \end{array}$$ Representasikan sistem persamaan di atas ke dalam bentuk Matriks yang Diperbesar dengan melengkapi isian berikut:',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    ['1', '-2', '3', '9'],
                    ['-1', '3', '0', '-4'],
                    ['2', '-5', '5', '17'],
                ],
                'bobot' => 10,
            ],
        ];
    }

    private static function soalKuisBab2(?int $babId): array
    {
        return [
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 1,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 0 & 5 & 2 & 10 \\\\ 1 & 2 & -1 & -3 \\\\ 0 & -3 & 4 & 6 \end{array}\right]$$ Pertukarkan Baris ke-1 dengan baris lain yang memiliki elemen pembuka \(1\).',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B1 <-> B2', 'B2 <-> B1'],
                    'matriks' => [
                        ['1', '2', '-1', '-3'],
                        ['0', '5', '2', '10'],
                        ['0', '-3', '4', '6'],
                    ],
                ],
                'bobot' => 15,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 2,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 0 & 3 & -1 & 6 \\\\ 2 & -4 & 5 & 1 \\\\ 1 & 2 & 3 & 4 \end{array}\right]$$ Pertukarkan Baris ke-1 dengan baris lain yang memiliki elemen pembuka \(1\).',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B1 <-> B3', 'B3 <-> B1'],
                    'matriks' => [
                        ['1', '2', '3', '4'],
                        ['2', '-4', '5', '1'],
                        ['0', '3', '-1', '6'],
                    ],
                ],
                'bobot' => 15,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 3,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 1 & -2 & 3 & 5 \\\\ 0 & 4 & -8 & 12 \\\\ 0 & 2 & 7 & -1 \end{array}\right]$$ Ubahlah elemen pembuka pada Baris ke-2 menjadi angka \(1\) utama.',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B2 <- 1/4 B2', 'B2 <- (1/4)B2'],
                    'matriks' => [
                        ['1', '-2', '3', '5'],
                        ['0', '1', '-2', '3'],
                        ['0', '2', '7', '-1'],
                    ],
                ],
                'bobot' => 15,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 4,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 1 & 3 & -2 & 4 \\\\ 0 & 1 & 6 & -9 \\\\ 0 & 0 & -\frac{3}{5} & 7 \end{array}\right]$$ Ubahlah elemen pembuka pada Baris ke-3 menjadi angka \(1\) utama.',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B3 <- -5/3 B3', 'B3 <- (-5/3)B3'],
                    'matriks' => [
                        ['1', '3', '-2', '4'],
                        ['0', '1', '6', '-9'],
                        ['0', '0', '1', '-35/3'],
                    ],
                ],
                'bobot' => 15,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 5,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 1 & 4 & 2 & 2 \\\\ 3 & 10 & -1 & 4 \\\\ 0 & 2 & 4 & 6 \end{array}\right]$$ Ubahlah elemen pada Baris ke-2 Kolom ke-1 menjadi angka \(0\).',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B2 <- -3B1 + B2', 'B2 <- B2 - 3B1'],
                    'matriks' => [
                        ['1', '4', '2', '2'],
                        ['0', '-2', '-7', '-2'],
                        ['0', '2', '4', '6'],
                    ],
                ],
                'bobot' => 20,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 6,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Perhatikan matriks teraugmentasi berikut! $$\left[\begin{array}{ccc:c} 1 & 2 & -1 & 3 \\\\ 0 & 1 & 4 & 5 \\\\ 0 & -2 & 3 & 6 \end{array}\right]$$ Ubahlah elemen pada Baris ke-3 Kolom ke-2 menjadi angka \(0\).',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B3 <- 2B2 + B3', 'B3 <- B3 + 2B2'],
                    'matriks' => [
                        ['1', '2', '-1', '3'],
                        ['0', '1', '4', '5'],
                        ['0', '0', '11', '16'],
                    ],
                ],
                'bobot' => 20,
            ],
        ];
    }

    private static function soalKuisBab3(?int $babId): array
    {
        return [
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 1,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcr} x & + & 2y & = & 7 \\\\ 3x & + & 5y & = & 17 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 2,
                    'kolom' => 3,
                    'variabel' => ['x', 'y'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2', '7'],
                        ['0', '1', '4'],
                    ],
                    'solusi' => ['-1', '4'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 2,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcr} 2x & - & y & = & 4 \\\\ x & + & y & = & 5 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 2,
                    'kolom' => 3,
                    'variabel' => ['x', 'y'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '1', '5'],
                        ['0', '1', '2'],
                    ],
                    'solusi' => ['3', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 3,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & 2 \\\\ 2x & + & 5y & - & 3z & = & 3 \\\\ -x & + & y & + & 5z & = & 9 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2', '-1', '2'],
                        ['0', '1', '-1', '-1'],
                        ['0', '0', '1', '2'],
                    ],
                    'solusi' => ['2', '1', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 4,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} x & - & y & + & 2z & = & 8 \\\\ 3x & - & y & + & 5z & = & 19 \\\\ 2x & + & y & + & z & = & 4 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '-1', '2', '8'],
                        ['0', '1', '-1/2', '-5/2'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['1', '-1', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 5,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} & & y & - & z & = & -1 \\\\ x & + & y & + & z & = & 6 \\\\ 2x & - & y & + & z & = & 3 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '1', '1', '6'],
                        ['0', '1', '-1', '-1'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['1', '2', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 6,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} x & + & 3y & + & z & = & 5 \\\\ 2x & + & 7y & + & z & = & 7 \\\\ -x & - & 2y & + & 2z & = & 8 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '3', '1', '5'],
                        ['0', '1', '-1', '-3'],
                        ['0', '0', '1', '4'],
                    ],
                    'solusi' => ['-2', '1', '4'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 7,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} x & - & 2y & - & 3z & = & 11 \\\\ -x & + & 3y & + & 2z & = & -12 \\\\ 2x & - & y & - & 4z & = & 14 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '-2', '-3', '11'],
                        ['0', '1', '-1', '-1'],
                        ['0', '0', '1', '-1'],
                    ],
                    'solusi' => ['4', '-2', '-1'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 8,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcr} x & + & y & - & 2z & = & 9 \\\\ 3x & + & 4y & - & 5z & = & 25 \\\\ -2x & + & 2y & + & z & = & 12 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '1', '-2', '9'],
                        ['0', '1', '1', '-2'],
                        ['0', '0', '1', '-38/7'],
                    ],
                    'solusi' => ['-37/7', '24/7', '-38/7'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 9,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcrcr} 3w & + & 2x & - & y & + & z & = & -13 \\\\ 5w & + & 3x & + & 2y & - & 2z & = & -4 \\\\ 3w & + & x & + & 3y & + & z & = & 13 \\\\ -6w & - & 4x & + & 2y & + & z & = & 32 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2/3', '-1/3', '1/3', '-13/3'],
                        ['0', '1', '-11', '11', '-53'],
                        ['0', '0', '1', '-11/7', '27/7'],
                        ['0', '0', '0', '1', '2'],
                    ],
                    'solusi' => ['-4', '2', '7', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 10,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss. $$\begin{array}{rcrcrcrcr} w & + & x & + & y & + & z & = & 15 \\\\ 3w & + & 2x & + & 2y & - & z & = & 25 \\\\ 2w & + & 4x & + & 3y & + & 2z & = & 44 \\\\ w & - & 2x & + & y & + & 3z & = & 3 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '1', '1', '1', '15'],
                        ['0', '1', '1', '4', '20'],
                        ['0', '0', '1', '8', '26'],
                        ['0', '0', '0', '1', '3'],
                    ],
                    'solusi' => ['4', '6', '2', '3'],
                ],
                'bobot' => 10,
            ],
        ];
    }

    private static function soalKuisBab4(?int $babId): array
    {
        return [
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 1,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcr} x & + & y & = & 5 \\\\ 2x & - & y & = & 4 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 2,
                    'kolom' => 3,
                    'variabel' => ['x', 'y'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '3'],
                        ['0', '1', '2'],
                    ],
                    'solusi' => ['3', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 2,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Terapkan Metode Eliminasi Gauss-Jordan untuk menyelesaikan Sistem Persamaan Linear berikut! $$\begin{array}{rcrcr} 2x & + & 3y & = & 12 \\\\ x & - & 2y & = & -1 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 2,
                    'kolom' => 3,
                    'variabel' => ['x', 'y'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '3'],
                        ['0', '1', '2'],
                    ],
                    'solusi' => ['3', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 3,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Terapkan Metode Eliminasi Gauss-Jordan untuk menentukan solusi dari Sistem Persamaan Linear 3 variabel berikut! $$\begin{array}{rcrcrcr} x & + & y & + & z & = & 6 \\\\ 2x & - & y & + & z & = & 3 \\\\ x & + & 2y & - & z & = & 2 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '1'],
                        ['0', '1', '0', '2'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['1', '2', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 4,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} x & - & 2y & + & 3z & = & 9 \\\\ -x & + & 3y & & & = & -4 \\\\ 2x & - & 5y & + & 5z & = & 17 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '1'],
                        ['0', '1', '0', '-1'],
                        ['0', '0', '1', '2'],
                    ],
                    'solusi' => ['1', '-1', '2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 5,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} & & y & - & z & = & -1 \\\\ x & + & y & + & z & = & 6 \\\\ 2x & - & y & + & z & = & 3 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '1'],
                        ['0', '1', '0', '2'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['1', '2', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 6,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} x & - & 3y & + & z & = & 4 \\\\ 2x & - & y & - & 3z & = & -2 \\\\ -x & + & 2y & + & z & = & 1 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '4'],
                        ['0', '1', '0', '1'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['4', '1', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 7,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} x & + & y & - & 2z & = & 9 \\\\ 3x & + & 4y & - & 5z & = & 25 \\\\ -2x & + & 2y & + & z & = & -12 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '5'],
                        ['0', '1', '0', '0'],
                        ['0', '0', '1', '-2'],
                    ],
                    'solusi' => ['5', '0', '-2'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 8,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} 2x & + & y & + & 3z & = & 11 \\\\ 4x & - & 2y & + & 5z & = & 17 \\\\ -x & + & 3y & + & 2z & = & 7 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '13/21'],
                        ['0', '1', '0', '10/21'],
                        ['0', '0', '1', '65/21'],
                    ],
                    'solusi' => ['13/21', '10/21', '65/21'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 9,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcrcr} w & + & x & + & y & + & z & = & 5 \\\\ 2w & + & 3x & + & y & - & z & = & 3 \\\\ w & - & x & + & 2y & + & 2z & = & 5 \\\\ -w & + & 2x & - & y & + & 3z & = & 10 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '0', '2'],
                        ['0', '1', '0', '0', '1'],
                        ['0', '0', '1', '0', '-1'],
                        ['0', '0', '0', '1', '3'],
                    ],
                    'solusi' => ['2', '1', '-1', '3'],
                ],
                'bobot' => 10,
            ],
            [
                'bab_id' => $babId,
                'jenis_ujian' => 'kuis_bab',
                'nomor_urut' => 10,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcrcr} w & + & 2x & - & y & + & z & = & 10 \\\\ 2w & + & x & + & y & - & z & = & -1 \\\\ w & - & x & + & 2y & + & z & = & 1 \\\\ 3w & + & x & + & y & + & 2z & = & 13 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '0', '2'],
                        ['0', '1', '0', '0', '1'],
                        ['0', '0', '1', '0', '-2'],
                        ['0', '0', '0', '1', '4'],
                    ],
                    'solusi' => ['2', '1', '-2', '4'],
                ],
                'bobot' => 10,
            ],
        ];
    }

    private static function soalEvaluasiAkhir(): array
    {
        return [
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 1,
                'tipe_soal' => 'checkbox',
                'pertanyaan' => 'Identifikasilah semua persamaan berikut yang merupakan Persamaan Linear! Pilih semua jawaban yang benar.',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'opsi' => [
                        '\(3x - 2y + z = 7\)',
                        '\(x^2 + y = 5\)',
                        '\(4a - b + 6c = 0\)',
                        '\(mn + p = 9s\)',
                    ],
                ],
                'kunci_jawaban' => [0, 2],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 2,
                'tipe_soal' => 'isian_teks',
                'pertanyaan' => 'Perhatikan Sistem Persamaan Linear berikut: $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & 0 \\\\ 3x & - & y & + & 4z & = & 0 \\\\ -2x & + & 5y & + & z & = & 0 \end{array}$$ Klasifikasikan Sistem Persamaan Linear tersebut berdasarkan nilai konstanta pada ruas kanannya!',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => ['placeholder' => 'Masukkan klasifikasi SPL...'],
                'kunci_jawaban' => ['Homogen'],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 3,
                'tipe_soal' => 'isian_matriks_augmented',
                'pertanyaan' => 'Representasikan Sistem Persamaan Linear berikut ke dalam bentuk matriks yang diperbesar! $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & 4 \\\\ 2x & - & y & + & 3z & = & 5 \\\\ -x & & & + & 2z & = & -1 \end{array}$$',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_kiri' => 'Matriks yang Diperbesar:',
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    ['1', '2', '-1', '4'],
                    ['2', '-1', '3', '5'],
                    ['-1', '0', '2', '-1'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 4,
                'tipe_soal' => 'isian_spl_baris',
                'pertanyaan' => 'Ubahlah setiap baris pada matriks yang diperbesar berikut ke dalam bentuk Sistem Persamaan Linear (gunakan variabel \(x, y,\) dan \(z\) secara berurutan)! $$\left[\begin{array}{ccc:c} 1 & -2 & 0 & 3 \\\\ 0 & 4 & 5 & -6 \\\\ 2 & 0 & -1 & 7 \end{array}\right]$$',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'jumlah_baris' => 3,
                ],
                'kunci_jawaban' => [
                    ['x - 2y = 3', '1x - 2y = 3', 'x - 2y + 0z = 3'],
                    ['4y + 5z = -6', '0x + 4y + 5z = -6'],
                    ['2x - z = 7', '2x - 1z = 7', '2x + 0y - z = 7'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 5,
                'tipe_soal' => 'isian_hp',
                'pertanyaan' => 'Terapkan Metode Eliminasi dan Metode Substitusi untuk menentukan solusi \(x, y,\) dan \(z\) dari Sistem Persamaan Linear berikut! $$\begin{array}{rcrcrcr} x & + & y & + & z & = & 6 \\\\ 2x & + & y & - & z & = & 1 \\\\ x & + & 2y & + & z & = & 8 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => ['1', '2', '3'],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 6,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Terapkan Operasi Baris Elementer untuk mengubah elemen pertama pada baris-1 matriks yang diperbesar berikut menjadi angka \(1\) utama! $$\left[\begin{array}{ccc:c} 2 & -4 & 6 & 8 \end{array}\right]$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 1,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B1 <- 1/2 B1', 'B1 <- (1/2)B1'],
                    'matriks' => [
                        ['1', '-2', '3', '4'],
                    ],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 7,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Terapkan Operasi Baris Elementer berupa pertukaran dua baris pada matriks yang diperbesar berikut agar angka \(1\) utama berada pada baris-1! $$\left[\begin{array}{ccc:c} 0 & 2 & -1 & 4 \\\\ 1 & 3 & 2 & 5 \\\\ 0 & 0 & 1 & 2 \end{array}\right]$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B1 <-> B2', 'B2 <-> B1'],
                    'matriks' => [
                        ['1', '3', '2', '5'],
                        ['0', '2', '-1', '4'],
                        ['0', '0', '1', '2'],
                    ],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 8,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Terapkan Operasi Baris Elementer yang tepat untuk mengubah elemen \(3\) pada baris-2 kolom-1 matriks yang diperbesar berikut menjadi \(0\)! $$\left[\begin{array}{ccc:c} 1 & 2 & -1 & 4 \\\\ 3 & 1 & 2 & 5 \\\\ 0 & 1 & 1 & 3 \end{array}\right]$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B2 <- -3B1 + B2', 'B2 <- B2 - 3B1'],
                    'matriks' => [
                        ['1', '2', '-1', '4'],
                        ['0', '-5', '5', '-7'],
                        ['0', '1', '1', '3'],
                    ],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 9,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Terapkan Operasi Baris Elementer untuk mengubah elemen \(-2\) pada baris-3 kolom-1 matriks yang diperbesar berikut menjadi \(0\)! $$\left[\begin{array}{ccc:c} 1 & -2 & 3 & 2 \\\\ 0 & 1 & -1 & 4 \\\\ -2 & 3 & 1 & 5 \end{array}\right]$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 3,
                    'kolom' => 4,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B3 <- 2B1 + B3', 'B3 <- B3 + 2B1'],
                    'matriks' => [
                        ['1', '-2', '3', '2'],
                        ['0', '1', '-1', '4'],
                        ['0', '-1', '7', '9'],
                    ],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 10,
                'tipe_soal' => 'isian_obe',
                'pertanyaan' => 'Terapkan Operasi Baris Elementer untuk mengubah elemen \(-\frac{1}{2}\) pada baris-4 kolom-1 matriks yang diperbesar berikut menjadi \(0\)! $$\left[\begin{array}{cccc:c} 1 & 2 & -4 & 2 & 6 \\\\ 0 & 1 & 2 & -1 & 3 \\\\ 0 & 0 & 1 & 2 & -2 \\\\ -\frac{1}{2} & 3 & 1 & -2 & 4 \end{array}\right]$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'baris' => 4,
                    'kolom' => 5,
                ],
                'kunci_jawaban' => [
                    'notasi' => ['B4 <- 1/2 B1 + B4', 'B4 <- (1/2)B1 + B4', 'B4 <- B4 + 1/2 B1'],
                    'matriks' => [
                        ['1', '2', '-4', '2', '6'],
                        ['0', '1', '2', '-1', '3'],
                        ['0', '0', '1', '2', '-2'],
                        ['0', '4', '-1', '-1', '7'],
                    ],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 11,
                'tipe_soal' => 'checkbox',
                'pertanyaan' => 'Analisislah setiap matriks berikut dan tentukan semua matriks yang memenuhi seluruh syarat bentuk eselon baris! Pilih semua jawaban yang benar.',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'opsi' => [
                        '\(\displaystyle \begin{bmatrix} 1 & 2 & -1 & 4 \\\\ 0 & 1 & 3 & 2 \\\\ 0 & 0 & 1 & -1 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & -2 & 5 \\\\ 0 & 1 & 3 \\\\ 0 & 0 & 0 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & 0 & 2 \\\\ 0 & 0 & 0 \\\\ 0 & 1 & 4 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & 2 & 3 \\\\ 0 & 2 & 4 \end{bmatrix}\)',
                    ],
                ],
                'kunci_jawaban' => [0, 1],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 12,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & 4 \\\\ 2x & + & 5y & + & z & = & 11 \\\\ -x & + & y & + & 2z & = & 1 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2', '-1', '4'],
                        ['0', '1', '3', '3'],
                        ['0', '0', '1', '1/2'],
                    ],
                    'solusi' => ['3/2', '3/2', '1/2'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 13,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & -3 \\\\ 2x & + & 2y & + & 2z & = & 8 \\\\ -x & + & y & + & 2z & = & 3 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2', '-1', '-3'],
                        ['0', '1', '-2', '-7'],
                        ['0', '0', '1', '3'],
                    ],
                    'solusi' => ['2', '-1', '3'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 14,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcrcrcr} w & + & 2x & - & y & + & z & = & 9 \\\\ 2w & + & 5x & & & + & z & = & 15 \\\\ & & 2x & + & 5y & & & = & -1 \\\\ -w & + & x & + & 9y & + & 2z & = & -2 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '2', '-1', '1', '9'],
                        ['0', '1', '2', '-1', '-3'],
                        ['0', '0', '1', '2', '5'],
                        ['0', '0', '0', '1', '3'],
                    ],
                    'solusi' => ['1', '2', '-1', '3'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 15,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss! $$\begin{array}{rcrcrcrcr} w & + & x & + & y & + & z & = & 10 \\\\ 2w & + & 3x & + & y & + & 2z & = & 19 \\\\ w & + & 2x & + & y & + & 2z & = & 16 \\\\ 3w & + & 4x & + & 4y & + & 7z & = & 51 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '1', '1', '1', '10'],
                        ['0', '1', '-1', '0', '-1'],
                        ['0', '0', '1', '1', '7'],
                        ['0', '0', '0', '1', '4'],
                    ],
                    'solusi' => ['1', '2', '3', '4'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 16,
                'tipe_soal' => 'checkbox',
                'pertanyaan' => 'Analisislah setiap matriks berikut dan tentukan semua matriks yang memenuhi seluruh syarat bentuk eselon baris tereduksi! Pilih semua jawaban yang benar.',
                'instruksi_tambahan' => null,
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'opsi' => [
                        '\(\displaystyle \begin{bmatrix} 1 & 0 & -2 & 3 \\\\ 0 & 1 & 4 & -1 \\\\ 0 & 0 & 0 & 0 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & 2 & 0 & 4 \\\\ 0 & 1 & 3 & 1 \\\\ 0 & 0 & 1 & 2 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & 0 & 2 \\\\ 0 & 1 & 3 \\\\ 0 & 0 & 0 \end{bmatrix}\)',
                        '\(\displaystyle \begin{bmatrix} 1 & 0 & 3 \\\\ 0 & 0 & 0 \\\\ 0 & 1 & 2 \end{bmatrix}\)',
                    ],
                ],
                'kunci_jawaban' => [0, 2],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 17,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} x & + & 2y & - & z & = & 4 \\\\ 2x & + & 5y & + & z & = & 13 \\\\ -x & - & y & + & 6z & = & 5 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '8'],
                        ['0', '1', '0', '-1'],
                        ['0', '0', '1', '2'],
                    ],
                    'solusi' => ['8', '-1', '2'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 18,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcr} x & + & y & + & 2z & = & 3 \\\\ 2x & + & 3y & + & 7z & = & 7 \\\\ -x & + & y & + & 6z & = & 1 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 3,
                    'kolom' => 4,
                    'variabel' => ['x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '3'],
                        ['0', '1', '0', '-2'],
                        ['0', '0', '1', '1'],
                    ],
                    'solusi' => ['3', '-2', '1'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 19,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcrcr} & & x & + & 2y & - & z & = & 4 \\\\ w & + & x & + & y & + & z & = & 5 \\\\ 2w & + & 3x & + & 5y & + & 2z & = & 18 \\\\ -w & + & x & + & 4y & + & 3z & = & 12 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '0', '2'],
                        ['0', '1', '0', '0', '-1'],
                        ['0', '0', '1', '0', '3'],
                        ['0', '0', '0', '1', '1'],
                    ],
                    'solusi' => ['2', '-1', '3', '1'],
                ],
                'bobot' => 5,
            ],
            [
                'bab_id' => null,
                'jenis_ujian' => 'evaluasi_akhir',
                'nomor_urut' => 20,
                'tipe_soal' => 'isian_matriks_solusi',
                'pertanyaan' => 'Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss-Jordan! $$\begin{array}{rcrcrcrcr} w & + & x & - & y & + & 2z & = & 11 \\\\ 2w & + & 3x & & & + & 3z & = & 16 \\\\ -w & & & + & 4y & - & z & = & -13 \\\\ w & - & x & - & 4y & + & 8z & = & 33 \end{array}$$',
                'instruksi_tambahan' => 'Tuliskan rincian perhitungannya pada lembar jawaban.',
                'embed_geogebra' => null,
                'konfigurasi_soal' => [
                    'label_matriks' => 'Matriks dalam bentuk Eselon Baris Tereduksi:',
                    'baris' => 4,
                    'kolom' => 5,
                    'variabel' => ['w', 'x', 'y', 'z'],
                ],
                'kunci_jawaban' => [
                    'matriks' => [
                        ['1', '0', '0', '0', '2'],
                        ['0', '1', '0', '0', '1'],
                        ['0', '0', '1', '0', '-2'],
                        ['0', '0', '0', '1', '3'],
                    ],
                    'solusi' => ['2', '1', '-2', '3'],
                ],
                'bobot' => 5,
            ],
        ];
    }
}