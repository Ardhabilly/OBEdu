@extends('layouts.pembelajaran')

@section('judul_halaman', 'Nilai Saya - Pembelajaran OBE')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@push('styles')
<style>
    .obe-kartu-nilai-mobile article {
        min-width: 0;
    }
    .obe-kartu-nilai-mobile .badge {
        max-width: 100%;
        white-space: normal;
        overflow-wrap: anywhere;
        text-align: left;
        line-height: 1.4;
    }
    .obe-kartu-nilai-mobile dt,
    .obe-kartu-nilai-mobile dd {
        overflow-wrap: anywhere;
    }
</style>
@endpush

@section('konten')
    <div class="kartu-materi mb-4">
        <div class="header-materi">
            <h5 class="fw-bold mb-0"><i class="bi bi-award text-primary me-2"></i>Rekap Capaian Kuis & Refleksi</h5>
        </div>
        {{-- Kartu nilai khusus layar di bawah breakpoint md --}}
        <div class="d-md-none p-3 d-flex flex-column gap-3 obe-kartu-nilai-mobile">
            @foreach ($daftarBabNilai as $babItem)
                <article class="border rounded-3 p-3 bg-white">
                    <span class="badge bg-primary-subtle text-primary mb-2">BAB {{ $babItem->nomor_bab }}</span>
                    <h6 class="fw-bold mb-3 text-break">{{ $babItem->judul_bab }}</h6>
                    <dl class="row g-2 mb-3 pb-3 border-bottom">
                        <div class="col-6">
                            <dt class="small fw-normal text-muted">Batas Lulus</dt>
                            <dd class="fs-5 fw-bold mb-0">{{ $babItem->batas_lulus }}</dd>
                        </div>
                        <div class="col-6">
                            <dt class="small fw-normal text-muted">Nilai Tertinggi</dt>
                            <dd class="fs-5 fw-bold mb-0">{{ $babItem->skor_kuis !== null ? number_format($babItem->skor_kuis, 1) : '-' }}</dd>
                        </div>
                    </dl>
                    <dl class="mb-0">
                        <dt class="small fw-normal text-muted mb-1">Status Kuis</dt>
                        <dd class="mb-3">
                            @if ($babItem->skor_kuis === null)
                            <span class="badge bg-secondary-subtle text-secondary">Belum Dikerjakan</span>
                            @elseif ($babItem->skor_kuis >= $babItem->batas_lulus)
                            <span class="badge bg-success-subtle text-success">Lulus</span>
                            @else
                            <span class="badge bg-danger-subtle text-danger">Perlu Mengulang</span>
                            @endif
                        </dd>
                        <dt class="small fw-normal text-muted mb-1">Status Refleksi</dt>
                        <dd class="mb-0">
                            @if ($babItem->refleksi)
                            <span class="badge bg-success-subtle text-success"><i class="bi bi-check2 me-1"></i>Terkirim</span>
                            @else
                            <span class="badge bg-light text-muted border">Belum Diisi</span>
                            @endif
                        </dd>
                    </dl>
                </article>
            @endforeach

            <article class="border border-warning-subtle bg-warning-subtle rounded-3 p-3">
                <h6 class="fw-bold mb-3 text-break"><i class="bi bi-trophy-fill text-warning-emphasis me-2" aria-hidden="true"></i>Evaluasi Akhir Pembelajaran OBE</h6>
                <dl class="row g-2 mb-3 pb-3 border-bottom border-warning-subtle">
                    <div class="col-6">
                        <dt class="small fw-normal text-muted">Batas Lulus</dt>
                        <dd class="fs-5 fw-bold mb-0">{{ $batasLulusEA }}</dd>
                    </div>
                    <div class="col-6">
                        <dt class="small fw-normal text-muted">Nilai Tertinggi</dt>
                        <dd class="fs-5 fw-bold mb-0">{{ $skorEvaluasiAkhir !== null ? number_format($skorEvaluasiAkhir, 1) : '-' }}</dd>
                    </div>
                </dl>
                <dl class="mb-0">
                    <dt class="small fw-normal text-muted mb-1">Status Evaluasi</dt>
                    <dd class="mb-0">
                        @if ($skorEvaluasiAkhir === null)
                        <span class="badge bg-secondary-subtle text-secondary">Belum Dikerjakan</span>
                        @elseif ($skorEvaluasiAkhir >= $batasLulusEA)
                        <span class="badge bg-success">Tuntas</span>
                        @else
                        <span class="badge bg-danger">Belum Mencapai Batas Lulus</span>
                        @endif
                    </dd>
                </dl>
            </article>
        </div>
        <p class="small text-muted px-3 pt-3 mb-2 d-none d-md-block d-lg-none">Geser tabel ke samping untuk melihat semua kolom.</p>
        <div class="table-responsive d-none d-md-block" tabindex="0" role="region" aria-label="Rekap capaian kuis dan refleksi, tabel dapat digeser">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-2 ps-md-4">Komponen Evaluasi</th>
                        <th class="text-nowrap">Batas Lulus</th>
                        <th class="text-nowrap">Nilai Tertinggi</th>
                        <th class="text-nowrap">Status Kuis</th>
                        <th class="text-nowrap">Status Refleksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarBabNilai as $babItem)
                        <tr>
                            <td class="ps-2 ps-md-4 fw-semibold">Bab {{ $babItem->nomor_bab }}: {{ $babItem->judul_bab }}</td>
                            <td>{{ $babItem->batas_lulus }}</td>
                            <td class="fw-bold">{{ $babItem->skor_kuis !== null ? number_format($babItem->skor_kuis, 1) : '-' }}</td>
                            <td>
                                @if ($babItem->skor_kuis === null)
                                    <span class="badge bg-secondary-subtle text-secondary">Belum Dikerjakan</span>
                                @elseif ($babItem->skor_kuis >= $babItem->batas_lulus)
                                    <span class="badge bg-success-subtle text-success">Lulus</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Perlu Mengulang</span>
                                @endif
                            </td>
                            <td>
                                @if ($babItem->refleksi)
                                    <span class="badge bg-success-subtle text-success"><i class="bi bi-check2 me-1"></i>Terkirim</span>
                                @else
                                    <span class="badge bg-light text-muted border">Belum Diisi</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    <tr class="table-warning">
                        <td class="ps-2 ps-md-4 fw-bold">Evaluasi Akhir Pembelajaran OBE</td>
                        <td>{{ $batasLulusEA }}</td>
                        <td class="fw-bold">{{ $skorEvaluasiAkhir !== null ? number_format($skorEvaluasiAkhir, 1) : '-' }}</td>
                        <td colspan="2">
                            @if ($skorEvaluasiAkhir === null)
                                <span class="badge bg-secondary-subtle text-secondary">Belum Dikerjakan</span>
                            @elseif ($skorEvaluasiAkhir >= $batasLulusEA)
                                <span class="badge bg-success">Tuntas</span>
                            @else
                                <span class="badge bg-danger">Belum Mencapai Batas Lulus</span>
                            @endif
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="kartu-materi">
        <div class="header-materi">
            <h6 class="fw-bold mb-0"><i class="bi bi-clock-history text-primary me-2"></i>Riwayat Percobaan Kuis</h6>
        </div>
        {{-- Riwayat kuis dalam kartu pada layar kecil --}}
        <div class="d-md-none p-3 d-flex flex-column gap-3 obe-kartu-nilai-mobile">
            @forelse ($riwayatKuis as $riwayat)
                <article class="border rounded-3 p-3 bg-white">
                    <h6 class="fw-bold mb-2 text-break">{{ $riwayat->subbab->judul ?? '-' }}</h6>
                    <dl class="row g-2 mb-3 pb-3 border-bottom">
                        <div class="col-6">
                            <dt class="small fw-normal text-muted">Percobaan Ke</dt>
                            <dd class="fw-semibold mb-0">#{{ $riwayat->percobaan_ke }}</dd>
                        </div>
                        <div class="col-6">
                            <dt class="small fw-normal text-muted">Nilai</dt>
                            <dd class="fs-5 fw-bold mb-0">{{ number_format($riwayat->skor, 1) }}</dd>
                        </div>
                    </dl>
                    <dl class="mb-0">
                        <dt class="small fw-normal text-muted mb-1">Keterangan</dt>
                        <dd class="mb-3">
                            @if ($riwayat->status_lulus)
                            <span class="badge bg-success-subtle text-success">Lulus</span>
                            @else
                            <span class="badge bg-danger-subtle text-danger">Tidak Lulus</span>
                            @endif
                        </dd>
                        <dt class="small fw-normal text-muted mb-1">Waktu Pengerjaan</dt>
                        <dd class="small mb-0 text-break">{{ $riwayat->waktu_pengerjaan->format('d M Y, H:i') }}</dd>
                    </dl>
                </article>
            @empty
                <p class="text-center text-muted small py-3 mb-0">Belum ada riwayat pengerjaan kuis.</p>
            @endforelse
        </div>
        <p class="small text-muted px-3 pt-3 mb-2 d-none d-md-block d-lg-none">Geser tabel ke samping untuk melihat seluruh riwayat.</p>
        <div class="table-responsive d-none d-md-block" tabindex="0" role="region" aria-label="Riwayat percobaan kuis, tabel dapat digeser">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-2 ps-md-4">Nama Ujian</th>
                        <th class="text-nowrap">Percobaan Ke</th>
                        <th>Nilai</th>
                        <th>Keterangan</th>
                        <th class="text-nowrap">Waktu Pengerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatKuis as $riwayat)
                        <tr>
                            <td class="ps-2 ps-md-4 fw-medium">{{ $riwayat->subbab->judul ?? '-' }}</td>
                            <td>#{{ $riwayat->percobaan_ke }}</td>
                            <td class="fw-bold">{{ number_format($riwayat->skor, 1) }}</td>
                            <td>
                                @if ($riwayat->status_lulus)
                                    <span class="badge bg-success-subtle text-success">Lulus</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Tidak Lulus</span>
                                @endif
                            </td>
                            <td class="small text-muted text-nowrap">{{ $riwayat->waktu_pengerjaan->format('d M Y, H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4 small">
                                Belum ada riwayat pengerjaan kuis.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection