@extends('layouts.pembelajaran')

@section('judul_halaman', 'Dashboard Mahasiswa - Pembelajaran OBE')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <!-- Banner Selamat Datang -->
    <div class="kartu-materi mb-4">
        <div class="banner-bab d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <span class="badge bg-white text-primary fw-bold px-3 py-2 rounded-pill mb-2">
                    <i class="bi bi-mortarboard-fill me-1"></i>
                    {{ $mahasiswa->kelas ? $mahasiswa->kelas->nama_kelas : 'Belum Terdaftar di Kelas' }}
                </span>
                <h3 class="fw-bold mb-1">Halo, {{ $mahasiswa->nama }}!</h3>
                <p class="mb-0 text-white-50">
                    NIM: {{ $mahasiswa->nim_nip ?? '-' }} • Pantau capaian belajar Operasi Baris Elementer Anda di sini.
                </p>
            </div>
            @if ($subbabAktif)
                <a href="{{ route('pembelajaran.subbab', $subbabAktif->id) }}" class="btn btn-light text-primary fw-bold px-4 py-2 rounded-3 shadow-sm">
                    <i class="bi bi-play-fill me-1"></i>Lanjutkan Belajar
                </a>
            @endif
        </div>
    </div>

    <!-- Peringatan Gabung Kelas Jika Belum Masuk Kelas -->
    @if (!$mahasiswa->kelas)
        <div class="alert alert-warning border-warning-subtle rounded-4 p-4 mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <h6 class="fw-bold mb-1"><i class="bi bi-key-fill me-1"></i>Anda Belum Bergabung ke Kelas</h6>
                <p class="small mb-0">Anda tetap dapat membaca materi, namun wajib memasukkan <strong>Token Kelas</strong> dari dosen sebelum mengerjakan kuis dan evaluasi akhir.</p>
            </div>
            <form action="{{ route('mahasiswa.gabung_kelas') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="text" name="token_kelas" class="form-control text-uppercase fw-semibold" placeholder="Token Kelas" required>
                <button type="submit" class="btn btn-dark px-3 text-nowrap">Gabung</button>
            </form>
        </div>
    @endif

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="kartu-materi p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Progres Materi</span>
                    <span class="bg-primary-subtle text-primary rounded-3 p-2"><i class="bi bi-pie-chart-fill"></i></span>
                </div>
                <h3 class="fw-bold mb-1">{{ $persentaseProgres }}%</h3>
                <div class="small text-muted">{{ $totalSelesai }} dari {{ $totalSubbab }} tahapan selesai</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kartu-materi p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Rata-Rata Skor Kuis</span>
                    <span class="bg-success-subtle text-success rounded-3 p-2"><i class="bi bi-award-fill"></i></span>
                </div>
                <h3 class="fw-bold mb-1">{{ $rataRataKuis }}</h3>
                <div class="small text-muted">Akumulasi seluruh percobaan kuis</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kartu-materi p-4 h-100">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="small fw-semibold text-muted">Status Kelas</span>
                    <span class="bg-warning-subtle text-warning-emphasis rounded-3 p-2"><i class="bi bi-calendar-check-fill"></i></span>
                </div>
                <h5 class="fw-bold mb-1">{{ $mahasiswa->kelas->nama_kelas ?? 'Belum Ada Kelas' }}</h5>
                <div class="small text-muted">
                    {{ $mahasiswa->kelas ? 'Tahun Akademik ' . $mahasiswa->kelas->tahun_akademik : 'Masukkan token dari dosen' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Kartu Tahap Aktif Saat Ini -->
    @if ($subbabAktif)
        <div class="kartu-materi p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-primary-subtle text-primary mb-1">Tahap Belajar Aktif</span>
                    <h5 class="fw-bold mb-1">{{ $subbabAktif->judul }}</h5>
                    <p class="small text-muted mb-0">
                        {{ $subbabAktif->bab ? 'Bab ' . $subbabAktif->bab->nomor_bab . ': ' . $subbabAktif->bab->judul_bab : 'Tahap Penutup Pembelajaran' }}
                    </p>
                </div>
                <a href="{{ route('pembelajaran.subbab', $subbabAktif->id) }}" class="btn btn-indigo">
                    Buka Materi Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    @endif
@endsection