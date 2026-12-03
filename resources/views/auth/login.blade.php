<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Media Pembelajaran OBE</title>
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
        .card-login {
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
            color: #ffffff;
        }
    </style>
</head>
<body class="d-flex align-items-center py-4">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5 col-lg-4">
                <div class="card card-login bg-white p-2">
                    <div class="card-body p-4">
                        <div class="text-center mb-4">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-4 text-white fw-bold mb-3 shadow-sm"
                                  style="width: 56px; height: 56px; background: linear-gradient(135deg, #312e81, #4f46e5); font-size: 1.15rem;">
                                [OBE]
                            </span>
                            <h4 class="fw-bold text-dark mb-1">Selamat Datang</h4>
                            <p class="text-muted small mb-0">Media Pembelajaran Operasi Baris Elementer</p>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger small rounded-3">
                                {{ $errors->first() }}
                            </div>
                        @endif

                        <form action="{{ route('login.proses') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Alamat Email</label>
                                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-3" placeholder="nama@email.com" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Kata Sandi</label>
                                <input type="password" name="kata_sandi" class="form-control rounded-3" placeholder="••••••••" required>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" name="ingat_saya" id="ingat_saya">
                                <label class="form-check-label small text-muted" for="ingat_saya">Ingat sesi saya</label>
                            </div>
                            <button type="submit" class="btn btn-indigo w-100">
                                Masuk ke Sistem <i class="bi bi-arrow-right ms-1"></i>
                            </button>
                        </form>

                        <hr class="my-4">
                        <p class="text-center small text-muted mb-0">
                            Belum punya akun mahasiswa? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color: #4338ca;">Daftar sekarang</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>