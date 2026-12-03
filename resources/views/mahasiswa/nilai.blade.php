@extends('layouts.pembelajaran')

@section('judul_halaman', 'Nilai Saya - Pembelajaran OBE')

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <div class="kartu-materi mb-4">
        <div class="header-materi">
            <h5 class="fw-bold mb-0"><i class="bi bi-award text-primary me-2"></i>Rekap Capaian Kuis & Refleksi</h5>
        </div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Komponen Evaluasi</th>
                        <th>Batas Lulus</th>
                        <th>Skor Tertinggi</th>
                        <th>Status Kuis</th>
                        <th>Status Refleksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarBabNilai as $babItem)
                        <tr>
                            <td class="ps-4 fw-semibold">Bab {{ $babItem->nomor_bab }}: {{ $babItem->judul_bab }}</td>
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
                        <td class="ps-4 fw-bold">Evaluasi Akhir Pembelajaran OBE</td>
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
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Nama Ujian</th>
                        <th>Percobaan Ke</th>
                        <th>Skor</th>
                        <th>Keterangan</th>
                        <th>Waktu Pengerjaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($riwayatKuis as $riwayat)
                        <tr>
                            <td class="ps-4 fw-medium">{{ $riwayat->subbab->judul ?? '-' }}</td>
                            <td>#{{ $riwayat->percobaan_ke }}</td>
                            <td class="fw-bold">{{ number_format($riwayat->skor, 1) }}</td>
                            <td>
                                @if ($riwayat->status_lulus)
                                    <span class="badge bg-success-subtle text-success">Lulus</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger">Tidak Lulus</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $riwayat->waktu_pengerjaan->format('d M Y, H:i') }}</td>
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