@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .kotak-rangkuman-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #ffffff;
            padding: 24px 28px;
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
                        {{-- 2.1 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>2.1 Operasi Baris Elementer (OBE)</strong> merupakan serangkaian operasi dasar yang diterapkan pada baris-baris suatu matriks.
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li style="text-align: justify;">
                                    Tujuan utama dilakukannya operasi ini adalah untuk mengubah matriks menjadi bentuk eselon baris atau eselon baris tereduksi, sehingga penyelesaian (solusi) dari Sistem Persamaan Linear dapat ditentukan dengan lebih mudah dan sistematis.
                                </li>
                                <li style="text-align: justify;">
                                    OBE tidak akan mengubah himpunan penyelesaian dari Sistem Persamaan Linear. Meskipun elemen-elemen di dalam matriksnya diubah melalui operasi ini, solusi akhirnya dipastikan tetap sama.
                                </li>
                            </ul>
                        </div>

                        {{-- 2.2 --}}
                        <div>
                            <p class="mb-2" style="text-align: justify;">
                                <strong>2.2 Jenis-Jenis Operasi Baris Elementer:</strong> Terdapat 3 (tiga) jenis operasi dasar dalam mengubah baris matriks menjadi bentuk eselon:
                            </p>
                            <ol class="mb-0 d-flex flex-column gap-3">
                                <li>
                                    <strong>Pertukaran Dua Baris</strong>
                                    <ul class="mt-1 d-flex flex-column gap-1">
                                        <li style="text-align: justify;">
                                            Operasi ini menukar posisi dua baris di dalam matriks. Ini sama artinya dengan menukar urutan penulisan persamaan, yang mana tidak mengubah nilai apapun.
                                        </li>
                                        <li>Notasi operasi: \(B_i \leftrightarrow B_j\).</li>
                                        <li style="text-align: justify;">
                                            Sebelum mengalikan baris dengan pecahan, operasi ini jauh lebih mudah dan cepat digunakan untuk mendapatkan angka \(1\) utama jika terdapat elemen yang bernilai \(1\) pada kolom yang sama di baris bawahnya.
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <strong>Perkalian Baris dengan Konstanta Tak Nol</strong>
                                    <ul class="mt-1 d-flex flex-column gap-1">
                                        <li style="text-align: justify;">
                                            Operasi ini dilakukan dengan mengalikan seluruh elemen pada suatu baris dengan sebuah konstanta real (\(k\)), dengan syarat konstanta tersebut tidak bernilai nol.
                                        </li>
                                        <li>Notasi operasi: \(B_i \leftarrow kB_i\) (syarat: \(k \neq 0\)).</li>
                                        <li style="text-align: justify;">
                                            Tujuan utama dari operasi ini adalah untuk mengubah suatu elemen tak-nol menjadi angka \(1\) utama.
                                        </li>
                                        <li>Baris yang akan diubah disimbolkan dengan \(B_i\).</li>
                                        <li style="text-align: justify;">
                                            Konstanta pengali (\(k\)) berupa <strong>nilai kebalikan</strong> dari angka awal. Jika elemen target bernilai \(a\), maka nilai konstanta pengalinya (\(k\)) adalah \(\frac{1}{a}\).
                                        </li>
                                    </ul>
                                </li>

                                <li>
                                    <strong>Penjumlahan Baris dengan Kelipatan Baris Lain</strong>
                                    <ul class="mt-1 d-flex flex-column gap-1">
                                        <li style="text-align: justify;">
                                            Operasi ini adalah yang <strong>paling sering digunakan</strong>, dilakukan dengan menjumlahkan suatu baris dengan kelipatan dari baris lain.
                                        </li>
                                        <li style="text-align: justify;">
                                            Tujuan utama operasi ini adalah mengeliminasi (mengubah menjadi nol) elemen tertentu pada sebuah matriks.
                                        </li>
                                        <li>Notasi operasi: \(B_i \leftarrow kB_j + B_i\).</li>
                                        <li>
                                            <strong>Baris yang diubah (\(i\)):</strong> Baris yang memuat elemen untuk dieliminasi menjadi angka \(0\).
                                        </li>
                                        <li style="text-align: justify;">
                                            <strong>Baris acuan (\(j\)):</strong> Proses eliminasi wajib menggunakan baris yang telah memiliki angka \(1\) utama pada kolom yang sama sebagai acuan.
                                        </li>
                                        <li style="text-align: justify;">
                                            <strong>Konstanta pengali (\(k\)):</strong> Konstanta pengali berupa <strong>nilai lawan</strong> dari elemen yang akan dinolkan. Jika elemen yang akan diubah bernilai \(a\), maka nilai konstanta pengalinya (\(k\)) adalah \(-a\).
                                        </li>
                                    </ul>
                                </li>
                            </ol>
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