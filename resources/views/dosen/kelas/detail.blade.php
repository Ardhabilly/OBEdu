@extends('layouts.dosen')

@section('judul_halaman', 'Detail Kelas — ' . $kelas->nama_kelas)

@section('konten')
    @php
        $tokenKelas = $kelas->token_kelas ?? '-';
        $tokenDosen = $kelas->token_dosen ?? '-';
        $aktif = isset($kelas->is_aktif)
            ? (bool) $kelas->is_aktif
            : (isset($kelas->status_aktif)
                ? (bool) $kelas->status_aktif
                : (($kelas->status ?? 'aktif') === 'aktif'));
    @endphp

    {{-- Navigasi Kembali --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <a href="{{ route('dosen.dashboard') }}" class="btn btn-outline-secondary btn-sm rounded-3 fw-semibold">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Daftar Kelas
        </a>

        <div class="d-flex flex-wrap gap-2">
            <button type="button" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold" data-bs-toggle="modal" data-bs-target="#modalEditKelas">
                <i class="bi bi-pencil-square me-1"></i>Edit Info Kelas
            </button>

            <form action="{{ route('dosen.kelas.hapus', $kelas->id) }}"
                  method="POST"
                  class="d-inline"
                  id="form-hapus-kelas"
                  data-nama="{{ $kelas->nama_kelas }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-trash3 me-1"></i>Hapus Kelas
                </button>
            </form>
        </div>
    </div>

    {{-- Header & Token Kelas --}}
    <div class="kartu-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-3 border-bottom">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <h4 class="fw-bold mb-0">{{ $kelas->nama_kelas }}</h4>
                    <span class="badge {{ $aktif ? 'bg-success' : 'bg-secondary' }}">
                        {{ $aktif ? 'Aktif' : 'Nonaktif' }}
                    </span>
                    @if (!empty($kelas->tahun_akademik))
                        <span class="badge bg-light text-dark border">TA {{ $kelas->tahun_akademik }}</span>
                    @endif
                </div>
                @if (!empty($kelas->deskripsi))
                    <p class="text-muted small mb-0">{{ $kelas->deskripsi }}</p>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('dosen.bank_soal.index', ['kelas_id' => $kelas->id]) }}" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-journal-text me-1"></i>Kelola Bank Soal ({{ $statistikKelas['total_soal'] }})
                </a>
                <a href="{{ route('dosen.penilaian.index', ['kelas_id' => $kelas->id]) }}" class="btn btn-outline-success btn-sm rounded-3 fw-semibold">
                    <i class="bi bi-table me-1"></i>Rekap Nilai & Koreksi
                </a>
                <form action="{{ route('dosen.kelas.status', $kelas->id) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="btn btn-outline-secondary btn-sm rounded-3">
                        {{ $aktif ? 'Nonaktifkan Kelas' : 'Aktifkan Kelas' }}
                    </button>
                </form>
            </div>
        </div>

        {{-- Kode Token & Ringkasan Kelas --}}
        <div class="row g-3">
            <div class="col-md-4">
                <div class="bg-light border rounded-3 px-3 py-2 d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem;">Kode Token Mahasiswa</div>
                        <code class="fw-bold fs-5 text-primary">{{ $tokenKelas }}</code>
                    </div>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-outline-primary btn-sm" onclick="salinToken('{{ $tokenKelas }}', 'Token Mahasiswa')" title="Salin Token">
                            <i class="bi bi-clipboard"></i>
                        </button>
                        <form action="{{ route('dosen.kelas.regenerasi_token', $kelas->id) }}" method="POST" class="form-regenerasi-token" data-label="Token Mahasiswa">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="jenis" value="mahasiswa">
                            <button type="submit" class="btn btn-outline-secondary btn-sm" title="Buat Ulang Token Mahasiswa">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="bg-warning-subtle bg-opacity-50 border border-warning-subtle rounded-3 px-3 py-2 d-flex justify-content-between align-items-center h-100">
                    <div>
                        <div class="text-muted" style="font-size: 0.75rem;">Kode Token Tim Dosen</div>
                        <code class="fw-bold fs-5 text-dark">{{ $tokenDosen }}</code>
                    </div>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-outline-dark btn-sm" onclick="salinToken('{{ $tokenDosen }}', 'Token Dosen')" title="Salin Token">
                            <i class="bi bi-clipboard"></i>
                        </button>
                        <form action="{{ route('dosen.kelas.regenerasi_token', $kelas->id) }}" method="POST" class="form-regenerasi-token" data-label="Token Tim Dosen">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="jenis" value="dosen">
                            <button type="submit" class="btn btn-outline-secondary btn-sm" title="Buat Ulang Token Dosen">
                                <i class="bi bi-arrow-clockwise"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="border rounded-3 px-3 py-2 bg-white h-100 d-flex align-items-center justify-content-around text-center">
                    <div>
                        <div class="fs-5 fw-bold text-primary">{{ $kelas->dosen->count() }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Dosen</div>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <div class="fs-5 fw-bold text-success">{{ $statistikKelas['total_mahasiswa'] }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Mahasiswa</div>
                    </div>
                    <div class="vr"></div>
                    <div>
                        <div class="fs-5 fw-bold text-info">{{ $statistikKelas['total_pengumpulan'] }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">Pengumpulan</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Panel Tim Pengajar (Multi-Dosen Hak Setara) --}}
    <div class="kartu-panel p-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-3">
            <div>
                <h6 class="fw-bold mb-1">
                    <i class="bi bi-person-workspace text-primary me-1"></i>Tim Pengajar (Dosen Pengampu)
                </h6>
                <p class="small text-muted mb-0">
                    Seluruh dosen di kelas ini memiliki hak akses penuh dan setara untuk mengelola bank soal, memantau progres, serta mengoreksi jawaban mahasiswa.
                </p>
            </div>

            @if ($daftarDosenTersedia->isNotEmpty())
                <form action="{{ route('dosen.kelas.tambah_dosen', $kelas->id) }}" method="POST" class="d-flex flex-wrap gap-2">
                    @csrf
                    <select name="dosen_id" class="form-select form-select-sm" style="min-width: 240px;" required>
                        <option value="">-- Pilih Akun Dosen Terdaftar --</option>
                        @foreach ($daftarDosenTersedia as $calonDosen)
                            <option value="{{ $calonDosen->id }}">
                                {{ $calonDosen->nama }} {{ $calonDosen->nim_nip ? '(' . $calonDosen->nim_nip . ')' : '' }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-primary btn-sm rounded-3 fw-semibold">
                        <i class="bi bi-person-plus-fill me-1"></i>Tambahkan
                    </button>
                </form>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama Dosen</th>
                        <th>NIP / Identitas</th>
                        <th>Email</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($kelas->dosen as $idxDosen => $anggotaDosen)
                        @php
                            $adalahSaya = (int) $anggotaDosen->id === (int) $dosen->id;
                            $bisaDihapus = $kelas->dosen->count() > 1;
                        @endphp
                        <tr>
                            <td>{{ $idxDosen + 1 }}</td>
                            <td class="fw-semibold">
                                {{ $anggotaDosen->nama }}
                                @if ($adalahSaya)
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle ms-1">Anda</span>
                                @endif
                            </td>
                            <td>{{ $anggotaDosen->nim_nip ?? '-' }}</td>
                            <td class="small text-muted">{{ $anggotaDosen->email }}</td>
                            <td class="text-end">
                                @if ($bisaDihapus)
                                    <form action="{{ route('dosen.kelas.keluarkan_dosen', [$kelas->id, $anggotaDosen->id]) }}"
                                          method="POST"
                                          class="d-inline form-keluarkan-dosen"
                                          data-nama="{{ $anggotaDosen->nama }}"
                                          data-diri-sendiri="{{ $adalahSaya ? '1' : '0' }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                                            <i class="bi bi-box-arrow-right me-1"></i>{{ $adalahSaya ? 'Keluar Kelas' : 'Hapus' }}
                                        </button>
                                    </form>
                                @else
                                    <span class="badge bg-light text-muted border" title="Setiap kelas wajib memiliki minimal 1 dosen pengampu">
                                        Pengampu Tunggal
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Daftar Mahasiswa & Status Refleksi Bab 1-4 --}}
    <div class="kartu-panel p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h6 class="fw-bold mb-0">
                    <i class="bi bi-people-fill text-primary me-1"></i>Daftar Mahasiswa & Refleksi Belajar
                </h6>
                <span class="small text-muted">Menampilkan progres {{ $totalSubbab }} tahapan pembelajaran serta catatan refleksi Bab 1–4.</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle" id="tabel-mahasiswa-kelas">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Mahasiswa</th>
                        <th>NIM</th>
                        <th style="min-width: 170px;">Progres Modul</th>
                        <th>Refleksi Bab 1–4</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($daftarMahasiswa as $idx => $mhs)
                        <tr>
                            <td>{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-semibold">{{ $mhs->nama }}</div>
                                <div class="small text-muted">{{ $mhs->email }}</div>
                            </td>
                            <td>{{ $mhs->nim ?? $mhs->nim_nip ?? $mhs->nomor_induk ?? '-' }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar bg-success" style="width: {{ $mhs->persentase_progres }}%;"></div>
                                    </div>
                                    <span class="small fw-semibold">{{ $mhs->jumlah_selesai }}/{{ $totalSubbab }}</span>
                                </div>
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @foreach ($daftarBab as $babItem)
                                        @php
                                            $refBab = $mhs->refleksi_per_bab->get($babItem->id);
                                        @endphp
                                        @if ($refBab)
                                            <button type="button"
                                                    class="btn btn-outline-primary btn-sm py-0 px-2 rounded-2 fw-semibold"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#modalRefleksi-{{ $mhs->id }}-{{ $babItem->id }}">
                                                <i class="bi bi-chat-square-text-fill me-1"></i>Bab {{ $babItem->nomor_bab }}
                                            </button>
                                        @else
                                            <span class="badge bg-light text-muted border fw-normal">
                                                Bab {{ $babItem->nomor_bab }}: -
                                            </span>
                                        @endif
                                    @endforeach
                                </div>
                            </td>
                            <td class="text-end">
                                <form action="{{ route('dosen.kelas.keluarkan_mahasiswa', [$kelas->id, $mhs->id]) }}"
                                      method="POST"
                                      class="d-inline form-keluarkan-mhs"
                                      data-nama="{{ $mhs->nama }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-3">
                                        <i class="bi bi-person-dash"></i> Keluarkan
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Modal Pembaca Refleksi Mahasiswa --}}
    @foreach ($daftarMahasiswa as $mhs)
        @foreach ($daftarBab as $babItem)
            @php
                $refBab = $mhs->refleksi_per_bab->get($babItem->id);
            @endphp
            @if ($refBab)
                @php
                    $hasilUraian = $refBab->uraikanJawaban();
                    $pertanyaanBab = \App\Models\HasilRefleksi::pertanyaanBab((int) $babItem->nomor_bab);
                @endphp
                <div class="modal fade" id="modalRefleksi-{{ $mhs->id }}-{{ $babItem->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
                        <div class="modal-content rounded-4 border-0 shadow">
                            <div class="modal-header">
                                <div>
                                    <h5 class="modal-title fw-bold mb-0">
                                        Refleksi Bab {{ $babItem->nomor_bab }} — {{ $mhs->nama }}
                                    </h5>
                                    <div class="small text-muted">
                                        Dikirim pada {{ $refBab->waktu_kirim?->format('d M Y, H:i') ?? '-' }}
                                    </div>
                                </div>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if ($hasilUraian['terstruktur'])
                                    <div class="d-flex flex-column gap-3">
                                        @foreach ($pertanyaanBab as $no => $meta)
                                            @php
                                                $jwb = $hasilUraian['jawaban'][$no] ?? [];
                                                $pilihan = $jwb['pilihan'] ?? null;
                                            @endphp
                                            <div class="border rounded-3 p-3 bg-light">
                                                <div class="small fw-bold text-dark mb-2">
                                                    {{ $no }}. {{ $meta['pertanyaan'] }}
                                                </div>

                                                @if ($meta['tipe'] === 'pilihan_bersyarat')
                                                    <div class="mb-2">
                                                        <span class="badge {{ $pilihan === 'ya' ? 'bg-warning text-dark' : 'bg-success' }} px-3 py-2">
                                                            {{ $jwb['label_pilihan'] ?? '-' }}
                                                        </span>
                                                    </div>
                                                    @if ($pilihan === 'ya' && !empty($jwb['uraian']))
                                                        <div class="bg-white border rounded-3 p-2 small">
                                                            <span class="text-muted d-block fw-semibold mb-1">{{ $meta['label_uraian'] }}</span>
                                                            {{ $jwb['uraian'] }}
                                                        </div>
                                                    @endif
                                                @else
                                                    <div class="bg-white border rounded-3 p-2 small">
                                                        {{ $jwb['uraian'] ?? '-' }}
                                                    </div>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="bg-light border rounded-3 p-3 small" style="white-space: pre-line;">
                                        {{ $hasilUraian['teks_lama'] }}
                                    </div>
                                @endif
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary rounded-3" data-bs-dismiss="modal">Tutup</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endforeach

    {{-- Modal Edit Informasi Kelas --}}
    <div class="modal fade" id="modalEditKelas" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('dosen.kelas.perbarui', $kelas->id) }}" method="POST" class="modal-content rounded-4 border-0 shadow">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Edit Informasi Kelas</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Kelas <span class="text-danger">*</span></label>
                        <input type="text" name="nama_kelas" class="form-control" value="{{ $kelas->nama_kelas }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tahun Akademik <span class="text-danger">*</span></label>
                        <input type="text" name="tahun_akademik" class="form-control" value="{{ $kelas->tahun_akademik }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">Deskripsi / Keterangan (Opsional)</label>
                        <textarea name="deskripsi" class="form-control" rows="2">{{ $kelas->deskripsi }}</textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary rounded-3 fw-semibold">
                        <i class="bi bi-check-lg me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    $(document).ready(function () {
        $('#tabel-mahasiswa-kelas').DataTable({
            language: {
                search: 'Cari Mahasiswa:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_ - _END_ dari _TOTAL_ mahasiswa',
                zeroRecords: 'Belum ada mahasiswa yang bergabung di kelas ini.',
                paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
            }
        });

        $('#form-hapus-kelas').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const nama = $(this).data('nama');

            Swal.fire({
                icon: 'warning',
                title: 'Hapus Kelas Permanen?',
                text: 'Kelas "' + nama + '" beserta seluruh bank soal khusus kelas ini akan dihapus. Mahasiswa di kelas ini akan dilepas dari kelas.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus Kelas',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                reverseButtons: true
            }).then(function (res) {
                if (res.isConfirmed) form.submit();
            });
        });

        $('.form-regenerasi-token').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const label = $(this).data('label');

            Swal.fire({
                icon: 'question',
                title: 'Buat Ulang ' + label + '?',
                text: 'Kode token lama tidak akan berlaku lagi untuk anggota baru yang ingin bergabung.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Buat Baru',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb',
                reverseButtons: true
            }).then(function (res) {
                if (res.isConfirmed) form.submit();
            });
        });

        $('.form-keluarkan-mhs').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const nama = $(this).data('nama');

            Swal.fire({
                icon: 'warning',
                title: 'Keluarkan Mahasiswa?',
                text: 'Mahasiswa ' + nama + ' akan dikeluarkan dari kelas ini dan harus memasukkan kode token lagi jika ingin bergabung kembali.',
                showCancelButton: true,
                confirmButtonText: 'Ya, Keluarkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                reverseButtons: true
            }).then(function (res) {
                if (res.isConfirmed) form.submit();
            });
        });

        $('.form-keluarkan-dosen').on('submit', function (e) {
            e.preventDefault();
            const form = this;
            const nama = $(this).data('nama');
            const diriSendiri = $(this).data('diri-sendiri') === '1';

            Swal.fire({
                icon: 'warning',
                title: diriSendiri ? 'Keluar dari Tim Pengajar?' : 'Hapus Dosen dari Kelas?',
                text: diriSendiri
                    ? 'Anda tidak akan lagi memiliki akses mengelola kelas ini kecuali bergabung kembali menggunakan Kode Token Tim Dosen.'
                    : 'Dosen ' + nama + ' akan dihapus dari tim pengajar kelas ini.',
                showCancelButton: true,
                confirmButtonText: diriSendiri ? 'Ya, Keluar' : 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626',
                reverseButtons: true
            }).then(function (res) {
                if (res.isConfirmed) form.submit();
            });
        });
    });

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