@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    @php
        $isEvaluasiAkhir = $subbab->jenis === 'evaluasi_akhir';
        $durasiMenit = (int) ($durasiMenit ?? ($pengaturanUjian['alokasi_waktu'] ?? ($isEvaluasiAkhir ? 90 : 45)));
        $batasLulus = (int) ($batasLulus ?? ($pengaturanUjian['batas_lulus'] ?? $subbab->batas_lulus ?? ($isEvaluasiAkhir ? 75 : 70)));
        $sudahLulus = $riwayatKuis->contains('status_lulus', true);
        $riwayatUtama = $sudahLulus
            ? ($riwayatKuis->firstWhere('status_lulus', true) ?? $riwayatDitampilkan)
            : $riwayatDitampilkan;

        $formatMatriksLatex = function ($matriks, bool $augmented = false): string {
            if (!is_array($matriks) || empty($matriks)) {
                return '<span class="text-muted fst-italic">Kosong</span>';
            }

            $jumlahKolom = 0;
            foreach ($matriks as $baris) {
                if (is_array($baris)) {
                    $jumlahKolom = max($jumlahKolom, count($baris));
                }
            }

            if ($jumlahKolom === 0) {
                return '<span class="text-muted fst-italic">Kosong</span>';
            }

            $barisLatex = [];
            foreach ($matriks as $baris) {
                $sel = [];
                for ($c = 0; $c < $jumlahKolom; $c++) {
                    $val = isset($baris[$c]) && trim((string) $baris[$c]) !== ''
                        ? e(trim((string) $baris[$c]))
                        : '?';
                    $sel[] = $val;
                }
                $barisLatex[] = implode(' & ', $sel);
            }

            if ($augmented && $jumlahKolom > 1) {
                $specKolom = str_repeat('c', $jumlahKolom - 1) . '|c';
                return '$$\left[\begin{array}{' . $specKolom . '} ' . implode(' \\\\ ', $barisLatex) . ' \end{array}\right]$$';
            }

            return '$$\begin{bmatrix} ' . implode(' \\\\ ', $barisLatex) . ' \end{bmatrix}$$';
        };
    @endphp

    <style>
        .disembunyikan-mode-cbt {
            display: none !important;
        }
        .layar-penuh-mode-cbt {
            margin-left: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
            flex: 0 0 100% !important;
        }
        #area-cbt {
            max-width: 1240px;
            margin: 0 auto;
        }

        /* Gaya Layar Awal Persiapan Kuis & Evaluasi Akhir */
        .header-persiapan-kuis {
            background: linear-gradient(135deg, #eef2ff 0%, #f8fafc 60%, #ffffff 100%);
            border-bottom: 1px solid #e0e7ff;
        }
        .header-persiapan-evaluasi {
            background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #ffffff 100%);
            border-bottom: 1px solid #fde68a;
        }
        .ikon-judul-ujian {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
            flex-shrink: 0;
        }
        .kartu-info-ujian {
            background-color: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px 18px;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.03);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .kartu-info-ujian:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
        }
        .ikon-info-ujian {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }
        .kartu-instruksi-ujian {
            background-color: #f8faff;
            border: 1px solid #dbeafe;
            border-left: 4px solid #2563eb;
            border-radius: 14px;
            padding: 18px 22px;
        }
        .kartu-instruksi-ujian.tema-evaluasi {
            background-color: #fffdf5;
            border-color: #fde68a;
            border-left-color: #d97706;
        }
        .kartu-petunjuk-ujian {
            background-color: #ffffff;
            border: 2px solid #f59e0b;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(245, 158, 11, 0.08);
        }
        .header-petunjuk-ujian {
            background: linear-gradient(90deg, #fffbeb 0%, #fef3c7 100%);
            border-bottom: 1px solid #fde68a;
            padding: 14px 22px;
        }
        .nomor-langkah-petunjuk {
            width: 26px;
            height: 26px;
            border-radius: 50%;
            background-color: #fef3c7;
            color: #b45309;
            border: 1px solid #fcd34d;
            font-weight: 700;
            font-size: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 1px;
        }
        .panel-subaturan-kuis {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 12px 16px;
        }
        .kotak-mulai-ujian {
            background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 22px;
        }
        .btn-mulai-ujian {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            color: #ffffff;
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.25);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-mulai-ujian:hover {
            color: #ffffff;
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.35);
        }
        .btn-mulai-ujian.tema-evaluasi {
            background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
            box-shadow: 0 6px 16px rgba(217, 119, 6, 0.28);
        }
        .btn-mulai-ujian.tema-evaluasi:hover {
            box-shadow: 0 8px 20px rgba(217, 119, 6, 0.38);
        }

        /* Gaya Matriks & Input Soal CBT */
        .kurung-matriks {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 8px;
            padding: 12px 16px;
            background-color: #f8fafc;
        }
        .kurung-matriks::before,
        .kurung-matriks::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 10px;
            border-top: 2.5px solid #0f172a;
            border-bottom: 2.5px solid #0f172a;
            pointer-events: none;
        }
        .kurung-matriks::before {
            left: 0;
            border-left: 2.5px solid #0f172a;
        }
        .kurung-matriks::after {
            right: 0;
            border-right: 2.5px solid #0f172a;
        }
        .baris-matriks {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .input-sel-matriks {
            width: 66px;
            text-align: center;
            font-weight: 600;
            padding: 5px 6px;
            border-radius: 6px;
            border: 1px solid #cbd5e1;
            background-color: #ffffff;
        }
        .input-sel-matriks:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 0.18rem rgba(37, 99, 235, 0.15);
            outline: none;
        }
        .pemisah-augmented {
            border-left: 2px dashed #334155;
            padding-left: 10px;
            margin-left: 4px;
        }
        .opsi-checkbox-kartu {
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            transition: all 0.15s ease;
            cursor: pointer;
            background-color: #ffffff;
        }
        .opsi-checkbox-kartu:hover {
            border-color: #93c5fd;
            background-color: #f8fafc;
        }
        .opsi-checkbox-kartu input:checked + span {
            font-weight: 600;
            color: #1d4ed8;
        }

        /* Gaya Panel Navigasi CBT */
        .grid-nomor-cbt {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 8px;
        }
        .btn-nomor-cbt {
            font-weight: 700;
            font-size: 0.875rem;
            padding: 8px 0;
            border-radius: 8px;
            border: 1.5px solid #cbd5e1;
            background-color: #f8fafc;
            color: #334155;
            transition: all 0.15s ease;
        }
        .btn-nomor-cbt:hover {
            border-color: #3b82f6;
        }
        .btn-nomor-cbt.status-terjawab {
            background-color: #16a34a;
            border-color: #15803d;
            color: #ffffff;
        }
        .btn-nomor-cbt.status-ragu {
            background-color: #f59e0b;
            border-color: #d97706;
            color: #ffffff;
        }
        .btn-nomor-cbt.sedang-aktif {
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.35);
            border-color: #1d4ed8;
            transform: translateY(-1px);
        }
        .btn-nomor-cbt:not(.status-terjawab):not(.status-ragu).sedang-aktif {
            background-color: #2563eb;
            color: #ffffff;
        }
        .indikator-legenda {
            display: inline-block;
            width: 14px;
            height: 14px;
            border-radius: 4px;
            vertical-align: middle;
        }
        @keyframes kedipTimer {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.45; }
        }
        .timer-kritis {
            animation: kedipTimer 1s infinite;
        }
    </style>

    {{-- Notifikasi Hasil Pengiriman --}}
    @if (session('sukses'))
        <div class="alert alert-success d-flex align-items-start gap-2 rounded-3 mb-3">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('sukses') }}</div>
        </div>
    @endif

    @if (session('peringatan'))
        <div class="alert alert-warning d-flex align-items-start gap-2 rounded-3 mb-3">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <div>{{ session('peringatan') }}</div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger rounded-3 mb-3">
            <div class="fw-semibold mb-1">Periksa kembali isian Anda:</div>
            <ul class="mb-0 small">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- =======================================================================
         LAYAR 1: PERSIAPAN UJIAN ATAU REKAP HASIL & PEMBAHASAN (JIKA SUDAH LULUS)
         ======================================================================= --}}
    <div class="kartu-materi" id="layar-awal-cbt">
        <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-3 {{ $isEvaluasiAkhir ? 'header-persiapan-evaluasi' : 'header-persiapan-kuis' }}">
            <div class="d-flex align-items-center gap-3">
                @if ($isEvaluasiAkhir)
                    <div class="ikon-judul-ujian bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                        <i class="bi bi-trophy-fill"></i>
                    </div>
                    <div>
                        <span class="text-uppercase fw-bold small text-warning-emphasis" style="letter-spacing: 0.04em;">
                            Evaluasi Komprehensif • Seluruh Bab
                        </span>
                        <h4 class="mb-0 fw-bold mt-1 text-dark">{{ $subbab->judul }}</h4>
                    </div>
                @else
                    <div class="ikon-judul-ujian bg-primary-subtle text-primary border border-primary-subtle">
                        <i class="bi bi-journal-check"></i>
                    </div>
                    <div>
                        @if ($subbab->bab)
                            <span class="text-uppercase fw-bold small text-primary" style="letter-spacing: 0.04em;">
                                Bab {{ $subbab->bab->nomor_bab }} • {{ $subbab->bab->judul_bab }}
                            </span>
                        @endif
                        <h4 class="mb-0 fw-bold mt-1 text-dark">{{ $subbab->judul }}</h4>
                    </div>
                @endif
            </div>

            @if ($sudahLulus)
                <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-patch-check-fill me-1"></i>Selesai & Lulus
                </span>
            @elseif ($isEvaluasiAkhir)
                <span class="badge rounded-pill px-3 py-2 bg-warning-subtle text-warning-emphasis border border-warning-subtle">
                    <i class="bi bi-stars me-1"></i>Ujian Akhir Modul (CBT)
                </span>
            @else
                {{-- <span class="badge rounded-pill px-3 py-2 bg-primary-subtle text-primary border border-primary-subtle">
                    <i class="bi bi-laptop me-1"></i>Computer Based Test (CBT)
                </span> --}}
            @endif
        </div>

        <div class="p-4 p-md-5">
            {{-- Ringkasan Hasil Pengerjaan --}}
            @if ($riwayatUtama)
                <div class="border rounded-4 p-3 p-md-4 mb-4 {{ $riwayatUtama->status_lulus ? 'bg-success-subtle border-success-subtle' : 'bg-light border-secondary-subtle' }}">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <span class="badge {{ $riwayatUtama->status_lulus ? 'bg-success' : 'bg-secondary' }} mb-1">
                                {{ $riwayatUtama->status_lulus ? 'LULUS EVALUASI' : 'BELUM MENCAPAI BATAS LULUS' }}
                            </span>
                            <h5 class="fw-bold mb-1">
                                Nilai Akhir:
                                <span class="{{ $riwayatUtama->status_lulus ? 'text-success' : 'text-danger' }}">
                                    {{ number_format($riwayatUtama->skor, 2) }}
                                </span> / 100
                            </h5>
                            @if ($riwayatUtama->skor_otomatis !== null && (float) $riwayatUtama->skor !== (float) $riwayatUtama->skor_otomatis)
                                @php
                                    $isPenyesuaianRemedial = empty($riwayatUtama->dikoreksi_oleh)
                                        && $riwayatUtama->percobaan_ke > 1
                                        && (float) $riwayatUtama->skor_otomatis > (float) $batasLulus
                                        && (float) $riwayatUtama->skor === (float) $batasLulus
                                        && (!$riwayatUtama->updated_at || !$riwayatUtama->created_at || $riwayatUtama->updated_at->eq($riwayatUtama->created_at));
                                    $namaDosenPenyesuai = $riwayatUtama->dikoreksi_oleh
                                        ?? $riwayatUtama->pengguna?->kelas?->dosen?->first()?->nama
                                        ?? 'Dosen';
                                @endphp
                                <p class="small text-primary fw-semibold mb-1">                                   
                                    @if ($isPenyesuaianRemedial)
                                        Nilai murni pengerjaan: {{ number_format($riwayatUtama->skor_otomatis, 2) }} (disesuaikan ke nilai minimal kelulusan karena percobaan perbaikan)
                                    @else
                                        Nilai murni pengerjaan: {{ number_format($riwayatUtama->skor_otomatis, 2) }} (disesuaikan oleh {{ $namaDosenPenyesuai }})
                                    @endif
                                </p>
                            @endif
                            <p class="small text-muted mb-0">
                                Dikerjakan pada {{ $riwayatUtama->waktu_pengerjaan?->format('d M Y, H:i') ?? '-' }} • Batas Lulus: {{ $batasLulus }}
                            </p>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            @if ($riwayatUtama->file_lembar_jawaban)
                                <a href="{{ asset('storage/' . $riwayatUtama->file_lembar_jawaban) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-3">
                                    <i class="bi bi-file-earmark-image me-1"></i>Lihat Lembar Jawaban
                                </a>
                            @endif

                            @if ($statusSaatIni === 'selesai' && !$isEvaluasiAkhir)
                                <a href="{{ route('pembelajaran.index') }}" class="btn btn-success btn-sm rounded-3 fw-semibold px-3">
                                    Lanjut ke Tahap Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            @endif
                        </div>
                    </div>

                    @if ($riwayatUtama->catatan_dosen)
                        <div class="mt-3 p-3 bg-white rounded-3 border">
                            <div class="small fw-bold text-primary mb-1">
                                <i class="bi bi-chat-left-text me-1"></i>Catatan Dosen:
                            </div>
                            <div class="small mb-0">{{ $riwayatUtama->catatan_dosen }}</div>
                        </div>
                    @endif

                    @if ($riwayatUtama->detailJawaban->isNotEmpty())
                        <hr class="my-3">
                        <div class="small fw-semibold mb-2">
                            Rincian Evaluasi per Nomor {{ $sudahLulus ? '(klik nomor untuk melihat pembahasan):' : ':' }}
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($daftarSoal as $soalItem)
                                @php
                                    $det = $riwayatUtama->detailJawaban->firstWhere('bank_soal_kuis_id', $soalItem->id);
                                    $isBenar = $det?->is_benar ?? false;
                                @endphp
                                @if ($sudahLulus)
                                    <a href="#pembahasan-soal-{{ $soalItem->nomor_urut }}"
                                       class="badge text-decoration-none px-2 py-2 {{ $isBenar ? 'bg-success' : 'bg-danger' }}">
                                        No. {{ $soalItem->nomor_urut }}: {{ $isBenar ? 'Benar' : 'Belum Tepat' }}
                                    </a>
                                @else
                                    <span class="badge px-2 py-2 {{ $isBenar ? 'bg-success' : 'bg-danger' }}">
                                        No. {{ $soalItem->nomor_urut }}: {{ $isBenar ? 'Benar' : 'Belum Tepat' }}
                                    </span>
                                @endif
                            @endforeach
                        </div>
                    @endif
                </div>
            @endif

            {{-- ===============================================================
                 TAMPILAN JIKA SUDAH LULUS: RIWAYAT PERCOBAAN & PEMBAHASAN LENGKAP
                 =============================================================== --}}
            @if ($sudahLulus && $riwayatUtama)
                @if ($riwayatKuis->count() > 1)
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">
                            <i class="bi bi-clock-history text-primary me-1"></i>Riwayat Percobaan Anda
                        </h6>
                        <div class="table-responsive border rounded-3">
                            <table class="table table-sm table-hover align-middle mb-0 small">
                                <thead class="table-light">
                                    <tr>
                                        <th class="ps-3">Percobaan</th>
                                        <th>Waktu Pengerjaan</th>
                                        <th>Nilai Murni</th>
                                        <th>Nilai Akhir</th>
                                        <th>Status</th>
                                        <th class="pe-3 text-end">Lembar Jawaban</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($riwayatKuis as $rw)
                                        <tr>
                                            <td class="ps-3 fw-semibold">Ke-{{ $rw->percobaan_ke }}</td>
                                            <td>{{ $rw->waktu_pengerjaan?->format('d M Y, H:i') ?? '-' }}</td>
                                            <td>{{ number_format($rw->skor_otomatis ?? $rw->skor, 2) }}</td>
                                            <td class="fw-bold">{{ number_format($rw->skor, 2) }}</td>
                                            <td>
                                                <span class="badge {{ $rw->status_lulus ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $rw->status_lulus ? 'Lulus' : 'Belum Lulus' }}
                                                </span>
                                            </td>
                                            <td class="pe-3 text-end">
                                                @if ($rw->file_lembar_jawaban)
                                                    <a href="{{ asset('storage/' . $rw->file_lembar_jawaban) }}" target="_blank" class="btn btn-outline-secondary btn-sm py-0 px-2">
                                                        Buka File
                                                    </a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 pt-2 border-top">
                    <h5 class="fw-bold mb-0">
                        <i class="bi bi-journal-check text-primary me-1"></i>Tinjauan Soal, Jawaban Anda & Kunci Jawaban
                    </h5>
                    <span class="small text-muted">Menampilkan hasil percobaan ke-{{ $riwayatUtama->percobaan_ke }}</span>
                </div>

                @foreach ($daftarSoal as $soal)
                    @php
                        $cfg = $soal->konfigurasi_soal ?? [];
                        $detail = $riwayatUtama->detailJawaban->firstWhere('bank_soal_kuis_id', $soal->id);
                        $jawabanUser = $detail?->jawaban_pengguna;
                        $kunci = $soal->kunci_jawaban;
                        $isBenar = $detail?->is_benar ?? false;
                        $skorItem = $detail?->skor_diperoleh ?? 0;
                    @endphp

                    <div class="border rounded-4 p-3 p-md-4 mb-3 bg-white shadow-sm" id="pembahasan-soal-{{ $soal->nomor_urut }}">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-primary rounded-pill px-3 py-2">
                                    Soal No. {{ $soal->nomor_urut }}
                                </span>
                                <span class="badge {{ $isBenar ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' }} px-3 py-2">
                                    <i class="bi {{ $isBenar ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }} me-1"></i>
                                    {{ $isBenar ? 'Benar' : 'Belum Tepat' }}
                                </span>
                            </div>
                            <span class="badge bg-light text-dark border px-3 py-2">
                                Poin: {{ number_format($skorItem, 0) }} / {{ $soal->bobot }}
                            </span>
                        </div>

                        <div class="mb-3 teks-matematika">
                            {!! $soal->pertanyaan !!}
                        </div>

                        <div class="row g-3 pt-2 border-top">
                            {{-- Kolom Jawaban Mahasiswa --}}
                            <div class="col-md-6">
                                <div class="rounded-3 p-3 h-100 border {{ $isBenar ? 'bg-success-subtle bg-opacity-25 border-success-subtle' : 'bg-danger-subtle bg-opacity-25 border-danger-subtle' }}">
                                    <div class="small fw-bold mb-2 {{ $isBenar ? 'text-success' : 'text-danger' }}">
                                        <i class="bi bi-person-check-fill me-1"></i>Jawaban Anda:
                                    </div>

                                    @switch($soal->tipe_soal)
                                        @case('checkbox')
                                            @php
                                                $opsiList = $cfg['opsi'] ?? [];
                                                $dipilih = is_array($jawabanUser) ? array_map('intval', $jawabanUser) : [];
                                            @endphp
                                            @if (empty($dipilih))
                                                <span class="small text-muted fst-italic">Tidak ada opsi dipilih</span>
                                            @else
                                                <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                                                    @foreach ($dipilih as $idxPilih)
                                                        <li>{!! $opsiList[$idxPilih] ?? 'Opsi #' . ($idxPilih + 1) !!}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                            @break

                                        @case('isian_teks')
                                        @case('dropdown')
                                            <div class="fw-semibold small">
                                                {{ is_string($jawabanUser) && trim($jawabanUser) !== '' ? $jawabanUser : '-' }}
                                            </div>
                                            @break

                                        @case('isian_hp')
                                            @php
                                                $vars = $cfg['variabel'] ?? ['x', 'y', 'z'];
                                                $elemenHp = [];
                                                foreach ($vars as $idxV => $namaV) {
                                                    $elemenHp[] = is_array($jawabanUser) && isset($jawabanUser[$idxV]) && trim((string) $jawabanUser[$idxV]) !== ''
                                                        ? e(trim((string) $jawabanUser[$idxV]))
                                                        : '?';
                                                }
                                            @endphp
                                            <div>\(\text{HP} = \left\{ {!! implode(',\;\; ', $elemenHp) !!} \right\}\)</div>
                                            @break

                                        @case('isian_matriks')
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex($jawabanUser, false) !!}
                                            </div>
                                            @break

                                        @case('isian_matriks_augmented')
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex($jawabanUser, true) !!}
                                            </div>
                                            @break

                                        @case('isian_ax_b')
                                            @if (is_array($jawabanUser))
                                                @php
                                                    $matA = $formatMatriksLatex($jawabanUser['A'] ?? [], false);
                                                    $vecX = isset($jawabanUser['x']) && is_array($jawabanUser['x'])
                                                        ? $formatMatriksLatex(array_map(fn ($v) => [$v], $jawabanUser['x']), false)
                                                        : '';
                                                    $vecB = isset($jawabanUser['b']) && is_array($jawabanUser['b'])
                                                        ? $formatMatriksLatex(array_map(fn ($v) => [$v], $jawabanUser['b']), false)
                                                        : '';
                                                @endphp
                                                <div class="small">
                                                    <div class="fw-semibold text-muted">Matriks \(A\):</div>
                                                    <div class="overflow-auto">{!! $matA !!}</div>
                                                    <div class="fw-semibold text-muted">Vektor \(\mathbf{x}\):</div>
                                                    <div class="overflow-auto">{!! $vecX !!}</div>
                                                    <div class="fw-semibold text-muted">Vektor \(\mathbf{b}\):</div>
                                                    <div class="overflow-auto">{!! $vecB !!}</div>
                                                </div>
                                            @else
                                                <span class="small text-muted fst-italic">Kosong</span>
                                            @endif
                                            @break

                                        @case('isian_obe')
                                            <div class="small mb-1">
                                                <span class="text-muted">Notasi OBE:</span>
                                                <code class="fw-bold">{{ is_array($jawabanUser) ? ($jawabanUser['notasi'] ?? '-') : '-' }}</code>
                                            </div>
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex(is_array($jawabanUser) ? ($jawabanUser['matriks'] ?? []) : [], true) !!}
                                            </div>
                                            @break

                                        @case('isian_matriks_solusi')
                                            @php
                                                $vars = $cfg['variabel'] ?? ['x', 'y', 'z'];
                                                $solUser = is_array($jawabanUser) ? ($jawabanUser['solusi'] ?? []) : [];
                                                $pasanganSol = [];
                                                foreach ($vars as $idxV => $namaV) {
                                                    $valV = isset($solUser[$idxV]) && trim((string) $solUser[$idxV]) !== ''
                                                        ? e(trim((string) $solUser[$idxV]))
                                                        : '?';
                                                    $pasanganSol[] = $namaV . ' = ' . $valV;
                                                }
                                            @endphp
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex(is_array($jawabanUser) ? ($jawabanUser['matriks'] ?? []) : [], true) !!}
                                            </div>
                                            <div class="small mt-1">
                                                <span class="text-muted">Solusi:</span>
                                                \({!! implode(',\;\; ', $pasanganSol) !!}\)
                                            </div>
                                            @break

                                        @case('isian_spl_baris')
                                            @if (is_array($jawabanUser) && !empty($jawabanUser))
                                                <ol class="small mb-0 ps-3">
                                                    @foreach ($jawabanUser as $barisSpl)
                                                        <li><code>{{ $barisSpl ?: '-' }}</code></li>
                                                    @endforeach
                                                </ol>
                                            @else
                                                <span class="small text-muted fst-italic">Kosong</span>
                                            @endif
                                            @break
                                    @endswitch
                                </div>
                            </div>

                            {{-- Kolom Kunci Jawaban --}}
                            <div class="col-md-6">
                                <div class="rounded-3 p-3 h-100 border bg-light">
                                    <div class="small fw-bold text-primary mb-2">
                                        <i class="bi bi-key-fill me-1"></i>Kunci Jawaban:
                                    </div>

                                    @switch($soal->tipe_soal)
                                        @case('checkbox')
                                            @php
                                                $opsiList = $cfg['opsi'] ?? [];
                                                $kunciIdx = is_array($kunci) ? array_map('intval', $kunci) : [];
                                            @endphp
                                            <ul class="small mb-0 ps-3 d-flex flex-column gap-1">
                                                @foreach ($kunciIdx as $idxK)
                                                    <li>{!! $opsiList[$idxK] ?? 'Opsi #' . ($idxK + 1) !!}</li>
                                                @endforeach
                                            </ul>
                                            @break

                                        @case('isian_teks')
                                        @case('dropdown')
                                            <div class="fw-semibold small">
                                                {{ is_array($kunci) ? ($kunci[0] ?? '-') : $kunci }}
                                                @if (is_array($kunci) && count($kunci) > 1)
                                                    <span class="text-muted fw-normal">
                                                        (alternatif: {{ implode(', ', array_slice($kunci, 1)) }})
                                                    </span>
                                                @endif
                                            </div>
                                            @break

                                        @case('isian_hp')
                                            @php
                                                $vars = $cfg['variabel'] ?? ['x', 'y', 'z'];
                                                $elemenHpK = [];
                                                foreach ($vars as $idxV => $namaV) {
                                                    $elemenHpK[] = is_array($kunci) && isset($kunci[$idxV]) && trim((string) $kunci[$idxV]) !== ''
                                                        ? e(trim((string) $kunci[$idxV]))
                                                        : '?';
                                                }
                                            @endphp
                                            <div>\(\text{HP} = \left\{ {!! implode(',\;\; ', $elemenHpK) !!} \right\}\)</div>
                                            @break

                                        @case('isian_matriks')
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex($kunci, false) !!}
                                            </div>
                                            @break

                                        @case('isian_matriks_augmented')
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex($kunci, true) !!}
                                            </div>
                                            @break

                                        @case('isian_ax_b')
                                            @if (is_array($kunci))
                                                @php
                                                    $matAK = $formatMatriksLatex($kunci['A'] ?? [], false);
                                                    $vecXK = isset($kunci['x']) && is_array($kunci['x'])
                                                        ? $formatMatriksLatex(array_map(fn ($v) => [$v], $kunci['x']), false)
                                                        : '';
                                                    $vecBK = isset($kunci['b']) && is_array($kunci['b'])
                                                        ? $formatMatriksLatex(array_map(fn ($v) => [$v], $kunci['b']), false)
                                                        : '';
                                                @endphp
                                                <div class="small">
                                                    <div class="fw-semibold text-muted">Matriks \(A\):</div>
                                                    <div class="overflow-auto">{!! $matAK !!}</div>
                                                    <div class="fw-semibold text-muted">Vektor \(\mathbf{x}\):</div>
                                                    <div class="overflow-auto">{!! $vecXK !!}</div>
                                                    <div class="fw-semibold text-muted">Vektor \(\mathbf{b}\):</div>
                                                    <div class="overflow-auto">{!! $vecBK !!}</div>
                                                </div>
                                            @endif
                                            @break

                                        @case('isian_obe')
                                            <div class="small mb-1">
                                                <span class="text-muted">Notasi OBE:</span>
                                                <code class="fw-bold">{{ is_array($kunci) ? ($kunci['notasi'][0] ?? '-') : '-' }}</code>
                                            </div>
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex(is_array($kunci) ? ($kunci['matriks'] ?? []) : [], true) !!}
                                            </div>
                                            @break

                                        @case('isian_matriks_solusi')
                                            @php
                                                $vars = $cfg['variabel'] ?? ['x', 'y', 'z'];
                                                $solKunci = is_array($kunci) ? ($kunci['solusi'] ?? []) : [];
                                                $pasanganSolK = [];
                                                foreach ($vars as $idxV => $namaV) {
                                                    $valV = isset($solKunci[$idxV]) ? e((string) $solKunci[$idxV]) : '?';
                                                    $pasanganSolK[] = $namaV . ' = ' . $valV;
                                                }
                                            @endphp
                                            <div class="overflow-auto">
                                                {!! $formatMatriksLatex(is_array($kunci) ? ($kunci['matriks'] ?? []) : [], true) !!}
                                            </div>
                                            <div class="small mt-1">
                                                <span class="text-muted">Solusi:</span>
                                                \({!! implode(',\;\; ', $pasanganSolK) !!}\)
                                            </div>
                                            @break

                                        @case('isian_spl_baris')
                                            @if (is_array($kunci))
                                                <ol class="small mb-0 ps-3">
                                                    @foreach ($kunci as $opsiBarisK)
                                                        <li><code>{{ is_array($opsiBarisK) ? ($opsiBarisK[0] ?? '-') : $opsiBarisK }}</code></li>
                                                    @endforeach
                                                </ol>
                                            @endif
                                            @break
                                    @endswitch
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="alert alert-success d-flex flex-wrap justify-content-between align-items-center gap-2 rounded-3 mt-4 mb-0">
                    <div>
                        <i class="bi bi-patch-check-fill me-1"></i>
                        <strong>Anda telah dinyatakan lulus pada {{ $subbab->judul }}.</strong> Pengerjaan ulang tidak tersedia karena nilai Anda sudah mencapai nilai minimal kelulusan ({{ $batasLulus }}).
                    </div>
                    @if (!$isEvaluasiAkhir)
                        <a href="{{ route('pembelajaran.index') }}" class="btn btn-success btn-sm rounded-3 fw-semibold px-3">
                            Lanjut ke Tahap Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @endif
                </div>
            @else
                {{-- ===============================================================
                     TAMPILAN JIKA BELUM LULUS: PERSIAPAN CBT & TOMBOL MULAI
                     =============================================================== --}}
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="kartu-info-ujian h-100 d-flex align-items-center gap-3">
                            <div class="ikon-info-ujian bg-primary-subtle text-primary">
                                <i class="bi bi-ui-checks-grid"></i>
                            </div>
                            <div>
                                <div class="small text-muted fw-medium">Jumlah Butir Soal</div>
                                <div class="fs-5 fw-bold text-dark mt-0.5">
                                    {{ $daftarSoal->count() }} Soal
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kartu-info-ujian h-100 d-flex align-items-center gap-3">
                            <div class="ikon-info-ujian bg-warning-subtle text-warning-emphasis">
                                <i class="bi bi-stopwatch-fill"></i>
                            </div>
                            <div>
                                <div class="small text-muted fw-medium">Alokasi Waktu</div>
                                <div class="fs-5 fw-bold text-dark mt-0.5">
                                    {{ $durasiMenit }} Menit
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="kartu-info-ujian h-100 d-flex align-items-center gap-3">
                            <div class="ikon-info-ujian bg-success-subtle text-success">
                                <i class="bi bi-patch-check-fill"></i>
                            </div>
                            <div>
                                <div class="small text-muted fw-medium">Syarat Kelulusan</div>
                                <div class="fs-5 fw-bold text-dark mt-0.5">
                                    Nilai Minimal {{ $batasLulus }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @php
                    $nomorBabKuis = (int) ($subbab->bab?->nomor_bab ?? 1);

                    $teksInstruksi = match (true) {
                        $isEvaluasiAkhir => 'Jawablah pertanyaan dengan cepat dan tepat. Anda diuji untuk memahami seluruh materi dari setiap Bab!',
                        $nomorBabKuis === 2 => 'Selesaikan setiap soal berikut secara bertahap. Evaluasi ini dirancang untuk menguji pemahaman Anda mengenai teknik operasional serta logika manipulasi baris pada matriks menggunakan OBE.',
                        $nomorBabKuis === 3 => 'Selesaikan setiap Sistem Persamaan Linear berikut secara sistematis menggunakan Metode Eliminasi Gauss. Rincian perhitungan wajib memuat tahapan mengubah matriks yang diperbesar menjadi bentuk eselon baris melalui Operasi Baris Elementer, yang dilanjutkan dengan substitusi balik untuk menentukan solusi dari setiap sistem.',
                        $nomorBabKuis === 4 => 'Selesaikan setiap Sistem Persamaan Linear berikut secara sistematis menggunakan Metode Eliminasi Gauss-Jordan. Rincian perhitungan wajib memuat tahapan mengubah matriks yang diperbesar menjadi bentuk eselon baris tereduksi melalui Operasi Baris Elementer untuk menentukan solusi dari setiap sistem secara langsung.',
                        default => 'Jawablah pertanyaan dengan cepat dan tepat. Anda diuji untuk memahami Sistem Persamaan Linear!',
                    };

                    $judulPetunjuk = match (true) {
                        $isEvaluasiAkhir => 'Petunjuk Pengerjaan Kuis Modul:',
                        $nomorBabKuis === 1 => 'Petunjuk Pengerjaan Kuis:',
                        $nomorBabKuis === 2 => 'Petunjuk Pengerjaan:',
                        default => 'Petunjuk Pengerjaan Kuis Modul:',
                    };
                @endphp

                {{-- Kartu Instruksi Pengerjaan --}}
                <div class="kartu-instruksi-ujian {{ $isEvaluasiAkhir ? 'tema-evaluasi' : '' }} mb-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi {{ $isEvaluasiAkhir ? 'bi-stars text-warning-emphasis' : 'bi-bullseye text-primary' }} fs-5"></i>
                        <span class="text-uppercase fw-bold small {{ $isEvaluasiAkhir ? 'text-warning-emphasis' : 'text-primary' }}" style="letter-spacing: 0.04em;">
                            Instruksi Pengerjaan
                        </span>
                    </div>
                    <p class="mb-0 text-dark" style="text-align: justify; line-height: 1.7;">
                        {{ $teksInstruksi }}
                    </p>
                </div>

                {{-- Kartu Petunjuk Pengerjaan --}}
                <div class="kartu-petunjuk-ujian mb-4">
                    <div class="header-petunjuk-ujian d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="bi bi-clipboard2-check-fill text-warning-emphasis fs-5"></i>
                            <h6 class="fw-bold text-dark mb-0">{{ $judulPetunjuk }}</h6>
                        </div>
                        <span class="badge rounded-pill bg-white text-warning-emphasis border border-warning-subtle px-3 py-1">
                            Aturan & Format Jawaban
                        </span>
                    </div>

                    <div class="p-4 d-flex flex-column gap-3 small text-dark" style="line-height: 1.65;">
                        <div class="d-flex align-items-start gap-3">
                            <span class="nomor-langkah-petunjuk">1</span>
                            <div class="flex-grow-1">
                                Soal ditampilkan satu per satu. Gunakan tombol <strong>Sebelumnya</strong>, <strong>Berikutnya</strong>, atau klik nomor soal pada panel navigasi di sebelah kanan.
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="nomor-langkah-petunjuk">2</span>
                            <div class="flex-grow-1">
                                @if ($isEvaluasiAkhir)
                                    Perhatikan dengan saksama format jawaban yang diminta.
                                @elseif ($nomorBabKuis === 2)
                                    <div class="mb-2">
                                        <strong>Format Pengisian Jawaban:</strong> Kuis ini mewajibkan Anda untuk melengkapi tiga komponen utama pada setiap tahapan soal:
                                    </div>
                                    <div class="panel-subaturan-kuis">
                                        <ul class="mb-0 ps-3 d-flex flex-column gap-2">
                                            <li><strong>Notasi Operasi:</strong> Ketikkan rumusan notasi OBE yang tepat (contoh: \(B_1 \leftrightarrow B_2\) atau \(B_2 \leftarrow -2B_1 + B_2\)) pada kolom yang disediakan.</li>
                                            <li><strong>Unggah Lembar Jawaban:</strong> Tuliskan rincian langkah perhitungan manual Anda untuk seluruh soal secara sistematis pada selembar kertas. Anda akan diminta untuk mengunggah foto lembar penyelesaian tersebut secara sekaligus pada halaman Ringkasan Pengerjaan di akhir sesi kuis, sebelum menekan tombol Kumpulkan.</li>
                                            <li><strong>Hasil Matriks Akhir:</strong> Isikan angka-angka hasil perhitungan operasi baris Anda secara presisi untuk melengkapi kotak elemen-elemen matriks yang masih kosong.</li>
                                        </ul>
                                    </div>
                                @elseif ($nomorBabKuis === 3)
                                    <div class="mb-2">
                                        Perhatikan dengan saksama format jawaban yang diminta. Kuis ini memiliki beberapa tipe soal dengan aturan pengisian khusus:
                                    </div>
                                    <div class="panel-subaturan-kuis">
                                        <ul class="mb-0 ps-3 d-flex flex-column gap-2">
                                            <li><strong>Unggah Lembar Jawaban:</strong> Tuliskan rincian langkah perhitungan manual Anda untuk seluruh soal secara sistematis pada selembar kertas. Anda akan diminta untuk mengunggah foto lembar penyelesaian tersebut secara sekaligus pada halaman Ringkasan Pengerjaan di akhir sesi kuis, sebelum menekan tombol Kumpulkan.</li>
                                            <li><strong>Isian Matriks dalam Bentuk Eselon Baris:</strong> Setelah perhitungan manual selesai, ketikkan elemen-elemen matriks yang telah mencapai bentuk eselon baris ke dalam kotak matriks yang disediakan.</li>
                                            <li><strong>Isian Solusi Akhir:</strong> Masukkan nilai dari solusi yang Anda peroleh melalui proses substitusi balik ke dalam kotak isian variabel (contoh: \(x, y, z\)) yang tersedia.</li>
                                        </ul>
                                    </div>
                                @elseif ($nomorBabKuis === 4)
                                    <div class="mb-2">
                                        Perhatikan dengan saksama format jawaban yang diminta. Kuis ini memiliki beberapa tipe soal dengan aturan pengisian khusus:
                                    </div>
                                    <div class="panel-subaturan-kuis">
                                        <ul class="mb-0 ps-3 d-flex flex-column gap-2">
                                            <li><strong>Unggah Lembar Jawaban:</strong> Tuliskan rincian langkah perhitungan manual Anda untuk seluruh soal secara sistematis pada selembar kertas. Anda akan diminta untuk mengunggah foto lembar penyelesaian tersebut secara sekaligus pada halaman Ringkasan Pengerjaan di akhir sesi kuis, sebelum menekan tombol Kumpulkan.</li>
                                            <li><strong>Isian Matriks dalam Bentuk Eselon Baris Tereduksi:</strong> Setelah perhitungan manual selesai, ketikkan elemen-elemen matriks yang telah mencapai bentuk eselon baris tereduksi ke dalam kotak matriks yang disediakan.</li>
                                            <li><strong>Isian Solusi Akhir:</strong> Masukkan nilai dari solusi yang Anda peroleh secara langsung dari matriks dalam bentuk eselon baris tereduksi ke dalam kotak isian variabel (contoh: \(x, y, z\)) yang tersedia.</li>
                                        </ul>
                                    </div>
                                @else
                                    <div class="mb-2">
                                        Perhatikan dengan saksama format jawaban yang diminta. Kuis ini memiliki beberapa tipe soal dengan aturan pengisian khusus:
                                    </div>
                                    <div class="panel-subaturan-kuis">
                                        <ul class="mb-0 ps-3 d-flex flex-column gap-2">
                                            <li><strong>Isian Singkat:</strong> Jika diminta menuliskan istilah teknis, perhatikan ketepatan ejaan kata.</li>
                                            <li><strong>Isian Angka & Aljabar:</strong> Jika soal menanyakan elemen matriks, suku persamaan, atau perhitungan eliminasi, ketikkan angka beserta variabelnya (jika diminta).</li>
                                            <li><strong>Pilihan Ganda Kompleks (Checkbox):</strong> Anda dapat memilih lebih dari satu opsi jika pada soal terdapat instruksi khusus (misal: "Pilih SEMUA jawaban yang benar").</li>
                                            <li><strong>Unggah Lembar Jawaban:</strong> Tuliskan rincian langkah perhitungan manual Anda untuk seluruh soal secara sistematis pada selembar kertas. Anda akan diminta untuk mengunggah foto lembar penyelesaian tersebut secara sekaligus pada halaman Ringkasan Pengerjaan di akhir sesi kuis, sebelum menekan tombol Kumpulkan.</li>
                                        </ul>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="nomor-langkah-petunjuk">3</span>
                            <div class="flex-grow-1">
                                Gunakan tanda garis miring <code>/</code> untuk menuliskan bilangan pecahan (contoh: <code>-35/3</code> atau <code>13/21</code>), dan isi angka <code>0</code> jika elemen matriks bernilai nol.
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="nomor-langkah-petunjuk">4</span>
                            <div class="flex-grow-1">
                                Gunakan tombol <strong>Tandai Ragu-ragu</strong> jika Anda belum yakin terhadap jawaban, baik sebelum maupun setelah menjawab soal. Tanda ragu-ragu tetap aktif meskipun jawaban telah diisi atau diubah. Setelah yakin dengan jawaban, tekan tombol <strong>Batal Ragu-ragu</strong> untuk menonaktifkan tanda tersebut.
                            </div>
                        </div>

                        <div class="d-flex align-items-start gap-3">
                            <span class="nomor-langkah-petunjuk">5</span>
                            <div class="flex-grow-1">
                                Jawaban hanya dapat dikumpulkan apabila <strong>seluruh soal sudah terjawab lengkap</strong>, <strong>tidak ada status ragu-ragu yang aktif</strong>, dan <strong>lembar jawaban perhitungan sudah diunggah</strong>.
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Banner Draf Tersimpan di Browser --}}
                <div class="alert alert-info d-none align-items-center justify-content-between flex-wrap gap-3 rounded-4 border-info-subtle shadow-sm mb-4" id="banner-draf-cbt">
                    <div class="d-flex align-items-center gap-2">
                        <i class="bi bi-cloud-check-fill fs-5 text-primary"></i>
                        <div>
                            <strong>Draf pengerjaan sebelumnya ditemukan.</strong> Anda dapat melanjutkan pengerjaan terakhir atau memulai dari awal.
                        </div>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="mulaiCbt(true)">
                            Lanjutkan Draf
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm rounded-3 px-3" onclick="mulaiCbt(false)">
                            Mulai Baru
                        </button>
                    </div>
                </div>

                @if ($daftarSoal->isNotEmpty())
                    <div class="kotak-mulai-ujian d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2 small text-muted">
                            <i class="bi bi-shield-check text-success fs-5"></i>
                            <span>Siapkan kertas coretan untuk lembar jawaban manual. Waktu dikunci oleh server dan berjalan otomatis saat ujian dimulai.</span>
                        </div>
                        <button type="button"
                                id="btn-mulai-cbt"
                                class="btn btn-mulai-ujian {{ $isEvaluasiAkhir ? 'tema-evaluasi' : '' }} rounded-3 fw-semibold px-4 py-2"
                                onclick="mulaiCbt()">
                            <i class="bi bi-play-circle-fill me-2"></i>{{ $riwayatUtama ? 'Kerjakan Ulang Sekarang' : 'Mulai Kerjakan Sekarang' }}
                        </button>
                    </div>
                @else
                    <div class="alert alert-info rounded-4 mb-0">
                        <i class="bi bi-info-circle-fill me-1"></i>
                        Soal untuk aktivitas ini belum tersedia di dalam kelas Anda.
                    </div>
                @endif
            @endif
        </div>
    </div>

    {{-- =======================================================================
         LAYAR 2: RUANG KERJA COMPUTER BASED TEST (CBT)
         ======================================================================= --}}
    @if ($daftarSoal->isNotEmpty() && !$sudahLulus)
        <div class="d-none" id="area-cbt">
            {{-- Header CBT Sticky: Judul, Status Terkunci, Progress & Timer --}}
            <div class="card border-0 shadow-sm rounded-4 mb-3 sticky-top" style="top: 12px; z-index: 1020;">
                <div class="card-body py-2 px-3 px-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <span class="fw-bold text-dark">{{ $subbab->judul }}</span>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">
                                <i class="bi bi-lock-fill me-1"></i>Mode Ujian Terkunci
                            </span>
                        </div>
                        <span class="small text-muted" id="label-posisi-soal">Soal 1 dari {{ $daftarSoal->count() }}</span>
                    </div>

                    <div class="d-flex align-items-center gap-3">
                        <div class="d-none d-sm-block text-end">
                            <span class="small text-muted d-block">Terjawab Lengkap</span>
                            <span class="fw-bold text-success" id="ringkasan-header-terjawab">0 / {{ $daftarSoal->count() }}</span>
                        </div>

                        <div class="px-3 py-2 rounded-3 bg-dark text-white d-flex align-items-center gap-2" id="kotak-timer-cbt">
                            <i class="bi bi-alarm"></i>
                            <span class="fw-bold font-monospace fs-5" id="tampilan-timer">{{ sprintf('%02d:00', $durasiMenit) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <form action="{{ route('pembelajaran.kirim_kuis', $subbab->id) }}" method="POST" enctype="multipart/form-data" id="form-kuis-obe">
                @csrf
                <input type="hidden" name="waktu_habis" id="input-waktu-habis" value="">
                <input type="hidden" name="waktu_mulai" id="input-waktu-mulai" value="{{ now()->timestamp }}">

                <div class="row g-3 align-items-start">
                    {{-- Kolom Kiri: Area Soal Aktif & Langkah Unggah Akhir --}}
                    <div class="col-lg-8">
                        @foreach ($daftarSoal as $index => $soal)
                            @php
                                $cfg = $soal->konfigurasi_soal ?? [];
                            @endphp

                            <div class="kartu-materi panel-soal {{ $index === 0 ? '' : 'd-none' }}"
                                 data-index="{{ $index }}"
                                 data-soal-id="{{ $soal->id }}">
                                <div class="header-materi d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary rounded-pill px-3 py-2 fs-6">
                                            Soal No. {{ $soal->nomor_urut }}
                                        </span>
                                        <span class="badge bg-warning text-dark d-none" id="badge-ragu-{{ $index }}">
                                            <i class="bi bi-flag-fill me-1"></i>Ragu-ragu
                                        </span>
                                    </div>
                                    <span class="badge bg-white text-secondary border px-3 py-2">
                                        Bobot: {{ $soal->bobot }} poin
                                    </span>
                                </div>

                                <div class="p-4">
                                    {{-- Pertanyaan --}}
                                    <div class="mb-3 fs-6 lh-base teks-matematika">
                                        {!! $soal->pertanyaan !!}
                                    </div>

                                    {{-- Embed GeoGebra jika ada --}}
                                    @if ($soal->embed_geogebra)
                                        <div class="ratio ratio-16x9 border rounded-3 overflow-hidden mb-3" style="max-height: 400px;">
                                            <iframe src="{{ $soal->embed_geogebra }}" title="Grafik Interaktif GeoGebra" allowfullscreen style="border: 0;"></iframe>
                                        </div>
                                    @endif

                                    {{-- Instruksi Tambahan jika ada --}}
                                    @if ($soal->instruksi_tambahan)
                                        <div class="alert alert-info py-2 px-3 small mb-3">
                                            <i class="bi bi-pencil-square me-1"></i>{{ $soal->instruksi_tambahan }}
                                        </div>
                                    @endif

                                    {{-- Area Input 10 Tipe Soal --}}
                                    <div class="mt-3 pt-2 border-top">
                                        @switch($soal->tipe_soal)
                                            @case('checkbox')
                                                <div class="d-flex flex-column gap-2 mt-2">
                                                    @foreach ($cfg['opsi'] ?? [] as $idxOpsi => $teksOpsi)
                                                        <label class="opsi-checkbox-kartu d-flex align-items-center gap-3 mb-0">
                                                            <input type="checkbox"
                                                                   class="form-check-input mt-0 input-jawaban-cbt"
                                                                   name="jawaban[{{ $soal->id }}][]"
                                                                   value="{{ $idxOpsi }}">
                                                            <span>{!! $teksOpsi !!}</span>
                                                        </label>
                                                    @endforeach
                                                </div>
                                                @break

                                            @case('isian_teks')
                                                <div class="mt-2" style="max-width: 480px;">
                                                    <label class="form-label small fw-semibold text-muted">Jawaban Anda:</label>
                                                    <input type="text"
                                                           class="form-control input-jawaban-cbt"
                                                           name="jawaban[{{ $soal->id }}]"
                                                           placeholder="...">
                                                </div>
                                                @break

                                            @case('dropdown')
                                                <div class="mt-2" style="max-width: 360px;">
                                                    <label class="form-label small fw-semibold text-muted">Pilih Jawaban:</label>
                                                    <select class="form-select input-jawaban-cbt" name="jawaban[{{ $soal->id }}]">
                                                        <option value="">-- Pilih Jawaban --</option>
                                                        @foreach ($cfg['opsi'] ?? [] as $teksOpsi)
                                                            <option value="{{ $teksOpsi }}">{{ $teksOpsi }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @break

                                            @case('isian_hp')
                                                <div class="d-flex flex-wrap align-items-center gap-2 mt-2 py-1">
                                                    <span class="fw-semibold fs-6 text-dark">\(\text{HP} = \{\)</span>
                                                    @foreach ($cfg['variabel'] ?? ['x', 'y', 'z'] as $idxVar => $namaVar)
                                                        <input type="text"
                                                               class="form-control text-center fw-semibold input-jawaban-cbt"
                                                               name="jawaban[{{ $soal->id }}][{{ $idxVar }}]"
                                                               placeholder="..."
                                                               aria-label="Nilai {{ $namaVar }}"
                                                               style="width: 78px;">
                                                        @if (!$loop->last)
                                                            <span class="fw-semibold fs-6 text-dark">\(,\)</span>
                                                        @endif
                                                    @endforeach
                                                    <span class="fw-semibold fs-6 text-dark">\(\}\)</span>
                                                </div>
                                                @break

                                            @case('isian_matriks')
                                                @php
                                                    $baris = (int) ($cfg['baris'] ?? 3);
                                                    $kolom = (int) ($cfg['kolom'] ?? 3);
                                                @endphp
                                                <div class="d-flex flex-wrap align-items-center gap-3 overflow-auto py-2">
                                                    @if (!empty($cfg['label_kiri']))
                                                        <div class="fw-bold fs-5">{!! $cfg['label_kiri'] !!}</div>
                                                    @endif
                                                    <div class="kurung-matriks">
                                                        @for ($r = 0; $r < $baris; $r++)
                                                            <div class="baris-matriks">
                                                                @for ($c = 0; $c < $kolom; $c++)
                                                                    <input type="text"
                                                                           class="input-sel-matriks input-jawaban-cbt"
                                                                           name="jawaban[{{ $soal->id }}][{{ $r }}][{{ $c }}]"
                                                                           placeholder="...">
                                                                @endfor
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                                @break

                                            @case('isian_ax_b')
                                                @php
                                                    $baris = (int) ($cfg['baris'] ?? 3);
                                                    $kolom = (int) ($cfg['kolom'] ?? 3);
                                                @endphp
                                                <div class="small fw-semibold text-secondary mt-2 mb-1">
                                                    Lengkapi persamaan matriks \(A\mathbf{x} = \mathbf{b}\) berikut:
                                                </div>
                                                <div class="d-flex flex-wrap align-items-center gap-2 overflow-auto py-2">
                                                    <div class="kurung-matriks">
                                                        @for ($r = 0; $r < $baris; $r++)
                                                            <div class="baris-matriks">
                                                                @for ($c = 0; $c < $kolom; $c++)
                                                                    <input type="text"
                                                                           class="input-sel-matriks input-jawaban-cbt"
                                                                           name="jawaban[{{ $soal->id }}][A][{{ $r }}][{{ $c }}]"
                                                                           placeholder="...">
                                                                @endfor
                                                            </div>
                                                        @endfor
                                                    </div>

                                                    <div class="kurung-matriks">
                                                        @for ($r = 0; $r < $baris; $r++)
                                                            <div class="baris-matriks">
                                                                <input type="text"
                                                                       class="input-sel-matriks input-jawaban-cbt"
                                                                       style="width: 54px;"
                                                                       name="jawaban[{{ $soal->id }}][x][{{ $r }}]"
                                                                       placeholder="...">
                                                            </div>
                                                        @endfor
                                                    </div>

                                                    <div class="fw-bold fs-4 px-1">=</div>

                                                    <div class="kurung-matriks">
                                                        @for ($r = 0; $r < $baris; $r++)
                                                            <div class="baris-matriks">
                                                                <input type="text"
                                                                       class="input-sel-matriks input-jawaban-cbt"
                                                                       name="jawaban[{{ $soal->id }}][b][{{ $r }}]"
                                                                       placeholder="...">
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                                @break

                                            @case('isian_matriks_augmented')
                                                @php
                                                    $baris = (int) ($cfg['baris'] ?? 3);
                                                    $kolom = (int) ($cfg['kolom'] ?? 4);
                                                @endphp
                                                @if (!empty($cfg['label_kiri']))
                                                    <div class="small fw-semibold text-secondary mt-2 mb-1">{!! $cfg['label_kiri'] !!}</div>
                                                @endif
                                                <div class="overflow-auto py-2">
                                                    <div class="kurung-matriks">
                                                        @for ($r = 0; $r < $baris; $r++)
                                                            <div class="baris-matriks">
                                                                @for ($c = 0; $c < $kolom; $c++)
                                                                    <div class="{{ $c === $kolom - 1 ? 'pemisah-augmented' : '' }}">
                                                                        <input type="text"
                                                                               class="input-sel-matriks input-jawaban-cbt"
                                                                               name="jawaban[{{ $soal->id }}][{{ $r }}][{{ $c }}]"
                                                                               placeholder="...">
                                                                    </div>
                                                                @endfor
                                                            </div>
                                                        @endfor
                                                    </div>
                                                </div>
                                                @break

                                            @case('isian_obe')
                                                @php
                                                    $baris = (int) ($cfg['baris'] ?? 3);
                                                    $kolom = (int) ($cfg['kolom'] ?? 4);
                                                @endphp
                                                <div class="row g-3 align-items-start mt-1">
                                                    <div class="col-md-5">
                                                        <label class="form-label small fw-bold">Notasi Operasi Baris Elementer:</label>
                                                        <input type="text"
                                                               class="form-control fw-semibold input-jawaban-cbt"
                                                               id="notasi-obe-{{ $soal->id }}"
                                                               name="jawaban[{{ $soal->id }}][notasi]"
                                                               placeholder="...">
                                                        <div class="d-flex flex-wrap gap-1 mt-2">
                                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                                                    onclick="sisipkanSimbol('notasi-obe-{{ $soal->id }}', ' <-> ')">
                                                                Sisipkan <code><-></code>
                                                            </button>
                                                            <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2"
                                                                    onclick="sisipkanSimbol('notasi-obe-{{ $soal->id }}', ' <- ')">
                                                                Sisipkan <code><-</code>
                                                            </button>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <label class="form-label small fw-bold d-block">Matriks Teraugmentasi Hasil OBE:</label>
                                                        <div class="overflow-auto py-1">
                                                            <div class="kurung-matriks">
                                                                @for ($r = 0; $r < $baris; $r++)
                                                                    <div class="baris-matriks">
                                                                        @for ($c = 0; $c < $kolom; $c++)
                                                                            <div class="{{ $c === $kolom - 1 ? 'pemisah-augmented' : '' }}">
                                                                                <input type="text"
                                                                                       class="input-sel-matriks input-jawaban-cbt"
                                                                                       name="jawaban[{{ $soal->id }}][matriks][{{ $r }}][{{ $c }}]"
                                                                                       placeholder="...">
                                                                            </div>
                                                                        @endfor
                                                                    </div>
                                                                @endfor
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @break

                                            @case('isian_matriks_solusi')
                                                @php
                                                    $baris = (int) ($cfg['baris'] ?? 3);
                                                    $kolom = (int) ($cfg['kolom'] ?? 4);
                                                    $variabel = $cfg['variabel'] ?? ['x', 'y', 'z'];
                                                @endphp
                                                <div class="mt-2 mb-3">
                                                    <label class="form-label small fw-bold d-block">
                                                        {{ $cfg['label_matriks'] ?? 'Matriks Akhir:' }}
                                                    </label>
                                                    <div class="overflow-auto py-1">
                                                        <div class="kurung-matriks">
                                                            @for ($r = 0; $r < $baris; $r++)
                                                                <div class="baris-matriks">
                                                                    @for ($c = 0; $c < $kolom; $c++)
                                                                        <div class="{{ $c === $kolom - 1 ? 'pemisah-augmented' : '' }}">
                                                                            <input type="text"
                                                                                   class="input-sel-matriks input-jawaban-cbt"
                                                                                   name="jawaban[{{ $soal->id }}][matriks][{{ $r }}][{{ $c }}]"
                                                                                   placeholder="...">
                                                                        </div>
                                                                    @endfor
                                                                </div>
                                                            @endfor
                                                        </div>
                                                    </div>
                                                </div>

                                                <div>
                                                    <label class="form-label small fw-bold d-block">Solusi:</label>
                                                    <div class="d-flex flex-wrap gap-3">
                                                        @foreach ($variabel as $idxVar => $namaVar)
                                                            <div class="input-group" style="width: 155px;">
                                                                <span class="input-group-text fw-bold bg-light">\({{ $namaVar }} =\)</span>
                                                                <input type="text"
                                                                       class="form-control text-center fw-semibold input-jawaban-cbt"
                                                                       name="jawaban[{{ $soal->id }}][solusi][{{ $idxVar }}]"
                                                                       placeholder="...">
                                                            </div>
                                                        @endforeach
                                                    </div>
                                                </div>
                                                @break

                                            @case('isian_spl_baris')
                                                @php
                                                    $jumlahBaris = (int) ($cfg['jumlah_baris'] ?? 3);
                                                @endphp
                                                <div class="small text-muted mt-2 mb-2">
                                                    Format penulisan contoh: \(x - 2y = 3\)
                                                </div>
                                                <div class="d-flex flex-column gap-2" style="max-width: 480px;">
                                                    @for ($b = 0; $b < $jumlahBaris; $b++)
                                                        <div class="input-group">
                                                            <span class="input-group-text bg-light small fw-semibold">Persamaan {{ $b + 1 }}</span>
                                                            <input type="text"
                                                                   class="form-control input-jawaban-cbt"
                                                                   name="jawaban[{{ $soal->id }}][{{ $b }}]"
                                                                   placeholder="...">
                                                        </div>
                                                    @endfor
                                                </div>
                                                @break
                                        @endswitch
                                    </div>

                                </div>

                                {{-- Bar Navigasi Bawah Kartu Soal --}}
                                <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                    <button type="button"
                                            class="btn btn-outline-secondary rounded-3 fw-semibold"
                                            onclick="tampilkanLangkah({{ $index - 1 }})"
                                            {{ $index === 0 ? 'disabled' : '' }}>
                                        <i class="bi bi-arrow-left me-1"></i>Sebelumnya
                                    </button>

                                    <button type="button"
                                            class="btn btn-warning text-dark rounded-3 fw-semibold"
                                            id="btn-ragu-{{ $index }}"
                                            onclick="toggleRagu({{ $index }})">
                                        <i class="bi bi-flag me-1"></i>Tandai Ragu-ragu
                                    </button>

                                    @if ($index < $daftarSoal->count() - 1)
                                        <button type="button"
                                                class="btn btn-primary rounded-3 fw-semibold"
                                                onclick="tampilkanLangkah({{ $index + 1 }})">
                                            Berikutnya<i class="bi bi-arrow-right ms-1"></i>
                                        </button>
                                    @else
                                        <button type="button"
                                                class="btn btn-success rounded-3 fw-semibold"
                                                onclick="tampilkanLangkah({{ $daftarSoal->count() }})">
                                            Selesai & Unggah Jawaban<i class="bi bi-check2-circle ms-1"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        {{-- Panel Langkah Akhir: Ringkasan Kelengkapan & Unggah Foto Lembar Jawaban --}}
                        <div class="kartu-materi d-none" id="panel-akhir-cbt">
                            <div class="header-materi">
                                <span class="text-uppercase fw-bold small text-success">Tahap Pengumpulan</span>
                                <h4 class="mb-0 fw-bold mt-1">Rekap Jawaban & Unggah Lembar Perhitungan</h4>
                            </div>

                            <div class="p-4">
                                <div class="row g-3 mb-4 text-center">
                                    <div class="col-4">
                                        <div class="border rounded-3 p-3 bg-success-subtle border-success-subtle">
                                            <div class="fs-4 fw-bold text-success" id="rekap-jumlah-terjawab">0</div>
                                            <div class="small fw-semibold text-success-emphasis">Sudah Dijawab</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded-3 p-3 bg-warning-subtle border-warning-subtle">
                                            <div class="fs-4 fw-bold text-warning-emphasis" id="rekap-jumlah-ragu">0</div>
                                            <div class="small fw-semibold text-warning-emphasis">Ragu-ragu</div>
                                        </div>
                                    </div>
                                    <div class="col-4">
                                        <div class="border rounded-3 p-3 bg-light">
                                            <div class="fs-4 fw-bold text-secondary" id="rekap-jumlah-kosong">0</div>
                                            <div class="small fw-semibold text-secondary">Belum Dijawab</div>
                                        </div>
                                    </div>
                                </div>

                                {{-- Checklist 3 Syarat Wajib Sebelum Mengumpulkan --}}
                                <div class="border rounded-4 p-3 p-md-4 mb-4 bg-light">
                                    <div class="fw-bold text-dark mb-2">Syarat Wajib Sebelum Mengumpulkan:</div>
                                    <ul class="list-unstyled mb-0 d-flex flex-column gap-2 small">
                                        <li id="syarat-semua-terjawab" class="d-flex align-items-center gap-2 text-danger fw-semibold">
                                            <i class="bi bi-x-circle-fill fs-6"></i>
                                            <span>Semua butir soal sudah terjawab lengkap (0 / {{ $daftarSoal->count() }})</span>
                                        </li>
                                        <li id="syarat-tidak-ragu" class="d-flex align-items-center gap-2 text-success fw-semibold">
                                            <i class="bi bi-check-circle-fill fs-6"></i>
                                            <span>Tidak ada soal yang masih ditandai ragu-ragu</span>
                                        </li>
                                        <li id="syarat-lembar-diupload" class="d-flex align-items-center gap-2 text-danger fw-semibold">
                                            <i class="bi bi-x-circle-fill fs-6"></i>
                                            <span>Foto / scan lembar jawaban perhitungan sudah diunggah</span>
                                        </li>
                                    </ul>

                                    <div id="peringatan-belum-lengkap" class="mt-3 pt-3 border-top d-none">
                                        <div class="small fw-bold text-danger mb-2">
                                            Klik nomor soal berikut untuk melengkapi jawaban atau menonaktifkan tanda ragu-ragu:
                                        </div>
                                        <div class="d-flex flex-wrap gap-1" id="daftar-nomor-perhatian"></div>
                                    </div>
                                </div>

                                {{-- Unggah Foto / PDF Lembar Jawaban --}}
                                <div class="border border-primary-subtle bg-primary-subtle bg-opacity-25 rounded-4 p-4 mb-3">
                                    <h6 class="fw-bold text-primary mb-1">
                                        <i class="bi bi-camera-fill me-1"></i>Unggah Foto / Scan Lembar Jawaban Perhitungan <span class="text-danger">*</span>
                                    </h6>
                                    <p class="small text-muted mb-3">
                                        Wajib melampirkan foto atau file PDF lembar jawaban perhitungan Anda agar dapat diperiksa oleh dosen (format JPG, PNG, WEBP, atau PDF, maksimal 20 MB).
                                    </p>
                                    <input type="file"
                                           class="form-control bg-white"
                                           id="input-file-lembar"
                                           name="file_lembar_jawaban"
                                           accept=".jpg,.jpeg,.png,.webp,.pdf"
                                           onchange="pratinjauLembarJawaban(this)">

                                    <div id="wadah-pratinjau-file" class="mt-3 d-none">
                                        <div class="small fw-semibold text-success mb-2" id="nama-file-terpilih"></div>
                                        <img id="gambar-pratinjau-lembar" src="" alt="Pratinjau Lembar Jawaban" class="img-fluid rounded-3 border d-none" style="max-height: 240px;">
                                    </div>
                                </div>
                            </div>

                            <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <button type="button"
                                        class="btn btn-outline-secondary rounded-3 fw-semibold"
                                        onclick="tampilkanLangkah({{ $daftarSoal->count() - 1 }})">
                                    <i class="bi bi-arrow-left me-1"></i>Kembali ke Soal Terakhir
                                </button>

                                <button type="button"
                                        class="btn btn-secondary rounded-3 fw-semibold px-4 py-2"
                                        id="btn-kumpulkan-final"
                                        disabled
                                        onclick="konfirmasiKirimFinal()">
                                    <i class="bi bi-lock-fill me-1"></i>Lengkapi Syarat untuk Mengumpulkan
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- Kolom Kanan: Navigasi Nomor Soal (Question Palette) --}}
                    <div class="col-lg-4">
                        <div class="kartu-materi sticky-top" style="top: 86px;">
                            <div class="header-materi py-3">
                                <h6 class="mb-0 fw-bold">
                                    <i class="bi bi-grid-3x3-gap-fill text-primary me-1"></i>Navigasi Nomor Soal
                                </h6>
                            </div>
                            <div class="p-3">
                                <div class="grid-nomor-cbt mb-3">
                                    @foreach ($daftarSoal as $index => $soalNav)
                                        <button type="button"
                                                class="btn-nomor-cbt {{ $index === 0 ? 'sedang-aktif' : '' }}"
                                                id="nav-nomor-{{ $index }}"
                                                onclick="tampilkanLangkah({{ $index }})">
                                            {{ $soalNav->nomor_urut }}
                                        </button>
                                    @endforeach
                                </div>

                                <div class="border-top pt-3 small text-muted d-flex flex-column gap-1 mb-3">
                                    <div><span class="indikator-legenda bg-primary me-2"></span>Sedang dibuka</div>
                                    <div><span class="indikator-legenda bg-success me-2"></span>Sudah dijawab lengkap</div>
                                    <div><span class="indikator-legenda bg-warning me-2"></span>Ditandai ragu-ragu</div>
                                    <div><span class="indikator-legenda bg-light border me-2"></span>Belum dijawab</div>
                                </div>

                                <button type="button"
                                        class="btn btn-outline-success w-100 rounded-3 fw-semibold"
                                        onclick="tampilkanLangkah({{ $daftarSoal->count() }})">
                                    <i class="bi bi-upload me-1"></i>Tahap Akhir & Kumpulkan
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        const totalSoalCbt = {{ $daftarSoal->count() }};
        const durasiDefaultDetik = {{ $durasiMenit * 60 }};
        const sesiCbtAktifServer = {{ ($sesiCbtAktif ?? false) ? 'true' : 'false' }};
        const sisaDetikAwalServer = {{ (int) ($sisaDetikServer ?? ($durasiMenit * 60)) }};
        const waktuMulaiAwalServer = {{ $waktuMulaiServer !== null ? (int) $waktuMulaiServer : 'null' }};
        const urlMulaiSesiServer = @json(route('pembelajaran.mulai_kuis', $subbab->id));
        const csrfTokenApp = @json(csrf_token());

        const kunciDraftStorage = 'cbt_obe_u{{ auth()->id() }}_s{{ $subbab->id }}';
        const baruSajaSubmit = {{ session()->has('riwayat_terbaru_id') ? 'true' : 'false' }};
        const sudahLulusKuis = {{ $sudahLulus ? 'true' : 'false' }};

        let indeksAktif = 0;
        let sisaDetik = sisaDetikAwalServer;
        let intervalTimer = null;
        let statusRagu = {};
        let ujianSedangBerjalan = false;
        let waktuMulaiTimestamp = waktuMulaiAwalServer ?? Math.floor(Date.now() / 1000);

        if (baruSajaSubmit || sudahLulusKuis || !sesiCbtAktifServer) {
            localStorage.removeItem(kunciDraftStorage);
        }

        window.addEventListener('beforeunload', function (e) {
            if (ujianSedangBerjalan) {
                e.preventDefault();
                e.returnValue = '';
            }
        });

        document.addEventListener('DOMContentLoaded', function () {
            if (window.MathJax && MathJax.typesetPromise) {
                MathJax.typesetPromise();
            }

            document.querySelectorAll('.input-jawaban-cbt').forEach(function (el) {
                el.addEventListener('input', function () {
                    perbaruiSemuaStatusNavigasi();
                    simpanDrafKeBrowser();
                });
                el.addEventListener('change', function () {
                    perbaruiSemuaStatusNavigasi();
                    simpanDrafKeBrowser();
                });
            });

            if (totalSoalCbt > 0 && !baruSajaSubmit && !sudahLulusKuis && sesiCbtAktifServer) {
                muatDrafDariBrowser();
                sisaDetik = sisaDetikAwalServer;
                if (waktuMulaiAwalServer !== null) {
                    waktuMulaiTimestamp = waktuMulaiAwalServer;
                }
                bukaRuangKerjaCbt();
            }
        });

        function aktifkanModeFokusUjian() {
            const areaCbt = document.getElementById('area-cbt');
            if (!areaCbt) return;

            let elemenSaatIni = areaCbt;
            while (elemenSaatIni && elemenSaatIni !== document.body) {
                const induk = elemenSaatIni.parentElement;
                if (!induk) break;

                Array.from(induk.children).forEach(function (saudara) {
                    if (
                        saudara !== elemenSaatIni &&
                        !['SCRIPT', 'STYLE', 'LINK'].includes(saudara.tagName)
                    ) {
                        saudara.classList.add('disembunyikan-mode-cbt');
                    }
                });

                if (induk !== document.body) {
                    induk.classList.add('layar-penuh-mode-cbt');
                }

                elemenSaatIni = induk;
            }

            ujianSedangBerjalan = true;
        }

        function bukaRuangKerjaCbt() {
            const elWaktuMulai = document.getElementById('input-waktu-mulai');
            if (elWaktuMulai) elWaktuMulai.value = waktuMulaiTimestamp;

            aktifkanModeFokusUjian();

            document.getElementById('layar-awal-cbt').classList.add('d-none');
            document.getElementById('area-cbt').classList.remove('d-none');

            perbaruiSemuaStatusNavigasi();
            tampilkanLangkah(0);
            jalankanTimerCbt();
        }

        async function mulaiCbt() {
            if (sudahLulusKuis) return;

            const btnMulai = document.getElementById('btn-mulai-cbt');
            const labelAsli = btnMulai ? btnMulai.innerHTML : '';

            if (btnMulai) {
                btnMulai.disabled = true;
                btnMulai.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Memulai Sesi Ujian...';
            }

            try {
                const response = await fetch(urlMulaiSesiServer, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfTokenApp,
                    },
                    body: JSON.stringify({})
                });

                const hasil = await response.json();

                if (!response.ok) {
                    throw new Error(hasil.pesan || 'Gagal memulai sesi ujian.');
                }

                if (hasil.status === 'baru') {
                    localStorage.removeItem(kunciDraftStorage);
                    statusRagu = {};
                } else {
                    muatDrafDariBrowser();
                }

                sisaDetik = Math.max(1, Number(hasil.sisa_detik) || durasiDefaultDetik);
                waktuMulaiTimestamp = Number(hasil.mulai_timestamp) || Math.floor(Date.now() / 1000);

                bukaRuangKerjaCbt();
            } catch (err) {
                if (btnMulai) {
                    btnMulai.disabled = false;
                    btnMulai.innerHTML = labelAsli;
                }
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Dapat Memulai Ujian',
                    text: err.message || 'Terjadi gangguan koneksi. Silakan coba kembali.',
                    confirmButtonColor: '#2563eb'
                });
            }
        }

        function jalankanTimerCbt() {
            if (intervalTimer) clearInterval(intervalTimer);
            perbaruiTampilanTimer();

            intervalTimer = setInterval(function () {
                sisaDetik--;
                perbaruiTampilanTimer();

                if (sisaDetik % 5 === 0) {
                    simpanDrafKeBrowser();
                }

                if (sisaDetik <= 0) {
                    clearInterval(intervalTimer);
                    ujianSedangBerjalan = false;
                    localStorage.removeItem(kunciDraftStorage);
                    const inputWaktuHabis = document.getElementById('input-waktu-habis');
                    if (inputWaktuHabis) inputWaktuHabis.value = '1';
                    document.getElementById('form-kuis-obe').submit();
                }
            }, 1000);
        }

        function perbaruiTampilanTimer() {
            const menit = Math.floor(Math.max(0, sisaDetik) / 60);
            const detik = Math.max(0, sisaDetik) % 60;
            const teks = String(menit).padStart(2, '0') + ':' + String(detik).padStart(2, '0');

            const elTimer = document.getElementById('tampilan-timer');
            const kotakTimer = document.getElementById('kotak-timer-cbt');
            if (elTimer) elTimer.textContent = teks;

            if (kotakTimer) {
                if (sisaDetik <= 60) {
                    kotakTimer.className = 'px-3 py-2 rounded-3 bg-danger text-white d-flex align-items-center gap-2 timer-kritis';
                } else if (sisaDetik <= 300) {
                    kotakTimer.className = 'px-3 py-2 rounded-3 bg-warning text-dark d-flex align-items-center gap-2';
                }
            }
        }

        function tampilkanLangkah(targetIndex) {
            if (targetIndex < 0 || targetIndex > totalSoalCbt) return;
            indeksAktif = targetIndex;

            document.querySelectorAll('.panel-soal').forEach(function (panel) {
                panel.classList.add('d-none');
            });

            const panelAkhir = document.getElementById('panel-akhir-cbt');
            if (panelAkhir) panelAkhir.classList.add('d-none');

            document.querySelectorAll('.btn-nomor-cbt').forEach(function (btn) {
                btn.classList.remove('sedang-aktif');
            });

            const labelPosisi = document.getElementById('label-posisi-soal');

            if (targetIndex < totalSoalCbt) {
                const panelTujuan = document.querySelector('.panel-soal[data-index="' + targetIndex + '"]');
                if (panelTujuan) {
                    panelTujuan.classList.remove('d-none');
                    if (window.MathJax && MathJax.typesetPromise) {
                        MathJax.typesetPromise([panelTujuan]);
                    }
                }

                const navBtn = document.getElementById('nav-nomor-' + targetIndex);
                if (navBtn) navBtn.classList.add('sedang-aktif');

                if (labelPosisi) {
                    labelPosisi.textContent = 'Soal ' + (targetIndex + 1) + ' dari ' + totalSoalCbt;
                }
            } else {
                if (panelAkhir) panelAkhir.classList.remove('d-none');
                if (labelPosisi) {
                    labelPosisi.textContent = 'Tahap Akhir • Rekap & Unggah Lembar Jawaban';
                }
                perbaruiRekapAkhir();
            }

            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function cekSoalTerjawab(index) {
            const panel = document.querySelector('.panel-soal[data-index="' + index + '"]');
            if (!panel) return false;

            const allCheckboxes = panel.querySelectorAll('input[type="checkbox"]');
            if (allCheckboxes.length > 0) {
                return panel.querySelectorAll('input[type="checkbox"]:checked').length > 0;
            }

            const selects = panel.querySelectorAll('select');
            for (const sel of selects) {
                if (sel.value.trim() === '') return false;
            }

            const texts = panel.querySelectorAll('input[type="text"]');
            for (const txt of texts) {
                if (txt.value.trim() === '') return false;
            }

            return (selects.length > 0 || texts.length > 0);
        }

        function toggleRagu(index) {
            statusRagu[index] = !statusRagu[index];
            perbaruiSemuaStatusNavigasi();
            simpanDrafKeBrowser();
        }

        function perbaruiSemuaStatusNavigasi() {
            let jumlahTerjawab = 0;

            for (let i = 0; i < totalSoalCbt; i++) {
                const navBtn = document.getElementById('nav-nomor-' + i);
                const badgeRagu = document.getElementById('badge-ragu-' + i);
                const btnRagu = document.getElementById('btn-ragu-' + i);
                const terjawab = cekSoalTerjawab(i);
                const ragu = !!statusRagu[i];

                if (terjawab) jumlahTerjawab++;

                if (navBtn) {
                    navBtn.classList.remove('status-terjawab', 'status-ragu');
                    if (ragu) {
                        navBtn.classList.add('status-ragu');
                    } else if (terjawab) {
                        navBtn.classList.add('status-terjawab');
                    }
                }

                if (badgeRagu) {
                    badgeRagu.classList.toggle('d-none', !ragu);
                }

                if (btnRagu) {
                    btnRagu.innerHTML = ragu
                        ? '<i class="bi bi-flag-fill me-1"></i>Batal Ragu-ragu'
                        : '<i class="bi bi-flag me-1"></i>Tandai Ragu-ragu';
                }
            }

            const headerTerjawab = document.getElementById('ringkasan-header-terjawab');
            if (headerTerjawab) {
                headerTerjawab.textContent = jumlahTerjawab + ' / ' + totalSoalCbt;
            }

            if (indeksAktif === totalSoalCbt) {
                perbaruiRekapAkhir();
            }
        }

        function perbaruiRekapAkhir() {
            let totalLengkap = 0;
            let terjawabTidakRagu = 0;
            let ragu = 0;
            let kosong = 0;

            const wadahNomor = document.getElementById('daftar-nomor-perhatian');
            const peringatanBox = document.getElementById('peringatan-belum-lengkap');

            if (wadahNomor) wadahNomor.innerHTML = '';

            for (let i = 0; i < totalSoalCbt; i++) {
                const isTerjawab = cekSoalTerjawab(i);
                const isRagu = !!statusRagu[i];

                if (isTerjawab) totalLengkap++;

                if (isRagu) {
                    ragu++;
                } else if (isTerjawab) {
                    terjawabTidakRagu++;
                } else {
                    kosong++;
                }

                if ((isRagu || !isTerjawab) && wadahNomor) {
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn btn-sm fw-bold ' + (isRagu ? 'btn-warning text-dark' : 'btn-outline-danger');
                    btn.textContent = 'No. ' + (i + 1) + (isRagu ? ' (Ragu-ragu)' : ' (Belum Lengkap)');
                    btn.onclick = function () { tampilkanLangkah(i); };
                    wadahNomor.appendChild(btn);
                }
            }

            document.getElementById('rekap-jumlah-terjawab').textContent = terjawabTidakRagu;
            document.getElementById('rekap-jumlah-ragu').textContent = ragu;
            document.getElementById('rekap-jumlah-kosong').textContent = kosong;

            const semuaTerjawab = (totalLengkap === totalSoalCbt);
            const bebasRagu = (ragu === 0);
            const inputLembar = document.getElementById('input-file-lembar');
            const lembarDiunggah = !!(inputLembar && inputLembar.files && inputLembar.files.length > 0);

            aturStatusSyarat(
                'syarat-semua-terjawab',
                semuaTerjawab,
                'Semua butir soal sudah terjawab lengkap (' + totalLengkap + ' / ' + totalSoalCbt + ')'
            );

            aturStatusSyarat(
                'syarat-tidak-ragu',
                bebasRagu,
                bebasRagu
                    ? 'Tidak ada soal yang masih ditandai ragu-ragu'
                    : 'Masih ada ' + ragu + ' soal dengan status ragu-ragu aktif'
            );

            aturStatusSyarat(
                'syarat-lembar-diupload',
                lembarDiunggah,
                lembarDiunggah
                    ? 'Foto / scan lembar jawaban perhitungan sudah diunggah'
                    : 'Foto / scan lembar jawaban perhitungan belum diunggah'
            );

            if (peringatanBox) {
                peringatanBox.classList.toggle('d-none', (semuaTerjawab && bebasRagu));
            }

            const btnKumpulkan = document.getElementById('btn-kumpulkan-final');
            if (btnKumpulkan) {
                const siapKirim = semuaTerjawab && bebasRagu && lembarDiunggah;
                btnKumpulkan.disabled = !siapKirim;
                if (siapKirim) {
                    btnKumpulkan.className = 'btn btn-success rounded-3 fw-semibold px-4 py-2';
                    btnKumpulkan.innerHTML = '<i class="bi bi-send-check-fill me-1"></i>Kumpulkan & Nilai Sekarang';
                } else {
                    btnKumpulkan.className = 'btn btn-secondary rounded-3 fw-semibold px-4 py-2';
                    btnKumpulkan.innerHTML = '<i class="bi bi-lock-fill me-1"></i>Lengkapi Syarat untuk Mengumpulkan';
                }
            }
        }

        function aturStatusSyarat(elementId, terpenuhi, teks) {
            const el = document.getElementById(elementId);
            if (!el) return;

            el.className = 'd-flex align-items-center gap-2 fw-semibold ' + (terpenuhi ? 'text-success' : 'text-danger');
            el.innerHTML = (terpenuhi
                ? '<i class="bi bi-check-circle-fill fs-6"></i>'
                : '<i class="bi bi-x-circle-fill fs-6"></i>') + '<span>' + teks + '</span>';
        }

        function pratinjauLembarJawaban(input) {
            const wadah = document.getElementById('wadah-pratinjau-file');
            const namaEl = document.getElementById('nama-file-terpilih');
            const imgEl = document.getElementById('gambar-pratinjau-lembar');
            const batasMaksimalByte = 20 * 1024 * 1024;

            if (!input.files || !input.files[0]) {
                wadah.classList.add('d-none');
                perbaruiRekapAkhir();
                return;
            }

            const file = input.files[0];

            if (file.size > batasMaksimalByte) {
                input.value = '';
                wadah.classList.add('d-none');
                perbaruiRekapAkhir();

                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran File Terlalu Besar',
                    text: 'Ukuran file maksimal adalah 20 MB. Silakan pilih file yang lebih kecil atau kompres terlebih dahulu.',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            wadah.classList.remove('d-none');
            namaEl.innerHTML = '<i class="bi bi-file-earmark-check-fill me-1"></i>File terpilih: ' + file.name;

            if (file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    imgEl.src = e.target.result;
                    imgEl.classList.remove('d-none');
                };
                reader.readAsDataURL(file);
            } else {
                imgEl.classList.add('d-none');
            }

            perbaruiRekapAkhir();
        }

        function konfirmasiKirimFinal() {
            for (let i = 0; i < totalSoalCbt; i++) {
                if (!cekSoalTerjawab(i)) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jawaban Belum Lengkap',
                        text: 'Soal nomor ' + (i + 1) + ' belum dijawab dengan lengkap.',
                        confirmButtonText: 'Periksa Soal',
                        confirmButtonColor: '#2563eb'
                    }).then(function () {
                        tampilkanLangkah(i);
                    });
                    return;
                }
                if (statusRagu[i]) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Masih Ada Tanda Ragu-ragu',
                        text: 'Soal nomor ' + (i + 1) + ' masih ditandai ragu-ragu. Nonaktifkan tanda ragu-ragu terlebih dahulu.',
                        confirmButtonText: 'Periksa Soal',
                        confirmButtonColor: '#2563eb'
                    }).then(function () {
                        tampilkanLangkah(i);
                    });
                    return;
                }
            }

            const inputLembar = document.getElementById('input-file-lembar');
            if (!inputLembar || !inputLembar.files || inputLembar.files.length === 0) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Lembar Jawaban Belum Diunggah',
                    text: 'Silakan unggah foto atau scan lembar jawaban perhitungan terlebih dahulu.',
                    confirmButtonText: 'Mengerti',
                    confirmButtonColor: '#2563eb'
                });
                return;
            }

            Swal.fire({
                icon: 'question',
                title: 'Kumpulkan & Nilai Sekarang?',
                text: 'Pastikan seluruh jawaban dan lembar jawaban perhitungan sudah benar. Jawaban yang sudah dikumpulkan tidak dapat diubah kembali.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Kumpulkan Sekarang',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#16a34a',
                cancelButtonColor: '#64748b',
                reverseButtons: true
            }).then(function (result) {
                if (result.isConfirmed) {
                    if (intervalTimer) clearInterval(intervalTimer);
                    ujianSedangBerjalan = false;
                    localStorage.removeItem(kunciDraftStorage);

                    Swal.fire({
                        title: 'Memproses & Menilai Jawaban...',
                        text: 'Mohon tunggu sebentar, sistem sedang mengunggah lembar jawaban dan menghitung nilai Anda.',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: function () {
                            Swal.showLoading();
                        }
                    });

                    document.getElementById('form-kuis-obe').submit();
                }
            });
        }

        function sisipkanSimbol(inputId, teks) {
            const el = document.getElementById(inputId);
            if (!el) return;
            const start = el.selectionStart ?? el.value.length;
            const end = el.selectionEnd ?? el.value.length;
            el.value = el.value.substring(0, start) + teks + el.value.substring(end);
            el.focus();
            el.selectionStart = el.selectionEnd = start + teks.length;
            perbaruiSemuaStatusNavigasi();
            simpanDrafKeBrowser();
        }

        function simpanDrafKeBrowser() {
            const dataForm = {};
            const checkboxTerpilih = [];

            document.querySelectorAll('.input-jawaban-cbt').forEach(function (el) {
                if (el.type === 'checkbox') {
                    if (el.checked) {
                        checkboxTerpilih.push({ name: el.name, value: el.value });
                    }
                } else {
                    dataForm[el.name] = el.value;
                }
            });

            localStorage.setItem(kunciDraftStorage, JSON.stringify({
                statusRagu: statusRagu,
                dataForm: dataForm,
                checkboxTerpilih: checkboxTerpilih
            }));
        }

        function muatDrafDariBrowser() {
            const raw = localStorage.getItem(kunciDraftStorage);
            if (!raw) return;

            try {
                const parsed = JSON.parse(raw);
                statusRagu = parsed.statusRagu || {};

                if (parsed.dataForm) {
                    Object.keys(parsed.dataForm).forEach(function (name) {
                        const el = document.querySelector('[name="' + CSS.escape(name) + '"]');
                        if (el && el.type !== 'checkbox') {
                            el.value = parsed.dataForm[name];
                        }
                    });
                }

                if (Array.isArray(parsed.checkboxTerpilih)) {
                    parsed.checkboxTerpilih.forEach(function (item) {
                        const cb = document.querySelector('input[type="checkbox"][name="' + CSS.escape(item.name) + '"][value="' + CSS.escape(item.value) + '"]');
                        if (cb) cb.checked = true;
                    });
                }
            } catch (e) {
                localStorage.removeItem(kunciDraftStorage);
            }
        }
    </script>
@endsection