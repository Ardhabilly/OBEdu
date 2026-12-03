@extends('layouts.dosen')

@section('judul_halaman', 'Kelola Bank Soal')

@section('konten')
    @php
        $labelTipe = [
            'checkbox' => 'Pilihan Ganda Majemuk (Checkbox)',
            'isian_teks' => 'Isian Teks Singkat',
            'dropdown' => 'Pilihan Dropdown',
            'isian_hp' => 'Himpunan Penyelesaian (x, y, z)',
            'isian_matriks' => 'Matriks Koefisien',
            'isian_ax_b' => 'Persamaan Matriks Ax = b',
            'isian_matriks_augmented' => 'Matriks yang diperbesar',
            'isian_obe' => 'Operasi Baris Elementer (Notasi + Matriks)',
            'isian_matriks_solusi' => 'Eliminasi Gauss / Gauss-Jordan (Matriks + Solusi)',
            'isian_spl_baris' => 'Konversi Baris Matriks ke SPL',
        ];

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
    @endphp

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Kelola Bank Soal Kuis & Evaluasi</h4>
            <p class="text-muted small mb-0">Atur butir soal, kunci jawaban, bobot penilaian, alokasi waktu, dan syarat kelulusan per kelas.</p>
        </div>

        @if ($kelasAktif)
            <div class="d-flex flex-wrap gap-2">
                <form action="{{ route('dosen.bank_soal.reset') }}" method="POST" id="form-reset-bawaan">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasAktif->id }}">
                    <button type="button" class="btn btn-outline-danger rounded-3 fw-semibold" onclick="konfirmasiResetBawaan()">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>Reset ke 56 Soal Bawaan
                    </button>
                </form>

                <a href="{{ route('dosen.bank_soal.tambah', ['kelas_id' => $kelasAktif->id, 'paket' => $filterPaket]) }}"
                   class="btn btn-primary rounded-3 fw-semibold">
                    <i class="bi bi-plus-circle-fill me-1"></i>Tambah Soal Baru
                </a>
            </div>
        @endif
    </div>

    {{-- Filter Kelas & Paket Ujian --}}
    <div class="kartu-panel p-3 p-md-4 mb-4">
        <div class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-bold text-muted">Pilih Kelas:</label>
                <select class="form-select" onchange="window.location.href=this.value">
                    @foreach ($daftarKelas as $kls)
                        <option value="{{ route('dosen.bank_soal.index', ['kelas_id' => $kls->id, 'paket' => $filterPaket]) }}"
                                {{ $kelasAktif && $kelasAktif->id === $kls->id ? 'selected' : '' }}>
                            {{ $kls->nama_kelas }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label small fw-bold text-muted d-block">Pilih Paket Kuis / Evaluasi:</label>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($daftarBab as $bab)
                        @php $kodePaket = 'bab_' . $bab->nomor_bab; @endphp
                        <a href="{{ route('dosen.bank_soal.index', ['kelas_id' => $kelasAktif?->id, 'paket' => $kodePaket]) }}"
                           class="btn btn-sm rounded-3 fw-semibold {{ $filterPaket === $kodePaket ? 'btn-primary' : 'btn-outline-secondary' }}">
                            Kuis Bab {{ $bab->nomor_bab }}
                        </a>
                    @endforeach

                    <a href="{{ route('dosen.bank_soal.index', ['kelas_id' => $kelasAktif?->id, 'paket' => 'evaluasi_akhir']) }}"
                       class="btn btn-sm rounded-3 fw-semibold {{ $filterPaket === 'evaluasi_akhir' ? 'btn-primary' : 'btn-outline-secondary' }}">
                        Evaluasi Akhir
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if ($kelasAktif)
        {{-- Panel Pengaturan Waktu & Syarat Kelulusan --}}
        @if ($subbabUjianAktif)
            <div class="kartu-panel p-3 p-md-4 mb-4 border-primary-subtle">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div>
                        <h6 class="fw-bold mb-0 text-dark">
                            <i class="bi bi-sliders2-vertical text-primary me-1"></i>Pengaturan Waktu & Syarat Kelulusan ({{ $judulPaket }})
                        </h6>
                        <small class="text-muted">Berlaku khusus untuk mahasiswa di kelas <strong>{{ $kelasAktif->nama_kelas }}</strong>.</small>
                    </div>
                    <span class="badge {{ ($pengaturanUjian['sudah_diatur'] ?? false) ? 'bg-primary-subtle text-primary border border-primary-subtle' : 'bg-light text-secondary border' }} px-3 py-2">
                        {{ ($pengaturanUjian['sudah_diatur'] ?? false) ? 'Pengaturan Khusus Kelas' : 'Pengaturan Bawaan Modul' }}
                    </span>
                </div>

                <form action="{{ route('dosen.bank_soal.pengaturan.simpan') }}" method="POST">
                    @csrf
                    <input type="hidden" name="kelas_id" value="{{ $kelasAktif->id }}">
                    <input type="hidden" name="subbab_id" value="{{ $subbabUjianAktif->id }}">
                    <input type="hidden" name="paket" value="{{ $filterPaket }}">

                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label for="input-alokasi-waktu" class="form-label small fw-bold text-muted mb-1">
                                Alokasi Waktu Pengerjaan
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       id="input-alokasi-waktu"
                                       name="alokasi_waktu"
                                       class="form-control @error('alokasi_waktu') is-invalid @enderror"
                                       min="1"
                                       max="300"
                                       value="{{ old('alokasi_waktu', $pengaturanUjian['alokasi_waktu'] ?? 30) }}"
                                       required>
                                <span class="input-group-text bg-light fw-semibold">Menit</span>
                            </div>
                            @error('alokasi_waktu')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="input-batas-lulus" class="form-label small fw-bold text-muted mb-1">
                                Nilai Minimal Kelulusan (KKM)
                            </label>
                            <div class="input-group">
                                <input type="number"
                                       id="input-batas-lulus"
                                       name="batas_lulus"
                                       class="form-control @error('batas_lulus') is-invalid @enderror"
                                       min="0"
                                       max="100"
                                       value="{{ old('batas_lulus', $pengaturanUjian['batas_lulus'] ?? 70) }}"
                                       required>
                                <span class="input-group-text bg-light fw-semibold">Nilai (0–100)</span>
                            </div>
                            @error('batas_lulus')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4 d-flex justify-content-md-end">
                            <button type="submit" class="btn btn-warning text-dark rounded-3 fw-semibold w-100 w-md-auto px-4">
                                <i class="bi bi-pencil-square me-1"></i>Ubah Pengaturan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h5 class="fw-bold mb-0">{{ $judulPaket }}</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-dark px-3 py-2">Jumlah Soal: {{ $daftarSoal->count() }}</span>
                <span class="badge {{ (float) $totalBobot === 100.0 ? 'bg-success' : 'bg-warning text-dark' }} px-3 py-2">
                    Total Bobot: {{ $totalBobot }} Poin
                </span>
            </div>
        </div>

        @if ($daftarSoal->isEmpty())
            <div class="kartu-panel p-5 text-center text-muted">
                Belum ada soal pada paket ini. Klik <strong>Tambah Soal Baru</strong> atau <strong>Reset ke 56 Soal Bawaan</strong>.
            </div>
        @else
            <div class="d-flex flex-column gap-3">
                @foreach ($daftarSoal as $soal)
                    @php
                        $cfg = $soal->konfigurasi_soal ?? [];
                        $kunci = $soal->kunci_jawaban;
                    @endphp

                    <div class="kartu-panel p-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-2 mb-3 border-bottom">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span class="badge bg-primary rounded-pill px-3 py-2">No. {{ $soal->nomor_urut }}</span>
                                <span class="badge bg-light text-dark border px-3 py-2">
                                    {{ $labelTipe[$soal->tipe_soal] ?? $soal->tipe_soal }}
                                </span>
                                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2">
                                    Bobot: {{ $soal->bobot }} Poin
                                </span>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="{{ route('dosen.bank_soal.edit', $soal->id) }}" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold">
                                    <i class="bi bi-pencil-square me-1"></i>Edit Soal
                                </a>

                                <form action="{{ route('dosen.bank_soal.hapus', $soal->id) }}" method="POST" class="form-hapus-soal" data-nomor="{{ $soal->nomor_urut }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-2">{!! $soal->pertanyaan !!}</div>

                        @if ($soal->instruksi_tambahan)
                            <div class="small text-muted fst-italic mb-2">
                                <i class="bi bi-info-circle me-1"></i>{{ $soal->instruksi_tambahan }}
                            </div>
                        @endif

                        <details class="mt-2" ontoggle="if (this.open && window.MathJax && MathJax.typesetPromise) { MathJax.typesetPromise([this]); }">
                            <summary class="small fw-semibold text-primary" style="cursor: pointer;">
                                <i class="bi bi-key-fill me-1"></i>Lihat Kunci Jawaban
                            </summary>

                            <div class="bg-light border rounded-3 p-3 mt-2 small">
                                @switch($soal->tipe_soal)
                                    @case('checkbox')
                                        @php
                                            $opsiList = $cfg['opsi'] ?? [];
                                            $kunciIdx = is_array($kunci) ? array_map('intval', $kunci) : [];
                                        @endphp
                                        <div class="fw-semibold text-success mb-1">Pilihan Jawaban Benar:</div>
                                        <ul class="mb-0 ps-3 d-flex flex-column gap-1">
                                            @foreach ($kunciIdx as $idxK)
                                                <li>{!! $opsiList[$idxK] ?? 'Opsi #' . ($idxK + 1) !!}</li>
                                            @endforeach
                                        </ul>
                                        @break

                                    @case('isian_teks')
                                        @php
                                            $jawabanUtama = is_array($kunci) ? ($kunci[0] ?? '-') : $kunci;
                                            $alternatif = is_array($kunci) ? array_slice($kunci, 1) : [];
                                        @endphp
                                        <div>
                                            <span class="text-muted">Jawaban Utama:</span>
                                            <span class="fw-bold text-success">{{ $jawabanUtama }}</span>
                                        </div>
                                        @if (!empty($alternatif))
                                            <div class="mt-1 text-muted">
                                                Alternatif Diterima: <span class="text-dark">{{ implode(', ', $alternatif) }}</span>
                                            </div>
                                        @endif
                                        @break

                                    @case('dropdown')
                                        @php
                                            $opsiList = $cfg['opsi'] ?? [];
                                            $jawabanBenar = is_array($kunci) ? ($kunci[0] ?? '-') : $kunci;
                                        @endphp
                                        <div class="mb-1">
                                            <span class="text-muted">Jawaban Benar:</span>
                                            <span class="badge bg-success ms-1">{{ $jawabanBenar }}</span>
                                        </div>
                                        @if (!empty($opsiList))
                                            <div class="text-muted">
                                                Pilihan Tersedia: <span class="text-dark">{{ implode(', ', $opsiList) }}</span>
                                            </div>
                                        @endif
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
                                        <div class="fw-semibold text-success mb-1">Himpunan Penyelesaian:</div>
                                        <div class="fs-6">\(\text{HP} = \left\{ {!! implode(',\;\; ', $elemenHpK) !!} \right\}\)</div>
                                        @break

                                    @case('isian_matriks')
                                        <div class="fw-semibold text-success mb-1">Kunci Matriks:</div>
                                        <div class="overflow-auto">{!! $formatMatriksLatex($kunci, false) !!}</div>
                                        @break

                                    @case('isian_matriks_augmented')
                                        <div class="fw-semibold text-success mb-1">Kunci Matriks yang Diperbesar:</div>
                                        <div class="overflow-auto">{!! $formatMatriksLatex($kunci, true) !!}</div>
                                        @break

                                    @case('isian_ax_b')
                                        @if (is_array($kunci))
                                            @php
                                                $matA = is_array($kunci['A'] ?? null) ? $kunci['A'] : [];
                                                $vecX = is_array($kunci['x'] ?? null) ? $kunci['x'] : [];
                                                $vecB = is_array($kunci['b'] ?? null) ? $kunci['b'] : [];

                                                $rowsA = array_map(fn ($r) => implode(' & ', array_map('e', $r)), $matA);
                                                $rowsX = array_map(fn ($v) => e((string) $v), $vecX);
                                                $rowsB = array_map(fn ($v) => e((string) $v), $vecB);
                                            @endphp
                                            <div class="fw-semibold text-success mb-1">Notasi \(A\mathbf{x} = \mathbf{b}\):</div>
                                            <div class="overflow-auto">
                                                $$\begin{bmatrix} {!! implode(' \\\\ ', $rowsA) !!} \end{bmatrix} \begin{bmatrix} {!! implode(' \\\\ ', $rowsX) !!} \end{bmatrix} = \begin{bmatrix} {!! implode(' \\\\ ', $rowsB) !!} \end{bmatrix}$$
                                            </div>
                                        @endif
                                        @break

                                    @case('isian_obe')
                                        @php
                                            $notasiList = is_array($kunci) && is_array($kunci['notasi'] ?? null) ? $kunci['notasi'] : [];
                                        @endphp
                                        <div class="mb-2">
                                            <span class="text-muted">Notasi OBE:</span>
                                            <span class="fw-bold text-success ms-1">{{ $notasiList[0] ?? '-' }}</span>
                                            @if (count($notasiList) > 1)
                                                <span class="text-muted ms-1">(alternatif: {{ implode(', ', array_slice($notasiList, 1)) }})</span>
                                            @endif
                                        </div>
                                        <div class="fw-semibold text-muted mb-1">Matriks Hasil OBE:</div>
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
                                        <div class="fw-semibold text-muted mb-1">{{ $cfg['label_matriks'] ?? 'Matriks Akhir:' }}</div>
                                        <div class="overflow-auto">
                                            {!! $formatMatriksLatex(is_array($kunci) ? ($kunci['matriks'] ?? []) : [], true) !!}
                                        </div>
                                        <div class="mt-1">
                                            <span class="text-muted">Solusi:</span>
                                            <span class="ms-1">\({!! implode(',\;\; ', $pasanganSolK) !!}\)</span>
                                        </div>
                                        @break

                                    @case('isian_spl_baris')
                                        @if (is_array($kunci))
                                            <div class="fw-semibold text-success mb-1">Sistem Persamaan Linear:</div>
                                            <ol class="mb-0 ps-3 d-flex flex-column gap-1">
                                                @foreach ($kunci as $opsiBaris)
                                                    @php
                                                        $utama = is_array($opsiBaris) ? ($opsiBaris[0] ?? '-') : $opsiBaris;
                                                        $alternatif = is_array($opsiBaris) ? array_slice($opsiBaris, 1) : [];
                                                    @endphp
                                                    <li>
                                                        \({{ $utama }}\)
                                                        @if (!empty($alternatif))
                                                            <span class="text-muted ms-1">(alternatif: {{ implode(', ', $alternatif) }})</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ol>
                                        @endif
                                        @break
                                @endswitch
                            </div>
                        </details>
                    </div>
                @endforeach
            </div>
        @endif
    @endif
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('.form-hapus-soal').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const nomor = $(this).data('nomor');

            Swal.fire({
                icon: 'warning',
                title: 'Hapus Soal No. ' + nomor + '?',
                text: 'Butir soal ini akan dihapus dari bank soal kelas.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                reverseButtons: true
            }).then(function (res) {
                if (res.isConfirmed) form.submit();
            });
        });
    });

    function konfirmasiResetBawaan() {
        Swal.fire({
            icon: 'warning',
            title: 'Reset Bank Soal Kelas?',
            text: 'Seluruh perubahan soal pada kelas ini akan diganti kembali dengan 56 soal standar bawaan modul.',
            showCancelButton: true,
            confirmButtonText: 'Ya, Reset Sekarang',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            reverseButtons: true
        }).then(function (res) {
            if (res.isConfirmed) {
                document.getElementById('form-reset-bawaan').submit();
            }
        });
    }
</script>
@endpush