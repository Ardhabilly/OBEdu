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

        /* Panel Mengambang Matriks Acuan Aktivitas 3.2 */
        .panel-matriks-mengambang {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 300px;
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
        .pecahan-inline-obe {
            display: inline-flex;
            flex-direction: column;
            align-items: center;
            vertical-align: middle;
            margin: 0 3px;
        }
        .pecahan-inline-obe .pembilang-obe {
            padding-bottom: 3px;
        }
        .pecahan-inline-obe .penyebut-obe {
            border-top: 1.5px solid #0f172a;
            padding-top: 2px;
            min-width: 54px;
            text-align: center;
            font-weight: 600;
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
                 HALAMAN 1: TAHAP SUBSTITUSI BALIK PADA ELIMINASI GAUSS
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <div class="box-aktivitas-modul" id="box-latihan-33">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Tahap Substitusi Balik</span>
                        <span id="badge-lat-33" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Gunakan substitusi balik pada matriks eselon baris dari Subbab 3.2 untuk menentukan solusi SPL empat variabel \((x_1, x_2, x_3, x_4)\). Lengkapi semua isian sebelum menekan Periksa.
                        </p>

                        <div class="text-center my-3 overflow-auto">
                            $$\begin{bmatrix} B_1 \\ B_2 \\ B_3 \\ B_4 \end{bmatrix} = \left[\begin{array}{cccc|c} 1 & 1 & 2 & -1 & 5 \\ 0 & 1 & 1 & 0 & 5 \\ 0 & 0 & 1 & -5 & -7 \\ 0 & 0 & 0 & 1 & \frac{5}{3} \end{array}\right]$$
                        </div>

                        <div class="box-tips-modul mb-4">
                            <div class="fw-bold text-dark mb-1">
                                <i class="bi bi-lightbulb-fill text-warning me-1"></i>Catatan:
                            </div>
                            <p class="mb-0" style="text-align: justify;">
                                Proses substitusi balik selalu dimulai dari baris terakhir (terbawah). Hal ini dikarenakan persamaan pada baris terakhir telah memberikan hasil nilai variabel tunggal secara langsung, yang nantinya digunakan untuk memecahkan variabel di atasnya.
                            </p>
                        </div>

                        <div class="d-flex flex-column gap-4">
                            {{-- 1. Baris 4 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">1. Baris 4:</div>
                                <div class="mb-2">
                                    Diketahui matriks baris ke-4 adalah \(\left[\begin{array}{cccc|c} 0 & 0 & 0 & 1 & \frac{5}{3} \end{array}\right]\)
                                </div>
                                <div>
                                    Maka persamaan yang diperoleh adalah \(x_4 = \frac{5}{3}\)
                                </div>
                            </div>

                            {{-- 2. Baris 3 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">2. Baris 3:</div>
                                <div class="mb-2">
                                    Diketahui matriks baris ke-3 adalah \(\left[\begin{array}{cccc|c} 0 & 0 & 1 & -5 & -7 \end{array}\right]\)
                                </div>
                                <div class="mb-2">
                                    Maka persamaan yang diperoleh adalah \(x_3 - 5x_4 = -7\)
                                </div>
                                <div class="d-flex flex-column gap-2 ps-md-4 overflow-auto">
                                    <div>\(x_3 = -7 + 5\left(\frac{5}{3}\right)\)</div>
                                    <div>\(x_3 = -7 + \frac{25}{3}\)</div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_3 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-1" class="input-sel-obe input-lat-33" data-kunci="-21" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(+ \frac{25}{3}\)</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_3 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-2" class="input-sel-obe input-lat-33" data-kunci="4" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- 3. Baris 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">3. Baris 2:</div>
                                <div class="mb-2">
                                    Diketahui matriks baris ke-2 adalah \(\left[\begin{array}{cccc|c} 0 & 1 & 1 & 0 & 5 \end{array}\right]\)
                                </div>
                                <div class="mb-2">
                                    Maka persamaan yang diperoleh adalah \(x_2 + x_3 = 5\)
                                </div>
                                <div class="d-flex flex-column gap-2 ps-md-4 overflow-auto">
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_2 +\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-3" class="input-sel-obe input-lat-33" data-kunci="4" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(= 5\)</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_2 = 5 -\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-4" class="input-sel-obe input-lat-33" data-kunci="4" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_2 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-5" class="input-sel-obe input-lat-33" data-kunci="15" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(-\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-6" class="input-sel-obe input-lat-33" data-kunci="4" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_2 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-7" class="input-sel-obe input-lat-33" data-kunci="11" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- 4. Baris 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">4. Baris 1:</div>
                                <div class="mb-2">
                                    Diketahui matriks baris ke-1 adalah \(\left[\begin{array}{cccc|c} 1 & 1 & 2 & -1 & 5 \end{array}\right]\)
                                </div>
                                <div class="mb-2">
                                    Maka persamaan yang diperoleh adalah \(x_1 + x_2 + 2x_3 - x_4 = 5\)
                                </div>
                                <div class="d-flex flex-column gap-2 ps-md-4 overflow-auto">
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(x_1 +\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-8" class="input-sel-obe input-lat-33" data-kunci="11" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(+ 2\Bigg(\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-9" class="input-sel-obe input-lat-33" data-kunci="4" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(\Bigg) - \frac{5}{3} = 5\)</span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(x_1 = 5 -\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-10" class="input-sel-obe input-lat-33" data-kunci="11" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(-\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-11" class="input-sel-obe input-lat-33" data-kunci="8" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(+ \frac{5}{3}\)</span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_1 = 5 -\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-12" class="input-sel-obe input-lat-33" data-kunci="14" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_1 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-13" class="input-sel-obe input-lat-33" data-kunci="15" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                        <span>\(-\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-14" class="input-sel-obe input-lat-33" data-kunci="14" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span>\(x_1 =\)</span>
                                        <span class="pecahan-inline-obe">
                                            <span class="pembilang-obe"><input type="text" id="lat-33-15" class="input-sel-obe input-lat-33" data-kunci="1" placeholder="..."></span>
                                            <span class="penyebut-obe">3</span>
                                        </span>
                                    </div>
                                </div>
                            </div>

                            {{-- Solusi Akhir --}}
                            <div class="p-3 p-md-4 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-10">
                                <div class="fw-bold mb-2">Jadi, solusi dari sistem persamaan linear tersebut adalah:</div>
                                <div class="d-flex flex-wrap align-items-center gap-2 overflow-auto">
                                    <span>\(x_1 =\)</span>
                                    <input type="text" id="lat-33-16" class="input-sel-obe input-lat-33" data-kunci="1/3" style="width: 64px;" placeholder="...">
                                    <span>, \(x_2 =\)</span>
                                    <input type="text" id="lat-33-17" class="input-sel-obe input-lat-33" data-kunci="11/3" style="width: 64px;" placeholder="...">
                                    <span>, \(x_3 =\)</span>
                                    <input type="text" id="lat-33-18" class="input-sel-obe input-lat-33" data-kunci="4/3" style="width: 64px;" placeholder="...">
                                    <span>, \(x_4 =\)</span>
                                    <input type="text" id="lat-33-19" class="input-sel-obe input-lat-33" data-kunci="5/3" style="width: 64px;" placeholder="...">
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-cek-lat-33" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihan33()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat-33" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihan33()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="fb-lat-33" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: AKTIVITAS 3.2 METODE ELIMINASI GAUSS
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2" id="segmen-halaman-2-subbab3">
                <div class="box-aktivitas-modul" id="box-aktivitas-32">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 3.2 Metode Eliminasi Gauss</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="progres-akt-32" class="badge bg-dark text-white">Tahap 1 / 7</span>
                            <span id="badge-nilai-akt32" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt32" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Mari terapkan Operasi Baris Elementer untuk mengubah matriks menjadi bentuk eselon baris dari Sistem Persamaan Linear 3 variabel \((x, y, z)\) berikut, yang direpresentasikan ke dalam bentuk matriks yang diperbesar:
                        </p>

                        <div class="kotak-matriks d-flex flex-wrap justify-content-center align-items-center gap-4 mb-4 overflow-auto">
                            <div>
                                $$\begin{aligned}
                                2x + 2y - z &= 4 \\
                                4x + y + z &= 11 \\
                                -2x + y + 3z &= -2
                                \end{aligned}$$
                            </div>
                            <span class="fs-4 fw-bold text-primary">\(\longrightarrow\)</span>
                            <div>
                                $$\left[\begin{array}{ccc|c}
                                2 & 2 & -1 & 4 \\
                                4 & 1 & 1 & 11 \\
                                -2 & 1 & 3 & -2
                                \end{array}\right]$$
                            </div>
                        </div>

                        <div class="d-flex flex-column gap-4">
                            {{-- ===========================================================
                                 FASE 1: EVALUASI KOLOM KE-1
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss" id="akt32-fase-1">
                                <h6 class="fw-bold text-primary mb-1">Fase 1: Evaluasi Kolom ke-1</h6>
                                <p class="small text-muted mb-3">Jawab setiap langkah secara berurutan. Lengkapi seluruh isian pada langkah yang sedang dikerjakan sebelum menekan Periksa. Tersedia dua kesempatan untuk setiap pertanyaan atau pemeriksaan isian. Jika isian masih salah pada kesempatan kedua, sistem menampilkan jawaban yang benar agar Anda dapat melanjutkan.</p>

                                <div class="d-flex flex-column gap-3">
                                    {{-- TAHAP 1: Fase 1 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="akt32-step-1">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pembuka pada baris ke-1 kolom ke-1 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_1" value="a" onchange="evaluasiMcqAkt32(1, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_1" value="b" onchange="evaluasiMcqAkt32(1, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-1" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-1" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-1" class="input-sel-obe inp-akt32-1" data-tipe="notasi" data-kunci="B1 <- 1/2B1|B1<-1/2B1|B1<-(1/2)B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-1', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-1', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-1" data-tipe="angka" data-kunci="1/2" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">2</span><span class="sel-tetap-obe">-1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">4</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_1 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '-1/2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-1" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-1:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    <div class="d-flex align-items-center gap-2">
                                                        @foreach (['1', '1', '-1/2', '2'] as $idx => $v)
                                                            <div class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-1" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">4</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">11</span></div>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">3</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">-2</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-1" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(1)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-1" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- TAHAP 2: Fase 1 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt32-step-2">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-2): Apakah elemen di bawah \(1\) utama pada baris ke-2 kolom ke-1 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_2" value="a" onchange="evaluasiMcqAkt32(2, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_2" value="b" onchange="evaluasiMcqAkt32(2, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-2" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-2" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-2" class="input-sel-obe inp-akt32-2" data-tipe="notasi" data-kunci="B2 <- -4B1 + B2|B2<--4B1+B2|B2<-B2-4B1|B2<-B2+(-4)B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-2', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-2', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-2" data-tipe="angka" data-kunci="-4" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '-1/2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">4</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">11</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['-4', '-4', '2', '-8'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">4</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">1</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">11</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '-3', '3', '3'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil matriks baris-2:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $aktF1P2 = [['1', '1', '-1/2', '2'], ['0', '-3', '3', '3']];
                                                    @endphp
                                                    @foreach ($aktF1P2 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt32-2" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">3</span>
                                                        <div class="pemisah-aug-obe"><span class="sel-tetap-obe">-2</span></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-2" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(2)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-2" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- TAHAP 3: Fase 1 - Pertanyaan 3 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt32-step-3">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 3 (Evaluasi Baris-3): Apakah elemen pada baris ke-3 kolom ke-1 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_3" value="a" onchange="evaluasiMcqAkt32(3, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_3" value="b" onchange="evaluasiMcqAkt32(3, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-3" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-3" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-3" class="input-sel-obe inp-akt32-3" data-tipe="notasi" data-kunci="B3 <- 2B1 + B3|B3<-2B1+B3|B3<-B3+2B1" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-3', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-3', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-3" data-tipe="angka" data-kunci="2" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['1', '1', '-1/2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">3</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['2', '2', '-1', '4'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B1 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        <span class="sel-tetap-obe">-2</span><span class="sel-tetap-obe">1</span><span class="sel-tetap-obe">3</span>
                                                        <span class="pemisah-aug-obe"><span class="sel-tetap-obe">-2</span></span>
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '3', '2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-1 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $aktF1Hasil = [['1', '1', '-1/2', '2'], ['0', '-3', '3', '3'], ['0', '3', '2', '2']];
                                                    @endphp
                                                    @foreach ($aktF1Hasil as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt32-3" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-3" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(3)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-3" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 2: EVALUASI KOLOM KE-2
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="akt32-fase-2">
                                <h6 class="fw-bold text-primary mb-3">Fase 2: Evaluasi Kolom ke-2</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- TAHAP 4: Fase 2 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="akt32-step-4">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pembuka pada baris ke-2 kolom ke-2 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_4" value="a" onchange="evaluasiMcqAkt32(4, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_4" value="b" onchange="evaluasiMcqAkt32(4, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-4" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-4" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-4" class="input-sel-obe inp-akt32-4" data-tipe="notasi" data-kunci="B2 <- -1/3B2|B2<--1/3B2|B2<-(-1/3)B2" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-4', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-4', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-4" data-tipe="angka" data-kunci="-1/3" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '-3', '3', '3'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_2 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '1', '-1', '-1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Hasil Matriks baris-2:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $aktF2P1 = [['1', '1', '-1/2', '2'], ['0', '1', '-1', '-1'], ['0', '3', '2', '2']];
                                                    @endphp
                                                    @foreach ($aktF2P1 as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt32-4" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-4" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(4)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-4" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- TAHAP 5: Fase 2 - Pertanyaan 2 --}}
                                    <div class="kartu-langkah-gauss d-none" id="akt32-step-5">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 2 (Evaluasi Baris-3): Apakah elemen pada baris ke-3 kolom ke-2 sudah bernilai \(0\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_5" value="a" onchange="evaluasiMcqAkt32(5, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(0\).</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_5" value="b" onchange="evaluasiMcqAkt32(5, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 0')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(0\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-5" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-5" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-5" class="input-sel-obe inp-akt32-5" data-tipe="notasi" data-kunci="B3 <- -3B2 + B3|B3<--3B2+B3|B3<-B3-3B2|B3<-B3+(-3)B2" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-5', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-5', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="-3" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '1', '-1', '-1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '3', '2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '-3', '3', '3'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="k*B2 elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                    <span class="fw-bold">+</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '3', '2', '2'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '5', '5'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-2 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $aktF2Hasil = [['1', '1', '-1/2', '2'], ['0', '1', '-1', '-1'], ['0', '0', '5', '5']];
                                                    @endphp
                                                    @foreach ($aktF2Hasil as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt32-5" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-5" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(5)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-5" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 3: EVALUASI KOLOM KE-3
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="akt32-fase-3">
                                <h6 class="fw-bold text-primary mb-3">Fase 3: Evaluasi Kolom ke-3</h6>

                                <div class="d-flex flex-column gap-3">
                                    {{-- TAHAP 6: Fase 3 - Pertanyaan 1 --}}
                                    <div class="kartu-langkah-gauss" id="akt32-step-6">
                                        <div class="fw-bold mb-2">
                                            • Pertanyaan 1: Apakah elemen pembuka pada baris ke-3 kolom ke-3 sudah bernilai \(1\)?
                                        </div>
                                        <div class="d-flex flex-column gap-2 mb-2">
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_6" value="a" onchange="evaluasiMcqAkt32(6, 'a', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>a. Ya, karena elemen tersebut sudah bernilai \(1\) utama.</span>
                                            </label>
                                            <label class="opsi-pilihan-gauss">
                                                <input type="radio" name="akt32_mcq_6" value="b" onchange="evaluasiMcqAkt32(6, 'b', 'b', 'Tidak, karena elemen tersebut bernilai selain 1')">
                                                <span>b. Tidak, karena elemen tersebut bernilai selain \(1\).</span>
                                            </label>
                                        </div>
                                        <div id="akt32-mcq-fb-6" class="small fw-semibold mb-2"></div>

                                        <div id="akt32-isian-6" class="d-none pt-3 border-top">
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                                                <span>Maka notasi operasinya adalah</span>
                                                <input type="text" id="akt32-notasi-6" class="input-sel-obe inp-akt32-6" data-tipe="notasi" data-kunci="B3 <- 1/5B3|B3<-1/5B3|B3<-(1/5)B3" data-label="notasi operasi" style="width: 185px;" placeholder="...">
                                                <span class="bilah-simbol-obe">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-6', ' <- ')"><code><-</code></button>
                                                    <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" onmousedown="event.preventDefault()" onclick="sisipkanSimbolObe('akt32-notasi-6', '/')"><code>/</code></button>
                                                </span>
                                            </div>

                                            <div class="fw-semibold mb-2">Langkah Operasi:</div>
                                            <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-6" data-tipe="angka" data-kunci="1/5" data-label="pengali k" placeholder="...">
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '5', '5'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 lama elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                                <div class="d-flex flex-nowrap align-items-center gap-2">
                                                    <span>\(B_3 \leftarrow\)</span>
                                                    <span class="kurung-baris-tunggal">
                                                        @foreach (['0', '0', '1', '1'] as $idx => $v)
                                                            <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                <input type="text" class="input-sel-obe inp-akt32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="B3 baru elemen {{ $idx+1 }}" placeholder="...">
                                                            </span>
                                                        @endforeach
                                                    </span>
                                                </div>
                                            </div>

                                            <div class="fw-semibold mb-2">Jadi, bentuk matriks setelah semua proses pada kolom ke-3 selesai adalah:</div>
                                            <div class="overflow-auto py-1">
                                                <div class="kurung-matriks-isian">
                                                    @php
                                                        $aktF3Hasil = [['1', '1', '-1/2', '2'], ['0', '1', '-1', '-1'], ['0', '0', '1', '1']];
                                                    @endphp
                                                    @foreach ($aktF3Hasil as $rIdx => $baris)
                                                        <div class="d-flex align-items-center gap-2">
                                                            @foreach ($baris as $cIdx => $v)
                                                                <div class="{{ $cIdx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                                    <input type="text" class="input-sel-obe inp-akt32-6" data-tipe="angka" data-kunci="{{ $v }}" data-label="Matriks B{{ $rIdx+1 }} elemen {{ $cIdx+1 }}" placeholder="...">
                                                                </div>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>

                                            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center gap-2">
                                                <button type="button" id="btn-cek-akt32-6" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(6)">
                                                    <i class="bi bi-check2-circle me-1"></i>Periksa Langkah Ini
                                                </button>
                                                <span id="akt32-fb-6" class="small fw-semibold"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- ===========================================================
                                 FASE 4: SUBSTITUSI BALIK PADA METODE ELIMINASI GAUSS
                                 =========================================================== --}}
                            <div class="kartu-fase-gauss d-none" id="akt32-fase-4">
                                <h6 class="fw-bold text-primary mb-2">Fase 4: Substitusi Balik pada Metode Eliminasi Gauss</h6>
                                <p class="mb-3" style="text-align: justify;">
                                    Berdasarkan matriks bentuk eselon baris yang telah diperoleh dari evaluasi Fase 1 hingga Fase 3, terapkan tahap Substitusi Balik untuk menentukan nilai variabel \(z\), \(y\), dan \(x\) dengan melengkapi isian berikut:
                                </p>

                                <div class="text-center my-3 overflow-auto">
                                    $$\left[\begin{array}{ccc|c}
                                    1 & 1 & -\frac{1}{2} & 2 \\
                                    0 & 1 & -1 & -1 \\
                                    0 & 0 & 1 & 1
                                    \end{array}\right]$$
                                </div>

                                <div class="kartu-langkah-gauss" id="akt32-step-7">
                                    <div class="d-flex flex-column gap-4">
                                        {{-- 1. Baris 3 --}}
                                        <div>
                                            <div class="fw-bold mb-2">1. Baris 3:</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 overflow-auto">
                                                <span>Diketahui matriks baris ke-3 adalah</span>
                                                <span class="kurung-baris-tunggal">
                                                    @foreach (['0', '0', '1', '1'] as $idx => $v)
                                                        <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                            <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="{{ $v }}" data-label="Baris 3 elemen {{ $idx+1 }}" placeholder="...">
                                                        </span>
                                                    @endforeach
                                                </span>
                                            </div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span>Maka persamaan yang diperoleh adalah \(z =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="1" data-label="nilai z" placeholder="...">
                                            </div>
                                        </div>

                                        {{-- 2. Baris 2 --}}
                                        <div class="pt-3 border-top">
                                            <div class="fw-bold mb-2">2. Baris 2:</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 overflow-auto">
                                                <span>Diketahui matriks baris ke-2 adalah</span>
                                                <span class="kurung-baris-tunggal">
                                                    @foreach (['0', '1', '-1', '-1'] as $idx => $v)
                                                        <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                            <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="{{ $v }}" data-label="Baris 2 elemen {{ $idx+1 }}" placeholder="...">
                                                        </span>
                                                    @endforeach
                                                </span>
                                            </div>
                                            <div class="mb-2">Maka persamaan yang diperoleh adalah:</div>
                                            <div class="d-flex flex-column gap-2 ps-md-4 overflow-auto">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(y - z =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="-1" data-label="ruas kanan B2" placeholder="...">
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(y - \Big(\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="1" data-label="substitusi z" placeholder="...">
                                                    <span>\(\Big) =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="-1" data-label="ruas kanan B2" placeholder="...">
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(y =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="-1" data-label="suku pertama y" placeholder="...">
                                                    <span>\(+\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="1" data-label="suku kedua y" placeholder="...">
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(y =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="0" data-label="nilai y" placeholder="...">
                                                </div>
                                            </div>
                                        </div>

                                        {{-- 3. Baris 1 --}}
                                        <div class="pt-3 border-top">
                                            <div class="fw-bold mb-2">3. Baris 1:</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 overflow-auto">
                                                <span>Diketahui matriks baris ke-1 adalah</span>
                                                <span class="kurung-baris-tunggal">
                                                    @foreach (['1', '1', '-1/2', '2'] as $idx => $v)
                                                        <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                            <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="{{ $v }}" data-label="Baris 1 elemen {{ $idx+1 }}" placeholder="...">
                                                        </span>
                                                    @endforeach
                                                </span>
                                            </div>
                                            <div class="mb-2">Maka persamaan yang diperoleh adalah:</div>
                                            <div class="d-flex flex-column gap-2 ps-md-4 overflow-auto">
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(x + y - \frac{1}{2}z =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="2" data-label="ruas kanan B1" placeholder="...">
                                                </div>
                                                <div class="d-flex flex-wrap align-items-center gap-2">
                                                    <span>\(x + \Big(\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="0" data-label="substitusi y" placeholder="...">
                                                    <span>\(\Big) - \frac{1}{2}\Big(\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="1" data-label="substitusi z" placeholder="...">
                                                    <span>\(\Big) =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="2" data-label="ruas kanan B1" placeholder="...">
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(x - \frac{1}{2} =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="2" data-label="ruas kanan B1" placeholder="...">
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(x =\)</span>
                                                    <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="2" data-label="bilangan bulat x" placeholder="...">
                                                    <span>\(+ \frac{1}{2}\)</span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(x =\)</span>
                                                    <span class="pecahan-inline-obe">
                                                        <span class="pembilang-obe"><input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="4" data-label="pembilang x" placeholder="..."></span>
                                                        <span class="penyebut-obe">2</span>
                                                    </span>
                                                    <span>\(+ \frac{1}{2}\)</span>
                                                </div>
                                                <div class="d-flex align-items-center gap-2">
                                                    <span>\(x =\)</span>
                                                    <span class="pecahan-inline-obe">
                                                        <span class="pembilang-obe"><input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="5" data-label="pembilang akhir x" placeholder="..."></span>
                                                        <span class="penyebut-obe">2</span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>

                                        {{-- Solusi Akhir Aktivitas 3.2 --}}
                                        <div class="p-3 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-10">
                                            <div class="fw-bold mb-2">Jadi, solusi dari sistem persamaan linear tersebut adalah:</div>
                                            <div class="d-flex flex-wrap align-items-center gap-2 overflow-auto">
                                                <span>\(x =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="5/2" style="width: 64px;" placeholder="...">
                                                <span>, \(y =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="0" style="width: 64px;" placeholder="...">
                                                <span>, \(z =\)</span>
                                                <input type="text" class="input-sel-obe inp-akt32-7" data-tipe="angka" data-kunci="1" style="width: 64px;" placeholder="...">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-3 border-top d-flex flex-wrap align-items-center gap-2">
                                        <button type="button" id="btn-cek-akt32-7" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="periksaLangkahAkt32(7)">
                                            <i class="bi bi-check2-circle me-1"></i>Periksa & Selesaikan Aktivitas 3.2
                                        </button>
                                        <span id="akt32-fb-7" class="small fw-semibold"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kunci Jawaban Aktivitas 3.2 (Tampil setelah selesai dengan nilai >= 70) --}}
                        <div id="kunci-aktivitas-32" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Ringkas Aktivitas 3.2
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-2 text-dark">
                                <li>
                                    <strong>Fase 1 (Kolom ke-1):</strong>
                                    \(B_1 \leftarrow \frac{1}{2}B_1 \Rightarrow [1, 1, -\frac{1}{2} \mid 2]\);
                                    \(B_2 \leftarrow -4B_1 + B_2 \Rightarrow [0, -3, 3 \mid 3]\);
                                    \(B_3 \leftarrow 2B_1 + B_3 \Rightarrow [0, 3, 2 \mid 2]\).
                                </li>
                                <li>
                                    <strong>Fase 2 (Kolom ke-2):</strong>
                                    \(B_2 \leftarrow -\frac{1}{3}B_2 \Rightarrow [0, 1, -1 \mid -1]\);
                                    \(B_3 \leftarrow -3B_2 + B_3 \Rightarrow [0, 0, 5 \mid 5]\).
                                </li>
                                <li>
                                    <strong>Fase 3 (Kolom ke-3):</strong>
                                    \(B_3 \leftarrow \frac{1}{5}B_3 \Rightarrow [0, 0, 1 \mid 1]\).
                                </li>
                                <li>
                                    <strong>Fase 4 (Substitusi Balik):</strong>
                                    Dari Baris 3 diperoleh \(z = 1\); substitusi ke Baris 2 menghasilkan \(y = 0\); substitusi ke Baris 1 menghasilkan \(x = \frac{5}{2}\). Solusi SPL: \((x, y, z) = \left(\frac{5}{2}, 0, 1\right)\).
                                </li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mt-4 pt-3 border-top">
                            <span id="feedback-aktivitas-32" class="small fw-semibold text-muted">
                                Selesaikan seluruh tahapan Fase 1 hingga Fase 4 (nilai minimal 70, progres tersimpan otomatis).
                            </span>
                            <button type="button" id="btn-ulang-akt32" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangSemuaAkt32()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulangi Aktivitas 3.2 dari Awal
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
                    <button type="submit" id="btn-selesai-subbab33" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas 3.2 (Nilai ≥ 70) untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- ===========================================================
         WADAH PANEL MENGAMBANG MATRIKS ACUAN (AKTIF DI HALAMAN 2)
         =========================================================== --}}
    <div id="wadah-floating-akt32" class="d-none">
        {{-- Tampilan Terbuka (Expanded) --}}
        <div id="panel-matriks-akt32" class="panel-matriks-mengambang">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light"
                 style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-dark">
                        <i class="bi bi-grid-3x3 text-primary me-1"></i>Matriks Acuan
                    </span>
                    <span id="float-akt32-tahap-badge" class="badge bg-primary-subtle text-primary border border-primary-subtle">
                        Fase 1 • P1
                    </span>
                </div>
                <button type="button"
                        onclick="aturMinimizeMatriksAkt32(true)"
                        class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-2"
                        title="Perkecil panel matriks acuan">
                    <i class="bi bi-dash-lg"></i>
                </button>
            </div>

            <div class="p-3">
                <div class="text-center overflow-auto mb-2">
                    <div id="wadah-render-matriks-akt32" class="d-inline-block"></div>
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top small gap-2">
                    <span id="float-akt32-status-matriks" class="text-muted text-truncate" style="font-size: 0.72rem;" title="Matriks Awal">
                        Matriks Awal
                    </span>
                    <button type="button"
                            onclick="gulirKeTahapAktifAkt32()"
                            class="btn btn-link btn-sm text-decoration-none fw-semibold p-0 flex-shrink-0"
                            style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-down-circle me-1"></i>Ke Tahap Aktif
                    </button>
                </div>
            </div>
        </div>

        {{-- Tampilan Diperkecil (Minimized) --}}
        <button type="button"
                id="tombol-buka-matriks-akt32"
                onclick="aturMinimizeMatriksAkt32(false)"
                class="btn btn-primary rounded-pill px-3 py-2 fw-semibold tombol-buka-matriks d-none">
            <i class="bi bi-grid-3x3 me-1"></i>Matriks Acuan
            <span id="badge-pill-akt32" class="badge bg-white text-primary ms-1">1/7</span>
        </button>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/obe-pengerjaan.js') }}"></script>
<script>
    const keyLat33 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_33';
    const keyAkt32 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_32';
    const keyDraftAkt32 = 'obe_draft_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_32';
    const KUNCI_MINIMIZE_MATRIKS_AKT32 = 'obe_matriks_acuan_minimized_akt32_s{{ $subbab->id }}';

    let lat33Selesai = false;
    let akt32Selesai = false;
    let tahapAktifAkt32 = 1;
    let selesaiBelumLulusAkt32 = false;
    let nilaiBelumLulusAkt32 = null;

    const totalTahapAkt32 = 7;
    const petaFaseTahapAkt32 = {
        4: 'akt32-fase-2',
        6: 'akt32-fase-3',
        7: 'akt32-fase-4'
    };

    const kunciMcqAkt32 = {
        1: 'b', 2: 'b', 3: 'b',
        4: 'b', 5: 'b', 6: 'b'
    };

    const dataMatriksAcuanAkt32 = {
        1: {
            statusMatriks: 'Matriks Awal',
            tahapLabel: 'Fase 1 • P1',
            matriks: [
                ['2', '2', '-1', '4'],
                ['4', '1', '1', '11'],
                ['-2', '1', '3', '-2']
            ]
        },
        2: {
            statusMatriks: 'Setelah B₁ ← 1/2 B₁',
            tahapLabel: 'Fase 1 • P2',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['4', '1', '1', '11'],
                ['-2', '1', '3', '-2']
            ]
        },
        3: {
            statusMatriks: 'Setelah B₂ ← -4B₁ + B₂',
            tahapLabel: 'Fase 1 • P3',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '-3', '3', '3'],
                ['-2', '1', '3', '-2']
            ]
        },
        4: {
            statusMatriks: 'Setelah Fase 1 (B₃ ← 2B₁ + B₃)',
            tahapLabel: 'Fase 2 • P1',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '-3', '3', '3'],
                ['0', '3', '2', '2']
            ]
        },
        5: {
            statusMatriks: 'Setelah B₂ ← -1/3 B₂',
            tahapLabel: 'Fase 2 • P2',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '3', '2', '2']
            ]
        },
        6: {
            statusMatriks: 'Setelah Fase 2 (B₃ ← -3B₂ + B₃)',
            tahapLabel: 'Fase 3 • P1',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '0', '5', '5']
            ]
        },
        7: {
            statusMatriks: 'Eselon Baris (B₃ ← 1/5 B₃)',
            tahapLabel: 'Fase 4 • Sub. Balik',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '0', '1', '1']
            ]
        },
        selesai: {
            statusMatriks: 'Bentuk Eselon Baris',
            tahapLabel: 'Selesai',
            matriks: [
                ['1', '1', '-1/2', '2'],
                ['0', '1', '-1', '-1'],
                ['0', '0', '1', '1']
            ]
        }
    };

    let percobaanMcqAkt32 = {};
    let skorMcqAkt32 = {};
    let percobaanIsianAkt32 = {};

    const sinkronLat33 = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'latihan'])) }},
        key: keyLat33,
        boxId: 'box-latihan-33',
        pulihkanHasil: () => {
            lat33Selesai = true;
            kunciLatihan33();
        },
        selesai: () => lat33Selesai
    });

    document.addEventListener('DOMContentLoaded', function () {
        const tersimpanMinimize = sessionStorage.getItem(KUNCI_MINIMIZE_MATRIKS_AKT32) === '1';
        aturMinimizeMatriksAkt32(tersimpanMinimize);
        pantauHalamanAktivitas32();

        pulihkanAktivitas32();
        mulaiSinkronSubbab([sinkronLat33], 'btn-selesai-subbab33', perbaruiTombolLanjutSubbab33);

        const boxAkt32 = document.getElementById('box-aktivitas-32');
        if (boxAkt32) {
            boxAkt32.addEventListener('input', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftAkt32();
                }
            });
            boxAkt32.addEventListener('change', function (e) {
                if (e.target.classList.contains('input-sel-obe')) {
                    simpanDraftAkt32();
                }
            });
        }
    });

    function pantauHalamanAktivitas32() {
        const segmenHalaman2 = document.getElementById('segmen-halaman-2-subbab3');
        const wadahFloating = document.getElementById('wadah-floating-akt32');
        if (!segmenHalaman2 || !wadahFloating) return;

        const sinkronVisibilitas = () => {
            const aktif = !segmenHalaman2.classList.contains('d-none');
            wadahFloating.classList.toggle('d-none', !aktif);
        };

        sinkronVisibilitas();

        const observer = new MutationObserver(sinkronVisibilitas);
        observer.observe(segmenHalaman2, {
            attributes: true,
            attributeFilter: ['class']
        });
    }

    function aturMinimizeMatriksAkt32(minimize) {
        const panel = document.getElementById('panel-matriks-akt32');
        const tombolBuka = document.getElementById('tombol-buka-matriks-akt32');
        if (!panel || !tombolBuka) return;

        panel.classList.toggle('d-none', minimize);
        tombolBuka.classList.toggle('d-none', !minimize);
        sessionStorage.setItem(KUNCI_MINIMIZE_MATRIKS_AKT32, minimize ? '1' : '0');
    }

    function gulirKeTahapAktifAkt32() {
        const targetId = (akt32Selesai || selesaiBelumLulusAkt32) ? 'akt32-step-7' : `akt32-step-${tahapAktifAkt32}`;
        const kartuTujuan = document.getElementById(targetId);
        if (!kartuTujuan) return;

        kartuTujuan.scrollIntoView({ behavior: 'smooth', block: 'start' });
        kartuTujuan.classList.add('sorot-langkah-aktif');
        setTimeout(() => {
            kartuTujuan.classList.remove('sorot-langkah-aktif');
        }, 1600);
    }

    function perbaruiPanelMatriksAkt32() {
        const kunciState = (akt32Selesai || selesaiBelumLulusAkt32) ? 'selesai' : tahapAktifAkt32;
        const cfg = dataMatriksAcuanAkt32[kunciState] || dataMatriksAcuanAkt32[1];

        const statusEl = document.getElementById('float-akt32-status-matriks');
        const tahapEl = document.getElementById('float-akt32-tahap-badge');
        const pillBadgeEl = document.getElementById('badge-pill-akt32');
        const wadahMatriks = document.getElementById('wadah-render-matriks-akt32');

        if (statusEl) {
            statusEl.textContent = cfg.statusMatriks;
            statusEl.title = cfg.statusMatriks;
            statusEl.className = (akt32Selesai || selesaiBelumLulusAkt32)
                ? 'text-success fw-semibold text-truncate'
                : 'text-muted text-truncate';
        }
        if (tahapEl) {
            tahapEl.textContent = cfg.tahapLabel;
            tahapEl.className = (akt32Selesai || selesaiBelumLulusAkt32)
                ? 'badge bg-success-subtle text-success border border-success-subtle'
                : 'badge bg-primary-subtle text-primary border border-primary-subtle';
        }
        if (pillBadgeEl) {
            pillBadgeEl.textContent = (akt32Selesai || selesaiBelumLulusAkt32)
                ? `${totalTahapAkt32}/${totalTahapAkt32}`
                : `${tahapAktifAkt32}/${totalTahapAkt32}`;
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

    function perbaruiTombolLanjutSubbab33() {
        const btn = document.getElementById('btn-selesai-subbab33');
        if (!btn) return;

        if (lat33Selesai && akt32Selesai) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan & Aktivitas 3.2 (Nilai ≥ 70) untuk Lanjut';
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
        simpanDraftAkt32();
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

    /* =====================================================================
       LATIHAN 3.3 (SUBSTITUSI BALIK)
       ===================================================================== */
    function cekLatihan33() {
        if (lat33Selesai) return;
        if (!pastikanMathObeSiap('fb-lat-33')) return;

        const inputs = document.querySelectorAll('.input-lat-33');
        if (!isianLengkap(inputs, 'fb-lat-33')) return;
        const fb = document.getElementById('fb-lat-33');
        const btnUlang = document.getElementById('btn-ulang-lat-33');
        let semuaBenar = true;

        inputs.forEach(inp => {
            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            if (cocokAngkaObe(inp.value, inp.dataset.kunci)) {
                inp.classList.add('border-success', 'bg-success-subtle');
                inp.dataset.benar = 'true';
                inp.disabled = true;
            } else {
                inp.classList.add('border-danger', 'bg-danger-subtle');
                inp.dataset.benar = 'false';
                semuaBenar = false;
            }
        });

        if (semuaBenar) {
            lat33Selesai = true;
            const jawaban = Object.fromEntries(Array.from(inputs).map(inp => [inp.id, inp.value]));
            try { localStorage.setItem(keyLat33, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            sinkronLat33.catat(true);
            kunciLatihan33();
            perbaruiTombolLanjutSubbab33();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Tekan <strong>Ulang</strong> untuk memperbaiki.';
            sinkronLat33.catat(true);
        }
    }

    function ulangLatihan33() {
        if (lat33Selesai) return;
        document.querySelectorAll('.input-lat-33').forEach(inp => {
            if (inp.dataset.benar !== 'true') {
                inp.value = '';
                inp.disabled = false;
                inp.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-lat-33').classList.add('d-none');
        document.getElementById('fb-lat-33').innerHTML = '';
        sinkronLat33.catat();
    }

    function kunciLatihan33() {
        document.querySelectorAll('.input-lat-33').forEach(inp => {
            inp.value = inp.dataset.kunci;
            inp.disabled = true;
            inp.classList.remove('border-danger', 'bg-danger-subtle');
            inp.classList.add('border-success', 'bg-success-subtle');
        });
        document.getElementById('btn-cek-lat-33').classList.add('d-none');
        document.getElementById('btn-ulang-lat-33').classList.add('d-none');
        document.getElementById('badge-lat-33').classList.remove('d-none');

        const fb = document.getElementById('fb-lat-33');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan Substitusi Balik selesai dan tersimpan!';
    }


    /* =====================================================================
       AUTO-SAVE DRAFT AKTIVITAS 3.2
       ===================================================================== */
    function simpanDraftAkt32() {
        if (akt32Selesai) return;

        const dataMcq = {};
        const dataIsian = {};

        for (let s = 1; s <= 6; s++) {
            const radios = document.querySelectorAll(`input[name="akt32_mcq_${s}"]`);
            let terpilih = null;
            let radioDisabled = false;
            radios.forEach(r => {
                if (r.checked) terpilih = r.value;
                if (r.disabled) radioDisabled = true;
            });

            const mcqFbEl = document.getElementById(`akt32-mcq-fb-${s}`);
            const boxIsian = document.getElementById(`akt32-isian-${s}`);

            dataMcq[s] = {
                terpilih: terpilih,
                disabled: radioDisabled,
                fbHtml: mcqFbEl ? mcqFbEl.innerHTML : '',
                fbClass: mcqFbEl ? mcqFbEl.className : '',
                isianTerbuka: boxIsian ? !boxIsian.classList.contains('d-none') : false
            };
        }

        for (let s = 1; s <= totalTahapAkt32; s++) {
            const inputs = document.querySelectorAll(`.inp-akt32-${s}`);
            const btnCek = document.getElementById(`btn-cek-akt32-${s}`);
            const fbIsianEl = document.getElementById(`akt32-fb-${s}`);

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

        const fbAkhir = document.getElementById('feedback-aktivitas-32');
        const payload = {
            tahapAktif: tahapAktifAkt32,
            percobaanMcq: percobaanMcqAkt32,
            skorMcq: skorMcqAkt32,
            percobaanIsian: percobaanIsianAkt32,
            selesaiBelumLulus: selesaiBelumLulusAkt32,
            nilaiBelumLulus: nilaiBelumLulusAkt32,
            feedbackAkhirHtml: fbAkhir ? fbAkhir.innerHTML : '',
            feedbackAkhirClass: fbAkhir ? fbAkhir.className : '',
            mcq: dataMcq,
            isian: dataIsian
        };

        try {
            localStorage.setItem(keyDraftAkt32, JSON.stringify(payload));
        } catch (e) {
            // Abaikan jika penyimpanan lokal penuh
        }
    }

    function pulihkanDraftAkt32() {
        const raw = localStorage.getItem(keyDraftAkt32);
        if (!raw) return false;

        try {
            const draft = JSON.parse(raw);
            if (!draft || typeof draft !== 'object') return false;

            tahapAktifAkt32 = Math.min(Math.max(Number(draft.tahapAktif) || 1, 1), totalTahapAkt32);
            percobaanMcqAkt32 = draft.percobaanMcq || {};
            skorMcqAkt32 = draft.skorMcq || {};
            percobaanIsianAkt32 = draft.percobaanIsian || {};
            selesaiBelumLulusAkt32 = Boolean(draft.selesaiBelumLulus);
            nilaiBelumLulusAkt32 = draft.nilaiBelumLulus ?? null;

            document.getElementById('progres-akt-32').textContent = `Tahap ${tahapAktifAkt32} / ${totalTahapAkt32}`;

            if (tahapAktifAkt32 >= 4) document.getElementById('akt32-fase-2')?.classList.remove('d-none');
            if (tahapAktifAkt32 >= 6) document.getElementById('akt32-fase-3')?.classList.remove('d-none');
            if (tahapAktifAkt32 >= 7) document.getElementById('akt32-fase-4')?.classList.remove('d-none');

            for (let s = 1; s <= tahapAktifAkt32; s++) {
                document.getElementById(`akt32-step-${s}`)?.classList.remove('d-none');
            }

            for (let s = 1; s <= 6; s++) {
                const m = draft.mcq?.[s];
                if (!m) continue;

                const radios = document.querySelectorAll(`input[name="akt32_mcq_${s}"]`);
                radios.forEach(r => {
                    if (m.terpilih && r.value === m.terpilih) r.checked = true;
                    if (m.disabled) r.disabled = true;
                });

                const mcqFbEl = document.getElementById(`akt32-mcq-fb-${s}`);
                if (mcqFbEl && m.fbHtml) {
                    mcqFbEl.className = m.fbClass || mcqFbEl.className;
                    mcqFbEl.innerHTML = m.fbHtml;
                }

                if (m.isianTerbuka) {
                    document.getElementById(`akt32-isian-${s}`)?.classList.remove('d-none');
                }
            }

            for (let s = 1; s <= totalTahapAkt32; s++) {
                const dIsian = draft.isian?.[s];
                if (!dIsian) continue;

                if (dIsian.btnTersembunyi) {
                    document.getElementById(`btn-cek-akt32-${s}`)?.classList.add('d-none');
                }

                const fbIsianEl = document.getElementById(`akt32-fb-${s}`);
                if (fbIsianEl && dIsian.fbHtml) {
                    fbIsianEl.className = dIsian.fbClass || fbIsianEl.className;
                    fbIsianEl.innerHTML = dIsian.fbHtml;
                }

                const inputs = document.querySelectorAll(`.inp-akt32-${s}`);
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

            const fbAkhir = document.getElementById('feedback-aktivitas-32');
            if (selesaiBelumLulusAkt32 && nilaiBelumLulusAkt32 !== null) {
                const badgeNilai = document.getElementById('badge-nilai-akt32');
                badgeNilai.textContent = `Nilai: ${nilaiBelumLulusAkt32} / 100`;
                badgeNilai.classList.remove('d-none');
                document.getElementById('btn-ulang-akt32')?.classList.remove('d-none');

                if (fbAkhir && draft.feedbackAkhirHtml) {
                    fbAkhir.className = draft.feedbackAkhirClass || 'small fw-semibold text-danger';
                    fbAkhir.innerHTML = draft.feedbackAkhirHtml;
                }
            } else if (fbAkhir) {
                fbAkhir.className = 'small fw-semibold text-primary';
                fbAkhir.innerHTML = `<i class="bi bi-cloud-check-fill me-1"></i>Progres sebelumnya dipulihkan otomatis (Tahap ${tahapAktifAkt32} / ${totalTahapAkt32}).`;
            }

            const boxAkt32 = document.getElementById('box-aktivitas-32');
            if (boxAkt32 && window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([boxAkt32]);
            }

            perbaruiPanelMatriksAkt32();
            return true;
        } catch (e) {
            localStorage.removeItem(keyDraftAkt32);
            return false;
        }
    }

    /* =====================================================================
       AKTIVITAS 3.2 (BERTAHAP, 2 KESEMPATAN PER LANGKAH, SKOR >= 70)
       ===================================================================== */
    function evaluasiMcqAkt32(step, pilihan, kunci, teksBenar) {
        percobaanMcqAkt32[step] = (percobaanMcqAkt32[step] || 0) + 1;
        const fb = document.getElementById(`akt32-mcq-fb-${step}`);
        const radios = document.querySelectorAll(`input[name="akt32_mcq_${step}"]`);

        if (pilihan === kunci) {
            skorMcqAkt32[step] = 1;
            radios.forEach(r => r.disabled = true);
            fb.className = 'small fw-semibold mb-2 text-success';
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tepat! Silakan lengkapi notasi dan langkah operasinya di bawah ini.';
            bukaIsianTahapAkt32(step);
            simpanDraftAkt32();
        } else {
            if (percobaanMcqAkt32[step] === 1) {
                fb.className = 'small fw-semibold mb-2 text-danger';
                fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Kurang tepat. Perhatikan kembali elemen pada posisi baris dan kolom tersebut (kesempatan 1 kali lagi).';
                simpanDraftAkt32();
            } else {
                skorMcqAkt32[step] = 0;
                radios.forEach(r => {
                    if (r.value === kunci) r.checked = true;
                    r.disabled = true;
                });
                fb.className = 'small fw-semibold mb-2 text-danger';
                fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan habis. Jawaban yang benar adalah <strong>${kunci}. ${teksBenar}</strong>. Silakan lanjutkan pengisian langkah operasinya.`;
                bukaIsianTahapAkt32(step);
                simpanDraftAkt32();
            }
        }
    }

    function bukaIsianTahapAkt32(step) {
        const box = document.getElementById(`akt32-isian-${step}`);
        if (box) {
            box.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([box]);
            }
        }
    }

    function periksaLangkahAkt32(step) {
        // Jangan kurangi kesempatan menjawab jika Math.js belum tersedia.
        if (!pastikanMathObeSiap(`akt32-fb-${step}`)) return;

        const inputs = document.querySelectorAll(`.inp-akt32-${step}`);
        if (!isianLengkap(inputs, `akt32-fb-${step}`)) return;

        percobaanIsianAkt32[step] = (percobaanIsianAkt32[step] || 0) + 1;
        const usaha = percobaanIsianAkt32[step];
        const fb = document.getElementById(`akt32-fb-${step}`);
        const btnCek = document.getElementById(`btn-cek-akt32-${step}`);
        let semuaBenar = true;
        let daftarKoreksi = [];

        inputs.forEach(inp => {
            if (inp.dataset.benar === 'true') return;

            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const valid = inp.dataset.tipe === 'notasi'
                ? cocokNotasiObe(inp.value, inp.dataset.kunci)
                : cocokAngkaObe(inp.value, inp.dataset.kunci);

            if (valid) {
                inp.classList.add('border-success', 'bg-success-subtle');
                inp.dataset.benar = 'true';
                inp.disabled = true;
            } else {
                semuaBenar = false;
                inp.classList.add('border-danger', 'bg-danger-subtle');
                inp.dataset.benar = 'false';
                const jawabanUtama = inp.dataset.kunci.split('|')[0];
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
            fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Semua isian tepat! Melanjutkan ke tahap berikutnya.';
            bukaTahapBerikutnyaAkt32(step);
        } else if (usaha === 1) {
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Silakan perbaiki kotak merah tersebut (kesempatan ke-2).';
            simpanDraftAkt32();
        } else {
            if (btnCek) btnCek.classList.add('d-none');
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = `<i class="bi bi-info-circle-fill me-1"></i>Kesempatan ke-2 selesai. Jawaban yang benar adalah: ${daftarKoreksi.slice(0, 6).join(', ')}${daftarKoreksi.length > 6 ? ', ...' : ''} (nilai telah disesuaikan agar matriks acuan tahap berikutnya tetap akurat).`;
            bukaTahapBerikutnyaAkt32(step);
        }
    }

    function bukaTahapBerikutnyaAkt32(stepSekarang) {
        const next = stepSekarang + 1;
        if (next > totalTahapAkt32) {
            hitungSkorAkhirAkt32();
            return;
        }

        tahapAktifAkt32 = Math.max(tahapAktifAkt32, next);
        document.getElementById('progres-akt-32').textContent = `Tahap ${tahapAktifAkt32} / ${totalTahapAkt32}`;
        perbaruiPanelMatriksAkt32();

        if (petaFaseTahapAkt32[next]) {
            document.getElementById(petaFaseTahapAkt32[next])?.classList.remove('d-none');
        }

        const stepEl = document.getElementById(`akt32-step-${next}`);
        if (stepEl) {
            stepEl.classList.remove('d-none');
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise([stepEl]);
            }
            stepEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }

        simpanDraftAkt32();
    }

    function hitungSkorAkhirAkt32() {
        document.getElementById('progres-akt-32').textContent = `Tahap ${totalTahapAkt32} / ${totalTahapAkt32}`;

        let totalButir = 6;
        let poinBenar = 0;

        for (let s = 1; s <= 6; s++) {
            poinBenar += (skorMcqAkt32[s] || 0);
        }

        for (let s = 1; s <= totalTahapAkt32; s++) {
            document.querySelectorAll(`.inp-akt32-${s}`).forEach(inp => {
                totalButir++;
                if (inp.dataset.benar === 'true') {
                    poinBenar++;
                }
            });
        }

        const nilai = Math.round((poinBenar / totalButir) * 100);
        const badgeNilai = document.getElementById('badge-nilai-akt32');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        const fb = document.getElementById('feedback-aktivitas-32');

        if (nilai >= 70) {
            akt32Selesai = true;
            localStorage.setItem(keyAkt32, JSON.stringify({
                selesai: true,
                nilai: nilai
            }));
            localStorage.removeItem(keyDraftAkt32);
            kunciSelesaiAkt32(nilai);
            perbaruiTombolLanjutSubbab33();
        } else {
            selesaiBelumLulusAkt32 = true;
            nilaiBelumLulusAkt32 = nilai;
            document.getElementById('btn-ulang-akt32').classList.remove('d-none');
            perbaruiPanelMatriksAkt32();
            fb.className = 'small fw-semibold text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda <strong>${nilai} / 100</strong> (belum mencapai batas minimal 70). Silakan tekan <strong>Ulangi Aktivitas 3.2 dari Awal</strong> untuk mencoba kembali.`;
            simpanDraftAkt32();
        }
    }

    function kunciSelesaiAkt32(nilai) {
        document.getElementById('progres-akt-32').textContent = `Tahap ${totalTahapAkt32} / ${totalTahapAkt32}`;
        const badgeNilai = document.getElementById('badge-nilai-akt32');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt32').classList.remove('d-none');
        document.getElementById('btn-ulang-akt32').classList.add('d-none');
        document.querySelectorAll('.bilah-simbol-obe').forEach(el => el.classList.add('d-none'));
        perbaruiPanelMatriksAkt32();

        const kotakKunci = document.getElementById('kunci-aktivitas-32');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-32');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 3.2 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>!`;
    }

    function ulangSemuaAkt32() {
        localStorage.removeItem(keyAkt32);
        localStorage.removeItem(keyDraftAkt32);
        location.reload();
    }

    function pulihkanAktivitas32() {
        const raw = localStorage.getItem(keyAkt32);
        if (raw) {
            try {
                const data = JSON.parse(raw);
                if (data.selesai) {
                    akt32Selesai = true;
                    ['akt32-fase-2', 'akt32-fase-3', 'akt32-fase-4'].forEach(id => {
                        document.getElementById(id)?.classList.remove('d-none');
                    });
                    for (let s = 1; s <= totalTahapAkt32; s++) {
                        document.getElementById(`akt32-step-${s}`)?.classList.remove('d-none');
                        document.getElementById(`akt32-isian-${s}`)?.classList.remove('d-none');
                        document.getElementById(`btn-cek-akt32-${s}`)?.classList.add('d-none');
                        const kunciRadio = kunciMcqAkt32[s];
                        document.querySelectorAll(`input[name="akt32_mcq_${s}"]`).forEach(r => {
                            if (kunciRadio && r.value === kunciRadio) r.checked = true;
                            r.disabled = true;
                        });
                        document.querySelectorAll(`.inp-akt32-${s}`).forEach(inp => {
                            inp.value = inp.dataset.kunci.split('|')[0];
                            inp.disabled = true;
                            inp.classList.add('border-success', 'bg-success-subtle');
                        });
                    }
                    kunciSelesaiAkt32(data.nilai ?? 100);
                    return;
                }
            } catch (e) {
                localStorage.removeItem(keyAkt32);
            }
        }

        if (!pulihkanDraftAkt32()) {
            perbaruiPanelMatriksAkt32();
        }
    }
</script>
@endpush