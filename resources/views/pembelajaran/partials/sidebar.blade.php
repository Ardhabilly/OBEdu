@if (request()->routeIs('pembelajaran.*'))
    @php
        $isBypass = auth()->check() && auth()->user()->email === 'bypass@obe.test';
    @endphp

    <!-- MODE MATERI: Tombol Kembali ke Dashboard -->
    <div class="mb-3">
        <a href="{{ route('mahasiswa.dashboard') }}" class="btn btn-outline-primary w-100 fw-semibold rounded-3 py-2">
            <i class="bi bi-arrow-left me-2"></i>Kembali ke Dashboard
        </a>
    </div>

    <!-- Kartu Progres Keseluruhan -->
    <div class="kartu-progres-sidebar mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-bold text-uppercase" style="color: #312e81; font-size: 0.75rem;">
                <i class="bi bi-bar-chart-steps me-1"></i>Capaian Belajar
            </span>
            <span class="badge rounded-pill" style="background-color: #4338ca;">{{ $persentaseProgres }}%</span>
        </div>
        <div class="progress bg-white border" style="height: 9px; border-radius: 99px;">
            <div class="progress-bar" style="width: {{ $persentaseProgres }}%; background: linear-gradient(90deg, #4338ca, #10b981);"></div>
        </div>
    </div>

    <!-- Daftar Bab & Subbab (Dropdown Collapse) -->
    <div class="small fw-bold text-uppercase text-muted px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.04em;">
        Materi Pembelajaran
    </div>

    @foreach ($daftarBab as $babItem)
        @php
            $adaItemAktif = isset($subbabAktifId) && $babItem->daftar_item->contains('id', $subbabAktifId);
            $sedangPengenalan = isset($bab) && $bab->id === $babItem->id;
            $sedangDikerjakan = $babItem->daftar_item->contains('status_progres', 'terbuka');
            $isTerbukaDefault = $adaItemAktif || $sedangPengenalan || $sedangDikerjakan;
        @endphp

        <div class="grup-bab">
            <div class="d-flex justify-content-between align-items-start gap-1">
                <div class="header-bab-toggle flex-grow-1 d-flex justify-content-between align-items-start gap-2"
                     data-bs-toggle="collapse"
                     data-bs-target="#collapse-bab-{{ $babItem->id }}"
                     aria-expanded="{{ $isTerbukaDefault ? 'true' : 'false' }}"
                     aria-controls="collapse-bab-{{ $babItem->id }}">
                    <div>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle mb-1" style="font-size: 0.68rem;">
                            BAB {{ $babItem->nomor_bab }}
                        </span>
                        <div class="fw-bold small lh-sm text-dark">{{ $babItem->judul_bab }}</div>
                    </div>
                    <i class="bi bi-chevron-down ikon-dropdown small mt-1"></i>
                </div>

                @if ($babItem->bab_terbuka || $isBypass)
                    <a href="{{ route('pembelajaran.pengenalan', $babItem->id) }}"
                       class="btn btn-sm btn-light border py-0 px-2 text-primary mt-1 flex-shrink-0"
                       style="font-size: 0.74rem;"
                       title="Lihat Pengenalan Bab {{ $babItem->nomor_bab }}">
                        <i class="bi bi-info-circle"></i>
                    </a>
                @endif
            </div>

            <div class="collapse {{ $isTerbukaDefault ? 'show' : '' }} mt-2" id="collapse-bab-{{ $babItem->id }}">
                @foreach ($babItem->daftar_item as $item)
                    @php
                        $isAktif = isset($subbabAktifId) && $subbabAktifId === $item->id;
                        $isTerkunci = !$isBypass && $item->status_progres === 'terkunci';
                        $isSelesai = $item->status_progres === 'selesai';
                    @endphp
                    <a href="{{ $isTerkunci ? '#' : route('pembelajaran.subbab', $item->id) }}"
                       class="nav-subbab {{ $isAktif ? 'aktif' : '' }} {{ $isSelesai ? 'selesai' : '' }} {{ $isTerkunci ? 'terkunci' : '' }}">
                        <span class="lh-sm">{{ $item->judul }}</span>
                        @if ($isSelesai)
                            <i class="bi bi-check-circle-fill flex-shrink-0 {{ $isAktif ? 'text-white' : 'text-success' }}"></i>
                        @elseif ($isTerkunci)
                            <i class="bi bi-lock-fill flex-shrink-0"></i>
                        @else
                            <i class="bi bi-play-circle-fill flex-shrink-0 {{ $isAktif ? 'text-white' : 'text-primary' }}"></i>
                        @endif
                    </a>
                @endforeach
            </div>
        </div>
    @endforeach

    @if ($evaluasiAkhir)
        @php
            $eaAktif = isset($subbabAktifId) && $subbabAktifId === $evaluasiAkhir->id;
            $eaTerkunci = !$isBypass && $evaluasiAkhir->status_progres === 'terkunci';
            $eaSelesai = $evaluasiAkhir->status_progres === 'selesai';
        @endphp
        <div class="grup-bab mb-0" style="background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%); border-color: #fde68a;">
            <a href="{{ $eaTerkunci ? '#' : route('pembelajaran.subbab', $evaluasiAkhir->id) }}"
               class="nav-subbab fw-bold {{ $eaAktif ? 'aktif' : '' }} {{ $eaSelesai ? 'selesai' : '' }} {{ $eaTerkunci ? 'terkunci' : '' }}">
                <span><i class="bi bi-trophy-fill text-warning me-2"></i>{{ $evaluasiAkhir->judul }}</span>
                @if ($eaSelesai)
                    <i class="bi bi-check-circle-fill text-success"></i>
                @elseif ($eaTerkunci)
                    <i class="bi bi-lock-fill"></i>
                @else
                    <i class="bi bi-play-circle-fill text-primary"></i>
                @endif
            </a>
        </div>
    @endif
@else
    <!-- MODE PORTAL (Dashboard, Kelas, Nilai Saya): Daftar Materi OBE Disembunyikan -->
    <div class="mb-3">
        <div class="small fw-bold text-uppercase text-muted px-2 mb-2" style="font-size: 0.72rem; letter-spacing: 0.04em;">
            Navigasi
        </div>
        <a href="{{ route('mahasiswa.dashboard') }}"
           class="nav-subbab {{ request()->routeIs('mahasiswa.dashboard') ? 'aktif' : '' }}">
            <span><i class="bi bi-speedometer2 me-2"></i>Dashboard</span>
        </a>
        <a href="{{ route('mahasiswa.kelas') }}"
           class="nav-subbab {{ request()->routeIs('mahasiswa.kelas') ? 'aktif' : '' }}">
            <span><i class="bi bi-people-fill me-2"></i>Kelas</span>
            @if (!auth()->user()->kelas_id)
                <span class="badge bg-warning text-dark" style="font-size: 0.65rem;">Belum Gabung</span>
            @endif
        </a>
        <a href="{{ route('pembelajaran.index') }}"
           class="nav-subbab">
            <span><i class="bi bi-journal-bookmark-fill me-2"></i>Materi</span>
            <i class="bi bi-chevron-right small text-muted"></i>
        </a>
        <a href="{{ route('mahasiswa.nilai') }}"
           class="nav-subbab {{ request()->routeIs('mahasiswa.nilai') ? 'aktif' : '' }}">
            <span><i class="bi bi-award-fill me-2"></i>Nilai Saya</span>
        </a>
    </div>

    <!-- Ringkasan Progres Belajar -->
    <div class="kartu-progres-sidebar">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="small fw-bold text-uppercase" style="color: #312e81; font-size: 0.75rem;">
                <i class="bi bi-bar-chart-steps me-1"></i>Capaian Belajar
            </span>
            <span class="badge rounded-pill" style="background-color: #4338ca;">{{ $persentaseProgres }}%</span>
        </div>
        <div class="progress bg-white border" style="height: 9px; border-radius: 99px;">
            <div class="progress-bar" style="width: {{ $persentaseProgres }}%; background: linear-gradient(90deg, #4338ca, #10b981);"></div>
        </div>
    </div>
@endif