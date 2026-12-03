@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <div class="kartu-materi">
        <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                @if ($subbab->bab)
                    <span class="text-uppercase fw-bold small text-primary">
                        Bab {{ $subbab->bab->nomor_bab }} • {{ $subbab->bab->judul_bab }}
                    </span>
                @endif
                <h4 class="mb-0 fw-bold mt-1">{{ $subbab->judul }}</h4>
            </div>
            <span class="badge rounded-pill px-3 py-2 border text-dark bg-white" id="info-halaman">
                Halaman 1 dari 2
            </span>
        </div>

        <div class="p-4 p-md-5">
            <div class="segmen-materi" data-halaman="1">
                <div class="kotak-notasi mb-3">
                    <h6 class="fw-bold text-primary mb-1">Halaman 1 — Uraian Konsep</h6>
                    <p class="mb-0 small">Konten materi terstruktur untuk <strong>{{ $subbab->judul }}</strong> siap diisi pada Tahap 4.</p>
                </div>
            </div>

            <div class="segmen-materi d-none" data-halaman="2">
                <div class="kotak-matriks text-center">
                    <p class="mb-0 text-muted small">Halaman 2 — Contoh penyelesaian bertahap dan latihan terbimbing untuk <strong>{{ $subbab->judul }}</strong>.</p>
                </div>
            </div>
        </div>

        <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="pagination pagination-obe mb-0" id="navigasi-pagination"></ul>

            <div id="area-tombol-selesai" class="d-none">
                @if (in_array($subbab->jenis, ['materi', 'rangkuman']))
                    <form action="{{ route('pembelajaran.selesai_materi', $subbab->id) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success rounded-3 fw-semibold px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut
                        </button>
                    </form>
                @else
                    <span class="badge bg-info-subtle text-info-emphasis border border-info-subtle px-3 py-2">
                        Modul {{ ucfirst($subbab->jenis) }} akan diaktifkan pada Tahap 5
                    </span>
                @endif
            </div>
        </div>
    </div>
@endsection