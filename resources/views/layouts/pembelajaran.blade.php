<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('judul_halaman', 'Pembelajaran Operasi Baris Elementer')</title>

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap 5.3 CSS & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --obe-primary: #4338ca;
            --obe-primary-dark: #312e81;
            --obe-primary-soft: #eef2ff;
            --obe-accent: #0ea5e9;
            --obe-success: #10b981;
            --obe-success-soft: #ecfdf5;
            --obe-bg: #f1f5f9;
            --obe-surface: #ffffff;
            --obe-text: #1e293b;
            --obe-muted: #64748b;
            --obe-border: #e2e8f0;
        }

        body {
            background-color: var(--obe-bg);
            color: var(--obe-text);
            font-family: 'Inter', sans-serif;
            line-height: 1.65;
        }

        h1, h2, h3, h4, h5, h6, .navbar-brand, .fw-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            letter-spacing: -0.015em;
        }

        /* Navbar Modern */
        .navbar-obe {
            background: linear-gradient(135deg, var(--obe-primary-dark) 0%, var(--obe-primary) 100%);
            border-bottom: 1px solid rgba(255, 255, 255, 0.12);
            height: 62px;
        }

        .btn-toggle-nav {
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: #ffffff;
            border-radius: 10px;
            padding: 5px 10px;
            transition: all 0.2s ease;
        }

        .btn-toggle-nav:hover {
            background: rgba(255, 255, 255, 0.22);
            color: #ffffff;
        }

        .avatar-inisial {
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.18);
            border: 1px solid rgba(255, 255, 255, 0.35);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
        }

        /* Sidebar: offcanvas pada mobile, sticky pada tablet dan desktop */
        .sidebar-kurikulum {
            --bs-offcanvas-width: min(360px, 90vw);
            background-color: var(--obe-surface) !important;
            border-right: 1px solid var(--obe-border);
        }

        #area-utama-materi {
            min-width: 0;
        }

        #area-utama-materi img {
            max-width: 100%;
        }

        #area-utama-materi mjx-container[display="true"] {
            overflow-x: auto;
            overflow-y: hidden;
            max-width: 100%;
        }

        @media (min-width: 768px) {
            .sidebar-kurikulum {
                position: sticky;
                top: 62px;
                height: calc(100vh - 62px);
                height: calc(100dvh - 62px);
                overflow-y: auto;
                align-self: start;
            }
            .sidebar-kurikulum > .offcanvas-body {
                display: block;
                padding: 0;
                overflow: visible;
            }
        }

        @media (max-width: 767.98px) {
            .navbar-obe .btn-toggle-nav {
                min-width: 44px;
                min-height: 44px;
            }
            .sidebar-kurikulum .nav-subbab {
                min-height: 44px;
            }
            .header-materi {
                padding: 1rem;
            }
            .banner-bab {
                padding: 1.25rem 1rem;
            }
        }

        .sidebar-kurikulum::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar-kurikulum::-webkit-scrollbar-thumb {
            background-color: #cbd5e1;
            border-radius: 10px;
        }

        .kartu-progres-sidebar {
            background: linear-gradient(135deg, #f8fafc 0%, var(--obe-primary-soft) 100%);
            border: 1px solid #c7d2fe;
            border-radius: 12px;
            padding: 14px;
        }

        .grup-bab {
            background-color: #f8fafc;
            border: 1px solid var(--obe-border);
            border-radius: 12px;
            padding: 10px;
            margin-bottom: 12px;
        }

        .header-bab-toggle {
            cursor: pointer;
            user-select: none;
            border-radius: 8px;
            padding: 4px 6px;
            transition: background-color 0.15s ease;
        }

        .header-bab-toggle:hover {
            background-color: #e2e8f0;
        }

        .header-bab-toggle .ikon-dropdown {
            transition: transform 0.22s ease;
            color: var(--obe-muted);
        }

        .header-bab-toggle[aria-expanded="true"] .ikon-dropdown {
            transform: rotate(180deg);
            color: var(--obe-primary);
        }

        .nav-subbab {
            font-size: 0.875rem;
            border-radius: 8px;
            padding: 8px 10px;
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            text-decoration: none;
            color: var(--obe-text);
            transition: all 0.18s ease;
        }

        .nav-subbab:last-child {
            margin-bottom: 0;
        }

        .nav-subbab:hover:not(.terkunci):not(.aktif) {
            background-color: #e2e8f0;
            transform: translateX(2px);
        }

        .nav-subbab.aktif {
            background: linear-gradient(135deg, var(--obe-primary) 0%, #4f46e5 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 4px 10px rgba(67, 56, 202, 0.25);
        }

        .nav-subbab.selesai:not(.aktif) {
            background-color: var(--obe-success-soft);
            color: #065f46;
        }

        .nav-subbab.terkunci {
            color: #94a3b8;
            opacity: 0.72;
            pointer-events: none;
            cursor: not-allowed;
        }

        /* Kartu Konten & Elemen Akademik */
        .kartu-materi {
            background-color: var(--obe-surface);
            border: 1px solid var(--obe-border);
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
            overflow: hidden;
        }

        .header-materi {
            background: linear-gradient(to right, #ffffff, #f8fafc);
            border-bottom: 1px solid var(--obe-border);
            padding: 1.25rem 1.5rem;
        }

        /* Pertahankan keterbacaan jawaban setelah pilihan dikunci. */
        .box-aktivitas-modul .form-check-input[type="checkbox"]:disabled,
        .box-aktivitas-modul .form-check-input[type="checkbox"]:disabled ~ .form-check-label {
            opacity: 1;
        }

        .kotak-notasi {
            background-color: var(--obe-primary-soft);
            border: 1px solid #c7d2fe;
            border-left: 5px solid var(--obe-primary);
            padding: 1.15rem 1.35rem;
            border-radius: 10px;
        }

        .kotak-matriks {
            background-color: #f8fafc;
            border: 1px dashed #cbd5e1;
            border-radius: 12px;
            padding: 1rem;
            margin: 1rem 0;
            overflow-x: auto;
            overflow-y: hidden;
        }

        .kotak-matriks mjx-container[display="true"] {
            margin: 0.2rem 0 !important;
        }

        .banner-bab {
            background: linear-gradient(135deg, var(--obe-primary-dark) 0%, var(--obe-primary) 65%, #4f46e5 100%);
            background-image:
                radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px),
                linear-gradient(135deg, var(--obe-primary-dark) 0%, var(--obe-primary) 100%);
            background-size: 18px 18px, 100% 100%;
            color: #ffffff;
            padding: 2rem 1.75rem;
        }

        /* Pagination Pill Modern */
        .pagination-obe .page-link {
            border: 1px solid var(--obe-border);
            color: var(--obe-text);
            margin: 0 3px;
            border-radius: 8px !important;
            font-weight: 500;
            padding: 0.42rem 0.85rem;
            transition: all 0.15s ease;
        }

        .pagination-obe .page-item.active .page-link {
            background-color: var(--obe-primary);
            border-color: var(--obe-primary);
            color: #ffffff;
            box-shadow: 0 3px 8px rgba(67, 56, 202, 0.28);
        }

        .pagination-obe .page-link:hover:not(.disabled) {
            background-color: var(--obe-primary-soft);
            border-color: #c7d2fe;
            color: var(--obe-primary);
        }

        .btn-indigo {
            background-color: var(--obe-primary);
            border-color: var(--obe-primary);
            color: #ffffff;
            border-radius: 10px;
            font-weight: 600;
            padding: 0.55rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn-indigo:hover {
            background-color: var(--obe-primary-dark);
            border-color: var(--obe-primary-dark);
            color: #ffffff;
            transform: translateY(-1px);
        }
    </style>

    <!-- Konfigurasi MathJax 3 -->
    <script>
        window.MathJax = {
            tex: {
                inlineMath: [['$', '$'], ['\\(', '\\)']],
                displayMath: [['$$', '$$'], ['\\[', '\\]']],
                packages: {'[+]': ['ams']}
            },
            options: {
                skipHtmlTags: ['script', 'noscript', 'style', 'textarea', 'pre', 'code']
            }
        };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-mml-chtml.js"></script>

    @stack('styles')
</head>
<body>
    <!-- Navbar Atas -->
    <nav class="navbar navbar-expand-lg navbar-dark navbar-obe shadow-sm sticky-top">
        <div class="container-fluid px-3 px-md-4">
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-toggle-nav me-2 d-md-none"
                        data-bs-toggle="offcanvas" data-bs-target="#sidebar-kurikulum"
                        aria-controls="sidebar-kurikulum" aria-label="Buka menu pembelajaran">
                    <i class="bi bi-list fs-4" aria-hidden="true"></i>
                </button>
                <button type="button" class="btn btn-toggle-nav me-3 d-none d-md-inline-flex"
                        id="btn-toggle-sidebar" title="Sembunyikan Sidebar"
                        aria-label="Sembunyikan Sidebar" aria-controls="sidebar-kurikulum" aria-expanded="true">
                    <i class="bi bi-layout-sidebar-inset fs-5" aria-hidden="true"></i>
                </button>
                <a class="navbar-brand fw-bold d-flex align-items-center mb-0" href="{{ route('mahasiswa.dashboard') }}">
                    {{-- <span class="bg-white text-primary rounded-2 px-2 py-1 me-2 fs-6 fw-extrabold shadow-sm">[OBE]</span> --}}
                    <span>OBEdu</span>
                </a>
            </div>

            <div class="d-flex align-items-center text-white">
                @auth
                    <div class="dropdown">
                        <button type="button"
                                class="btn d-flex align-items-center gap-2 text-white text-start px-2 py-1 rounded-pill border-0"
                                style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22) !important;"
                                data-bs-toggle="dropdown"
                                aria-expanded="false">
                            <span class="avatar-inisial">
                                {{ strtoupper(mb_substr(auth()->user()->nama, 0, 1)) }}
                            </span>
                            <div class="d-none d-md-block lh-1">
                                <div class="small fw-semibold">{{ auth()->user()->nama }}</div>
                                <span class="text-white-50" style="font-size: 0.72rem;">{{ auth()->user()->nim_nip ?? 'Mahasiswa' }}</span>
                            </div>
                            <i class="bi bi-chevron-down small text-white-50 pe-1"></i>
                        </button>

                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0 rounded-4 mt-2 py-2" style="min-width: 220px;">
                            <li class="px-3 py-2 border-bottom d-md-none">
                                <div class="fw-semibold small text-dark">{{ auth()->user()->nama }}</div>
                                <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->nim_nip ?? 'Mahasiswa' }}</div>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 px-3"
                                   href="{{ auth()->user()->peran === 'dosen' ? route('dosen.profil') : route('mahasiswa.profil') }}">
                                    <i class="bi bi-person-circle text-primary"></i>
                                    <span>Profil Akun</span>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="m-0">
                                    @csrf
                                    <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2 px-3 text-danger fw-medium">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Keluar</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar Navigasi Kurikulum -->
            <aside class="offcanvas-md offcanvas-start col-lg-3 col-md-4 p-md-3 sidebar-kurikulum"
                   id="sidebar-kurikulum" tabindex="-1" aria-labelledby="judul-sidebar-kurikulum">
                <div class="offcanvas-header border-bottom">
                    <h2 class="offcanvas-title h5 fw-bold mb-0" id="judul-sidebar-kurikulum" style="color: var(--obe-primary);">OBEdu</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="offcanvas"
                            data-bs-target="#sidebar-kurikulum" aria-label="Tutup menu"></button>
                </div>
                <div class="offcanvas-body">
                    @yield('sidebar_kurikulum')
                </div>
            </aside>

            <!-- Konten Utama Pembelajaran -->
            <main class="col-lg-9 col-md-8 p-3 p-md-4" id="area-utama-materi">
                @yield('konten')
            </main>
        </div>
    </div>

    <!-- Bootstrap 5.3 JS Bundle, Math.js, & SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/mathjs@15.3.0/lib/browser/math.min.js"></script>
    <script src="{{ asset('js/obe-math.js') }}"></script>
    <script src="{{ asset('js/obe-isian.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Mesin Pagination Materi Client-Side -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const daftarSegmen = document.querySelectorAll('.segmen-materi');
            if (daftarSegmen.length === 0) return;

            const totalHalaman = daftarSegmen.length;
            let halamanAktif = 1;

            const infoHalaman = document.getElementById('info-halaman');
            const navigasiPagination = document.getElementById('navigasi-pagination');
            const areaTombolSelesai = document.getElementById('area-tombol-selesai');
            const areaUtama = document.getElementById('area-utama-materi');

            function renderKontrolPagination() {
                if (!navigasiPagination) return;
                navigasiPagination.innerHTML = '';

                const liPrev = document.createElement('li');
                liPrev.className = `page-item ${halamanAktif === 1 ? 'disabled' : ''}`;
                liPrev.innerHTML = `<button class="page-link" type="button"><i class="bi bi-chevron-left me-1"></i>Sebelumnya</button>`;
                liPrev.addEventListener('click', () => {
                    if (halamanAktif > 1) bukaHalaman(halamanAktif - 1);
                });
                navigasiPagination.appendChild(liPrev);

                for (let i = 1; i <= totalHalaman; i++) {
                    const liNomor = document.createElement('li');
                    liNomor.className = `page-item ${i === halamanAktif ? 'active' : ''}`;
                    liNomor.innerHTML = `<button class="page-link" type="button">${i}</button>`;
                    liNomor.addEventListener('click', () => bukaHalaman(i));
                    navigasiPagination.appendChild(liNomor);
                }

                const liNext = document.createElement('li');
                liNext.className = `page-item ${halamanAktif === totalHalaman ? 'disabled' : ''}`;
                liNext.innerHTML = `<button class="page-link" type="button">Selanjutnya<i class="bi bi-chevron-right ms-1"></i></button>`;
                liNext.addEventListener('click', () => {
                    if (halamanAktif < totalHalaman) bukaHalaman(halamanAktif + 1);
                });
                navigasiPagination.appendChild(liNext);
            }

            function bukaHalaman(nomor) {
                halamanAktif = nomor;
                let segmenTerpilih = null;

                daftarSegmen.forEach((segmen) => {
                    const nomorSegmen = parseInt(segmen.getAttribute('data-halaman'), 10);
                    if (nomorSegmen === halamanAktif) {
                        segmen.classList.remove('d-none');
                        segmenTerpilih = segmen;
                    } else {
                        segmen.classList.add('d-none');
                    }
                });

                if (infoHalaman) {
                    infoHalaman.innerHTML = `<i class="bi bi-book-half me-1"></i>Halaman ${halamanAktif} dari ${totalHalaman}`;
                }

                if (areaTombolSelesai) {
                    if (halamanAktif === totalHalaman) {
                        areaTombolSelesai.classList.remove('d-none');
                    } else {
                        areaTombolSelesai.classList.add('d-none');
                    }
                }

                renderKontrolPagination();

                if (segmenTerpilih && window.MathJax && window.MathJax.typesetPromise) {
                    MathJax.typesetPromise([segmenTerpilih]).catch((err) => console.error(err));
                }

                if (areaUtama) {
                    areaUtama.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            }

            bukaHalaman(1);
        });
    </script>

    <!-- Kontrol Satu Tombol Toggle Sidebar -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebar = document.getElementById('sidebar-kurikulum');
            const areaUtama = document.getElementById('area-utama-materi');
            const btnToggle = document.getElementById('btn-toggle-sidebar');

            if (!sidebar || !areaUtama || !btnToggle) return;

            // Preferensi sidebar desktop tidak memengaruhi offcanvas mobile.
            function aturStatusSidebar(isMinimized) {
                sidebar.classList.toggle('d-md-none', isMinimized);
                areaUtama.classList.toggle('col-md-8', !isMinimized);
                areaUtama.classList.toggle('col-lg-9', !isMinimized);
                areaUtama.classList.toggle('col-md-12', isMinimized);
                areaUtama.classList.toggle('px-lg-5', isMinimized);
                const label = isMinimized ? 'Tampilkan Sidebar' : 'Sembunyikan Sidebar';
                btnToggle.setAttribute('title', label);
                btnToggle.setAttribute('aria-label', label);
                btnToggle.setAttribute('aria-expanded', String(!isMinimized));
                try {
                    localStorage.setItem('sidebar_obe_minimized', String(isMinimized));
                } catch (error) {
                    // Toggle tetap berfungsi jika penyimpanan browser tidak tersedia.
                }
            }

            let minimized = false;
            try {
                minimized = localStorage.getItem('sidebar_obe_minimized') === 'true';
            } catch (error) {
                // Gunakan tampilan default.
            }
            aturStatusSidebar(minimized);

            btnToggle.addEventListener('click', function () {
                aturStatusSidebar(!sidebar.classList.contains('d-md-none'));
            });
        });
    </script>

    @if (session('sukses'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('sukses')), timer: 2500, showConfirmButton: false });
        </script>
    @endif
    @if (session('peringatan'))
        <script>
            Swal.fire({
                icon: 'warning',
                title: @json(session('judul_peringatan') ?? 'Akses Dibatasi'),
                text: @json(session('peringatan'))
            });
        </script>
    @endif

    @stack('scripts')
</body>
</html>