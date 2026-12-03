@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .kurung-matriks-display {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px 18px;
            background-color: #ffffff;
        }
        .kurung-matriks-display::before,
        .kurung-matriks-display::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 10px;
            border-top: 2.5px solid #0f172a;
            border-bottom: 2.5px solid #0f172a;
            pointer-events: none;
        }
        .kurung-matriks-display::before {
            left: 0;
            border-left: 2.5px solid #0f172a;
        }
        .kurung-matriks-display::after {
            right: 0;
            border-right: 2.5px solid #0f172a;
        }
        .sel-matriks-orientasi {
            width: 44px;
            height: 36px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
        }
        .sorot-baris-1 {
            background-color: #dbeafe;
            border: 1.5px solid #2563eb;
            color: #1d4ed8;
        }
        .sorot-kolom-1 {
            background-color: #fef3c7;
            border: 1.5px solid #f59e0b;
            color: #b45309;
        }
        .sorot-irisan {
            background: linear-gradient(135deg, #dbeafe 50%, #fef3c7 50%);
            border: 2px solid #2563eb;
            color: #0f172a;
        }
        .pemisah-matriks-display {
            border-left: 2px solid #334155;
            padding-left: 12px;
            margin-left: 6px;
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
                <p style="text-align: justify;">
                    Secara definisi, <strong>Operasi Baris Elementer (OBE)</strong> merupakan serangkaian operasi dasar yang diterapkan pada baris-baris suatu matriks.
                </p>

                <p style="text-align: justify;">
                    Sebelum menerapkan operasi tersebut, penting untuk memahami orientasi struktur dari sebuah matriks. Secara visual, matriks tersusun dari elemen-elemen (angka) yang membentuk formasi horizontal dan vertikal:
                </p>

                <div class="row g-4 align-items-center my-3">
                    <div class="col-lg-7">
                        <ul class="d-flex flex-column gap-3 mb-0">
                            <li style="text-align: justify;">
                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle me-1">Horizontal</span>
                                <strong>Baris (<em>Row</em>):</strong> Susunan elemen-elemen matriks yang berderet secara horizontal (mendatar).
                            </li>
                            <li style="text-align: justify;">
                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle me-1">Vertikal</span>
                                <strong>Kolom (<em>Column</em>):</strong> Susunan elemen-elemen matriks yang berderet secara vertikal (menurun).
                            </li>
                        </ul>

                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold" onclick="sorotOrientasi('baris')">
                                <i class="bi bi-arrow-left-right me-1"></i>Sorot Baris ke-1
                            </button>
                            <button type="button" class="btn btn-outline-warning text-dark btn-sm rounded-3 fw-semibold" onclick="sorotOrientasi('kolom')">
                                <i class="bi bi-arrow-down-up me-1"></i>Sorot Kolom ke-1
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold" onclick="sorotOrientasi('keduanya')">
                                Tampilkan Keduanya
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-5 text-center">
                        <div class="p-3 rounded-4 border bg-light d-inline-block shadow-sm">
                            <div class="kurung-matriks-display">
                                {{-- Baris 1 --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sel-matriks-orientasi sel-b1 sel-k1 sorot-irisan">2</span>
                                    <span class="sel-matriks-orientasi sel-b1 sorot-baris-1">-5</span>
                                    <span class="sel-matriks-orientasi sel-b1 sorot-baris-1">3</span>
                                    <div class="pemisah-matriks-display">
                                        <span class="sel-matriks-orientasi sel-b1 sorot-baris-1">8</span>
                                    </div>
                                </div>
                                {{-- Baris 2 --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sel-matriks-orientasi sel-k1 sorot-kolom-1">4</span>
                                    <span class="sel-matriks-orientasi">0</span>
                                    <span class="sel-matriks-orientasi">-1</span>
                                    <div class="pemisah-matriks-display">
                                        <span class="sel-matriks-orientasi">6</span>
                                    </div>
                                </div>
                                {{-- Baris 3 --}}
                                <div class="d-flex align-items-center gap-2">
                                    <span class="sel-matriks-orientasi sel-k1 sorot-kolom-1">-7</span>
                                    <span class="sel-matriks-orientasi">2</span>
                                    <span class="sel-matriks-orientasi">9</span>
                                    <div class="pemisah-matriks-display">
                                        <span class="sel-matriks-orientasi">-4</span>
                                    </div>
                                </div>
                            </div>
                            <div class="small text-muted mt-2" id="keterangan-orientasi">
                                Sorotan biru: <strong>Baris ke-1</strong> (horizontal) • Sorotan kuning: <strong>Kolom ke-1</strong> (vertikal)
                            </div>
                        </div>
                    </div>
                </div>

                <p class="mt-4" style="text-align: justify;">
                    Tujuan utama dilakukannya operasi ini adalah untuk mengubah matriks menjadi <strong>bentuk eselon baris</strong> atau <strong>eselon baris tereduksi</strong>, sehingga penyelesaian (solusi) dari Sistem Persamaan Linear dapat ditentukan dengan lebih mudah dan sistematis.
                </p>

                <div class="row g-4 my-3">
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border bg-light text-center">
                            <div class="overflow-auto py-2">
                                $$\left[\begin{array}{ccc|c} 1 & 4 & -3 & 7 \\ 0 & 1 & 6 & 2 \\ 0 & 0 & 1 & 5 \end{array}\right]$$
                            </div>
                            <div class="fw-semibold fst-italic text-primary small mt-1">Eselon Baris</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="h-100 p-4 rounded-4 border bg-light text-center">
                            <div class="overflow-auto py-2">
                                $$\left[\begin{array}{ccc|c} 1 & 0 & 0 & 4 \\ 0 & 1 & 0 & -2 \\ 0 & 0 & 1 & 3 \end{array}\right]$$
                            </div>
                            <div class="fw-semibold fst-italic text-success small mt-1">Eselon Baris Tereduksi</div>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4 border border-primary-subtle bg-primary-subtle bg-opacity-25 mt-4">
                    <div class="d-flex align-items-start gap-3">
                        <i class="bi bi-info-circle-fill text-primary fs-4 mt-1"></i>
                        <p class="mb-0 text-dark" style="text-align: justify;">
                            <strong>Prinsip Ekuivalensi OBE:</strong> OBE tidak akan mengubah himpunan penyelesaian dari Sistem Persamaan Linear. Meskipun elemen-elemen di dalam matriksnya diubah melalui operasi ini, solusi akhirnya \((x, y, z)\) dipastikan tetap sama.
                        </p>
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
                        <i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function sorotOrientasi(mode) {
        const semuaSel = document.querySelectorAll('.sel-matriks-orientasi');
        const ket = document.getElementById('keterangan-orientasi');

        semuaSel.forEach(sel => {
            sel.classList.remove('sorot-baris-1', 'sorot-kolom-1', 'sorot-irisan');
            const isB1 = sel.classList.contains('sel-b1');
            const isK1 = sel.classList.contains('sel-k1');

            if (mode === 'baris' && isB1) {
                sel.classList.add('sorot-baris-1');
            } else if (mode === 'kolom' && isK1) {
                sel.classList.add('sorot-kolom-1');
            } else if (mode === 'keduanya') {
                if (isB1 && isK1) sel.classList.add('sorot-irisan');
                else if (isB1) sel.classList.add('sorot-baris-1');
                else if (isK1) sel.classList.add('sorot-kolom-1');
            }
        });

        if (mode === 'baris') {
            ket.innerHTML = 'Sorotan biru: <strong>Baris ke-1</strong> — elemen berderet mendatar \([2,\; -5,\; 3 \mid 8]\).';
        } else if (mode === 'kolom') {
            ket.innerHTML = 'Sorotan kuning: <strong>Kolom ke-1</strong> — elemen berderet menurun \([2,\; 4,\; -7]^T\).';
        } else {
            ket.innerHTML = 'Sorotan biru: <strong>Baris ke-1</strong> (horizontal) • Sorotan kuning: <strong>Kolom ke-1</strong> (vertikal)';
        }
    }
</script>
@endpush