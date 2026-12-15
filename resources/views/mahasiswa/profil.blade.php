@extends('layouts.pembelajaran')

@section('judul_halaman', 'Profil & Pengaturan Akun Mahasiswa')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Profil & Keamanan Akun Mahasiswa</h4>
            <p class="text-muted small mb-0">
                Perbarui identitas akademik Anda (nama lengkap dan NIM akan tampil pada daftar nilai kelas) serta pengaturan kata sandi.
            </p>
        </div>
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold col-12 col-sm-auto py-2 py-sm-1">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Dashboard
        </a>
    </div>

    <div class="row g-4">
        {{-- Kartu 1: Informasi Profil & Identitas Mahasiswa --}}
        <div class="col-lg-7">
            <div class="kartu-materi p-3 p-md-4 h-100">
                <div class="d-flex align-items-center gap-3 pb-3 mb-4 border-bottom">
                    <div class="rounded-circle text-white d-flex align-items-center justify-content-center fw-bold fs-4 flex-shrink-0"
                         style="width: 56px; height: 56px; background-color: var(--obe-primary);">
                        {{ strtoupper(mb_substr($mahasiswa->nama, 0, 1)) }}
                    </div>
                    <div class="text-break" style="min-width: 0;">
                        <h5 class="fw-bold mb-0">{{ $mahasiswa->nama }}</h5>
                        <div class="small text-muted">
                            Mahasiswa
                            @if ($mahasiswa->kelas)
                                • Kelas <strong>{{ $mahasiswa->kelas->nama_kelas }}</strong> ({{ $mahasiswa->kelas->tahun_akademik }})
                            @else
                                • <a href="{{ route('mahasiswa.kelas') }}" class="text-decoration-none fw-semibold">Belum bergabung ke kelas</a>
                            @endif
                        </div>
                    </div>
                </div>

                <form action="{{ route('mahasiswa.profil.perbarui') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-semibold">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nama"
                               name="nama"
                               class="form-control @error('nama') is-invalid @enderror"
                               value="{{ old('nama', $mahasiswa->nama) }}"
                               placeholder="Masukkan nama lengkap Anda"
                               required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            Pastikan penulisan nama sesuai daftar hadir agar sinkron pada rekap nilai dosen.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nim_nip" class="form-label fw-semibold">
                            Nomor Induk Mahasiswa (NIM) <span class="text-danger">*</span>
                        </label>
                        <input type="text"
                               id="nim_nip"
                               name="nim_nip"
                               class="form-control @error('nim_nip') is-invalid @enderror"
                               value="{{ old('nim_nip', $mahasiswa->nim_nip) }}"
                               placeholder="Contoh: 2210131210001"
                               required>
                        @error('nim_nip')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label fw-semibold">
                            Alamat Email <span class="text-danger">*</span>
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $mahasiswa->email) }}"
                               required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid d-sm-flex justify-content-sm-end pt-2 border-top">
                        <button type="submit" class="btn btn-indigo px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Perubahan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Kartu 2: Ubah Kata Sandi --}}
        <div class="col-lg-5">
            <div class="kartu-materi p-3 p-md-4 h-100">
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-shield-lock-fill text-primary me-1"></i>Ubah Kata Sandi
                </h6>
                <p class="small text-muted pb-3 mb-3 border-bottom">
                    Gunakan kombinasi minimal 8 karakter untuk menjaga keamanan akun Anda.
                </p>

                <form action="{{ route('mahasiswa.profil.kata_sandi') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="kata_sandi_lama" class="form-label fw-semibold">
                            Kata Sandi Saat Ini <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password"
                                   id="kata_sandi_lama"
                                   name="kata_sandi_lama"
                                   class="form-control @error('kata_sandi_lama') is-invalid @enderror"
                                   required>
                            <button type="button" class="btn btn-outline-secondary toggle-sandi" data-target="kata_sandi_lama" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('kata_sandi_lama')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="kata_sandi_baru" class="form-label fw-semibold">
                            Kata Sandi Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password"
                                   id="kata_sandi_baru"
                                   name="kata_sandi_baru"
                                   class="form-control @error('kata_sandi_baru') is-invalid @enderror"
                                   minlength="8"
                                   required>
                            <button type="button" class="btn btn-outline-secondary toggle-sandi" data-target="kata_sandi_baru" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                            @error('kata_sandi_baru')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="kata_sandi_baru_confirmation" class="form-label fw-semibold">
                            Konfirmasi Kata Sandi Baru <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="password"
                                   id="kata_sandi_baru_confirmation"
                                   name="kata_sandi_baru_confirmation"
                                   class="form-control"
                                   minlength="8"
                                   required>
                            <button type="button" class="btn btn-outline-secondary toggle-sandi" data-target="kata_sandi_baru_confirmation" aria-label="Tampilkan atau sembunyikan kata sandi">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="d-grid pt-2 border-top">
                        <button type="submit" class="btn btn-dark rounded-3 fw-semibold">
                            <i class="bi bi-key-fill me-1"></i>Perbarui Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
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
@endpush