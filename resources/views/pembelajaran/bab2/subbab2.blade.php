@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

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
        .box-tips-modul {
            border: 2px solid #f59e0b;
            border-radius: 14px;
            background-color: #fffdf7;
            padding: 18px 22px;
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
                 HALAMAN 1: 1. PERTUKARAN DUA BARIS
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p class="mb-4" style="text-align: justify;">
                    Terdapat <strong>3 jenis operasi dasar</strong> yang diizinkan dalam mengubah baris matriks menjadi bentuk eselon.
                </p>

                <h5 class="fw-bold text-dark mb-3">1. Pertukaran Dua Baris (\(\leftrightarrow\))</h5>
                <p style="text-align: justify;">
                    Operasi ini menukar posisi dua baris di dalam matriks. Ini sama artinya dengan menukar urutan penulisan persamaan, yang mana tidak mengubah nilai apapun.
                </p>

                <div class="kotak-notasi text-center my-3">
                    <span class="fs-5 fw-bold text-primary">$$\text{Notasi Operasi: } B_i \leftrightarrow B_j$$</span>
                </div>

                <p class="mb-4" style="text-align: justify;">
                    Sebelum mengalikan baris dengan pecahan untuk mendapatkan angka \(1\) utama, perhatikan elemen pada kolom yang sama di baris bawahnya. Jika ada yang bernilai \(1\), jauh lebih mudah dan cepat menggunakan operasi pertukaran baris ini.
                </p>

                {{-- LATIHAN 1 --}}
                <div class="box-aktivitas-modul" id="box-latihan-22-1">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Pertukaran Dua Baris</span>
                        <span id="badge-lat-22-1" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p style="text-align: justify;">
                            Tukarkan dua baris untuk memperoleh angka \(1\) utama pada kolom pertama baris ke-1. Lengkapi seluruh isian sebelum menekan Periksa.
                        </p>

                        <div class="text-center my-3 overflow-auto">
                            $$\left[\begin{array}{ccc|c} \color{red}{0} & 1 & 3 & 9 \\ 1 & 1 & 1 & 6 \\ 2 & 1 & -1 & 3 \end{array}\right]$$
                        </div>

                        <p class="mb-2">Berdasarkan sasaran tersebut, tentukan dua baris (\(B_i\) dan \(B_j\)) yang harus ditukar posisinya:</p>

                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span>Baris ke-</span>
                            <input type="text" id="lat-22-1-1" class="input-sel-obe input-lat-22-1" data-kunci="1" style="width: 48px;" placeholder="...">
                            <span>ditukar dengan Baris ke-</span>
                            <input type="text" id="lat-22-1-2" class="input-sel-obe input-lat-22-1" data-kunci="2" style="width: 48px;" placeholder="...">
                        </div>

                        <div class="fst-italic fw-semibold text-primary mb-3">
                            Maka Notasi Operasinya adalah \(B_1 \leftrightarrow B_2\)
                        </div>

                        <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                        <div class="overflow-auto py-1">
                            <div class="kurung-matriks-isian">
                                {{-- Baris 1 hasil --}}
                                <div class="d-flex align-items-center gap-2">
                                    <input type="text" id="lat-22-1-3" class="input-sel-obe input-lat-22-1" data-kunci="1" placeholder="...">
                                    <span class="sel-tetap-obe">1</span>
                                    <input type="text" id="lat-22-1-4" class="input-sel-obe input-lat-22-1" data-kunci="1" placeholder="...">
                                    <div class="pemisah-aug-obe">
                                        <span class="sel-tetap-obe">6</span>
                                    </div>
                                </div>
                                {{-- Baris 2 hasil --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sel-tetap-obe">0</span>
                                    <input type="text" id="lat-22-1-5" class="input-sel-obe input-lat-22-1" data-kunci="1" placeholder="...">
                                    <span class="sel-tetap-obe">3</span>
                                    <div class="pemisah-aug-obe">
                                        <input type="text" id="lat-22-1-6" class="input-sel-obe input-lat-22-1" data-kunci="9" placeholder="...">
                                    </div>
                                </div>
                                {{-- Baris 3 hasil --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sel-tetap-obe">2</span>
                                    <span class="sel-tetap-obe">1</span>
                                    <span class="sel-tetap-obe">-1</span>
                                    <div class="pemisah-aug-obe">
                                        <span class="sel-tetap-obe">3</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-cek-lat-22-1" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihanBagian('22-1')">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat-22-1" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihanBagian('22-1')">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="fb-lat-22-1" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: 2. PERKALIAN BARIS DENGAN KONSTANTA TAK NOL
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                <h5 class="fw-bold text-dark mb-3">2. Perkalian Baris dengan Konstanta Tak Nol</h5>
                <p style="text-align: justify;">
                    Operasi ini dilakukan dengan mengalikan seluruh elemen pada suatu baris dengan sebuah konstanta real (\(k\)), dengan syarat konstanta tersebut tidak bernilai nol. Tujuan utama dari operasi ini adalah untuk mengubah suatu elemen tak-nol menjadi angka \(1\) utama.
                </p>

                <div class="kotak-notasi text-center my-3">
                    <span class="fs-5 fw-bold text-primary">$$\text{Notasi Operasi: } B_i \leftarrow kB_i \quad (\text{syarat: } k \neq 0)$$</span>
                </div>

                <p class="mb-4" style="text-align: justify;">
                    Penulisan di atas artinya elemen-elemen baru pada Baris ke-\(i\) diperoleh dari hasil kali elemen-elemen lama pada Baris ke-\(i\) dengan konstanta \(k\).
                </p>

                {{-- TIPS PENENTUAN RUMUS OPERASI --}}
                <div class="box-tips-modul mb-4">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i>TIPS PENENTUAN RUMUS OPERASI
                    </h6>
                    <p class="mb-2">
                        Penentuan baris target (\(i\)) dan konstanta pengali (\(k\)) secara sistematis dapat dilakukan dengan memperhatikan langkah-langkah berikut:
                    </p>
                    <ol class="mb-0 d-flex flex-column gap-2">
                        <li>
                            <strong>Menentukan Baris yang diubah (\(i\)):</strong> Tentukan baris yang memiliki elemen pembuka tak-nol untuk diubah menjadi angka \(1\) utama.
                        </li>
                        <li>
                            <strong>Menentukan Konstanta Pengali (\(k\)):</strong> Untuk mengubah suatu elemen menjadi angka \(1\), kalikan elemen tersebut dengan nilai kebalikannya. Jika elemen target bernilai \(a\), maka nilai konstanta pengalinya (\(k\)) adalah \(\frac{1}{a}\).
                            <ul class="mt-1 d-flex flex-column gap-1">
                                <li>Jika elemen pembuka adalah \(5\), kalikan baris tersebut dengan pengali \(\frac{1}{5}\).</li>
                                <li>Jika elemen pembuka adalah \(-3\), kalikan baris tersebut dengan pengali \(-\frac{1}{3}\).</li>
                                <li>Jika elemen pembuka berbentuk pecahan \(\frac{2}{3}\), kalikan baris tersebut dengan invers pecahannya, yaitu \(\frac{3}{2}\).</li>
                            </ul>
                        </li>
                    </ol>
                </div>

                {{-- LATIHAN 2 --}}
                <div class="box-aktivitas-modul" id="box-latihan-22-2">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Perkalian Baris dengan Konstanta Tak Nol</span>
                        <span id="badge-lat-22-2" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-4" style="text-align: justify;">
                            Ubahlah elemen pembuka baris ke-2 menjadi angka \(1\) utama. Lengkapi seluruh isian pada kedua soal sebelum menekan Periksa. Gunakan tanda / untuk pecahan, misalnya 2/3.
                        </p>

                        <div class="d-flex flex-column gap-4">
                            {{-- Soal 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">1. Perhatikan elemen pada Baris ke-2 dari matriks yang diperbesar berikut:</div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{cc|c} 1 & -2 & 3 \\ 0 & \color{red}{2} & 8 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="mb-2">
                                    <li>Baris yang akan diubah (\(B_i\)) adalah Baris ke-2</li>
                                    <li>Konstanta pengali berupa nilai kebalikan dari angka awal adalah \((k) = \frac{1}{2}\)</li>
                                </ul>
                                <div class="fst-italic fw-semibold text-primary mb-3">
                                    Maka Notasi Operasi baris kedua adalah \(B_2 \leftarrow \frac{1}{2}B_2\)
                                </div>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto">
                                    <div>\(B_2 \leftarrow \frac{1}{2}B_2\)</div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow \frac{1}{2}\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <span class="sel-tetap-obe">0</span>
                                            <span class="sel-tetap-obe">2</span>
                                            <span class="pemisah-aug-obe"><span class="sel-tetap-obe">8</span></span>
                                        </span>
                                        <span class="small text-muted">Kalikan \(\frac{1}{2}\) dengan elemen baris kedua</span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-2-1" class="input-sel-obe input-lat-22-2" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-2-2" class="input-sel-obe input-lat-22-2" data-kunci="1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-2-3" class="input-sel-obe input-lat-22-2" data-kunci="4" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mt-3 mb-2">Hasil matriks akhir setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">-2</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">3</span></div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" id="lat-22-2-4" class="input-sel-obe input-lat-22-2" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-2-5" class="input-sel-obe input-lat-22-2" data-kunci="1" placeholder="...">
                                            <div class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-2-6" class="input-sel-obe input-lat-22-2" data-kunci="4" placeholder="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Soal 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">2. Perhatikan matriks yang diperbesar berikut ini:</div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{cc|c} 1 & 2 & 5 \\ 0 & \color{red}{\frac{2}{3}} & 4 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="mb-2">
                                    <li>Baris yang akan diubah (\(B_i\)) adalah Baris ke-2</li>
                                    <li>Konstanta pengali berupa nilai kebalikan dari angka awal adalah \((k) = \frac{3}{2}\)</li>
                                </ul>
                                <div class="fst-italic fw-semibold text-primary mb-3">
                                    Maka Notasi Operasi baris kedua adalah \(B_2 \leftarrow \frac{3}{2}B_2\)
                                </div>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto">
                                    <div>\(B_2 \leftarrow \frac{3}{2}B_2\)</div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow \frac{3}{2}\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-2-7" class="input-sel-obe input-lat-22-2" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-2-8" class="input-sel-obe input-lat-22-2" data-kunci="2/3" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-2-9" class="input-sel-obe input-lat-22-2" data-kunci="4" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-2-10" class="input-sel-obe input-lat-22-2" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-2-11" class="input-sel-obe input-lat-22-2" data-kunci="1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-2-12" class="input-sel-obe input-lat-22-2" data-kunci="6" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mt-3 mb-2">Hasil matriks akhir setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">2</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" id="lat-22-2-13" class="input-sel-obe input-lat-22-2" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-2-14" class="input-sel-obe input-lat-22-2" data-kunci="1" placeholder="...">
                                            <div class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-2-15" class="input-sel-obe input-lat-22-2" data-kunci="6" placeholder="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-cek-lat-22-2" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihanBagian('22-2')">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat-22-2" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihanBagian('22-2')">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="fb-lat-22-2" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 3: 3. PENJUMLAHAN BARIS DENGAN KELIPATAN BARIS LAIN
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="3">
                <h5 class="fw-bold text-dark mb-3">3. Penjumlahan Baris dengan Kelipatan Baris Lain</h5>
                <p style="text-align: justify;">
                    Operasi ini dilakukan dengan menjumlahkan suatu baris dengan kelipatan dari baris lain. Tujuan utama operasi ini adalah mengeliminasi (mengubah menjadi nol) elemen tertentu pada sebuah matriks.
                </p>

                <div class="kotak-notasi text-center my-3">
                    <span class="fs-5 fw-bold text-primary">$$\text{Notasi Operasi: } B_i \leftarrow kB_j + B_i$$</span>
                </div>

                <p class="mb-3" style="text-align: justify;">
                    Penulisan di atas artinya elemen-elemen baru pada Baris ke-\(i\) diperoleh dengan mengalikan konstanta \(k\) dengan Baris ke-\(j\), lalu jumlahkan hasilnya ke Baris ke-\(i\) yang lama.
                </p>

                {{-- Catatan --}}
                <div class="box-tips-modul mb-4">
                    <div class="fw-bold text-dark mb-1">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i>Catatan:
                    </div>
                    <p class="mb-0" style="text-align: justify;">
                        Operasi ini adalah yang <strong>paling sering digunakan</strong> dalam proses pembentukan matriks eselon baris dan matriks eselon baris tereduksi.
                    </p>
                </div>

                {{-- TIPS PENENTUAN RUMUS OPERASI --}}
                <div class="box-tips-modul mb-4">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-lightbulb-fill text-warning me-1"></i>TIPS PENENTUAN RUMUS OPERASI
                    </h6>
                    <p class="mb-2">
                        Penentuan baris yang diubah (\(i\)), baris acuan (\(j\)), dan konstanta pengali (\(k\)) secara sistematis dapat dilakukan dengan memperhatikan langkah-langkah berikut:
                    </p>
                    <ol class="mb-0 d-flex flex-column gap-2">
                        <li>
                            <strong>Menentukan Baris yang Diubah (\(i\)):</strong> Tentukan baris yang memuat elemen untuk dieliminasi menjadi angka \(0\).
                        </li>
                        <li>
                            <strong>Menentukan Baris Acuan (\(j\)):</strong> Proses eliminasi elemen pada suatu kolom wajib menggunakan baris yang telah memiliki angka \(1\) utama pada kolom yang sama sebagai acuan.
                        </li>
                        <li>
                            <strong>Menentukan Konstanta Pengali (\(k\)):</strong> Konstanta pengali yang digunakan merupakan <strong>nilai lawan</strong> dari elemen yang akan dinolkan. Jika elemen yang akan diubah bernilai \(a\), maka nilai konstanta pengalinya (\(k\)) adalah \(-a\).
                        </li>
                    </ol>
                </div>

                {{-- LATIHAN 3 --}}
                <div class="box-aktivitas-modul" id="box-latihan-22-3">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Penjumlahan Baris dengan Kelipatan Baris Lain</span>
                        <span id="badge-lat-22-3" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>
                    <div class="p-4">
                        <p class="mb-3">Lengkapi seluruh isian pada kedua soal sebelum menekan Periksa. Gunakan tanda / untuk pecahan.</p>
                        <div class="d-flex flex-column gap-4">
                            {{-- Soal 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2" style="text-align: justify;">
                                    1. Perhatikan matriks yang diperbesar berikut ini. Ubahlah elemen pada Baris ke-3 Kolom ke-1 menjadi angka \(0\) dengan melengkapi bagian yang kosong pada langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 1 & 1 & 6 \\ 0 & 1 & 3 & 9 \\ \color{red}{2} & 1 & -1 & 3 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="mb-2">
                                    <li>Baris yang diubah (\(i\)) adalah Baris ke-3</li>
                                    <li>Baris acuan (\(j\)) adalah Baris ke-1</li>
                                    <li>Konstanta pengali berupa nilai lawan dari elemen yang akan dinolkan adalah \((k) = -2\)</li>
                                </ul>
                                <div class="fst-italic fw-semibold text-primary mb-3">
                                    Maka Notasi Operasi baris ketiga adalah \(B_3 \leftarrow -2B_1 + B_3\)
                                </div>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-3 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto">
                                    <div>\(B_3 \leftarrow -2B_1 + B_3\)</div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow -2\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="pemisah-aug-obe"><span class="sel-tetap-obe">6</span></span>
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-1" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            <input type="text" id="lat-22-3-2" class="input-sel-obe input-lat-22-3" data-kunci="1" placeholder="...">
                                            <input type="text" id="lat-22-3-3" class="input-sel-obe input-lat-22-3" data-kunci="-1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-4" class="input-sel-obe input-lat-22-3" data-kunci="3" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-5" class="input-sel-obe input-lat-22-3" data-kunci="-2" placeholder="...">
                                            <input type="text" id="lat-22-3-6" class="input-sel-obe input-lat-22-3" data-kunci="-2" placeholder="...">
                                            <input type="text" id="lat-22-3-7" class="input-sel-obe input-lat-22-3" data-kunci="-2" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-8" class="input-sel-obe input-lat-22-3" data-kunci="-12" placeholder="...">
                                            </span>
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-9" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            <input type="text" id="lat-22-3-10" class="input-sel-obe input-lat-22-3" data-kunci="1" placeholder="...">
                                            <input type="text" id="lat-22-3-11" class="input-sel-obe input-lat-22-3" data-kunci="-1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-12" class="input-sel-obe input-lat-22-3" data-kunci="3" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-13" class="input-sel-obe input-lat-22-3" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-3-14" class="input-sel-obe input-lat-22-3" data-kunci="-1" placeholder="...">
                                            <input type="text" id="lat-22-3-15" class="input-sel-obe input-lat-22-3" data-kunci="-3" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-16" class="input-sel-obe input-lat-22-3" data-kunci="-9" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mt-3 mb-2">Hasil matriks akhir setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">6</span></div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">0</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">3</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">9</span></div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" id="lat-22-3-17" class="input-sel-obe input-lat-22-3" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-3-18" class="input-sel-obe input-lat-22-3" data-kunci="-1" placeholder="...">
                                            <input type="text" id="lat-22-3-19" class="input-sel-obe input-lat-22-3" data-kunci="-3" placeholder="...">
                                            <div class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-20" class="input-sel-obe input-lat-22-3" data-kunci="-9" placeholder="...">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Soal 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2" style="text-align: justify;">
                                    2. Perhatikan matriks yang diperbesar berikut ini. Ubahlah elemen pada Baris ke-2 Kolom ke-1 menjadi angka \(0\) dengan melengkapi bagian yang kosong pada langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 2 & -1 & 4 \\ \color{red}{\frac{1}{2}} & 3 & 1 & 4 \\ 0 & 1 & 3 & 5 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="mb-2">
                                    <li>Baris yang diubah (\(i\)) adalah Baris ke-2</li>
                                    <li>Baris acuan (\(j\)) adalah Baris ke-1</li>
                                    <li>Konstanta pengali berupa nilai lawan dari elemen yang akan dinolkan \((k) = -\frac{1}{2}\)</li>
                                </ul>
                                <div class="fst-italic fw-semibold text-primary mb-3">
                                    Maka Notasi Operasi baris kedua adalah \(B_2 \leftarrow -\frac{1}{2}B_1 + B_2\)
                                </div>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto">
                                    <div>\(B_2 \leftarrow -\frac{1}{2}B_1 + B_2\)</div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow -\frac{1}{2}\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">2</span>
                                            <span class="sel-tetap-obe">-1</span>
                                            <span class="pemisah-aug-obe"><span class="sel-tetap-obe">4</span></span>
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-21" class="input-sel-obe input-lat-22-3" data-kunci="1/2" placeholder="...">
                                            <input type="text" id="lat-22-3-22" class="input-sel-obe input-lat-22-3" data-kunci="3" placeholder="...">
                                            <input type="text" id="lat-22-3-23" class="input-sel-obe input-lat-22-3" data-kunci="1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-24" class="input-sel-obe input-lat-22-3" data-kunci="4" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-25" class="input-sel-obe input-lat-22-3" data-kunci="-1/2" placeholder="...">
                                            <input type="text" id="lat-22-3-26" class="input-sel-obe input-lat-22-3" data-kunci="-1" placeholder="...">
                                            <input type="text" id="lat-22-3-27" class="input-sel-obe input-lat-22-3" data-kunci="1/2" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-28" class="input-sel-obe input-lat-22-3" data-kunci="-2" placeholder="...">
                                            </span>
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-29" class="input-sel-obe input-lat-22-3" data-kunci="1/2" placeholder="...">
                                            <input type="text" id="lat-22-3-30" class="input-sel-obe input-lat-22-3" data-kunci="3" placeholder="...">
                                            <input type="text" id="lat-22-3-31" class="input-sel-obe input-lat-22-3" data-kunci="1" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-32" class="input-sel-obe input-lat-22-3" data-kunci="4" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            <input type="text" id="lat-22-3-33" class="input-sel-obe input-lat-22-3" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-3-34" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            <input type="text" id="lat-22-3-35" class="input-sel-obe input-lat-22-3" data-kunci="3/2" placeholder="...">
                                            <span class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-36" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            </span>
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mt-3 mb-2">Hasil matriks akhir setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">2</span>
                                            <span class="sel-tetap-obe">-1</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">4</span></div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <input type="text" id="lat-22-3-37" class="input-sel-obe input-lat-22-3" data-kunci="0" placeholder="...">
                                            <input type="text" id="lat-22-3-38" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            <input type="text" id="lat-22-3-39" class="input-sel-obe input-lat-22-3" data-kunci="3/2" placeholder="...">
                                            <div class="pemisah-aug-obe">
                                                <input type="text" id="lat-22-3-40" class="input-sel-obe input-lat-22-3" data-kunci="2" placeholder="...">
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="sel-tetap-obe">0</span>
                                            <span class="sel-tetap-obe">1</span>
                                            <span class="sel-tetap-obe">3</span>
                                            <div class="pemisah-aug-obe"><span class="sel-tetap-obe">5</span></div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-cek-lat-22-3" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihanBagian('22-3')">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat-22-3" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihanBagian('22-3')">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="fb-lat-22-3" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 4: AKTIVITAS 2.1 OPERASI BARIS ELEMENTER (NO. 1 - 5)
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="4">
                <div class="box-aktivitas-modul" id="box-aktivitas-21">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-journal-text me-2"></i>Aktivitas 2.1 Operasi Baris Elementer</span>
                        <div class="d-flex align-items-center gap-2">
                            <span id="badge-nilai-akt21" class="badge bg-dark text-white d-none">Nilai: 0</span>
                            <span id="badge-status-akt21" class="badge bg-success text-white d-none">
                                <i class="bi bi-check-circle-fill me-1"></i>Selesai
                            </span>
                        </div>
                    </div>

                    <div class="p-4">
                        <p class="mb-3" style="text-align: justify;">
                            Tentukan notasi OBE dan hasil perhitungan pada setiap soal. Lengkapi seluruh isian pada kelima soal sebelum menekan Periksa. Gunakan tombol simbol di samping kolom notasi jika diperlukan. Nilai minimal untuk menyelesaikan aktivitas adalah 70.
                        </p>

                        <div class="d-flex flex-column gap-4">
                            {{-- SOAL 1 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">
                                    1. Pertukarkan Baris ke-1 dengan baris lain yang memiliki elemen pembuka \(1\) dengan melengkapi langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 0 & 2 & -1 & 4 \\ 3 & -1 & 5 & 2 \\ 1 & 4 & 2 & 7 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Tentukan dua baris (\(B_i\) dan \(B_j\)) yang harus ditukar posisinya:</p>
                                <ul class="d-flex flex-column gap-2 mb-3">
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris ke-</span>
                                        <input type="text" id="akt21-s1-b1" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="1" style="width: 48px;" placeholder="...">
                                        <span>ditukar dengan Baris ke-</span>
                                        <input type="text" id="akt21-s1-b2" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="3" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Maka Notasi Operasinya adalah</span>
                                        <input type="text" id="akt21-s1-notasi" class="input-sel-obe input-akt21" data-tipe="notasi" data-kunci="B1<->B3|B3<->B1" style="width: 155px;" placeholder="...">
                                        <span class="d-inline-flex align-items-center gap-1 bilah-simbol-soal-akt21">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pertukaran baris" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s1-notasi', ' <-> ')"><code><-></code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan panah operasi" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s1-notasi', ' <- ')"><code><-</code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pecahan" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s1-notasi', '/')"><code>/</code></button>
                                        </span>
                                    </li>
                                </ul>

                                <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        @php
                                            $m1 = [[1, 4, 2, 7], [3, -1, 5, 2], [0, 2, -1, 4]];
                                        @endphp
                                        @foreach ($m1 as $r => $baris)
                                            <div class="d-flex align-items-center gap-2">
                                                @foreach ($baris as $c => $val)
                                                    <div class="{{ $c === 3 ? 'pemisah-aug-obe' : '' }}">
                                                        <input type="text" id="akt21-s1-m-{{ $r }}-{{ $c }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- SOAL 2 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">
                                    2. Ubahlah elemen pembuka pada Baris ke-2 menjadi angka \(1\) utama dengan melengkapi langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 3 & -4 & 7 \\ 0 & -3 & 6 & -9 \\ 2 & 1 & 5 & 4 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="d-flex flex-column gap-2 mb-3">
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris yang akan diubah (\(B_i\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s2-bi" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="2" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Konstanta pengali berupa nilai kebalikan dari angka awal adalah \((k) =\)</span>
                                        <input type="text" id="akt21-s2-k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-1/3" style="width: 72px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Maka Notasi Operasinya adalah</span>
                                        <input type="text" id="akt21-s2-notasi" class="input-sel-obe input-akt21" data-tipe="notasi" data-kunci="B2<--1/3B2|B2<-(-1/3)B2" style="width: 175px;" placeholder="...">
                                        <span class="d-inline-flex align-items-center gap-1 bilah-simbol-soal-akt21">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pertukaran baris" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s2-notasi', ' <-> ')"><code><-></code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan panah operasi" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s2-notasi', ' <- ')"><code><-</code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pecahan" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s2-notasi', '/')"><code>/</code></button>
                                        </span>
                                    </li>
                                </ul>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <input type="text" id="akt21-s2-l1k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-1/3" style="width: 68px;" placeholder="...">
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([0, -3, 6, -9] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s2-l1-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([0, 1, -2, 3] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s2-l2-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        @php
                                            $m2 = [[1, 3, -4, 7], [0, 1, -2, 3], [2, 1, 5, 4]];
                                        @endphp
                                        @foreach ($m2 as $r => $baris)
                                            <div class="d-flex align-items-center gap-2">
                                                @foreach ($baris as $c => $val)
                                                    <div class="{{ $c === 3 ? 'pemisah-aug-obe' : '' }}">
                                                        <input type="text" id="akt21-s2-m-{{ $r }}-{{ $c }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- SOAL 3 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">
                                    3. Ubahlah elemen pembuka pada Baris ke-2 menjadi angka \(1\) utama dengan melengkapi langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 2 & -1 & 5 \\ 0 & -\frac{3}{4} & 3 & -6 \\ -2 & 1 & 4 & 8 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="d-flex flex-column gap-2 mb-3">
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris yang akan diubah (\(B_i\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s3-bi" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="2" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Konstanta pengali berupa nilai kebalikan dari angka awal adalah \((k) =\)</span>
                                        <input type="text" id="akt21-s3-k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-4/3" style="width: 72px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Maka Notasi Operasinya adalah</span>
                                        <input type="text" id="akt21-s3-notasi" class="input-sel-obe input-akt21" data-tipe="notasi" data-kunci="B2<--4/3B2|B2<-(-4/3)B2" style="width: 175px;" placeholder="...">
                                        <span class="d-inline-flex align-items-center gap-1 bilah-simbol-soal-akt21">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pertukaran baris" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s3-notasi', ' <-> ')"><code><-></code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan panah operasi" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s3-notasi', ' <- ')"><code><-</code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pecahan" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s3-notasi', '/')"><code>/</code></button>
                                        </span>
                                    </li>
                                </ul>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <input type="text" id="akt21-s3-l1k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-4/3" style="width: 68px;" placeholder="...">
                                        <span class="kurung-baris-tunggal">
                                            @foreach (['0', '-3/4', '3', '-6'] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s3-l1-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([0, 1, -4, 8] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s3-l2-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        @php
                                            $m3 = [[1, 2, -1, 5], [0, 1, -4, 8], [-2, 1, 4, 8]];
                                        @endphp
                                        @foreach ($m3 as $r => $baris)
                                            <div class="d-flex align-items-center gap-2">
                                                @foreach ($baris as $c => $val)
                                                    <div class="{{ $c === 3 ? 'pemisah-aug-obe' : '' }}">
                                                        <input type="text" id="akt21-s3-m-{{ $r }}-{{ $c }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- SOAL 4 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">
                                    4. Ubahlah elemen pada Baris ke-2 Kolom ke-1 menjadi angka \(0\) dengan melengkapi langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 4 & 2 & 7 \\ 3 & -2 & 1 & 5 \\ 0 & 1 & 3 & -1 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="d-flex flex-column gap-2 mb-3">
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris yang diubah (\(i\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s4-bi" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="2" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris acuan (\(j\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s4-bj" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="1" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Konstanta pengali berupa nilai lawan dari elemen yang akan dinolkan \((k) =\)</span>
                                        <input type="text" id="akt21-s4-k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-3" style="width: 64px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Maka Notasi Operasinya adalah</span>
                                        <input type="text" id="akt21-s4-notasi" class="input-sel-obe input-akt21" data-tipe="notasi" data-kunci="B2<--3B1+B2|B2<-B2-3B1|B2<-B2+(-3)B1" style="width: 185px;" placeholder="...">
                                        <span class="d-inline-flex align-items-center gap-1 bilah-simbol-soal-akt21">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pertukaran baris" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s4-notasi', ' <-> ')"><code><-></code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan panah operasi" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s4-notasi', ' <- ')"><code><-</code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pecahan" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s4-notasi', '/')"><code>/</code></button>
                                        </span>
                                    </li>
                                </ul>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-2 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <input type="text" id="akt21-s4-l1k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="-3" style="width: 58px;" placeholder="...">
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([1, 4, 2, 7] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s4-l1a-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([3, -2, 1, 5] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s4-l1b-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([-3, -12, -6, -21] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s4-l2a-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([3, -2, 1, 5] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s4-l2b-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_2 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([0, -14, -5, -16] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s4-l3-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        @php
                                            $m4 = [[1, 4, 2, 7], [0, -14, -5, -16], [0, 1, 3, -1]];
                                        @endphp
                                        @foreach ($m4 as $r => $baris)
                                            <div class="d-flex align-items-center gap-2">
                                                @foreach ($baris as $c => $val)
                                                    <div class="{{ $c === 3 ? 'pemisah-aug-obe' : '' }}">
                                                        <input type="text" id="akt21-s4-m-{{ $r }}-{{ $c }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                            {{-- SOAL 5 --}}
                            <div class="p-3 p-md-4 rounded-4 border bg-light">
                                <div class="fw-bold mb-2">
                                    5. Ubahlah elemen pada Baris ke-3 Kolom ke-1 menjadi angka \(0\) dengan melengkapi langkah penyelesaian di bawahnya.
                                </div>
                                <div class="text-center my-2">
                                    $$\left[\begin{array}{ccc|c} 1 & 6 & 2 & -3 \\ 0 & 5 & 1 & 4 \\ -\frac{2}{3} & 3 & 4 & 2 \end{array}\right]$$
                                </div>
                                <p class="mb-2">Komponen operasi baris yang digunakan adalah sebagai berikut:</p>
                                <ul class="d-flex flex-column gap-2 mb-3">
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris yang diubah (\(i\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s5-bi" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="3" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Baris acuan (\(j\)) adalah Baris ke-</span>
                                        <input type="text" id="akt21-s5-bj" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="1" style="width: 48px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Konstanta pengali berupa nilai lawan dari elemen yang akan dinolkan \((k) =\)</span>
                                        <input type="text" id="akt21-s5-k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="2/3" style="width: 68px;" placeholder="...">
                                    </li>
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <span>Maka Notasi Operasinya adalah</span>
                                        <input type="text" id="akt21-s5-notasi" class="input-sel-obe input-akt21" data-tipe="notasi" data-kunci="B3<-2/3B1+B3|B3<-B3+2/3B1" style="width: 185px;" placeholder="...">
                                        <span class="d-inline-flex align-items-center gap-1 bilah-simbol-soal-akt21">
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pertukaran baris" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s5-notasi', ' <-> ')"><code><-></code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan panah operasi" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s5-notasi', ' <- ')"><code><-</code></button>
                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2 fw-semibold" title="Sisipkan pecahan" onmousedown="event.preventDefault()" onclick="sisipkanKeTarget('akt21-s5-notasi', '/')"><code>/</code></button>
                                        </span>
                                    </li>
                                </ul>

                                <div class="fw-semibold mb-2">Lengkapi isian langkah operasi perhitungan Baris ke-3 yang baru:</div>
                                <div class="d-flex flex-column gap-2 ps-2 overflow-auto mb-3">
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow\)</span>
                                        <input type="text" id="akt21-s5-l1k" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="2/3" style="width: 64px;" placeholder="...">
                                        <span class="kurung-baris-tunggal">
                                            @foreach ([1, 6, 2, -3] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s5-l1a-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach (['-2/3', '3', '4', '2'] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s5-l1b-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach (['2/3', '4', '4/3', '-2'] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s5-l2a-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                        <span class="fw-bold">+</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach (['-2/3', '3', '4', '2'] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s5-l2b-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="d-flex flex-nowrap align-items-center gap-2">
                                        <span>\(B_3 \leftarrow\)</span>
                                        <span class="kurung-baris-tunggal">
                                            @foreach (['0', '7', '16/3', '0'] as $idx => $val)
                                                <span class="{{ $idx === 3 ? 'pemisah-aug-obe' : '' }}">
                                                    <input type="text" id="akt21-s5-l3-{{ $idx }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                </span>
                                            @endforeach
                                        </span>
                                    </div>
                                </div>

                                <div class="fw-semibold mb-2">Hasil matriks setelah operasi:</div>
                                <div class="overflow-auto py-1">
                                    <div class="kurung-matriks-isian">
                                        @php
                                            $m5 = [['1', '6', '2', '-3'], ['0', '5', '1', '4'], ['0', '7', '16/3', '0']];
                                        @endphp
                                        @foreach ($m5 as $r => $baris)
                                            <div class="d-flex align-items-center gap-2">
                                                @foreach ($baris as $c => $val)
                                                    <div class="{{ $c === 3 ? 'pemisah-aug-obe' : '' }}">
                                                        <input type="text" id="akt21-s5-m-{{ $r }}-{{ $c }}" class="input-sel-obe input-akt21" data-tipe="angka" data-kunci="{{ $val }}" placeholder="...">
                                                    </div>
                                                @endforeach
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Kunci Jawaban Aktivitas 2.1 (Tampil setelah nilai >= 70) --}}
                        <div id="kunci-aktivitas-21" class="d-none mt-4 p-4 rounded-4 border border-success-subtle bg-success-subtle bg-opacity-25">
                            <h6 class="fw-bold text-success mb-2">
                                <i class="bi bi-key-fill me-1"></i>Kunci Jawaban Aktivitas 2.1
                            </h6>
                            <ol class="small mb-0 ps-3 d-flex flex-column gap-2 text-dark">
                                <li>
                                    <strong>Pertukaran Baris:</strong> Baris ke-<strong>1</strong> ditukar dengan Baris ke-<strong>3</strong> • Notasi: <code>B1 <-> B3</code> • Matriks hasil: Baris 1 \(= [1, 4, 2 \mid 7]\), Baris 2 \(= [3, -1, 5 \mid 2]\), Baris 3 \(= [0, 2, -1 \mid 4]\).
                                </li>
                                <li>
                                    <strong>Perkalian Konstanta Tak Nol:</strong> \(B_i = \mathbf{2}\), \(k = \mathbf{-1/3}\) • Notasi: <code>B2 <- -1/3 B2</code> • Baris 2 baru \(= [0, 1, -2 \mid 3]\).
                                </li>
                                <li>
                                    <strong>Perkalian Konstanta Tak Nol (Pecahan):</strong> \(B_i = \mathbf{2}\), \(k = \mathbf{-4/3}\) • Notasi: <code>B2 <- -4/3 B2</code> • Baris 2 baru \(= [0, 1, -4 \mid 8]\).
                                </li>
                                <li>
                                    <strong>Penjumlahan Kelipatan Baris:</strong> \(i = \mathbf{2}\), \(j = \mathbf{1}\), \(k = \mathbf{-3}\) • Notasi: <code>B2 <- -3B1 + B2</code> • Baris 2 baru \(= [0, -14, -5 \mid -16]\).
                                </li>
                                <li>
                                    <strong>Penjumlahan Kelipatan Baris (Pecahan):</strong> \(i = \mathbf{3}\), \(j = \mathbf{1}\), \(k = \mathbf{2/3}\) • Notasi: <code>B3 <- 2/3 B1 + B3</code> • Baris 3 baru \(= [0, 7, 16/3 \mid 0]\).
                                </li>
                            </ol>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-periksa-akt21" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekAktivitas21()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Aktivitas 2.1
                            </button>
                            <button type="button" id="btn-ulang-akt21" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangAktivitas21()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="feedback-aktivitas-21" class="small fw-semibold ms-2"></span>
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
                    <button type="submit" id="btn-selesai-subbab22" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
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
    const keyLat22 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_22';
    const keyAkt21 = 'obe_aktivitas_u{{ auth()->id() }}_s{{ $subbab->id }}_21';

    let statusLatihan = { '22-1': false, '22-2': false, '22-3': false };
    let aktivitas21Selesai = false;

    const sinkronLatihan22 = {};
    for (const kode of Object.keys(statusLatihan)) {
        const urlLatihan = new URL({{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'latihan'])) }});
        urlLatihan.searchParams.set('blok', kode);
        sinkronLatihan22[kode] = buatSinkronIsian({
            url: urlLatihan.toString(),
            key: keyLat22 + '_' + kode,
            boxId: 'box-latihan-' + kode,
            pulihkanHasil: () => {
                statusLatihan[kode] = true;
                kunciLatihanBagian(kode);
            },
            selesai: () => statusLatihan[kode]
        });
    }

    const sinkronAktivitas21 = buatSinkronIsian({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'aktivitas'])) }},
        key: keyAkt21,
        boxId: 'box-aktivitas-21',
        pulihkanHasil: hasil => {
            if (window.OBEduMath?.siap()) {
                document.querySelectorAll('.input-akt21').forEach(inp => {
                    const valid = inp.dataset.tipe === 'notasi'
                        ? cocokNotasiObe(inp.value, inp.dataset.kunci)
                        : cocokAngkaObe(inp.value, inp.dataset.kunci);
                    inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
                    inp.classList.add(...(valid ? ['border-success', 'bg-success-subtle'] : ['border-danger', 'bg-danger-subtle']));
                });
            }
            aktivitas21Selesai = true;
            kunciTampilanAktivitas21(hasil.nilai);
        },
        selesai: () => aktivitas21Selesai
    });

    document.addEventListener('DOMContentLoaded', function () {
        mulaiSinkronSubbab([...Object.values(sinkronLatihan22), sinkronAktivitas21], 'btn-selesai-subbab22', perbaruiTombolLanjutSubbab22);
    });

    function perbaruiTombolLanjutSubbab22() {
        const btn = document.getElementById('btn-selesai-subbab22');
        if (!btn) return;

        const semuaLatihanOk = statusLatihan['22-1'] && statusLatihan['22-2'] && statusLatihan['22-3'];
        if (semuaLatihanOk && aktivitas21Selesai) {
            btn.disabled = false;
            btn.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        } else {
            btn.disabled = true;
            btn.className = 'btn btn-secondary rounded-3 fw-semibold px-4';
            btn.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Selesaikan Seluruh Latihan & Aktivitas (Nilai ≥ 70) untuk Lanjut';
        }
    }

    function cocokAngkaObe(inputVal, kunciVal) {
        return window.OBEduMath.cocokAngka(inputVal, kunciVal);
    }

    function pastikanMathObeSiap(feedbackId) {
        if (window.OBEduMath?.siap()) return true;

        const fb = document.getElementById(feedbackId);
        if (fb) {
            fb.className = 'small fw-semibold ms-2 text-danger';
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
       LATIHAN 1, 2, DAN 3
       ===================================================================== */
    function cekLatihanBagian(kode) {
        if (statusLatihan[kode]) return;
        if (!pastikanMathObeSiap('fb-lat-' + kode)) return;

        const inputs = document.querySelectorAll('.input-lat-' + kode);
        if (!isianLengkap(inputs, 'fb-lat-' + kode)) return;
        const fb = document.getElementById('fb-lat-' + kode);
        const btnUlang = document.getElementById('btn-ulang-lat-' + kode);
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
            statusLatihan[kode] = true;
            const jawaban = Object.fromEntries(Array.from(inputs).map(inp => [inp.id, inp.value]));
            try { localStorage.setItem(keyLat22 + '_' + kode, JSON.stringify({ selesai: true, jawaban })); } catch (e) {}
            sinkronLatihan22[kode].catat(true);
            kunciLatihanBagian(kode);
            perbaruiTombolLanjutSubbab22();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada isian yang belum tepat (ditandai merah). Tekan <strong>Ulang</strong> untuk memperbaiki.';
            sinkronLatihan22[kode].catat(true);
        }
    }

    function ulangLatihanBagian(kode) {
        if (statusLatihan[kode]) return;
        document.querySelectorAll('.input-lat-' + kode).forEach(inp => {
            if (inp.dataset.benar !== 'true') {
                inp.value = '';
                inp.disabled = false;
                inp.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-lat-' + kode).classList.add('d-none');
        document.getElementById('fb-lat-' + kode).innerHTML = '';
        sinkronLatihan22[kode].catat();
    }

    function kunciLatihanBagian(kode) {
        document.querySelectorAll('.input-lat-' + kode).forEach(inp => {
            inp.value = inp.dataset.kunci;
            inp.disabled = true;
            inp.classList.remove('border-danger', 'bg-danger-subtle');
            inp.classList.add('border-success', 'bg-success-subtle');
        });
        document.getElementById('btn-cek-lat-' + kode).classList.add('d-none');
        document.getElementById('btn-ulang-lat-' + kode).classList.add('d-none');
        document.getElementById('badge-lat-' + kode).classList.remove('d-none');

        const fb = document.getElementById('fb-lat-' + kode);
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan selesai dan jawaban tersimpan!';
    }



    /* =====================================================================
       AKTIVITAS 2.1 (NO. 1 - 5)
       ===================================================================== */
    function sisipkanKeTarget(targetId, teks) {
        if (aktivitas21Selesai) return;
        const el = document.getElementById(targetId);
        if (!el || el.disabled) return;

        const start = el.selectionStart ?? el.value.length;
        const end = el.selectionEnd ?? el.value.length;
        el.value = el.value.substring(0, start) + teks + el.value.substring(end);
        el.focus();
        el.selectionStart = el.selectionEnd = start + teks.length;
        sinkronAktivitas21.catat();
    }

    function cekAktivitas21() {
        if (aktivitas21Selesai) return;
        if (!pastikanMathObeSiap('feedback-aktivitas-21')) return;

        const inputs = document.querySelectorAll('.input-akt21');
        if (!isianLengkap(inputs, 'feedback-aktivitas-21')) return;
        let total = inputs.length;
        let benar = 0;

        inputs.forEach(inp => {
            inp.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle');
            const valid = inp.dataset.tipe === 'notasi'
                ? cocokNotasiObe(inp.value, inp.dataset.kunci)
                : cocokAngkaObe(inp.value, inp.dataset.kunci);

            if (valid) {
                inp.classList.add('border-success', 'bg-success-subtle');
                inp.dataset.benar = 'true';
                inp.disabled = true;
                benar++;
            } else {
                inp.classList.add('border-danger', 'bg-danger-subtle');
                inp.dataset.benar = 'false';
            }
        });

        const nilai = Math.round((benar / total) * 100);
        const fb = document.getElementById('feedback-aktivitas-21');
        const btnUlang = document.getElementById('btn-ulang-akt21');

        if (nilai >= 70) {
            aktivitas21Selesai = true;
            const jawaban = {};
            inputs.forEach(inp => { jawaban[inp.id] = inp.value; });

            try {
                localStorage.setItem(keyAkt21, JSON.stringify({
                    selesai: true,
                    nilai: nilai,
                    jawaban: jawaban
                }));
            } catch (e) {}

            kunciTampilanAktivitas21(nilai);
            perbaruiTombolLanjutSubbab22();
        } else {
            btnUlang.classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-x-circle-fill me-1"></i>Nilai Anda: <strong>${nilai} / 100</strong> (di bawah 70). Tekan <strong>Ulang</strong> untuk memperbaiki kotak yang berwarna merah.`;
        }
        sinkronAktivitas21.catat(true);
    }

    function ulangAktivitas21() {
        if (aktivitas21Selesai) return;
        document.querySelectorAll('.input-akt21').forEach(inp => {
            if (inp.dataset.benar !== 'true') {
                inp.value = '';
                inp.disabled = false;
                inp.classList.remove('border-danger', 'bg-danger-subtle');
            }
        });
        document.getElementById('btn-ulang-akt21').classList.add('d-none');
        document.getElementById('feedback-aktivitas-21').innerHTML = '';
        sinkronAktivitas21.catat();
    }

    function kunciTampilanAktivitas21(nilai) {
        document.querySelectorAll('.input-akt21').forEach(inp => {
            inp.disabled = true;
        });

        document.querySelectorAll('.bilah-simbol-soal-akt21').forEach(el => {
            el.classList.add('d-none');
        });

        document.getElementById('btn-periksa-akt21').classList.add('d-none');
        document.getElementById('btn-ulang-akt21').classList.add('d-none');

        const badgeNilai = document.getElementById('badge-nilai-akt21');
        badgeNilai.textContent = `Nilai: ${nilai} / 100`;
        badgeNilai.classList.remove('d-none');

        document.getElementById('badge-status-akt21').classList.remove('d-none');

        const kotakKunci = document.getElementById('kunci-aktivitas-21');
        kotakKunci.classList.remove('d-none');
        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([kotakKunci]);
        }

        const fb = document.getElementById('feedback-aktivitas-21');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i>Aktivitas 2.1 selesai dan tersimpan dengan nilai <strong>${nilai} / 100</strong>! Kunci jawaban telah ditampilkan di atas.`;
    }

</script>
@endpush