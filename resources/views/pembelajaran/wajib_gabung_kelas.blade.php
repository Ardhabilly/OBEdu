@extends('layouts.pembelajaran')

@section('judul_halaman', 'Akses Terbatas - ' . $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@push('styles')
<style>
    @media (max-width: 575.98px) {
        .obe-gabung-kelas {
            flex-direction: column;
        }
        .obe-gabung-kelas > .form-control,
        .obe-gabung-kelas > .btn {
            width: 100%;
            flex: 0 0 auto;
            min-height: 44px;
            font-size: 1rem;
            border-radius: var(--bs-border-radius-lg) !important;
        }
        .obe-gabung-kelas > .btn {
            margin-top: .5rem;
            margin-left: 0 !important;
        }
    }
</style>
@endpush

@section('konten')
    <div class="kartu-materi">
        <div class="header-materi">
            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle mb-1">
                <i class="bi bi-key-fill me-1"></i>Verifikasi Kelas Diperlukan
            </span>
            <h4 class="fw-bold mb-0">{{ $subbab->judul }}</h4>
        </div>

        <div class="p-4 p-md-5 text-center">
            <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-warning-subtle text-warning-emphasis" style="width: 68px; height: 68px;">
                <i class="bi bi-shield-lock-fill fs-2"></i>
            </div>
            <h5 class="fw-bold mb-2">Masukkan Token Kelas untuk Mengakses Kuis</h5>
            <p class="text-muted mx-auto mb-4" style="max-width: 540px;">
                Seluruh materi bacaan tetap dapat Anda akses, namun pengerjaan <strong>Kuis</strong> dan <strong>Evaluasi Akhir</strong> terhubung dengan bank soal kelas dosen pengampu. Masukkan token kelas yang dibagikan oleh dosen Anda.
            </p>

            <form action="{{ route('mahasiswa.gabung_kelas') }}" method="POST" class="mx-auto" style="max-width: 420px;">
                @csrf
                <input type="hidden" name="redirect_subbab_id" value="{{ $subbab->id }}">
                <div class="input-group obe-gabung-kelas mb-3">
                    <input type="text" name="token_kelas" aria-label="Token kelas" class="form-control text-center fw-bold text-uppercase" placeholder="ALJ-{{ date('Y') }}-XXXX" required>
                    <button type="submit" class="btn btn-indigo px-3 px-lg-4">
                        Gabung & Buka Kuis
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection