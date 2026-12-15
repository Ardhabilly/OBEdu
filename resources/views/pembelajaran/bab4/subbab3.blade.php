@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .kotak-notasi {
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
            border-radius: 10px;
            padding: 14px 18px;
        }
        .kotak-matriks {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 22px;
        }
        .box-tips-modul {
            border: 2px solid #f59e0b;
            border-radius: 14px;
            background-color: #fffdf7;
            padding: 16px 20px;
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
        .kartu-fase-gauss {
            border: 1.5px solid #cbd5e1;
            border-radius: 14px;
            background-color: #f8fafc;
            padding: 18px 20px;
            scroll-margin-top: 24px;
        }
        .kartu-langkah-gauss {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            background-color: #ffffff;
            padding: 16px 18px;
            scroll-margin-top: 24px;
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .sorot-langkah-aktif {
            box-shadow: 0 0 0 0.22rem rgba(37, 99, 235, 0.24) !important;
            border-color: #2563eb !important;
        }

        /* Panel Mengambang Matriks Acuan */
        .panel-matriks-mengambang {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 316px;
            max-width: calc(100vw - 32px);
            z-index: 1040;
            border-radius: 1rem;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        }
        .tombol-buka-matriks {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2);
        }
        .baris-acuan-mengambang {
            display: flex;
            align-items: center;
            gap: 2px;
        }
        .sel-acuan-mengambang {
            width: 44px;
            height: 26px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            color: #1e293b;
        }
        .label-baris-mengambang {
            width: 24px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            font-size: 0.74rem;
            font-weight: 700;
            color: #64748b;
            padding-right: 4px;
            user-select: none;
        }

        .kurung-matriks-isian {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 6px;
            padding: 10px 14px;
            background-color: #f8fafc;
        }
        .kurung-matriks-isian::before,
        .kurung-matriks-isian::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 8px;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            pointer-events: none;
        }
        .kurung-matriks-isian::before {
            left: 0;
            border-left: 2px solid #0f172a;
        }
        .kurung-matriks-isian::after {
            right: 0;
            border-right: 2px solid #0f172a;
        }
        .kurung-baris-tunggal {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 12px;
            background-color: #f8fafc;
        }
        .kurung-baris-tunggal::before,
        .kurung-baris-tunggal::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 7px;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            pointer-events: none;
        }
        .kurung-baris-tunggal::before {
            left: 0;
            border-left: 2px solid #0f172a;
        }
        .kurung-baris-tunggal::after {
            right: 0;
            border-right: 2px solid #0f172a;
        }
        .input-sel-obe {
            width: 56px;
            height: 32px;
            text-align: center;
            font-weight: 700;
            font-size: 0.88rem;
            border-radius: 6px;
            border: 1.5px solid #94a3b8;
            background-color: #ffffff;
            padding: 2px 4px;
        }
        .input-persamaan-obe {
            width: 165px;
            height: 34px;
            text-align: left;
            font-weight: 700;
            font-size: 0.9rem;
            border-radius: 6px;
            border: 1.5px solid #94a3b8;
            background-color: #ffffff;
            padding: 2px 10px;
        }
        .input-sel-obe:focus,
        .input-persamaan-obe:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.16rem rgba(37, 99, 235, 0.16);
            outline: none;
        }
        .sel-tetap-obe {
            width: 56px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.92rem;
            color: #1e293b;
        }
        .pemisah-aug-obe {
            border-left: 2px solid #334155;
            padding-left: 8px;
            margin-left: 3px;
        }
        .opsi-pilihan-gauss {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .opsi-pilihan-gauss:hover {
            border-color: #2563eb;
            background-color: #eff6ff;
        }
        .bilah-simbol-obe {
            display: inline-flex;
            align-items: center;
            gap: 4px;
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
                 HALAMAN 1: PENENTUAN SOLUSI LANGSUNG SPL 4 VARIABEL
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <div class="box-aktivitas-modul" id="box-solusi-43">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-check2-square me-2"></i>Penentuan Solusi Sistem Persamaan Linear 4 Variabel</span>
                        <span id="badge-solusi-43" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Ubahlah setiap baris matriks dalam <strong>bentuk eselon baris tereduksi</strong> berikut menjadi persamaan linear dengan variabel \(x_1, x_2, x_3, x_4\). Lengkapi seluruh isian sebelum menekan Periksa. Tersedia dua kesempatan menjawab.
                        </p>

                        <div class="kotak-matriks d-flex flex-wrap justify-content-center align-items-center gap-4 mb-4 overflow-auto">
                            <div>
                                $$\begin{bmatrix} B_1 \\ B_2 \\ B_3 \\ B_4 \end{bmatrix} = \left[\begin{array}{cccc|c}
                                1 & 0 & 0 & 0 & \frac{1}{3} \\
                                0 & 1 & 0 & 0 & \frac{11}{3} \\
                                0 & 0 & 1 & 0 & \frac{4}{3} \\
                                0 & 0 & 0 & 1 & \frac{5}{3}
                                \end{array}\right]$$
                            </div>
                            <span class="fs-4 fw-bold text-primary">\(\longrightarrow\)</span>
                            <div class="p-3 bg-white border border-2 border-dark rounded-4 d-flex flex-column gap-2">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">(1)</span>
                                    <input type="text" class="input-persamaan-obe inp-solusi-43" data-tipe="persamaan" data-kunci="x1 = 1/3" data-label="Persamaan (1)" placeholder="...">
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">(2)</span>
                                    <input type="text" class="input-persamaan-obe inp-solusi-43" data-tipe="persamaan" data-kunci="x2 = 11/3" data-label="Persamaan (2)" placeholder="...">
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">(3)</span>
                                    <input type="text" class="input-persamaan-obe inp-solusi-43" data-tipe="persamaan" data-kunci="x3 = 4/3" data-label="Persamaan (3)" placeholder="...">
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-semibold">(4)</span>
                                    <input type="text" class="input-persamaan-obe inp-solusi-43" data-tipe="persamaan" data-kunci="x4 = 5/3" data-label="Persamaan (4)" placeholder="...">
                                </div>
                            </div>
                        </div>

                        <div class="box-tips-modul mb-4">
                            <div class="fw-bold text-dark mb-1">
                                <i class="bi bi-lightbulb-fill text-warning me-1"></i>Catatan:
                            </div>
                            <p class="mb-0" style="text-align: justify;">
                                Berbeda dengan Metode Eliminasi Gauss pada Bab 3 yang memerlukan tahap substitusi balik, Metode Eliminasi Gauss-Jordan memungkinkan nilai setiap variabel diperoleh secara langsung untuk menentukan solusi setelah matriks mencapai bentuk eselon baris tereduksi.
                            </p>
                        </div>

                        <div class="fw-semibold mb-2">Jadi, solusi dari sistem persamaan linear tersebut adalah:</div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                            <span>\(x_1 =\)</span>
                            <input type="text" class="input-sel-obe inp-solusi-43" data-tipe="angka" data-kunci="1/3" data-label="x1" placeholder="...">
                            <span>\(,\ x_2 =\)</span>
                            <input type="text" class="input-sel-obe inp-solusi-43" data-tipe="angka" data-kunci="11/3" data-label="x2" placeholder="...">
                            <span>\(,\ x_3 =\)</span>
                            <input type="text" class="input-sel-obe inp-solusi-43" data-tipe="angka" data-kunci="4/3" data-label="x3" placeholder="...">
                            <span>\(,\ x_4 =\)</span>
                            <input type="text" class="input-sel-obe inp-solusi-43" data-tipe="angka" data-kunci="5/3" data-label="x4" placeholder="...">
                        </div>

                        <div class="pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                            <button type="button" id="btn-cek-solusi-43" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaSolusi43()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban
                            </button>
                            <span id="fb-solusi-43" class="small fw-semibold ms-1"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: AKTIVITAS 4.2 METODE ELIMINASI GAUSS-JORDAN
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2" id="segmen-halaman-2-subbab43">
                <div class="box-aktivitas-modul" id="box-aktivitas-42">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-code me-2"></i>Aktivitas 4.2 — Metode Eliminasi Gauss-Jordan</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="progres-akt-42" class="badge bg-dark text-white">Langkah 1 / 5</span>
                            <span id="badge-nilai-akt42" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-akt-42" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Mari terapkan Operasi Baris Elementer untuk mengubah matriks menjadi <strong>bentuk eselon baris tereduksi</strong> dari Sistem Persamaan Linear \(3\) variabel \((x, y, z)\) yang telah Anda kerjakan pada Aktivitas 3.2 sebelumnya:
                        </p>

                        <div class="kotak-matriks d-flex flex-wrap justify-content-center align-items-center gap-4 mb-4 overflow-auto">
                            <div>
                                $$\begin{aligned}
                                x + y - \frac{1}{2}z &= 2 \\
                                y - z &= -1 \\
                                z &= 1
                                \end{aligned}$$
                            </div>
                            <span class="fs-4 fw-bold text-primary">\(\longrightarrow\)</span>
                            <div>
                                $$\left[\begin{array}{ccc|c}
                                1 & 1 & -\frac{1}{2} & 2 \\
                                0 & 1 & -1 & -1 \\
                                0 & 0 & 1 & 1
                                \end{array}\right]$$
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-4" id="wadah-fase-akt42">
                            {{-- ===========================================================
                                 FASE 4: EVALUASI KOLOM KE-3
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss" id="akt42-fase-4">
                                <h6 class="fw-bold text-primary mb-1">Fase 4: Evaluasi Kolom ke-3</h6>
                                <p class="small text-muted mb-3">Jawab setiap langkah secara berurutan. Lengkapi seluruh isian pada langkah yang sedang dikerjakan sebelum menekan Periksa. Tersedia dua kesempatan untuk setiap pertanyaan atau pemeriksaan isian. Jika isian masih salah pada kesempatan kedua, sistem menampilkan jawaban yang benar agar Anda dapat melanjutkan.</p>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 1: Fase 4 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="akt42-step-1">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen utama pada baris ke-3 kolom ke-3 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_1" value="a" onchange="jawabMcqLangsungAkt42(1, 'a', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_1" value="b" onchange="jawabMcqLangsungAkt42(1, 'b', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="akt42-fb-1" class="small fw-semibold mt-2"></div>
                                    </div>

                                    {{-- LANGKAH 2: Fase 4 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt42-step-2">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-2): Apakah elemen di atas \(1\) utama pada baris ke-2 kolom ke-3 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_2" value="a" onchange="bukaIsianSetelahMcqAkt42(2, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_2" value="b" onchange="bukaIsianSetelahMcqAkt42(2, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt42-mcq-fb-2" class="small fw-semibold mb-2"></div>

                                        <div id="akt42-isian-2" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt42-notasi-2" class="input-sel-obe inp-akt42-2" data-tipe="notasi" data-kunci="B2 <- 1B3 + B2|B2 <- B3 + B2|B2<-1B3+B2|B2<-B3+B2|B2<-B2+B3|B2<-B2+1B3" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-2', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-2', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt42-2" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '1', '1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-1</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '1', '1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-1</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '1', '0', '0'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil matriks baris-2:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">\(-\frac{1}{2}\)</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @foreach (['0', '1', '0', '0'] as $idx => $v)
                                                            <div class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">1</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt42-2" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt42(2)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt42-fb-2" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 3: Fase 4 - Pertanyaan 3 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt42-step-3">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 3 (Evaluasi Baris-1): Apakah elemen di atas \(1\) utama pada baris ke-1 kolom ke-3 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_3" value="a" onchange="bukaIsianSetelahMcqAkt42(3, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_3" value="b" onchange="bukaIsianSetelahMcqAkt42(3, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt42-mcq-fb-3" class="small fw-semibold mb-2"></div>

                                        <div id="akt42-isian-3" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt42-notasi-3" class="input-sel-obe inp-akt42-3" data-tipe="notasi" data-kunci="B1 <- 1/2B3 + B1|B1 <- 0.5B3 + B1|B1<-1/2B3+B1|B1<-0.5B3+B1|B1<-B1+1/2B3|B1<-B1+0.5B3" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-3', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-3', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt42-3" data-tipe="angka" data-kunci="1/2" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '1', '1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">\(-\frac{1}{2}\)</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '1/2', '1/2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">\(-\frac{1}{2}\)</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '0', '5/2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-3 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $hasilA4 = [['1', '1', '0', '5/2'], ['0', '1', '0', '0']];
                                                    @endphp
                                                    @foreach ($hasilA4 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt42-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">1</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt42-3" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt42(3)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt42-fb-3" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 5: EVALUASI KOLOM KE-2
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="akt42-fase-5">
                                <h6 class="fw-bold text-primary mb-3">Fase 5: Evaluasi Kolom ke-2</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 4: Fase 5 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="akt42-step-4">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen utama pada baris ke-2 kolom ke-2 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_4" value="a" onchange="jawabMcqLangsungAkt42(4, 'a', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_4" value="b" onchange="jawabMcqLangsungAkt42(4, 'b', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="akt42-fb-4" class="small fw-semibold mt-2"></div>
                                    </div>

                                    {{-- LANGKAH 5: Fase 5 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt42-step-5">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-1): Apakah elemen di atas \(1\) utama pada baris ke-1 kolom ke-2 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_5" value="a" onchange="bukaIsianSetelahMcqAkt42(5, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt42_mcq_5" value="b" onchange="bukaIsianSetelahMcqAkt42(5, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt42-mcq-fb-5" class="small fw-semibold mb-2"></div>

                                        <div id="akt42-isian-5" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt42-notasi-5" class="input-sel-obe inp-akt42-5" data-tipe="notasi" data-kunci="B1 <- -1B2 + B1|B1 <- -B2 + B1|B1<--1B2+B1|B1<--B2+B1|B1<-B1-B2|B1<-B1-1B2" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-5', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolAkt42('akt42-notasi-5', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="-1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '1', '0', '0'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '0', '5/2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '-1', '0', '0'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '0', '5/2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '0', '0', '5/2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-2 selesai adalah:</div>
                                            <div class="overflow-auto py-1 mb-3">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $hasilA5 = [['1', '0', '0', '5/2'], ['0', '1', '0', '0']];
                                                    @endphp
                                                    @foreach ($hasilA5 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">1</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, solusi dari sistem persamaan linear tersebut adalah:</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2">
                                                <span>\(x =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="5/2" data-label="x" placeholder="...">
                                                <span>\(,\ y =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="0" data-label="y" placeholder="...">
                                                <span>\(,\ z =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt42-5" data-tipe="angka" data-kunci="1" data-label="z" placeholder="...">
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt42-5" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt42(5)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa & Selesaikan Aktivitas 4.2
                                                </button>
                                                <span id="akt42-fb-5" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kunci Jawaban Aktivitas 4.2 (Tampil setelah selesai dengan nilai >= 70) --}}
                        <div id="kunci-aktivitas-42" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Ringkas Aktivitas 4.2
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-2 text-dark">
                                <li>
                                    <strong>Fase 4 (Kolom ke-3):</strong>
                                    Elemen utama \(b_{33} = 1\);
                                    \(B_2 \leftarrow B_3 + B_2 \Rightarrow [0, 1, 0 \mid 0]\);
                                    \(B_1 \leftarrow \frac{1}{2}B_3 + B_1 \Rightarrow [1, 1, 0 \mid \frac{5}{2}]\).
                                </li>
                                <li>
                                    <strong>Fase 5 (Kolom ke-2):</strong>
                                    Elemen utama \(b_{22} = 1\);
                                    \(B_1 \leftarrow -B_2 + B_1 \Rightarrow [1, 0, 0 \mid \frac{5}{2}]\).
                                </li>
                                <li>
                                    <strong>Penentuan Solusi Langsung:</strong>
                                    Dari bentuk eselon baris tereduksi diperoleh langsung \(x = \frac{5}{2}\), \(y = 0\), dan \(z = 1\). Solusi SPL: \((x, y, z) = \left(\frac{5}{2}, 0, 1\right)\).
                                </li>
                            </ol>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span id="status-akhir-akt42" class="small fw-semibold text-muted">
                                Selesaikan seluruh tahapan Fase 4 hingga Fase 5 pada Aktivitas 4.2 di atas (nilai minimal 70, progres tersimpan otomatis).
                            </span>
                            <button type="button" id="btn-reset-akt42" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangSemuaAkt42()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulangi Aktivitas 4.2 dari Awal
                            </button>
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
                    <button type="submit" id="btn-selesai-subbab43" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas 4.2 (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===========================================================
         PANEL MENGAMBANG MATRIKS ACUAN AKTIVITAS 4.2 (MUNCUL DI HALAMAN 2)
         =========================================================== --}}
    <div id="panel-matriks-akt42" class="panel-matriks-mengambang d-none">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light"
             style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold small text-dark">
                    <i class="bi bi-grid-3x3 text-primary me-1"></i>Matriks Acuan
                </span>
                <span id="float-akt42-tahap-badge" class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    Fase 4 • P1
                </span>
            </div>
            <button type="button"
                    onclick="aturMinimizeMatriksAkt42(true)"
                    class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-2"
                    title="Perkecil panel matriks acuan">
                <i class="bi bi-dash-lg"></i>
            </button>
        </div>

        <div class="p-3">
            <div class="text-center overflow-auto mb-2">
                <div id="wadah-render-matriks-akt42" class="d-inline-block"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2 border-top small gap-2">
                <span id="float-akt42-status-matriks" class="text-muted text-truncate" style="font-size: 0.72rem;" title="Matriks Awal Aktivitas 4.2">
                    Matriks Awal Aktivitas 4.2
                </span>
                <button type="button"
                        onclick="gulirKeLangkahAktifAkt42()"
                        class="btn btn-link btn-sm text-decoration-none fw-semibold p-0 flex-shrink-0"
                        style="font-size: 0.75rem;">
                    <i class="bi bi-arrow-down-circle me-1"></i>Ke Langkah Aktif
                </button>
            </div>
        </div>
    </div>

    {{-- ===========================================================
         TOMBOL MENGAMBANG (TAMPILAN DIPERKECIL / MINIMIZED)
         =========================================================== --}}
    <button type="button"
            id="tombol-buka-matriks-akt42"
            onclick="aturMinimizeMatriksAkt42(false)"
            class="btn btn-primary rounded-pill px-3 py-2 fw-semibold tombol-buka-matriks d-none">
        <i class="bi bi-grid-3x3 me-1"></i>Matriks Acuan
        <span id="badge-pill-akt42" class="badge bg-white text-primary ms-1">1/5</span>
    </button>
@endsection

@push('scripts')
<script>
    const keySolusi43 = 'obe_solusi_u{{ auth()->id() }}_s{{ $subbab->id }}_43';
    const keyAkt42 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_42';
    const keyDraftAkt42 = 'obe_draft_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_42';
    const KUNCI_MINIMIZE_MATRIKS_AKT42 = 'obe_matriks_acuan_minimized_s{{ $subbab->id }}_42';

    const totalLangkahAkt42 = 5;
    const langkahMcqSajaAkt42 = [1, 4];
    let solusi43Selesai = false;
    let percobaanSolusi43 = 0;
    let akt42Selesai = false;
    let langkahAktifAkt42 = 1;
    let selesaiBelumLulusAkt42 = false;
    let nilaiBelumLulusAkt42 = null;

    const petaFaseLangkahAkt42 = {
        4: 'akt42-fase-5'
    };

    const kunciMcqAkt42 = {
        1: 'a', 2: 'b', 3: 'b', 4: 'a', 5: 'b'
    };

    const dataMatriksAcuanAkt42 = {
        1: {
            statusMatriks: 'Matriks Awal Aktivitas 4.2',
            tahapLabel: 'Fase 4 • P1',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '0', '1', '1']
            ]
        },
        2: {
            statusMatriks: 'Matriks Awal (b₃₃ = 1)',
            tahapLabel: 'Fase 4 • P2',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '0', '1', '1']
            ]
        },
        3: {
            statusMatriks: 'Setelah B₂ ← B₃ + B₂',
            tahapLabel: 'Fase 4 • P3',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '0', '0'],
                ['0', '0', '1', '1']
            ]
        },
        4: {
            statusMatriks: 'Setelah Fase 4 (B₁ ← ½B₃ + B₁)',
            tahapLabel: 'Fase 5 • P1',
            matriks: [
                ['1', '1', '0', '5/2'],
                ['0', '1', '0', '0'],
                ['0', '0', '1', '1']
            ]
        },
        5: {
            statusMatriks: 'Setelah Fase 4 (b₂₂ = 1)',
            tahapLabel: 'Fase 5 • P2',
            matriks: [
                ['1', '1', '0', '5/2'],
                ['0', '1', '0', '0'],
                ['0', '0', '1', '1']
            ]
        },
        selesai: {
            statusMatriks: 'Bentuk Eselon Baris Tereduksi',
            tahapLabel: 'Selesai',
            matriks: [
                ['1', '0', '0', '5/2'],
                ['0', '1', '0', '0'],
                ['0', '0', '1', '1']
            ]
        }
    };

    let percobaanMcqAkt42 = {};
    let skorMcqAkt42 = {};
    let percobaanIsianAkt42 = {};

    document.addEventListener('DOMContentLoaded', function () {
        pulihkanSolusi43();
        pulihkanAkt42();
        perbaruiStatusTombolLanjut43();
        sinkronVisibilitasPanelMatriks();

        const segmenHal2 = document.getElementById('segmen-halaman-2-subbab43');
        if (segmenHal2) {
            const observer = new MutationObserver(sinkronVisibilitasPanelMatriks);
            observer.observe(segmenHal2, { attributes: true, attributeFilter: ['class'] });
        }

        const wadah = document.getElementById('wadah-fase-akt42');
        if (wadah) {
            wadah.addEventListener('input', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftAkt42();
                }
            });
            wadah.addEventListener('change', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftAkt42();
                }
            });
        }
    });

    function sinkronVisibilitasPanelMatriks() {
        const segmenHal2 = document.getElementById('segmen-halaman-2-subbab43');
        const panel = document.getElementById('panel-matriks-akt42');
        const tombolBuka = document.getElementById('tombol-buka-matriks-akt42');
        if (!segmenHal2 || !panel || !tombolBuka) return;

        const sedangDiHalaman2 = !segmenHal2.classList.contains('d-none');
        if (!sedangDiHalaman2) {
            panel.classList.add('d-none');
            tombolBuka.classList.add('d-none');
            return;
        }

        const tersimpanMinimize = sessionStorage.getItem(KUNCI_MINIMIZE_MATRIKS_AKT42) === '1';
        panel.classList.toggle('d-none', tersimpanMinimize);
        tombolBuka.classList.toggle('d-none', !tersimpanMinimize);
    }

    function aturMinimizeMatriksAkt42(minimize) {
        const panel = document.getElementById('panel-matriks-akt42');
        const tombolBuka = document.getElementById('tombol-buka-matriks-akt42');
        if (!panel || !tombolBuka) return;

        panel.classList.toggle('d-none', minimize);
        tombolBuka.classList.toggle('d-none', !minimize);
        sessionStorage.setItem(KUNCI_MINIMIZE_MATRIKS_AKT42, minimize ? '1' : '0');
    }

    function gulirKeLangkahAktifAkt42() {
        const targetId = (akt42Selesai || selesaiBelumLulusAkt42) ? 'akt42-step-5' : `akt42-step-${langkahAktifAkt42}`;
        const kartuTujuan = document.getElementById(targetId);
        if (!kartuTujuan) return;

        kartuTujuan.scrollIntoView({ behavior: 'smooth', block: 'start' });
        kartuTujuan.classList.add('sorot-langkah-aktif');
        setTimeout(() => {
            kartuTujuan.classList.remove('sorot-langkah-aktif');
        }, 1600);
    }

    function perbaruiPanelMatriksAkt42() {
        const kunciState = (akt42Selesai || selesaiBelumLulusAkt42) ? 'selesai' : langkahAktifAkt42;
        const cfg = dataMatriksAcuanAkt42[kunciState] || dataMatriksAcuanAkt42[1];

        const statusEl = document.getElementById('float-akt42-status-matriks');
        const tahapEl = document.getElementById('float-akt42-tahap-badge');
        const pillBadgeEl = document.getElementById('badge-pill-akt42');
        const wadahMatriks = document.getElementById('wadah-render-matriks-akt42');

        if (statusEl) {
            statusEl.textContent = cfg.statusMatriks;
            statusEl.title = cfg.statusMatriks;
            statusEl.className = (akt42Selesai || selesaiBelumLulusAkt42)
                ? 'text-success fw-semibold text-truncate'
                : 'text-muted text-truncate';
        }
        if (tahapEl) {
            tahapEl.textContent = cfg.tahapLabel;
            tahapEl.className = (akt42Selesai || selesaiBelumLulusAkt42)
                ? 'badge bg-success-subtle text-success border border-success-subtle'
                : 'badge bg-primary-subtle text-primary border border-primary-subtle';
        }
        if (pillBadgeEl) {
            pillBadgeEl.textContent = (akt42Selesai || selesaiBelumLulusAkt42)
                ? `${totalLangkahAkt42}/${totalLangkahAkt42}`
                : `${langkahAktifAkt42}/${totalLangkahAkt42}`;
        }

        if (!wadahMatriks) return;

        let html = '<div class="d-inline-flex align-items-center gap-1">';
        html += '<div class="d-flex flex-column gap-1 py-2">';
        for (let r = 0; r < 3; r++) {
            html += `<div class="label-baris-mengambang">B<sub>${r + 1}</sub></div>`;
        }
        html += '</div>';

        html += '<div class="kurung-matriks-isian" style="gap:4px;padding:7px 10px;">';
        cfg.matriks.forEach((baris) => {
            html += '<div class="baris-acuan-mengambang">';
            baris.forEach((nilai, cIdx) => {
                const kontenSel = `<span class="sel-acuan-mengambang">${nilai}</span>`;
                if (cIdx === 3) {
                    html += `<div class="pemisah-aug-obe" style="padding-left:6px;margin-left:2px;">${kontenSel}</div>`;
                } else {
                    html += kontenSel;
                }
            });
            html += '</div>';
        });
        html += '</div></div>';

        wadahMatriks.innerHTML = html;
    }

    function cocokAngkaObe(inputVal, kunciVal) {
        return window.OBEduMath.cocokAngka(inputVal, kunciVal);
    }

    function pastikanMathObeSiap(feedbackId) {
        if (window.OBEduMath?.siap()) return true;

        const fb = document.getElementById(feedbackId);
        if (fb) {
            fb.className = 'small fw-semibold text-danger';
            fb.textContent = 'Komponen matematika belum tersedia. Muat ulang halaman sebelum melanjutkan.';
        }
        return false;
    }

    function cocokPersamaanObe(inputVal, kunciVal) {
        const bersihkan = (s) => String(s ?? '')
            .toLowerCase()
            .replace(/\s+/g, '')
            .replace(/_/g, '')
            .replace(/₁/g, '1')
            .replace(/₂/g, '2')
            .replace(/₃/g, '3')
            .replace(/₄/g, '4');

        const uParts = bersihkan(inputVal).split('=');
        const kParts = bersihkan(kunciVal).split('=');
        if (uParts.length !== 2 || kParts.length !== 2) return false;
        return uParts[0] === kParts[0] && cocokAngkaObe(uParts[1], kParts[1]);
    }

    function normalisasiNotasiObe(str) {
        return String(str ?? '')
            .toUpperCase()
            .replace(/\s+/g, '')
            .replace(/_/g, '')
            .replace(/₁/g, '1')
            .replace(/₂/g, '2')
            .replace(/₃/g, '3')
            .replace(/₄/g, '4')
            .replace(/↔|⇔|<=>/g, '<->')
            .replace(/←|⇐|<=/g, '<-')
            .replace(/R(\d)/g, 'B$1');
    }

    function cocokNotasiObe(inputVal, daftarKunci) {
        const userNorm = normalisasiNotasiObe(inputVal);
        if (!userNorm) return false;
        return daftarKunci.split('|').some(k => normalisasiNotasiObe(k) === userNorm);
    }

    /* ==================== BAGIAN 1: SOLUSI LANGSUNG 4.3 ==================== */
    function periksaSolusi43() {
        if (solusi43Selesai) return;
        if (!pastikanMathObeSiap('fb-solusi-43')) return;

        const inputs = document.querySelectorAll('.inp-solusi-43');
        if (!isianLengkap(inputs, 'fb-solusi-43')) return;
        percobaanSolusi43 += 1;
        const fb = document.getElementById('fb-solusi-43');
        let semuaBenar = true;

        inputs.forEach(inp => {
            if (inp.dataset.benar === 'true') return;

            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const valid = inp.dataset.tipe === 'persamaan'
                ? cocokPersamaanObe(inp.value, inp.dataset.kunci)
                : cocokAngkaObe(inp.value, inp.dataset.kunci);

            if (valid) {
                inp.classList.add('border-success', 'bg-success-subtle');
                inp.dataset.benar = 'true';
                inp.disabled = true;
            } else {
                semuaBenar = false;
                inp.classList.add('border-danger', 'bg-danger-subtle');
                if (percobaanSolusi43 >= 2) {
                    inp.value = inp.dataset.kunci;
                    inp.disabled = true;
                }
            }
        });

        if (semuaBenar) {
            solusi43Selesai = true;
            localStorage.setItem(keySolusi43, 'true');
            kunciTampilanSolusi43();
            perbaruiStatusTombolLanjut43();
        } else if (percobaanSolusi43 === 1) {
            fb.className = 'small fw-semibold ms-1 text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Silakan perbaiki (kesempatan ke-2).';
        } else {
            solusi43Selesai = true;
            localStorage.setItem(keySolusi43, 'true');
            kunciTampilanSolusi43();
            perbaruiStatusTombolLanjut43();
            fb.className = 'small fw-semibold ms-1 text-primary';
            fb.innerHTML = '<i class="bi bi-info-circle-fill me-1"></i>Kesempatan ke-2 selesai. Nilai pada kotak telah dilengkapi sesuai kunci jawaban.';
        }
    }

    function kunciTampilanSolusi43() {
        document.querySelectorAll('.inp-solusi-43').forEach(inp => {
            inp.value = inp.dataset.kunci;
            inp.disabled = true;
            inp.classList.remove('border-danger', 'bg-danger-subtle');
            inp.classList.add('border-success', 'bg-success-subtle');
        });
        document.getElementById('btn-cek-solusi-43')?.classList.add('d-none');
        document.getElementById('badge-solusi-43')?.classList.remove('d-none');
        const fb = document.getElementById('fb-solusi-43');
        if (fb && !fb.innerHTML) {
            fb.className = 'small fw-semibold ms-1 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Solusi sistem persamaan linear 4 variabel berhasil ditentukan secara langsung!';
        }
    }

    function pulihkanSolusi43() {
        if (localStorage.getItem(keySolusi43) === 'true') {
            solusi43Selesai = true;
            kunciTampilanSolusi43();
            perbaruiStatusTombolLanjut43();
        }
    }

    /* ==================== BAGIAN 2: AKTIVITAS 4.2 ==================== */
    function simpanDraftAkt42() {
        if (akt42Selesai) return;

        const dataMcq = {};
        const dataIsian = {};

        for (let s = 1; s <= totalLangkahAkt42; s++) {
            const radios = document.querySelectorAll(`input[name="akt42_mcq_${s}"]`);
            let terpilih = null;
            let radioDisabled = false;
            radios.forEach(r => {
                if (r.checked) terpilih = r.value;
                if (r.disabled) radioDisabled = true;
            });

            const fbEl = langkahMcqSajaAkt42.includes(s)
                ? document.getElementById(`akt42-fb-${s}`)
                : document.getElementById(`akt42-mcq-fb-${s}`);

            const boxIsian = document.getElementById(`akt42-isian-${s}`);

            dataMcq[s] = {
                terpilih: terpilih,
                disabled: radioDisabled,
                fbHtml: fbEl ? fbEl.innerHTML : '',
                fbClass: fbEl ? fbEl.className : '',
                isianTerbuka: boxIsian ? !boxIsian.classList.contains('d-none') : false
            };

            const inputs = document.querySelectorAll(`.inp-akt42-${s}`);
            if (inputs.length > 0) {
                const btnCek = document.getElementById(`btn-cek-akt42-${s}`);
                const fbIsianEl = document.getElementById(`akt42-fb-${s}`);
                dataIsian[s] = {
                    btnTersembunyi: btnCek ? btnCek.classList.contains('d-none') : false,
                    fbHtml: fbIsianEl ? fbIsianEl.innerHTML : '',
                    fbClass: fbIsianEl ? fbIsianEl.className : '',
                    fields: Array.from(inputs).map(inp => ({
                        value: inp.value,
                        benar: inp.dataset.benar || '',
                        disabled: inp.disabled
                    }))
                };
            }
        }

        const statusAkhir = document.getElementById('status-akhir-akt42');
        const payload = {
            langkahAktif: langkahAktifAkt42,
            percobaanMcq: percobaanMcqAkt42,
            skorMcq: skorMcqAkt42,
            percobaanIsian: percobaanIsianAkt42,
            selesaiBelumLulus: selesaiBelumLulusAkt42,
            nilaiBelumLulus: nilaiBelumLulusAkt42,
            statusAkhirHtml: statusAkhir ? statusAkhir.innerHTML : '',
            statusAkhirClass: statusAkhir ? statusAkhir.className : '',
            mcq: dataMcq,
            isian: dataIsian
        };

        try {
            localStorage.setItem(keyDraftAkt42, JSON.stringify(payload));
        } catch (e) {}
    }

    function pulihkanDraftAkt42() {
        const raw = localStorage.getItem(keyDraftAkt42);
        if (!raw) return false;

        try {
            const draft = JSON.parse(raw);
            if (!draft || typeof draft !== 'object') return false;

            langkahAktifAkt42 = Math.min(Math.max(Number(draft.langkahAktif) || 1, 1), totalLangkahAkt42);
            percobaanMcqAkt42 = draft.percobaanMcq || {};
            skorMcqAkt42 = draft.skorMcq || {};
            percobaanIsianAkt42 = draft.percobaanIsian || {};
            selesaiBelumLulusAkt42 = Boolean(draft.selesaiBelumLulus);
            nilaiBelumLulusAkt42 = draft.nilaiBelumLulus ?? null;

            document.getElementById('progres-akt-42').textContent = `Langkah ${langkahAktifAkt42} / ${totalLangkahAkt42}`;

            if (langkahAktifAkt42 >= 4) document.getElementById('akt42-fase-5')?.classList.remove('d-none');

            for (let s = 1; s <= langkahAktifAkt42; s++) {
                document.getElementById(`akt42-step-${s}`)?.classList.remove('d-none');
            }

            for (let s = 1; s <= totalLangkahAkt42; s++) {
                const m = draft.mcq?.[s];
                if (m) {
                    const radios = document.querySelectorAll(`input[name="akt42_mcq_${s}"]`);
                    radios.forEach(r => {
                        if (m.terpilih && r.value === m.terpilih) r.checked = true;
                        if (m.disabled) r.disabled = true;
                    });

                    const fbEl = langkahMcqSajaAkt42.includes(s)
                        ? document.getElementById(`akt42-fb-${s}`)
                        : document.getElementById(`akt42-mcq-fb-${s}`);
                    if (fbEl && m.fbHtml) {
                        fbEl.className = m.fbClass || fbEl.className;
                        fbEl.innerHTML = m.fbHtml;
                    }

                    if (m.isianTerbuka) {
                        document.getElementById(`akt42-isian-${s}`)?.classList.remove('d-none');
                    }
                }

                const dIsian = draft.isian?.[s];
                if (dIsian) {
                    if (dIsian.btnTersembunyi) {
                        document.getElementById(`btn-cek-akt42-${s}`)?.classList.add('d-none');
                    }
                    const fbIsianEl = document.getElementById(`akt42-fb-${s}`);
                    if (fbIsianEl && dIsian.fbHtml) {
                        fbIsianEl.className = dIsian.fbClass || fbIsianEl.className;
                        fbIsianEl.innerHTML = dIsian.fbHtml;
                    }

                    const inputs = document.querySelectorAll(`.inp-akt42-${s}`);
                    (dIsian.fields || []).forEach((f, idx) => {
                        const inp = inputs[idx];
                        if (!inp) return;
                        let nilaiPulih = f.value ?? '';
                        if (f.disabled && inp.dataset.tipe === 'notasi') {
                            nilaiPulih = nilaiPulih.replace(/\s*<-\s*/g, ' <- ');
                        }
                        inp.value = nilaiPulih;
                        inp.disabled = Boolean(f.disabled);
                        if (f.benar === 'true') {
                            inp.dataset.benar = 'true';
                            inp.classList.add('border-success', 'bg-success-subtle');
                        } else if (f.benar === 'false') {
                            inp.dataset.benar = 'false';
                            inp.classList.add('border-danger', 'bg-danger-subtle');
                        }
                    });
                }
            }

            const statusAkhir = document.getElementById('status-akhir-akt42');
            if (selesaiBelumLulusAkt42 && nilaiBelumLulusAkt42 !== null) {
                const badgeNilai = document.getElementById('badge-nilai-akt42');
                badgeNilai.textContent = `Nilai: ${nilaiBelumLulusAkt42} / 100`;
                badgeNilai.classList.remove('d-none');
                document.getElementById('btn-reset-akt42')?.classList.remove('d-none');

                if (statusAkhir && draft.statusAkhirHtml) {
                    statusAkhir.className = draft.statusAkhirClass || 'small fw-semibold text-danger';
                    statusAkhir.innerHTML = draft.statusAkhirHtml;
                }
            } else if (statusAkhir) {
                statusAkhir.className = 'small fw-semibold text-primary';
                statusAkhir.innerHTML = `<i class="bi bi-cloud-check-fill me-1"></i>Progres Aktivitas 4.2 dipulihkan otomatis (Langkah ${langkahAktifAkt42} / ${totalLangkahAkt42}).`;
            }

            const wadah = document.getElementById('wadah-fase-akt42');
            if (wadah && window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([wadah]);
            }

            perbaruiPanelMatriksAkt42();
            return true;
        } catch (e) {
            localStorage.removeItem(keyDraftAkt42);
            return false;
        }
    }

    function sisipkanSimbolAkt42(targetId, teks) {
        const el = document.getElementById(targetId);
        if (!el || el.disabled) return;
        const start = el.selectionStart ?? el.value.length;
        const end = el.selectionEnd ?? el.value.length;
        el.value = el.value.substring(0, start) + teks + el.value.substring(end);
        el.focus();
        el.selectionStart = el.selectionEnd = start + teks.length;
        simpanDraftAkt42();
    }

    function bukaLangkahBerikutnyaAkt42(langkahSekarang) {
        const next = langkahSekarang + 1;
        if (next > totalLangkahAkt42) {
            hitungSkorAkhirAkt42();
            return;
        }

        langkahAktifAkt42 = Math.max(langkahAktifAkt42, next);
        document.getElementById('progres-akt-42').textContent = `Langkah ${langkahAktifAkt42} / ${totalLangkahAkt42}`;
        perbaruiPanelMatriksAkt42();

        if (petaFaseLangkahAkt42[next]) {
            const faseEl = document.getElementById(petaFaseLangkahAkt42[next]);
            if (faseEl) faseEl.classList.remove('d-none');
        }

        const stepEl = document.getElementById('akt42-step-' + next);
        if (stepEl) {
            stepEl.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([stepEl]);
            }
            stepEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        simpanDraftAkt42();
    }

    function jawabMcqLangsungAkt42(step, pilihan, kunci, teksBenar) {
        percobaanMcqAkt42[step] = (percobaanMcqAkt42[step] || 0) + 1;
        const radios = document.querySelectorAll(`input[name="akt42_mcq_${step}"]`);
        const fb = document.getElementById(`akt42-fb-${step}`);

        if (pilihan === kunci) {
            skorMcqAkt42[step] = 1;
            radios.forEach(r => r.disabled = true);
            fb.className = 'small fw-semibold mt-2 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Jawaban benar! Melanjutkan ke pertanyaan berikutnya...';
            bukaLangkahBerikutnyaAkt42(step);
        } else if (percobaanMcqAkt42[step] === 1) {
            fb.className = 'small fw-semibold mt-2 text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Kurang tepat. Perhatikan kembali posisi elemen tersebut (kesempatan 1 kali lagi).';
            simpanDraftAkt42();
        } else {
            skorMcqAkt42[step] = 0;
            radios.forEach(r => {
                if (r.value === kunci) r.checked = true;
                r.disabled = true;
            });
            fb.className = 'small fw-semibold mt-2 text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan habis. Jawaban yang benar adalah <strong>${kunci}. ${teksBenar}</strong>`;
            bukaLangkahBerikutnyaAkt42(step);
        }
    }

    function bukaIsianSetelahMcqAkt42(step, pilihan, kunci, teksBenar) {
        percobaanMcqAkt42[step] = (percobaanMcqAkt42[step] || 0) + 1;
        const radios = document.querySelectorAll(`input[name="akt42_mcq_${step}"]`);
        const fb = document.getElementById(`akt42-mcq-fb-${step}`);

        if (pilihan === kunci) {
            skorMcqAkt42[step] = 1;
            radios.forEach(r => r.disabled = true);
            fb.className = 'small fw-semibold mb-2 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Benar! Silakan lengkapi langkah operasinya di bawah ini.';
            tampilkanBoxIsianAkt42(step);
            simpanDraftAkt42();
        } else if (percobaanMcqAkt42[step] === 1) {
            fb.className = 'small fw-semibold mb-2 text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Kurang tepat. Perhatikan kembali elemen pada posisi baris dan kolom tersebut (kesempatan 1 kali lagi).';
            simpanDraftAkt42();
        } else {
            skorMcqAkt42[step] = 0;
            radios.forEach(r => {
                if (r.value === kunci) r.checked = true;
                r.disabled = true;
            });
            fb.className = 'small fw-semibold mb-2 text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan habis. Jawaban yang benar adalah <strong>${kunci}. ${teksBenar}</strong>. Silakan lengkapi langkah operasinya di bawah ini.`;
            tampilkanBoxIsianAkt42(step);
            simpanDraftAkt42();
        }
    }

    function tampilkanBoxIsianAkt42(step) {
        const boxIsian = document.getElementById(`akt42-isian-${step}`);
        if (boxIsian) {
            boxIsian.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([boxIsian]);
            }
        }
    }

    function periksaLangkahAkt42(step) {
        // Jangan kurangi kesempatan menjawab jika Math.js belum tersedia.
        if (!pastikanMathObeSiap(`akt42-fb-${step}`)) return;

        const inputs = document.querySelectorAll(`.inp-akt42-${step}`);
        if (!isianLengkap(inputs, `akt42-fb-${step}`)) return;

        percobaanIsianAkt42[step] = (percobaanIsianAkt42[step] || 0) + 1;
        const usaha = percobaanIsianAkt42[step];
        const fb = document.getElementById(`akt42-fb-${step}`);
        const btnCek = document.getElementById(`btn-cek-akt42-${step}`);
        let semuaBenar = true;
        let daftarKoreksi = [];

        inputs.forEach(inp => {
            if (inp.dataset.benar === 'true') return;

            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const valid = inp.dataset.tipe === 'notasi'
                ? cocokNotasiObe(inp.value, inp.dataset.kunci)
                : cocokAngkaObe(inp.value, inp.dataset.kunci);

            let jawabanUtama = inp.dataset.kunci.split('|')[0];
            if (inp.dataset.tipe === 'notasi') {
                jawabanUtama = jawabanUtama.replace(/\s*<-\s*/g, ' <- ');
            }

            if (valid) {
                inp.classList.add('border-success', 'bg-success-subtle');
                inp.dataset.benar = 'true';
                inp.disabled = true;
            } else {
                semuaBenar = false;
                inp.classList.add('border-danger', 'bg-danger-subtle');
                inp.dataset.benar = 'false';
                daftarKoreksi.push(`${inp.dataset.label}: <strong>${jawabanUtama}</strong>`);

                if (usaha >= 2) {
                    inp.value = jawabanUtama;
                    inp.disabled = true;
                }
            }
        });

        if (semuaBenar) {
            if (btnCek) btnCek.classList.add('d-none');
            fb.className = 'small fw-semibold text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Semua isian benar! Langkah berikutnya telah dibuka.';
            bukaLangkahBerikutnyaAkt42(step);
        } else if (usaha === 1) {
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Silakan perbaiki kotak merah tersebut (kesempatan ke-2).';
            simpanDraftAkt42();
        } else {
            if (btnCek) btnCek.classList.add('d-none');
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan ke-2 selesai. Jawaban yang benar adalah: ${daftarKoreksi.slice(0, 6).join(', ')}${daftarKoreksi.length > 6 ? ', ...' : ''} (nilai pada kotak telah disesuaikan agar Anda dapat melanjutkan ke tahap berikutnya).`;
            bukaLangkahBerikutnyaAkt42(step);
        }
    }

    function hitungSkorAkhirAkt42() {
        document.getElementById('progres-akt-42').textContent = `Langkah ${totalLangkahAkt42} / ${totalLangkahAkt42}`;

        let totalButir = totalLangkahAkt42;
        let poinBenar = 0;

        for (let s = 1; s <= totalLangkahAkt42; s++) {
            poinBenar += (skorMcqAkt42[s] || 0);
        }

        for (let s = 1; s <= totalLangkahAkt42; s++) {
            document.querySelectorAll(`.inp-akt42-${s}`).forEach(inp => {
                totalButir++;
                if (inp.dataset.benar === 'true') {
                    poinBenar++;
                }
            });
        }

        const nilai = Math.round((poinBenar / totalButir) * 100);
        const badgeNilai = document.getElementById('badge-nilai-akt42');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        const statusAkhir = document.getElementById('status-akhir-akt42');

        if (nilai >= 70) {
            akt42Selesai = true;
            localStorage.setItem(keyAkt42, JSON.stringify({
                selesai: true,
                nilai: nilai
            }));
            localStorage.removeItem(keyDraftAkt42);
            kunciSelesaiAkt42(nilai);
            perbaruiStatusTombolLanjut43();
        } else {
            selesaiBelumLulusAkt42 = true;
            nilaiBelumLulusAkt42 = nilai;
            document.getElementById('btn-reset-akt42').classList.remove('d-none');
            perbaruiPanelMatriksAkt42();
            statusAkhir.className = 'small fw-semibold text-danger';
            statusAkhir.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda <strong>${nilai} / 100</strong> (belum mencapai batas minimal 70). Silakan tekan <strong>Ulangi Aktivitas 4.2 dari Awal</strong> untuk mencoba kembali.`;
            simpanDraftAkt42();
        }
    }

    function kunciSelesaiAkt42(nilai) {
        document.getElementById('progres-akt-42').textContent = `Langkah ${totalLangkahAkt42} / ${totalLangkahAkt42}`;
        const badgeNilai = document.getElementById('badge-nilai-akt42');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-akt-42').classList.remove('d-none');
        document.getElementById('btn-reset-akt42').classList.add('d-none');
        document.querySelectorAll('.bilah-simbol-obe').forEach(el => el.classList.add('d-none'));
        perbaruiPanelMatriksAkt42();

        const kotakKunci = document.getElementById('kunci-aktivitas-42');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const statusAkhir = document.getElementById('status-akhir-akt42');
        statusAkhir.className = 'small fw-semibold text-success';
        statusAkhir.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 4.2 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>!`;
    }

    function perbaruiStatusTombolLanjut43() {
        const btnLanjut = document.getElementById('btn-selesai-subbab43');
        if (!btnLanjut) return;

        if (solusi43Selesai && akt42Selesai) {
            btnLanjut.disabled = false;
            btnLanjut.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btnLanjut.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btnLanjut.disabled = true;
            btnLanjut.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btnLanjut.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas 4.2 (Nilai ≥ 70) untuk Lanjut';
        }
    }

    function ulangSemuaAkt42() {
        localStorage.removeItem(keyAkt42);
        localStorage.removeItem(keyDraftAkt42);
        location.reload();
    }

    function pulihkanAkt42() {
        const raw = localStorage.getItem(keyAkt42);
        if (raw) {
            try {
                const data = raw === 'true' ? { selesai: true, nilai: 100 } : JSON.parse(raw);
                if (data && data.selesai) {
                    akt42Selesai = true;
                    document.getElementById('akt42-fase-5')?.classList.remove('d-none');
                    for (let s = 1; s <= totalLangkahAkt42; s++) {
                        document.getElementById(`akt42-step-${s}`)?.classList.remove('d-none');
                        document.getElementById(`akt42-isian-${s}`)?.classList.remove('d-none');
                        document.getElementById(`btn-cek-akt42-${s}`)?.classList.add('d-none');
                        const kunciRadio = kunciMcqAkt42[s];
                        document.querySelectorAll(`input[name="akt42_mcq_${s}"]`).forEach(r => {
                            if (kunciRadio && r.value === kunciRadio) r.checked = true;
                            r.disabled = true;
                        });
                        document.querySelectorAll(`.inp-akt42-${s}`).forEach(inp => {
                            let kunciUtama = inp.dataset.kunci.split('|')[0];
                            if (inp.dataset.tipe === 'notasi') {
                                kunciUtama = kunciUtama.replace(/\s*<-\s*/g, ' <- ');
                            }
                            inp.value = kunciUtama;
                            inp.disabled = true;
                            inp.classList.add('border-success', 'bg-success-subtle');
                        });
                    }
                    kunciSelesaiAkt42(data.nilai ?? 100);
                    perbaruiStatusTombolLanjut43();
                    return;
                }
            } catch (e) {
                localStorage.removeItem(keyAkt42);
            }
        }

        if (!pulihkanDraftAkt42()) {
            perbaruiPanelMatriksAkt42();
        }
    }
</script>
@endpush