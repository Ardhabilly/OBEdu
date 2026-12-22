@extends('layouts.pembelajaran')

@section('judul_halaman', 'Informasi Kelas - Pembelajaran OBE')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@push('styles')
<style>
    @media (max-width: 575.98px) {
        .obe-gabung-kelas {
            flex-direction: column;
            gap: .5rem;
        }
        .obe-gabung-kelas > .form-control,
        .obe-gabung-kelas > .btn {
            width: 100%;
            flex: 0 0 auto;
            margin-left: 0 !important;
            border-radius: var(--bs-border-radius-lg) !important;
        }
        .obe-gabung-kelas > .form-control {
            font-size: 1rem;
            min-height: 44px;
        }
        .obe-gabung-kelas > .btn {
            min-height: 44px;
        }
    }
</style>
@endpush

@section('konten')
    @if ($kelas)
        <div class="kartu-materi mb-4">
            <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="text-break" style="min-width: 0; max-width: 100%;">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1">
                        Tahun Akademik {{ $kelas->tahun_akademik }}
                    </span>
                    <h4 class="fw-bold mb-0">{{ $kelas->nama_kelas }}</h4>
                </div>
                <span class="badge bg-dark px-3 py-2 fs-6 text-wrap text-break mw-100">Token: {{ $kelas->token_kelas }}</span>
            </div>

            <div class="p-3 p-md-4">
                <p class="text-secondary mb-4 text-break">{{ $kelas->deskripsi ?? 'Kelas pembelajaran Operasi Baris Elementer.' }}</p>

                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1">Dosen Pengampu</div>
                            @forelse ($kelas->dosen as $dsn)
                                <div class="{{ !$loop->last ? 'mb-2 pb-2 border-bottom' : '' }}">
                                    <div class="fw-bold text-break">{{ $dsn->nama }}</div>
                                    <div class="small text-muted text-break">NIP: {{ $dsn->nim_nip ?? '-' }}</div>
                                </div>
                            @empty
                                <div class="fw-bold">-</div>
                                <div class="small text-muted">NIP: -</div>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light border h-100">
                            <div class="small text-muted mb-1">Jumlah Peserta Kelas</div>
                            <div class="fw-bold">{{ $kelas->mahasiswa->count() }} Mahasiswa</div>
                            <div class="small text-muted">Status: {{ $kelas->status_aktif ? 'Aktif' : 'Arsip' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="kartu-materi">
            <div class="header-materi">
                <h6 class="fw-bold mb-0"><i class="bi bi-people me-2 text-primary"></i>Daftar Mahasiswa Sekelas</h6>
            </div>
            <p class="small text-muted px-3 pt-3 mb-2 d-lg-none">Geser tabel ke samping jika diperlukan.</p>
            <div class="table-responsive" tabindex="0" role="region" aria-label="Daftar mahasiswa sekelas, tabel dapat digeser">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-2 ps-md-4" style="width: 60px;">No</th>
                            <th>NIM</th>
                            <th>Nama Mahasiswa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($kelas->mahasiswa as $index => $teman)
                            <tr>
                                <td class="ps-2 ps-md-4">{{ $index + 1 }}</td>
                                <td class="text-nowrap">{{ $teman->nim_nip ?? '-' }}</td>
                                <td class="fw-medium">
                                    {{ $teman->nama }}
                                    @if ($teman->id === $mahasiswa->id)
                                        <span class="badge bg-primary-subtle text-primary ms-1">Anda</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @else
        <div class="kartu-materi p-3 p-sm-4 p-md-5 text-center">
            <div class="mx-auto mb-3 d-inline-flex align-items-center justify-content-center rounded-circle bg-primary-subtle text-primary" style="width: 64px; height: 64px;">
                <i class="bi bi-key-fill fs-3"></i>
            </div>
            <h4 class="fw-bold mb-2">Gabung ke Kelas Dosen</h4>
            <p class="text-muted mx-auto mb-4" style="max-width: 500px;">
                Masukkan token kelas yang dibuat oleh dosen pengampu mata kuliah Anda untuk membuka akses kuis dan pencatatan nilai kelas.
            </p>
            <form action="{{ route('mahasiswa.gabung_kelas') }}" method="POST" class="mx-auto" style="max-width: 400px;">
                @csrf
                <label for="token_kelas" class="form-label fw-semibold d-block text-start">Token Kelas</label>
                <div class="input-group input-group-lg obe-gabung-kelas">
                    <input type="text" id="token_kelas" name="token_kelas" class="form-control text-center fw-bold text-uppercase" placeholder="ALJ-{{ date('Y') }}-XXXX" autocomplete="off" autocapitalize="characters" spellcheck="false" required>
                    <button type="submit" class="btn btn-indigo px-4">Gabung</button>
                </div>
            </form>
        </div>
    @endif
@endsection