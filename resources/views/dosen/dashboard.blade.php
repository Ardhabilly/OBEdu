@extends('layouts.dosen')

@section('judul_halaman', 'Dashboard & Manajemen Kelas')

@section('konten')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Dashboard & Manajemen Kelas</h4>
            <p class="text-muted small mb-0">Pilih kelas perkuliahan untuk mengelola tim pengajar, mahasiswa, bank soal, dan penilaian.</p>
        </div>

        <div class="d-grid d-sm-flex flex-wrap gap-2 col-12 col-sm-auto">
            <button type="button" class="btn btn-outline-primary rounded-3 fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalGabungKelasDosen">
                <i class="bi bi-key-fill me-1"></i>Gabung Kelas (Token Dosen)
            </button>
            <button type="button" class="btn btn-primary rounded-3 fw-semibold px-3" data-bs-toggle="modal" data-bs-target="#modalBuatKelas">
                <i class="bi bi-plus-circle-fill me-1"></i>Buat Kelas Baru
            </button>
        </div>
    </div>

    {{-- Kartu Statistik Ringkas Seluruh Kelas --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="kartu-panel p-3 h-100">
                <div class="small text-muted">Jumlah Kelas Diampu</div>
                <div class="fs-3 fw-bold text-primary mt-1">{{ $statistik['total_kelas'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kartu-panel p-3 h-100">
                <div class="small text-muted">Total Mahasiswa</div>
                <div class="fs-3 fw-bold text-success mt-1">{{ $statistik['total_mahasiswa'] }}</div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kartu-panel p-3 h-100 position-relative">
                <div class="d-flex justify-content-between align-items-center gap-1">
                    <span class="small text-muted">Belum Diperiksa</span>
                    <i class="bi bi-arrow-up-right-circle text-muted small"></i>
                </div>
                <div class="fs-3 fw-bold {{ $statistik['belum_diperiksa'] > 0 ? 'text-warning' : 'text-secondary' }} mt-1">
                    {{ $statistik['belum_diperiksa'] }}
                </div>
                <a href="{{ route('dosen.penilaian.index', ['status_periksa' => 'belum_diperiksa']) }}#bagian-log-pengumpulan" class="stretched-link" aria-label="Lihat pengumpulan yang belum diperiksa"></a>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="kartu-panel p-3 h-100">
                <div class="small text-muted">Rata-rata Progres Belajar</div>
                <div class="fs-3 fw-bold text-info mt-1">{{ $statistik['rata_rata_progres'] }}%</div>
            </div>
        </div>
    </div>

    {{-- Daftar Kelas Perkuliahan --}}
    <div class="kartu-panel p-3 p-md-4">
        <h6 class="fw-bold mb-3"><i class="bi bi-collection-fill text-primary me-1"></i>Daftar Kelas Perkuliahan</h6>

        @if ($daftarKelas->isEmpty())
            <div class="alert alert-info mb-0">
                Belum ada kelas yang diampu. Klik <strong>Buat Kelas Baru</strong> untuk membuat kelas, atau klik <strong>Gabung Kelas (Token Dosen)</strong> jika rekan dosen sudah membagikan kode token tim pengajar.
            </div>
        @else
            <div class="row g-3">
                @foreach ($daftarKelas as $kls)
                    @php
                        $tokenKelas = $kls->token_kelas ?? '-';
                        $tokenDosen = $kls->token_dosen ?? '-';
                        $aktif = isset($kls->is_aktif)
                            ? (bool) $kls->is_aktif
                            : (isset($kls->status_aktif)
                                ? (bool) $kls->status_aktif
                                : (($kls->status ?? 'aktif') === 'aktif'));
                    @endphp
                    <div class="col-md-6 col-xl-4">
                        <div class="border rounded-4 p-3 h-100 d-flex flex-column justify-content-between bg-white shadow-sm">
                            <div>
                                <div class="d-flex justify-content-between align-items-start gap-2 mb-1">
                                    <h6 class="fw-bold mb-0 text-break" style="min-width: 0;">{{ $kls->nama_kelas }}</h6>
                                    <span class="badge flex-shrink-0 {{ $aktif ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $aktif ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>

                                <div class="small text-muted mb-2 d-flex flex-wrap gap-2">
                                    <span><i class="bi bi-person-badge me-1"></i>{{ $kls->dosen->count() }} Dosen</span>
                                    <span>•</span>
                                    <span><i class="bi bi-people me-1"></i>{{ $kls->mahasiswa_count ?? 0 }} Mahasiswa</span>
                                    @if (!empty($kls->tahun_akademik))
                                        <span>• TA {{ $kls->tahun_akademik }}</span>
                                    @endif
                                </div>

                                @if (!empty($kls->deskripsi))
                                    <p class="small text-muted mb-3 text-break">{{ $kls->deskripsi }}</p>
                                @endif

                                {{-- Token Mahasiswa --}}
                                <div class="bg-light border rounded-3 px-3 py-2 d-flex flex-column flex-sm-row flex-wrap justify-content-between align-items-stretch align-items-sm-center gap-2 mb-2">
                                    <div style="min-width: 0; max-width: 100%;">
                                        <div class="text-muted" style="font-size: 0.72rem;">Kode Token Mahasiswa</div>
                                        <code class="fw-bold fs-6 text-primary text-break">{{ $tokenKelas }}</code>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm flex-shrink-0 py-2 py-sm-1" onclick="salinToken('{{ $tokenKelas }}', 'Token Mahasiswa')">
                                        <i class="bi bi-clipboard"></i> Salin
                                    </button>
                                </div>

                                {{-- Token Dosen --}}
                                <div class="bg-warning-subtle bg-opacity-50 border border-warning-subtle rounded-3 px-3 py-2 d-flex flex-column flex-sm-row flex-wrap justify-content-between align-items-stretch align-items-sm-center gap-2 mb-3">
                                    <div style="min-width: 0; max-width: 100%;">
                                        <div class="text-muted" style="font-size: 0.72rem;">Kode Token Tim Dosen</div>
                                        <code class="fw-bold fs-6 text-dark text-break">{{ $tokenDosen }}</code>
                                    </div>
                                    <button type="button" class="btn btn-outline-dark btn-sm flex-shrink-0 py-2 py-sm-1" onclick="salinToken('{{ $tokenDosen }}', 'Token Dosen')">
                                        <i class="bi bi-clipboard"></i> Salin
                                    </button>
                                </div>
                            </div>

                            <div class="d-flex flex-column flex-sm-row flex-wrap justify-content-between align-items-stretch align-items-sm-center gap-2 pt-2 border-top">
                                <a href="{{ route('dosen.kelas.detail', $kls->id) }}"
                                   class="btn btn-primary btn-sm rounded-3 fw-semibold px-3 py-2 py-sm-1">
                                    Masuk ke Kelas <i class="bi bi-arrow-right ms-1"></i>
                                </a>

                                <form action="{{ route('dosen.kelas.status', $kls->id) }}" method="POST" class="d-grid d-sm-block">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3 py-2 py-sm-1">
                                        {{ $aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Modal Buat Kelas Baru --}}
    <div class="modal fade" id="modalBuatKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('dosen.kelas.simpan') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Buat Kelas Perkuliahan Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" class="form-control" placeholder="Contoh: Aljabar Linear 2026 - Kelas B" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_akademik" class="form-control" value="{{ date('Y') . '/' . (date('Y') + 1) }}" placeholder="Contoh: 2026/2027" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi / Keterangan (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="2" placeholder="Contoh: Semester Ganjil 2026/2027"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i>Simpan & Generate Token
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Gabung Kelas Menggunakan Token Dosen --}}
    <div class="modal fade" id="modalGabungKelasDosen" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <form action="{{ route('dosen.kelas.gabung') }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Gabung Tim Pengajar Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Masukkan <strong>Kode Token Tim Dosen</strong> (berawalan <code>DSN-...</code>) yang dibagikan oleh rekan dosen pengampu kelas tersebut.
                    </p>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Kode Token Tim Dosen <span class="text-danger">*</span></label>
                        <input type="text"
                               name="token_dosen"
                               class="form-control text-uppercase fw-bold font-monospace"
                               placeholder="Contoh: DSN-2026-ABCD"
                               required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Gabung Kelas
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function salinToken(token, label = 'Kode token') {
        navigator.clipboard.writeText(token).then(function () {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',
                title: label + ' ' + token + ' disalin',
                showConfirmButton: false,
                timer: 2000
            });
        });
    }
</script>
@endpush