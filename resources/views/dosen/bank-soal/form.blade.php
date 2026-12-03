@extends('layouts.dosen')

@section('judul_halaman', $modeEdit ? 'Edit Soal No. ' . $soal->nomor_urut : 'Tambah Soal Baru')

@section('konten')
    <style>
        .kurung-matriks-editor {
            position: relative;
            display: inline-flex;
            flex-direction: column;
            gap: 6px;
            padding: 10px 14px;
            background-color: #f8fafc;
        }
        .kurung-matriks-editor::before,
        .kurung-matriks-editor::after {
            content: '';
            position: absolute;
            top: 2px;
            bottom: 2px;
            width: 9px;
            border-top: 2px solid #0f172a;
            border-bottom: 2px solid #0f172a;
            pointer-events: none;
        }
        .kurung-matriks-editor::before {
            left: 0;
            border-left: 2px solid #0f172a;
        }
        .kurung-matriks-editor::after {
            right: 0;
            border-right: 2px solid #0f172a;
        }
        .pemisah-augmented-editor {
            border-left: 2px dashed #334155;
            padding-left: 8px;
            margin-left: 4px;
        }
        .sel-visual-angka {
            width: 62px;
            text-align: center;
            font-weight: 600;
            padding: 4px 6px;
        }
    </style>

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $modeEdit ? 'Edit Butir Soal No. ' . $soal->nomor_urut : 'Tambah Butir Soal Baru' }}</h4>
            <p class="text-muted small mb-0">Kelas: <strong>{{ $kelasAktif->nama_kelas }}</strong></p>
        </div>

        <a href="{{ route('dosen.bank_soal.index', ['kelas_id' => $kelasAktif->id, 'paket' => $paketKembali]) }}"
           class="btn btn-outline-secondary rounded-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Bank Soal
        </a>
    </div>

    <form action="{{ $modeEdit ? route('dosen.bank_soal.perbarui', $soal->id) : route('dosen.bank_soal.simpan') }}"
          method="POST"
          id="form-editor-soal">
        @csrf
        @if ($modeEdit)
            @method('PUT')
        @endif

        <input type="hidden" name="kelas_id" value="{{ $kelasAktif->id }}">
        <input type="hidden" name="konfigurasi_json" id="input-konfigurasi-json">
        <input type="hidden" name="kunci_json" id="input-kunci-json">
        <input type="hidden" name="konfirmasi_pindah_nomor" id="input-konfirmasi-pindah" value="0">

        <div class="row g-4">
            {{-- Kolom Kiri: Metadata & Penyusun Pertanyaan Visual --}}
            <div class="col-lg-6">
                <div class="kartu-panel p-4 h-100">
                    <h6 class="fw-bold mb-3"><i class="bi bi-file-earmark-text text-primary me-1"></i>Informasi & Penyusun Pertanyaan</h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Jenis Ujian</label>
                            <select name="jenis_ujian" id="pilih-jenis-ujian" class="form-select">
                                <option value="kuis_bab" {{ $soal->jenis_ujian === 'kuis_bab' ? 'selected' : '' }}>Kuis Bab</option>
                                <option value="evaluasi_akhir" {{ $soal->jenis_ujian === 'evaluasi_akhir' ? 'selected' : '' }}>Evaluasi Akhir</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="wadah-pilih-bab">
                            <label class="form-label small fw-bold">Bab Materi</label>
                            <select name="bab_id" id="pilih-bab-materi" class="form-select">
                                @foreach ($daftarBab as $bab)
                                    <option value="{{ $bab->id }}" {{ (int) $soal->bab_id === (int) $bab->id ? 'selected' : '' }}>
                                        Bab {{ $bab->nomor_bab }}: {{ $bab->judul_bab }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Nomor Urut Soal</label>
                            <input type="number"
                                name="nomor_urut"
                                id="input-nomor-urut"
                                class="form-control"
                                min="1"
                                max="100"
                                value="{{ old('nomor_urut', $soal->nomor_urut) }}"
                                oninput="cekStatusNomorUrut()"
                                required>
                            <div class="form-text">(Total Soal saat ini <span id="label-total-soal-paket">0</span>)</div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Bobot Nilai (Poin)</label>
                            <input type="number" name="bobot" step="0.5" class="form-control" min="1" max="100" value="{{ old('bobot', $soal->bobot) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Tipe Interaksi Soal</label>
                        <select name="tipe_soal" id="pilih-tipe-soal" class="form-select">
                            <option value="checkbox" {{ $soal->tipe_soal === 'checkbox' ? 'selected' : '' }}>Pilihan Ganda Majemuk (Checkbox)</option>
                            <option value="isian_teks" {{ $soal->tipe_soal === 'isian_teks' ? 'selected' : '' }}>Isian Teks Singkat</option>
                            <option value="dropdown" {{ $soal->tipe_soal === 'dropdown' ? 'selected' : '' }}>Pilihan Dropdown</option>
                            <option value="isian_hp" {{ $soal->tipe_soal === 'isian_hp' ? 'selected' : '' }}>Himpunan Penyelesaian (x, y, z)</option>
                            <option value="isian_matriks" {{ $soal->tipe_soal === 'isian_matriks' ? 'selected' : '' }}>Matriks Koefisien</option>
                            <option value="isian_ax_b" {{ $soal->tipe_soal === 'isian_ax_b' ? 'selected' : '' }}>Persamaan Matriks Ax = b</option>
                            <option value="isian_matriks_augmented" {{ $soal->tipe_soal === 'isian_matriks_augmented' ? 'selected' : '' }}>Matriks yang Diperbesar</option>
                            <option value="isian_obe" {{ $soal->tipe_soal === 'isian_obe' ? 'selected' : '' }}>Operasi Baris Elementer (Notasi + Matriks)</option>
                            <option value="isian_matriks_solusi" {{ $soal->tipe_soal === 'isian_matriks_solusi' ? 'selected' : '' }}>Eliminasi Gauss / Gauss-Jordan (Matriks + Solusi)</option>
                            <option value="isian_spl_baris" {{ $soal->tipe_soal === 'isian_spl_baris' ? 'selected' : '' }}>Konversi Baris Matriks ke SPL</option>
                        </select>
                    </div>

                    <hr class="my-3">

                    {{-- 1. Kalimat Pengantar / Pertanyaan Utama --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kalimat Pengantar / Pertanyaan Utama</label>
                        <textarea id="visual-teks-pembuka"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Contoh: Selesaikan Sistem Persamaan Linear berikut menggunakan Metode Eliminasi Gauss!"
                                  oninput="sinkronkanPertanyaanVisual()"></textarea>
                    </div>

                    {{-- 2. Pemilih Objek Matematika Visual --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold d-block">Objek Matematika pada Soal</label>
                        <div class="btn-group w-100" role="group">
                            <input type="radio" class="btn-check" name="tipe_objek_visual" id="objek-none" value="none" checked onchange="ubahTipeObjekVisual()">
                            <label class="btn btn-outline-secondary btn-sm fw-semibold" for="objek-none">
                                Tanpa Objek
                            </label>

                            <input type="radio" class="btn-check" name="tipe_objek_visual" id="objek-spl" value="spl" onchange="ubahTipeObjekVisual()">
                            <label class="btn btn-outline-primary btn-sm fw-semibold" for="objek-spl">
                                <i class="bi bi-list-ol me-1"></i>Sistem Persamaan Linear
                            </label>

                            <input type="radio" class="btn-check" name="tipe_objek_visual" id="objek-matriks" value="matriks" onchange="ubahTipeObjekVisual()">
                            <label class="btn btn-outline-primary btn-sm fw-semibold" for="objek-matriks">
                                <i class="bi bi-grid-3x3 me-1"></i>Matriks
                            </label>
                        </div>
                    </div>

                    {{-- Panel Editor Visual SPL --}}
                    <div id="panel-visual-spl" class="border rounded-4 p-3 bg-light mb-3 d-none">
                        <div class="row g-2 mb-3">
                            <div class="col-6">
                                <label class="form-label small fw-bold mb-1">Jumlah Persamaan</label>
                                <select id="spl-jumlah-baris" class="form-select form-select-sm" onchange="renderGridSplVisual()">
                                    <option value="2">2 Persamaan</option>
                                    <option value="3" selected>3 Persamaan</option>
                                    <option value="4">4 Persamaan</option>
                                    <option value="5">5 Persamaan</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-bold mb-1">Jumlah Variabel</label>
                                <select id="spl-jumlah-variabel" class="form-select form-select-sm" onchange="ubahJumlahVariabelSpl()">
                                    <option value="2">2 Variabel (x, y)</option>
                                    <option value="3" selected>3 Variabel (x, y, z)</option>
                                    <option value="4">4 Variabel (w, x, y, z)</option>
                                </select>
                            </div>
                        </div>

                        <div class="mb-2">
                            <label class="form-label small fw-bold text-muted mb-1">Nama Variabel (dapat diubah):</label>
                            <div id="wadah-nama-variabel-spl" class="d-flex flex-wrap gap-2"></div>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted mb-1">Koefisien & Konstanta (isi 0 jika variabel tidak ada):</label>
                            <div id="wadah-grid-spl" class="d-flex flex-column gap-2 overflow-auto py-1"></div>
                        </div>
                    </div>

                    {{-- Panel Editor Visual Matriks --}}
                    <div id="panel-visual-matriks" class="border rounded-4 p-3 bg-light mb-3 d-none">
                        <div class="row g-2 mb-3">
                            <div class="col-5">
                                <label class="form-label small fw-bold mb-1">Bentuk Matriks</label>
                                <select id="mat-jenis-visual" class="form-select form-select-sm" onchange="renderGridMatriksVisual()">
                                    <option value="augmented" selected>Teraugmentasi [ A | b ]</option>
                                    <option value="biasa">Matriks Biasa [ A ]</option>
                                </select>
                            </div>
                            <div class="col-3">
                                <label class="form-label small fw-bold mb-1">Baris</label>
                                <select id="mat-baris-visual" class="form-select form-select-sm" onchange="renderGridMatriksVisual()">
                                    @for ($i = 1; $i <= 6; $i++)
                                        <option value="{{ $i }}" {{ $i === 3 ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-4">
                                <label class="form-label small fw-bold mb-1">Total Kolom</label>
                                <select id="mat-kolom-visual" class="form-select form-select-sm" onchange="renderGridMatriksVisual()">
                                    @for ($j = 1; $j <= 6; $j++)
                                        <option value="{{ $j }}" {{ $j === 4 ? 'selected' : '' }}>{{ $j }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="form-label small fw-bold text-muted mb-1">Elemen Matriks (dukung pecahan seperti -3/5):</label>
                            <div class="overflow-auto py-1" id="wadah-grid-matriks-visual"></div>
                        </div>
                    </div>

                    {{-- 3. Kalimat Penutup / Pertanyaan Lanjutan (Opsional) --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Kalimat Penutup / Pertanyaan Lanjutan (Opsional)</label>
                        <textarea id="visual-teks-penutup"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Contoh: Tentukan istilah spesifik untuk klasifikasi sistem persamaan linear tersebut."
                                  oninput="sinkronkanPertanyaanVisual()"></textarea>
                    </div>

                    {{-- Hidden Field Pertanyaan Gabungan yang Dikirim ke Server --}}
                    <textarea name="pertanyaan" id="input-pertanyaan" class="d-none" required>{{ old('pertanyaan', $soal->pertanyaan) }}</textarea>

                    {{-- Pratinjau Hasil Akhir Seperti Tampilan Mahasiswa --}}
                    <div class="mb-3">
                        <label class="form-label small fw-bold text-primary">
                            <i class="bi bi-eye-fill me-1"></i>Pratinjau Tampilan Soal (Tampilan Mahasiswa):
                        </label>
                        <div id="pratinjau-pertanyaan" class="border border-primary-subtle rounded-4 p-3 bg-white" style="min-height: 76px;"></div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">URL Embed GeoGebra (Opsional)</label>
                        <input type="url" name="embed_geogebra" class="form-control" value="{{ old('embed_geogebra', $soal->embed_geogebra) }}" placeholder="https://www.geogebra.org/calculator/...">
                    </div>

                    @php
                        $teksInstruksiPerhitungan = 'Wajib menuliskan rincian perhitungan untuk soal ini pada lembar jawaban perhitungan.';
                        $nilaiInstruksiSaatIni = old('instruksi_tambahan', $soal->instruksi_tambahan ?? null);
                    @endphp

                    <div>
                        <label class="form-label small fw-bold d-block">Instruksi Lembar Jawaban (Opsional)</label>
                        <div class="border rounded-3 p-3 bg-light">
                            <input type="hidden" name="instruksi_tambahan" value="">
                            <div class="form-check mb-0">
                                <input class="form-check-input"
                                       type="checkbox"
                                       name="instruksi_tambahan"
                                       id="cek-instruksi-perhitungan"
                                       value="{{ $teksInstruksiPerhitungan }}"
                                       {{ !empty($nilaiInstruksiSaatIni) ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-dark" for="cek-instruksi-perhitungan">
                                    Wajib menuliskan rincian perhitungan pada lembar jawaban
                                </label>
                                <div class="form-text mt-1 mb-0">
                                    Jika dicentang, mahasiswa akan melihat peringatan: <em>"{{ $teksInstruksiPerhitungan }}"</em> pada butir soal ini.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Kunci Jawaban --}}
            <div class="col-lg-6">
                <div class="kartu-panel p-4 h-100 d-flex flex-column justify-content-between">
                    <div>
                        <h6 class="fw-bold mb-3"><i class="bi bi-key-fill text-primary me-1"></i>Kunci Jawaban</h6>
                        <div id="wadah-builder-kunci"></div>
                    </div>

                    <div class="pt-4 mt-4 border-top d-flex justify-content-end gap-2">
                        <a href="{{ route('dosen.bank_soal.index', ['kelas_id' => $kelasAktif->id, 'paket' => $paketKembali]) }}"
                           class="btn btn-light rounded-3">
                            Batal
                        </a>
                        <button type="submit" class="btn btn-primary rounded-3 fw-semibold px-4">
                            <i class="bi bi-save-fill me-1"></i>{{ $modeEdit ? 'Simpan Perubahan Soal' : 'Simpan Soal Baru' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
@endsection

@push('scripts')
@php
    $petaSoalKelas = \App\Models\BankSoalKuis::where('kelas_id', $kelasAktif->id)
        ->select('id', 'jenis_ujian', 'bab_id', 'nomor_urut')
        ->orderBy('nomor_urut')
        ->get()
        ->groupBy(fn ($item) => $item->jenis_ujian === 'evaluasi_akhir'
            ? 'evaluasi_akhir'
            : 'kuis_bab_' . $item->bab_id)
        ->map(fn ($items) => $items->map(fn ($item) => [
            'id' => (int) $item->id,
            'nomor' => (int) $item->nomor_urut,
        ])->values())
        ->toArray();
@endphp
<script>
    const konfigurasiAwal = @json($soal->konfigurasi_soal ?? new stdClass());
    const kunciAwal = @json($soal->kunci_jawaban ?? null);
    const pertanyaanAwal = @json(old('pertanyaan', $soal->pertanyaan ?? ''));

    const modeEditSoal = @json((bool) $modeEdit);
    const idSoalSaatIni = @json($modeEdit ? (int) $soal->id : null);
    const paketAsalSoal = @json($modeEdit ? ($soal->jenis_ujian === 'evaluasi_akhir' ? 'evaluasi_akhir' : 'kuis_bab_' . $soal->bab_id) : null);
    const nomorAsalSoal = @json($modeEdit ? (int) $soal->nomor_urut : null);
    const adaOldNomorUrut = @json(old('nomor_urut') !== null);
    const petaSoalKelas = @json($petaSoalKelas);

    let stateSpl = {
        baris: 3,
        variabel: ['x', 'y', 'z'],
        koefisien: [
            ['1', '1', '1'],
            ['2', '-1', '1'],
            ['1', '2', '-1']
        ],
        konstanta: ['6', '3', '2']
    };

    let stateMatriks = {
        jenis: 'augmented',
        baris: 3,
        kolom: 4,
        sel: [
            ['2', '-1', '3', '5'],
            ['4', '2', '-2', '-1'],
            ['-3', '1', '4', '8']
        ]
    };

    document.addEventListener('DOMContentLoaded', function () {
        const selectJenis = document.getElementById('pilih-jenis-ujian');
        const selectBab = document.getElementById('pilih-bab-materi');
        const selectTipe = document.getElementById('pilih-tipe-soal');

        if (selectJenis) {
            selectJenis.addEventListener('change', function () {
                togglePilihBab();
                perbaruiNomorUrutOtomatis();
            });
        }

        if (selectBab) {
            selectBab.addEventListener('change', function () {
                perbaruiNomorUrutOtomatis();
            });
        }

        if (selectTipe) {
            selectTipe.addEventListener('change', function () {
                bangunEditorKunci(true);
            });
        }

        togglePilihBab();
        perbaruiLabelTotalSoal();
        if (!modeEditSoal && !adaOldNomorUrut) {
            perbaruiNomorUrutOtomatis();
        } else {
            cekStatusNomorUrut();
        }

        inisialisasiEditorPertanyaanVisual(pertanyaanAwal);
        bangunEditorKunci(false);

        document.getElementById('form-editor-soal').addEventListener('submit', function (e) {
            sinkronkanPertanyaanVisual();
            kumpulkanDataJson();

            const formEl = this;
            const kunciPaket = ambilKunciPaketAktif();
            const daftarLain = ambilDaftarSoalPaket(kunciPaket);
            const nomorInput = parseInt(document.getElementById('input-nomor-urut').value, 10);
            const sudahKonfirmasi = document.getElementById('input-konfirmasi-pindah').value === '1';
            const soalBentrok = !isNaN(nomorInput) && daftarLain.find(item => item.nomor === nomorInput);

            if (soalBentrok && !sudahKonfirmasi) {
                e.preventDefault();
                const nomorTerakhir = hitungNomorTerakhirPaket(kunciPaket);

                Swal.fire({
                    icon: 'warning',
                    title: 'Nomor Soal Sudah Terisi',
                    html: `Nomor soal <strong>${nomorInput}</strong> sudah terisi.<br><br>Apakah Anda yakin ingin mengganti nomor soal tersebut? Soal nomor <strong>${nomorInput}</strong> akan dipindahkan ke nomor soal terakhir nomor <strong>${nomorTerakhir}</strong>.`,
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Ya, Pindahkan & Simpan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById('input-konfirmasi-pindah').value = '1';
                        formEl.submit();
                    } else {
                        document.getElementById('input-nomor-urut').focus();
                    }
                });
            }
        });
    });

    function togglePilihBab() {
        const jenis = document.getElementById('pilih-jenis-ujian').value;
        document.getElementById('wadah-pilih-bab').classList.toggle('d-none', jenis === 'evaluasi_akhir');
    }

    function ambilKunciPaketAktif() {
        const jenis = document.getElementById('pilih-jenis-ujian').value;
        if (jenis === 'evaluasi_akhir') {
            return 'evaluasi_akhir';
        }
        const babId = document.getElementById('pilih-bab-materi').value;
        return 'kuis_bab_' + babId;
    }

    function ambilDaftarSoalPaket(kunciPaket) {
        const daftar = petaSoalKelas[kunciPaket] || [];
        return modeEditSoal
            ? daftar.filter(item => item.id !== idSoalSaatIni)
            : daftar;
    }

    function hitungNomorTerakhirPaket(kunciPaket) {
        const daftarLain = ambilDaftarSoalPaket(kunciPaket);
        if (daftarLain.length === 0) {
            return 1;
        }
        const maxNomor = Math.max(...daftarLain.map(item => item.nomor));
        return maxNomor + 1;
    }

    function perbaruiNomorUrutOtomatis() {
        const kunciPaket = ambilKunciPaketAktif();
        const inputNomor = document.getElementById('input-nomor-urut');
        if (!inputNomor) return;

        if (modeEditSoal && kunciPaket === paketAsalSoal && nomorAsalSoal !== null) {
            inputNomor.value = nomorAsalSoal;
        } else {
            inputNomor.value = hitungNomorTerakhirPaket(kunciPaket);
        }

        document.getElementById('input-konfirmasi-pindah').value = '0';
        perbaruiLabelTotalSoal();
    }

    function perbaruiLabelTotalSoal() {
        const kunciPaket = ambilKunciPaketAktif();
        const totalSoal = (petaSoalKelas[kunciPaket] || []).length;
        const labelTotalEl = document.getElementById('label-total-soal-paket');
        if (labelTotalEl) {
            labelTotalEl.textContent = totalSoal;
        }
    }

    function cekStatusNomorUrut() {
        document.getElementById('input-konfirmasi-pindah').value = '0';
    }

    // =========================================================================
    // BAGIAN 1: PENYUSUN PERTANYAAN VISUAL (TANPA KODE LATEX MENTAH)
    // =========================================================================

    function inisialisasiEditorPertanyaanVisual(teksMentah) {
        const teks = (teksMentah || '').trim();
        const cocokBlokMath = teks.match(/([\s\S]*?)\$\$([\s\S]*?)\$\$([\s\S]*)/);

        if (!cocokBlokMath) {
            document.getElementById('visual-teks-pembuka').value = teks;
            document.getElementById('visual-teks-penutup').value = '';
            document.getElementById('objek-none').checked = true;
            ubahTipeObjekVisual();
            return;
        }

        const pembuka = cocokBlokMath[1].trim();
        const isiLatex = cocokBlokMath[2].trim();
        const penutup = cocokBlokMath[3].trim();

        document.getElementById('visual-teks-pembuka').value = pembuka;
        document.getElementById('visual-teks-penutup').value = penutup;

        if (isiLatex.includes('\\left[') || isiLatex.includes('\\begin{bmatrix}')) {
            const isAug = isiLatex.includes(':') || isiLatex.includes('|');
            let badan = isiLatex
                .replace(/^\\left\[\s*\\begin\{array\}\{[^}]*\}/, '')
                .replace(/\\end\{array\}\s*\\right\]$/, '')
                .replace(/^\\begin\{bmatrix\}/, '')
                .replace(/\\end\{bmatrix\}$/, '')
                .trim();

            const barisArr = badan.split(/\\\\/).map(b => b.trim()).filter(Boolean);
            const gridParsed = barisArr.map(b => b.split('&').map(sel => {
                let bersih = sel.trim();
                bersih = bersih.replace(/^-\\frac\{([^}]+)\}\{([^}]+)\}$/, '-$1/$2');
                bersih = bersih.replace(/^\\frac\{-([^}]+)\}\{([^}]+)\}$/, '-$1/$2');
                bersih = bersih.replace(/^\\frac\{([^}]+)\}\{([^}]+)\}$/, '$1/$2');
                return bersih;
            }));

            if (gridParsed.length > 0 && gridParsed[0].length > 0) {
                stateMatriks.jenis = isAug ? 'augmented' : 'biasa';
                stateMatriks.baris = gridParsed.length;
                stateMatriks.kolom = gridParsed[0].length;
                stateMatriks.sel = gridParsed;

                document.getElementById('mat-jenis-visual').value = stateMatriks.jenis;
                document.getElementById('mat-baris-visual').value = String(stateMatriks.baris);
                document.getElementById('mat-kolom-visual').value = String(stateMatriks.kolom);
                document.getElementById('objek-matriks').checked = true;
                ubahTipeObjekVisual();
                return;
            }
        }

        if (isiLatex.includes('\\begin{array}')) {
            let badan = isiLatex
                .replace(/^\\begin\{array\}\{[^}]*\}/, '')
                .replace(/\\end\{array\}$/, '')
                .trim();

            const barisArr = badan.split(/\\\\/).map(b => b.trim()).filter(Boolean);
            if (barisArr.length > 0) {
                const kolomPertama = barisArr[0].split('&');
                const jumlahVar = Math.max(2, Math.floor((kolomPertama.length - 1) / 2));
                const namaVars = jumlahVar === 4 ? ['w', 'x', 'y', 'z'] : (jumlahVar === 2 ? ['x', 'y'] : ['x', 'y', 'z']);
                const koefBaru = [];
                const konstBaru = [];

                barisArr.forEach((barisStr) => {
                    const sel = barisStr.split('&').map(s => s.trim());
                    const konstVal = sel[sel.length - 1] || '0';
                    konstBaru.push(konstVal);

                    const rowKoef = [];
                    for (let v = 0; v < jumlahVar; v++) {
                        const idxTerm = v * 2;
                        const tanda = v === 0 ? '' : (sel[idxTerm - 1] || '+');
                        const suku = sel[idxTerm] || '';

                        if (!suku) {
                            rowKoef.push('0');
                        } else {
                            const matchSuku = suku.match(/^([+-]?\d*(?:\/\d+)?)\s*([a-zA-Z][a-zA-Z0-9_]*)$/);
                            if (matchSuku) {
                                namaVars[v] = matchSuku[2];
                                let angka = matchSuku[1];
                                if (angka === '' || angka === '+') angka = '1';
                                if (angka === '-') angka = '-1';
                                if (tanda === '-' && !angka.startsWith('-')) {
                                    angka = '-' + angka;
                                }
                                rowKoef.push(angka);
                            } else {
                                rowKoef.push(suku);
                            }
                        }
                    }
                    koefBaru.push(rowKoef);
                });

                stateSpl.baris = barisArr.length;
                stateSpl.variabel = namaVars.slice(0, jumlahVar);
                stateSpl.koefisien = koefBaru;
                stateSpl.konstanta = konstBaru;

                document.getElementById('spl-jumlah-baris').value = String(stateSpl.baris);
                document.getElementById('spl-jumlah-variabel').value = String(jumlahVar);
                document.getElementById('objek-spl').checked = true;
                ubahTipeObjekVisual();
                return;
            }
        }

        document.getElementById('visual-teks-pembuka').value = teks;
        document.getElementById('objek-none').checked = true;
        ubahTipeObjekVisual();
    }

    function ubahTipeObjekVisual() {
        const tipe = document.querySelector('input[name="tipe_objek_visual"]:checked')?.value || 'none';
        document.getElementById('panel-visual-spl').classList.toggle('d-none', tipe !== 'spl');
        document.getElementById('panel-visual-matriks').classList.toggle('d-none', tipe !== 'matriks');

        if (tipe === 'spl') {
            renderGridSplVisual();
        } else if (tipe === 'matriks') {
            renderGridMatriksVisual();
        } else {
            sinkronkanPertanyaanVisual();
        }
    }

    function ubahJumlahVariabelSpl() {
        const jmlVar = parseInt(document.getElementById('spl-jumlah-variabel').value, 10);
        const defaultVars = jmlVar === 4 ? ['w', 'x', 'y', 'z'] : (jmlVar === 2 ? ['x', 'y'] : ['x', 'y', 'z']);
        stateSpl.variabel = defaultVars;
        renderGridSplVisual();
    }

    function renderGridSplVisual() {
        const baris = parseInt(document.getElementById('spl-jumlah-baris').value, 10);
        const jmlVar = parseInt(document.getElementById('spl-jumlah-variabel').value, 10);

        stateSpl.baris = baris;
        while (stateSpl.variabel.length < jmlVar) {
            stateSpl.variabel.push('x' + (stateSpl.variabel.length + 1));
        }
        stateSpl.variabel = stateSpl.variabel.slice(0, jmlVar);

        const wadahVar = document.getElementById('wadah-nama-variabel-spl');
        wadahVar.innerHTML = stateSpl.variabel.map((v, idx) => `
            <div class="input-group input-group-sm" style="width: 112px;">
                <span class="input-group-text bg-white">Var ${idx + 1}</span>
                <input type="text" class="form-control text-center fw-bold spl-nama-var"
                       data-idx="${idx}" value="${v}" oninput="perbaruiDataSplDariInput()">
            </div>
        `).join('');

        const wadahGrid = document.getElementById('wadah-grid-spl');
        let html = '';
        for (let r = 0; r < baris; r++) {
            if (!stateSpl.koefisien[r]) stateSpl.koefisien[r] = [];
            html += `<div class="d-flex align-items-center gap-1 flex-nowrap">`;
            for (let c = 0; c < jmlVar; c++) {
                const valKoef = stateSpl.koefisien[r][c] !== undefined ? stateSpl.koefisien[r][c] : (r === c ? '1' : '0');
                stateSpl.koefisien[r][c] = valKoef;

                if (c > 0) {
                    html += `<span class="fw-bold text-muted px-1">+</span>`;
                }
                html += `<input type="text" class="form-control form-control-sm sel-visual-angka spl-koef-input"
                                data-r="${r}" data-c="${c}" value="${valKoef}" oninput="perbaruiDataSplDariInput()">
                         <span class="fw-bold text-primary me-1">${stateSpl.variabel[c]}</span>`;
            }
            const valKonst = stateSpl.konstanta[r] !== undefined ? stateSpl.konstanta[r] : '0';
            stateSpl.konstanta[r] = valKonst;

            html += `<span class="fw-bold px-1">=</span>
                     <input type="text" class="form-control form-control-sm sel-visual-angka spl-konst-input bg-white"
                            data-r="${r}" value="${valKonst}" oninput="perbaruiDataSplDariInput()">
                     </div>`;
        }
        wadahGrid.innerHTML = html;
        sinkronkanPertanyaanVisual();
    }

    function perbaruiDataSplDariInput() {
        document.querySelectorAll('.spl-nama-var').forEach((inp) => {
            const idx = parseInt(inp.dataset.idx, 10);
            stateSpl.variabel[idx] = inp.value.trim() || ('x' + (idx + 1));
        });

        document.querySelectorAll('.spl-koef-input').forEach((inp) => {
            const r = parseInt(inp.dataset.r, 10);
            const c = parseInt(inp.dataset.c, 10);
            if (!stateSpl.koefisien[r]) stateSpl.koefisien[r] = [];
            stateSpl.koefisien[r][c] = inp.value.trim();
        });

        document.querySelectorAll('.spl-konst-input').forEach((inp) => {
            const r = parseInt(inp.dataset.r, 10);
            stateSpl.konstanta[r] = inp.value.trim();
        });

        const barisEls = document.getElementById('wadah-grid-spl').children;
        Array.from(barisEls).forEach((barisEl) => {
            const labelVars = barisEl.querySelectorAll('span.text-primary');
            labelVars.forEach((lbl, idx) => {
                lbl.textContent = stateSpl.variabel[idx] || '';
            });
        });

        sinkronkanPertanyaanVisual();
    }

    function renderGridMatriksVisual() {
        const jenis = document.getElementById('mat-jenis-visual').value;
        const baris = parseInt(document.getElementById('mat-baris-visual').value, 10);
        const kolom = parseInt(document.getElementById('mat-kolom-visual').value, 10);

        stateMatriks.jenis = jenis;
        stateMatriks.baris = baris;
        stateMatriks.kolom = kolom;

        let html = `<div class="kurung-matriks-editor">`;
        for (let r = 0; r < baris; r++) {
            if (!stateMatriks.sel[r]) stateMatriks.sel[r] = [];
            html += `<div class="d-flex align-items-center gap-1">`;
            for (let c = 0; c < kolom; c++) {
                const val = stateMatriks.sel[r][c] !== undefined ? stateMatriks.sel[r][c] : '0';
                stateMatriks.sel[r][c] = val;
                const pemisah = (jenis === 'augmented' && kolom > 1 && c === kolom - 1) ? 'pemisah-augmented-editor' : '';
                html += `<div class="${pemisah}">
                    <input type="text" class="form-control form-control-sm sel-visual-angka mat-visual-sel"
                           data-r="${r}" data-c="${c}" value="${val}" oninput="perbaruiDataMatriksDariInput()">
                </div>`;
            }
            html += `</div>`;
        }
        html += `</div>`;

        document.getElementById('wadah-grid-matriks-visual').innerHTML = html;
        sinkronkanPertanyaanVisual();
    }

    function perbaruiDataMatriksDariInput() {
        document.querySelectorAll('.mat-visual-sel').forEach((inp) => {
            const r = parseInt(inp.dataset.r, 10);
            const c = parseInt(inp.dataset.c, 10);
            if (!stateMatriks.sel[r]) stateMatriks.sel[r] = [];
            stateMatriks.sel[r][c] = inp.value.trim();
        });
        sinkronkanPertanyaanVisual();
    }

    function formatAngkaKeLatex(valStr) {
        const s = (valStr || '0').trim();
        const matchPecahanNeg = s.match(/^-(\d+)\/(\d+)$/);
        if (matchPecahanNeg) {
            return '-\\frac{' + matchPecahanNeg[1] + '}{' + matchPecahanNeg[2] + '}';
        }
        const matchPecahanPos = s.match(/^\+?(\d+)\/(\d+)$/);
        if (matchPecahanPos) {
            return '\\frac{' + matchPecahanPos[1] + '}{' + matchPecahanPos[2] + '}';
        }
        return s;
    }

    function bangunLatexSplDariState() {
        const baris = stateSpl.baris;
        const jmlVar = stateSpl.variabel.length;
        const specKolom = 'r' + 'cr'.repeat(jmlVar);
        const barisLatex = [];

        for (let r = 0; r < baris; r++) {
            const sel = [];
            let sudahAdaSuku = false;

            for (let c = 0; c < jmlVar; c++) {
                const raw = (stateSpl.koefisien[r]?.[c] ?? '0').trim();
                const namaVar = stateSpl.variabel[c] || ('x' + (c + 1));

                if (raw === '' || raw === '0') {
                    if (c > 0) sel.push('');
                    sel.push('');
                    continue;
                }

                const negatif = raw.startsWith('-');
                const nilaiAbs = raw.replace(/^[+-]/, '');
                const tampilanKoef = (nilaiAbs === '1') ? '' : formatAngkaKeLatex(nilaiAbs);

                if (c === 0) {
                    sel.push((negatif ? '-' : '') + tampilanKoef + namaVar);
                    sudahAdaSuku = true;
                } else if (!sudahAdaSuku) {
                    sel.push('');
                    sel.push((negatif ? '-' : '') + tampilanKoef + namaVar);
                    sudahAdaSuku = true;
                } else {
                    sel.push(negatif ? '-' : '+');
                    sel.push(tampilanKoef + namaVar);
                }
            }

            const konst = formatAngkaKeLatex(stateSpl.konstanta[r] ?? '0');
            sel.push('=');
            sel.push(konst);
            barisLatex.push(sel.join(' & '));
        }

        return '$$\\begin{array}{' + specKolom + '} ' + barisLatex.join(' \\\\ ') + ' \\end{array}$$';
    }

    function bangunLatexMatriksDariState() {
        const baris = stateMatriks.baris;
        const kolom = stateMatriks.kolom;
        const barisLatex = [];

        for (let r = 0; r < baris; r++) {
            const rowSel = [];
            for (let c = 0; c < kolom; c++) {
                rowSel.push(formatAngkaKeLatex(stateMatriks.sel[r]?.[c] ?? '0'));
            }
            barisLatex.push(rowSel.join(' & '));
        }

        if (stateMatriks.jenis === 'augmented' && kolom > 1) {
            const spec = 'c'.repeat(kolom - 1) + ':c';
            return '$$\\left[\\begin{array}{' + spec + '} ' + barisLatex.join(' \\\\ ') + ' \\end{array}\\right]$$';
        }

        return '$$\\begin{bmatrix} ' + barisLatex.join(' \\\\ ') + ' \\end{bmatrix}$$';
    }

    function sinkronkanPertanyaanVisual() {
        const pembuka = document.getElementById('visual-teks-pembuka').value.trim();
        const penutup = document.getElementById('visual-teks-penutup').value.trim();
        const tipeObjek = document.querySelector('input[name="tipe_objek_visual"]:checked')?.value || 'none';

        let blokMath = '';
        if (tipeObjek === 'spl') {
            blokMath = bangunLatexSplDariState();
        } else if (tipeObjek === 'matriks') {
            blokMath = bangunLatexMatriksDariState();
        }

        const bagian = [pembuka, blokMath, penutup].filter(Boolean);
        const gabungan = bagian.join(' ');

        document.getElementById('input-pertanyaan').value = gabungan;

        const targetPratinjau = document.getElementById('pratinjau-pertanyaan');
        targetPratinjau.innerHTML = gabungan || '<span class="text-muted small fst-italic">Tampilan soal akan muncul di sini...</span>';

        if (window.MathJax && MathJax.typesetPromise) {
            MathJax.typesetPromise([targetPratinjau]);
        }
    }

    // =========================================================================
    // BAGIAN 2: BUILDER STRUKTUR & KUNCI JAWABAN (10 TIPE SOAL)
    // =========================================================================

    function buatGridMatriksHtml(idPrefix, baris, kolom, dataAwal, denganPemisah = false) {
        let html = '<div class="d-inline-flex flex-column gap-1 p-2 border rounded-3 bg-light">';
        for (let r = 0; r < baris; r++) {
            html += '<div class="d-flex gap-1 align-items-center">';
            for (let c = 0; c < kolom; c++) {
                const val = (Array.isArray(dataAwal) && Array.isArray(dataAwal[r]) && dataAwal[r][c] !== undefined)
                    ? dataAwal[r][c]
                    : '';
                const borderClass = (denganPemisah && c === kolom - 1) ? 'pemisah-augmented-editor' : '';
                html += `<div class="${borderClass}">
                    <input type="text" class="form-control form-control-sm text-center fw-semibold ${idPrefix}-sel"
                           data-r="${r}" data-c="${c}" value="${String(val).replace(/"/g, '"')}"
                           style="width: 62px;" placeholder="0" required>
                </div>`;
            }
            html += '</div>';
        }
        html += '</div>';
        return html;
    }

    function bangunEditorKunci(resetNilai) {
        const tipe = document.getElementById('pilih-tipe-soal').value;
        const wadah = document.getElementById('wadah-builder-kunci');
        const cfg = resetNilai ? {} : (konfigurasiAwal || {});
        const knc = resetNilai ? null : kunciAwal;

        if (tipe === 'checkbox') {
            const opsi = Array.isArray(cfg.opsi) && cfg.opsi.length ? cfg.opsi : ['', '', '', ''];
            const benarArr = Array.isArray(knc) ? knc.map(Number) : [0];

            let html = `<div class="alert alert-light border small py-2 px-3 mb-3">
                    <strong>Pilihan Ganda Majemuk (Checkbox):</strong> Isi setiap opsi jawaban lalu centang satu atau lebih jawaban yang benar.
                </div>
                <div id="daftar-opsi-editor" class="d-flex flex-column gap-2 mb-2">`;

            opsi.forEach((teks, idx) => {
                const checked = benarArr.includes(idx) ? 'checked' : '';
                html += `<div class="input-group">
                    <span class="input-group-text bg-light" title="Centang jika benar">
                        <input class="form-check-input mt-0 opsi-benar-check" type="checkbox" ${checked}>
                    </span>
                    <input type="text" class="form-control opsi-teks-input" value="${String(teks).replace(/"/g, '"')}" placeholder="Teks opsi jawaban..." required>
                    <button type="button" class="btn btn-outline-danger" onclick="hapusBarisOpsi(this)" title="Hapus opsi">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>`;
            });

            html += `</div>
                <button type="button" class="btn btn-outline-primary btn-sm" onclick="tambahBarisOpsiCheckbox()">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Opsi Checkbox
                </button>`;
            wadah.innerHTML = html;
        } else if (tipe === 'dropdown') {
            const opsi = Array.isArray(cfg.opsi) && cfg.opsi.length ? cfg.opsi : ['', '', ''];
            const jawabanDropdown = Array.isArray(knc) ? (knc[0] ?? '') : (knc ?? '');
            const idxBenar = opsi.indexOf(jawabanDropdown) >= 0 ? opsi.indexOf(jawabanDropdown) : 0;

            let html = `<div class="alert alert-primary bg-primary-subtle border-primary-subtle text-dark small py-2 px-3 mb-3">
                    <i class="bi bi-menu-button-wide-fill text-primary me-1"></i>
                    <strong>Pilihan Dropdown:</strong> Masukkan daftar pilihan yang muncul pada menu dropdown dan pilih <strong>1 kunci jawaban</strong> yang benar.
                </div>
                <div id="daftar-dropdown-editor" class="d-flex flex-column gap-2 mb-2">`;

            opsi.forEach((teks, idx) => {
                const checked = idx === idxBenar ? 'checked' : '';
                html += `<div class="input-group">
                    <span class="input-group-text bg-light gap-1">
                        <input class="form-check-input mt-0 dropdown-benar-radio" type="radio" name="dropdown_kunci_radio" ${checked} onchange="perbaruiPratinjauDropdown()">
                        <span class="small fw-semibold">Kunci</span>
                    </span>
                    <input type="text" class="form-control dropdown-teks-input" value="${String(teks).replace(/"/g, '"')}" placeholder="Teks pilihan dropdown..." oninput="perbaruiPratinjauDropdown()" required>
                    <button type="button" class="btn btn-outline-danger" onclick="hapusBarisDropdown(this)" title="Hapus pilihan">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>`;
            });

            html += `</div>
                <button type="button" class="btn btn-outline-primary btn-sm mb-3" onclick="tambahBarisDropdown()">
                    <i class="bi bi-plus-lg me-1"></i>Tambah Pilihan Dropdown
                </button>
                <div class="border rounded-3 p-3 bg-light">
                    <label class="form-label small fw-bold text-muted mb-1">Pratinjau Menu Dropdown Mahasiswa:</label>
                    <select class="form-select form-select-sm" id="pratinjau-select-dropdown" disabled></select>
                </div>`;
            wadah.innerHTML = html;
            perbaruiPratinjauDropdown();
        } else if (tipe === 'isian_teks') {
            const daftarKunci = Array.isArray(knc) ? knc.join(', ') : (knc || '');
            wadah.innerHTML = `
                <div>
                    <label class="form-label small fw-bold">Daftar Jawaban Benar (Pisahkan dengan koma jika ada alternatif penulisan)</label>
                    <input type="text" id="knc-teks-list" class="form-control" value="${String(daftarKunci).replace(/"/g, '"')}" placeholder="Contoh: Non-Homogen, Non Homogen, Nonhomogen" required>
                </div>`;
        } else if (tipe === 'isian_hp') {
            const vars = Array.isArray(cfg.variabel) ? cfg.variabel.join(', ') : 'x, y, z';
            const vals = Array.isArray(knc) ? knc : [];
            wadah.innerHTML = `
                <div class="mb-3">
                    <label class="form-label small fw-bold">Daftar Variabel (Pisahkan dengan koma)</label>
                    <input type="text"
                           id="cfg-variabel-hp"
                           class="form-control"
                           value="${String(vars).replace(/"/g, '"')}"
                           placeholder="x, y, z"
                           oninput="renderInputHpKunci()"
                           required>
                </div>
                <div>
                    <label class="form-label small fw-bold d-block">Kunci Himpunan Penyelesaian:</label>
                    <div id="wadah-input-hp-kunci"></div>
                </div>`;
            renderInputHpKunci(vals);       
        } else if (tipe === 'isian_matriks' || tipe === 'isian_matriks_augmented') {
            const baris = cfg.baris || 3;
            const kolom = cfg.kolom || (tipe === 'isian_matriks_augmented' ? 4 : 3);
            const labelKiri = cfg.label_kiri || 'A =';
            const augmented = tipe === 'isian_matriks_augmented';

            const htmlKolomAtas = augmented
                ? `<div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Baris</label>
                        <input type="number" id="dim-baris" class="form-control" min="1" max="6" value="${baris}" onchange="renderUlangMatriksTunggal(true)">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Kolom</label>
                        <input type="number" id="dim-kolom" class="form-control" min="2" max="6" value="${kolom}" onchange="renderUlangMatriksTunggal(true)">
                    </div>`
                : `<div class="col-4">
                        <label class="form-label small fw-bold">Jumlah Baris</label>
                        <input type="number" id="dim-baris" class="form-control" min="1" max="6" value="${baris}" onchange="renderUlangMatriksTunggal(false)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Jumlah Kolom</label>
                        <input type="number" id="dim-kolom" class="form-control" min="1" max="6" value="${kolom}" onchange="renderUlangMatriksTunggal(false)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Label Kiri</label>
                        <input type="text" id="cfg-label-kiri" class="form-control" value="${labelKiri}">
                    </div>`;

            wadah.innerHTML = `
                <div class="row g-2 mb-3">
                    ${htmlKolomAtas}
                </div>
                <label class="form-label small fw-bold d-block">Kunci Jawaban Elemen Matriks:</label>
                <div id="wadah-matriks-tunggal">${buatGridMatriksHtml('mat-kunci', baris, kolom, knc, augmented)}</div>`;

        } else if (tipe === 'isian_ax_b') {
            const baris = cfg.baris || 3;
            const kolom = cfg.kolom || 3;
            const matA = (knc && knc.A) ? knc.A : [];
            const vecX = (knc && Array.isArray(knc.x)) ? knc.x.join(', ') : 'x, y, z';
            const vecB = (knc && Array.isArray(knc.b)) ? knc.b.join(', ') : '';

            wadah.innerHTML = `
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Baris</label>
                        <input type="number" id="dim-baris" class="form-control" min="2" max="5" value="${baris}" onchange="renderUlangMatriksTunggal(false)">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Kolom A</label>
                        <input type="number" id="dim-kolom" class="form-control" min="2" max="5" value="${kolom}" onchange="renderUlangMatriksTunggal(false)">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold d-block">Kunci Matriks Koefisien A:</label>
                    <div id="wadah-matriks-tunggal">${buatGridMatriksHtml('mat-kunci', baris, kolom, matA, false)}</div>
                </div>
                <div class="row g-2">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Vektor Variabel x (pisahkan koma)</label>
                        <input type="text" id="knc-vec-x" class="form-control" value="${vecX}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Vektor Konstanta b (pisahkan koma)</label>
                        <input type="text" id="knc-vec-b" class="form-control" value="${vecB}" placeholder="7, -2, 10" required>
                    </div>
                </div>`;
        } else if (tipe === 'isian_obe') {
            const baris = cfg.baris || 3;
            const kolom = cfg.kolom || 4;
            const notasi = (knc && Array.isArray(knc.notasi)) ? knc.notasi.join(', ') : '';
            const mat = (knc && knc.matriks) ? knc.matriks : [];

            wadah.innerHTML = `
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Baris</label>
                        <input type="number" id="dim-baris" class="form-control" min="1" max="6" value="${baris}" onchange="renderUlangMatriksTunggal(true)">
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-bold">Jumlah Kolom (termasuk konstanta)</label>
                        <input type="number" id="dim-kolom" class="form-control" min="2" max="6" value="${kolom}" onchange="renderUlangMatriksTunggal(true)">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Kunci Notasi OBE (pisahkan koma jika ada alternatif)</label>
                    <input type="text" id="knc-notasi-obe" class="form-control" value="${notasi}" placeholder="Contoh: B1 <-> B2, B2 <-> B1" required>
                </div>
                <div>
                    <label class="form-label small fw-bold d-block">Kunci Matriks Hasil OBE:</label>
                    <div id="wadah-matriks-tunggal">${buatGridMatriksHtml('mat-kunci', baris, kolom, mat, true)}</div>
                </div>`;
        } else if (tipe === 'isian_matriks_solusi') {
            const baris = cfg.baris || 3;
            const kolom = cfg.kolom || 4;
            const opsiLabelMatriks = [
                'Matriks dalam bentuk Eselon Baris:',
                'Matriks dalam bentuk Eselon Baris Tereduksi:'
            ];
            const labelMat = cfg.label_matriks || opsiLabelMatriks[0];
            if (!opsiLabelMatriks.includes(labelMat)) {
                opsiLabelMatriks.unshift(labelMat);
            }

            const vars = Array.isArray(cfg.variabel) ? cfg.variabel.join(', ') : 'x, y, z';
            const mat = (knc && knc.matriks) ? knc.matriks : [];
            const sol = (knc && Array.isArray(knc.solusi)) ? knc.solusi.join(', ') : '';

            const htmlOpsiLabel = opsiLabelMatriks.map(opt =>
                `<option value="${opt.replace(/"/g, '"')}" ${opt === labelMat ? 'selected' : ''}>${opt}</option>`
            ).join('');

            wadah.innerHTML = `
                <div class="row g-2 mb-3">
                    <div class="col-4">
                        <label class="form-label small fw-bold">Baris</label>
                        <input type="number" id="dim-baris" class="form-control" min="2" max="5" value="${baris}" onchange="renderUlangMatriksTunggal(true)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Kolom</label>
                        <input type="number" id="dim-kolom" class="form-control" min="3" max="6" value="${kolom}" onchange="renderUlangMatriksTunggal(true)">
                    </div>
                    <div class="col-4">
                        <label class="form-label small fw-bold">Variabel</label>
                        <input type="text" id="cfg-var-solusi" class="form-control" value="${vars}">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Label Matriks</label>
                    <select id="cfg-label-matriks" class="form-select">
                        ${htmlOpsiLabel}
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold d-block">Kunci Matriks Akhir:</label>
                    <div id="wadah-matriks-tunggal">${buatGridMatriksHtml('mat-kunci', baris, kolom, mat, true)}</div>
                </div>
                <div>
                    <label class="form-label small fw-bold">Kunci Solusi (pisahkan koma)</label>
                    <input type="text" id="knc-solusi-spl" class="form-control" value="${sol}" placeholder="Contoh: 1, 2, 3" required>
                </div>`;
        } else if (tipe === 'isian_spl_baris') {
            const barisList = Array.isArray(knc)
                ? knc.map(item => Array.isArray(item) ? item.join(' | ') : item)
                : ['x - 2y = 3', '4y + 5z = -6', '2x - z = 7'];

            let html = `<div class="small text-muted mb-2">Masukkan persamaan linear per baris (pisahkan dengan <code>|</code> jika ada alternatif penulisan):</div>
                <div id="daftar-spl-baris" class="d-flex flex-column gap-2">`;
            barisList.forEach((teks, i) => {
                html += `<div class="input-group">
                    <span class="input-group-text bg-light small fw-bold">Baris ${i + 1}</span>
                    <input type="text" class="form-control spl-baris-input" value="${teks}" required>
                </div>`;
            });
            html += `</div>`;
            wadah.innerHTML = html;
        }
    }

    function renderInputHpKunci(nilaiAwal = null) {
        const wadah = document.getElementById('wadah-input-hp-kunci');
        const inputVar = document.getElementById('cfg-variabel-hp');
        if (!wadah || !inputVar) return;

        const nilaiSebelumnya = Array.isArray(nilaiAwal)
            ? nilaiAwal
            : Array.from(document.querySelectorAll('.hp-kunci-input')).map(inp => inp.value);

        const vars = inputVar.value.split(',').map(s => s.trim()).filter(Boolean);
        if (vars.length === 0) {
            wadah.innerHTML = '<div class="text-muted small fst-italic">Masukkan minimal satu nama variabel di atas.</div>';
            return;
        }

        let html = `<div class="d-flex flex-wrap align-items-center gap-2 p-3 border rounded-3 bg-light">
            <span class="fw-bold fs-5 text-dark mb-3">HP = {</span>`;

        vars.forEach((namaVar, idx) => {
            const val = nilaiSebelumnya[idx] !== undefined ? String(nilaiSebelumnya[idx]).replace(/"/g, '"') : '';
            html += `
                <div class="d-inline-flex flex-column align-items-center">
                    <input type="text"
                           class="form-control form-control-sm text-center fw-semibold hp-kunci-input"
                           data-idx="${idx}"
                           value="${val}"
                           placeholder="${String(namaVar).replace(/"/g, '"')}"
                           style="width: 74px;"
                           required>
                    <span class="text-muted mt-1" style="font-size: 0.72rem;">${namaVar}</span>
                </div>`;
            if (idx < vars.length - 1) {
                html += `<span class="fw-bold fs-5 text-dark mb-3">,</span>`;
            }
        });

        html += `<span class="fw-bold fs-5 text-dark mb-3">}</span></div>`;
        wadah.innerHTML = html;
    }

    function tambahBarisOpsiCheckbox() {
        const wadah = document.getElementById('daftar-opsi-editor');
        const div = document.createElement('div');
        div.className = 'input-group';
        div.innerHTML = `
            <span class="input-group-text bg-light" title="Centang jika benar">
                <input class="form-check-input mt-0 opsi-benar-check" type="checkbox">
            </span>
            <input type="text" class="form-control opsi-teks-input" placeholder="Teks opsi tambahan..." required>
            <button type="button" class="btn btn-outline-danger" onclick="hapusBarisOpsi(this)" title="Hapus opsi">
                <i class="bi bi-x-lg"></i>
            </button>`;
        wadah.appendChild(div);
    }

    function hapusBarisOpsi(btn) {
        const wadah = document.getElementById('daftar-opsi-editor');
        if (wadah && wadah.children.length > 2) {
            btn.closest('.input-group').remove();
        }
    }

    function tambahBarisDropdown() {
        const wadah = document.getElementById('daftar-dropdown-editor');
        const div = document.createElement('div');
        div.className = 'input-group';
        div.innerHTML = `
            <span class="input-group-text bg-light gap-1">
                <input class="form-check-input mt-0 dropdown-benar-radio" type="radio" name="dropdown_kunci_radio" onchange="perbaruiPratinjauDropdown()">
                <span class="small fw-semibold">Kunci</span>
            </span>
            <input type="text" class="form-control dropdown-teks-input" placeholder="Teks pilihan dropdown..." oninput="perbaruiPratinjauDropdown()" required>
            <button type="button" class="btn btn-outline-danger" onclick="hapusBarisDropdown(this)" title="Hapus pilihan">
                <i class="bi bi-x-lg"></i>
            </button>`;
        wadah.appendChild(div);
        perbaruiPratinjauDropdown();
    }

    function hapusBarisDropdown(btn) {
        const wadah = document.getElementById('daftar-dropdown-editor');
        if (wadah && wadah.children.length > 2) {
            const grup = btn.closest('.input-group');
            const wasChecked = grup.querySelector('.dropdown-benar-radio').checked;
            grup.remove();
            if (wasChecked) {
                const firstRadio = wadah.querySelector('.dropdown-benar-radio');
                if (firstRadio) firstRadio.checked = true;
            }
            perbaruiPratinjauDropdown();
        }
    }

    function perbaruiPratinjauDropdown() {
        const preview = document.getElementById('pratinjau-select-dropdown');
        if (!preview) return;

        let html = '<option>-- Pilih Jawaban --</option>';
        document.querySelectorAll('#daftar-dropdown-editor .input-group').forEach((grp, idx) => {
            const teks = grp.querySelector('.dropdown-teks-input').value.trim() || ('Pilihan ' + (idx + 1));
            const isKunci = grp.querySelector('.dropdown-benar-radio').checked;
            html += `<option ${isKunci ? 'selected' : ''}>${teks}${isKunci ? ' (Kunci Jawaban)' : ''}</option>`;
        });
        preview.innerHTML = html;
    }

    function renderUlangMatriksTunggal(augmented) {
        const baris = parseInt(document.getElementById('dim-baris').value || '3', 10);
        const kolom = parseInt(document.getElementById('dim-kolom').value || '4', 10);
        document.getElementById('wadah-matriks-tunggal').innerHTML = buatGridMatriksHtml('mat-kunci', baris, kolom, [], augmented);
    }

    function bacaMatriksDariGrid(idPrefix, baris, kolom) {
        const hasil = [];
        for (let r = 0; r < baris; r++) {
            const rowArr = [];
            for (let c = 0; c < kolom; c++) {
                const el = document.querySelector(`.${idPrefix}-sel[data-r="${r}"][data-c="${c}"]`);
                rowArr.push(el ? el.value.trim() : '0');
            }
            hasil.push(rowArr);
        }
        return hasil;
    }

    function kumpulkanDataJson() {
        const tipe = document.getElementById('pilih-tipe-soal').value;
        let cfg = {};
        let knc = {};

        if (tipe === 'checkbox') {
            const opsi = [];
            const benar = [];
            document.querySelectorAll('#daftar-opsi-editor .input-group').forEach((grp, idx) => {
                const teks = grp.querySelector('.opsi-teks-input').value.trim();
                const cek = grp.querySelector('.opsi-benar-check').checked;
                opsi.push(teks);
                if (cek) {
                    benar.push(idx);
                }
            });
            cfg = { opsi: opsi };
            knc = benar;
        } else if (tipe === 'dropdown') {
            const opsi = [];
            const benar = [];
            document.querySelectorAll('#daftar-dropdown-editor .input-group').forEach((grp) => {
                const teks = grp.querySelector('.dropdown-teks-input').value.trim();
                const cek = grp.querySelector('.dropdown-benar-radio').checked;
                opsi.push(teks);
                if (cek) {
                    benar.push(teks);
                }
            });
            cfg = { opsi: opsi };
            knc = benar;
        } else if (tipe === 'isian_teks') {
            cfg = { placeholder: '...' };
            knc = document.getElementById('knc-teks-list').value.split(',').map(s => s.trim()).filter(Boolean);
        } else if (tipe === 'isian_hp') {
            cfg = { variabel: document.getElementById('cfg-variabel-hp').value.split(',').map(s => s.trim()).filter(Boolean) };
            knc = Array.from(document.querySelectorAll('.hp-kunci-input')).map(inp => inp.value.trim());
        } else if (tipe === 'isian_matriks' || tipe === 'isian_matriks_augmented') {
            const baris = parseInt(document.getElementById('dim-baris').value, 10);
            const kolom = parseInt(document.getElementById('dim-kolom').value, 10);
            const inputLabelKiri = document.getElementById('cfg-label-kiri');
            cfg = {
                baris: baris,
                kolom: kolom
            };
            if (inputLabelKiri && inputLabelKiri.value.trim() !== '') {
                cfg.label_kiri = inputLabelKiri.value.trim();
            }
            knc = bacaMatriksDariGrid('mat-kunci', baris, kolom);
        } else if (tipe === 'isian_ax_b') {
            const baris = parseInt(document.getElementById('dim-baris').value, 10);
            const kolom = parseInt(document.getElementById('dim-kolom').value, 10);
            cfg = { baris: baris, kolom: kolom };
            knc = {
                A: bacaMatriksDariGrid('mat-kunci', baris, kolom),
                x: document.getElementById('knc-vec-x').value.split(',').map(s => s.trim()).filter(Boolean),
                b: document.getElementById('knc-vec-b').value.split(',').map(s => s.trim()).filter(Boolean),
            };
        } else if (tipe === 'isian_obe') {
            const baris = parseInt(document.getElementById('dim-baris').value, 10);
            const kolom = parseInt(document.getElementById('dim-kolom').value, 10);
            cfg = { baris: baris, kolom: kolom };
            knc = {
                notasi: document.getElementById('knc-notasi-obe').value.split(',').map(s => s.trim()).filter(Boolean),
                matriks: bacaMatriksDariGrid('mat-kunci', baris, kolom),
            };
        } else if (tipe === 'isian_matriks_solusi') {
            const baris = parseInt(document.getElementById('dim-baris').value, 10);
            const kolom = parseInt(document.getElementById('dim-kolom').value, 10);
            cfg = {
                label_matriks: document.getElementById('cfg-label-matriks').value.trim(),
                baris: baris,
                kolom: kolom,
                variabel: document.getElementById('cfg-var-solusi').value.split(',').map(s => s.trim()).filter(Boolean),
            };
            knc = {
                matriks: bacaMatriksDariGrid('mat-kunci', baris, kolom),
                solusi: document.getElementById('knc-solusi-spl').value.split(',').map(s => s.trim()).filter(Boolean),
            };
        } else if (tipe === 'isian_spl_baris') {
            const inputs = document.querySelectorAll('.spl-baris-input');
            cfg = { jumlah_baris: inputs.length };
            knc = Array.from(inputs).map(inp => inp.value.split('|').map(s => s.trim()).filter(Boolean));
        }

        document.getElementById('input-konfigurasi-json').value = JSON.stringify(cfg);
        document.getElementById('input-kunci-json').value = JSON.stringify(knc);
    }
</script>
@endpush