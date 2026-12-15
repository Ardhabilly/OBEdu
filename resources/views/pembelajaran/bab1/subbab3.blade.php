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
        .wadah-geogebra {
            border: 1px solid #e4e4e4;
            border-radius: 10px;
            overflow: hidden;
            background-color: #ffffff;
            min-height: 360px;
            width: 100%;
        }
        @media (max-width: 767.98px) {
            .wadah-geogebra {
                min-height: 360px;
                max-width: 100%;
                overflow-x: auto;
                overflow-y: hidden;
            }
            .wadah-geogebra > iframe {
                display: block;
                width: 100%;
                height: 360px;
                border: 0;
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
                 HALAMAN 1: URAIAN KONSEP 1.3 KEMUNGKINAN SOLUSI SPL
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p style="text-align: justify;">
                    Setelah kita bisa mengenali bentuk umum dan bagian-bagian dari Sistem Persamaan Linear (SPL), pertanyaan berikutnya adalah <em>“Apakah semua sistem persamaan matematika pasti bisa diselesaikan dan menghasilkan satu jawaban pasti?”</em>
                </p>

                <p style="text-align: justify;">
                    Ternyata tidak selalu. Berdasarkan hukum aljabar linear, ketika kita mencoba mencari jalan keluar atau jawaban dari sebuah sistem persamaan linear, hanya ada tiga kemungkinan hasil yang akan kita temui. Tidak ada kemungkinan keempat atau kelima.
                </p>

                <ol class="d-flex flex-column gap-3 my-3">
                    <li>
                        <strong>Sistem dengan Tepat Satu Solusi (Solusi Tunggal)</strong>
                        <p class="mb-0 mt-1" style="text-align: justify;">
                            Karakteristik pertama adalah kondisi ideal yang paling sering kita harapkan. Pada kondisi ini, semua persamaan di dalam sistem saling bekerja bersama-sama sekaligus untuk menunjuk ke satu-satunya nilai jawaban yang pasti dan benar untuk setiap variabelnya. Secara grafik, garis-garis tersebut berpotongan hanya pada satu titik.
                        </p>
                    </li>
                    <li>
                        <strong>Sistem dengan Tak Berhingga Banyaknya Solusi (Solusi Banyak)</strong>
                        <p class="mb-0 mt-1" style="text-align: justify;">
                            Karakteristik kedua adalah situasi di mana sistem memiliki pilihan jawaban yang sangat banyak dan tidak terbatas. Kondisi ini biasanya terjadi ketika persamaan yang satu sebenarnya merupakan kelipatan atau bentuk lain dari persamaan yang lain, sehingga mereka tidak memberikan petunjuk baru yang berbeda. Secara grafik, garis-garis tersebut saling berhimpitan, sehingga setiap titik pada garis adalah titik potong (solusi).
                        </p>
                    </li>
                    <li>
                        <strong>Sistem yang Tidak Memiliki Solusi (Sama Sekali)</strong>
                        <p class="mb-0 mt-1" style="text-align: justify;">
                            Karakteristik ketiga adalah kondisi buntu, di mana sistem persamaan tersebut tidak memiliki jawaban sama sekali. Hal ini terjadi karena petunjuk-petunjuk di dalam persamaan tersebut saling bertentangan atau mustahil dipenuhi secara bersamaan. Secara grafik, garis-garis tersebut sejajar dan tidak pernah berpotongan.
                        </p>
                    </li>
                </ol>

                <div class="p-4 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-10 mt-4">
                    <p class="mb-0" style="text-align: justify;">
                        Tidak semua sistem persamaan linear memiliki solusi. Suatu sistem persamaan yang tidak memiliki solusi sama sekali disebut <strong>tidak konsisten (<em>inconsistent</em>)</strong>. Sebaliknya, jika terdapat paling tidak satu solusi di dalam sistem, maka sistem tersebut disebut <strong>konsisten (<em>consistent</em>)</strong>.
                    </p>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: LATIHAN & AKTIVITAS 1.3 (DENGAN EMBED GEOGEBRA)
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                {{-- LATIHAN SUBBAB 1.3 --}}
                <div class="box-aktivitas-modul mb-5" id="box-latihan-13">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Kedudukan Garis & Konsistensi SPL</span>
                        <span id="badge-status-latihan-13" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-4">
                            Amati posisi garis pada setiap grafik SPL. Pilih jawaban pada semua daftar pilihan dan centang pernyataan yang menurut Anda benar (dapat lebih dari satu) sebelum menekan Periksa.
                        </p>

                        <div class="d-flex flex-column gap-4">
                            {{-- Nomor 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>1.</strong> Berdasarkan grafik di sebelah kanan, kedua garis lurus bertemu tepat pada satu titik koordinat, yaitu \((2, 1)\). Tentukan kedudukan dua garis tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <select id="lat13-1" class="form-select form-select-sm" style="max-width: 240px;">
                                            <option value="">-- Pilih Kedudukan Garis --</option>
                                            <option value="Berpotongan">Berpotongan</option>
                                            <option value="Berimpit">Berimpit</option>
                                            <option value="Sejajar">Sejajar</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="bvt4ga4m">
                                            <div id="ggb-bvt4ga4m"></div>
                                        </div>
                                        <div class="text-center fw-bold mt-2">
                                            \(x + y = 3\)<br>
                                            \(x - y = 1\)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nomor 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>2.</strong> Berdasarkan grafik di sebelah kanan, terlihat bahwa kedua garis menempati lintasan yang sama sehingga saling menumpuk. Tentukan kedudukan dua garis tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <select id="lat13-2" class="form-select form-select-sm" style="max-width: 240px;">
                                            <option value="">-- Pilih Kedudukan Garis --</option>
                                            <option value="Berpotongan">Berpotongan</option>
                                            <option value="Berimpit">Berimpit</option>
                                            <option value="Sejajar">Sejajar</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="yapsccpt">
                                            <div id="ggb-yapsccpt"></div>
                                        </div>
                                        <div class="text-center fw-bold mt-2">
                                            \(x + y = 2\)<br>
                                            \(2x + 2y = 4\)
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nomor 3 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>3.</strong> Berdasarkan grafik di sebelah kanan, berikan tanda centang pada pernyataan di bawah ini yang bernilai <strong>BENAR</strong>:
                                        </p>
                                        <div class="d-flex flex-column gap-2 small mb-3">
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-lat13-cek-0">
                                                <input type="checkbox" class="form-check-input lat13-cek" value="0">
                                                <span class="form-check-label">Sistem persamaan di sebelah kanan tidak memiliki solusi karena kedua persamaan tersebut saling bertentangan.</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-lat13-cek-1">
                                                <input type="checkbox" class="form-check-input lat13-cek" value="1">
                                                <span class="form-check-label">Secara geometris, grafik dari kedua persamaan linear tersebut merepresentasikan dua garis lurus yang saling sejajar.</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-lat13-cek-2">
                                                <input type="checkbox" class="form-check-input lat13-cek" value="2">
                                                <span class="form-check-label">Titik potong dari kedua garis tersebut berada tepat pada koordinat titik asal \((0,0)\).</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-lat13-cek-3">
                                                <input type="checkbox" class="form-check-input lat13-cek" value="3">
                                                <span class="form-check-label">Karena kedua garis sejajar dan tidak akan pernah berpotongan, maka sistem persamaan di atas tidak memiliki solusi sama sekali.</span>
                                            </label>
                                        </div>

                                        <p class="mb-2 small">
                                            Maka, tentukan sifat konsistensi sistem persamaan tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <select id="lat13-3" class="form-select form-select-sm" style="max-width: 240px;">
                                            <option value="">-- Pilih Jawaban --</option>
                                            <option value="Konsisten">Konsisten</option>
                                            <option value="Tidak Konsisten">Tidak Konsisten</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="pzvngqqd">
                                            <div id="ggb-pzvngqqd"></div>
                                        </div>
                                        <div class="text-center fw-bold mt-2">
                                            \(x + y = 3\)<br>
                                            \(x + y = 5\)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-latihan-13" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihan13()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-latihan-13" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihan13()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-latihan-13" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>

                {{-- AKTIVITAS 1.3 --}}
                <div class="box-aktivitas-modul" id="box-aktivitas-13">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 1.3 Analisis Karakteristik Solusi Sistem Persamaan Linear</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-nilai-akt13" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt13" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="mb-4">
                            Amati ketiga grafik SPLDV berikut. Pilih karakteristik solusi dan klasifikasi yang diminta, serta centang pernyataan yang menurut Anda benar (dapat lebih dari satu). Lengkapi semua bagian sebelum menekan Periksa.
                        </p>

                        <div class="d-flex flex-column gap-4">
                            {{-- Nomor 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>1.</strong> Berdasarkan grafik di sebelah kanan ini, tentukan karakteristik dari sistem persamaan linear tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <div class="d-flex flex-column gap-2 small">
                                            <div>
                                                Sistem persamaan linear ini
                                                <select id="akt13-1a" class="form-select form-select-sm mt-1">
                                                    <option value="">-- Pilih Karakteristik Solusi --</option>
                                                    <option value="memiliki solusi tunggal">memiliki solusi tunggal</option>
                                                    <option value="memiliki banyak solusi">memiliki banyak solusi</option>
                                                    <option value="tidak memiliki solusi">tidak memiliki solusi</option>
                                                </select>
                                            </div>
                                            <div>
                                                sehingga diklasifikasikan sebagai sistem yang
                                                <select id="akt13-1b" class="form-select form-select-sm mt-1">
                                                    <option value="">-- Pilih Klasifikasi --</option>
                                                    <option value="konsisten">konsisten</option>
                                                    <option value="tidak konsisten">tidak konsisten</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="je8bvm9k">
                                            <div id="ggb-je8bvm9k"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nomor 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>2.</strong> Berdasarkan grafik di sebelah kanan ini, tentukan karakteristik dari sistem persamaan linear tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <div class="d-flex flex-column gap-2 small">
                                            <div>
                                                Sistem persamaan linear ini
                                                <select id="akt13-2a" class="form-select form-select-sm mt-1">
                                                    <option value="">-- Pilih Karakteristik Solusi --</option>
                                                    <option value="memiliki solusi tunggal">memiliki solusi tunggal</option>
                                                    <option value="memiliki banyak solusi">memiliki banyak solusi</option>
                                                    <option value="tidak memiliki solusi">tidak memiliki solusi</option>
                                                </select>
                                            </div>
                                            <div>
                                                sehingga diklasifikasikan sebagai sistem yang
                                                <select id="akt13-2b" class="form-select form-select-sm mt-1">
                                                    <option value="">-- Pilih Klasifikasi --</option>
                                                    <option value="konsisten">konsisten</option>
                                                    <option value="tidak konsisten">tidak konsisten</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="v9ndq7jp">
                                            <div id="ggb-v9ndq7jp"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Nomor 3 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="row g-4 align-items-center">
                                    <div class="col-lg-5">
                                        <p class="mb-2" style="text-align: justify;">
                                            <strong>3.</strong> Berdasarkan grafik di sebelah kanan, manakah pernyataan matematika yang paling tepat?
                                        </p>
                                        <div class="d-flex flex-column gap-2 small mb-3">
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-akt13-cek-0">
                                                <input type="checkbox" class="form-check-input akt13-cek" value="0">
                                                <span class="form-check-label">Sistem persamaan linear tersebut diklasifikasikan sebagai sistem yang tidak konsisten.</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-akt13-cek-1">
                                                <input type="checkbox" class="form-check-input akt13-cek" value="1">
                                                <span class="form-check-label">Kedua persamaan linear tersebut memiliki tingkat kemiringan yang saling berlawanan.</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-akt13-cek-2">
                                                <input type="checkbox" class="form-check-input akt13-cek" value="2">
                                                <span class="form-check-label">Titik potong dari kedua persamaan garis tersebut berada pada titik asal \((0,0)\).</span>
                                            </label>
                                            <label class="form-check p-2 rounded-3 border bg-white mb-0 ps-4" id="lbl-akt13-cek-3">
                                                <input type="checkbox" class="form-check-input akt13-cek" value="3">
                                                <span class="form-check-label">Karena kedua garis saling sejajar dan tidak berpotongan, maka sistem tersebut tidak memiliki solusi.</span>
                                            </label>
                                        </div>

                                        <p class="mb-2 small">
                                            Maka, tentukan banyaknya penyelesaian dari sistem persamaan linear tersebut dengan memilih jawaban yang tepat:
                                        </p>
                                        <select id="akt13-3" class="form-select form-select-sm">
                                            <option value="">-- Pilih Banyaknya Penyelesaian --</option>
                                            <option value="Memiliki solusi tunggal">Memiliki solusi tunggal</option>
                                            <option value="Memiliki banyak solusi">Memiliki banyak solusi</option>
                                            <option value="Tidak memiliki solusi">Tidak memiliki solusi</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-7">
                                        <div class="wadah-geogebra" data-ggb-id="zz2r9pz5">
                                            <div id="ggb-zz2r9pz5"></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kunci Jawaban Aktivitas 1.3 (Muncul setelah nilai >= 70) --}}
                        <div id="kunci-aktivitas-13" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Aktivitas 1.3
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-1 text-dark">
                                <li>Kedua garis berpotongan di satu titik \((2, 1)\), sehingga sistem <strong>memiliki solusi tunggal</strong> dan diklasifikasikan sebagai sistem yang <strong>konsisten</strong>.</li>
                                <li>Kedua garis saling berimpit pada satu lintasan yang sama, sehingga sistem <strong>memiliki banyak solusi</strong> dan diklasifikasikan sebagai sistem yang <strong>konsisten</strong>.</li>
                                <li>Pernyataan yang tepat adalah <strong>pernyataan ke-1</strong> dan <strong>pernyataan ke-4</strong>; banyaknya penyelesaian: <strong>Tidak memiliki solusi</strong>.</li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-akt13" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekAktivitas13()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Aktivitas 1.3
                            </button>
                            <button type="button" id="btn-ulang-akt13" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangAktivitas13()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-aktivitas-13" class="small fw-semibold ms-2"></span>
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
                    <button type="submit" id="btn-selesai-subbab3" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://www.geogebra.org/apps/deployggb.js"></script>
<script>
    const keyLatihan13 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_13';
    const keyAktivitas13 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_13';

    let latihan13Selesai = false;
    let aktivitas13Selesai = false;
    let ggbSudahDiinject = false;
    let blokirFokusGeoGebra = false;

    /* =====================================================================
       BLOKIR FOKUS OTOMATIS GEOGEBRA & KUNCI POSISI PUNCAK HALAMAN
       ===================================================================== */
    (function () {
        const nativeFocus = HTMLElement.prototype.focus;
        HTMLElement.prototype.focus = function () {
            if (blokirFokusGeoGebra && this && typeof this.closest === 'function' && this.closest('.wadah-geogebra')) {
                return;
            }
            return nativeFocus.apply(this, arguments);
        };

        const nativeScrollIntoView = Element.prototype.scrollIntoView;
        Element.prototype.scrollIntoView = function () {
            if (blokirFokusGeoGebra && this && typeof this.closest === 'function' && this.closest('.wadah-geogebra')) {
                return;
            }
            return nativeScrollIntoView.apply(this, arguments);
        };
    })();

    function dapatkanKontainerScroll() {
        const daftar = [document.scrollingElement || document.documentElement];
        document.querySelectorAll('div, main, section').forEach(el => {
            const style = window.getComputedStyle(el);
            if ((style.overflowY === 'auto' || style.overflowY === 'scroll') && el.scrollHeight > el.clientHeight) {
                daftar.push(el);
            }
        });
        return daftar;
    }

    function gulirKePuncakMateri() {
        const kartu = document.querySelector('.kartu-materi');
        if (kartu) {
            kartu.scrollIntoView({ behavior: 'instant', block: 'start' });
        } else {
            window.scrollTo({ top: 0, behavior: 'instant' });
        }
    }

    function tahanScrollSemuaKontainer(durasiMs = 5000) {
        gulirKePuncakMateri();

        const kontainerList = dapatkanKontainerScroll();
        const posisiAwal = kontainerList.map(el => ({ el, top: el.scrollTop }));
        let aktif = true;

        const lepas = () => {
            aktif = false;
            kontainerList.forEach(el => el.removeEventListener('scroll', jagaPosisi));
            window.removeEventListener('scroll', jagaPosisi);
        };

        const jagaPosisi = () => {
            if (!aktif) return;
            posisiAwal.forEach(item => {
                if (Math.abs(item.el.scrollTop - item.top) > 2) {
                    item.el.scrollTop = item.top;
                }
            });
        };

        ['wheel', 'touchmove', 'keydown', 'pointerdown'].forEach(evt => {
            window.addEventListener(evt, lepas, { once: true, passive: true });
        });

        kontainerList.forEach(el => el.addEventListener('scroll', jagaPosisi, { passive: true }));
        window.addEventListener('scroll', jagaPosisi, { passive: true });
        setTimeout(() => {
            lepas();
            blokirFokusGeoGebra = false;
        }, durasiMs);
    }

    function renderSemuaGeoGebra() {
        const segmen2 = document.querySelector('.segmen-materi[data-halaman="2"]');
        if (!segmen2 || segmen2.classList.contains('d-none') || ggbSudahDiinject) return;
        ggbSudahDiinject = true;

        // Aktifkan pemblokir fokus & kunci posisi puncak SEBELUM injeksi applet pertama
        blokirFokusGeoGebra = true;
        tahanScrollSemuaKontainer(5000);

        segmen2.querySelectorAll('.wadah-geogebra[data-ggb-id]').forEach(wadah => {
            const materialId = wadah.dataset.ggbId;
            const targetId = 'ggb-' + materialId;
            const lebarWadah = Math.max(320, Math.floor(wadah.getBoundingClientRect().width));

            wadah.addEventListener('pointerdown', () => {
                blokirFokusGeoGebra = false;
            }, { once: true, passive: true });

            if (typeof GGBApplet === 'function') {
                const applet = new GGBApplet({
                    id: 'applet_' + materialId,
                    material_id: materialId,
                    width: lebarWadah,
                    height: 360,
                    preventFocus: true,
                    showResetIcon: true,
                    borderColor: '#e4e4e4'
                }, true);
                applet.inject(targetId);
            } else {
                wadah.innerHTML = `<iframe src="https://www.geogebra.org/classic/${materialId}?embed&preventFocus=true" allowfullscreen></iframe>`;
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        pulihkanLatihan13();
        pulihkanAktivitas13();
        perbaruiTombolLanjutSubbab3();

        const segmen2 = document.querySelector('.segmen-materi[data-halaman="2"]');
        if (segmen2) {
            if (!segmen2.classList.contains('d-none')) {
                renderSemuaGeoGebra();
            }
            const observerSegmen2 = new MutationObserver(() => {
                if (!segmen2.classList.contains('d-none')) {
                    renderSemuaGeoGebra();
                }
            });
            observerSegmen2.observe(segmen2, { attributes: true, attributeFilter: ['class'] });
        }
    });

    function perbaruiTombolLanjutSubbab3() {
        const btn = document.getElementById('btn-selesai-subbab3');
        if (!btn) return;

        if (latihan13Selesai && aktivitas13Selesai) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut';
        }
    }

    function tandaiSelect13(id, isValid) {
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

    /* =====================================================================
       BAGIAN 1: LATIHAN 1.3
       ===================================================================== */
    function validasiLatihan13() {
        const v1 = tandaiSelect13('lat13-1', document.getElementById('lat13-1').value === 'Berpotongan');
        const v2 = tandaiSelect13('lat13-2', document.getElementById('lat13-2').value === 'Berimpit');
        const v3 = tandaiSelect13('lat13-3', document.getElementById('lat13-3').value === 'Tidak Konsisten');

        const kunciCek = ['0', '1', '3'];
        const dipilih = Array.from(document.querySelectorAll('.lat13-cek:checked')).map(cb => cb.value);
        let cekTepat = dipilih.length === kunciCek.length && kunciCek.every(k => dipilih.includes(k));

        document.querySelectorAll('.lat13-cek').forEach(cb => {
            const lbl = document.getElementById('lbl-lat13-cek-' + cb.value);
            lbl.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'bg-white');

            if (cb.checked) {
                if (kunciCek.includes(cb.value)) {
                    lbl.classList.add('border-success', 'bg-success-subtle');
                    cb.dataset.benar = 'true';
                    cb.disabled = true;
                } else {
                    lbl.classList.add('border-danger', 'bg-danger-subtle');
                    cb.dataset.benar = 'false';
                }
            } else {
                lbl.classList.add('bg-white');
                cb.dataset.benar = 'false';
            }
        });

        return v1 && v2 && v3 && cekTepat;
    }

    function cekLatihan13() {
        if (latihan13Selesai) return;
        if (!isianLengkap(document.querySelectorAll('select[id^="lat13-"]'), 'feedback-latihan-13')) return;
        if (!pilihanLengkap('.lat13-cek', 'feedback-latihan-13')) return;

        const semuaBenar = validasiLatihan13();
        const fb = document.getElementById('feedback-latihan-13');
        const btnUlang = document.getElementById('btn-ulang-latihan-13');

        if (semuaBenar) {
            latihan13Selesai = true;
            const jawaban = {
                'lat13-1': document.getElementById('lat13-1').value,
                'lat13-2': document.getElementById('lat13-2').value,
                'lat13-3': document.getElementById('lat13-3').value,
                'cek': Array.from(document.querySelectorAll('.lat13-cek:checked')).map(cb => cb.value)
            };
            localStorage.setItem(keyLatihan13, JSON.stringify({ selesai: true, jawaban: jawaban }));

            kunciTampilanLatihan13();
            perbaruiTombolLanjutSubbab3();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada pilihan yang belum tepat (berwarna merah) atau belum dicentang. Tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang salah.';
        }
    }

    function ulangLatihan13() {
        if (latihan13Selesai) return;

        ['lat13-1', 'lat13-2', 'lat13-3'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });

        document.querySelectorAll('.lat13-cek').forEach(cb => {
            if (cb.dataset.benar !== 'true') {
                cb.checked = false;
                cb.disabled = false;
                const lbl = document.getElementById('lbl-lat13-cek-' + cb.value);
                if (lbl) {
                    lbl.classList.remove('border-danger', 'bg-danger-subtle', 'border-success', 'bg-success-subtle');
                    lbl.classList.add('bg-white');
                }
            }
        });

        document.getElementById('btn-ulang-latihan-13').classList.add('d-none');
        document.getElementById('feedback-latihan-13').innerHTML = '';
    }

    function kunciTampilanLatihan13() {
        ['lat13-1', 'lat13-2', 'lat13-3'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        document.querySelectorAll('.lat13-cek').forEach(cb => cb.disabled = true);

        document.getElementById('btn-periksa-latihan-13').classList.add('d-none');
        document.getElementById('btn-ulang-latihan-13').classList.add('d-none');
        document.getElementById('badge-status-latihan-13').classList.remove('d-none');

        const fb = document.getElementById('feedback-latihan-13');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan selesai dan jawaban tersimpan! Seluruh analisis grafik sudah benar.';
    }

    function pulihkanLatihan13() {
        const raw = localStorage.getItem(keyLatihan13);
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            if (data.selesai && data.jawaban) {
                ['lat13-1', 'lat13-2', 'lat13-3'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el && data.jawaban[id]) el.value = data.jawaban[id];
                });
                if (Array.isArray(data.jawaban.cek)) {
                    document.querySelectorAll('.lat13-cek').forEach(cb => {
                        cb.checked = data.jawaban.cek.includes(cb.value);
                    });
                }
                validasiLatihan13();
                latihan13Selesai = true;
                kunciTampilanLatihan13();
            }
        } catch (e) {
            localStorage.removeItem(keyLatihan13);
        }
    }

    /* =====================================================================
       BAGIAN 2: AKTIVITAS 1.3 (NILAI >= 70 & KUNCI JAWABAN)
       ===================================================================== */
    function hitungNilaiAktivitas13() {
        let poin = 0;

        if (tandaiSelect13('akt13-1a', document.getElementById('akt13-1a').value === 'memiliki solusi tunggal')) poin++;
        if (tandaiSelect13('akt13-1b', document.getElementById('akt13-1b').value === 'konsisten')) poin++;
        if (tandaiSelect13('akt13-2a', document.getElementById('akt13-2a').value === 'memiliki banyak solusi')) poin++;
        if (tandaiSelect13('akt13-2b', document.getElementById('akt13-2b').value === 'konsisten')) poin++;
        if (tandaiSelect13('akt13-3', document.getElementById('akt13-3').value === 'Tidak memiliki solusi')) poin++;

        let poinCek = 0;
        const kunciCek = ['0', '3'];
        document.querySelectorAll('.akt13-cek').forEach(cb => {
            const lbl = document.getElementById('lbl-akt13-cek-' + cb.value);
            lbl.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'bg-white');

            if (cb.checked) {
                if (kunciCek.includes(cb.value)) {
                    lbl.classList.add('border-success', 'bg-success-subtle');
                    cb.dataset.benar = 'true';
                    cb.disabled = true;
                    poinCek++;
                } else {
                    lbl.classList.add('border-danger', 'bg-danger-subtle');
                    cb.dataset.benar = 'false';
                    poinCek--;
                }
            } else {
                lbl.classList.add('bg-white');
                cb.dataset.benar = 'false';
            }
        });

        poin += Math.max(0, poinCek);
        return Math.round((poin / 7) * 100);
    }

    function cekAktivitas13() {
        if (aktivitas13Selesai) return;
        if (!isianLengkap(document.querySelectorAll('select[id^="akt13-"]'), 'feedback-aktivitas-13')) return;
        if (!pilihanLengkap('.akt13-cek', 'feedback-aktivitas-13')) return;

        const nilai = hitungNilaiAktivitas13();
        const fb = document.getElementById('feedback-aktivitas-13');
        const btnUlang = document.getElementById('btn-ulang-akt13');

        if (nilai >= 70) {
            aktivitas13Selesai = true;
            const jawaban = {
                'akt13-1a': document.getElementById('akt13-1a').value,
                'akt13-1b': document.getElementById('akt13-1b').value,
                'akt13-2a': document.getElementById('akt13-2a').value,
                'akt13-2b': document.getElementById('akt13-2b').value,
                'akt13-3': document.getElementById('akt13-3').value,
                'cek': Array.from(document.querySelectorAll('.akt13-cek:checked')).map(cb => cb.value)
            };
            localStorage.setItem(keyAktivitas13, JSON.stringify({
                selesai: true,
                nilai: nilai,
                jawaban: jawaban
            }));

            kunciTampilanAktivitas13(nilai);
            perbaruiTombolLanjutSubbab3();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda: <strong>${nilai} / 100</strong> (di bawah 70). Silakan tekan <strong>Ulang</strong> untuk memperbaiki jawaban yang masih salah.`;
        }
    }

    function ulangAktivitas13() {
        if (aktivitas13Selesai) return;

        ['akt13-1a', 'akt13-1b', 'akt13-2a', 'akt13-2b', 'akt13-3'].forEach(id => {
            const el = document.getElementById(id);
            if (el && el.dataset.benar !== 'true') {
                el.value = '';
                el.disabled = false;
                el.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });

        document.querySelectorAll('.akt13-cek').forEach(cb => {
            if (cb.dataset.benar !== 'true') {
                cb.checked = false;
                cb.disabled = false;
                const lbl = document.getElementById('lbl-akt13-cek-' + cb.value);
                if (lbl) {
                    lbl.classList.remove('border-danger', 'bg-danger-subtle', 'border-success', 'bg-success-subtle');
                    lbl.classList.add('bg-white');
                }
            }
        });

        document.getElementById('btn-ulang-akt13').classList.add('d-none');
        document.getElementById('feedback-aktivitas-13').innerHTML = '';
    }

    function kunciTampilanAktivitas13(nilai) {
        ['akt13-1a', 'akt13-1b', 'akt13-2a', 'akt13-2b', 'akt13-3'].forEach(id => {
            const el = document.getElementById(id);
            if (el) el.disabled = true;
        });
        document.querySelectorAll('.akt13-cek').forEach(cb => cb.disabled = true);

        document.getElementById('btn-periksa-akt13').classList.add('d-none');
        document.getElementById('btn-ulang-akt13').classList.add('d-none');

        const badgeNilai = document.getElementById('badge-nilai-akt13');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt13').classList.remove('d-none');

        const kotakKunci = document.getElementById('kunci-aktivitas-13');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-13');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 1.3 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>! Kunci jawaban telah ditampilkan di atas.`;
    }

    function pulihkanAktivitas13() {
        const raw = localStorage.getItem(keyAktivitas13);
        if (!raw) return;

        try {
            const data = JSON.parse(raw);
            if (data.selesai && data.jawaban) {
                ['akt13-1a', 'akt13-1b', 'akt13-2a', 'akt13-2b', 'akt13-3'].forEach(id => {
                    const el = document.getElementById(id);
                    if (el && data.jawaban[id]) el.value = data.jawaban[id];
                });
                if (Array.isArray(data.jawaban.cek)) {
                    document.querySelectorAll('.akt13-cek').forEach(cb => {
                        cb.checked = data.jawaban.cek.includes(cb.value);
                    });
                }
                hitungNilaiAktivitas13();
                aktivitas13Selesai = true;
                kunciTampilanAktivitas13(data.nilai ?? 100);
            }
        } catch (e) {
            localStorage.removeItem(keyAktivitas13);
        }
    }
</script>
@endpush