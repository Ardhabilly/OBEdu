<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul_halaman', 'Panel Dosen') - Aljabar Linear OBE</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">

    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']]
            },
            svg: { fontCache: 'global' }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>

    <style>
        body {
            background-color: #f1f5f9;
            color: #0f172a;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }
        .sidebar-dosen {
            --bs-offcanvas-width: min(320px, 90vw);
            background-color: #0f172a !important;
            color: #e2e8f0;
        }
        .sidebar-dosen > .offcanvas-body {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 1rem;
            padding: 1rem;
            overflow-y: auto;
            min-height: 0;
        }
        .navbar-dosen-mobile {
            background-color: #0f172a;
            color: #ffffff;
        }
        .navbar-dosen-mobile .btn {
            min-width: 44px;
            min-height: 44px;
        }
        @media (min-width: 992px) {
            .sidebar-dosen {
                position: fixed;
                top: 0;
                left: 0;
                width: 265px;
                height: 100vh;
                height: 100dvh;
                display: flex;
                flex-direction: column;
                z-index: 1030;
            }
            .sidebar-dosen > .offcanvas-body {
                flex: 1 1 auto;
            }
        }
        .sidebar-dosen .nav-link {
            color: #cbd5e1;
            border-radius: 10px;
            padding: 10px 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.15s ease;
        }
        .sidebar-dosen .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ffffff;
        }
        .sidebar-dosen .nav-link.active {
            background-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }
        .konten-utama-dosen {
            margin-left: 265px;
            padding: 24px 28px;
            min-width: 0;
        }
        .konten-utama-dosen img {
            max-width: 100%;
        }
        .kartu-panel {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        }
        @media (max-width: 991.98px) {
            .konten-utama-dosen {
                margin-left: 0;
                padding: 16px;
            }
            .sidebar-dosen .nav-link {
                min-height: 44px;
            }
        }
        @media print {
            .sidebar-dosen, .no-print {
                display: none !important;
            }
            .konten-utama-dosen {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            body {
                background: #ffffff !important;
            }
            .kartu-panel {
                border: none !important;
                box-shadow: none !important;
            }
        }

        .konten-pertanyaan-detail {
            font-size: 0.96rem;
            line-height: 1.65;
            color: #1e293b;
        }
        .konten-pertanyaan-detail p {
            margin-bottom: 0.75rem;
        }
        .konten-pertanyaan-detail p:last-child {
            margin-bottom: 0;
        }
        .konten-pertanyaan-detail mjx-container[display="true"] {
            margin: 0.85rem 0 !important;
            overflow-x: auto;
            overflow-y: hidden;
        }
    </style>
</head>
<body>
    {{-- Navbar mobile dan sidebar navigasi dosen --}}
    <header class="navbar-dosen-mobile d-lg-none d-flex align-items-center gap-3 p-3 sticky-top no-print">
        <button type="button" class="btn btn-outline-light"
                data-bs-toggle="offcanvas" data-bs-target="#sidebar-dosen"
                aria-controls="sidebar-dosen" aria-label="Buka menu dosen">
            <i class="bi bi-list fs-5" aria-hidden="true"></i>
        </button>
        <span class="fw-bold">OBEdu · Panel Dosen</span>
    </header>
    <aside class="offcanvas-lg offcanvas-start sidebar-dosen no-print" id="sidebar-dosen"
           tabindex="-1" aria-labelledby="judul-sidebar-dosen">
        <div class="offcanvas-header d-flex flex-shrink-0 border-bottom border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2">
                <div class="bg-primary text-white rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0" style="width: 38px; height: 38px;" aria-hidden="true">
                    OBE
                </div>
                <div>
                    <h2 class="offcanvas-title h6 fw-bold text-white lh-sm mb-0" id="judul-sidebar-dosen">OBEdu</h2>
                    <div class="small text-white-50" style="font-size: 0.75rem;">Panel Dosen</div>
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas"
                    data-bs-target="#sidebar-dosen" aria-label="Tutup menu"></button>
        </div>
        <div class="offcanvas-body">
            <div>
                <div class="small fw-bold text-uppercase text-white-50 px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.04em;">Navigasi</div>
                <nav class="nav flex-column gap-1" aria-label="Navigasi dosen">
                    <a href="{{ route('dosen.dashboard') }}"
                       class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard & Kelas</span>
                    </a>
                    <a href="{{ route('dosen.bank_soal.index') }}"
                       class="nav-link {{ request()->routeIs('dosen.bank_soal.*') ? 'active' : '' }}">
                        <i class="bi bi-journal-code"></i>
                        <span>Kelola Bank Soal</span>
                    </a>
                    <a href="{{ route('dosen.penilaian.index') }}"
                       class="nav-link {{ request()->routeIs('dosen.penilaian.*') ? 'active' : '' }}">
                        <i class="bi bi-clipboard2-data"></i>
                        <span>Rekap & Koreksi Nilai</span>
                    </a>
                    <a href="{{ route('dosen.profil') }}"
                       class="nav-link {{ request()->routeIs('dosen.profil*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear me-2"></i>Profil & Akun
                    </a>
                </nav>
            </div>

            <div class="pt-3 border-top border-secondary border-opacity-25">
                <div class="px-2 mb-3">
                    <div class="small text-secondary">Masuk sebagai Dosen:</div>
                    <div class="fw-semibold text-white text-truncate">{{ auth()->user()->nama }}</div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm w-100 rounded-3">
                        <i class="bi bi-box-arrow-left me-1"></i>Keluar
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Konten Utama --}}
    <main class="konten-utama-dosen">
        @if (session('sukses'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 no-print" role="alert">
                <i class="bi bi-check-circle-fill me-1"></i>{{ session('sukses') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('peringatan'))
            <div class="alert alert-warning alert-dismissible fade show rounded-3 mb-3 no-print" role="alert">
                <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('peringatan') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-3 no-print">
                <ul class="mb-0 small">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('konten')
    </main>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>