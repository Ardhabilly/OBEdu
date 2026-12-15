@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@include('pembelajaran.partials.responsif_bab1')

@section('konten')
    <style>
        .box-aktivitas-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #ffffff;
            overflow: hidden;
        }
        .header-aktivitas-modul {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1e293b;
            padding: 12px 20px;
            font-weight: 700;
        }
        .input-kecil-spl {
            width: 72px;
            text-align: center;
            font-weight: 600;
        }
        @media (max-width: 767.98px) {
            .obe-koefisien-grid > div {
                min-width: 0;
                display: flex;
                flex-direction: column;
                align-items: stretch;
                gap: .25rem;
            }
            .obe-koefisien-grid .form-control {
                width: 100% !important;
            }
        }
        @media (max-width: 359.98px) {
            .obe-koefisien-grid > div {
                width: 50%;
            }
        }

        /* Penyempurnaan visual Subbab 1.2, khusus mobile. */
        @media (max-width: 767.98px) {
            #area-utama-materi .kartu-materi p[style*="text-align: justify"] {
                text-align: left !important;
            }
            #area-utama-materi .kartu-materi .kotak-matriks {
                padding: .375rem .5rem;
                font-size: .9rem;
            }
            #area-utama-materi .kartu-materi .kotak-matriks mjx-container[display="true"] {
                width: max-content;
                min-width: 100%;
                max-width: none;
                overflow: visible;
                text-align: center !important;
            }
            #area-utama-materi .kartu-materi .obe-petunjuk-geser-spl {
                margin-bottom: .25rem;
            }
            #area-utama-materi .kartu-materi .obe-petunjuk-geser-spl + .kotak-matriks {
                margin-top: .25rem;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: .5rem;
                align-items: stretch;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:nth-child(2) {
                grid-row: 1;
                grid-column: 1;
                justify-self: end;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:nth-child(3) {
                grid-row: 1;
                grid-column: 2;
                justify-self: start;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:first-child {
                grid-row: 2;
                grid-column: 1;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:last-child {
                grid-row: 2;
                grid-column: 2;
            }
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:first-child > .page-link,
            #area-utama-materi .kartu-materi #navigasi-pagination > .page-item:last-child > .page-link {
                width: 100%;
                min-width: 0;
                white-space: normal;
                padding-inline: .25rem;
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
                Halaman 1 dari 2
            </span>
        </div>

        <div class="p-4 p-md-5">
            {{-- ===============================================================
                 HALAMAN 1: URAIAN KONSEP 1.2 SISTEM PERSAMAAN LINEAR
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p style="text-align: justify;">
                    <strong>Sistem Persamaan Linear (SPL)</strong> adalah sekumpulan persamaan linear lebih dari satu. Ketika sebuah masalah di dunia nyata melibatkan beberapa variabel yang saling berkaitan, satu persamaan saja tidak cukup untuk menentukan penyelesaiannya. Kita membutuhkan sekumpulan persamaan yang berlaku secara simultan (bersamaan) untuk menemukan nilai dari variabel-variabel tersebut. Kumpulan persamaan linear yang saling terikat inilah yang kita sebut sebagai Sistem Persamaan Linear.
                </p>

                <div class="box-aktivitas-modul my-4">
                    <div class="header-aktivitas-modul">
                        <i class="bi bi-diagram-3-fill me-2"></i>Bentuk Umum Sistem Persamaan Linear
                    </div>
                    <div class="p-4">
                        <p class="mb-3">
                            Suatu Sistem Persamaan Linear dengan \(m\) persamaan dan \(n\) variabel dapat dituliskan dalam bentuk umum sebagai berikut:
                        </p>

                        <p class="obe-petunjuk-geser-spl small text-muted d-md-none"><i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Geser ke samping jika persamaan belum terlihat seluruhnya.</p>
                        <div class="kotak-matriks text-center">
                            $$\begin{array}{rcrcrcrcr}
                            a_{11}x_1 & + & a_{12}x_2 & + & \cdots & + & a_{1n}x_n & = & b_1 \\
                            a_{21}x_1 & + & a_{22}x_2 & + & \cdots & + & a_{2n}x_n & = & b_2 \\
                            & & & & \vdots & & & & \\
                            a_{m1}x_1 & + & a_{m2}x_2 & + & \cdots & + & a_{mn}x_n & = & b_m
                            \end{array}$$
                        </div>

                        <p class="fw-semibold mb-2 mt-3">Pada bentuk tersebut:</p>
                        <ul class="mb-0 d-flex flex-column gap-2">
                            <li>\(a_{ij}\) dengan \(i \text{ (baris)} = 1, 2, \ldots, m\) dan \(j \text{ (kolom)} = 1, 2, \ldots, n\) adalah <strong>Koefisien</strong>.</li>
                            <li>\(x_1, x_2, \ldots, x_n\) adalah <strong>Variabel</strong>.</li>
                            <li>\(b_1, b_2, \ldots, b_m\) adalah <strong>Konstanta</strong>.</li>
                            <li>Pada setiap baris persamaan, koefisien \(a_{i1}, a_{i2}, \ldots, a_{in}\) tidak semuanya nol.</li>
                        </ul>

                        {{-- Eksplorasi komponen SPL (tidak dinilai) --}}
                        <div class="mt-4 p-3 rounded-3 border bg-light" id="eksplorasi-komponen-spl">
                            <h6 class="fw-bold mb-2">Eksplorasi Komponen SPL</h6>
                            <p class="small mb-3">Tekan salah satu tombol untuk menyorot komponen pada contoh SPL dua variabel berikut.</p>
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button type="button" class="btn btn-outline-primary btn-sm" data-sorot-spl="koefisien" aria-pressed="false" onclick="sorotKomponenSpl('koefisien')">Koefisien</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-sorot-spl="variabel" aria-pressed="false" onclick="sorotKomponenSpl('variabel')">Variabel</button>
                                <button type="button" class="btn btn-outline-primary btn-sm" data-sorot-spl="konstanta" aria-pressed="false" onclick="sorotKomponenSpl('konstanta')">Konstanta</button>
                                <button type="button" class="btn btn-outline-secondary btn-sm active" data-sorot-spl="semua" aria-pressed="true" onclick="sorotKomponenSpl('semua')">Semua</button>
                            </div>
                            <div class="bg-white border rounded-3 p-3 text-center overflow-auto">
                                <div class="text-nowrap mb-2">
                                    <span class="rounded-1" data-komponen-spl="koefisien">\(2\)</span><span class="rounded-1" data-komponen-spl="variabel">\(x\)</span> \(+\) <span class="rounded-1" data-komponen-spl="koefisien">\(3\)</span><span class="rounded-1" data-komponen-spl="variabel">\(y\)</span> \(=\) <span class="rounded-1" data-komponen-spl="konstanta">\(7\)</span>
                                </div>
                                <div class="text-nowrap">
                                    <span class="rounded-1" data-komponen-spl="koefisien">\(4\)</span><span class="rounded-1" data-komponen-spl="variabel">\(x\)</span> \(+\) <span class="rounded-1" data-komponen-spl="koefisien">\(5\)</span><span class="rounded-1" data-komponen-spl="variabel">\(y\)</span> \(=\) <span class="rounded-1" data-komponen-spl="konstanta">\(11\)</span>
                                </div>
                            </div>
                            <p id="keterangan-komponen-spl" class="small text-muted mb-0 mt-2" aria-live="polite">Pilih komponen yang ingin Anda amati.</p>
                        </div>
                    </div>
                </div>

                <p>
                    Jumlah persamaan dan jumlah variabel tidak harus sama, sehingga karakteristik solusi SPL dapat berbeda-beda.
                </p>

                <p class="mb-3">
                    Dalam aljabar, jawaban atau solusi dari sebuah sistem sangat dipengaruhi oleh angka-angka hasil (konstanta) di ruas kanan. Berdasarkan nilai konstanta ini, sistem dibagi menjadi dua jenis:
                </p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-25">
                            <h6 class="fw-bold text-primary mb-2">1. Sistem Persamaan Linear Homogen</h6>
                            <p class="mb-0 small">
                                Sistem disebut <strong>homogen</strong> jika semua konstanta di ruas kanan bernilai nol (\(b_1 = 0, b_2 = 0, \ldots, b_m = 0\)).
                            </p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border border-info-subtle bg-info-subtle bg-opacity-25">
                            <h6 class="fw-bold text-info-emphasis mb-2">2. Sistem Persamaan Linear Non-Homogen</h6>
                            <p class="mb-0 small">
                                Sistem disebut <strong>non-homogen</strong> jika ada minimal satu saja konstanta di ruas kanan yang nilainya bukan nol (\(b_i \neq 0\)).
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: LATIHAN (A & B) DAN AKTIVITAS 1.2
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                {{-- LATIHAN A & B --}}
                <div class="box-aktivitas-modul mb-5" id="box-latihan-12">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Komponen & Klasifikasi SPL</span>
                        <span id="badge-status-latihan-12" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-4">
                            Lengkapi seluruh isian soal A dan B berdasarkan sistem persamaan linear yang diberikan. Pilih jenis SPL pada masing-masing soal sebelum menekan Periksa.
                        </p>

                        <div class="row g-4">
                            {{-- SOAL A --}}
                            <div class="col-lg-6">
                                <div class="p-3 p-md-4 rounded-4 border bg-light h-100">
                                    <div class="fw-bold mb-2">A. Tentukan bagian-bagian dari sistem persamaan linear berikut:</div>
                                    <p class="obe-petunjuk-geser-spl small text-muted d-md-none"><i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Geser ke samping jika persamaan belum terlihat seluruhnya.</p>
                                    <div class="kotak-matriks text-center bg-white">
                                        $$\begin{array}{rcrcrcr}
                                        3x & - & 2y & + & 5z & = & 14 \\
                                        x & + & 4y & - & z & = & 0 \\
                                        -5x & & & + & z & = & -7
                                        \end{array}$$
                                    </div>

                                    <ol class="ps-3 d-flex flex-column gap-3 mb-0 small">
                                        <li>
                                            Banyaknya baris \(i =\)
                                            <input type="text" id="latA-baris" class="form-control form-control-sm d-inline-block input-kecil-spl" placeholder="...">
                                            dan banyaknya kolom \(j =\)
                                            <input type="text" id="latA-kolom" class="form-control form-control-sm d-inline-block input-kecil-spl" placeholder="...">.<br>
                                            <span class="d-inline-block mt-1">
                                                Maka ordo dari matriks koefisien tersebut adalah
                                                <input type="text" id="latA-ordo" class="form-control form-control-sm d-inline-block text-center fw-semibold" style="width: 90px;" placeholder="...">
                                            </span>
                                        </li>
                                        <li>
                                            Tentukan lokasi koefisien (\(a_{ij}\)):
                                            <div class="row g-2 mt-1 obe-koefisien-grid">
                                                <div class="col-4">\(a_{11} =\) <input type="text" id="latA-a11" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{12} =\) <input type="text" id="latA-a12" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{13} =\) <input type="text" id="latA-a13" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{21} =\) <input type="text" id="latA-a21" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{22} =\) <input type="text" id="latA-a22" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{23} =\) <input type="text" id="latA-a23" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{31} =\) <input type="text" id="latA-a31" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{32} =\) <input type="text" id="latA-a32" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{33} =\) <input type="text" id="latA-a33" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                            </div>
                                        </li>
                                        <li>
                                            Banyaknya variabel pada sistem persamaan linear di atas adalah
                                            <input type="text" id="latA-jmlvar" class="form-control form-control-sm d-inline-block" style="width: 54px; text-align:center;" placeholder="...">
                                            yaitu
                                            <input type="text" id="latA-namavar" class="form-control form-control-sm d-inline-block text-center" style="width: 110px;" placeholder="...">
                                        </li>
                                        <li>
                                            Tentukan nilai konstanta (\(b_m\)) dan identifikasi jenis sistem persamaannya:
                                            <ul class="list-unstyled mt-1 d-flex flex-column gap-1">
                                                <li>• \(b_1 =\) <input type="text" id="latA-b1" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                                <li>• \(b_2 =\) <input type="text" id="latA-b2" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                                <li>• \(b_3 =\) <input type="text" id="latA-b3" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                            </ul>
                                            <div class="mt-2">
                                                Jenis sistem persamaan linear secara keseluruhan:
                                                <select id="latA-jenis" class="form-select form-select-sm mt-1" style="max-width: 200px;">
                                                    <option value="">-- Pilih Jenis SPL --</option>
                                                    <option value="Homogen">Homogen</option>
                                                    <option value="Non-homogen">Non-homogen</option>
                                                </select>
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </div>

                            {{-- SOAL B --}}
                            <div class="col-lg-6">
                                <div class="p-3 p-md-4 rounded-4 border bg-light h-100">
                                    <div class="fw-bold mb-2">B. Tentukan bagian-bagian dari sistem persamaan linear berikut:</div>
                                    <p class="obe-petunjuk-geser-spl small text-muted d-md-none"><i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Geser ke samping jika persamaan belum terlihat seluruhnya.</p>
                                    <div class="kotak-matriks text-center bg-white">
                                        $$\begin{array}{rcrcrcr}
                                        4x & + & 3y & - & 2z & = & 0 \\
                                        & & 5y & + & 7z & = & 0 \\
                                        -2x & + & y & + & 6z & = & 0
                                        \end{array}$$
                                    </div>

                                    <ol class="ps-3 d-flex flex-column gap-3 mb-0 small">
                                        <li>
                                            Banyaknya baris \(i =\)
                                            <input type="text" id="latB-baris" class="form-control form-control-sm d-inline-block input-kecil-spl" placeholder="...">
                                            dan banyaknya kolom \(j =\)
                                            <input type="text" id="latB-kolom" class="form-control form-control-sm d-inline-block input-kecil-spl" placeholder="...">.<br>
                                            <span class="d-inline-block mt-1">
                                                Maka ordo dari matriks koefisien tersebut adalah
                                                <input type="text" id="latB-ordo" class="form-control form-control-sm d-inline-block text-center fw-semibold" style="width: 90px;" placeholder="...">
                                            </span>
                                        </li>
                                        <li>
                                            Tentukan lokasi koefisien (\(a_{ij}\)):
                                            <div class="row g-2 mt-1 obe-koefisien-grid">
                                                <div class="col-4">\(a_{11} =\) <input type="text" id="latB-a11" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{12} =\) <input type="text" id="latB-a12" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{13} =\) <input type="text" id="latB-a13" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{21} =\) <input type="text" id="latB-a21" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{22} =\) <input type="text" id="latB-a22" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{23} =\) <input type="text" id="latB-a23" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{31} =\) <input type="text" id="latB-a31" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{32} =\) <input type="text" id="latB-a32" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                                <div class="col-4">\(a_{33} =\) <input type="text" id="latB-a33" class="form-control form-control-sm d-inline-block" style="width: 48px; text-align:center;" placeholder="..."></div>
                                            </div>
                                        </li>
                                        <li>
                                            Banyaknya variabel pada sistem persamaan linear di atas adalah
                                            <input type="text" id="latB-jmlvar" class="form-control form-control-sm d-inline-block" style="width: 54px; text-align:center;" placeholder="...">
                                            yaitu
                                            <input type="text" id="latB-namavar" class="form-control form-control-sm d-inline-block text-center" style="width: 110px;" placeholder="...">
                                        </li>
                                        <li>
                                            Tentukan nilai konstanta (\(b_m\)) dan identifikasi jenis sistem persamaannya:
                                            <ul class="list-unstyled mt-1 d-flex flex-column gap-1">
                                                <li>• \(b_1 =\) <input type="text" id="latB-b1" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                                <li>• \(b_2 =\) <input type="text" id="latB-b2" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                                <li>• \(b_3 =\) <input type="text" id="latB-b3" class="form-control form-control-sm d-inline-block" style="width: 64px; text-align:center;" placeholder="..."></li>
                                            </ul>
                                            <div class="mt-2">
                                                Jenis sistem persamaan linear secara keseluruhan:
                                                <select id="latB-jenis" class="form-select form-select-sm mt-1" style="max-width: 200px;">
                                                    <option value="">-- Pilih Jenis SPL --</option>
                                                    <option value="Homogen">Homogen</option>
                                                    <option value="Non-homogen">Non-homogen</option>
                                                </select>
                                            </div>
                                        </li>
                                    </ol>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-latihan-12" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihan12()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-latihan-12" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihan12()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-latihan-12" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>

                {{-- AKTIVITAS 1.2 --}}
                <div class="box-aktivitas-modul" id="box-aktivitas-12">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 1.2 Pembentukan Sistem Persamaan Linear</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-nilai-akt12" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt12" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="mb-3">
                            Lengkapi isian dan pilih jenis SPL berdasarkan sistem persamaan linear berikut. Centang pernyataan yang menurut Anda benar (dapat lebih dari satu), lalu tekan Periksa setelah seluruh bagian dijawab.
                        </p>

                        <p class="obe-petunjuk-geser-spl small text-muted d-md-none"><i class="bi bi-arrow-left-right me-1" aria-hidden="true"></i>Geser ke samping jika persamaan belum terlihat seluruhnya.</p>
                        <div class="kotak-matriks text-center">
                            $$\begin{array}{rcrcrcr}
                            x & + & y & + & 2z & = & 9 \\
                            & & 4y & - & 3z & = & 1 \\
                            3x & + & 6y & - & 5z & = & 0
                            \end{array}$$
                        </div>

                        <ol class="ps-3 d-flex flex-column gap-3 mt-3 mb-0">
                            <li>
                                Banyaknya baris \(i =\)
                                <input type="text" id="akt12-baris" class="form-control form-control-sm d-inline-block" style="width: 60px; text-align:center;" placeholder="...">
                                dan banyaknya kolom \(j =\)
                                <input type="text" id="akt12-kolom" class="form-control form-control-sm d-inline-block" style="width: 60px; text-align:center;" placeholder="...">.<br class="d-md-none">
                                Maka ordo dari matriks koefisien tersebut adalah
                                <input type="text" id="akt12-ordo" class="form-control form-control-sm d-inline-block text-center" style="width: 95px;" placeholder="...">
                            </li>
                            <li>
                                Tuliskan bentuk persamaan linear pertama dari sistem tersebut!
                                <input type="text" id="akt12-pers1" class="form-control form-control-sm mt-1" style="max-width: 320px;" placeholder="...">
                            </li>
                            <li>
                                Tuliskan bentuk persamaan linear kedua dari sistem tersebut!
                                <input type="text" id="akt12-pers2" class="form-control form-control-sm mt-1" style="max-width: 320px;" placeholder="...">
                            </li>
                            <li>
                                Jika seluruh konstanta di ruas kanan bernilai 0, tentukan jenis sistem persamaan linear di atas dengan memilih jawaban yang tepat:
                                <select id="akt12-jenis" class="form-select form-select-sm d-inline-block ms-1" style="width: auto; min-width: 190px;">
                                    <option value="">-- Pilih Jenis SPL --</option>
                                    <option value="Homogen">Homogen</option>
                                    <option value="Non-homogen">Non-homogen</option>
                                </select>
                            </li>
                            <li>
                                Berdasarkan sistem persamaan linear tersebut, berikan tanda centang pada pernyataan di bawah ini yang bernilai <strong>BENAR</strong>:
                                <div class="d-flex flex-column gap-2 mt-2" id="wadah-cek-akt12">
                                    <label class="form-check p-2 rounded-3 border bg-light mb-0 ps-4" id="lbl-akt12-cek-0">
                                        <input type="checkbox" class="form-check-input akt12-cek" value="0">
                                        <span class="form-check-label">Koefisien \(a_{11}\) bernilai 2.</span>
                                    </label>
                                    <label class="form-check p-2 rounded-3 border bg-light mb-0 ps-4" id="lbl-akt12-cek-1">
                                        <input type="checkbox" class="form-check-input akt12-cek" value="1">
                                        <span class="form-check-label">Nilai koefisien \(a_{21}\) bernilai 0 karena angka di depan variabel \(x\) pada persamaan kedua tidak ditulis secara eksplisit.</span>
                                    </label>
                                    <label class="form-check p-2 rounded-3 border bg-light mb-0 ps-4" id="lbl-akt12-cek-2">
                                        <input type="checkbox" class="form-check-input akt12-cek" value="2">
                                        <span class="form-check-label">Konstanta \(b_2\) bernilai 1.</span>
                                    </label>
                                    <label class="form-check p-2 rounded-3 border bg-light mb-0 ps-4" id="lbl-akt12-cek-3">
                                        <input type="checkbox" class="form-check-input akt12-cek" value="3">
                                        <span class="form-check-label">Secara keseluruhan, sistem persamaan di atas diklasifikasikan sebagai sistem persamaan linear non-homogen.</span>
                                    </label>
                                </div>
                            </li>
                        </ol>

                        {{-- Kunci Jawaban Aktivitas 1.2 (Muncul setelah nilai >= 70) --}}
                        <div id="kunci-aktivitas-12" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Aktivitas 1.2
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-1 text-dark">
                                <li>Banyaknya baris \(i = \mathbf{3}\), banyaknya kolom \(j = \mathbf{3}\), sehingga ordo matriks koefisien = <strong>\(3 \times 3\)</strong>.</li>
                                <li>Persamaan linear pertama: <strong>\(x + y + 2z = 9\)</strong>.</li>
                                <li>Persamaan linear kedua: <strong>\(4y - 3z = 1\)</strong>.</li>
                                <li>Jika seluruh konstanta di ruas kanan bernilai 0, maka SPL tersebut berjenis <strong>Homogen</strong>.</li>
                                <li>Pernyataan yang bernilai BENAR: <strong>pernyataan ke-2</strong> (\(a_{21} = 0\)), <strong>pernyataan ke-3</strong> (\(b_2 = 1\)), dan <strong>pernyataan ke-4</strong> (SPL non-homogen).</li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-akt12" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekAktivitas12()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Aktivitas 1.2
                            </button>
                            <button type="button" id="btn-ulang-akt12" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangAktivitas12()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-aktivitas-12" class="small fw-semibold ms-2"></span>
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
                    <button type="submit" id="btn-selesai-subbab2" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const keyLatihan12 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_12';
    const keyAktivitas12 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_12';

    let latihan12Selesai = false;
    let aktivitas12Selesai = false;

    const kunciLatihan12Exact = {
        'latA-baris': '3', 'latA-kolom': '3',
        'latA-a11': '3', 'latA-a12': '-2', 'latA-a13': '5',
        'latA-a21': '1', 'latA-a22': '4', 'latA-a23': '-1',
        'latA-a31': '-5', 'latA-a32': '0', 'latA-a33': '1',
        'latA-jmlvar': '3', 'latA-b1': '14', 'latA-b2': '0', 'latA-b3': '-7',
        'latA-jenis': 'Non-homogen',
        'latB-baris': '3', 'latB-kolom': '3',
        'latB-a11': '4', 'latB-a12': '3', 'latB-a13': '-2',
        'latB-a21': '0', 'latB-a22': '5', 'latB-a23': '7',
        'latB-a31': '-2', 'latB-a32': '1', 'latB-a33': '6',
        'latB-jmlvar': '3', 'latB-b1': '0', 'latB-b2': '0', 'latB-b3': '0',
        'latB-jenis': 'Homogen'
    };

    document.addEventListener('DOMContentLoaded', function () {
        pulihkanLatihan12();
        pulihkanAktivitas12();
        perbaruiTombolLanjutSubbab2();
    });

    // Sorot komponen pada contoh SPL tanpa mengubah nilai atau progres latihan.
    function sorotKomponenSpl(komponen) {
        const wadah = document.getElementById('eksplorasi-komponen-spl');
        const keterangan = {
            koefisien: 'Koefisien adalah bilangan pengali variabel, yaitu 2, 3, 4, dan 5.',
            variabel: 'Variabel adalah besaran yang nilainya dicari, yaitu x dan y.',
            konstanta: 'Konstanta adalah bilangan pada ruas kanan persamaan, yaitu 7 dan 11.',
            semua: 'Pilih komponen yang ingin Anda amati.'
        };

        wadah.querySelectorAll('[data-komponen-spl]').forEach(elemen => {
            elemen.classList.toggle('bg-warning-subtle', elemen.dataset.komponenSpl === komponen);
        });

        wadah.querySelectorAll('[data-sorot-spl]').forEach(tombol => {
            const aktif = tombol.dataset.sorotSpl === komponen;
            tombol.classList.toggle('active', aktif);
            tombol.setAttribute('aria-pressed', String(aktif));
        });

        document.getElementById('keterangan-komponen-spl').textContent = keterangan[komponen];
    }

    function perbaruiTombolLanjutSubbab2() {
        const btn = document.getElementById('btn-selesai-subbab2');
        if (!btn) return;

        if (latihan12Selesai && aktivitas12Selesai) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut';
        }
    }

    function tandaiField(id, isValid) {
        const el = document.getElementById(id);
        if (!el) return false;
        el.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
        if (isValid) {
            el.classList.add('border-success', 'bg-success-subtle');
            el.dataset.benar = 'true';
            el.disabled = true;
        } else {
            el.classList.add('border-danger', 'bg-danger-subtle');
            el.dataset.benar = 'false';
        }
        return isValid;
    }

    function normalisasiOrdo(str) {
        return str.replace(/\s+/g, '').replace(/×/g, 'x').toLowerCase();
    }

    function normalisasiVar(str) {
        return str.replace(/\s+/g, '').toLowerCase();
    }

    /* =====================================================================
       BAGIAN 1: LATIHAN A & B
       ===================================================================== */
    function validasiSemuaLatihan12() {
        let semuaBenar = true;

        Object.entries(kunciLatihan12Exact).forEach(([id, val]) => {
            if (!tandaiField(id, document.getElementById(id).value.trim() === val)) semuaBenar = false;
        });

        if (!tandaiField('latA-ordo', normalisasiOrdo(document.getElementById('latA-ordo').value) === '3x3')) semuaBenar = false;
        if (!tandaiField('latB-ordo', normalisasiOrdo(document.getElementById('latB-ordo').value) === '3x3')) semuaBenar = false;
        if (!tandaiField('latA-namavar', ['x,y,z', 'xyz'].includes(normalisasiVar(document.getElementById('latA-namavar').value)))) semuaBenar = false;
        if (!tandaiField('latB-namavar', ['x,y,z', 'xyz'].includes(normalisasiVar(document.getElementById('latB-namavar').value)))) semuaBenar = false;

        return semuaBenar;
    }

    function cekLatihan12() {
        if (latihan12Selesai) return;
        const inputs = document.querySelectorAll('input[id^="latA-"], input[id^="latB-"], select[id^="latA-"], select[id^="latB-"]');
        if (!isianLengkap(inputs, 'feedback-latihan-12')) return;

        const semuaBenar = validasiSemuaLatihan12();
        const fb = document.getElementById('feedback-latihan-12');
        const btnUlang = document.getElementById('btn-ulang-latihan-12');

        if (semuaBenar) {
            latihan12Selesai = true;
            const jawabanTersimpan = {};
            document.querySelectorAll('[id^="latA-"], [id^="latB-"]').forEach(el => {
                jawabanTersimpan[el.id] = el.value;
            });
            localStorage.setItem(keyLatihan12, JSON.stringify({ selesai: true, jawaban: jawabanTersimpan }));

            kunciTampilanLatihan12();
            perbaruiTombolLanjutSubbab2();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada isian yang belum tepat (berwarna merah). Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
        }
    }

    function ulangLatihan12() {
        if (latihan12Selesai) return;

        document.querySelectorAll('[id^="latA-"], [id^="latB-"]').forEach(el => {
            if (el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });

        document.getElementById('btn-ulang-latihan-12').classList.add('d-none');
        document.getElementById('feedback-latihan-12').innerHTML = '';
    }

    function kunciTampilanLatihan12() {
        document.querySelectorAll('[id^="latA-"], [id^="latB-"]').forEach(el => {
            el.disabled = true;
        });
        document.getElementById('btn-periksa-latihan-12').classList.add('d-none');
        document.getElementById('btn-ulang-latihan-12').classList.add('d-none');
        document.getElementById('badge-status-latihan-12').classList.remove('d-none');

        const fb = document.getElementById('feedback-latihan-12');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan selesai dan jawaban tersimpan! Seluruh isian pada Soal A dan B sudah benar.';
    }

    function pulihkanLatihan12() {
        const raw = localStorage.getItem(keyLatihan12);
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            if (data.selesai && data.jawaban) {
                Object.entries(data.jawaban).forEach(([id, val]) => {
                    const el = document.getElementById(id);
                    if (el) el.value = val;
                });
                validasiSemuaLatihan12();
                latihan12Selesai = true;
                kunciTampilanLatihan12();
            }
        } catch (e) {
            localStorage.removeItem(keyLatihan12);
        }
    }

    /* =====================================================================
       BAGIAN 2: AKTIVITAS 1.2 (DENGAN NILAI & KUNCI JAWABAN)
       ===================================================================== */
    function hitungDanTandaiAktivitas12() {
        let poin = 0;

        if (tandaiField('akt12-baris', document.getElementById('akt12-baris').value.trim() === '3')) poin++;
        if (tandaiField('akt12-kolom', document.getElementById('akt12-kolom').value.trim() === '3')) poin++;
        if (tandaiField('akt12-ordo', normalisasiOrdo(document.getElementById('akt12-ordo').value) === '3x3')) poin++;

        const p1 = document.getElementById('akt12-pers1').value.replace(/\s+/g, '').toLowerCase();
        if (tandaiField('akt12-pers1', ['x+y+2z=9', '1x+1y+2z=9'].includes(p1))) poin++;

        const p2 = document.getElementById('akt12-pers2').value.replace(/\s+/g, '').toLowerCase();
        if (tandaiField('akt12-pers2', ['4y-3z=1', '0x+4y-3z=1'].includes(p2))) poin++;

        if (tandaiField('akt12-jenis', document.getElementById('akt12-jenis').value === 'Homogen')) poin++;

        let poinCheckbox = 0;
        const kunciCek = ['1', '2', '3'];
        document.querySelectorAll('.akt12-cek').forEach(cb => {
            const lbl = document.getElementById('lbl-akt12-cek-' + cb.value);
            lbl.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'bg-light');

            if (cb.checked) {
                if (kunciCek.includes(cb.value)) {
                    lbl.classList.add('border-success', 'bg-success-subtle');
                    cb.dataset.benar = 'true';
                    cb.disabled = true;
                    poinCheckbox++;
                } else {
                    lbl.classList.add('border-danger', 'bg-danger-subtle');
                    cb.dataset.benar = 'false';
                    poinCheckbox--;
                }
            } else {
                lbl.classList.add('bg-light');
                cb.dataset.benar = 'false';
            }
        });

        poin += Math.max(0, poinCheckbox);
        return Math.round((poin / 9) * 100);
    }

    function cekAktivitas12() {
        if (aktivitas12Selesai) return;
        const inputs = document.querySelectorAll('input[type="text"][id^="akt12-"], select[id^="akt12-"]');
        if (!isianLengkap(inputs, 'feedback-aktivitas-12')) return;
        if (!pilihanLengkap('.akt12-cek', 'feedback-aktivitas-12')) return;

        const nilai = hitungDanTandaiAktivitas12();
        const fb = document.getElementById('feedback-aktivitas-12');
        const btnUlang = document.getElementById('btn-ulang-akt12');

        if (nilai >= 70) {
            aktivitas12Selesai = true;
            const jawabanTersimpan = {
                'akt12-baris': document.getElementById('akt12-baris').value,
                'akt12-kolom': document.getElementById('akt12-kolom').value,
                'akt12-ordo': document.getElementById('akt12-ordo').value,
                'akt12-pers1': document.getElementById('akt12-pers1').value,
                'akt12-pers2': document.getElementById('akt12-pers2').value,
                'akt12-jenis': document.getElementById('akt12-jenis').value,
                'cek': Array.from(document.querySelectorAll('.akt12-cek:checked')).map(cb => cb.value)
            };
            localStorage.setItem(keyAktivitas12, JSON.stringify({
                selesai: true,
                nilai: nilai,
                jawaban: jawabanTersimpan
            }));

            kunciTampilanAktivitas12(nilai);
            perbaruiTombolLanjutSubbab2();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda: <strong>${nilai} / 100</strong> (di bawah 70). Silakan tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang masih salah.`;
        }
    }

    function ulangAktivitas12() {
        if (aktivitas12Selesai) return;

        ['akt12-baris', 'akt12-kolom', 'akt12-ordo', 'akt12-pers1', 'akt12-pers2', 'akt12-jenis'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });

        document.querySelectorAll('.akt12-cek').forEach(cb => {
            if (cb.dataset.benar !== 'true') {
                cb.checked = false;
                cb.disabled = false;
                const lbl = document.getElementById('lbl-akt12-cek-' + cb.value);
                if (lbl) {
                    lbl.classList.remove('border-danger', 'bg-danger-subtle', 'border-success', 'bg-success-subtle');
                    lbl.classList.add('bg-light');
                }
            }
        });

        document.getElementById('btn-ulang-akt12').classList.add('d-none');
        document.getElementById('feedback-aktivitas-12').innerHTML = '';
    }

    function kunciTampilanAktivitas12(nilai) {
        ['akt12-baris', 'akt12-kolom', 'akt12-ordo', 'akt12-pers1', 'akt12-pers2', 'akt12-jenis'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        document.querySelectorAll('.akt12-cek').forEach(cb => cb.disabled = true);

        document.getElementById('btn-periksa-akt12').classList.add('d-none');
        document.getElementById('btn-ulang-akt12').classList.add('d-none');

        const badgeNilai = document.getElementById('badge-nilai-akt12');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt12').classList.remove('d-none');

        const kotakKunci = document.getElementById('kunci-aktivitas-12');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-12');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 1.2 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>! Kunci jawaban telah ditampilkan di atas.`;
    }

    function pulihkanAktivitas12() {
        const raw = localStorage.getItem(keyAktivitas12);
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            if (data.selesai && data.jawaban) {
                ['akt12-baris', 'akt12-kolom', 'akt12-ordo', 'akt12-pers1', 'akt12-pers2', 'akt12-jenis'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el && data.jawaban[id] !== undefined) el.value = data.jawaban[id];
                });

                if (Array.isArray(data.jawaban.cek)) {
                    document.querySelectorAll('.akt12-cek').forEach(cb => {
                        cb.checked = data.jawaban.cek.includes(cb.value);
                    });
                }

                hitungDanTandaiAktivitas12();
                aktivitas12Selesai = true;
                kunciTampilanAktivitas12(data.nilai ?? 100);
            }
        } catch (e) {
            localStorage.removeItem(keyAktivitas12);
        }
    }
</script>
@endpush