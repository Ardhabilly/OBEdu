@extends('layouts.dosen')

@section('judul_halaman', 'Koreksi Jawaban - ' . $mahasiswa->nama)

@section('konten')
    <style>
        .target-kartu-soal {
            scroll-margin-top: 90px;
            transition: box-shadow 0.3s ease, border-color 0.3s ease;
        }
        .sorot-kartu-soal {
            box-shadow: 0 0 0 0.25rem rgba(37, 99, 235, 0.28) !important;
            border-color: #2563eb !important;
        }
        .panel-navigasi-mengambang {
            position: fixed;
            bottom: 24px;
            right: 24px;
            width: 300px;
            max-width: calc(100vw - 32px);
            z-index: 1040;
            border-radius: 1rem;
            background-color: #ffffff;
            border: 1px solid #cbd5e1;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.16);
        }
        .grid-nomor-mengambang {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 6px;
            max-height: 210px;
            overflow-y: auto;
        }
        .btn-nomor-mengambang {
            font-size: 0.8rem;
            font-weight: 700;
            padding: 6px 0;
            border-radius: 0.5rem;
            border: 2px solid transparent;
            color: #ffffff;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .btn-nomor-mengambang:hover {
            transform: translateY(-1px);
            color: #ffffff;
            opacity: 0.92;
        }
        .btn-nomor-mengambang.sedang-dilihat {
            border-color: #0f172a;
            box-shadow: 0 0 0 2px #bfdbfe;
        }
        .tombol-buka-navigasi {
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 1040;
            box-shadow: 0 10px 24px rgba(15, 23, 42, 0.2);
        }
    </style>

    @php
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
            if ($jumlahKolom === 0) return '<span class="text-muted fst-italic">Kosong</span>';

            $barisLatex = [];
            foreach ($matriks as $baris) {
                $sel = [];
                for ($c = 0; $c < $jumlahKolom; $c++) {
                    $sel[] = isset($baris[$c]) && trim((string) $baris[$c]) !== ''
                        ? e(trim((string) $baris[$c]))
                        : '?';
                }
                $barisLatex[] = implode(' & ', $sel);
            }

            if ($augmented && $jumlahKolom > 1) {
                $specKolom = str_repeat('c', $jumlahKolom - 1) . ':c';
                return '$$\left[\begin{array}{' . $specKolom . '} ' . implode(' \\\\ ', $barisLatex) . ' \end{array}\right]$$';
            }

            return '$$\begin{bmatrix} ' . implode(' \\\\ ', $barisLatex) . ' \end{bmatrix}$$';
        };

        $petaDetailJawaban = $riwayat->detailJawaban->keyBy('bank_soal_kuis_id');
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Pemeriksaan Lembar Jawaban & Koreksi Nilai</h4>
            <p class="text-muted small mb-0">
                Mahasiswa: <strong>{{ $mahasiswa->nama }}</strong> • Aktivitas: <strong>{{ $subbab->jenis === 'evaluasi_akhir' ? 'Evaluasi Akhir' : 'Kuis Bab ' . ($subbab->bab?->nomor_bab ?? '-') }}</strong> (Percobaan ke-{{ $riwayat->percobaan_ke }})
            </p>
        </div>

        <a href="{{ route('dosen.penilaian.index', ['kelas_id' => $mahasiswa->kelas_id]) }}"
           class="btn btn-outline-secondary rounded-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Rekap Nilai
        </a>
    </div>

    {{-- Navigasi Antar Percobaan jika Mahasiswa Pernah Mengulang --}}
    @if ($semuaPercobaan->count() > 1)
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
            <span class="small fw-bold text-muted">Pilih Riwayat Percobaan:</span>
            @foreach ($semuaPercobaan as $pc)
                <a href="{{ route('dosen.penilaian.detail', $pc->id) }}"
                   class="btn btn-sm rounded-3 {{ $pc->id === $riwayat->id ? 'btn-primary' : 'btn-outline-secondary' }}">
                    Percobaan ke-{{ $pc->percobaan_ke }} ({{ \App\Models\RiwayatKuis::formatNilai($pc->skor) }}{{ $pc->durasi_singkat ? ' • ' . $pc->durasi_singkat : '' }})
                </a>
            @endforeach
        </div>
    @endif

    <div id="bagian-penilaian-atas" class="row g-4 mb-4">
        {{-- Kolom Kiri: Pratinjau Foto / PDF Lembar Jawaban Perhitungan --}}
        <div class="col-lg-7">
            <div class="kartu-panel p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-file-earmark-image text-primary me-1"></i>Lembar Jawaban Perhitungan Mahasiswa
                    </h6>
                    @if ($riwayat->file_lembar_jawaban)
                        <a href="{{ asset('storage/' . $riwayat->file_lembar_jawaban) }}" target="_blank" class="btn btn-outline-dark btn-sm rounded-3">
                            <i class="bi bi-arrows-fullscreen me-1"></i>Buka Ukuran Penuh
                        </a>
                    @endif
                </div>

                @if ($riwayat->file_lembar_jawaban)
                    @php
                        $ekstensi = strtolower(pathinfo($riwayat->file_lembar_jawaban, PATHINFO_EXTENSION));
                    @endphp
                    @if ($ekstensi === 'pdf')
                        <div class="ratio ratio-4x3 border rounded-3 overflow-hidden">
                            <iframe src="{{ asset('storage/' . $riwayat->file_lembar_jawaban) }}" title="Lembar Jawaban PDF"></iframe>
                        </div>
                    @else
                        <div class="text-center bg-light border rounded-3 p-2">
                            <img src="{{ asset('storage/' . $riwayat->file_lembar_jawaban) }}"
                                 alt="Lembar Jawaban Mahasiswa"
                                 class="img-fluid rounded-3"
                                 style="max-height: 480px;">
                        </div>
                    @endif
                @else
                    <div class="alert alert-warning mb-0">
                        Mahasiswa belum mengunggah file lembar jawaban perhitungan pada percobaan ini.
                    </div>
                @endif
            </div>
        </div>

        {{-- Kolom Kanan: Form Koreksi Nilai & Catatan Dosen --}}
        <div class="col-lg-5">
            <div class="kartu-panel p-4 h-100">
                <h6 class="fw-bold mb-3">
                    <i class="bi bi-pencil-square text-primary me-1"></i>Penilaian & Catatan Dosen
                </h6>

                <div class="border rounded-3 p-3 bg-light mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Waktu Pengumpulan:</span>
                        <span class="fw-semibold">{{ $riwayat->waktu_pengerjaan?->format('d M Y, H:i') ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Durasi Pengerjaan:</span>
                        <span class="fw-semibold text-primary">
                            <i class="bi bi-stopwatch me-1"></i>{{ $riwayat->durasi_format ?? 'Belum tercatat' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Nilai Murni Sistem:</span>
                        <span class="fw-semibold">{{ \App\Models\RiwayatKuis::formatNilai($riwayat->skor_otomatis ?? $riwayat->skor) }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span class="text-muted">Batas Minimal Kelulusan:</span>
                        <span class="fw-semibold">{{ \App\Models\RiwayatKuis::formatNilai($subbab->batas_lulus) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Status Saat Ini:</span>
                        <span class="badge {{ $riwayat->status_lulus ? 'bg-success' : 'bg-danger' }}">
                            {{ $riwayat->status_lulus ? 'LULUS' : 'BELUM LULUS' }}
                        </span>
                    </div>
                </div>

                <form action="{{ route('dosen.penilaian.koreksi', $riwayat->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nilai Akhir Resmi (0 - 100)</label>
                        <input type="number"
                               name="skor_baru"
                               step="1"
                               min="0"
                               max="100"
                               class="form-control fw-bold fs-5"
                               value="{{ old('skor_baru', (int) round($riwayat->skor)) }}"
                               required>
                        <div class="form-text">
                            Jika nilai akhir diubah menjadi ≥ {{ $subbab->batas_lulus }}, status kelulusan dan tahapan berikutnya pada akun mahasiswa akan terbuka otomatis.
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Catatan / Umpan Balik Dosen untuk Mahasiswa</label>
                        <textarea name="catatan_dosen"
                                  class="form-control"
                                  rows="4"
                                  placeholder="Tuliskan evaluasi langkah perhitungan pada lembar jawaban mahasiswa...">{{ old('catatan_dosen', $riwayat->catatan_dosen) }}</textarea>
                    </div>

                    @php
                        $sudahDiperiksa = !empty($riwayat->catatan_dosen)
                            || !empty($riwayat->dikoreksi_oleh)
                            || ($riwayat->skor_otomatis !== null && (float) $riwayat->skor !== (float) $riwayat->skor_otomatis)
                            || ($riwayat->updated_at && $riwayat->created_at && $riwayat->updated_at->gt($riwayat->created_at));
                    @endphp

                    @if ($sudahDiperiksa)
                        <button type="submit" class="btn btn-warning text-dark w-100 rounded-3 fw-semibold py-2">
                            <i class="bi bi-pencil-square me-1"></i>Ubah Koreksi & Catatan
                        </button>
                        <div class="text-center text-muted small mt-2">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>Sudah diperiksa
                            @if (!empty($riwayat->dikoreksi_oleh))
                                oleh <strong>{{ $riwayat->dikoreksi_oleh }}</strong>
                            @endif
                        </div>
                    @else
                        <button type="submit" class="btn btn-primary w-100 rounded-3 fw-semibold py-2">
                            <i class="bi bi-check-circle-fill me-1"></i>Simpan Koreksi & Catatan
                        </button>
                    @endif
                </form>
            </div>
        </div>
    </div>

    {{-- Rincian Jawaban Digital per Butir Soal --}}
    <div class="kartu-panel p-4">
        <h6 class="fw-bold mb-3">
            <i class="bi bi-list-check text-primary me-1"></i>Rincian Jawaban Digital per Nomor Soal
        </h6>

        <div class="d-flex flex-column gap-3">
            @foreach ($daftarSoal as $soal)
                @php
                    $cfg = $soal->konfigurasi_soal ?? [];
                    $detail = $petaDetailJawaban->get($soal->id);
                    $jawabanUser = $detail?->jawaban_pengguna;
                    $kunci = $soal->kunci_jawaban;
                    $isBenar = $detail?->is_benar ?? false;
                @endphp

                <div id="kartu-soal-{{ $soal->nomor_urut }}" class="border rounded-4 p-4 bg-white target-kartu-soal">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                        <span class="badge bg-primary rounded-pill px-3 py-2">Soal No. {{ $soal->nomor_urut }}</span>
                        <span class="badge {{ $isBenar ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                            {{ $isBenar ? 'Benar' : 'Belum Tepat' }} ({{ \App\Models\RiwayatKuis::formatNilai($detail?->skor_diperoleh ?? 0) }} / {{ \App\Models\RiwayatKuis::formatNilai($soal->bobot) }} poin)
                        </span>
                    </div>

                    <div class="konten-pertanyaan-detail mb-3 pb-2">{!! $soal->pertanyaan !!}</div>

                    <div class="row g-3 mt-1 pt-3 border-top">
                        {{-- Kolom Jawaban Mahasiswa --}}
                        <div class="col-md-6">
                            <div class="rounded-3 p-3 h-100 border bg-light">
                                <div class="small fw-bold text-dark mb-2">Jawaban Mahasiswa:</div>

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
                                        <div class="overflow-auto">{!! $formatMatriksLatex($jawabanUser, false) !!}</div>
                                        @break

                                    @case('isian_matriks_augmented')
                                        <div class="overflow-auto">{!! $formatMatriksLatex($jawabanUser, true) !!}</div>
                                        @break

                                    @case('isian_ax_b')
                                        @if (is_array($jawabanUser))
                                            @php
                                                $matA = is_array($jawabanUser['A'] ?? null) ? $jawabanUser['A'] : [];
                                                $vecX = is_array($jawabanUser['x'] ?? null) ? $jawabanUser['x'] : [];
                                                $vecB = is_array($jawabanUser['b'] ?? null) ? $jawabanUser['b'] : [];

                                                $formatSel = fn ($v) => trim((string) $v) !== '' ? e(trim((string) $v)) : '?';
                                                $rowsA = array_map(fn ($r) => implode(' & ', array_map($formatSel, is_array($r) ? $r : [])), $matA);
                                                $rowsX = array_map($formatSel, $vecX);
                                                $rowsB = array_map($formatSel, $vecB);
                                            @endphp
                                            <div class="overflow-auto">
                                                $$\begin{bmatrix} {!! implode(' \\\\ ', $rowsA) !!} \end{bmatrix} \begin{bmatrix} {!! implode(' \\\\ ', $rowsX) !!} \end{bmatrix} = \begin{bmatrix} {!! implode(' \\\\ ', $rowsB) !!} \end{bmatrix}$$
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
                                        <div class="small mt-1 text-center">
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
                                <div class="small fw-bold text-primary mb-2">Kunci Jawaban:</div>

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
                                        <div class="overflow-auto">{!! $formatMatriksLatex($kunci, false) !!}</div>
                                        @break

                                    @case('isian_matriks_augmented')
                                        <div class="overflow-auto">{!! $formatMatriksLatex($kunci, true) !!}</div>
                                        @break

                                    @case('isian_ax_b')
                                        @if (is_array($kunci))
                                            @php
                                                $matAK = is_array($kunci['A'] ?? null) ? $kunci['A'] : [];
                                                $vecXK = is_array($kunci['x'] ?? null) ? $kunci['x'] : [];
                                                $vecBK = is_array($kunci['b'] ?? null) ? $kunci['b'] : [];

                                                $rowsAK = array_map(fn ($r) => implode(' & ', array_map('e', is_array($r) ? $r : [])), $matAK);
                                                $rowsXK = array_map(fn ($v) => e((string) $v), $vecXK);
                                                $rowsBK = array_map(fn ($v) => e((string) $v), $vecBK);
                                            @endphp
                                            <div class="overflow-auto">
                                                $$\begin{bmatrix} {!! implode(' \\\\ ', $rowsAK) !!} \end{bmatrix} \begin{bmatrix} {!! implode(' \\\\ ', $rowsXK) !!} \end{bmatrix} = \begin{bmatrix} {!! implode(' \\\\ ', $rowsBK) !!} \end{bmatrix}$$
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
                                        <div class="small mt-1 text-center">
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
        </div>
    </div>

    {{-- Panel Mengambang Navigasi Nomor Soal (Dapat di-Minimize) --}}
    @if ($daftarSoal->isNotEmpty())
        @php
            $jumlahBenarNav = $daftarSoal->filter(function ($item) use ($petaDetailJawaban) {
                $det = $petaDetailJawaban->get($item->id);
                return $det && (bool) $det->is_benar;
            })->count();
        @endphp

        {{-- Tampilan Terbuka (Expanded) --}}
        <div id="panel-navigasi-soal" class="panel-navigasi-mengambang">
            <div class="d-flex justify-content-between align-items-center px-3 py-2 border-bottom bg-light"
                 style="border-top-left-radius: 1rem; border-top-right-radius: 1rem;">
                <div class="d-flex align-items-center gap-2">
                    <span class="fw-bold small text-dark">
                        <i class="bi bi-grid-3x3-gap-fill text-primary me-1"></i>Navigasi Soal
                    </span>
                    <span class="badge bg-success-subtle text-success border border-success-subtle">
                        {{ $jumlahBenarNav }}/{{ $daftarSoal->count() }} Benar
                    </span>
                </div>
                <button type="button"
                        onclick="aturMinimizeNavigasi(true)"
                        class="btn btn-sm btn-outline-secondary py-0 px-2 rounded-2"
                        title="Perkecil panel navigasi">
                    <i class="bi bi-dash-lg"></i>
                </button>
            </div>

            <div class="p-3">
                <div class="grid-nomor-mengambang mb-2">
                    @foreach ($daftarSoal as $itemNav)
                        @php
                            $detailNav = $petaDetailJawaban->get($itemNav->id);
                            $statusBenarNav = $detailNav ? (bool) $detailNav->is_benar : false;
                        @endphp
                        <button type="button"
                                data-nav-nomor="{{ $itemNav->nomor_urut }}"
                                onclick="lompatKeSoal({{ $itemNav->nomor_urut }})"
                                title="No. {{ $itemNav->nomor_urut }}: {{ $statusBenarNav ? 'Benar' : 'Belum Tepat' }}"
                                class="btn btn-nomor-mengambang"
                                style="background-color: {{ $statusBenarNav ? '#15803d' : '#e11d48' }};">
                            {{ $itemNav->nomor_urut }}
                        </button>
                    @endforeach
                </div>

                <div class="d-flex justify-content-between align-items-center pt-2 border-top small">
                    <div class="d-flex align-items-center gap-2 text-muted" style="font-size: 0.72rem;">
                        <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #15803d;"></span>Benar</span>
                        <span><span class="d-inline-block rounded-circle me-1" style="width: 8px; height: 8px; background-color: #e11d48;"></span>Belum Tepat</span>
                    </div>
                    <button type="button"
                            onclick="gulirKeFormNilai()"
                            class="btn btn-link btn-sm text-decoration-none fw-semibold p-0"
                            style="font-size: 0.75rem;">
                        <i class="bi bi-arrow-up-circle me-1"></i>Ke Form Nilai
                    </button>
                </div>
            </div>
        </div>

        {{-- Tampilan Diperkecil (Minimized) --}}
        <button type="button"
                id="tombol-buka-navigasi"
                onclick="aturMinimizeNavigasi(false)"
                class="btn btn-primary rounded-pill px-3 py-2 fw-semibold tombol-buka-navigasi d-none">
            <i class="bi bi-grid-3x3-gap-fill me-1"></i>Navigasi Soal
            <span class="badge bg-white text-primary ms-1">{{ $jumlahBenarNav }}/{{ $daftarSoal->count() }}</span>
        </button>
    @endif
@endsection

@push('scripts')
<script>
    const KUNCI_MINIMIZE_NAV = 'dosen_navigasi_soal_minimized';

    document.addEventListener('DOMContentLoaded', function () {
        const tersimpanMinimize = sessionStorage.getItem(KUNCI_MINIMIZE_NAV) === '1';
        aturMinimizeNavigasi(tersimpanMinimize);
        pantauSoalAktifSaatScroll();
    });

    function aturMinimizeNavigasi(minimize) {
        const panel = document.getElementById('panel-navigasi-soal');
        const tombolBuka = document.getElementById('tombol-buka-navigasi');
        if (!panel || !tombolBuka) return;

        panel.classList.toggle('d-none', minimize);
        tombolBuka.classList.toggle('d-none', !minimize);
        sessionStorage.setItem(KUNCI_MINIMIZE_NAV, minimize ? '1' : '0');
    }

    function lompatKeSoal(nomorUrut) {
        const kartuTujuan = document.getElementById('kartu-soal-' + nomorUrut);
        if (!kartuTujuan) return;

        kartuTujuan.scrollIntoView({ behavior: 'smooth', block: 'start' });
        tandaiTombolNavAktif(nomorUrut);

        kartuTujuan.classList.add('sorot-kartu-soal');
        setTimeout(() => {
            kartuTujuan.classList.remove('sorot-kartu-soal');
        }, 1600);
    }

    function gulirKeFormNilai() {
        const bagianAtas = document.getElementById('bagian-penilaian-atas');
        if (bagianAtas) {
            bagianAtas.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }
    }

    function tandaiTombolNavAktif(nomorUrut) {
        document.querySelectorAll('.btn-nomor-mengambang').forEach((btn) => {
            btn.classList.toggle('sedang-dilihat', String(btn.dataset.navNomor) === String(nomorUrut));
        });
    }

    function pantauSoalAktifSaatScroll() {
        const semuaKartu = document.querySelectorAll('.target-kartu-soal');
        if (!semuaKartu.length || !('IntersectionObserver' in window)) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    const nomor = entry.target.id.replace('kartu-soal-', '');
                    tandaiTombolNavAktif(nomor);
                }
            });
        }, {
            rootMargin: '-120px 0px -65% 0px',
            threshold: 0.05
        });

        semuaKartu.forEach((kartu) => observer.observe(kartu));
    }
</script>
@endpush