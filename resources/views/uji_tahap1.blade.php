@extends('layouts.pembelajaran')

@section('judul_halaman', 'Uji Integrasi Tahap 1 - Pembelajaran OBE')

@section('sidebar_kurikulum')
    <h6 class="fw-bold text-uppercase text-muted mb-3">Struktur Kurikulum</h6>
    <div class="mb-3">
        <div class="fw-semibold small text-primary mb-1">Bab 1: Sistem Persamaan Linear</div>
        <a href="#" class="nav-subbab aktif">
            <span>1.1 Persamaan Linear</span>
            <i class="bi bi-play-circle-fill"></i>
        </a>
        <a href="#" class="nav-subbab terkunci">
            <span>1.2 Sistem Persamaan Linear</span>
            <i class="bi bi-lock-fill"></i>
        </a>
    </div>
@endsection

@section('konten')
    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
            <div>
                <span class="badge bg-primary mb-1">Bab 2 • Subbab 2.2</span>
                <h5 class="mb-0 fw-bold">Jenis-jenis Operasi Baris Elementer</h5>
            </div>
            <span class="badge bg-secondary fs-6" id="info-halaman">Halaman 1 dari 3</span>
        </div>

        <div class="card-body p-4">
            <!-- Halaman 1: Konsep & Notasi Standar -->
            <div class="segmen-materi" data-halaman="1">
                <h6 class="fw-bold text-primary mb-3">1. Tiga Operasi Baris Elementer Dasar</h6>
                <p>Terdapat tiga operasi dasar yang dapat diterapkan pada baris-baris sebuah matriks augmented tanpa mengubah himpunan solusi dari sistem persamaan linear yang bersesuaian:</p>
                <div class="kotak-notasi mb-3">
                    <ul class="mb-0">
                        <li class="mb-2"><strong>Pertukaran dua baris ($R_i \leftrightarrow R_j$):</strong> Menukar posisi baris ke-$i$ dengan baris ke-$j$.</li>
                        <li class="mb-2"><strong>Perkalian baris dengan konstanta tak nol ($kR_i$):</strong> Mengalikan seluruh elemen pada baris ke-$i$ dengan bilangan riil $k \neq 0$.</li>
                        <li><strong>Penjumlahan kelipatan satu baris ke baris lain ($kR_j + R_i$):</strong> Menambahkan $k$ kali elemen baris ke-$j$ ke elemen yang bersesuaian pada baris ke-$i$.</li>
                    </ul>
                </div>
            </div>

            <!-- Halaman 2: Contoh Penyelesaian Bertahap -->
            <div class="segmen-materi d-none" data-halaman="2">
                <h6 class="fw-bold text-primary mb-3">2. Contoh Penerapan Notasi OBE</h6>
                <p>Diberikan matriks augmented berikut:</p>
                <div class="my-3 text-center">
                    $$
                    \left[\begin{array}{cc|c}
                    2 & 4 & 6 \\
                    -3 & 1 & 5
                    \end{array}\right]
                    $$
                </div>
                <p>Untuk memperoleh $1$ utama pada baris pertama kolom pertama, terapkan operasi $\frac{1}{2}R_1$ sehingga diperoleh:</p>
                <div class="my-3 text-center">
                    $$
                    \left[\begin{array}{cc|c}
                    1 & 2 & 3 \\
                    -3 & 1 & 5
                    \end{array}\right]
                    $$
                </div>
            </div>

            <!-- Halaman 3: Latihan Terbimbing (Validasi Math.js + SweetAlert2) -->
            <div class="segmen-materi d-none" data-halaman="3">
                <h6 class="fw-bold text-primary mb-3">3. Latihan Terbimbing</h6>
                <p>Diberikan matriks:</p>
                <div class="my-3 text-center">
                    $$
                    \left[\begin{array}{cc|c}
                    3 & -2 & 4 \\
                    1 & 5 & 2
                    \end{array}\right]
                    $$
                </div>
                <p>Jika diterapkan operasi $\frac{1}{3}R_1$, berapakah nilai elemen pada <strong>baris-1 kolom-2</strong>? (Dapat diisi dalam bentuk pecahan seperti <code>-2/3</code>)</p>
                <div class="row g-2 align-items-center mb-3">
                    <div class="col-sm-4">
                        <input type="text" id="jawaban-latihan" class="form-control" placeholder="Contoh: -2/3">
                    </div>
                    <div class="col-auto">
                        <button type="button" id="btn-cek-jawaban" class="btn btn-primary">Periksa Jawaban</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-white d-flex flex-wrap justify-content-between align-items-center py-3 gap-2">
            <nav aria-label="Navigasi Halaman Materi">
                <ul class="pagination mb-0" id="navigasi-pagination"></ul>
            </nav>

            <div id="area-tombol-selesai" class="d-none">
                <button type="button" class="btn btn-success" id="btn-selesai-subbab" disabled>
                    <i class="bi bi-check-circle me-1"></i>Tandai Selesai & Lanjut
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.getElementById('btn-cek-jawaban').addEventListener('click', function () {
        const inputUser = document.getElementById('jawaban-latihan').value.trim();
        if (!inputUser) {
            Swal.fire('Perhatian', 'Silakan isikan jawaban terlebih dahulu.', 'warning');
            return;
        }

        try {
            // Evaluasi pecahan eksak menggunakan Math.js
            const nilaiUser = math.fraction(inputUser);
            const kunciJawaban = math.fraction('-2/3');

            if (math.equal(nilaiUser, kunciJawaban)) {
                Swal.fire({
                    icon: 'success',
                    title: 'Jawaban Tepat!',
                    text: 'Hasil perkalian 1/3 dengan -2 adalah -2/3. Tombol lanjut ke subbab berikutnya kini aktif.'
                });
                document.getElementById('btn-selesai-subbab').disabled = false;
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Belum Tepat',
                    text: 'Periksa kembali hasil perkalian 1/3 dengan elemen pada baris-1 kolom-2 (-2).'
                });
            }
        } catch (e) {
            Swal.fire('Format Tidak Valid', 'Masukkan angka bulat atau pecahan yang valid (misalnya -2/3).', 'error');
        }
    });
</script>
@endpush