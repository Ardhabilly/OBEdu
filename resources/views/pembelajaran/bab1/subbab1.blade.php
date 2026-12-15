@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@include('pembelajaran.partials.responsif_bab1')

@section('konten')
    <style>
        .kartu-drag-persamaan {
            background-color: #ffffff;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            padding: 8px 10px;
            cursor: grab;
            user-select: none;
            transition: all 0.18s ease;
            font-weight: 500;
            font-size: 0.9rem;
            text-align: center;
            overflow-x: auto;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
        }
        .kartu-drag-persamaan mjx-container {
            font-size: 95% !important;
        }
        .kartu-drag-persamaan:hover:not(.kartu-terkunci) {
            border-color: #6366f1;
            transform: translateY(-1px);
        }
        .kartu-drag-persamaan.sedang-dipilih {
            border-color: #4338ca;
            background-color: #eef2ff;
            box-shadow: 0 0 0 3px rgba(67, 56, 202, 0.2);
        }
        .kartu-drag-persamaan.kartu-terkunci {
            cursor: default;
        }
        .zona-drop-persamaan {
            min-height: 275px;
            border: 2px dashed #94a3b8;
            border-radius: 14px;
            background-color: #f8fafc;
            padding: 10px;
            transition: all 0.2s ease;
        }
        .zona-drop-persamaan.drag-over {
            border-color: #4338ca;
            background-color: #eef2ff;
        }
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
        @media (max-width: 767.98px) {
            #bank-kartu-persamaan {
                min-height: 88px !important;
            }
            .zona-drop-persamaan {
                min-height: 96px;
            }
            .kartu-drag-persamaan {
                min-height: 44px;
            }
            .bilah-simbol-akt11 .btn {
                min-width: 44px;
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
                 HALAMAN 1: URAIAN KONSEP 1.1 PERSAMAAN LINEAR
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p style="text-align: justify;">
                    Sebelum masuk ke cara menghitung yang lebih rumit, mari kita mengingat kembali materi paling dasar, yaitu <strong>Persamaan Linear</strong>. Persamaan linear adalah persamaan matematika yang variabelnya memiliki pangkat tertinggi 1.
                </p>

                <p>
                    Secara visual, sebuah garis yang terletak pada bidang \(x\) dan \(y\) dapat dinyatakan secara aljabar dalam suatu persamaan berbentuk:
                </p>

                <div class="kotak-notasi text-center my-3">
                    <span class="fs-5 fw-bold text-primary">$$a_1 x + a_2 y = b$$</span>
                </div>

                <p>
                    Persamaan semacam ini disebut persamaan linear dengan variabel \(x\) dan \(y\). Seiring bertambahnya kompleksitas, kita bisa memiliki sangat banyak variabel, sebagai persamaan yang dinyatakan dalam bentuk:
                </p>

                <div class="kotak-notasi text-center my-3">
                    <span class="fs-5 fw-bold text-primary">$$a_1 x_1 + a_2 x_2 + \cdots + a_n x_n = b$$</span>
                </div>

                <p class="fw-semibold mb-2">Pada bentuk tersebut:</p>
                <ul class="d-flex flex-column gap-2 mb-4">
                    <li>\(a\) adalah <strong>Koefisien</strong> yaitu angka yang bersama dengan variabel.</li>
                    <li>\(x\) adalah <strong>Variabel</strong> yaitu nilai yang belum diketahui dan berdiri sendiri tanpa variabel yang lain.</li>
                    <li>\(b\) adalah <strong>Konstanta</strong> yaitu angka tetap yang berdiri sendiri tanpa memuat variabel.</li>
                </ul>

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-3">
                                <i class="bi bi-check-circle-fill me-1"></i>Contoh Persamaan Linear
                            </h6>
                            <p class="small text-muted mb-2">
                                Sebagai pemahaman dasar, perhatikan contoh persamaan-persamaan linear berikut ini:
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li>\(x + 3y = 7\)</li>
                                <li>\(y = \frac{1}{2}x + 3z + 1\)</li>
                                <li>\(x_1 - 2x_2 - 3x_3 + x_4 = 7\)</li>
                            </ul>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border border-danger-subtle bg-danger-subtle bg-opacity-25">
                            <h6 class="fw-bold text-danger mb-3">
                                <i class="bi bi-x-circle-fill me-1"></i>Contoh Bukan Persamaan Linear
                            </h6>
                            <p class="small text-muted mb-2">
                                Sebaliknya, persamaan-persamaan di bawah ini bukan merupakan persamaan linear karena melanggar aturan dasar linearitas:
                            </p>
                            <ul class="mb-0 d-flex flex-column gap-2">
                                <li>\(x^2 + y = 4\) <span class="text-muted small">(variabel \(x\) berpangkat dua)</span></li>
                                <li>\(x + 3\sqrt{y} = 5\) <span class="text-muted small">(variabel \(y\) berada di dalam tanda akar)</span></li>
                                <li>\(3x + 2y - z + xz = 4\) <span class="text-muted small">(terdapat hasil kali antarvariabel, yaitu \(xz\))</span></li>
                                <li>\(y = \sin x\) <span class="text-muted small">(argumen variabel merupakan fungsi trigonometri)</span></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: LATIHAN DRAG & DROP & AKTIVITAS 1.1
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                {{-- LATIHAN DRAG & DROP --}}
                <div class="box-aktivitas-modul mb-5" id="box-latihan-11">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Klasifikasi Persamaan</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-status-latihan-11" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                            <span class="badge bg-dark text-white small">Drag & Drop</span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="mb-3">
                            Kelompokkan seluruh kartu persamaan ke dalam kategori linear atau non-linear sebelum menekan Periksa. Tarik (<em>drag</em>) setiap kartu ke kotak yang sesuai.
                            <span class="text-muted small d-block mt-1">(Tips: Anda juga dapat mengklik kartu persamaan lalu mengklik kotak tujuan.)</span>
                        </p>

                        <p id="status-sinkron-latihan-11" class="small text-muted mb-2" aria-live="polite"></p>
                        <div class="row g-3">
                            {{-- Kolom 1: Daftar Persamaan --}}
                            <div class="col-lg-4">
                                <div class="fw-bold small text-secondary mb-2">Daftar Persamaan:</div>
                                <div id="bank-kartu-persamaan" class="d-flex flex-column gap-2 p-2 rounded-4 border bg-light" style="min-height: 275px;"
                                     ondragover="izinkanDrop(event)" ondrop="jatuhkanKeBank(event)">
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-1" data-kategori="linear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(x + 5y - \sqrt{2}z = 1\)
                                    </div>
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-2" data-kategori="nonlinear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(x + 3y + xz = 2\)
                                    </div>
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-3" data-kategori="linear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(x = -7y + 3z\)
                                    </div>
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-4" data-kategori="nonlinear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(x^{-2} + y + 8z = 5\)
                                    </div>
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-5" data-kategori="nonlinear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(x^{3/5} - 2y + z = 4\)
                                    </div>
                                    <div class="kartu-drag-persamaan" draggable="true" id="drag-eq-6" data-kategori="linear" ondragstart="mulaiDrag(event)" onclick="pilihKartuKlik(this)">
                                        \(3x_1 - 2x_2 - 1x_3 + x_4 = 9\)
                                    </div>
                                </div>
                            </div>

                            {{-- Kolom 2: Persamaan Linear --}}
                            <div class="col-lg-4">
                                <div class="fw-bold small text-success mb-2">
                                    <i class="bi bi-check-square me-1"></i>Persamaan Linear
                                </div>
                                <div id="zona-linear" class="zona-drop-persamaan d-flex flex-column gap-2" data-target-kategori="linear"
                                     ondragover="izinkanDrop(event)" ondragleave="keluarDrag(event)" ondrop="jatuhkanKeZona(event)" onclick="klikZonaTujuan(this)">
                                </div>
                            </div>

                            {{-- Kolom 3: Persamaan Non-linear --}}
                            <div class="col-lg-4">
                                <div class="fw-bold small text-danger mb-2">
                                    <i class="bi bi-x-square me-1"></i>Persamaan Non-linear
                                </div>
                                <div id="zona-nonlinear" class="zona-drop-persamaan d-flex flex-column gap-2" data-target-kategori="nonlinear"
                                     ondragover="izinkanDrop(event)" ondragleave="keluarDrag(event)" ondrop="jatuhkanKeZona(event)" onclick="klikZonaTujuan(this)">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-latihan-11" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekDragDropPersamaan()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-latihan-11" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangDragDropPersamaan()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-drag-persamaan" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>

                {{-- AKTIVITAS 1.1 --}}
                <div class="box-aktivitas-modul" id="box-aktivitas-11">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 1.1 Identifikasi Persamaan Linear dan Non-linear</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-nilai-akt11" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt11" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="mb-3">
                            Tentukan jenis setiap persamaan, lalu lengkapi semua isian yang ditampilkan sebelum menekan Periksa. Jika memilih persamaan non-linear pada soal 2 atau 3, isi juga bagian b. Gunakan tombol simbol di samping kolom jawaban jika diperlukan.
                        </p>

                        <p id="status-sinkron-aktivitas-11" class="small text-muted mb-2" aria-live="polite"></p>
                        <div class="d-flex flex-column gap-4">
                            {{-- Soal 1 --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">1. \(4x - 5y + \frac{1}{2}z = 9\)</div>
                                <div class="ps-3 d-flex flex-column gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>a. Tentukan jenis persamaan di atas dengan memilih jawaban yang tepat:</span>
                                        <select id="akt11-1a" class="form-select form-select-sm d-inline-block" style="width: auto; min-width: 210px;">
                                            <option value="">-- Pilih Jenis Persamaan --</option>
                                            <option value="Persamaan Linear">Persamaan Linear</option>
                                            <option value="Persamaan Non-linear">Persamaan Non-linear</option>
                                        </select>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>b. Eksponen (pangkat) tertinggi dari variabel pada persamaan tersebut adalah</span>
                                        <input type="text" id="akt11-1b" class="form-control form-control-sm d-inline-block text-center fw-semibold input-akt11-teks" style="width: 120px;" placeholder="...">
                                        <span class="bilah-simbol-akt11 d-inline-flex flex-wrap align-items-center gap-1">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol akar (contoh: 3√y)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-1b', '√')">
                                                <strong>√</strong> Akar
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol pangkat (contoh: x^2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-1b', '^')">
                                                <strong>^</strong> Pangkat
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan garis miring pecahan (contoh: 1/2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-1b', '/')">
                                                <strong>/</strong> Pecahan
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Soal 2 --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">2. \(2x + 3\sqrt{y} - z = 0\)</div>
                                <div class="ps-3 d-flex flex-column gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>a. Tentukan jenis persamaan di atas dengan memilih jawaban yang tepat:</span>
                                        <select id="akt11-2a"
                                                class="form-select form-select-sm d-inline-block"
                                                style="width: auto; min-width: 210px;"
                                                onchange="togglePoinBAkt11(this, 'wadah-akt11-2b', 'akt11-2b')">
                                            <option value="">-- Pilih Jenis Persamaan --</option>
                                            <option value="Persamaan Linear">Persamaan Linear</option>
                                            <option value="Persamaan Non-linear">Persamaan Non-linear</option>
                                        </select>
                                    </div>
                                    <div id="wadah-akt11-2b" class="d-none flex-wrap align-items-center gap-2">
                                        <span>b. Bagian mana yang membuat persamaan tersebut menjadi non-linear adalah</span>
                                        <input type="text" id="akt11-2b" class="form-control form-control-sm d-inline-block text-center fw-semibold input-akt11-teks" style="width: 160px;" placeholder="...">
                                        <span class="bilah-simbol-akt11 d-inline-flex flex-wrap align-items-center gap-1">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol akar (contoh: 3√y)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-2b', '√')">
                                                <strong>√</strong> Akar
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol pangkat (contoh: x^2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-2b', '^')">
                                                <strong>^</strong> Pangkat
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan garis miring pecahan (contoh: 1/2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-2b', '/')">
                                                <strong>/</strong> Pecahan
                                            </button>
                                        </span>
                                        <p class="small text-muted mb-0 w-100 bilah-simbol-akt11">
                                            Contoh penulisan: akar <code>√t</code>, pangkat <code>t^2</code>, dan pecahan <code>1/2</code>.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            {{-- Soal 3 --}}
                            <div class="p-3 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">3. \(xy + 3z = -4\)</div>
                                <div class="ps-3 d-flex flex-column gap-2">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>a. Tentukan jenis persamaan di atas dengan memilih jawaban yang tepat:</span>
                                        <select id="akt11-3a"
                                                class="form-select form-select-sm d-inline-block"
                                                style="width: auto; min-width: 210px;"
                                                onchange="togglePoinBAkt11(this, 'wadah-akt11-3b', 'akt11-3b')">
                                            <option value="">-- Pilih Jenis Persamaan --</option>
                                            <option value="Persamaan Linear">Persamaan Linear</option>
                                            <option value="Persamaan Non-linear">Persamaan Non-linear</option>
                                        </select>
                                    </div>
                                    <div id="wadah-akt11-3b" class="d-none flex-wrap align-items-center gap-2">
                                        <span>b. Bagian mana yang membuat persamaan tersebut menjadi non-linear adalah</span>
                                        <input type="text" id="akt11-3b" class="form-control form-control-sm d-inline-block text-center fw-semibold input-akt11-teks" style="width: 160px;" placeholder="...">
                                        <span class="bilah-simbol-akt11 d-inline-flex flex-wrap align-items-center gap-1">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol akar (contoh: 3√y)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-3b', '√')">
                                                <strong>√</strong> Akar
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan simbol pangkat (contoh: x^2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-3b', '^')">
                                                <strong>^</strong> Pangkat
                                            </button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold"
                                                    title="Sisipkan garis miring pecahan (contoh: 1/2)"
                                                    onmousedown="event.preventDefault()"
                                                    onclick="sisipkanSimbolAkt11('akt11-3b', '/')">
                                                <strong>/</strong> Pecahan
                                            </button>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kunci Jawaban Aktivitas 1.1 (Muncul setelah nilai >= 70) --}}
                        <div id="kunci-aktivitas-11" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Aktivitas 1.1
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-1 text-dark">
                                <li><strong>\(4x - 5y + \frac{1}{2}z = 9\):</strong> (a) <strong>Persamaan Linear</strong>; (b) Eksponen tertinggi variabel = <strong>1</strong>.</li>
                                <li><strong>\(2x + 3\sqrt{y} - z = 0\):</strong> (a) <strong>Persamaan Non-linear</strong>; (b) Bagian non-linear = <strong>\(3\sqrt{y}\)</strong> (variabel \(y\) di dalam akar).</li>
                                <li><strong>\(xy + 3z = -4\):</strong> (a) <strong>Persamaan Non-linear</strong>; (b) Bagian non-linear = <strong>\(xy\)</strong> (perkalian antarvariabel).</li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-akt11" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekAktivitas11()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Aktivitas 1.1
                            </button>
                            <button type="button" id="btn-ulang-akt11" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangAktivitas11()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-aktivitas-11" class="small fw-semibold ms-2"></span>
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
                    <button type="submit" id="btn-selesai-subbab1" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/obe-pengerjaan.js') }}"></script>
<script>
    const keyLatihan11 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_11';
    const keyAktivitas11 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_11';

    let latihan11Selesai = false;
    let aktivitas11Selesai = false;
    let kartuDipilihId = null;

    const idsAkt11 = ['akt11-1a', 'akt11-1b', 'akt11-2a', 'akt11-2b', 'akt11-3a', 'akt11-3b'];

    function bacaLatihan11() {
        return Object.fromEntries(Array.from(document.querySelectorAll('#box-latihan-11 .kartu-drag-persamaan'))
            .map(kartu => [kartu.id, kartu.parentElement.id]));
    }

    function bacaAktivitas11() {
        return Object.fromEntries(idsAkt11.map(id => [id, document.getElementById(id).value]));
    }

    function terapkanLatihan11(jawaban, hasil) {
        const zona = ['bank-kartu-persamaan', 'zona-linear', 'zona-nonlinear'];
        for (const [id, tujuan] of Object.entries(jawaban || {})) {
            const kartu = document.getElementById(id);
            if (kartu?.classList.contains('kartu-drag-persamaan') && zona.includes(tujuan)) {
                document.getElementById(tujuan).appendChild(kartu);
            }
        }
        if (hasil?.selesai) {
            latihan11Selesai = true;
            kunciTampilanLatihan11();
        }
    }

    function terapkanAktivitas11(jawaban, hasil) {
        idsAkt11.forEach(id => {
            document.getElementById(id).value = jawaban?.[id] ?? '';
        });
        togglePoinBAkt11(document.getElementById('akt11-2a'), 'wadah-akt11-2b', 'akt11-2b');
        togglePoinBAkt11(document.getElementById('akt11-3a'), 'wadah-akt11-3b', 'akt11-3b');
        if (hasil?.selesai) {
            pulihkanAktivitas11(hasil);
        }
    }

    const sinkronLatihan11 = buatSinkronPengerjaan({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'latihan'])) }},
        key: keyLatihan11 + '_sinkron',
        baca: bacaLatihan11,
        pulihkan: terapkanLatihan11,
        pulihkanLokal: (jawaban = null) => {
            try {
                if (jawaban) {
                    const lama = JSON.parse(localStorage.getItem(keyLatihan11));
                    const posisi = Object.fromEntries(Object.entries(lama?.penempatan || {})
                        .flatMap(([zona, ids]) => ids.map(id => [id, zona])));
                    if (!lama?.selesai || !Object.entries(jawaban).every(([id, zona]) => posisi[id] === zona)) return false;
                }
                pulihkanLatihan11();
                return latihan11Selesai;
            } catch (e) { return false; }
        },
        statusId: 'status-sinkron-latihan-11'
    });
    const sinkronAktivitas11 = buatSinkronPengerjaan({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'aktivitas'])) }},
        key: keyAktivitas11 + '_sinkron',
        baca: bacaAktivitas11,
        pulihkan: terapkanAktivitas11,
        pulihkanLokal: (jawaban = null) => {
            try {
                if (jawaban) {
                    const lama = JSON.parse(localStorage.getItem(keyAktivitas11));
                    if (!lama?.selesai || !idsAkt11.every(id => (lama.jawaban?.[id] ?? '') === (jawaban[id] ?? ''))) return false;
                }
                pulihkanAktivitas11();
                return aktivitas11Selesai;
            } catch (e) { return false; }
        },
        statusId: 'status-sinkron-aktivitas-11'
    });

    document.addEventListener('DOMContentLoaded', async function () {
        const latihan = document.getElementById('box-latihan-11');
        const aktivitas = document.getElementById('box-aktivitas-11');
        latihan.inert = aktivitas.inert = true;
        try {
            await Promise.all([sinkronLatihan11.mulai(), sinkronAktivitas11.mulai()]);
        } finally {
            latihan.inert = aktivitas.inert = false;
            perbaruiTombolLanjutSubbab1();
        }
        aktivitas.addEventListener('input', () => sinkronAktivitas11.catat());
        aktivitas.addEventListener('change', () => sinkronAktivitas11.catat());

        // Beri kesempatan menyimpan perubahan terakhir sebelum meninggalkan subbab.
        const form = document.getElementById('btn-selesai-subbab1').form;
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const tombol = document.getElementById('btn-selesai-subbab1');
            tombol.disabled = true;
            const berhasil = await Promise.all([sinkronLatihan11.kirim(), sinkronAktivitas11.kirim()]);
            if (!berhasil.every(Boolean) || !sinkronLatihan11.terverifikasi() || !sinkronAktivitas11.terverifikasi()) {
                document.getElementById('status-sinkron-aktivitas-11').textContent =
                    'Hasil belum terverifikasi di server. Periksa koneksi atau muat ulang sebelum melanjutkan.';
                perbaruiTombolLanjutSubbab1();
                return;
            }
            form.submit();
        });
    });

    function perbaruiTombolLanjutSubbab1() {
        const btn = document.getElementById('btn-selesai-subbab1');
        if (!btn) return;

        if (latihan11Selesai && aktivitas11Selesai) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut';
        }
    }

    /* =====================================================================
       BAGIAN 1: LATIHAN DRAG & DROP
       ===================================================================== */
    function mulaiDrag(ev) {
        if (latihan11Selesai || ev.target.dataset.benar === 'true') {
            ev.preventDefault();
            return;
        }
        ev.dataTransfer.setData('text/plain', ev.target.id);
    }

    function izinkanDrop(ev) {
        if (latihan11Selesai) return;
        ev.preventDefault();
        if (ev.currentTarget.classList.contains('zona-drop-persamaan')) {
            ev.currentTarget.classList.add('drag-over');
        }
    }

    function keluarDrag(ev) {
        ev.currentTarget.classList.remove('drag-over');
    }

    function jatuhkanKeZona(ev) {
        if (latihan11Selesai) return;
        ev.preventDefault();
        ev.currentTarget.classList.remove('drag-over');
        const id = ev.dataTransfer.getData('text/plain');
        const kartu = document.getElementById(id);
        if (kartu && kartu.dataset.benar !== 'true') {
            ev.currentTarget.appendChild(kartu);
            kartu.classList.remove('sedang-dipilih', 'border-danger', 'bg-danger-subtle');
            kartuDipilihId = null;
            sinkronLatihan11.catat();
        }
    }

    function jatuhkanKeBank(ev) {
        if (latihan11Selesai) return;
        ev.preventDefault();
        const id = ev.dataTransfer.getData('text/plain');
        const kartu = document.getElementById(id);
        if (kartu && kartu.dataset.benar !== 'true') {
            ev.currentTarget.appendChild(kartu);
            kartu.classList.remove('sedang-dipilih', 'border-danger', 'bg-danger-subtle');
            kartuDipilihId = null;
            sinkronLatihan11.catat();
        }
    }

    function pilihKartuKlik(el) {
        if (latihan11Selesai || el.dataset.benar === 'true') return;
        document.querySelectorAll('.kartu-drag-persamaan').forEach(k => k.classList.remove('sedang-dipilih'));
        if (kartuDipilihId === el.id) {
            kartuDipilihId = null;
        } else {
            kartuDipilihId = el.id;
            el.classList.add('sedang-dipilih');
        }
    }

    function klikZonaTujuan(zonaEl) {
        if (latihan11Selesai || !kartuDipilihId) return;
        const kartu = document.getElementById(kartuDipilihId);
        if (kartu && kartu.dataset.benar !== 'true') {
            zonaEl.appendChild(kartu);
            kartu.classList.remove('sedang-dipilih', 'border-danger', 'bg-danger-subtle');
            kartuDipilihId = null;
            sinkronLatihan11.catat();
        }
    }

    function cekDragDropPersamaan() {
        if (latihan11Selesai) return;

        const bank = document.getElementById('bank-kartu-persamaan');
        const fb = document.getElementById('feedback-drag-persamaan');
        const btnUlang = document.getElementById('btn-ulang-latihan-11');

        if (bank.querySelector('.kartu-drag-persamaan')) {
            tampilkanPesanIsian('feedback-drag-persamaan', 'Tempatkan seluruh kartu persamaan sebelum melakukan pemeriksaan.');
            return;
        }

        let jumlahBenar = 0;
        let adaSalahDiZona = false;

        document.querySelectorAll('.zona-drop-persamaan').forEach(function (zona) {
            const targetKat = zona.dataset.targetKategori;
            zona.querySelectorAll('.kartu-drag-persamaan').forEach(function (kartu) {
                kartu.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'sedang-dipilih');
                if (kartu.dataset.kategori === targetKat) {
                    kartu.classList.add('border-success', 'bg-success-subtle', 'kartu-terkunci');
                    kartu.dataset.benar = 'true';
                    kartu.setAttribute('draggable', 'false');
                    jumlahBenar++;
                } else {
                    kartu.classList.add('border-danger', 'bg-danger-subtle');
                    kartu.dataset.benar = 'false';
                    adaSalahDiZona = true;
                }
            });
        });

        kartuDipilihId = null;

        if (jumlahBenar === 6) {
            latihan11Selesai = true;
            const penempatan = {};
            document.querySelectorAll('.zona-drop-persamaan').forEach(zona => {
                penempatan[zona.id] = Array.from(zona.querySelectorAll('.kartu-drag-persamaan')).map(k => k.id);
            });
            try { localStorage.setItem(keyLatihan11, JSON.stringify({ selesai: true, penempatan: penempatan })); } catch (e) {}

            kunciTampilanLatihan11();
            perbaruiTombolLanjutSubbab1();
        } else {
            if (adaSalahDiZona) {
                btnUlang.classList.remove('d-none');
                fb.className = 'small fw-semibold ms-2 text-danger';
                fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada kartu yang keliru (berwarna merah). Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
            } else if (bank.children.length > 0) {
                fb.className = 'small fw-semibold ms-2 text-warning-emphasis';
                fb.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Jawaban yang ditempatkan sudah tepat. Pindahkan sisa kartu dari Daftar Persamaan.';
            }
        }
        sinkronLatihan11.catat(true);
    }

    function ulangDragDropPersamaan() {
        if (latihan11Selesai) return;

        const bank = document.getElementById('bank-kartu-persamaan');
        document.querySelectorAll('.zona-drop-persamaan .kartu-drag-persamaan').forEach(function (kartu) {
            if (kartu.dataset.benar !== 'true') {
                kartu.classList.remove('border-danger', 'bg-danger-subtle', 'sedang-dipilih');
                kartu.setAttribute('draggable', 'true');
                bank.appendChild(kartu);
            }
        });

        document.getElementById('btn-ulang-latihan-11').classList.add('d-none');
        document.getElementById('feedback-drag-persamaan').innerHTML = '';
        sinkronLatihan11.catat();
    }

    function kunciTampilanLatihan11() {
        document.querySelectorAll('#box-latihan-11 .kartu-drag-persamaan').forEach(kartu => {
            kartu.classList.remove('border-danger', 'bg-danger-subtle', 'sedang-dipilih');
            kartu.classList.add('border-success', 'bg-success-subtle', 'kartu-terkunci');
            kartu.dataset.benar = 'true';
            kartu.setAttribute('draggable', 'false');
        });
        document.getElementById('btn-periksa-latihan-11').classList.add('d-none');
        document.getElementById('btn-ulang-latihan-11').classList.add('d-none');
        document.getElementById('badge-status-latihan-11').classList.remove('d-none');

        const fb = document.getElementById('feedback-drag-persamaan');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan selesai dan jawaban tersimpan! Seluruh persamaan berhasil diklasifikasikan dengan tepat.';
    }

    function pulihkanLatihan11() {
        const raw = localStorage.getItem(keyLatihan11);
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            if (data.selesai && data.penempatan) {
                Object.entries(data.penempatan).forEach(([zonaId, ids]) => {
                    const zona = document.getElementById(zonaId);
                    if (zona && Array.isArray(ids)) {
                        ids.forEach(id => {
                            const kartu = document.getElementById(id);
                            if (kartu) zona.appendChild(kartu);
                        });
                    }
                });
                latihan11Selesai = true;
                kunciTampilanLatihan11();
            }
        } catch (e) {
            localStorage.removeItem(keyLatihan11);
        }
    }

    /* =====================================================================
       BAGIAN 2: AKTIVITAS 1.1 (DENGAN NILAI & KUNCI JAWABAN)
       ===================================================================== */
    function sisipkanSimbolAkt11(targetId, simbol) {
        const el = document.getElementById(targetId);
        if (aktivitas11Selesai || !el || el.disabled) return;
        const start = el.selectionStart ?? el.value.length;
        const end = el.selectionEnd ?? el.value.length;
        el.value = el.value.substring(0, start) + simbol + el.value.substring(end);
        el.focus();
        el.selectionStart = el.selectionEnd = start + simbol.length;
        sinkronAktivitas11.catat();
    }

    function togglePoinBAkt11(selectEl, wadahId, inputId) {
        const wadah = document.getElementById(wadahId);
        const input = document.getElementById(inputId);
        if (!wadah || !input) return;

        if (selectEl.value === 'Persamaan Non-linear') {
            wadah.classList.remove('d-none');
            wadah.classList.add('d-flex');
            if (!aktivitas11Selesai) input.focus();
        } else {
            wadah.classList.add('d-none');
            wadah.classList.remove('d-flex');
            input.value = '';
            input.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            input.dataset.benar = 'false';
        }
    }

    function tandaiInputAkt11(el, valid) {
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

    function cekAktivitas11() {
        if (aktivitas11Selesai) return;

        const s1a = document.getElementById('akt11-1a');
        const s1b = document.getElementById('akt11-1b');
        const s2a = document.getElementById('akt11-2a');
        const s2b = document.getElementById('akt11-2b');
        const s3a = document.getElementById('akt11-3a');
        const s3b = document.getElementById('akt11-3b');

        const inputs = [s1a, s1b, s2a, s3a];
        // Isian lanjutan hanya wajib jika ditampilkan.
        if (s2a.value === 'Persamaan Non-linear') inputs.push(s2b);
        if (s3a.value === 'Persamaan Non-linear') inputs.push(s3b);
        if (!isianLengkap(inputs, 'feedback-aktivitas-11')) return;

        let jumlahBenar = 0;

        if (tandaiInputAkt11(s1a, s1a.value === 'Persamaan Linear')) jumlahBenar++;

        const val1b = s1b.value.trim().toLowerCase();
        if (tandaiInputAkt11(s1b, ['1', 'satu'].includes(val1b))) jumlahBenar++;

        const is2aBenar = tandaiInputAkt11(s2a, s2a.value === 'Persamaan Non-linear');
        if (is2aBenar) {
            jumlahBenar++;
            const val2b = s2b.value.replace(/\s+/g, '').toLowerCase();
            if (tandaiInputAkt11(s2b, ['3√y', '3\\sqrt{y}', '3akary', '√y', '\\sqrt{y}', 'akary', '3y^(1/2)', 'y^(1/2)'].includes(val2b))) {
                jumlahBenar++;
            }
        }

        const is3aBenar = tandaiInputAkt11(s3a, s3a.value === 'Persamaan Non-linear');
        if (is3aBenar) {
            jumlahBenar++;
            const val3b = s3b.value.replace(/\s+/g, '').toLowerCase();
            if (tandaiInputAkt11(s3b, ['xy', 'yx'].includes(val3b))) {
                jumlahBenar++;
            }
        }

        const nilai = Math.round((jumlahBenar / 6) * 100);
        const fb = document.getElementById('feedback-aktivitas-11');
        const btnUlang = document.getElementById('btn-ulang-akt11');

        if (nilai >= 70) {
            aktivitas11Selesai = true;
            const jawabanTersimpan = {
                'akt11-1a': s1a.value,
                'akt11-1b': s1b.value,
                'akt11-2a': s2a.value,
                'akt11-2b': s2b.value,
                'akt11-3a': s3a.value,
                'akt11-3b': s3b.value,
            };
            try {
                localStorage.setItem(keyAktivitas11, JSON.stringify({
                    selesai: true,
                    nilai: nilai,
                    jawaban: jawabanTersimpan
                }));
            } catch (e) {}

            kunciTampilanAktivitas11(nilai);
            perbaruiTombolLanjutSubbab1();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda: <strong>${nilai} / 100</strong> (di bawah 70). Silakan tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang masih salah.`;
        }
        sinkronAktivitas11.catat(true);
    }

    function ulangAktivitas11() {
        if (aktivitas11Selesai) return;

        ['akt11-1a', 'akt11-1b', 'akt11-2a', 'akt11-2b', 'akt11-3a', 'akt11-3b'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });

        document.getElementById('btn-ulang-akt11').classList.add('d-none');
        document.getElementById('feedback-aktivitas-11').innerHTML = '';
        sinkronAktivitas11.catat();
    }

    function kunciTampilanAktivitas11(nilai) {
        ['akt11-1a', 'akt11-1b', 'akt11-2a', 'akt11-2b', 'akt11-3a', 'akt11-3b'].forEach(function (id) {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });

        document.querySelectorAll('.bilah-simbol-akt11').forEach(bilah => {
            bilah.classList.add('d-none');
        });

        document.getElementById('btn-periksa-akt11').classList.add('d-none');
        document.getElementById('btn-ulang-akt11').classList.add('d-none');

        const badgeNilai = document.getElementById('badge-nilai-akt11');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt11').classList.remove('d-none');

        const kotakKunci = document.getElementById('kunci-aktivitas-11');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-11');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 1.1 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>! Kunci jawaban telah ditampilkan di atas.`;
    }

    function pulihkanAktivitas11(hasil = null) {
        const raw = hasil ? null : localStorage.getItem(keyAktivitas11);
        if (!hasil && !raw) return;

        try {
            const data = hasil || JSON.parse(raw);
            if (data.selesai && data.jawaban) {
                Object.entries(data.jawaban).forEach(([id, val]) => {
                    const el = document.getElementById(id);
                    if (el) el.value = val;
                });

                togglePoinBAkt11(document.getElementById('akt11-2a'), 'wadah-akt11-2b', 'akt11-2b');
                togglePoinBAkt11(document.getElementById('akt11-3a'), 'wadah-akt11-3b', 'akt11-3b');

                // Tandai warna masing-masing jawaban tersimpan
                const s1a = document.getElementById('akt11-1a');
                const s1b = document.getElementById('akt11-1b');
                const s2a = document.getElementById('akt11-2a');
                const s2b = document.getElementById('akt11-2b');
                const s3a = document.getElementById('akt11-3a');
                const s3b = document.getElementById('akt11-3b');

                tandaiInputAkt11(s1a, s1a.value === 'Persamaan Linear');
                tandaiInputAkt11(s1b, ['1', 'satu'].includes(s1b.value.trim().toLowerCase()));
                tandaiInputAkt11(s2a, s2a.value === 'Persamaan Non-linear');
                tandaiInputAkt11(s2b, ['3√y', '3\\sqrt{y}', '3akary', '√y', '\\sqrt{y}', 'akary', '3y^(1/2)', 'y^(1/2)'].includes(s2b.value.replace(/\s+/g, '').toLowerCase()));
                tandaiInputAkt11(s3a, s3a.value === 'Persamaan Non-linear');
                tandaiInputAkt11(s3b, ['xy', 'yx'].includes(s3b.value.replace(/\s+/g, '').toLowerCase()));

                aktivitas11Selesai = true;
                kunciTampilanAktivitas11(data.nilai ?? 100);
            }
        } catch (e) {
            localStorage.removeItem(keyAktivitas11);
        }
    }
</script>

{{-- Kompatibilitas drag & drop layar sentuh, khusus Latihan 1.1. --}}
<script type="module">
    const areaLatihan = document.getElementById('box-latihan-11');

    if (areaLatihan) {
        import('https://cdn.jsdelivr.net/npm/@dragdroptouch/drag-drop-touch@2.0.3/dist/drag-drop-touch.esm.min.js')
            .then(({ enableDragDropTouch }) => {
                enableDragDropTouch(areaLatihan, areaLatihan, {
                    forceListen: true,
                    allowDragScroll: true
                });
            })
            .catch(error => {
                // Drag & drop bawaan browser dan fungsi latihan asli tetap tersedia.
                console.warn('Dukungan drag & drop layar sentuh belum dapat dimuat.', error);
            });
    }
</script>
@endpush