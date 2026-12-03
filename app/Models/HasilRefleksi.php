<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilRefleksi extends Model
{
    protected $table = 'hasil_refleksi';

    protected $fillable = [
        'pengguna_id',
        'bab_id',
        'jawaban_refleksi',
        'waktu_kirim',
    ];

    protected $casts = [
        'waktu_kirim' => 'datetime',
    ];

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'pengguna_id');
    }

    public function bab(): BelongsTo
    {
        return $this->belongsTo(Bab::class, 'bab_id');
    }

    /**
     * Daftar pertanyaan refleksi terstruktur untuk Bab 1 sampai Bab 4.
     */
    public static function pertanyaanBab(int $nomorBab): array
    {
        $bankRefleksi = [
            1 => [
                1 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat mempelajari materi pengenalan Sistem Persamaan Linear tadi, apakah kamu merasa kesulitan saat membedakan mana persamaan linear yang valid dan mana yang bukan?',
                    'opsi_ya' => 'Ya, masih mengalami kendala',
                    'opsi_tidak' => 'Tidak, sudah langsung paham bedanya',
                    'label_uraian' => 'Jelaskan kendala atau pengalaman Anda:',
                    'placeholder' => 'Tuliskan bagian yang masih membingungkan saat membedakan persamaan linear...',
                ],
                2 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Coba ceritakan menggunakan bahasamu sendiri, apa kesimpulan yang kamu dapatkan tentang hubungan antara garis grafik yang sejajar, berpotongan, atau berhimpit dengan jumlah penyelesaian (solusi) dari sistem persamaan tersebut?',
                    'placeholder' => 'Tuliskan kesimpulan hubungan posisi garis grafik dengan jumlah solusi SPL...',
                ],
                3 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Jika kamu diminta menjelaskan apa keuntungan mengubah bentuk sistem persamaan linear yang panjang menjadi bentuk Matriks yang Diperbesar kepada temanmu yang belum paham, bagaimana cara kamu menjelaskannya?',
                    'placeholder' => 'Jelaskan keuntungan penyajian SPL ke dalam matriks yang diperbesar...',
                ],
                4 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat mencoba menyelesaikan soal hitungan pencarian nilai (x, y, dan z) dengan metode eliminasi dan substitusi pada canvas, apakah kamu masih sering mengalami kendala atau merasa kebingungan di langkah tertentu?',
                    'opsi_ya' => 'Ya, masih sering bingung',
                    'opsi_tidak' => 'Tidak, sudah paham alurnya',
                    'label_uraian' => 'Tuliskan alasan atau pengalaman Anda di sini:',
                    'placeholder' => 'Jelaskan langkah eliminasi atau substitusi yang masih dirasa sulit...',
                ],
            ],
            2 => [
                1 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Setelah mempelajari tiga jenis OBE, apakah Anda mengalami kendala dalam mengidentifikasi kapan harus menerapkan operasi pertukaran baris, perkalian konstanta, atau penjumlahan kelipatan baris?',
                    'opsi_ya' => 'Ya, masih mengalami kendala.',
                    'opsi_tidak' => 'Tidak, sudah memahami fungsi masing-masing operasi secara menyeluruh.',
                    'label_uraian' => 'Jelaskan kendala atau pengalaman Anda:',
                    'placeholder' => 'Ceritakan bagian mana yang masih membingungkan saat memilih jenis OBE...',
                ],
                2 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Dengan menggunakan kalimat sendiri, jelaskan apa tujuan utama dilakukannya manipulasi baris pada matriks menggunakan Operasi Baris Elementer (OBE)? Apakah operasi tersebut mengubah himpunan penyelesaian dari sistem persamaan linear asalnya?',
                    'placeholder' => 'Tuliskan tujuan utama OBE dan pengaruhnya terhadap himpunan penyelesaian...',
                ],
                3 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Bagaimana cara Anda menjelaskan secara sistematis dan sederhana kepada rekan mahasiswa mengenai logika penentuan "konstanta pengali (k)" baik menggunakan nilai kebalikan maupun nilai lawan saat melakukan operasi baris?',
                    'placeholder' => 'Jelaskan cara menentukan nilai kebalikan (untuk 1 utama) dan nilai lawan (untuk mengenolkan)...',
                ],
                4 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Berdasarkan latihan penentuan komponen logika (i, j, k) serta perhitungan matriks pada kanvas interaktif, apakah Anda masih menghadapi kendala terkait ketelitian atau pemahaman alur langkah pengerjaan?',
                    'opsi_ya' => 'Ya, masih mengalami kendala ketelitian/alur.',
                    'opsi_tidak' => 'Tidak, sudah memahami alur pengerjaannya dengan baik.',
                    'label_uraian' => 'Tuliskan alasan atau pengalaman Anda di sini:',
                    'placeholder' => 'Tuliskan kendala ketelitian atau alur langkah yang Anda alami...',
                ],
            ],
            3 => [
                1 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat menerapkan tahapan Operasi Baris Elementer pada Eliminasi Gauss (menentukan kapan harus membentuk angka 1 utama dan kapan harus mengenolkan elemen di bawahnya), apakah Anda merasa kesulitan dalam mengingat urutan langkahnya?',
                    'opsi_ya' => 'Ya, terkadang masih tertukar atau bingung urutannya',
                    'opsi_tidak' => 'Tidak, sudah memahami urutan langkahnya',
                    'label_uraian' => 'Jelaskan kendala atau pengalaman Anda:',
                    'placeholder' => 'Jelaskan bagian urutan langkah Eliminasi Gauss yang masih membingungkan...',
                ],
                2 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Jelaskan menggunakan bahasa Anda sendiri, mengapa matriks yang diperbesar perlu diubah menjadi Bentuk Eselon Baris? Kemudahan apa yang diberikan oleh bentuk matriks tersebut saat Anda hendak menentukan solusi dari Sistem Persamaan Linear?',
                    'placeholder' => 'Tuliskan alasan dan kemudahan yang diperoleh dari Bentuk Eselon Baris...',
                ],
                3 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Jika Anda diminta menjelaskan konsep Substitusi Balik (mengapa nilai variabel dicari mulai dari baris paling bawah lalu bergerak naik ke atas) kepada rekan mahasiswa yang belum memahaminya, bagaimana cara Anda menjelaskannya dengan bahasa yang sederhana dan runtut?',
                    'placeholder' => 'Jelaskan alur kerja substitusi balik dari baris terbawah ke atas...',
                ],
                4 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat melakukan perhitungan mandiri pada tahap substitusi balik (terutama ketika berhadapan dengan operasi pecahan, penyamaan penyebut, serta tanda positif dan negatif), apakah Anda masih sering mengalami kendala atau kurang teliti pada langkah tertentu?',
                    'opsi_ya' => 'Ya, masih sering kurang teliti pada perhitungan pecahan atau tanda',
                    'opsi_tidak' => 'Tidak, perhitungan sudah lancar dan teliti',
                    'label_uraian' => 'Jelaskan langkah perhitungan yang paling sering menimbulkan kendala:',
                    'placeholder' => 'Tuliskan bagian perhitungan pecahan atau tanda yang paling sering keliru...',
                ],
            ],
            4 => [
                1 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat melakukan aktivitas pengecekan syarat matriks, apakah Anda masih mengalami kesulitan dalam membedakan secara visual antara matriks dalam bentuk eselon baris dan matriks dalam bentuk eselon baris tereduksi?',
                    'opsi_ya' => 'Ya, saya masih sering terkecoh',
                    'opsi_tidak' => 'Tidak, perbedaannya sudah sangat jelas',
                    'label_uraian' => 'Jelaskan kendala atau pengalaman Anda:',
                    'placeholder' => 'Tuliskan ciri syarat matriks yang sering membuat Anda terkecoh...',
                ],
                2 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Menurut Anda, apakah upaya tambahan untuk mengenolkan seluruh elemen di atas angka 1 utama pada Metode Eliminasi Gauss-Jordan sepadan dibandingkan dengan Metode Eliminasi Gauss? Keuntungan utama apa yang Anda rasakan ketika matriks yang diperbesar telah mencapai bentuk eselon baris tereduksi?',
                    'placeholder' => 'Tuliskan pendapat Anda dan keuntungan utama bentuk eselon baris tereduksi...',
                ],
                3 => [
                    'tipe' => 'uraian',
                    'pertanyaan' => 'Jika Anda diminta menjelaskan kepada rekan mahasiswa mengenai alasan mengapa proses reduksi ke atas pada Metode Eliminasi Gauss-Jordan harus dilakukan mulai dari kolom paling kanan menuju ke kiri atas, bagaimana Anda menjelaskannya secara runtut dan sederhana?',
                    'placeholder' => 'Jelaskan mengapa fase ke atas dimulai dari kolom paling kanan menuju kiri atas...',
                ],
                4 => [
                    'tipe' => 'pilihan_bersyarat',
                    'pertanyaan' => 'Saat menerapkan Operasi Baris Elementer untuk mengenolkan elemen di atas angka 1 utama secara mandiri, apakah Anda merasa tahapan ini lebih membingungkan atau lebih rentan menimbulkan kekeliruan perhitungan (seperti kesalahan tanda positif atau negatif) dibandingkan saat mengerjakan Metode Eliminasi Gauss pada bab sebelumnya?',
                    'opsi_ya' => 'Ya, tahap reduksi ke atas terasa lebih rawan salah hitung',
                    'opsi_tidak' => 'Tidak, tingkat kesulitannya sama dan saya sudah terbiasa',
                    'label_uraian' => 'Tuliskan alasan atau pengalaman Anda di sini:',
                    'placeholder' => 'Ceritakan pengalaman atau bagian perhitungan yang terasa lebih rawan keliru...',
                ],
            ],
        ];

        return $bankRefleksi[$nomorBab] ?? $bankRefleksi[1];
    }

    /**
     * Menguraikan isi jawaban_refleksi (mendukung format JSON terstruktur maupun teks lama).
     */
    public function uraikanJawaban(): array
    {
        $raw = (string) $this->jawaban_refleksi;
        $decoded = json_decode($raw, true);

        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded) && isset($decoded['jawaban'])) {
            return [
                'terstruktur' => true,
                'jawaban' => $decoded['jawaban'],
                'teks_lama' => null,
            ];
        }

        return [
            'terstruktur' => false,
            'jawaban' => [],
            'teks_lama' => $raw,
        ];
    }
}