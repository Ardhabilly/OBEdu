@extends('layouts.dosen')

@section('judul_halaman', 'Rekap & Koreksi Nilai Mahasiswa')

@section('konten')
    <style>
        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm 14mm;
            }

            html, body {
                background: #ffffff !important;
                color: #000000 !important;
                font-size: 10pt !important;
                width: 100% !important;
            }

            .no-print,
            #tabel-rekap-nilai_wrapper > .row:first-child,
            #tabel-rekap-nilai_wrapper > .row:last-child,
            .dataTables_filter,
            .dataTables_info,
            .dataTables_length,
            .dataTables_paginate,
            .dt-search,
            .dt-info,
            .dt-length,
            .dt-paging {
                display: none !important;
            }

            .kartu-panel {
                border: none !important;
                box-shadow: none !important;
                padding: 0 !important;
                margin: 0 !important;
                background: transparent !important;
            }

            .table-responsive,
            #tabel-rekap-nilai_wrapper .table-responsive {
                overflow: visible !important;
                width: 100% !important;
            }

            #tabel-rekap-nilai {
                width: 100% !important;
                border-collapse: collapse !important;
                font-size: 9.5pt !important;
                margin: 0 !important;
            }

            #tabel-rekap-nilai th,
            #tabel-rekap-nilai td {
                border: 1px solid #334155 !important;
                padding: 6px 8px !important;
                color: #000000 !important;
                background: #ffffff !important;
                white-space: nowrap !important;
            }

            #tabel-rekap-nilai td:nth-child(2) {
                white-space: normal !important;
            }

            #tabel-rekap-nilai thead th {
                background-color: #e2e8f0 !important;
                font-weight: 700 !important;
                text-align: center !important;
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            /* Sembunyikan ikon panah sorting DataTables v1 & v2 */
            table.dataTable thead th::before,
            table.dataTable thead th::after,
            table.dataTable thead td::before,
            table.dataTable thead td::after,
            span.dt-column-order,
            .dt-column-order {
                display: none !important;
            }

            /* Ubah tombol nilai & badge kelulusan menjadi teks tabel formal */
            #tabel-rekap-nilai a.btn,
            #tabel-rekap-nilai .badge {
                border: none !important;
                background: transparent !important;
                color: #000000 !important;
                padding: 0 !important;
                font-size: 9.5pt !important;
                font-weight: 600 !important;
                text-decoration: none !important;
                box-shadow: none !important;
            }
        }
    </style>

    {{-- Kop Laporan Khusus Saat Dicetak --}}
    <div class="d-none d-print-block mb-3 pb-2 border-bottom border-2 border-dark">
        <div class="text-center mb-2">
            <h5 class="fw-bold text-uppercase mb-0">Rekapitulasi Nilai Kuis & Evaluasi Pembelajaran OBE</h5>
            <div class="small text-dark">Media Pembelajaran Interaktif Operasi Baris Elementer (OBE)</div>
        </div>
        <table class="table table-borderless table-sm mb-0 small" style="width: 100%;">
            <tr>
                <td style="width: 16%; padding: 1px 0;"><strong>Kelas</strong></td>
                <td style="width: 39%; padding: 1px 0;">: {{ $kelasAktif?->nama_kelas ?? '-' }}</td>
                <td style="width: 18%; padding: 1px 0;"><strong>Dosen Pengampu</strong></td>
                <td style="width: 27%; padding: 1px 0;">: {{ $dosen->nama }}</td>
            </tr>
            <tr>
                <td style="padding: 1px 0;"><strong>Tahun Akademik</strong></td>
                <td style="padding: 1px 0;">: {{ $kelasAktif?->tahun_akademik ?? '-' }}</td>
                <td style="padding: 1px 0;"><strong>Tanggal Cetak</strong></td>
                <td style="padding: 1px 0;">: {{ now()->format('d/m/Y H:i') }}</td>
            </tr>
        </table>
    </div>

    {{-- Header Halaman Web --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4 no-print">
        <div>
            <h4 class="fw-bold mb-1">Rekap Nilai & Koreksi Lembar Jawaban</h4>
            <p class="text-muted small mb-0">
                Kelas: <strong>{{ $kelasAktif?->nama_kelas ?? '-' }}</strong>
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <select class="form-select form-select-sm" style="width: 240px;" onchange="window.location.href=this.value">
                @foreach ($daftarKelas as $kls)
                    <option value="{{ route('dosen.penilaian.index', ['kelas_id' => $kls->id, 'status_periksa' => $filterStatusPeriksa]) }}"
                            {{ $kelasAktif && $kelasAktif->id === $kls->id ? 'selected' : '' }}>
                        {{ $kls->nama_kelas }}
                    </option>
                @endforeach
            </select>

            @if ($kelasAktif)
                <a href="{{ route('dosen.penilaian.ekspor', ['kelas_id' => $kelasAktif->id]) }}"
                   class="btn btn-success btn-sm rounded-3 fw-semibold px-3">
                    <i class="bi bi-file-earmark-spreadsheet-fill me-1"></i>Unduh Excel (.xlsx)
                </a>
            @endif

            <button type="button" class="btn btn-dark btn-sm rounded-3 fw-semibold px-3" onclick="window.print()">
                <i class="bi bi-printer-fill me-1"></i>Cetak Rekap Nilai
            </button>
        </div>
    </div>

    {{-- Tabel Rekap Nilai Seluruh Mahasiswa --}}
    <div class="kartu-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 no-print">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-table text-primary me-1"></i>Daftar Nilai Kuis & Evaluasi Akhir Mahasiswa
            </h6>
            <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-3 py-2">
                <i class="bi bi-hand-index-thumb me-1"></i>Klik nilai atau tombol <strong>Periksa</strong> untuk membuka lembar jawaban & memberi catatan
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle small" id="tabel-rekap-nilai">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 42px;">No</th>
                        <th>Nama Mahasiswa</th>
                        <th class="text-center">NIM</th>
                        @foreach ($subbabUjian as $sb)
                            <th class="text-center">
                                {{ $sb->jenis === 'evaluasi_akhir' ? 'Evaluasi Akhir' : 'Kuis Bab ' . ($sb->bab?->nomor_bab ?? '-') }}
                            </th>
                        @endforeach
                        <th class="text-center">Rata-rata</th>
                        <th class="text-center">Kelulusan</th>
                        <th class="text-center no-print" style="min-width: 125px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($rekapMahasiswa as $idx => $mhs)
                        @php
                            $daftarTerkumpul = [];
                            foreach ($subbabUjian as $sbItem) {
                                $rwItem = $mhs->nilai_per_subbab[$sbItem->id] ?? null;
                                if ($rwItem) {
                                    $daftarTerkumpul[] = [
                                        'label' => $sbItem->jenis === 'evaluasi_akhir' ? 'Evaluasi Akhir' : 'Kuis Bab ' . ($sbItem->bab?->nomor_bab ?? '-'),
                                        'riwayat' => $rwItem,
                                    ];
                                }
                            }
                        @endphp
                        <tr>
                            <td class="text-center">{{ $idx + 1 }}</td>
                            <td class="fw-semibold">{{ $mhs->nama }}</td>
                            <td class="text-center">{{ $mhs->nim ?? $mhs->nim_nip ?? $mhs->nomor_induk ?? '-' }}</td>

                            @foreach ($subbabUjian as $sb)
                                @php
                                    $rw = $mhs->nilai_per_subbab[$sb->id] ?? null;
                                    $sudahDiperiksa = $rw && (
                                        !empty($rw->dikoreksi_oleh)
                                        || !empty($rw->catatan_dosen)
                                        || ($rw->skor_otomatis !== null && (float) $rw->skor !== (float) $rw->skor_otomatis)
                                    );
                                @endphp
                                <td class="text-center">
                                    @if ($rw)
                                        <a href="{{ route('dosen.penilaian.detail', $rw->id) }}"
                                           class="btn btn-sm {{ $rw->status_lulus ? 'btn-outline-success' : 'btn-outline-danger' }} rounded-3 px-2 py-1 fw-bold d-inline-flex align-items-center gap-1"
                                           title="Klik untuk membuka lembar jawaban & koreksi nilai">
                                            <span>{{ \App\Models\RiwayatKuis::formatNilai($rw->skor) }}</span>
                                            <i class="bi {{ $rw->file_lembar_jawaban ? 'bi-file-earmark-check-fill' : 'bi-pencil-square' }} no-print"></i>
                                        </a>
                                        @if ($sudahDiperiksa)
                                            <div class="text-success fw-semibold no-print" style="font-size: 0.68rem; margin-top: 2px;">
                                                <i class="bi bi-check-circle-fill"></i> Sudah diperiksa
                                            </div>
                                        @else
                                            <div class="text-warning-emphasis no-print" style="font-size: 0.68rem; margin-top: 2px;">
                                                <i class="bi bi-clock-history"></i> Belum diperiksa
                                            </div>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            @endforeach

                            <td class="text-center fw-bold">{{ \App\Models\RiwayatKuis::formatNilai($mhs->rata_rata) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $mhs->jumlah_ujian_lulus === $subbabUjian->count() && $subbabUjian->count() > 0 ? 'bg-success' : 'bg-secondary' }}">
                                    {{ $mhs->jumlah_ujian_lulus }} / {{ $subbabUjian->count() }} Lulus
                                </span>
                            </td>
                            <td class="text-center no-print">
                                @if (count($daftarTerkumpul) === 1)
                                    <a href="{{ route('dosen.penilaian.detail', $daftarTerkumpul[0]['riwayat']->id) }}"
                                       class="btn btn-primary btn-sm rounded-3 fw-semibold px-2 py-1">
                                        <i class="bi bi-file-earmark-text me-1"></i>Periksa
                                    </a>
                                @elseif (count($daftarTerkumpul) > 1)
                                    <div class="dropdown">
                                        <button type="button"
                                                class="btn btn-primary btn-sm rounded-3 fw-semibold dropdown-toggle px-2 py-1"
                                                data-bs-toggle="dropdown"
                                                data-bs-popper-config='{"strategy":"fixed"}'
                                                aria-expanded="false">
                                            <i class="bi bi-file-earmark-text me-1"></i>Periksa ({{ count($daftarTerkumpul) }})
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
                                            <li class="dropdown-header small">Pilih Lembar Jawaban:</li>
                                            @foreach ($daftarTerkumpul as $itemKumpul)
                                                @php
                                                    $rwPilih = $itemKumpul['riwayat'];
                                                    $sudahCekItem = !empty($rwPilih->dikoreksi_oleh)
                                                        || !empty($rwPilih->catatan_dosen)
                                                        || ($rwPilih->skor_otomatis !== null && (float) $rwPilih->skor !== (float) $rwPilih->skor_otomatis);
                                                @endphp
                                                <li>
                                                    <a class="dropdown-item d-flex justify-content-between align-items-center gap-3 small"
                                                       href="{{ route('dosen.penilaian.detail', $rwPilih->id) }}">
                                                        <span>
                                                            <i class="bi {{ $sudahCekItem ? 'bi-check-circle-fill text-success' : 'bi-clock-history text-warning' }} me-1"></i>
                                                            {{ $itemKumpul['label'] }}
                                                        </span>
                                                        <span class="badge {{ $rwPilih->status_lulus ? 'bg-success' : 'bg-danger' }}">
                                                            {{ \App\Models\RiwayatKuis::formatNilai($rwPilih->skor) }}
                                                        </span>
                                                    </a>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @else
                                    <span class="text-muted fst-italic">Belum ada</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Blok Tanda Tangan Khusus Saat Dicetak --}}
        <div class="d-none d-print-flex justify-content-end mt-4 pt-2">
            <div class="text-center" style="min-width: 230px;">
                <div class="small">Mengetahui,</div>
                <div class="small mb-5">Dosen Pengampu Mata Kuliah</div>
                <div class="fw-bold text-decoration-underline">{{ $dosen->nama }}</div>
                @if (!empty($dosen->nim_nip))
                    <div class="small">NIP. {{ $dosen->nim_nip }}</div>
                @endif
            </div>
        </div>
    </div>

    {{-- Log Pengumpulan Lembar Jawaban dengan Filter Status Periksa --}}
    <div class="kartu-panel p-4 no-print" id="bagian-log-pengumpulan">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-file-earmark-check-fill text-primary me-1"></i>Daftar Pengumpulan Lembar Jawaban
            </h6>

            <div class="btn-group btn-group-sm" role="group">
                <a href="{{ route('dosen.penilaian.index', ['kelas_id' => $kelasAktif?->id, 'status_periksa' => 'semua']) }}#bagian-log-pengumpulan"
                   class="btn {{ $filterStatusPeriksa === 'semua' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Semua
                </a>
                <a href="{{ route('dosen.penilaian.index', ['kelas_id' => $kelasAktif?->id, 'status_periksa' => 'belum_diperiksa']) }}#bagian-log-pengumpulan"
                   class="btn {{ $filterStatusPeriksa === 'belum_diperiksa' ? 'btn-warning text-dark fw-semibold' : 'btn-outline-warning text-dark' }}">
                    Belum Diperiksa
                </a>
                <a href="{{ route('dosen.penilaian.index', ['kelas_id' => $kelasAktif?->id, 'status_periksa' => 'sudah_diperiksa']) }}#bagian-log-pengumpulan"
                   class="btn {{ $filterStatusPeriksa === 'sudah_diperiksa' ? 'btn-success' : 'btn-outline-success' }}">
                    Sudah Diperiksa
                </a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle small" id="tabel-log-pengumpulan">
                <thead class="table-light">
                    <tr>
                        <th>Waktu Kumpul</th>
                        <th>Durasi Pengerjaan</th>
                        <th>Mahasiswa</th>
                        <th>Kuis / Evaluasi</th>
                        <th>Percobaan</th>
                        <th>Nilai Murni</th>
                        <th>Nilai Akhir</th>
                        <th>Lembar Jawaban</th>
                        <th>Status Periksa</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($riwayatTerbaruKelas as $item)
                        @php
                            $sudahDiperiksaLog = !empty($item->dikoreksi_oleh)
                                || !empty($item->catatan_dosen)
                                || ($item->skor_otomatis !== null && (float) $item->skor !== (float) $item->skor_otomatis);
                        @endphp
                        <tr>
                            <td>{{ $item->waktu_pengerjaan?->format('d M Y, H:i') ?? '-' }}</td>
                            <td>
                                @if ($item->durasi_format)
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-stopwatch text-primary me-1"></i>{{ $item->durasi_format }}
                                    </span>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td class="fw-semibold">{{ $item->pengguna?->nama ?? '-' }}</td>
                            <td>
                                @if ($item->subbab?->jenis === 'evaluasi_akhir')
                                    Evaluasi Akhir
                                @elseif ($item->subbab?->bab)
                                    Kuis Bab {{ $item->subbab->bab->nomor_bab }}
                                @else
                                    {{ $item->subbab?->judul ?? '-' }}
                                @endif
                            </td>
                            <td>Ke-{{ $item->percobaan_ke }}</td>
                            <td>{{ \App\Models\RiwayatKuis::formatNilai($item->skor_otomatis ?? $item->skor) }}</td>
                            <td>
                                <span class="badge {{ $item->status_lulus ? 'bg-success' : 'bg-danger' }}">
                                    {{ \App\Models\RiwayatKuis::formatNilai($item->skor) }}
                                </span>
                            </td>
                            <td>
                                @if ($item->file_lembar_jawaban)
                                    <a href="{{ asset('storage/' . $item->file_lembar_jawaban) }}" target="_blank" class="btn btn-outline-dark btn-sm py-0 px-2">
                                        <i class="bi bi-eye"></i> Lihat File
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if ($sudahDiperiksaLog)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                                        <i class="bi bi-check-circle-fill me-1"></i>Sudah diperiksa
                                    </span>
                                @else
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                                        <i class="bi bi-clock-history me-1"></i>Belum diperiksa
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('dosen.penilaian.detail', $item->id) }}" class="btn btn-primary btn-sm rounded-3 fw-semibold">
                                    Periksa & Koreksi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabel-rekap-nilai').DataTable({
            paging: false,
            columnDefs: [
                { orderable: false, targets: -1 }
            ],
            language: {
                search: 'Cari Mahasiswa:',
                info: 'Menampilkan _TOTAL_ mahasiswa',
                zeroRecords: 'Belum ada data mahasiswa di kelas ini.'
            }
        });

        $('#tabel-log-pengumpulan').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: [],
            columnDefs: [
                { orderable: false, targets: [7, 9] }
            ],
            language: {
                search: 'Cari Pengumpulan:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ pengumpulan',
                infoEmpty: 'Menampilkan 0 data',
                emptyTable: 'Tidak ada data pengumpulan sesuai filter yang dipilih.',
                zeroRecords: 'Data pengumpulan tidak ditemukan.',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });
    });
</script>
@endpush