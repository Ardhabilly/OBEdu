@extends('layouts.pembelajaran')

@section('judul_halaman', 'Dashboard Mahasiswa - Pembelajaran OBE')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@push('styles')
<style>
    .obe-token-dashboard {
        min-width: 0;
        width: 100%;
        max-width: 400px;
    }
    .obe-token-dashboard .form-control {
        min-width: 0;
    }
    @media (max-width: 575.98px) {
        .obe-token-dashboard {
            max-width: none;
        }
        .obe-token-dashboard .input-group {
            flex-direction: column;
            gap: .5rem;
        }
        .obe-token-dashboard .input-group > .form-control,
        .obe-token-dashboard .input-group > .btn {
            width: 100%;
            flex: 0 0 auto;
            margin-left: 0 !important;
            border-radius: var(--bs-border-radius-lg) !important;
            min-height: 44px;
        }
        .obe-token-dashboard .form-control {
            font-size: 1rem;
        }
    }
</style>
@endpush

@section('konten')
    <!-- Banner Selamat Datang -->
    <div class="kartu-materi mb-4">
        <div class="banner-bab d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="text-break" style="min-width: 0; max-width: 100%;">
                <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill mb-2 text-wrap text-break mw-100">
                    <i class="bi bi-mortarboard-fill me-1"></i>
                    {{ $mahasiswa->kelas ? $mahasiswa->kelas->nama_kelas : 'Belum Terdaftar di Kelas' }}
                </span>
                <h3 class="fw-bold mb-1">Halo, {{ $mahasiswa->nama }}!</h3>
                <p class="mb-0 text-white-50">
                    NIM: {{ $mahasiswa->nim_nip ?? '-' }} • Pantau capaian belajar Operasi Baris Elementer Anda di sini.
                </p>
            </div>
            @if ($subbabAktif)
                <a href="{{ route('pembelajaran.subbab', $subbabAktif->id) }}" class="btn btn-light text-primary fw-bold px-3 px-md-4 py-2 rounded-3 shadow-sm col-12 col-sm-auto">
                    <i class="bi bi-play-fill me-1"></i>Lanjutkan Belajar
                </a>
            @endif
        </div>
    </div>

    <!-- Peringatan Gabung Kelas Jika Belum Masuk Kelas -->
    @if (!$mahasiswa->kelas)
        <div class="alert alert-warning border-warning-subtle rounded-4 p-3 p-md-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1"><i class="bi bi-key-fill me-1"></i>Anda Belum Bergabung ke Kelas</h6>
                <p class="small mb-0">Anda tetap dapat membaca materi, namun wajib memasukkan <strong>Token Kelas</strong> dari dosen sebelum mengerjakan kuis dan evaluasi akhir.</p>
            </div>
            <form action="{{ route('mahasiswa.gabung_kelas') }}" method="POST" class="obe-token-dashboard">
                @csrf
                <label for="token_kelas_dashboard" class="form-label fw-semibold d-block text-start">Token Kelas</label>
                <div class="input-group input-group-lg">
                    <input type="text" id="token_kelas_dashboard" name="token_kelas" class="form-control text-center fw-bold text-uppercase" placeholder="ALJ-{{ date('Y') }}-XXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                    <button type="submit" class="btn btn-indigo px-4">Gabung</button>
                </div>
            </form>
        </div>
    @endif

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-4">
            <div class="kartu-materi p-3 p-md-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Progres Materi</span>
                    <span class="bg-primary-subtle text-primary rounded-3 p-2"><i class="bi bi-pie-chart-fill"></i></span>
                </div>
                <h3 class="fw-bold mb-1">{{ $persentaseProgres }}%</h3>
                <div class="small text-muted">{{ $totalSelesai }} dari {{ $totalSubbab }} tahapan selesai</div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="kartu-materi p-3 p-md-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Rata-Rata Nilai Kuis</span>
                    <span class="bg-success-subtle text-success rounded-3 p-2"><i class="bi bi-award-fill"></i></span>
                </div>
                <h3 class="fw-bold mb-1">{{ $rataRataKuis }}</h3>
                <div class="small text-muted">Akumulasi seluruh percobaan kuis</div>
            </div>
        </div>

        <div class="col-md-12 col-lg-4">
            <div class="kartu-materi p-3 p-md-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Status Kelas</span>
                    <span class="bg-warning-subtle text-warning-emphasis rounded-3 p-2"><i class="bi bi-calendar-check-fill"></i></span>
                </div>
                <h5 class="fw-bold mb-1 text-break">{{ $mahasiswa->kelas->nama_kelas ?? 'Belum Ada Kelas' }}</h5>
                <div class="small text-muted">
                    {{ $mahasiswa->kelas ? 'Tahun Akademik ' . $mahasiswa->kelas->tahun_akademik : 'Masukkan token dari dosen' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Tahap Aktif Saat Ini -->
    @if ($subbabAktif)
        <div class="kartu-materi p-3 p-md-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="text-break" style="min-width: 0; max-width: 100%;">
                    <span class="badge bg-primary-subtle text-primary mb-1">Tahap Belajar Aktif</span>
                    <h5 class="fw-bold mb-1">{{ $subbabAktif->judul }}</h5>
                    <p class="small text-muted mb-0">
                        {{ $subbabAktif->bab ? 'Bab ' . $subbabAktif->bab->nomor_bab . ': ' . $subbabAktif->bab->judul_bab : 'Tahap Penutup Pembelajaran' }}
                    </p>
                </div>
                <a href="{{ route('pembelajaran.subbab', $subbabAktif->id) }}" class="btn btn-indigo col-12 col-sm-auto">
                    Buka Materi Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    @endif
@endsection