@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .box-rangkuman-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #fffdf7;
            overflow: hidden;
        }
        .header-rangkuman-modul {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1e293b;
            padding: 12px 22px;
            font-weight: 700;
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
                <div class="box-rangkuman-modul">
                    <div class="header-rangkuman-modul">
                        <i class="bi bi-bookmark-star-fill me-2"></i>RANGKUMAN — Metode Eliminasi Gauss
                    </div>

                    <div class="p-4 p-md-5 d-flex flex-column gap-4" style="text-align: justify;">
                        {{-- 3.1 --}}
                        <div>
                            <h6 class="fw-bold text-dark mb-2">
                                3.1 Bentuk Eselon Baris
                            </h6>
                            <p class="mb-2">
                                Bentuk Eselon Baris merupakan standar bentuk akhir dari sebuah matriks agar Sistem Persamaan Linear (SPL) dapat diselesaikan. Suatu matriks dikatakan berada dalam bentuk eselon baris apabila memenuhi tiga syarat mutlak berikut:
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li>
                                    Jika suatu baris tidak seluruh elemennya bernilai nol, maka elemen tak-nol pertama pada baris tersebut haruslah angka \(1\) (disebut sebagai <strong>angka \(1\) utama</strong>).
                                </li>
                                <li>
                                    Jika terdapat baris yang seluruh elemennya bernilai nol, baris-baris tersebut wajib dikelompokkan di bagian paling bawah matriks.
                                </li>
                                <li>
                                    Jika terdapat dua baris berurutan yang tidak seluruh elemennya nol, letak angka \(1\) utama pada baris yang lebih bawah harus berada pada kolom yang lebih kanan dari angka \(1\) utama pada baris di atasnya (membentuk pola tangga menurun ke kanan).
                                </li>
                            </ul>
                        </div>

                        <hr class="my-0">

                        {{-- 3.2 --}}
                        <div>
                            <h6 class="fw-bold text-dark mb-2">
                                3.2 Penerapan OBE untuk Membentuk Matriks Eselon Baris
                            </h6>
                            <p class="mb-2">
                                Penerapan OBE untuk Membentuk Matriks Eselon Baris dilakukan melalui serangkaian tahapan sistematis (kolom demi kolom) pada matriks yang diperbesar.
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li>
                                    <strong>Tujuan Utama:</strong> Mengubah matriks yang diperbesar dari sebuah SPL menjadi bentuk eselon baris menggunakan rumusan Operasi Baris Elementer.
                                </li>
                                <li>
                                    <strong>Prosedur Operasi Baris:</strong> Proses operasi ini dikerjakan secara iteratif (berulang dan berurutan) kolom demi kolom, dari kiri ke kanan. Pada masing-masing kolom, diterapkan dua tahapan operasional baku:
                                    <ul class="mt-1 d-flex flex-column gap-1">
                                        <li>
                                            Mengevaluasi elemen pembuka pada suatu baris dan mengubahnya menjadi angka \(1\) utama menggunakan operasi perkalian konstanta tak nol (\(B_i \leftarrow kB_i\)).
                                        </li>
                                        <li>
                                            Mengeliminasi (mengubah menjadi nol) seluruh elemen yang berada tepat di bawah angka \(1\) utama tersebut menggunakan operasi penjumlahan baris dengan kelipatan baris acuan (\(B_j \leftarrow kB_i + B_j\)).
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>

                        <hr class="my-0">

                        {{-- 3.3 --}}
                        <div>
                            <h6 class="fw-bold text-dark mb-2">
                                3.3 Tahap Substitusi Balik pada Eliminasi Gauss
                            </h6>
                            <p class="mb-2">
                                Tahap Substitusi Balik pada Eliminasi Gauss adalah langkah aljabar terakhir untuk menentukan solusi dari SPL.
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li>
                                    <strong>Tujuan Utama:</strong> Menentukan <strong>solusi</strong> dari Sistem Persamaan Linear \((x_1, x_2, \dots, x_n)\) berdasarkan matriks bentuk eselon baris yang telah diperoleh.
                                </li>
                                <li>
                                    <strong>Proses Pengerjaan:</strong> Proses substitusi balik selalu dimulai dari baris terakhir (terbawah). Hal ini dikarenakan persamaan pada baris terakhir telah memberikan hasil nilai variabel tunggal secara langsung.
                                </li>
                                <li>
                                    <strong>Substitusi:</strong> Nilai variabel tunggal yang ditemukan dari baris terbawah tersebut kemudian disubstitusikan secara berurutan ke dalam persamaan-persamaan pada baris di atasnya untuk menghitung keseluruhan nilai solusi dalam sistem.
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="pagination pagination-obe mb-0" id="navigasi-pagination"></ul>

            <div id="area-tombol-selesai" class="d-none">
                <form action="{{ route('pembelajaran.selesai_materi', $subbab->id) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-success rounded-3 fw-semibold px-4">
                        <i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection