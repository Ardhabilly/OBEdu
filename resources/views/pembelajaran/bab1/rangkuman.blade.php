@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@include('pembelajaran.partials.responsif_bab1')

@section('konten')
    <style>
        .kotak-rangkuman-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #ffffff;
            padding: 24px 28px;
        }
        @media (max-width: 767.98px) {
            .kotak-rangkuman-modul {
                padding: 1rem;
                min-width: 0;
                overflow-x: auto;
            }
        }
    </style>

    <div class="kartu-materi">
        <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="text-uppercase fw-bold small text-primary">
                    Bab {{ $subbab->bab->nomor_bab }} • {{ $subbab->bab->judul_bab }}
                </span>
                <h4 class="mb-0 fw-bold mt-1">{{ $subbab->judul }}</h4>
            </div>
            <span class="badge rounded-pill px-3 py-2 border text-dark bg-white" id="info-halaman">
                Halaman 1 dari 1
            </span>
        </div>

        <div class="p-4 p-md-5">
            <div class="segmen-materi" data-halaman="1">
                <div class="kotak-rangkuman-modul">
                    <div class="d-flex flex-column gap-4">
                        {{-- 1.1 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>1.1 Persamaan Linear</strong> adalah persamaan matematika yang variabelnya memiliki pangkat tertinggi 1.
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-1">
                                <li>\(a\) adalah <strong>Koefisien</strong> yaitu angka yang bersama dengan variabel.</li>
                                <li>\(x\) adalah <strong>Variabel</strong> yaitu nilai yang belum diketahui dan berdiri sendiri tanpa variabel yang lain.</li>
                                <li>\(b\) adalah <strong>Konstanta</strong> yaitu angka tetap yang berdiri sendiri tanpa memuat variabel.</li>
                            </ul>
                        </div>

                        {{-- 1.2 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>1.2 Sistem Persamaan Linear (SPL)</strong> sekumpulan persamaan linear lebih dari satu.
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-1">
                                <li style="text-align: justify;">
                                    Berdasarkan nilai konstantanya, SPL diklasifikasikan menjadi <strong>SPL Homogen</strong> (apabila seluruh konstanta di ruas kanan bernilai nol sehingga menjamin adanya solusi trivial) dan <strong>SPL Non-Homogen</strong> (apabila terdapat minimal satu konstanta di ruas kanan yang nilainya bukan nol).
                                </li>
                            </ul>
                        </div>

                        {{-- 1.3 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>1.3 Kemungkinan Solusi SPL</strong> hanya terbagi ke dalam tiga karakteristik mutlak:
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li style="text-align: justify;">
                                    <strong>Solusi Tunggal:</strong> Terjadi ketika semua persamaan menunjuk ke satu-satunya nilai jawaban yang pasti, yang secara grafik ditunjukkan oleh garis-garis yang berpotongan hanya pada satu titik.
                                </li>
                                <li style="text-align: justify;">
                                    <strong>Solusi Banyak (Tak Terhingga):</strong> Terjadi ketika persamaan yang satu merupakan kelipatan dari persamaan lain, yang secara visual terlihat dari garis-garis yang saling berimpit.
                                </li>
                                <li style="text-align: justify;">
                                    <strong>Tidak Ada Solusi (Inkonsisten):</strong> Terjadi akibat persamaan memuat petunjuk yang saling bertentangan, sehingga secara grafik garis-garis tersebut sejajar dan tidak pernah berpotongan. Sistem diklasifikasikan konsisten jika memiliki minimal satu solusi, dan inkonsisten jika tidak memiliki solusi sama sekali.
                                </li>
                            </ul>
                        </div>

                        {{-- 1.4 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>1.4 Matriks yang diperbesar (<em>Augmented Matrix</em>)</strong> adalah matriks koefisien (\(A\)) digabungkan dengan matriks konstanta (\(b\)) dengan dibatasi oleh sebuah garis vertikal sehingga matriks baru tersebut memiliki tambahan satu kolom yang berisi nilai-nilai konstanta. <strong>Metode Penyelesaian dan Transformasi Matriks</strong> ditentukan berdasarkan kompleksitas perhitungan sistemnya:
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li style="text-align: justify;">
                                    <strong>Metode Konvensional:</strong> Meliputi teknik Eliminasi, Substitusi, dan Gabungan yang digunakan untuk menyelesaikan perhitungan bersusun pada sistem berskala kecil secara analitis.
                                </li>
                                <li style="text-align: justify;">
                                    <strong>Metode Komputasi:</strong> Operasi manual sangat tidak efisien untuk komputasi skala besar, sehingga kompleksitas variabel harus diekstraksi ke dalam struktur data numerik berupa Matriks.
                                </li>
                                <li style="text-align: justify;">
                                    Representasi komputasi ini dimulai dengan mengekstraksi <strong>Matriks Koefisien</strong> (\(A\)), merepresentasikannya ke dalam notasi standar \(Ax = b\), lalu menggabungkannya ke dalam <strong>Matriks yang Diperbesar (<em>Augmented Matrix</em>)</strong> untuk mengoptimalkan penggunaan memori mesin dalam menyelesaikan algoritma.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="pagination pagination-obe mb-0" id="navigasi-pagination"></ul>

            <div id="area-tombol-selesai">
                <form action="{{ route('pembelajaran.selesai_materi', $subbab->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success rounded-3 fw-semibold px-4">
                        <i class="bi bi-check-circle-fill me-1"></i>Selesai Membaca Rangkuman & Lanjut ke Kuis
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection