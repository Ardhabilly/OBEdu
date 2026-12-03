<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Mahasiswa - Media Pembelajaran OBE</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Plus+Jakarta+Sans:wght@700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #0f172a;
            background-image:
                radial-gradient(rgba(99, 102, 241, 0.25) 1.5px, transparent 1.5px),
                linear-gradient(135deg, #0f172a 0%, #1e1b4b 50%, #312e81 100%);
            background-size: 24px 24px, 100% 100%;
            min-height: 100vh;
        }
        h4 {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .card-register {
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .btn-indigo {
            background-color: #4338ca;
            border-color: #4338ca;
            color: #ffffff;
            border-radius: 10px;
            padding: 0.65rem;
            font-weight: 600;
        }
        .btn-indigo:hover {
            background-color: #312e81;
            border-color: #312e81;
            color: #ffffff;
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">
                <div class="card card-register bg-white p-2">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-4 text-white fw-bold mb-3 shadow-sm"
                                  style="width: 56px; height: 56px; background: linear-gradient(135deg, #312e81, #4f46e5); font-size: 1.15rem;">
                                [OBE]
                            </span>
                            <h4 class="fw-bold text-dark mb-1">Registrasi Mahasiswa</h4>
                            <p class="text-muted small mb-0">Buat akun untuk mulai belajar Operasi Baris Elementer</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger small rounded-3">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('register.proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label small fw-semibold">Nama Lengkap</label>
                                <input type="text"
                                       id="nama"
                                       name="nama"
                                       value="{{ old('nama') }}"
                                       class="form-control rounded-3 @error('nama') is-invalid @enderror"
                                       placeholder="Masukkan nama lengkap Anda"
                                       required
                                       autofocus>
                            </div>

                            <div class="mb-3">
                                <label for="nim_nip" class="form-label small fw-semibold">Nomor Induk Mahasiswa (NIM)</label>
                                <input type="text"
                                       id="nim_nip"
                                       name="nim_nip"
                                       value="{{ old('nim_nip') }}"
                                       class="form-control rounded-3 @error('nim_nip') is-invalid @enderror"
                                       placeholder="Contoh: 2310131210001"
                                       required>
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label small fw-semibold">Alamat Email</label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       class="form-control rounded-3 @error('email') is-invalid @enderror"
                                       placeholder="nama@email.com"
                                       required>
                            </div>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label for="kata_sandi" class="form-label small fw-semibold">Kata Sandi</label>
                                    <div class="input-group">
                                        <input type="password"
                                               id="kata_sandi"
                                               name="kata_sandi"
                                               class="form-control rounded-start-3 @error('kata_sandi') is-invalid @enderror"
                                               placeholder="Min. 8 karakter"
                                               required>
                                        <button type="button" class="btn btn-outline-secondary rounded-end-3 toggle-sandi" data-target="kata_sandi" tabindex="-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <label for="kata_sandi_confirmation" class="form-label small fw-semibold">Konfirmasi Sandi</label>
                                    <div class="input-group">
                                        <input type="password"
                                               id="kata_sandi_confirmation"
                                               name="kata_sandi_confirmation"
                                               class="form-control rounded-start-3"
                                               placeholder="Ulangi sandi"
                                               required>
                                        <button type="button" class="btn btn-outline-secondary rounded-end-3 toggle-sandi" data-target="kata_sandi_confirmation" tabindex="-1">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-indigo w-100">
                                Daftar & Mulai Belajar <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Sudah memiliki akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color: #4338ca;">Masuk di sini</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-sandi').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.dataset.target);
                const ikon = this.querySelector('i');
                if (!input || !ikon) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    ikon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    ikon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });
    </script>
</body>
</html>