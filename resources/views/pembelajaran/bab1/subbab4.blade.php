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
        .kotak-rumus-abu {
            background-color: #e2e8f0;
            border: 1.5px solid #f97316;
            border-radius: 10px;
            padding: 8px 22px;
            display: inline-block;
            font-weight: 700;
        }
        .wadah-matriks-input {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 6px;
            padding: 8px 12px;
            background-color: #ffffff;
            border-radius: 6px;
            vertical-align: middle;
        }
        .wadah-matriks-input::before,
        .wadah-matriks-input::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 8px;
            border-top: 2.5px solid #0f172a;
            border-bottom: 2.5px solid #0f172a;
            pointer-events: none;
        }
        .wadah-matriks-input::before {
            left: 0;
            border-left: 2.5px solid #0f172a;
        }
        .wadah-matriks-input::after {
            right: 0;
            border-right: 2.5px solid #0f172a;
        }
        .sel-input-matriks {
            width: 42px;
            height: 32px;
            text-align: center;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 2px;
        }
        .sel-tetap-matriks {
            width: 38px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
            color: #1e293b;
        }
        .garis-pemisah-aug {
            width: 0;
            height: 32px;
            border-left: 2px dashed #0f172a;
            margin: 0 4px;
        }
        .input-langkah-spl {
            width: 44px;
            height: 28px;
            text-align: center;
            font-weight: 700;
            font-size: 0.85rem;
            padding: 2px;
            display: inline-block;
            vertical-align: middle;
        }
        .grid-eliminasi-spl {
            display: inline-grid;
            grid-template-columns: max-content auto max-content;
            align-items: center;
            column-gap: 6px;
            row-gap: 6px;
            white-space: nowrap;
        }
        .garis-kurang-spl {
            grid-column: 1 / -1;
            border-bottom: 1.5px solid #1e293b;
            height: 2px;
            margin: 2px 0;
            position: relative;
        }
        .tanda-kurang-spl {
            position: absolute;
            right: -18px;
            top: -11px;
            font-weight: 600;
        }
        .grid-substitusi-spl {
            display: inline-grid;
            grid-template-columns: max-content auto max-content;
            align-items: center;
            column-gap: 6px;
            row-gap: 6px;
            white-space: nowrap;
        }
        @media (max-width: 767.98px) {
            .wadah-matriks-input {
                flex: 0 0 auto;
                width: max-content;
            }
            .wadah-matriks-input > .d-flex {
                flex-wrap: nowrap;
            }
            .sel-input-matriks,
            .sel-tetap-matriks {
                flex: 0 0 44px;
                width: 44px;
                min-width: 44px;
                height: 44px;
            }
            .wadah-matriks-input > .sel-input-matriks,
            .wadah-matriks-input > .sel-tetap-matriks {
                flex: 0 0 auto;
            }
            .garis-pemisah-aug {
                flex-shrink: 0;
                height: 44px;
            }
            .input-langkah-spl {
                width: 54px;
                height: 44px;
                font-size: 1rem;
            }
            .obe-scroll-rumus,
            .obe-scroll-matriks {
                min-width: 0;
                max-width: 100%;
                overflow-x: auto;
                text-align: left !important;
            }
            .obe-scroll-matriks > * {
                flex-shrink: 0;
            }
            .obe-scroll-matriks.d-flex {
                flex-wrap: nowrap !important;
            }
            .obe-matriks-latihan {
                min-width: 0;
                max-width: 100%;
                overflow-x: auto;
            }
            .obe-matriks-latihan > .bg-white,
            .obe-matriks-latihan > .overflow-auto {
                min-width: 0;
                max-width: 100%;
            }
            .kotak-rumus-abu {
                max-width: 100%;
                overflow-x: auto;
                padding-inline: .75rem;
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
                Halaman 1 dari 4
            </span>
        </div>

        <div class="p-4 p-md-5">
            {{-- ===============================================================
                 HALAMAN 1: METODE PENYELESAIAN SPL SKALA KECIL (LANGKAH 1-4)
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p style="text-align: justify;">
                    Sebelum mengeksplorasi teknik komputasi yang lebih kompleks, mari kita tinjau kembali pengetahuan fundamental mengenai pencarian himpunan penyelesaian (solusi) dari suatu Sistem Persamaan Linear (SPL). Secara analitis, untuk menyelesaikan sistem berskala kecil, terdapat pendekatan konvensional yang umum digunakan, yaitu:
                </p>

                <ol class="d-flex flex-column gap-2 mb-3">
                    <li><strong>Metode Eliminasi:</strong> Mengurangkan atau menjumlahkan persamaan-persamaan linear secara bersusun untuk mengeliminasi (menghilangkan) salah satu variabel.</li>
                    <li><strong>Metode Substitusi:</strong> Menggantikan suatu variabel dengan nilai pengganti yang diperoleh dari persamaan lain.</li>
                    <li><strong>Metode Gabungan (Eliminasi-Substitusi):</strong> Mengkombinasikan kedua metode sebelumnya, yakni mengeliminasi variabel pada tahap awal, kemudian mensubstitusikan nilai yang ditemukan ke dalam persamaan untuk mencari variabel lainnya.</li>
                </ol>

                <p>
                    Mari kita evaluasi penerapan <strong>metode gabungan</strong> tersebut pada sebuah kasus sistem persamaan.
                </p>

                <h6 class="fw-bold mt-4 mb-3">1. Penyelesaian SPL Skala Kecil</h6>

                <div class="row g-3 align-items-center mb-3">
                    <div class="col-md-5">
                        <p class="mb-0" style="text-align: justify;">
                            Perhatikan Sistem Persamaan Linear dengan tiga variabel (\(x, y,\) dan \(z\)) di sebelah kanan berikut:
                        </p>
                    </div>
                    <div class="col-md-7">
                        <div class="kotak-matriks text-center my-0">
                            $$\begin{array}{rcrcrcrl}
                            3x & + & 2y & + & z & = & 7 & \quad \text{...(Persamaan 1)} \\
                            x & - & y & - & z & = & 2 & \quad \text{...(Persamaan 2)} \\
                            x & + & 3y & + & z & = & 4 & \quad \text{...(Persamaan 3)}
                            \end{array}$$
                        </div>
                    </div>
                </div>

                <p class="mb-3">
                    Himpunan penyelesaian dari sistem tersebut dapat dicari dengan menerapkan metode gabungan melalui langkah-langkah berikut:
                </p>

                <div class="box-aktivitas-modul mb-4">
                    <div class="header-aktivitas-modul">
                        <i class="bi bi-lightbulb-fill me-2"></i>TIPS ELIMINASI
                    </div>
                    <div class="p-3 px-4">
                        <p class="mb-2">Untuk menghilangkan suatu variabel, perhatikan tanda pada variabel yang ingin dieliminasi:</p>
                        <ul class="mb-0">
                            <li>Jika tandanya <strong>berbeda</strong> (\(+\) dan \(-\)), gunakan operasi <strong>Penjumlahan (\(+\))</strong>.</li>
                            <li>Jika tandanya <strong>sama</strong> (\(+\) dengan \(+\), atau \(-\) dengan \(-\)), gunakan operasi <strong>Pengurangan (\(-\))</strong>.</li>
                        </ul>
                    </div>
                </div>

                {{-- Langkah 1 & 2 --}}
                <div class="row g-4 mb-4">
                    <div class="col-lg-6">
                        <div class="p-3 rounded-4 border bg-light h-100">
                            <div class="fw-bold mb-1">Langkah 1 (Eliminasi):</div>
                            <p class="small mb-2">Mengeliminasi variabel \(z\) dengan menjumlahkan Persamaan 1 dan Persamaan 2.</p>
                            <div class="kotak-matriks text-center bg-white my-0 px-2 py-2">
                                $$\small\begin{array}{r@{\,}c@{\,}r@{\,}c@{\,}r@{\,}c@{\,}r@{\;\;}l}
                                3x & + & 2y & + & z & = & 7 & \\
                                x & - & y & - & z & = & 2 & + \\
                                \hline
                                4x & + & y & & & = & 9 & \text{...(Persamaan 4)}
                                \end{array}$$
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="p-3 rounded-4 border bg-light h-100">
                            <div class="fw-bold mb-1">Langkah 2 (Eliminasi):</div>
                            <p class="small mb-2">Mengeliminasi kembali variabel \(z\) dengan menjumlahkan Persamaan 2 dan Persamaan 3.</p>
                            <div class="kotak-matriks text-center bg-white my-0 px-2 py-2">
                                $$\small\begin{array}{r@{\,}c@{\,}r@{\,}c@{\,}r@{\,}c@{\,}r@{\;\;}l}
                                x & - & y & - & z & = & 2 & \\
                                x & + & 3y & + & z & = & 4 & + \\
                                \hline
                                2x & + & 2y & & & = & 6 &
                                \end{array}$$
                                <div class="small text-muted mt-1">(Sederhanakan persamaan dengan membagi kedua ruas dengan angka 2)</div>
                                <div class="fw-bold mt-1">\(x + y = 3 \quad \text{...(Persamaan 5)}\)</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Langkah 3 & 4 Interaktif --}}
                <div class="box-aktivitas-modul" id="box-langkah-14">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-pencil-square me-2"></i>Eksplorasi Langkah 3 & Langkah 4 (Eliminasi – Substitusi)</span>
                        <span id="badge-status-langkah-14" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <div class="row g-4">
                            {{-- Langkah 3 --}}
                            <div class="col-lg-6">
                                <div class="p-3 rounded-4 border bg-light h-100">
                                    <div class="fw-bold mb-1">Langkah 3 (Eliminasi):</div>
                                    <p class="small mb-3">
                                        Sekarang, giliran Anda! Eliminasi variabel \(y\) menggunakan hasil persamaan baru (Persamaan 4 dan Persamaan 5). Ketikkan hasil perhitungan Anda pada kotak yang tersedia.
                                    </p>
                                    <div class="bg-white border rounded-3 p-3 text-center small obe-scroll-rumus">
                                        <div class="grid-eliminasi-spl pe-3">
                                            <div class="text-end">\(4x + y\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(9\)</div>

                                            <div class="text-end">\(x + y\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(3\)</div>

                                            <div class="garis-kurang-spl">
                                                <span class="tanda-kurang-spl">\(-\)</span>
                                            </div>

                                            <div class="text-end">
                                                <input type="text" id="l3-kiri" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                <input type="text" id="l3-kanan" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>

                                            <div class="text-end">\(x\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                <input type="text" id="l3-x" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Langkah 4 --}}
                            <div class="col-lg-6">
                                <div class="p-3 rounded-4 border bg-light h-100">
                                    <div class="fw-bold mb-1">Langkah 4 (Substitusi):</div>
                                    <p class="small mb-2">
                                        Pertama-tama setelah nilai \(x\) diketahui, lakukan substitusi mundur untuk menemukan nilai \(y\) dan \(z\). Pertama, substitusikan nilai \(x\) ke Persamaan 5:
                                    </p>
                                    <div class="bg-white border rounded-3 p-3 text-center small mb-3 obe-scroll-rumus">
                                        <div class="grid-substitusi-spl">
                                            <div class="text-end">\(x + y\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(3\)</div>

                                            <div class="text-end">
                                                <input type="text" id="l4-s1-x" class="form-control form-control-sm input-langkah-spl" placeholder="..."> \(+ y\)
                                            </div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(3\)</div>

                                            <div class="text-end">\(y\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                \(3 -\) <input type="text" id="l4-s1-kurang" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>

                                            <div class="text-end">\(y\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                <input type="text" id="l4-y" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>
                                        </div>
                                    </div>

                                    <p class="small mb-2">
                                        Kedua, substitusikan nilai \(x\) dan \(y\) ke salah satu persamaan awal (misalnya Persamaan 2) untuk mencari \(z\):
                                    </p>
                                    <div class="bg-white border rounded-3 p-3 text-center small overflow-x-auto obe-scroll-rumus">
                                        <div class="grid-substitusi-spl">
                                            <div class="text-end">\(x - y - z\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(2\)</div>

                                            <div class="text-end">
                                                <input type="text" id="l4-s2-x" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                                \(-\)
                                                <input type="text" id="l4-s2-y" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                                \(- z\)
                                            </div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(2\)</div>

                                            <div class="text-end">
                                                <input type="text" id="l4-s2-hasil" class="form-control form-control-sm input-langkah-spl" placeholder="..."> \(- z\)
                                            </div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">\(2\)</div>

                                            <div class="text-end">\(-z\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                \(2 -\) <input type="text" id="l4-s2-kurang" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>

                                            <div class="text-end">\(-z\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                <input type="text" id="l4-minz" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>

                                            <div class="text-end">\(z\)</div>
                                            <div class="text-center">\(=\)</div>
                                            <div class="text-start">
                                                <input type="text" id="l4-z" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-3 rounded-4 border bg-light">
                            <p class="mb-2 small">
                                Melalui tahapan perhitungan di atas, penyelesaian akhir dari sistem persamaan tersebut telah berhasil diperoleh. Maka, himpunan penyelesaian (\(\text{HP} = \{x, y, z\}\)) dari sistem tersebut dituliskan sebagai:
                            </p>
                            <div class="fw-bold">
                                \(\text{HP} = \{\)
                                <input type="text" id="l4-hp-x" class="form-control form-control-sm input-langkah-spl" placeholder="..."> ,
                                <input type="text" id="l4-hp-y" class="form-control form-control-sm input-langkah-spl" placeholder="..."> ,
                                <input type="text" id="l4-hp-z" class="form-control form-control-sm input-langkah-spl" placeholder="...">
                                \(\}\)
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
                            <button type="button" id="btn-periksa-langkah-14" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLangkah14()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Perhitungan
                            </button>
                            <button type="button" id="btn-ulang-langkah-14" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLangkah14()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-langkah-14" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: POIN 2, 3, & 4 (MATRIKS KOEFISIEN & Ax = b)
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                <h6 class="fw-bold mb-2">2. Keterbatasan Metode Dasar dan Kebutuhan Representasi Matriks</h6>
                <p style="text-align: justify;" class="mb-4">
                    Pada penerapannya, sistem persamaan dapat memuat ratusan hingga ribuan variabel. Menyelesaikan komputasi skala besar menggunakan operasi manual seperti di atas sangat tidak efisien dan sulit diprogram ke dalam sistem komputer.
                </p>

                {{-- POIN 3 & LATIHAN 1 --}}
                <h6 class="fw-bold mb-2">3. Menentukan Matriks Koefisien (\(A\))</h6>
                <p class="mb-3">Mari kita ubah sistem persamaan sebelumnya ke dalam bentuk matriks.</p>

                <div class="box-aktivitas-modul mb-4" id="box-lat14-a">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Menentukan Matriks Koefisien (\(A\))</span>
                        <span id="badge-status-lat14-a" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-2">Perhatikan sistem persamaan linear berikut:</p>
                        <div class="kotak-matriks text-center" style="max-width: 340px;">
                            $$\begin{array}{rcrcrcr}
                            2x & + & 3y & - & z & = & 5 \\
                            4x & - & y & + & 2z & = & -1 \\
                            -x & + & 2y & + & 3z & = & 4
                            \end{array}$$
                        </div>
                        <p class="mb-3">Lengkapi seluruh elemen matriks koefisien \(A\) berdasarkan sistem persamaan di atas, lalu tekan Periksa:</p>

                        <div class="d-flex align-items-center gap-2 overflow-auto py-1 obe-scroll-matriks">
                            <span class="fw-bold">\(A =\)</span>
                            <div class="wadah-matriks-input">
                                <div class="d-flex gap-1">
                                    <input type="text" id="lat14a-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                </div>
                                <div class="d-flex gap-1">
                                    <input type="text" id="lat14a-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                </div>
                                <div class="d-flex gap-1">
                                    <input type="text" id="lat14a-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14a-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
                            <button type="button" id="btn-periksa-lat14-a" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLat14A()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat14-a" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLat14A()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-lat14-a" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>

                {{-- POIN 4 & LATIHAN 2 --}}
                <h6 class="fw-bold mt-4 mb-2">4. Pendefinisian Persamaan Matriks dalam Format \(Ax = b\)</h6>
                <p class="mb-2">Setelah Matriks Koefisien disusun, variabel dan nilai konstanta direpresentasikan ke dalam notasi matriks standar berikut:</p>
                <div class="text-center my-3">
                    <span class="kotak-rumus-abu">\(Ax = b\)</span>
                </div>

                <div class="box-aktivitas-modul" id="box-lat14-b">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Persamaan Matriks \(Ax = b\)</span>
                        <span id="badge-status-lat14-b" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-3">Lengkapi seluruh isian pada matriks \(x\) dan \(b\) berdasarkan sistem persamaan yang diberikan, lalu tekan Periksa.</p>

                        <div class="d-flex flex-wrap align-items-start gap-2 overflow-auto py-1 obe-scroll-matriks">
                            {{-- Matriks A --}}
                            <div class="text-center">
                                <div class="wadah-matriks-input">
                                    <div class="d-flex gap-1">
                                        <span class="sel-tetap-matriks">2</span>
                                        <span class="sel-tetap-matriks">3</span>
                                        <span class="sel-tetap-matriks">-1</span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <span class="sel-tetap-matriks">4</span>
                                        <span class="sel-tetap-matriks">-1</span>
                                        <span class="sel-tetap-matriks">2</span>
                                    </div>
                                    <div class="d-flex gap-1">
                                        <span class="sel-tetap-matriks">-1</span>
                                        <span class="sel-tetap-matriks">2</span>
                                        <span class="sel-tetap-matriks">3</span>
                                    </div>
                                </div>
                                <div class="small text-muted mt-1">Matriks \(A\)</div>
                            </div>

                            {{-- Matriks x --}}
                            <div class="text-center">
                                <div class="wadah-matriks-input">
                                    <input type="text" id="lat14b-x1" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14b-x2" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14b-x3" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                </div>
                                <div class="small text-muted mt-1">Matriks \(x\)</div>
                            </div>

                            <span class="fw-bold fs-5 align-self-center pb-4">=</span>

                            {{-- Matriks b --}}
                            <div class="text-center">
                                <div class="wadah-matriks-input">
                                    <input type="text" id="lat14b-b1" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14b-b2" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    <input type="text" id="lat14b-b3" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                </div>
                                <div class="small text-muted mt-1">Matriks \(b\)</div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-3 pt-3 border-top">
                            <button type="button" id="btn-periksa-lat14-b" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLat14B()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat14-b" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLat14B()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-lat14-b" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 3: POIN 5 REPRESENTASI MATRIKS YANG DIPERBESAR
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="3">
                <h6 class="fw-bold mb-2">5. Representasi Matriks yang Diperbesar (<em>Augmented Matrix</em>)</h6>
                <p style="text-align: justify;" class="mb-4">
                    <strong>Matriks yang Diperbesar</strong> adalah matriks koefisien (\(A\)) digabungkan dengan matriks konstanta (\(b\)) dengan dibatasi oleh sebuah garis vertikal sehingga matriks baru tersebut memiliki tambahan satu kolom yang berisi nilai-nilai konstanta. Meskipun format \(Ax = b\) sangat ideal untuk analisis teori, implementasi komputasinya akan menjadi tidak efisien jika kita harus menuliskan ulang matriks variabel secara terus-menerus. Langkah ini dilakukan untuk menyederhanakan proses perhitungan.
                </p>

                <div class="box-aktivitas-modul" id="box-lat14-c">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Konversi SPL dan Matriks yang Diperbesar</span>
                        <span id="badge-status-lat14-c" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-4">
                            Ubahlah SPL menjadi matriks yang diperbesar pada bagian 1, dan matriks yang diperbesar menjadi SPL pada bagian 2. Lengkapi seluruh isian pada kedua bagian sebelum menekan Periksa.
                        </p>

                        {{-- Bagian 1: SPL -> Matriks Diperbesar --}}
                        <div class="fw-bold mb-3">1. Tentukan matriks yang diperbesar untuk masing-masing sistem persamaan linear berikut ini:</div>
                        <div class="d-flex flex-column gap-3 mb-5">
                            {{-- 1a --}}
                            <div class="p-3 rounded-4 border bg-light d-flex flex-wrap align-items-center gap-3 obe-matriks-latihan">
                                <span class="fw-bold">a)</span>
                                <div class="bg-white border rounded-3 px-3 py-2 small">
                                    $$\begin{array}{rcrcr} 3x & - & 2y & = & -1 \\ 4x & + & 5y & = & 3 \\ 7x & + & 3y & = & 2 \end{array}$$
                                </div>
                                <span class="fw-bold fs-5">\(\longrightarrow\)</span>
                                <div class="wadah-matriks-input">
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1a-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1a-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1a-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1a-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1a-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1a-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1a-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1a-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1a-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                </div>
                            </div>

                            {{-- 1b --}}
                            <div class="p-3 rounded-4 border bg-light d-flex flex-wrap align-items-center gap-3 obe-matriks-latihan">
                                <span class="fw-bold">b)</span>
                                <div class="bg-white border rounded-3 px-3 py-2 small">
                                    $$\begin{array}{rcrcrcr} 2x & & & + & 2z & = & 1 \\ 3x & - & 2y & + & 4z & = & -1 \\ 6x & + & y & - & z & = & 0 \end{array}$$
                                </div>
                                <span class="fw-bold fs-5">\(\longrightarrow\)</span>
                                <div class="wadah-matriks-input">
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1b-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1b-14" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1b-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1b-24" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1b-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1b-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1b-34" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                </div>
                            </div>

                            {{-- 1c --}}
                            <div class="p-3 rounded-4 border bg-light d-flex flex-wrap align-items-center gap-3 obe-matriks-latihan">
                                <span class="fw-bold">c)</span>
                                <div class="bg-white border rounded-3 px-3 py-2 small">
                                    $$\begin{array}{rcrcrcr} 2x & + & 3y & - & z & = & 5 \\ 4x & - & y & + & 2z & = & -1 \\ -x & + & 2y & + & 3z & = & 4 \end{array}$$
                                </div>
                                <span class="fw-bold fs-5">\(\longrightarrow\)</span>
                                <div class="wadah-matriks-input">
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1c-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1c-14" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1c-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1c-24" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1c-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1c-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1c-34" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                </div>
                            </div>

                            {{-- 1d --}}
                            <div class="p-3 rounded-4 border bg-light d-flex flex-wrap align-items-center gap-3 obe-matriks-latihan">
                                <span class="fw-bold">d)</span>
                                <div class="bg-white border rounded-3 px-3 py-2 small">
                                    $$\begin{array}{rcrcrcrcrcr} v & + & 2w & & & - & y & + & 2z & = & 1 \\ & & 3w & + & x & & & - & z & = & 2 \\ & & & & x & + & 7y & & & = & 1 \end{array}$$
                                </div>
                                <span class="fw-bold fs-5">\(\longrightarrow\)</span>
                                <div class="overflow-auto obe-scroll-matriks">
                                    <div class="wadah-matriks-input">
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="l14c-1d-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-14" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-15" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="l14c-1d-16" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="l14c-1d-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-24" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-25" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="l14c-1d-26" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="l14c-1d-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-34" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="l14c-1d-35" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="l14c-1d-36" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- 1e --}}
                            <div class="p-3 rounded-4 border bg-light d-flex flex-wrap align-items-center gap-3 obe-matriks-latihan">
                                <span class="fw-bold">e)</span>
                                <div class="bg-white border rounded-3 px-3 py-2 small">
                                    $$\begin{array}{rcrcrcr} x & & & & & = & 1 \\ & & y & & & = & 2 \\ & & & & z & = & 3 \end{array}$$
                                </div>
                                <span class="fw-bold fs-5">\(\longrightarrow\)</span>
                                <div class="wadah-matriks-input">
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1e-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1e-14" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1e-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1e-24" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <div class="d-flex align-items-center gap-1">
                                        <input type="text" id="l14c-1e-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="l14c-1e-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <span class="garis-pemisah-aug"></span>
                                        <input type="text" id="l14c-1e-34" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Bagian 2: Matriks Diperbesar -> SPL --}}
                        <div class="fw-bold mb-3">2. Tentukan sistem persamaan linear yang bersesuaian dengan matriks yang diperbesar berikut ini:</div>
                        <div class="d-flex flex-column gap-3">
                            {{-- 2a --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-semibold small mb-2">a) Gunakan variabel \(x, y\)</div>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        $$\left[\begin{array}{cc:c} 2 & 0 & 0 \\ 3 & -4 & 0 \\ 0 & 1 & 1 \end{array}\right]$$
                                    </div>
                                    <div class="col-md-7 d-flex flex-column gap-2 small">
                                        <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="l14c-2a-1" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="l14c-2a-2" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="l14c-2a-3" class="form-control form-control-sm" placeholder="..."></div>
                                    </div>
                                </div>
                            </div>

                            {{-- 2b --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-semibold small mb-2">b) Gunakan variabel \(w, x, y, z\)</div>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        $$\left[\begin{array}{cccc:c} 7 & 2 & 1 & -3 & 5 \\ 1 & 2 & 4 & 0 & 1 \end{array}\right]$$
                                    </div>
                                    <div class="col-md-7 d-flex flex-column gap-2 small">
                                        <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="l14c-2b-1" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="l14c-2b-2" class="form-control form-control-sm" placeholder="..."></div>
                                    </div>
                                </div>
                            </div>

                            {{-- 2c --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-semibold small mb-2">c) Gunakan variabel \(x, y, z\)</div>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        $$\left[\begin{array}{ccc:c} 1 & -2 & 0 & 8 \\ 0 & 3 & 1 & 4 \\ 2 & 0 & -5 & -1 \end{array}\right]$$
                                    </div>
                                    <div class="col-md-7 d-flex flex-column gap-2 small">
                                        <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="l14c-2c-1" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="l14c-2c-2" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="l14c-2c-3" class="form-control form-control-sm" placeholder="..."></div>
                                    </div>
                                </div>
                            </div>

                            {{-- 2d --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-semibold small mb-2">d) Gunakan variabel \(x, y, z\)</div>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        $$\left[\begin{array}{ccc:c} 3 & 0 & -2 & 5 \\ 7 & 1 & 4 & -3 \\ 0 & -2 & 1 & 7 \end{array}\right]$$
                                    </div>
                                    <div class="col-md-7 d-flex flex-column gap-2 small">
                                        <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="l14c-2d-1" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="l14c-2d-2" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="l14c-2d-3" class="form-control form-control-sm" placeholder="..."></div>
                                    </div>
                                </div>
                            </div>

                            {{-- 2e --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-semibold small mb-2">e) Gunakan variabel \(w, x, y, z\)</div>
                                <div class="row g-3 align-items-center">
                                    <div class="col-md-5 text-center">
                                        $$\left[\begin{array}{cccc:c} 1 & 0 & 0 & 0 & 7 \\ 0 & 1 & 0 & 0 & -2 \\ 0 & 0 & 1 & 0 & 3 \\ 0 & 0 & 0 & 1 & 4 \end{array}\right]$$
                                    </div>
                                    <div class="col-md-7 d-flex flex-column gap-2 small">
                                        <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="l14c-2e-1" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="l14c-2e-2" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="l14c-2e-3" class="form-control form-control-sm" placeholder="..."></div>
                                        <div class="d-flex align-items-center gap-2"><span>(4)</span><input type="text" id="l14c-2e-4" class="form-control form-control-sm" placeholder="..."></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-lat14-c" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLat14C()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat14-c" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLat14C()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-lat14-c" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 4: AKTIVITAS 1.4 REPRESENTASI MATRIKS DARI SPL
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="4">
                <div class="box-aktivitas-modul" id="box-aktivitas-14">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 1.4 Representasi Matriks dari Sistem Persamaan Linear</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-nilai-akt14" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt14" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="mb-4">
                            Lengkapi semua isian SPL dan representasi matriks sesuai bentuk yang diminta pada setiap soal, lalu tekan Periksa.
                        </p>

                        <ol class="ps-3 d-flex flex-column gap-4 mb-0">
                            {{-- Nomor 1 --}}
                            <li>
                                Diberikan sebuah Sistem Persamaan Linear (SPL) dalam variabel \(x, y\), dan \(z\) sebagai berikut:
                                <div class="kotak-matriks text-center my-2" style="max-width: 340px;">
                                    $$\begin{array}{rcrcrcr}
                                    3x & + & y & & & = & 30 \\
                                    2x & + & 2y & + & z & = & 80 \\
                                    & & 4y & + & 3z & = & 120
                                    \end{array}$$
                                </div>
                                <p class="mb-2">Nyatakan sistem persamaan linear di atas ke dalam bentuk persamaan matriks standar \(Ax = b\). Lengkapilah elemen matriks di bawah ini!</p>
                                <div class="d-flex flex-wrap align-items-center gap-2 overflow-auto py-1 obe-scroll-matriks">
                                    <div class="wadah-matriks-input">
                                        <div class="d-flex gap-1">
                                            <input type="text" id="akt14-1a-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex gap-1">
                                            <input type="text" id="akt14-1a-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex gap-1">
                                            <input type="text" id="akt14-1a-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-1a-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                    </div>
                                    <div class="wadah-matriks-input">
                                        <input type="text" id="akt14-1x-1" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="akt14-1x-2" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="akt14-1x-3" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                    <span class="fw-bold fs-5">=</span>
                                    <div class="wadah-matriks-input">
                                        <input type="text" id="akt14-1b-1" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="akt14-1b-2" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        <input type="text" id="akt14-1b-3" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                    </div>
                                </div>
                            </li>

                            {{-- Nomor 2 --}}
                            <li>
                                Diberikan sistem persamaan linear dalam variabel \(x, y\), dan \(z\) berikut:
                                <div class="kotak-matriks text-center my-2" style="max-width: 340px;">
                                    $$\begin{array}{rcrcrcr}
                                    2x & + & 4y & + & 8z & = & 64 \\
                                    4x & + & 16y & + & 32z & = & 200 \\
                                    x & + & y & + & 2z & = & 20
                                    \end{array}$$
                                </div>
                                <p class="mb-2">Ubah sistem persamaan linear di atas menjadi matriks yang diperbesar dengan melengkapi elemen matriks di bawah ini!</p>
                                <div class="overflow-auto py-1 obe-scroll-matriks">
                                    <div class="wadah-matriks-input">
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="akt14-2-11" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-12" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-13" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="akt14-2-14" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="akt14-2-21" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-22" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-23" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="akt14-2-24" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                        <div class="d-flex align-items-center gap-1">
                                            <input type="text" id="akt14-2-31" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-32" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <input type="text" id="akt14-2-33" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                            <span class="garis-pemisah-aug"></span>
                                            <input type="text" id="akt14-2-34" class="form-control form-control-sm sel-input-matriks" placeholder="...">
                                        </div>
                                    </div>
                                </div>
                            </li>

                            {{-- Nomor 3 --}}
                            <li>
                                Diberikan sebuah matriks yang diperbesar yang merepresentasikan Sistem Persamaan Linear dengan tiga variabel (\(x, y\), dan \(z\)) sebagai berikut:
                                <div class="kotak-matriks text-center my-2" style="max-width: 340px;">
                                    $$\left[\begin{array}{ccc:c}
                                    1 & -3 & 0 & 5 \\
                                    2 & 1 & 4 & 10 \\
                                    0 & -1 & 5 & 2
                                    \end{array}\right]$$
                                </div>
                                <p class="mb-2">Ubah representasi matriks di atas menjadi bentuk Sistem Persamaan Linear (SPL). Ketikkan persamaannya di bawah ini.</p>
                                <div class="d-flex flex-column gap-2 small" style="max-width: 340px;">
                                    <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="akt14-3-1" class="form-control form-control-sm" placeholder="..."></div>
                                    <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="akt14-3-2" class="form-control form-control-sm" placeholder="..."></div>
                                    <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="akt14-3-3" class="form-control form-control-sm" placeholder="..."></div>
                                </div>
                            </li>

                            {{-- Nomor 4 --}}
                            <li>
                                Diberikan sebuah matriks yang diperbesar yang merepresentasikan Sistem Persamaan Linear dengan tiga variabel (\(x, y\), dan \(z\)) sebagai berikut:
                                <div class="kotak-matriks text-center my-2" style="max-width: 340px;">
                                    $$\left[\begin{array}{ccc:c}
                                    3 & 0 & -2 & -7 \\
                                    0 & 4 & 1 & 12 \\
                                    -1 & 2 & 0 & 4
                                    \end{array}\right]$$
                                </div>
                                <p class="mb-2">Ubah representasi matriks di atas menjadi bentuk Sistem Persamaan Linear (SPL). Ketikkan persamaannya di bawah ini.</p>
                                <div class="d-flex flex-column gap-2 small" style="max-width: 340px;">
                                    <div class="d-flex align-items-center gap-2"><span>(1)</span><input type="text" id="akt14-4-1" class="form-control form-control-sm" placeholder="..."></div>
                                    <div class="d-flex align-items-center gap-2"><span>(2)</span><input type="text" id="akt14-4-2" class="form-control form-control-sm" placeholder="..."></div>
                                    <div class="d-flex align-items-center gap-2"><span>(3)</span><input type="text" id="akt14-4-3" class="form-control form-control-sm" placeholder="..."></div>
                                </div>
                            </li>
                        </ol>

                        {{-- Kunci Jawaban Aktivitas 1.4 (Muncul setelah nilai >= 70) --}}
                        <div id="kunci-aktivitas-14" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Aktivitas 1.4
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-2 text-dark">
                                <li>
                                    <strong>Persamaan Matriks \(Ax = b\):</strong>
                                    \(\begin{bmatrix} 3 & 1 & 0 \\ 2 & 2 & 1 \\ 0 & 4 & 3 \end{bmatrix} \begin{bmatrix} x \\ y \\ z \end{bmatrix} = \begin{bmatrix} 30 \\ 80 \\ 120 \end{bmatrix}\)
                                </li>
                                <li>
                                    <strong>Matriks yang Diperbesar:</strong>
                                    \(\left[\begin{array}{ccc:c} 2 & 4 & 8 & 64 \\ 4 & 16 & 32 & 200 \\ 1 & 1 & 2 & 20 \end{array}\right]\)
                                </li>
                                <li>
                                    <strong>Bentuk SPL Nomor 3:</strong> (1) \(x - 3y = 5\), (2) \(2x + y + 4z = 10\), (3) \(-y + 5z = 2\)
                                </li>
                                <li>
                                    <strong>Bentuk SPL Nomor 4:</strong> (1) \(3x - 2z = -7\), (2) \(4y + z = 12\), (3) \(-x + 2y = 4\)
                                </li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-akt14" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekAktivitas14()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Aktivitas 1.4
                            </button>
                            <button type="button" id="btn-ulang-akt14" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangAktivitas14()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-aktivitas-14" class="small fw-semibold ms-2"></span>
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
                    <button type="submit" id="btn-selesai-subbab4" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Seluruh Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/obe-pengerjaan.js') }}"></script>
<script>
    const uid = '{{ auth()->id() }}';
    const sid = '{{ $subbab->id }}';

    const keyLangkah14 = `obe_langkah_u${uid}_s${sid}`;
    const keyLat14A    = `obe_lat14a_u${uid}_s${sid}`;
    const keyLat14B    = `obe_lat14b_u${uid}_s${sid}`;
    const keyLat14C    = `obe_lat14c_u${uid}_s${sid}`;
    const keyAkt14     = `obe_akt14_u${uid}_s${sid}`;

    let status14 = {
        langkah: false,
        latA: false,
        latB: false,
        latC: false,
        akt: false
    };

    const kunciLangkahExact = {
        'l3-kanan': '6', 'l3-x': '2',
        'l4-s1-x': '2', 'l4-s1-kurang': '2', 'l4-y': '1',
        'l4-s2-x': '2', 'l4-s2-y': '1', 'l4-s2-hasil': '1', 'l4-s2-kurang': '1', 'l4-minz': '1', 'l4-z': '-1',
        'l4-hp-x': '2', 'l4-hp-y': '1', 'l4-hp-z': '-1'
    };

    const kunciLatAExact = {
        'lat14a-11': '2', 'lat14a-12': '3', 'lat14a-13': '-1',
        'lat14a-21': '4', 'lat14a-22': '-1', 'lat14a-23': '2',
        'lat14a-31': '-1', 'lat14a-32': '2', 'lat14a-33': '3'
    };

    const kunciLatBExact = {
        'lat14b-x1': 'x', 'lat14b-x2': 'y', 'lat14b-x3': 'z',
        'lat14b-b1': '5', 'lat14b-b2': '-1', 'lat14b-b3': '4'
    };

    const kunciLatCMatriks = {
        'l14c-1a-11': '3', 'l14c-1a-12': '-2', 'l14c-1a-13': '-1',
        'l14c-1a-21': '4', 'l14c-1a-22': '5',  'l14c-1a-23': '3',
        'l14c-1a-31': '7', 'l14c-1a-32': '3',  'l14c-1a-33': '2',

        'l14c-1b-11': '2', 'l14c-1b-12': '0',  'l14c-1b-13': '2',  'l14c-1b-14': '1',
        'l14c-1b-21': '3', 'l14c-1b-22': '-2', 'l14c-1b-23': '4',  'l14c-1b-24': '-1',
        'l14c-1b-31': '6', 'l14c-1b-32': '1',  'l14c-1b-33': '-1', 'l14c-1b-34': '0',

        'l14c-1c-11': '2',  'l14c-1c-12': '3',  'l14c-1c-13': '-1', 'l14c-1c-14': '5',
        'l14c-1c-21': '4',  'l14c-1c-22': '-1', 'l14c-1c-23': '2',  'l14c-1c-24': '-1',
        'l14c-1c-31': '-1', 'l14c-1c-32': '2',  'l14c-1c-33': '3',  'l14c-1c-34': '4',

        'l14c-1d-11': '1', 'l14c-1d-12': '2', 'l14c-1d-13': '0', 'l14c-1d-14': '-1', 'l14c-1d-15': '2',  'l14c-1d-16': '1',
        'l14c-1d-21': '0', 'l14c-1d-22': '3', 'l14c-1d-23': '1', 'l14c-1d-24': '0',  'l14c-1d-25': '-1', 'l14c-1d-26': '2',
        'l14c-1d-31': '0', 'l14c-1d-32': '0', 'l14c-1d-33': '1', 'l14c-1d-34': '7',  'l14c-1d-35': '0',  'l14c-1d-36': '1',

        'l14c-1e-11': '1', 'l14c-1e-12': '0', 'l14c-1e-13': '0', 'l14c-1e-14': '1',
        'l14c-1e-21': '0', 'l14c-1e-22': '1', 'l14c-1e-23': '0', 'l14c-1e-24': '2',
        'l14c-1e-31': '0', 'l14c-1e-32': '0', 'l14c-1e-33': '1', 'l14c-1e-34': '3'
    };

    const kunciLatCPersamaan = {
        'l14c-2a-1': '2x=0', 'l14c-2a-2': '3x-4y=0', 'l14c-2a-3': 'y=1',
        'l14c-2b-1': '7w+2x+y-3z=5', 'l14c-2b-2': 'w+2x+4y=1',
        'l14c-2c-1': 'x-2y=8', 'l14c-2c-2': '3y+z=4', 'l14c-2c-3': '2x-5z=-1',
        'l14c-2d-1': '3x-2z=5', 'l14c-2d-2': '7x+y+4z=-3', 'l14c-2d-3': '-2y+z=7',
        'l14c-2e-1': 'w=7', 'l14c-2e-2': 'x=-2', 'l14c-2e-3': 'y=3', 'l14c-2e-4': 'z=4'
    };

    const kunciAkt14Matriks = {
        'akt14-1a-11': '3', 'akt14-1a-12': '1', 'akt14-1a-13': '0',
        'akt14-1a-21': '2', 'akt14-1a-22': '2', 'akt14-1a-23': '1',
        'akt14-1a-31': '0', 'akt14-1a-32': '4', 'akt14-1a-33': '3',
        'akt14-1x-1': 'x',  'akt14-1x-2': 'y',  'akt14-1x-3': 'z',
        'akt14-1b-1': '30', 'akt14-1b-2': '80', 'akt14-1b-3': '120',

        'akt14-2-11': '2', 'akt14-2-12': '4',  'akt14-2-13': '8',  'akt14-2-14': '64',
        'akt14-2-21': '4', 'akt14-2-22': '16', 'akt14-2-23': '32', 'akt14-2-24': '200',
        'akt14-2-31': '1', 'akt14-2-32': '1',  'akt14-2-33': '2',  'akt14-2-34': '20'
    };

    const kunciAkt14Persamaan = {
        'akt14-3-1': 'x-3y=5', 'akt14-3-2': '2x+y+4z=10', 'akt14-3-3': '-y+5z=2',
        'akt14-4-1': '3x-2z=-7', 'akt14-4-2': '4y+z=12', 'akt14-4-3': '-x+2y=4'
    };

    const sinkronLangkah14 = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', ['subbab' => $subbab->id, 'jenis' => 'latihan', 'blok' => 'langkah'])) }},
        key: keyLangkah14,
        boxId: 'box-langkah-14',
        pulihkanHasil: hasil => { validasiLangkah14(); status14.langkah = true; kunciTampilanLangkah14(); },
        selesai: () => status14.langkah
    });

    const sinkronLat14A = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', ['subbab' => $subbab->id, 'jenis' => 'latihan', 'blok' => 'latA'])) }},
        key: keyLat14A,
        boxId: 'box-lat14-a',
        pulihkanHasil: hasil => { validasiLat14A(); status14.latA = true; kunciTampilanLat14A(); },
        selesai: () => status14.latA
    });

    const sinkronLat14B = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', ['subbab' => $subbab->id, 'jenis' => 'latihan', 'blok' => 'latB'])) }},
        key: keyLat14B,
        boxId: 'box-lat14-b',
        pulihkanHasil: hasil => { validasiLat14B(); status14.latB = true; kunciTampilanLat14B(); },
        selesai: () => status14.latB
    });

    const sinkronLat14C = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', ['subbab' => $subbab->id, 'jenis' => 'latihan', 'blok' => 'latC'])) }},
        key: keyLat14C,
        boxId: 'box-lat14-c',
        pulihkanHasil: hasil => { validasiLat14C(); status14.latC = true; kunciTampilanLat14C(); },
        selesai: () => status14.latC
    });

    const sinkronAkt14 = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', ['subbab' => $subbab->id, 'jenis' => 'aktivitas'])) }},
        key: keyAkt14,
        boxId: 'box-aktivitas-14',
        pulihkanHasil: hasil => { hitungNilaiAkt14(); status14.akt = true; kunciTampilanAkt14(hasil.nilai); },
        selesai: () => status14.akt
    });

    document.addEventListener('DOMContentLoaded', function () {
        mulaiSinkronSubbab([sinkronLangkah14, sinkronLat14A, sinkronLat14B, sinkronLat14C, sinkronAkt14], 'btn-selesai-subbab4', perbaruiTombolLanjutSubbab4);
    });

    function perbaruiTombolLanjutSubbab4() {
        const btn = document.getElementById('btn-selesai-subbab4');
        if (!btn) return;

        const semuaTuntas = status14.langkah && status14.latA && status14.latB && status14.latC && status14.akt;
        if (semuaTuntas) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Seluruh Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut';
        }
    }

    function tandaiInput14(id, valid) {
        const el = document.getElementById(id);
        if (!el) return false;
        el.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
        if (valid) {
            el.classList.add('border-success', 'bg-success-subtle');
            el.dataset.benar = 'true';
            el.disabled = true;
        } else {
            el.classList.add('border-danger', 'bg-danger-subtle');
            el.dataset.benar = 'false';
        }
        return valid;
    }

    function normalisasiPersamaan(str) {
        let s = str.replace(/\s+/g, '').toLowerCase();
        s = s.replace(/[+\-]?0[vwxyz]/g, '');
        s = s.replace(/^\+/, '').replace(/=\+/, '=');
        s = s.replace(/(^|[=+\-])1([vwxyz])/g, '$1$2');
        return s;
    }


    /* =====================================================================
       HALAMAN 1: LANGKAH 3 & 4
       ===================================================================== */
    function validasiLangkah14() {
        let ok = tandaiInput14('l3-kiri', document.getElementById('l3-kiri').value.replace(/\s+/g, '').toLowerCase() === '3x');
        Object.entries(kunciLangkahExact).forEach(([id, val]) => {
            if (!tandaiInput14(id, document.getElementById(id).value.trim() === val)) ok = false;
        });
        return ok;
    }

    function cekLangkah14() {
        if (status14.langkah) return;
        const inputs = ['l3-kiri', ...Object.keys(kunciLangkahExact)].map(id => document.getElementById(id));
        if (!isianLengkap(inputs, 'feedback-langkah-14')) return;
        if (validasiLangkah14()) {
            status14.langkah = true;
            const jawaban = { 'l3-kiri': document.getElementById('l3-kiri').value };
            Object.keys(kunciLangkahExact).forEach(id => jawaban[id] = document.getElementById(id).value);
            try { localStorage.setItem(keyLangkah14, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            kunciTampilanLangkah14();
            perbaruiTombolLanjutSubbab4();
        } else {
            document.getElementById('btn-ulang-langkah-14').classList.remove('d-none');
            const fb = document.getElementById('feedback-langkah-14');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada langkah yang keliru (berwarna merah). Tekan <strong>Ulang</strong> untuk memperbaiki.';
        }
        sinkronLangkah14.catat(true);
    }

    function ulangLangkah14() {
        if (status14.langkah) return;
        ['l3-kiri', ...Object.keys(kunciLangkahExact)].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-langkah-14').classList.add('d-none');
        document.getElementById('feedback-langkah-14').innerHTML = '';
        sinkronLangkah14.catat();
    }

    function kunciTampilanLangkah14() {
        ['l3-kiri', ...Object.keys(kunciLangkahExact)].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        document.getElementById('btn-periksa-langkah-14').classList.add('d-none');
        document.getElementById('btn-ulang-langkah-14').classList.add('d-none');
        document.getElementById('badge-status-langkah-14').classList.remove('d-none');
        const fb = document.getElementById('feedback-langkah-14');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Langkah 3 & 4 selesai dan tersimpan!';
    }

    /* =====================================================================
       HALAMAN 2: LATIHAN A (MATRIKS KOEFISIEN)
       ===================================================================== */
    function validasiLat14A() {
        let ok = true;
        Object.entries(kunciLatAExact).forEach(([id, val]) => {
            if (!tandaiInput14(id, document.getElementById(id).value.trim() === val)) ok = false;
        });
        return ok;
    }

    function cekLat14A() {
        if (status14.latA) return;
        const inputs = Object.keys(kunciLatAExact).map(id => document.getElementById(id));
        if (!isianLengkap(inputs, 'feedback-lat14-a')) return;
        if (validasiLat14A()) {
            status14.latA = true;
            const jawaban = {};
            Object.keys(kunciLatAExact).forEach(id => jawaban[id] = document.getElementById(id).value);
            try { localStorage.setItem(keyLat14A, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            kunciTampilanLat14A();
            perbaruiTombolLanjutSubbab4();
        } else {
            document.getElementById('btn-ulang-lat14-a').classList.remove('d-none');
            const fb = document.getElementById('feedback-lat14-a');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada entri yang belum tepat. Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
        }
        sinkronLat14A.catat(true);
    }

    function ulangLat14A() {
        if (status14.latA) return;
        Object.keys(kunciLatAExact).forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-lat14-a').classList.add('d-none');
        document.getElementById('feedback-lat14-a').innerHTML = '';
        sinkronLat14A.catat();
    }

    function kunciTampilanLat14A() {
        Object.keys(kunciLatAExact).forEach(id => document.getElementById(id).disabled = true);
        document.getElementById('btn-periksa-lat14-a').classList.add('d-none');
        document.getElementById('btn-ulang-lat14-a').classList.add('d-none');
        document.getElementById('badge-status-lat14-a').classList.remove('d-none');
        const fb = document.getElementById('feedback-lat14-a');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan matriks koefisien selesai dan tersimpan!';
    }

    /* =====================================================================
       HALAMAN 2: LATIHAN B (PERSAMAAN MATRIKS Ax = b)
       ===================================================================== */
    function validasiLat14B() {
        let ok = true;
        Object.entries(kunciLatBExact).forEach(([id, val]) => {
            if (!tandaiInput14(id, document.getElementById(id).value.trim().toLowerCase() === val)) ok = false;
        });
        return ok;
    }

    function cekLat14B() {
        if (status14.latB) return;
        const inputs = Object.keys(kunciLatBExact).map(id => document.getElementById(id));
        if (!isianLengkap(inputs, 'feedback-lat14-b')) return;
        if (validasiLat14B()) {
            status14.latB = true;
            const jawaban = {};
            Object.keys(kunciLatBExact).forEach(id => jawaban[id] = document.getElementById(id).value);
            try { localStorage.setItem(keyLat14B, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            kunciTampilanLat14B();
            perbaruiTombolLanjutSubbab4();
        } else {
            document.getElementById('btn-ulang-lat14-b').classList.remove('d-none');
            const fb = document.getElementById('feedback-lat14-b');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada isian yang belum tepat. Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
        }
        sinkronLat14B.catat(true);
    }

    function ulangLat14B() {
        if (status14.latB) return;
        Object.keys(kunciLatBExact).forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-lat14-b').classList.add('d-none');
        document.getElementById('feedback-lat14-b').innerHTML = '';
        sinkronLat14B.catat();
    }

    function kunciTampilanLat14B() {
        Object.keys(kunciLatBExact).forEach(id => document.getElementById(id).disabled = true);
        document.getElementById('btn-periksa-lat14-b').classList.add('d-none');
        document.getElementById('btn-ulang-lat14-b').classList.add('d-none');
        document.getElementById('badge-status-lat14-b').classList.remove('d-none');
        const fb = document.getElementById('feedback-lat14-b');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan Ax = b selesai dan tersimpan!';
    }

    /* =====================================================================
       HALAMAN 3: LATIHAN C (KONVERSI SPL <-> MATRIKS DIPERBESAR)
       ===================================================================== */
    function validasiLat14C() {
        let ok = true;
        Object.entries(kunciLatCMatriks).forEach(([id, val]) => {
            if (!tandaiInput14(id, document.getElementById(id).value.trim() === val)) ok = false;
        });
        Object.entries(kunciLatCPersamaan).forEach(([id, val]) => {
            if (!tandaiInput14(id, normalisasiPersamaan(document.getElementById(id).value) === val)) ok = false;
        });
        return ok;
    }

    function cekLat14C() {
        if (status14.latC) return;
        const inputs = [...Object.keys(kunciLatCMatriks), ...Object.keys(kunciLatCPersamaan)].map(id => document.getElementById(id));
        if (!isianLengkap(inputs, 'feedback-lat14-c')) return;
        if (validasiLat14C()) {
            status14.latC = true;
            const jawaban = {};
            [...Object.keys(kunciLatCMatriks), ...Object.keys(kunciLatCPersamaan)].forEach(id => {
                jawaban[id] = document.getElementById(id).value;
            });
            try { localStorage.setItem(keyLat14C, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            kunciTampilanLat14C();
            perbaruiTombolLanjutSubbab4();
        } else {
            document.getElementById('btn-ulang-lat14-c').classList.remove('d-none');
            const fb = document.getElementById('feedback-lat14-c');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada isian yang belum tepat (berwarna merah). Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
        }
        sinkronLat14C.catat(true);
    }

    function ulangLat14C() {
        if (status14.latC) return;
        [...Object.keys(kunciLatCMatriks), ...Object.keys(kunciLatCPersamaan)].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-lat14-c').classList.add('d-none');
        document.getElementById('feedback-lat14-c').innerHTML = '';
        sinkronLat14C.catat();
    }

    function kunciTampilanLat14C() {
        [...Object.keys(kunciLatCMatriks), ...Object.keys(kunciLatCPersamaan)].forEach(id => {
            document.getElementById(id).disabled = true;
        });
        document.getElementById('btn-periksa-lat14-c').classList.add('d-none');
        document.getElementById('btn-ulang-lat14-c').classList.add('d-none');
        document.getElementById('badge-status-lat14-c').classList.remove('d-none');
        const fb = document.getElementById('feedback-lat14-c');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan konversi matriks diperbesar selesai dan tersimpan!';
    }


    /* =====================================================================
       HALAMAN 4: AKTIVITAS 1.4 (NILAI >= 70 & KUNCI JAWABAN)
       ===================================================================== */
    function hitungNilaiAkt14() {
        let poin = 0;
        const total = Object.keys(kunciAkt14Matriks).length + Object.keys(kunciAkt14Persamaan).length;

        Object.entries(kunciAkt14Matriks).forEach(([id, val]) => {
            if (tandaiInput14(id, document.getElementById(id).value.trim().toLowerCase() === val)) poin++;
        });

        Object.entries(kunciAkt14Persamaan).forEach(([id, val]) => {
            if (tandaiInput14(id, normalisasiPersamaan(document.getElementById(id).value) === val)) poin++;
        });

        return Math.round((poin / total) * 100);
    }

    function cekAktivitas14() {
        if (status14.akt) return;
        const inputs = [...Object.keys(kunciAkt14Matriks), ...Object.keys(kunciAkt14Persamaan)].map(id => document.getElementById(id));
        if (!isianLengkap(inputs, 'feedback-aktivitas-14')) return;

        const nilai = hitungNilaiAkt14();
        const fb = document.getElementById('feedback-aktivitas-14');
        const btnUlang = document.getElementById('btn-ulang-akt14');

        if (nilai >= 70) {
            status14.akt = true;
            const jawaban = {};
            [...Object.keys(kunciAkt14Matriks), ...Object.keys(kunciAkt14Persamaan)].forEach(id => {
                jawaban[id] = document.getElementById(id).value;
            });
            try { localStorage.setItem(keyAkt14, JSON.stringify({ selesai: true, nilai, jawaban })); } catch (e) {}

            kunciTampilanAkt14(nilai);
            perbaruiTombolLanjutSubbab4();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda: <strong>${nilai} / 100</strong> (di bawah 70). Silakan tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang masih salah.`;
        }
        sinkronAkt14.catat(true);
    }

    function ulangAktivitas14() {
        if (status14.akt) return;
        [...Object.keys(kunciAkt14Matriks), ...Object.keys(kunciAkt14Persamaan)].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-akt14').classList.add('d-none');
        document.getElementById('feedback-aktivitas-14').innerHTML = '';
        sinkronAkt14.catat();
    }

    function kunciTampilanAkt14(nilai) {
        [...Object.keys(kunciAkt14Matriks), ...Object.keys(kunciAkt14Persamaan)].forEach(id => {
            document.getElementById(id).disabled = true;
        });

        document.getElementById('btn-periksa-akt14').classList.add('d-none');
        document.getElementById('btn-ulang-akt14').classList.add('d-none');

        const badgeNilai = document.getElementById('badge-nilai-akt14');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt14').classList.remove('d-none');

        const kotakKunci = document.getElementById('kunci-aktivitas-14');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-14');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 1.4 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>! Kunci jawaban telah ditampilkan di atas.`;
    }

</script>
@endpush