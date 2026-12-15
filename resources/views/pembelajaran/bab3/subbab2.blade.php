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

        /* Panel Mengambang Matriks Acuan (adaptasi tata letak Navigasi Soal) */
        .panel-matriks-mengambang {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 336px;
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
            width: 42px;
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
        .input-sel-obe:focus {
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
                Halaman 1 dari 1
            </span>
        </div>

        <div class="p-4 p-md-5">
            <div class="segmen-materi" data-halaman="1">
                <div class="box-aktivitas-modul" id="box-latihan-32">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Penerapan OBE Secara Bertahap</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="progres-lat-32" class="badge bg-dark text-white">Langkah 1 / 10</span>
                            <span id="badge-lat-32" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Mari terapkan Operasi Baris Elementer untuk mengubah matriks menjadi bentuk eselon baris dari Sistem Persamaan Linear 4 variabel \((x_1, x_2, x_3, x_4)\) berikut, yang direpresentasikan ke dalam bentuk matriks yang diperbesar:
                        </p>

                        <div class="kotak-matriks d-flex flex-wrap justify-content-center align-items-center gap-4 mb-4 overflow-auto">
                            <div>
                                $$\begin{aligned}
                                x_1 + x_2 + 2x_3 - x_4 &= 5 \\
                                -x_1 + 2x_2 + x_3 + x_4 &= 10 \\
                                2x_1 + x_2 + 2x_3 + 3x_4 &= 12 \\
                                x_1 + x_2 + x_3 + x_4 &= 7
                                \end{aligned}$$
                            </div>
                            <span class="fs-4 fw-bold text-primary">\(\longrightarrow\)</span>
                            <div>
                                $$\left[\begin{array}{cccc|c}
                                1 & 1 & 2 & -1 & 5 \\
                                -1 & 2 & 1 & 1 & 10 \\
                                2 & 1 & 2 & 3 & 12 \\
                                1 & 1 & 1 & 1 & 7
                                \end{array}\right]$$
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-4" id="wadah-fase-lat32">
                            {{-- ===========================================================
                                 FASE 1: EVALUASI KOLOM KE-1
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss" id="lat32-fase-1">
                                <h6 class="fw-bold text-primary mb-1">Fase 1: Evaluasi Kolom ke-1</h6>
                                <p class="small text-muted mb-3">Jawab setiap langkah secara berurutan. Lengkapi seluruh isian pada langkah yang sedang dikerjakan sebelum menekan Periksa. Tersedia dua kesempatan untuk setiap pertanyaan atau pemeriksaan isian. Jika isian masih salah pada kesempatan kedua, sistem menampilkan jawaban yang benar agar Anda dapat melanjutkan.</p>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 1: Fase 1 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="lat32-step-1">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen utama pada baris ke-1 kolom ke-1 bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_1" value="a" onchange="jawabMcqLangsungLat32(1, 'a', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_1" value="b" onchange="jawabMcqLangsungLat32(1, 'b', 'a', 'Ya, karena elemen tersebut sudah bernilai 1 utama.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-fb-1" class="small fw-semibold mt-2"></div>
                                    </div>

                                    {{-- LANGKAH 2: Fase 1 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-2">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-2): Apakah elemen di bawah \(1\) utama pada baris ke-2 kolom ke-1 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_2" value="a" onchange="bukaIsianSetelahMcqLat32(2, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_2" value="b" onchange="bukaIsianSetelahMcqLat32(2, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-2" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-2" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengenolkan elemen pada baris-2 kolom-1, diketahui \(b_{21} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="-1" data-label="b21" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-2 yaitu \(B_2 \leftarrow kB_1 + B_2\)</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="1" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-2" class="input-sel-obe inp-lat32-2" data-tipe="notasi" data-kunci="B2 <- 1B1 + B2|B2 <- B1 + B2|B2<-1B1+B2|B2<-B1+B2|B2<-B2+B1|B2<-B2+1B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-2', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-2', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span>\(B_1 + B_2\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></span>
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">10</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([1, 1, 2, -1, 5] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">10</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 3, 3, 0, 15] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-2:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @foreach ([0, 3, 3, 0, 15] as $idx => $v)
                                                            <div class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">3</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">12</span></div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">7</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-2" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(2)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-2" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 3: Fase 1 - Pertanyaan 3 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-3">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 3 (Evaluasi Baris-3): Apakah elemen di bawah \(1\) utama pada baris ke-3 kolom ke-1 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_3" value="a" onchange="bukaIsianSetelahMcqLat32(3, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_3" value="b" onchange="bukaIsianSetelahMcqLat32(3, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-3" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-3" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengenolkan elemen pada baris-3 kolom-1, diketahui \(b_{31} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="2" data-label="b31" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-3 yaitu \(B_3 \leftarrow kB_1 + B_3\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="-2" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-3" class="input-sel-obe inp-lat32-3" data-tipe="notasi" data-kunci="B3 <- -2B1 + B3|B3<--2B1+B3|B3<-B3-2B1|B3<-B3+(-2)B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-3', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-3', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="-2" data-label="k" placeholder="...">
                                                    <span>\(B_1 + B_3\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="-2" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></span>
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">3</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">12</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([-2, -2, -4, 2, -10] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">3</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">12</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, -1, -2, 5, 2] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-3:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @foreach ([0, 3, 3, 0, 15] as $idx => $v)
                                                            <div class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        @foreach ([0, -1, -2, 5, 2] as $idx => $v)
                                                            <div class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">7</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-3" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(3)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-3" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 4: Fase 1 - Pertanyaan 4 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-4">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 4 (Evaluasi Baris-4): Apakah elemen di bawah \(1\) utama pada baris ke-4 kolom ke-1 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_4" value="a" onchange="bukaIsianSetelahMcqLat32(4, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_4" value="b" onchange="bukaIsianSetelahMcqLat32(4, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-4" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-4" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengenolkan elemen pada baris-4 kolom-1, diketahui \(b_{41} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="1" data-label="b41" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-4 yaitu \(B_4 \leftarrow kB_1 + B_4\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="-1" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-4" class="input-sel-obe inp-lat32-4" data-tipe="notasi" data-kunci="B4 <- -1B1 + B4|B4 <- -B1 + B4|B4<--1B1+B4|B4<--B1+B4|B4<-B4-B1|B4<-B4-1B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-4', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-4', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="-1" data-label="k" placeholder="...">
                                                    <span>\(B_1 + B_4\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="-1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></span>
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">7</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([-1, -1, -2, 1, -5] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">7</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 0, -1, 2, 2] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="B4 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-1 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilFase1 = [[0, 3, 3, 0, 15], [0, -1, -2, 5, 2], [0, 0, -1, 2, 2]];
                                                    @endphp
                                                    @foreach ($hasilFase1 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-4" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(4)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-4" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 2: EVALUASI KOLOM KE-2
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="lat32-fase-2">
                                <h6 class="fw-bold text-primary mb-3">Fase 2: Evaluasi Kolom ke-2</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 5: Fase 2 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="lat32-step-5">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pembuka pada baris ke-2 kolom ke-2 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_5" value="a" onchange="bukaIsianSetelahMcqLat32(5, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_5" value="b" onchange="bukaIsianSetelahMcqLat32(5, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-5" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-5" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengubah elemen pada baris-2 kolom-2, diketahui \(b_{22} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="3" data-label="b22" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-2 yaitu \(B_2 \leftarrow kB_2\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="1/3" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-5" class="input-sel-obe inp-lat32-5" data-tipe="notasi" data-kunci="B2 <- 1/3B2|B2<-1/3B2|B2<-(1/3)B2" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-5', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-5', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="1/3" data-label="k" placeholder="...">
                                                    <span>\(B_2\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="1/3" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">3</span><span class="sel-tetap-obe">3</span><span class="sel-tetap-obe">0</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">15</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 1, 1, 0, 5] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-2:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilF2P1 = [[0, 1, 1, 0, 5], [0, -1, -2, 5, 2], [0, 0, -1, 2, 2]];
                                                    @endphp
                                                    @foreach ($hasilF2P1 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-5" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(5)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-5" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 6: Fase 2 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-6">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-3): Apakah elemen di bawah \(1\) utama pada baris ke-3 kolom ke-2 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_6" value="a" onchange="bukaIsianSetelahMcqLat32(6, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_6" value="b" onchange="bukaIsianSetelahMcqLat32(6, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-6" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-6" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengenolkan elemen pada baris-3 kolom-2, diketahui \(b_{32} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="-1" data-label="b32" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-3 yaitu \(B_3 \leftarrow kB_2 + B_3\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="1" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-6" class="input-sel-obe inp-lat32-6" data-tipe="notasi" data-kunci="B3 <- 1B2 + B3|B3 <- B2 + B3|B3<-1B2+B3|B3<-B2+B3|B3<-B3+B2|B3<-B3+1B2" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-6', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-6', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span>\(B_2 + B_3\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">0</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></span>
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">5</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 1, 1, 0, 5] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">5</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 0, -1, 5, 7] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-3:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilF2P2 = [[0, 1, 1, 0, 5], [0, 0, -1, 5, 7], [0, 0, -1, 2, 2]];
                                                    @endphp
                                                    @foreach ($hasilF2P2 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-6" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(6)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-6" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 7: Fase 2 - Pertanyaan 3 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-7">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 3 (Evaluasi Baris-4): Apakah elemen di bawah \(1\) utama pada Baris ke-4 Kolom ke-2 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_7" value="a" onchange="jawabMcqLangsungLat32(7, 'a', 'a', 'Ya, karena elemen tersebut sudah bernilai 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_7" value="b" onchange="jawabMcqLangsungLat32(7, 'b', 'a', 'Ya, karena elemen tersebut sudah bernilai 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-fb-7" class="small fw-semibold mt-2"></div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 3: EVALUASI KOLOM KE-3
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="lat32-fase-3">
                                <h6 class="fw-bold text-primary mb-3">Fase 3: Evaluasi Kolom ke-3</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 8: Fase 3 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="lat32-step-8">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pada baris ke-3 kolom ke-3 sudah bernilai \(1\) utama?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_8" value="a" onchange="bukaIsianSetelahMcqLat32(8, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_8" value="b" onchange="bukaIsianSetelahMcqLat32(8, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-8" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-8" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengubah elemen pada baris-3 kolom-3, diketahui \(b_{33} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="-1" data-label="b33" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-3 yaitu \(B_3 \leftarrow kB_3\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="-1" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-8" class="input-sel-obe inp-lat32-8" data-tipe="notasi" data-kunci="B3 <- -1B3|B3 <- -B3|B3<--1B3|B3<--B3" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-8', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-8', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="-1" data-label="k" placeholder="...">
                                                    <span>\(B_3\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="-1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">5</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">7</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 0, 1, -5, -7] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-3:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilF3P1 = [[0, 1, 1, 0, 5], [0, 0, 1, -5, -7], [0, 0, -1, 2, 2]];
                                                    @endphp
                                                    @foreach ($hasilF3P1 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-8" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-8" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(8)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-8" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- LANGKAH 9: Fase 3 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="lat32-step-9">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-4): Apakah elemen di bawah \(1\) utama pada Baris ke-4 Kolom ke-3 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_9" value="a" onchange="bukaIsianSetelahMcqLat32(9, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_9" value="b" onchange="bukaIsianSetelahMcqLat32(9, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-9" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-9" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengenolkan elemen pada baris-4 kolom-3, diketahui \(b_{43} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="-1" data-label="b43" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-4 yaitu \(B_4 \leftarrow kB_3 + B_4\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="1" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-9" class="input-sel-obe inp-lat32-9" data-tipe="notasi" data-kunci="B4 <- 1B3 + B4|B4 <- B3 + B4|B4<-1B3+B4|B4<-B3+B4|B4<-B4+B3|B4<-B4+1B3" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-9', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-9', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span>\(B_3 + B_4\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="1" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">-5</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-7</span></span>
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">2</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 0, 1, -5, -7] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B3 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-1</span><span class="sel-tetap-obe">2</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach ([0, 0, 0, -3, -5] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="{{ $v }}" data-label="B4 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-3 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilF3P2 = [[0, 1, 1, 0, 5], [0, 0, 1, -5, -7], [0, 0, 0, -3, -5]];
                                                    @endphp
                                                    @foreach ($hasilF3P2 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-9" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-9" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(9)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-9" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 4: EVALUASI KOLOM KE-4
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="lat32-fase-4">
                                <h6 class="fw-bold text-primary mb-3">Fase 4: Evaluasi Kolom ke-4</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- LANGKAH 10: Fase 4 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="lat32-step-10">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pada baris-4 kolom-4 sudah bernilai \(1\) utama?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_10" value="a" onchange="bukaIsianSetelahMcqLat32(10, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="lat32_mcq_10" value="b" onchange="bukaIsianSetelahMcqLat32(10, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1.')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="lat32-mcq-fb-10" class="small fw-semibold mb-2"></div>

                                        <div id="lat32-isian-10" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                                                <span>Mengubah elemen pada baris-4 kolom-4, diketahui \(b_{44} =\)</span>
                                                <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="-3" data-label="b44" placeholder="...">
                                            </div>
                                            <div class="mb-2">Diketahui notasi operasinya untuk baris ke-4 yaitu \(B_4 \leftarrow kB_4\).</div>
                                            <ul class="d-flex flex-column gap-2 mb-3">
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Berapa angka pengali (\(k\)) yang dibutuhkan?</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="-1/3" data-label="pengali k" placeholder="...">
                                                </li>
                                                <li class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>Maka notasi operasinya adalah</span>
                                                    <input type="text" id="lat32-notasi-10" class="input-sel-obe inp-lat32-10" data-tipe="notasi" data-kunci="B4 <- -1/3B4|B4<--1/3B4|B4<-(-1/3)B4" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                    <span class="bilah-simbol-obe">
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-10', ' <- ')"><code><-</code></button>
                                                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('lat32-notasi-10', '/')"><code>/</code></button>
                                                    </span>
                                                </li>
                                            </ul>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="-1/3" data-label="k" placeholder="...">
                                                    <span>\(B_4\)</span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="-1/3" data-label="k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">0</span><span class="sel-tetap-obe">-3</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-5</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_4 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '0', '1', '5/3'] as $idx => $v)
                                                            <span class="{{ $idx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="{{ $v }}" data-label="B4 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-4 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                                    </div>
                                                    @php
                                                        $hasilF4 = [['0', '1', '1', '0', '5'], ['0', '0', '1', '-5', '-7'], ['0', '0', '0', '1', '5/3']];
                                                    @endphp
                                                    @foreach ($hasilF4 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 4 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-lat32-10" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+2 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-lat32-10" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahLat32(10)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="lat32-fb-10" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <span id="status-akhir-lat32" class="small fw-semibold text-muted">
                                Selesaikan seluruh tahapan Fase 1 hingga Fase 4 di atas (progres tersimpan otomatis).
                            </span>
                            <button type="button" id="btn-reset-lat32" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold px-3" onclick="ulangSemuaLat32()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulangi Latihan dari Awal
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
                    <button type="submit" id="btn-selesai-subbab32" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Seluruh Fase Latihan untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===========================================================
         PANEL MENGAMBANG MATRIKS ACUAN (TAMPILAN TERBUKA / EXPANDED)
         =========================================================== --}}
    <div id="panel-matriks-lat32" class="panel-matriks-mengambang">
        <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light"
             style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
            <div class="d-flex align-items-center gap-2">
                <span class="fw-bold small text-dark">
                    <i class="bi bi-grid-3x3 text-primary me-1"></i>Matriks Acuan
                </span>
                <span id="float-lat32-tahap-badge" class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    Fase 1 • P1
                </span>
            </div>
            <button type="button"
                    onclick="aturMinimizeMatriksLat32(true)"
                    class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-2"
                    title="Perkecil panel matriks acuan">
                <i class="bi bi-dash-lg"></i>
            </button>
        </div>

        <div class="p-3">
            <div class="text-center overflow-auto mb-2">
                <div id="wadah-render-matriks-lat32" class="d-inline-block"></div>
            </div>

            <div class="d-flex justify-content-between align-items-center pt-2 border-top small gap-2">
                <span id="float-lat32-status-matriks" class="text-muted text-truncate" style="font-size: 0.72rem;" title="Matriks Awal">
                    Matriks Awal
                </span>
                <button type="button"
                        onclick="gulirKeLangkahAktifLat32()"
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
            id="tombol-buka-matriks-lat32"
            onclick="aturMinimizeMatriksLat32(false)"
            class="btn btn-primary rounded-pill px-3 py-2 fw-semibold tombol-buka-matriks d-none">
        <i class="bi bi-grid-3x3 me-1"></i>Matriks Acuan
        <span id="badge-pill-lat32" class="badge bg-white text-primary ms-1">1/10</span>
    </button>
@endsection

@push('scripts')
<script>
    const keyLat32 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_32';
    const keyDraftLat32 = 'obe_draft_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_32';
    const KUNCI_MINIMIZE_MATRIKS_LAT32 = 'obe_matriks_acuan_minimized_s{{ $subbab->id }}_32';
    const totalLangkahLat32 = 10;
    let lat32Selesai = false;
    let langkahAktifLat32 = 1;

    const petaFaseLangkahLat32 = {
        5: 'lat32-fase-2',
        8: 'lat32-fase-3',
        10: 'lat32-fase-4'
    };

    const kunciMcqLat32 = {
        1: 'a', 2: 'b', 3: 'b', 4: 'b', 5: 'b',
        6: 'b', 7: 'a', 8: 'b', 9: 'b', 10: 'b'
    };

    const dataMatriksAcuanLat32 = {
        1: {
            statusMatriks: 'Matriks Awal',
            tahapLabel: 'Fase 1 • P1',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['-1', '2', '1', '1', '10'],
                ['2', '1', '2', '3', '12'],
                ['1', '1', '1', '1', '7']
            ]
        },
        2: {
            statusMatriks: 'Matriks Awal (b₁₁ = 1)',
            tahapLabel: 'Fase 1 • P2',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['-1', '2', '1', '1', '10'],
                ['2', '1', '2', '3', '12'],
                ['1', '1', '1', '1', '7']
            ]
        },
        3: {
            statusMatriks: 'Setelah B₂ ← B₁ + B₂',
            tahapLabel: 'Fase 1 • P3',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '3', '3', '0', '15'],
                ['2', '1', '2', '3', '12'],
                ['1', '1', '1', '1', '7']
            ]
        },
        4: {
            statusMatriks: 'Setelah B₃ ← -2B₁ + B₃',
            tahapLabel: 'Fase 1 • P4',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '3', '3', '0', '15'],
                ['0', '-1', '-2', '5', '2'],
                ['1', '1', '1', '1', '7']
            ]
        },
        5: {
            statusMatriks: 'Setelah Fase 1 (B₄ ← -B₁ + B₄)',
            tahapLabel: 'Fase 2 • P1',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '3', '3', '0', '15'],
                ['0', '-1', '-2', '5', '2'],
                ['0', '0', '-1', '2', '2']
            ]
        },
        6: {
            statusMatriks: 'Setelah B₂ ← 1/3 B₂',
            tahapLabel: 'Fase 2 • P2',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '-1', '-2', '5', '2'],
                ['0', '0', '-1', '2', '2']
            ]
        },
        7: {
            statusMatriks: 'Setelah B₃ ← B₂ + B₃',
            tahapLabel: 'Fase 2 • P3',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '0', '-1', '5', '7'],
                ['0', '0', '-1', '2', '2']
            ]
        },
        8: {
            statusMatriks: 'Setelah Fase 2 Selesai',
            tahapLabel: 'Fase 3 • P1',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '0', '-1', '5', '7'],
                ['0', '0', '-1', '2', '2']
            ]
        },
        9: {
            statusMatriks: 'Setelah B₃ ← -B₃',
            tahapLabel: 'Fase 3 • P2',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '0', '1', '-5', '-7'],
                ['0', '0', '-1', '2', '2']
            ]
        },
        10: {
            statusMatriks: 'Setelah Fase 3 (B₄ ← B₃ + B₄)',
            tahapLabel: 'Fase 4 • P1',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '0', '1', '-5', '-7'],
                ['0', '0', '0', '-3', '-5']
            ]
        },
        selesai: {
            statusMatriks: 'Bentuk Eselon Baris',
            tahapLabel: 'Selesai',
            matriks: [
                ['1', '1', '2', '-1', '5'],
                ['0', '1', '1', '0', '5'],
                ['0', '0', '1', '-5', '-7'],
                ['0', '0', '0', '1', '5/3']
            ]
        }
    };

    let percobaanMcqLat32 = {};
    let percobaanIsianLat32 = {};

    document.addEventListener('DOMContentLoaded', function () {
        const tersimpanMinimize = sessionStorage.getItem(KUNCI_MINIMIZE_MATRIKS_LAT32) === '1';
        aturMinimizeMatriksLat32(tersimpanMinimize);
        pulihkanLat32();

        const wadah = document.getElementById('wadah-fase-lat32');
        if (wadah) {
            wadah.addEventListener('input', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftLat32();
                }
            });
            wadah.addEventListener('change', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftLat32();
                }
            });
        }
    });

    function aturMinimizeMatriksLat32(minimize) {
        const panel = document.getElementById('panel-matriks-lat32');
        const tombolBuka = document.getElementById('tombol-buka-matriks-lat32');
        if (!panel || !tombolBuka) return;

        panel.classList.toggle('d-none', minimize);
        tombolBuka.classList.toggle('d-none', !minimize);
        sessionStorage.setItem(KUNCI_MINIMIZE_MATRIKS_LAT32, minimize ? '1' : '0');
    }

    function gulirKeLangkahAktifLat32() {
        const targetId = lat32Selesai ? 'lat32-step-10' : `lat32-step-${langkahAktifLat32}`;
        const kartuTujuan = document.getElementById(targetId);
        if (!kartuTujuan) return;

        kartuTujuan.scrollIntoView({ behavior: 'smooth', block: 'start' });
        kartuTujuan.classList.add('sorot-langkah-aktif');
        setTimeout(() => {
            kartuTujuan.classList.remove('sorot-langkah-aktif');
        }, 1600);
    }

    function perbaruiPanelMatriksLat32() {
        const kunciState = lat32Selesai ? 'selesai' : langkahAktifLat32;
        const cfg = dataMatriksAcuanLat32[kunciState] || dataMatriksAcuanLat32[1];

        const statusEl = document.getElementById('float-lat32-status-matriks');
        const tahapEl = document.getElementById('float-lat32-tahap-badge');
        const pillBadgeEl = document.getElementById('badge-pill-lat32');
        const wadahMatriks = document.getElementById('wadah-render-matriks-lat32');

        if (statusEl) {
            statusEl.textContent = cfg.statusMatriks;
            statusEl.title = cfg.statusMatriks;
            statusEl.className = lat32Selesai
                ? 'text-success fw-semibold text-truncate'
                : 'text-muted text-truncate';
        }
        if (tahapEl) {
            tahapEl.textContent = cfg.tahapLabel;
            tahapEl.className = lat32Selesai
                ? 'badge bg-success-subtle text-success border border-success-subtle'
                : 'badge bg-primary-subtle text-primary border border-primary-subtle';
        }
        if (pillBadgeEl) {
            pillBadgeEl.textContent = lat32Selesai
                ? `${totalLangkahLat32}/${totalLangkahLat32}`
                : `${langkahAktifLat32}/${totalLangkahLat32}`;
        }

        if (!wadahMatriks) return;

        let html = '<div class="d-inline-flex align-items-center gap-1">';
        html += '<div class="d-flex flex-column gap-1 py-2">';
        for (let r = 0; r < 4; r++) {
            html += `<div class="label-baris-mengambang">B<sub>${r + 1}</sub></div>`;
        }
        html += '</div>';

        html += '<div class="kurung-matriks-isian" style="gap:4px;padding:7px 10px;">';
        cfg.matriks.forEach((baris) => {
            html += '<div class="baris-acuan-mengambang">';
            baris.forEach((nilai, cIdx) => {
                const kontenSel = `<span class="sel-acuan-mengambang">${nilai}</span>`;
                if (cIdx === 4) {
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

    function simpanDraftLat32() {
        if (lat32Selesai) return;

        const dataMcq = {};
        const dataIsian = {};

        for (let s = 1; s <= totalLangkahLat32; s++) {
            const radios = document.querySelectorAll(`input[name="lat32_mcq_${s}"]`);
            let terpilih = null;
            let radioDisabled = false;
            radios.forEach(r => {
                if (r.checked) terpilih = r.value;
                if (r.disabled) radioDisabled = true;
            });

            const fbEl = (s === 1 || s === 7)
                ? document.getElementById(`lat32-fb-${s}`)
                : document.getElementById(`lat32-mcq-fb-${s}`);

            const boxIsian = document.getElementById(`lat32-isian-${s}`);

            dataMcq[s] = {
                terpilih: terpilih,
                disabled: radioDisabled,
                fbHtml: fbEl ? fbEl.innerHTML : '',
                fbClass: fbEl ? fbEl.className : '',
                isianTerbuka: boxIsian ? !boxIsian.classList.contains('d-none') : false
            };

            const inputs = document.querySelectorAll(`.inp-lat32-${s}`);
            if (inputs.length > 0) {
                const btnCek = document.getElementById(`btn-cek-lat32-${s}`);
                const fbIsianEl = document.getElementById(`lat32-fb-${s}`);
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

        const payload = {
            langkahAktif: langkahAktifLat32,
            percobaanMcq: percobaanMcqLat32,
            percobaanIsian: percobaanIsianLat32,
            mcq: dataMcq,
            isian: dataIsian
        };

        try {
            localStorage.setItem(keyDraftLat32, JSON.stringify(payload));
        } catch (e) {
            // Abaikan jika penyimpanan lokal penuh
        }
    }

    function pulihkanDraftLat32() {
        const raw = localStorage.getItem(keyDraftLat32);
        if (!raw) return false;

        try {
            const draft = JSON.parse(raw);
            if (!draft || typeof draft !== 'object') return false;

            langkahAktifLat32 = Math.min(Math.max(Number(draft.langkahAktif) || 1, 1), totalLangkahLat32);
            percobaanMcqLat32 = draft.percobaanMcq || {};
            percobaanIsianLat32 = draft.percobaanIsian || {};

            document.getElementById('progres-lat-32').textContent = `Langkah ${langkahAktifLat32} / ${totalLangkahLat32}`;

            if (langkahAktifLat32 >= 5) document.getElementById('lat32-fase-2')?.classList.remove('d-none');
            if (langkahAktifLat32 >= 8) document.getElementById('lat32-fase-3')?.classList.remove('d-none');
            if (langkahAktifLat32 >= 10) document.getElementById('lat32-fase-4')?.classList.remove('d-none');

            for (let s = 1; s <= langkahAktifLat32; s++) {
                document.getElementById(`lat32-step-${s}`)?.classList.remove('d-none');
            }

            for (let s = 1; s <= totalLangkahLat32; s++) {
                const m = draft.mcq?.[s];
                if (m) {
                    const radios = document.querySelectorAll(`input[name="lat32_mcq_${s}"]`);
                    radios.forEach(r => {
                        if (m.terpilih && r.value === m.terpilih) r.checked = true;
                        if (m.disabled) r.disabled = true;
                    });

                    const fbEl = (s === 1 || s === 7)
                        ? document.getElementById(`lat32-fb-${s}`)
                        : document.getElementById(`lat32-mcq-fb-${s}`);
                    if (fbEl && m.fbHtml) {
                        fbEl.className = m.fbClass || fbEl.className;
                        fbEl.innerHTML = m.fbHtml;
                    }

                    if (m.isianTerbuka) {
                        document.getElementById(`lat32-isian-${s}`)?.classList.remove('d-none');
                    }
                }

                const dIsian = draft.isian?.[s];
                if (dIsian) {
                    if (dIsian.btnTersembunyi) {
                        document.getElementById(`btn-cek-lat32-${s}`)?.classList.add('d-none');
                    }
                    const fbIsianEl = document.getElementById(`lat32-fb-${s}`);
                    if (fbIsianEl && dIsian.fbHtml) {
                        fbIsianEl.className = dIsian.fbClass || fbIsianEl.className;
                        fbIsianEl.innerHTML = dIsian.fbHtml;
                    }

                    const inputs = document.querySelectorAll(`.inp-lat32-${s}`);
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

            const statusAkhir = document.getElementById('status-akhir-lat32');
            if (statusAkhir) {
                statusAkhir.className = 'small fw-semibold text-primary';
                statusAkhir.innerHTML = `<i class="bi bi-cloud-check-fill me-1"></i>Progres sebelumnya dipulihkan otomatis (Langkah ${langkahAktifLat32} / ${totalLangkahLat32}).`;
            }

            const wadah = document.getElementById('wadah-fase-lat32');
            if (wadah && window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([wadah]);
            }

            perbaruiPanelMatriksLat32();
            return true;
        } catch (e) {
            localStorage.removeItem(keyDraftLat32);
            return false;
        }
    }

    function sisipkanSimbolObe(targetId, teks) {
        const el = document.getElementById(targetId);
        if (!el || el.disabled) return;
        const start = el.selectionStart ?? el.value.length;
        const end = el.selectionEnd ?? el.value.length;
        el.value = el.value.substring(0, start) + teks + el.value.substring(end);
        el.focus();
        el.selectionStart = el.selectionEnd = start + teks.length;
        simpanDraftLat32();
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

    function normalisasiNotasiObe(str) {
        return String(str ?? '')
            .toUpperCase()
            .replace(/\s+/g, '')
            .replace(/_/g, '')
            .replace(/↔|⇔|<=>/g, '<->')
            .replace(/←|⇐|<=/g, '<-')
            .replace(/R(\d)/g, 'B$1');
    }

    function cocokNotasiObe(inputVal, daftarKunci) {
        const userNorm = normalisasiNotasiObe(inputVal);
        if (!userNorm) return false;
        return daftarKunci.split('|').some(k => normalisasiNotasiObe(k) === userNorm);
    }

    function bukaLangkahBerikutnyaLat32(langkahSekarang) {
        const next = langkahSekarang + 1;
        if (next > totalLangkahLat32) {
            selesaikanSemuaLat32();
            return;
        }

        langkahAktifLat32 = Math.max(langkahAktifLat32, next);
        document.getElementById('progres-lat-32').textContent = `Langkah ${langkahAktifLat32} / ${totalLangkahLat32}`;
        perbaruiPanelMatriksLat32();

        if (petaFaseLangkahLat32[next]) {
            const faseEl = document.getElementById(petaFaseLangkahLat32[next]);
            if (faseEl) faseEl.classList.remove('d-none');
        }

        const stepEl = document.getElementById('lat32-step-' + next);
        if (stepEl) {
            stepEl.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([stepEl]);
            }
            stepEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        simpanDraftLat32();
    }

    function jawabMcqLangsungLat32(step, pilihan, kunci, teksBenar) {
        percobaanMcqLat32[step] = (percobaanMcqLat32[step] || 0) + 1;
        const radios = document.querySelectorAll(`input[name="lat32_mcq_${step}"]`);
        const fb = document.getElementById(`lat32-fb-${step}`);

        if (pilihan === kunci) {
            radios.forEach(r => r.disabled = true);
            fb.className = 'small fw-semibold mt-2 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Jawaban benar! Melanjutkan ke pertanyaan berikutnya...';
            bukaLangkahBerikutnyaLat32(step);
        } else if (percobaanMcqLat32[step] === 1) {
            fb.className = 'small fw-semibold mt-2 text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Kurang tepat. Perhatikan kembali posisi elemen tersebut (kesempatan 1 kali lagi).';
            simpanDraftLat32();
        } else {
            radios.forEach(r => {
                if (r.value === kunci) r.checked = true;
                r.disabled = true;
            });
            fb.className = 'small fw-semibold mt-2 text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan habis. Jawaban yang benar adalah <strong>${kunci}. ${teksBenar}</strong>`;
            bukaLangkahBerikutnyaLat32(step);
        }
    }

    function bukaIsianSetelahMcqLat32(step, pilihan, kunci, teksBenar) {
        percobaanMcqLat32[step] = (percobaanMcqLat32[step] || 0) + 1;
        const radios = document.querySelectorAll(`input[name="lat32_mcq_${step}"]`);
        const fb = document.getElementById(`lat32-mcq-fb-${step}`);

        if (pilihan === kunci) {
            radios.forEach(r => r.disabled = true);
            fb.className = 'small fw-semibold mb-2 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Benar! Silakan lengkapi langkah operasinya di bawah ini.';
            tampilkanBoxIsianLat32(step);
            simpanDraftLat32();
        } else if (percobaanMcqLat32[step] === 1) {
            fb.className = 'small fw-semibold mb-2 text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Kurang tepat. Perhatikan kembali elemen pada posisi baris dan kolom tersebut (kesempatan 1 kali lagi).';
            simpanDraftLat32();
        } else {
            radios.forEach(r => {
                if (r.value === kunci) r.checked = true;
                r.disabled = true;
            });
            fb.className = 'small fw-semibold mb-2 text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan habis. Jawaban yang benar adalah <strong>${kunci}. ${teksBenar}</strong>. Silakan lengkapi langkah operasinya di bawah ini.`;
            tampilkanBoxIsianLat32(step);
            simpanDraftLat32();
        }
    }

    function tampilkanBoxIsianLat32(step) {
        const boxIsian = document.getElementById(`lat32-isian-${step}`);
        if (boxIsian) {
            boxIsian.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([boxIsian]);
            }
        }
    }

    function periksaLangkahLat32(step) {
        // Jangan kurangi kesempatan menjawab jika Math.js belum tersedia.
        if (!pastikanMathObeSiap(`lat32-fb-${step}`)) return;

        const inputs = document.querySelectorAll(`.inp-lat32-${step}`);
        if (!isianLengkap(inputs, `lat32-fb-${step}`)) return;

        percobaanIsianLat32[step] = (percobaanIsianLat32[step] || 0) + 1;
        const usaha = percobaanIsianLat32[step];
        const fb = document.getElementById(`lat32-fb-${step}`);
        const btnCek = document.getElementById(`btn-cek-lat32-${step}`);
        let semuaBenar = true;
        let daftarKoreksi = [];

        inputs.forEach(inp => {
            if (inp.dataset.benar === 'true') return;

            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const valid = inp.dataset.tipe === 'notasi'
                ? cocokNotasiObe(inp.value, inp.dataset.kunci)
                : cocokAngkaObe(inp.value, inp.dataset.kunci);

            const jawabanUtama = inp.dataset.kunci.split('|')[0];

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
            bukaLangkahBerikutnyaLat32(step);
        } else if (usaha === 1) {
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Silakan perbaiki kotak merah tersebut (kesempatan ke-2).';
            simpanDraftLat32();
        } else {
            if (btnCek) btnCek.classList.add('d-none');
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan ke-2 selesai. Jawaban yang benar adalah: ${daftarKoreksi.slice(0, 6).join(', ')}${daftarKoreksi.length > 6 ? ', ...' : ''} (nilai pada kotak telah disesuaikan agar Anda dapat melanjutkan ke tahap berikutnya).`;
            bukaLangkahBerikutnyaLat32(step);
        }
    }

    function selesaikanSemuaLat32() {
        lat32Selesai = true;
        localStorage.setItem(keyLat32, 'true');
        localStorage.removeItem(keyDraftLat32);
        kunciSelesaiLat32();
    }

    function kunciSelesaiLat32() {
        document.getElementById('progres-lat-32').textContent = `Langkah ${totalLangkahLat32} / ${totalLangkahLat32}`;
        document.getElementById('badge-lat-32').classList.remove('d-none');
        document.querySelectorAll('.bilah-simbol-obe').forEach(el => el.classList.add('d-none'));
        perbaruiPanelMatriksLat32();

        const statusAkhir = document.getElementById('status-akhir-lat32');
        statusAkhir.className = 'small fw-semibold text-success';
        statusAkhir.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Seluruh tahapan Fase 1 hingga Fase 4 telah selesai!';

        const btnLanjut = document.getElementById('btn-selesai-subbab32');
        if (btnLanjut) {
            btnLanjut.disabled = false;
            btnLanjut.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btnLanjut.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        }
    }

    function ulangSemuaLat32() {
        localStorage.removeItem(keyLat32);
        localStorage.removeItem(keyDraftLat32);
        location.reload();
    }

    function pulihkanLat32() {
        if (localStorage.getItem(keyLat32) === 'true') {
            lat32Selesai = true;
            ['lat32-fase-2', 'lat32-fase-3', 'lat32-fase-4'].forEach(id => {
                document.getElementById(id)?.classList.remove('d-none');
            });
            for (let s = 1; s <= totalLangkahLat32; s++) {
                document.getElementById(`lat32-step-${s}`)?.classList.remove('d-none');
                document.getElementById(`lat32-isian-${s}`)?.classList.remove('d-none');
                document.getElementById(`btn-cek-lat32-${s}`)?.classList.add('d-none');
                const kunciRadio = kunciMcqLat32[s];
                document.querySelectorAll(`input[name="lat32_mcq_${s}"]`).forEach(r => {
                    if (kunciRadio && r.value === kunciRadio) r.checked = true;
                    r.disabled = true;
                });
                document.querySelectorAll(`.inp-lat32-${s}`).forEach(inp => {
                    inp.value = inp.dataset.kunci.split('|')[0];
                    inp.disabled = true;
                    inp.classList.add('border-success', 'bg-success-subtle');
                });
            }
            kunciSelesaiLat32();
            return;
        }

        if (!pulihkanDraftLat32()) {
            perbaruiPanelMatriksLat32();
        }
    }
</script>
@endpush