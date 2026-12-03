<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Media Pembelajaran Operasi Baris Elementer</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fafc;
            color: #1e293b;
        }
        h1, h2, h3, h4, h5, .navbar-brand {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .hero-obe {
            background-color: #0f172a;
            background-image:
                radial-gradient(rgba(99, 102, 241, 0.28) 1.5px, transparent 1.5px),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
            background-size: 24px 24px, 100% 100%;
            color: #ffffff;
            padding: 5.5rem 0 4.5rem;
        }
        .kartu-bab {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .kartu-bab:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(15, 23, 42, 0.08);
        }
        .matriks-dekorasi {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.16);
            border-radius: 16px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top" style="background-color: #1e1b4b; border-bottom: 1px solid rgba(255,255,255,0.1);">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="{{ route('beranda') }}">
                {{-- <span class="bg-white text-primary rounded-2 px-2 py-1 me-2 fs-6 fw-extrabold">[OBE]</span> --}}
                <span>OBEdu</span>
            </a>
            <div class="d-flex gap-2">
                @auth
                    <a href="{{ auth()->user()->isDosen() ? route('dosen.dashboard') : route('mahasiswa.dashboard') }}" class="btn btn-light fw-semibold px-3 rounded-3">
                        Ke Dashboard <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-outline-light px-3 rounded-3">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-light text-primary fw-semibold px-3 rounded-3">Daftar Akun</a>
                @endauth
            </div>
        </div>
    </nav>

    <section class="hero-obe">
        <div class="container">
            <div class="row align-items-center g-5">
                <div class="col-lg-7">
                    <span class="badge bg-white text-primary px-3 py-2 rounded-pill fw-bold mb-3">
                        <i class="bi bi-mortarboard-fill me-1"></i>Media Pembelajaran Operasi Baris Elementer
                    </span>
                    <h1 class="display-5 fw-bold mb-3 lh-sm">
                        Kuasai Operasi Baris Elementer Secara Bertahap & Terstruktur
                    </h1>
                    <p class="lead text-white-50 mb-4">
                        {{-- Platform belajar mandiri berbasis model tutorial dengan latihan manipulasi matriks interaktif, validasi pecahan eksak, serta kuis dinamis berbasis kelas. --}}
                        RuangOBE membantu memahami Sistem Persamaan Linear, Operasi Baris Elementer, Eliminasi Gauss, dan Gauss-Jordan melalui materi bertahap, latihan, serta kuis evaluasi.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ auth()->user()->isDosen() ? route('dosen.dashboard') : route('mahasiswa.dashboard') }}" class="btn btn-primary btn-lg px-4 fw-semibold rounded-3" style="background-color: #4f46e5; border-color: #4f46e5;">
                                Lanjutkan ke Dashboard <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary btn-lg px-4 fw-semibold rounded-3" style="background-color: #4f46e5; border-color: #4f46e5;">
                                Mulai Belajar Sekarang <i class="bi bi-arrow-right ms-2"></i>
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4 rounded-3">
                                Sudah Punya Akun
                            </a>
                        @endauth
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="matriks-dekorasi p-4 text-white">
                        <div class="small text-uppercase text-info fw-bold mb-3">Alur Belajar Terpandu</div>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="badge bg-primary rounded-circle p-2">1</span>
                            <div>
                                <div class="fw-semibold">Materi & Contoh Bertahap</div>
                                <div class="small text-white-50">Disajikan ringkas per halaman dengan notasi matriks terstandar.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3 mb-3">
                            <span class="badge bg-primary rounded-circle p-2">2</span>
                            <div>
                                <div class="fw-semibold">Latihan Terbimbing Otomatis</div>
                                <div class="small text-white-50">Uji ketepatan operasi baris dengan umpan balik langsung.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="badge bg-primary rounded-circle p-2">3</span>
                            <div>
                                <div class="fw-semibold">Gabung Kelas & Kuis Evaluasi</div>
                                <div class="small text-white-50">Masukkan token kelas dari dosen untuk membuka kuis bab dan evaluasi akhir.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <span class="text-uppercase fw-bold small text-primary">Struktur Materi Pembelajaran</span>
                <h2 class="fw-bold mt-1">Empat Bab Utama Kurikulum OBE</h2>
            </div>

            <div class="row g-4">
                @foreach ($daftarBab as $bab)
                    <div class="col-md-6 col-lg-3">
                        <div class="kartu-bab h-100 p-4">
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-2">
                                BAB {{ $bab->nomor_bab }}
                            </span>
                            <h5 class="fw-bold mb-2">{{ $bab->judul_bab }}</h5>
                            <p class="small text-muted mb-0">{{ $bab->deskripsi }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <footer class="bg-white border-top py-4 text-center small text-muted">
        <div class="container">
            Media Pembelajaran Operasi Baris Elementer • Aljabar Linear
        </div>
    </footer>
</body>
</html>