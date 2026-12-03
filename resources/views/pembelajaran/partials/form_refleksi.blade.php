@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@if ((int) ($subbab->bab?->nomor_bab ?? 1) === 1)
    @include('pembelajaran.partials.responsif_bab1')
@endif

@section('konten')
    @php
        $nomorBab = (int) ($subbab->bab?->nomor_bab ?? 1);
        $daftarPertanyaan = \App\Models\HasilRefleksi::pertanyaanBab($nomorBab);
        $uraianLama = $refleksiTersimpan
            ? $refleksiTersimpan->uraikanJawaban()
            : ['terstruktur' => false, 'jawaban' => []];
        $jawabanSebelumnya = $uraianLama['jawaban'] ?? [];
    @endphp

    <div class="kartu-materi">
        <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="text-uppercase fw-bold small text-primary">
                    Bab {{ $nomorBab }} • {{ $subbab->bab?->judul_bab ?? 'Refleksi Pembelajaran' }}
                </span>
                <h4 class="mb-0 fw-bold mt-1">{{ $subbab->judul }}</h4>
            </div>

            @if ($refleksiTersimpan)
                <span class="badge rounded-pill px-3 py-2 bg-success-subtle text-success border border-success-subtle">
                    <i class="bi bi-check-circle-fill me-1"></i>Refleksi Tersimpan
                </span>
            @else
                <span class="badge rounded-pill px-3 py-2 bg-info-subtle text-info-emphasis border border-info-subtle">
                    Refleksi Pemahaman
                </span>
            @endif
        </div>

        <div class="p-4 p-md-5">
            @if (session('sukses'))
                <div class="alert alert-success rounded-3">{{ session('sukses') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger rounded-3">
                    <div class="fw-semibold mb-1">Periksa kembali isian refleksi Anda:</div>
                    <ul class="mb-0 small">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="kotak-notasi mb-4">
                <h6 class="fw-bold text-primary mb-1">Petunjuk Refleksi</h6>
                <p class="mb-0 small">
                    Jawablah seluruh pertanyaan refleksi berikut secara jujur berdasarkan pengalaman belajar Anda pada <strong>Bab {{ $nomorBab }} ({{ $subbab->bab?->judul_bab }})</strong>. Jawaban refleksi ini menjadi syarat untuk membuka tahapan berikutnya.
                </p>
            </div>

            <form action="{{ route('pembelajaran.simpan_refleksi', $subbab->id) }}" method="POST">
                @csrf

                <div class="d-flex flex-column gap-4 mb-4">
                    @foreach ($daftarPertanyaan as $nomor => $soal)
                        @php
                            $pilihanAwal = old(
                                "refleksi_terstruktur.$nomor.pilihan",
                                $jawabanSebelumnya[$nomor]['pilihan'] ?? ''
                            );
                            $uraianAwal = old(
                                "refleksi_terstruktur.$nomor.uraian",
                                $jawabanSebelumnya[$nomor]['uraian'] ?? ''
                            );
                        @endphp

                        <div class="border rounded-4 p-4 bg-white shadow-sm">
                            <div class="d-flex align-items-start gap-3 mb-3">
                                <span class="badge bg-primary rounded-pill px-3 py-2">{{ $nomor }}</span>
                                <div class="fw-semibold text-dark lh-base">{{ $soal['pertanyaan'] }}</div>
                            </div>

                            @if ($soal['tipe'] === 'pilihan_bersyarat')
                                <div class="d-flex flex-column gap-2 ms-md-4">
                                    <label class="border rounded-3 p-3 d-flex align-items-center gap-3 bg-light" style="cursor: pointer;">
                                        <input type="radio"
                                               class="form-check-input mt-0 flex-shrink-0 radio-refleksi-kondisional"
                                               name="refleksi_terstruktur[{{ $nomor }}][pilihan]"
                                               value="ya"
                                               data-target="wadah-uraian-refleksi-{{ $nomor }}"
                                               data-textarea="textarea-refleksi-{{ $nomor }}"
                                               {{ $pilihanAwal === 'ya' ? 'checked' : '' }}
                                               required>
                                        <span class="fw-medium text-dark">{{ $soal['opsi_ya'] }}</span>
                                    </label>

                                    <label class="border rounded-3 p-3 d-flex align-items-center gap-3 bg-light" style="cursor: pointer;">
                                        <input type="radio"
                                               class="form-check-input mt-0 flex-shrink-0 radio-refleksi-kondisional"
                                               name="refleksi_terstruktur[{{ $nomor }}][pilihan]"
                                               value="tidak"
                                               data-target="wadah-uraian-refleksi-{{ $nomor }}"
                                               data-textarea="textarea-refleksi-{{ $nomor }}"
                                               {{ $pilihanAwal === 'tidak' ? 'checked' : '' }}
                                               required>
                                        <span class="fw-medium text-dark">{{ $soal['opsi_tidak'] }}</span>
                                    </label>

                                    {{-- Muncul hanya apabila mahasiswa memilih "Ya" --}}
                                    <div id="wadah-uraian-refleksi-{{ $nomor }}"
                                         class="mt-2 p-3 rounded-3 bg-warning-subtle bg-opacity-50 border border-warning-subtle {{ $pilihanAwal === 'ya' ? '' : 'd-none' }}">
                                        <label for="textarea-refleksi-{{ $nomor }}" class="form-label small fw-bold text-dark mb-1">
                                            {{ $soal['label_uraian'] }} <span class="text-danger">*</span>
                                        </label>
                                        <textarea id="textarea-refleksi-{{ $nomor }}"
                                                  name="refleksi_terstruktur[{{ $nomor }}][uraian]"
                                                  class="form-control bg-white"
                                                  rows="3"
                                                  placeholder="{{ $soal['placeholder'] }}"
                                                  {{ $pilihanAwal === 'ya' ? 'required' : '' }}>{{ $uraianAwal }}</textarea>
                                    </div>
                                </div>
                            @else
                                <div class="ms-md-4">
                                    <textarea name="refleksi_terstruktur[{{ $nomor }}][uraian]"
                                              class="form-control"
                                              rows="3"
                                              placeholder="{{ $soal['placeholder'] }}"
                                              required>{{ $uraianAwal }}</textarea>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>

                @if ($refleksiTersimpan)
                    <div class="alert alert-light border rounded-3 mb-4 small text-muted">
                        <i class="bi bi-clock-history text-success me-1"></i>
                        Terakhir dikirim pada <strong>{{ $refleksiTersimpan->waktu_kirim?->format('d M Y, H:i') ?? '-' }}</strong>. Anda dapat memperbarui isian di atas jika diperlukan.
                    </div>
                @endif

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pt-3 border-top">
                    @if ($statusSaatIni === 'selesai')
                        <a href="{{ route('pembelajaran.index') }}" class="btn btn-outline-success rounded-3">
                            Lanjut ke Tahap Berikutnya <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                    @else
                        <span></span>
                    @endif

                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold px-4">
                        <i class="bi bi-save-fill me-1"></i>Simpan Refleksi & Lanjut
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.radio-refleksi-kondisional').forEach(function (radio) {
                radio.addEventListener('change', function () {
                    const wadah = document.getElementById(this.dataset.target);
                    const textarea = document.getElementById(this.dataset.textarea);
                    if (!wadah || !textarea) return;

                    if (this.value === 'ya' && this.checked) {
                        wadah.classList.remove('d-none');
                        textarea.setAttribute('required', 'required');
                        textarea.focus();
                    } else if (this.value === 'tidak' && this.checked) {
                        wadah.classList.add('d-none');
                        textarea.removeAttribute('required');
                    }
                });
            });
        });
    </script>
@endsection