@extends('layouts.pembelajaran')

@section('judul_halaman', 'Pengenalan Bab ' . $bab->nomor_bab . ' - ' . $bab->judul_bab)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@if ((int) $bab->nomor_bab === 1)
    @include('pembelajaran.partials.responsif_bab1')
@endif

@section('konten')
    <style>
        .kurung-matriks-sim {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 6px;
            padding: 8px 10px;
            background-color: #f8fafc;
        }
        .kurung-matriks-sim::before,
        .kurung-matriks-sim::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 8px;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            pointer-events: none;
        }
        .kurung-matriks-sim::before {
            left: 0;
            border-left: 2px solid #0f172a;
        }
        .kurung-matriks-sim::after {
            right: 0;
            border-right: 2px solid #0f172a;
        }
        .sel-matriks-live {
            min-width: 36px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
            padding: 0 5px;
            transition: all 0.2s ease;
        }
        .sel-matriks-live.terisi {
            background-color: #eef2ff;
            border-color: #6366f1;
            color: #3730a3;
        }
        .baris-grid-spl {
            display: grid;
            grid-template-columns: 28px 38px 13px 16px 38px 13px 16px 38px 13px 16px 38px;
            align-items: center;
            column-gap: 2px;
        }
        .input-sim-spl {
            width: 38px;
            height: 31px;
            text-align: center;
            font-weight: 700;
            font-size: 0.85rem;
            border-radius: 6px;
            border: 1.5px solid #94a3b8;
            padding: 1px 2px;
        }
        .input-sim-spl:focus {
            border-color: #4338ca;
            box-shadow: 0 0 0 0.15rem rgba(67, 56, 202, 0.16);
            outline: none;
        }
        .koef-tetap-spl {
            width: 38px;
            height: 31px;
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 3px;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
        }
        .konstanta-tetap-spl {
            width: 38px;
            height: 31px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
        }
        @media (max-width: 767.98px) {
            /* Kurangi padding bertingkat hanya pada pengenalan Bab 1. */
            #area-utama-materi .kartu-materi > .obe-isi-pengenalan-bab1 {
                padding: 1rem .5rem !important;
            }
            #area-utama-materi .kartu-materi .obe-simulasi-bab1 {
                padding: .75rem .5rem !important;
                min-width: 0;
            }
            .obe-simulasi-bab1 .obe-panel-spl {
                padding: .75rem .5rem !important;
                min-width: 0;
            }
            .obe-simulasi-bab1 .obe-scroll-spl,
            .obe-simulasi-bab1 .obe-scroll-matriks-sim {
                width: 100%;
                max-width: 100%;
                min-width: 0;
                overflow-x: auto;
            }
            .obe-simulasi-bab1 .obe-scroll-spl {
                padding-block: .25rem;
            }
            .obe-simulasi-bab1 .baris-grid-spl {
                width: max-content;
                grid-template-columns: 28px 38px 12px 12px 38px 12px 12px 38px 12px 12px 38px;
                column-gap: 1px;
            }
            #area-utama-materi .kartu-materi .obe-simulasi-bab1 .baris-grid-spl > .badge {
                white-space: nowrap;
                overflow-wrap: normal;
                word-break: normal;
            }
            .obe-simulasi-bab1 .input-sim-spl,
            .obe-simulasi-bab1 .koef-tetap-spl,
            .obe-simulasi-bab1 .konstanta-tetap-spl {
                width: 38px;
                height: 44px;
                font-size: 1rem;
            }
            .obe-simulasi-bab1 .obe-scroll-matriks-sim {
                gap: .25rem !important;
                justify-content: flex-start !important;
                justify-content: safe center !important;
            }
            .obe-simulasi-bab1 .obe-scroll-matriks-sim > * {
                flex-shrink: 0;
            }
            .obe-simulasi-bab1 .kurung-matriks-sim {
                padding: 6px 7px;
                gap: 4px;
            }
            .obe-simulasi-bab1 .sel-matriks-live {
                min-width: 32px;
                padding-inline: 3px;
            }
            .obe-simulasi-bab1 .obe-aksi-spl {
                display: grid !important;
                grid-template-columns: minmax(0, 1fr) auto;
                align-items: stretch;
            }
            .obe-simulasi-bab1 .obe-aksi-spl .btn {
                min-width: 0;
            }
        }
        @media (max-width: 359.98px) {
            .obe-simulasi-bab1 .obe-aksi-spl {
                grid-template-columns: minmax(0, 1fr);
            }
        }
    </style>

    <div class="kartu-materi">
        <div class="banner-bab">
            <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill mb-2">
                <i class="bi bi-compass me-1"></i>Tahap Pengenalan • Bab {{ $bab->nomor_bab }}
            </span>
            <h3 class="mb-2 fw-bold text-uppercase">{{ $bab->judul_bab }}</h3>
            <p class="mb-0 text-white-50" style="max-width: 760px;">{{ $bab->deskripsi }}</p>
        </div>

        <div class="p-4 p-md-5{{ (int) $bab->nomor_bab === 1 ? ' obe-isi-pengenalan-bab1' : '' }}">
            @if ((int) $bab->nomor_bab === 1)
                {{-- 1. Pengenalan & Tujuan Pembelajaran Bab 1 --}}
                <div class="mb-4">
                    <h5 class="fw-bold text-dark mb-3">1. Pengenalan</h5>

                    <div class="p-4 rounded-4 border" style="background-color: #eef2ff; border-color: #c7d2fe !important;">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex">
                                <i class="bi bi-bullseye"></i>
                            </span>
                            <h6 class="fw-bold mb-0 text-primary">Tujuan Pembelajaran</h6>
                        </div>
                        <ol class="mb-0 ps-3 text-dark d-flex flex-column gap-2">
                            <li>Mahasiswa mampu membedakan persamaan linear dan nonlinear berdasarkan karakteristik aljabarnya dengan tepat.</li>
                            <li>Mahasiswa mampu mengidentifikasi komponen dan bentuk umum sistem persamaan linear, meliputi koefisien, variabel, konstanta, serta SPL homogen dan nonhomogen dengan benar.</li>
                            <li>Mahasiswa mampu menganalisis kemungkinan solusi SPL, yaitu solusi tunggal, banyak solusi, atau tidak memiliki solusi, dengan tepat.</li>
                            <li>Mahasiswa mampu menyelesaikan SPL sederhana dengan metode eliminasi dan substitusi dengan benar.</li>
                            <li>Mahasiswa mampu merepresentasikan SPL ke dalam matriks koefisien, bentuk \(Ax = b\), dan matriks yang diperbesar (<em>augmented matrix</em>) dengan tepat.</li>
                        </ol>
                    </div>
                </div>

                {{-- Masalah Kontekstual: Pasar Terapung Lok Baintan --}}
                <div class="row g-4 align-items-start mb-4">
                    <div class="col-lg-7">
                        <p class="mb-3" style="text-align: justify;">
                            <strong>Pasar Terapung Lok Baintan</strong> bukan sekadar tempat wisata biasa, tetapi juga tempat di mana kita bisa menemukan penerapan matematika dalam kehidupan sehari-hari. Bayangkan ada sekelompok wisatawan lokal bernama <strong>Billy</strong>, <strong>Habibi</strong>, dan <strong>Fikri</strong> yang sedang menikmati suasana pasar dari atas perahu (<em>kelotok</em>). Di sana, seorang penjual mendatangi kelotok mereka sambil menawarkan buah-buahan menggunakan pantun yang jenaka. Karena tertarik dengan tawaran tersebut, mereka bertiga memutuskan untuk berbelanja:
                        </p>

                        <ul class="d-flex flex-column gap-2 mb-0">
                            <li><strong>Billy</strong> membeli 3 buah srikaya, 2 buah limau kuit, dan 1 buah ampalam dengan total harga <strong>Rp38.000</strong>.</li>
                            <li><strong>Habibi</strong> membeli 1 buah srikaya, 4 buah limau kuit, dan 2 buah ampalam dengan total harga <strong>Rp46.000</strong>.</li>
                            <li><strong>Fikri</strong> membeli 2 buah srikaya, 1 buah limau kuit, dan 3 buah ampalam dengan total harga <strong>Rp47.000</strong>.</li>
                        </ul>
                    </div>

                    <div class="col-lg-5">
                        <div class="d-flex flex-column gap-3">
                            <figure class="border rounded-4 p-2 bg-light mb-0 text-center shadow-sm">
                                <img src="{{ asset('mahasiswa/pasar_terapung.jpeg') }}"
                                     alt="Pasar Terapung Lok Baintan"
                                     class="img-fluid rounded-3 w-100"
                                     style="max-height: 210px; object-fit: cover;">
                                <figcaption class="small fst-italic text-muted mt-2">
                                    Gambar 1 Pasar Terapung Lok Baintan
                                </figcaption>
                            </figure>

                            <figure class="border rounded-4 p-2 bg-light mb-0 text-center shadow-sm">
                                <img src="{{ asset('mahasiswa/representasi_matriks_transaksi.png') }}"
                                     alt="Representasi Matriks Transaksi"
                                     class="img-fluid rounded-3 w-100"
                                     style="max-height: 220px; object-fit: contain; background: #ffffff;">
                                <figcaption class="small fst-italic text-muted mt-2">
                                    Gambar 2 Representasi Matriks Transaksi
                                </figcaption>
                            </figure>
                        </div>
                    </div>
                </div>

                {{-- Simulasi Interaktif SPL ke Matriks --}}
                <div class="border border-primary-subtle rounded-4 p-4 mb-4 obe-simulasi-bab1" style="background-color: #f8fafc;">
                    <h6 class="fw-bold text-primary mb-2">
                        <i class="bi bi-cpu-fill me-1"></i>Eksplorasi Interaktif: Transformasi SPL ke Bentuk Matriks
                    </h6>
                    <p class="mb-2">
                        Sekarang, mari kita lihat langsung bagaimana sebuah persamaan matematika berubah menjadi matriks.
                    </p>
                    <p class="mb-3">
                        Coba ketikkan Sistem Persamaan Linear (SPL) dari hasil belanjaan Billy, Habibi, dan Fikri ke dalam kotak di bawah. Perhatikan layar Anda! Begitu Anda mengetikkan angkanya, representasi matriks akan langsung terbentuk secara otomatis mengikuti input yang Anda masukkan.
                    </p>

                    <div class="alert alert-warning border-warning-subtle py-2 px-3 small mb-4">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i>
                        <strong>Catatan:</strong> Nilai total harga disederhanakan ke dalam satuan ribuan rupiah (misalnya, Rp38.000 ditulis sebagai <strong>38</strong>).
                    </div>

                    <div class="row g-3 align-items-stretch">
                        {{-- Input Model SPL --}}
                        <div class="col-xl-6">
                            <div class="bg-white border rounded-4 p-3 p-md-4 h-100 d-flex flex-column justify-content-between obe-panel-spl">
                                <div>
                                    <div class="fw-semibold small text-secondary mb-3">
                                        Tuliskan model Sistem Persamaan Linear pada kotak isian berikut:
                                    </div>

                                    <p class="small text-muted mb-2 d-md-none"><i class="bi bi-arrows-expand-vertical me-1" aria-hidden="true" style="display: inline-block; transform: rotate(90deg);"></i>Jika persamaan terpotong, geser ke samping.</p>
                                    <div class="d-flex flex-column gap-2 obe-scroll-spl">
                                        {{-- Persamaan (1) --}}
                                        <div class="baris-grid-spl">
                                            <span class="badge bg-light text-dark border px-1">(1)</span>
                                            <span class="koef-tetap-spl">3</span>
                                            <span class="fw-bold text-center">\(x\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a12" data-kunci="2" placeholder="...">
                                            <span class="fw-bold text-center">\(y\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a13" data-kunci="1" placeholder="...">
                                            <span class="fw-bold text-center">\(z\)</span>
                                            <span class="fw-bold text-center">\(=\)</span>
                                            <span class="konstanta-tetap-spl">38</span>
                                        </div>

                                        {{-- Persamaan (2) --}}
                                        <div class="baris-grid-spl">
                                            <span class="badge bg-light text-dark border px-1">(2)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a21" data-kunci="1" placeholder="...">
                                            <span class="fw-bold text-center">\(x\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a22" data-kunci="4" placeholder="...">
                                            <span class="fw-bold text-center">\(y\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <span class="koef-tetap-spl">2</span>
                                            <span class="fw-bold text-center">\(z\)</span>
                                            <span class="fw-bold text-center">\(=\)</span>
                                            <span class="konstanta-tetap-spl">46</span>
                                        </div>

                                        {{-- Persamaan (3) --}}
                                        <div class="baris-grid-spl">
                                            <span class="badge bg-light text-dark border px-1">(3)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a31" data-kunci="2" placeholder="...">
                                            <span class="fw-bold text-center">\(x\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a32" data-kunci="1" placeholder="...">
                                            <span class="fw-bold text-center">\(y\)</span>
                                            <span class="fw-bold text-center">\(+\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-a33" data-kunci="3" placeholder="...">
                                            <span class="fw-bold text-center">\(z\)</span>
                                            <span class="fw-bold text-center">\(=\)</span>
                                            <input type="text" class="input-sim-spl sim-input" data-target="live-b3" data-kunci="47" placeholder="...">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 pt-3 border-top">
                                    <div class="d-flex flex-wrap gap-2 obe-aksi-spl">
                                        <button type="button" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekSimulasiTransaksi()">
                                            <i class="bi bi-check2-circle me-1"></i>Periksa Model SPL
                                        </button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-3" onclick="resetSimulasiTransaksi()">
                                            Reset
                                        </button>
                                    </div>
                                    <div id="feedback-simulasi-spl" class="small mt-2 fw-semibold"></div>
                                </div>
                            </div>
                        </div>

                        {{-- Output Matriks Otomatis Real-Time --}}
                        <div class="col-xl-6">
                            <div class="bg-white border rounded-4 p-3 p-md-4 h-100 d-flex flex-column justify-content-center obe-panel-spl">
                                <div class="fw-semibold small text-secondary mb-3 text-center">
                                    Jadi berdasarkan angka yang Anda masukkan pada persamaan di samping, representasi matriks transaksinya dituliskan seperti ini:
                                </div>

                                <p class="small text-muted text-center mb-1 d-md-none"><i class="bi bi-arrows-expand-vertical me-1" aria-hidden="true" style="display: inline-block; transform: rotate(90deg);"></i>Geser ke samping jika matriks belum terlihat seluruhnya.</p>
                                <div class="d-flex flex-nowrap justify-content-center align-items-center gap-2 overflow-auto py-2 obe-scroll-matriks-sim">
                                    {{-- Matriks Koefisien A --}}
                                    <div class="kurung-matriks-sim">
                                        <div class="d-flex gap-1">
                                            <span class="sel-matriks-live terisi">3</span>
                                            <span class="sel-matriks-live" id="live-a12">...</span>
                                            <span class="sel-matriks-live" id="live-a13">...</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <span class="sel-matriks-live" id="live-a21">...</span>
                                            <span class="sel-matriks-live" id="live-a22">...</span>
                                            <span class="sel-matriks-live terisi">2</span>
                                        </div>
                                        <div class="d-flex gap-1">
                                            <span class="sel-matriks-live" id="live-a31">...</span>
                                            <span class="sel-matriks-live" id="live-a32">...</span>
                                            <span class="sel-matriks-live" id="live-a33">...</span>
                                        </div>
                                    </div>

                                    {{-- Vektor Variabel x --}}
                                    <div class="kurung-matriks-sim">
                                        <span class="sel-matriks-live terisi" style="min-width: 30px;">\(x\)</span>
                                        <span class="sel-matriks-live terisi" style="min-width: 30px;">\(y\)</span>
                                        <span class="sel-matriks-live terisi" style="min-width: 30px;">\(z\)</span>
                                    </div>

                                    <span class="fw-bold fs-5">=</span>

                                    {{-- Vektor Konstanta b --}}
                                    <div class="kurung-matriks-sim">
                                        <span class="sel-matriks-live terisi">38</span>
                                        <span class="sel-matriks-live terisi">46</span>
                                        <span class="sel-matriks-live" id="live-b3">...</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ((int) $bab->nomor_bab === 2)
                {{-- Pengenalan & Tujuan Pembelajaran Bab 2 --}}
                <div class="mb-4">
                    <div class="p-4 rounded-4 border mb-4" style="background-color: #eef2ff; border-color: #c7d2fe !important;">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex">
                                <i class="bi bi-bullseye"></i>
                            </span>
                            <h6 class="fw-bold mb-0 text-primary">Tujuan Pembelajaran</h6>
                        </div>
                        <ol class="mb-0 ps-3 text-dark d-flex flex-column gap-2">
                            <li>Mahasiswa mampu mengidentifikasi tiga jenis OBE beserta notasinya dengan benar.</li>
                            <li>Mahasiswa mampu menerapkan OBE pada matriks yang diperbesar sesuai target perubahan elemen matriks dengan tepat.</li>
                        </ol>
                    </div>

                    <p class="mb-3" style="text-align: justify;">
                        Seperti yang telah dipelajari pada bab sebelumnya, Sistem Persamaan Linear dapat direpresentasikan ke dalam bentuk <strong>Matriks yang Diperbesar (<em>Augmented Matrix</em>)</strong>. Langkah selanjutnya untuk mencari nilai variabel dari sistem tersebut adalah dengan menggunakan <strong>Operasi Baris Elementer (OBE)</strong>.
                    </p>

                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="h-100 p-3 rounded-4 border bg-light">
                                <div class="badge bg-primary mb-2">Operasi 1</div>
                                <div class="fw-bold text-dark mb-1">Pertukaran Dua Baris</div>
                                <div class="small text-muted">Menukar posisi dua baris dalam matriks (\(B_i \leftrightarrow B_j\)).</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="h-100 p-3 rounded-4 border bg-light">
                                <div class="badge bg-primary mb-2">Operasi 2</div>
                                <div class="fw-bold text-dark mb-1">Perkalian Konstanta Tak Nol</div>
                                <div class="small text-muted">Mengalikan seluruh elemen suatu baris dengan konstanta \(k \neq 0\) (\(B_i \leftarrow kB_i\)).</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="h-100 p-3 rounded-4 border bg-light">
                                <div class="badge bg-primary mb-2">Operasi 3</div>
                                <div class="fw-bold text-dark mb-1">Penjumlahan Kelipatan Baris</div>
                                <div class="small text-muted">Menjumlahkan suatu baris dengan kelipatan baris lain (\(B_i \leftarrow kB_j + B_i\)).</div>
                            </div>
                        </div>
                    </div>
                </div>
            @elseif ((int) $bab->nomor_bab === 3)
                {{-- Pengenalan & Tujuan Pembelajaran Bab 3 --}}
                <div class="mb-4">
                    <div class="p-4 rounded-4 border mb-4" style="background-color: #eef2ff; border-color: #c7d2fe !important;">
                        <div class="d-flex align-items-center mb-3">
                            <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex">
                                <i class="bi bi-bullseye"></i>
                            </span>
                            <h6 class="fw-bold mb-0 text-primary">Tujuan Pembelajaran</h6>
                        </div>
                        <ol class="mb-0 ps-3 text-dark d-flex flex-column gap-2" style="text-align: justify;">
                            <li>Mahasiswa mampu mengidentifikasi matriks dalam bentuk eselon baris berdasarkan kriteria angka \(1\) utama, letak baris nol, dan posisi elemen pembuka (<em>pivot</em>) dengan benar.</li>
                            <li>Mahasiswa mampu menerapkan metode eliminasi Gauss untuk mengubah matriks yang diperbesar menjadi bentuk eselon baris, serta menentukan himpunan penyelesaian sistem persamaan linear melalui substitusi balik dengan benar.</li>
                        </ol>
                    </div>

                    <p class="mb-0" style="text-align: justify;">
                        Pada bagian sebelumnya, Anda telah mempelajari konsep dasar Operasi Baris Elementer (OBE). Pada bab ini, konsep tersebut akan diterapkan melalui serangkaian langkah sistematis untuk menyederhanakan sebuah matriks menjadi bentuk eselon baris, kemudian dilanjutkan dengan substitusi balik untuk memperoleh nilai setiap variabel. Pendekatan penyelesaian yang dilakukan secara bertahap dan terstruktur ini dikenal sebagai <strong>Metode Eliminasi Gauss</strong>.
                    </p>
                </div>
            @elseif ((int) $bab->nomor_bab === 4)
                {{-- Tujuan Pembelajaran Bab 4 --}}
                <div class="card border-0 shadow-sm mb-4" style="border-left: 5px solid #f59e0b !important; border-radius: 12px;">
                    <div class="card-body p-4">
                        <div class="d-inline-block px-3 py-1 mb-3 fw-bold text-dark"
                            style="background-color: #fde68a; border: 1.5px solid #d97706; border-radius: 8px;">
                            <i class="bi bi-bullseye me-1"></i> Tujuan Pembelajaran
                        </div>
                        <ol class="mb-0 ps-3" style="line-height: 1.8;">
                            <li class="mb-2">
                                Mahasiswa mampu mengidentifikasi matriks dalam <strong>bentuk eselon baris tereduksi</strong> berdasarkan syarat-syaratnya dengan tepat.
                            </li>
                            <li>
                                Mahasiswa mampu menerapkan <strong>metode eliminasi Gauss-Jordan</strong> untuk mengubah matriks yang diperbesar menjadi bentuk eselon baris tereduksi dan menentukan solusi sistem persamaan linear secara langsung dengan benar.
                            </li>
                        </ol>
                    </div>
                </div>
            @else
                {{-- Tampilan Pengenalan Default untuk Bab 4 --}}
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border" style="background-color: #eef2ff; border-color: #c7d2fe !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="bg-primary text-white rounded-3 p-2 me-2 d-inline-flex">
                                    <i class="bi bi-bullseye"></i>
                                </span>
                                <h6 class="fw-bold mb-0 text-primary">Tujuan Pembelajaran</h6>
                            </div>
                            <p class="mb-0 small text-dark">{{ $bab->tujuan_pembelajaran }}</p>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border" style="background-color: #f8fafc; border-color: #e2e8f0 !important;">
                            <div class="d-flex align-items-center mb-2">
                                <span class="bg-dark text-white rounded-3 p-2 me-2 d-inline-flex">
                                    <i class="bi bi-journal-check"></i>
                                </span>
                                <h6 class="fw-bold mb-0 text-dark">Petunjuk Penggunaan Media</h6>
                            </div>
                            <p class="mb-0 small text-secondary">{{ $bab->petunjuk_belajar }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 border-top gap-3">
                <span class="small text-muted">
                    <i class="bi bi-shield-lock me-1"></i>Selesaikan setiap subbab secara berurutan untuk membuka tahap berikutnya.
                </span>

                @if ($subbabPertama)
                    <form action="{{ route('pembelajaran.mulai_bab', $bab->id) }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-indigo px-4 py-2">
                            Mulai Belajar: {{ $subbabPertama->judul }} <i class="bi bi-arrow-right ms-2"></i>
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.sim-input').forEach(function (inp) {
            inp.addEventListener('input', function () {
                const targetEl = document.getElementById(inp.dataset.target);
                if (!targetEl) return;

                const val = inp.value.trim();
                if (val !== '') {
                    targetEl.textContent = val;
                    targetEl.classList.add('terisi');
                } else {
                    targetEl.textContent = '...';
                    targetEl.classList.remove('terisi');
                }
            });
        });
    });

    function cekSimulasiTransaksi() {
        const inputs = document.querySelectorAll('.sim-input');
        let semuaBenar = true;

        inputs.forEach(function (inp) {
            const val = inp.value.trim();
            const kunci = inp.dataset.kunci;
            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');

            if (val === kunci) {
                inp.classList.add('border-success', 'bg-success-subtle');
            } else {
                inp.classList.add('border-danger', 'bg-danger-subtle');
                semuaBenar = false;
            }
        });

        const fb = document.getElementById('feedback-simulasi-spl');
        if (!fb) return;

        if (semuaBenar) {
            fb.className = 'small mt-2 fw-semibold text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tepat sekali! Model SPL dan representasi matriks transaksinya sudah sesuai.';
        } else {
            fb.className = 'small mt-2 fw-semibold text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada angka yang belum tepat (ditandai merah). Periksa kembali jumlah buah dan total harga belanjaan.';
        }
    }

    function resetSimulasiTransaksi() {
        document.querySelectorAll('.sim-input').forEach(function (inp) {
            inp.value = '';
            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const targetEl = document.getElementById(inp.dataset.target);
            if (targetEl) {
                targetEl.textContent = '...';
                targetEl.classList.remove('terisi');
            }
        });

        const fb = document.getElementById('feedback-simulasi-spl');
        if (fb) fb.innerHTML = '';
    }
</script>
@endpush