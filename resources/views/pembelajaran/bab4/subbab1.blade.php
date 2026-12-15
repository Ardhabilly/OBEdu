@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .kotak-notasi {
            background-color: #f8fafc;
            border-left: 4px solid #2563eb;
            border-radius: 10px;
            padding: 14px 18px;
        }
        .kotak-matriks {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 18px 22px;
        }
        .box-tips-modul {
            border: 2px solid #f59e0b;
            border-radius: 14px;
            background-color: #fffdf7;
            padding: 16px 20px;
        }
        .box-aktivitas-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #ffffff;
            overflow: hidden;
        }
        .header-aktivitas-modul {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1e293b;
            padding: 12px 20px;
            font-weight: 700;
        }
        .kartu-matriks-drag {
            border: 2px solid #cbd5e1;
            border-radius: 14px;
            background-color: #ffffff;
            padding: 10px 16px;
            cursor: grab;
            transition: all 0.18s ease;
            user-select: none;
        }
        .kartu-matriks-drag:hover {
            border-color: #2563eb;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.12);
            transform: translateY(-1px);
        }
        .kartu-matriks-drag.sedang-dipilih {
            border-color: #2563eb;
            background-color: #eff6ff;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.18);
        }
        .zona-drop-eselon {
            min-height: 210px;
            border: 2px dashed #94a3b8;
            border-radius: 14px;
            background-color: #f8fafc;
            padding: 14px;
            transition: all 0.18s ease;
        }
        .zona-drop-eselon.drag-over {
            border-color: #2563eb;
            background-color: #eff6ff;
        }
    </style>

    <div class="kartu-materi">
        <div class="header-materi d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div>
                <span class="text-uppercase fw-bold small text-primary">
                    Bab {{ $subbab->bab->nomor_bab }} • {{ $subbab->bab->judul_bab }}
                </span>
                <h4 class="mb-0 fw-bold mt-1">{{ $subbab->judul }}</h4>
            </div>
            <span class="badge rounded-pill px-3 py-2 border text-dark bg-white" id="info-halaman">
                Halaman 1 dari 2
            </span>
        </div>

        <div class="p-4 p-md-5">
            {{-- ===============================================================
                 HALAMAN 1: BENTUK ESELON BARIS TEREDUKSI
                 =============================================================== --}}
            <div class="segmen-materi" data-halaman="1">
                <p style="text-align: justify;">
                    <strong>Bentuk eselon baris tereduksi</strong> merupakan bentuk penyederhanaan lanjutan dari <strong>bentuk eselon baris</strong> yang diperoleh melalui penerapan <strong>Operasi Baris Elementer (OBE)</strong>. <strong>Matriks yang diperbesar</strong> diubah hingga mencapai bentuk ini untuk menentukan <strong>solusi</strong> dari suatu Sistem Persamaan Linear secara langsung tanpa melalui tahap <strong>substitusi balik</strong>. Suatu matriks dikatakan berada dalam bentuk eselon baris tereduksi apabila memenuhi syarat-syarat berikut:
                </p>

                <ol class="mb-4 d-flex flex-column gap-2" style="text-align: justify;">
                    <li>
                        Matriks memenuhi ketiga syarat dasar <strong>bentuk eselon baris</strong>.
                    </li>
                    <li>
                        Setiap kolom yang memuat <strong>angka \(1\) utama</strong> memiliki elemen bernilai \(0\) di seluruh posisi lainnya pada kolom tersebut (baik di bawah maupun di atas angka \(1\) utama).
                    </li>
                </ol>

                <div class="kotak-matriks">
                    <div class="fw-bold text-dark mb-2">Contoh Matriks Eselon Baris Tereduksi:</div>
                    <p class="mb-3" style="text-align: justify;">
                        Pada dua representasi matriks berikut, perhatikan bahwa setiap matriks telah memenuhi ketiga syarat bentuk eselon baris, serta seluruh elemen yang berada di atas maupun di bawah setiap <strong>angka \(1\) utama</strong> bernilai \(0\).
                    </p>
                    <div class="d-flex flex-wrap justify-content-center align-items-center gap-4 overflow-auto py-2">
                        <div>
                            $$\left[\begin{array}{ccc|c} 1 & 0 & 0 & 4 \\ 0 & 1 & 0 & -2 \\ 0 & 0 & 1 & 5 \end{array}\right]$$
                        </div>
                        <span class="fw-bold">dan</span>
                        <div>
                            $$\left[\begin{array}{ccc|c} 1 & 0 & -2 & 3 \\ 0 & 1 & 4 & 1 \\ 0 & 0 & 0 & 0 \end{array}\right]$$
                        </div>
                    </div>
                </div>
            </div>

            {{-- ===============================================================
                 HALAMAN 2: LATIHAN KATEGORISASI MATRIKS ESELON BARIS TEREDUKSI
                 =============================================================== --}}
            <div class="segmen-materi d-none" data-halaman="2">
                <div class="box-aktivitas-modul" id="box-latihan-41">
                    <div class="header-aktivitas-modul d-flex flex-wrap align-items-center justify-content-between gap-2">
                        <span><i class="bi bi-lightbulb-fill me-2"></i>LATIHAN — Identifikasi Bentuk Eselon Baris Tereduksi</span>
                        <span id="badge-lat-41" class="badge bg-success text-white d-none">
                            <i class="bi bi-check-circle-fill me-1"></i>Selesai
                        </span>
                    </div>

                    <div class="p-4">
                        <p class="mb-2" style="text-align: justify;">
                            Kelompokkan seluruh kartu matriks sebelum menekan Periksa. Tarik kartu ke kotak kategori yang sesuai, atau klik kartu lalu klik kotak tujuan.
                        </p>

                        <div class="row g-4 mt-1">
                            {{-- Kolom Daftar Matriks --}}
                            <div class="col-lg-6">
                                <div class="fw-bold small text-uppercase text-muted mb-2">Daftar Matriks:</div>
                                <div id="daftar-matriks-asal" class="d-flex flex-column gap-3 p-3 rounded-4 border bg-light"
                                     ondragover="izinkanDrop41(event)" ondrop="jatuhkanKeAsal41(event)" onclick="klikZonaAsal41(event)">

                                    <div class="kartu-matriks-drag" id="item-matriks-A" draggable="true" data-id="A" data-kategori="tereduksi"
                                         ondragstart="mulaiDrag41(event)" onclick="pilihKartu41(event, 'A')">
                                        <div class="overflow-auto text-center">
                                            $$A = \left[\begin{array}{ccc|c} 1 & 0 & 0 & 4 \\ 0 & 1 & 0 & -2 \\ 0 & 0 & 1 & 3 \end{array}\right]$$
                                        </div>
                                    </div>

                                    <div class="kartu-matriks-drag" id="item-matriks-B" draggable="true" data-id="B" data-kategori="bukan"
                                         ondragstart="mulaiDrag41(event)" onclick="pilihKartu41(event, 'B')">
                                        <div class="overflow-auto text-center">
                                            $$B = \left[\begin{array}{ccc|c} 1 & 3 & -1 & 5 \\ 0 & 1 & 2 & 1 \\ 0 & 0 & 1 & 4 \end{array}\right]$$
                                        </div>
                                    </div>

                                    <div class="kartu-matriks-drag" id="item-matriks-C" draggable="true" data-id="C" data-kategori="tereduksi"
                                         ondragstart="mulaiDrag41(event)" onclick="pilihKartu41(event, 'C')">
                                        <div class="overflow-auto text-center">
                                            $$C = \left[\begin{array}{cccc|c} 1 & 2 & 0 & 0 & 7 \\ 0 & 0 & 1 & 0 & 3 \\ 0 & 0 & 0 & 1 & -1 \end{array}\right]$$
                                        </div>
                                    </div>

                                    <div class="kartu-matriks-drag" id="item-matriks-D" draggable="true" data-id="D" data-kategori="bukan"
                                         ondragstart="mulaiDrag41(event)" onclick="pilihKartu41(event, 'D')">
                                        <div class="overflow-auto text-center">
                                            $$D = \left[\begin{array}{ccc|c} 1 & 0 & 4 & 2 \\ 0 & 1 & -3 & 5 \\ 0 & 0 & 1 & 8 \end{array}\right]$$
                                        </div>
                                    </div>

                                    <div class="kartu-matriks-drag" id="item-matriks-E" draggable="true" data-id="E" data-kategori="tereduksi"
                                         ondragstart="mulaiDrag41(event)" onclick="pilihKartu41(event, 'E')">
                                        <div class="overflow-auto text-center">
                                            $$E = \left[\begin{array}{ccc|c} 1 & 0 & 0 & 9 \\ 0 & 1 & 0 & 2 \\ 0 & 0 & 0 & 0 \end{array}\right]$$
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {{-- Kolom Kategori Drop --}}
                            <div class="col-lg-6 d-flex flex-column gap-4">
                                <div>
                                    <div class="p-2 px-3 rounded-top-4 bg-primary text-white fw-bold text-center">
                                        Eselon Baris Tereduksi
                                    </div>
                                    <div id="zona-tereduksi" class="zona-drop-eselon rounded-top-0 d-flex flex-column gap-2"
                                         ondragover="izinkanDrop41(event)" ondragleave="keluarDrag41(event)"
                                         ondrop="jatuhkanKeKategori41(event, 'tereduksi')" onclick="klikZonaKategori41('tereduksi')">
                                        <div class="small text-muted text-center my-auto petunjuk-zona">
                                            Letakkan matriks yang termasuk <strong>Eselon Baris Tereduksi</strong> di sini
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <div class="p-2 px-3 rounded-top-4 bg-dark text-white fw-bold text-center">
                                        Bukan Eselon Baris Tereduksi
                                    </div>
                                    <div id="zona-bukan" class="zona-drop-eselon rounded-top-0 d-flex flex-column gap-2"
                                         ondragover="izinkanDrop41(event)" ondragleave="keluarDrag41(event)"
                                         ondrop="jatuhkanKeKategori41(event, 'bukan')" onclick="klikZonaKategori41('bukan')">
                                        <div class="small text-muted text-center my-auto petunjuk-zona">
                                            Letakkan matriks yang termasuk <strong>Bukan Eselon Baris Tereduksi</strong> di sini
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap align-items-center gap-2 mt-4 pt-3 border-top">
                            <button type="button" id="btn-cek-lat-41" class="btn btn-primary btn-sm rounded-3 fw-semibold px-3" onclick="cekLatihan41()">
                                <i class="bi bi-check2-circle me-1"></i>Periksa Jawaban Latihan
                            </button>
                            <button type="button" id="btn-ulang-lat-41" class="btn btn-warning text-dark btn-sm rounded-3 fw-semibold px-3 d-none" onclick="ulangLatihan41()">
                                <i class="bi bi-arrow-counterclockwise me-1"></i>Ulang
                            </button>
                            <span id="fb-lat-41" class="small fw-semibold ms-2"></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-light border-top px-4 py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <ul class="pagination pagination-obe mb-0" id="navigasi-pagination"></ul>

            <div id="area-tombol-selesai" class="d-none">
                <form action="{{ route('pembelajaran.selesai_materi', $subbab->id) }}" method="POST">
                    @csrf
                    <button type="submit" id="btn-selesai-subbab41" class="btn btn-secondary rounded-3 fw-semibold px-4" disabled>
                        <i class="bi bi-lock-fill me-1"></i>Selesaikan Latihan untuk Lanjut
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/obe-pengerjaan.js') }}"></script>
<script>
    const keyLat41 = 'obe_latihan_u{{ auth()->id() }}_s{{ $subbab->id }}_41';
    let lat41Selesai = false;
    let kartuTerpilih41 = null;

    function bacaLatihan41() {
        return Object.fromEntries(Array.from(document.querySelectorAll('#box-latihan-41 .kartu-matriks-drag'))
            .map(kartu => [kartu.dataset.id, kartu.dataset.penempatan || 'asal']));
    }

    function terapkanLatihan41(jawaban, hasil) {
        for (const id of ['A', 'B', 'C', 'D', 'E']) {
            const kartu = document.getElementById('item-matriks-' + id);
            const kategori = jawaban?.[id];
            if (kategori === 'tereduksi' || kategori === 'bukan') {
                kartu.dataset.penempatan = kategori;
                document.getElementById('zona-' + kategori).appendChild(kartu);
            } else {
                delete kartu.dataset.penempatan;
                document.getElementById('daftar-matriks-asal').appendChild(kartu);
            }
        }
        perbaruiPetunjukZona41();
        if (hasil?.selesai) {
            lat41Selesai = true;
            kunciTampilanLatihan41();
        }
    }

    const sinkronLat41 = buatSinkronPengerjaan({
        url: {{ \Illuminate\Support\Js::from(route('pembelajaran.pengerjaan.ambil', [$subbab->id, 'latihan'])) }},
        key: keyLat41 + '_sinkron',
        baca: bacaLatihan41,
        pulihkan: terapkanLatihan41,
        pulihkanLokal: (jawaban = null) => {
            try {
                const data = JSON.parse(localStorage.getItem(keyLat41));
                if (data === true) {
                    const lama = { A: 'tereduksi', B: 'bukan', C: 'tereduksi', D: 'bukan', E: 'tereduksi' };
                    if (jawaban && !Object.keys(lama).every(id => lama[id] === jawaban[id])) return false;
                    terapkanLatihan41(lama, { selesai: true });
                    return lat41Selesai;
                }
                if (!data?.selesai || !data.jawaban) return false;
                if (jawaban && !['A', 'B', 'C', 'D', 'E'].every(id => data.jawaban[id] === jawaban[id])) return false;
                terapkanLatihan41(data.jawaban, data);
                return lat41Selesai;
            } catch (e) { return false; }
        }
    });

    document.addEventListener('DOMContentLoaded', async function () {
        const box = document.getElementById('box-latihan-41');
        box.inert = true;
        try {
            await mulaiSinkronSubbab([sinkronLat41], 'btn-selesai-subbab41', () => {
                document.getElementById('btn-selesai-subbab41').disabled = !lat41Selesai;
            });
        } finally {
            box.inert = false;
        }
    });

    function mulaiDrag41(ev) {
        if (lat41Selesai || ev.currentTarget.dataset.terkunci === 'true') return;
        const id = ev.currentTarget.dataset.id;
        ev.dataTransfer.setData('text/plain', id);
    }

    function izinkanDrop41(ev) {
        if (lat41Selesai) return;
        ev.preventDefault();
        if (ev.currentTarget.classList.contains('zona-drop-eselon')) {
            ev.currentTarget.classList.add('drag-over');
        }
    }

    function keluarDrag41(ev) {
        ev.currentTarget.classList.remove('drag-over');
    }

    function pilihKartu41(ev, id) {
        ev.stopPropagation();
        if (lat41Selesai) return;
        const kartu = document.getElementById('item-matriks-' + id);
        if (!kartu || kartu.dataset.terkunci === 'true') return;

        document.querySelectorAll('.kartu-matriks-drag').forEach(el => el.classList.remove('sedang-dipilih'));
        if (kartuTerpilih41 === id) {
            kartuTerpilih41 = null;
            return;
        }
        kartuTerpilih41 = id;
        kartu.classList.add('sedang-dipilih');
    }

    function klikZonaKategori41(kategori) {
        if (lat41Selesai || !kartuTerpilih41) return;
        pindahkanKartuKeZona41(kartuTerpilih41, kategori);
        kartuTerpilih41 = null;
        document.querySelectorAll('.kartu-matriks-drag').forEach(el => el.classList.remove('sedang-dipilih'));
    }

    function klikZonaAsal41(ev) {
        if (lat41Selesai || !kartuTerpilih41) return;
        if (ev.target.closest('.kartu-matriks-drag')) return;
        kembalikanKartuKeAsal41(kartuTerpilih41);
        kartuTerpilih41 = null;
        document.querySelectorAll('.kartu-matriks-drag').forEach(el => el.classList.remove('sedang-dipilih'));
    }

    function jatuhkanKeKategori41(ev, kategori) {
        if (lat41Selesai) return;
        ev.preventDefault();
        ev.currentTarget.classList.remove('drag-over');
        const id = ev.dataTransfer.getData('text/plain');
        if (id) {
            pindahkanKartuKeZona41(id, kategori);
        }
    }

    function jatuhkanKeAsal41(ev) {
        if (lat41Selesai) return;
        ev.preventDefault();
        const id = ev.dataTransfer.getData('text/plain');
        if (id) {
            kembalikanKartuKeAsal41(id);
        }
    }

    function kembalikanKartuKeAsal41(id) {
        const kartu = document.getElementById('item-matriks-' + id);
        if (!kartu || kartu.dataset.terkunci === 'true') return;
        kartu.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'sedang-dipilih');
        delete kartu.dataset.penempatan;
        document.getElementById('daftar-matriks-asal').appendChild(kartu);
        perbaruiPetunjukZona41();
        sinkronLat41.catat();
    }

    function pindahkanKartuKeZona41(id, kategori) {
        const kartu = document.getElementById('item-matriks-' + id);
        const zona = document.getElementById('zona-' + kategori);
        if (!kartu || !zona || kartu.dataset.terkunci === 'true') return;

        kartu.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'sedang-dipilih');
        kartu.dataset.penempatan = kategori;
        zona.appendChild(kartu);
        perbaruiPetunjukZona41();
        sinkronLat41.catat();
    }

    function perbaruiPetunjukZona41() {
        ['tereduksi', 'bukan'].forEach(kat => {
            const zona = document.getElementById('zona-' + kat);
            const hint = zona.querySelector('.petunjuk-zona');
            const adaKartu = zona.querySelectorAll('.kartu-matriks-drag').length > 0;
            if (hint) {
                hint.classList.toggle('d-none', adaKartu);
            }
        });
    }

    function cekLatihan41() {
        if (lat41Selesai) return;

        const semuaKartu = document.querySelectorAll('.kartu-matriks-drag');
        const fb = document.getElementById('fb-lat-41');
        if (Array.from(semuaKartu).some(kartu => !kartu.dataset.penempatan)) {
            tampilkanPesanIsian('fb-lat-41', 'Tempatkan seluruh matriks sebelum melakukan pemeriksaan.');
            return;
        }
        let belumDitempatkan = 0;
        let semuaBenar = true;

        semuaKartu.forEach(kartu => {
            kartu.classList.remove('border-success', 'border-danger', 'bg-success-subtle', 'bg-danger-subtle', 'sedang-dipilih');
            const penempatan = kartu.dataset.penempatan || '';
            if (!penempatan) {
                belumDitempatkan++;
                semuaBenar = false;
                return;
            }
            if (penempatan === kartu.dataset.kategori) {
                kartu.classList.add('border-success', 'bg-success-subtle');
                kartu.dataset.terkunci = 'true';
                kartu.draggable = false;
                kartu.style.cursor = 'default';
            } else {
                kartu.classList.add('border-danger', 'bg-danger-subtle');
                semuaBenar = false;
            }
        });

        kartuTerpilih41 = null;

        if (belumDitempatkan > 0) {
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = `<i class="bi bi-exclamation-circle-fill me-1"></i>Masih ada ${belumDitempatkan} matriks yang belum ditempatkan ke dalam kotak kategori.`;
            return;
        }

        if (semuaBenar) {
            lat41Selesai = true;
            try { localStorage.setItem(keyLat41, JSON.stringify({ selesai: true, jawaban: bacaLatihan41() })); } catch (e) {}
            kunciTampilanLatihan41();
        } else {
            document.getElementById('btn-ulang-lat-41').classList.remove('d-none');
            fb.className = 'small fw-semibold ms-2 text-danger';
            fb.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>Masih ada pengelompokan matriks yang keliru (ditandai merah). Tekan <strong>Ulang</strong> untuk memperbaiki.';
        }
        sinkronLat41.catat(true);
    }

    function ulangLatihan41() {
        if (lat41Selesai) return;
        const asal = document.getElementById('daftar-matriks-asal');
        document.querySelectorAll('.kartu-matriks-drag').forEach(kartu => {
            if (kartu.dataset.terkunci !== 'true') {
                kartu.classList.remove('border-danger', 'bg-danger-subtle', 'sedang-dipilih');
                delete kartu.dataset.penempatan;
                asal.appendChild(kartu);
            }
        });
        perbaruiPetunjukZona41();
        document.getElementById('btn-ulang-lat-41').classList.add('d-none');
        document.getElementById('fb-lat-41').innerHTML = '';
        sinkronLat41.catat();
    }

    function kunciTampilanLatihan41() {
        ['A', 'B', 'C', 'D', 'E'].forEach(id => {
            const kartu = document.getElementById('item-matriks-' + id);
            if (kartu) {
                const targetZona = document.getElementById('zona-' + kartu.dataset.kategori);
                kartu.draggable = false;
                kartu.dataset.terkunci = 'true';
                kartu.style.cursor = 'default';
                kartu.classList.remove('border-danger', 'bg-danger-subtle', 'sedang-dipilih');
                kartu.classList.add('border-success', 'bg-success-subtle');
                targetZona.appendChild(kartu);
            }
        });
        perbaruiPetunjukZona41();

        document.getElementById('btn-cek-lat-41').classList.add('d-none');
        document.getElementById('btn-ulang-lat-41').classList.add('d-none');
        document.getElementById('badge-lat-41').classList.remove('d-none');

        const fb = document.getElementById('fb-lat-41');
        fb.className = 'small fw-semibold text-success';
        fb.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Latihan selesai! Matriks A, C, dan E merupakan bentuk eselon baris tereduksi, sedangkan B dan D bukan bentuk eselon baris tereduksi.';

        const btnLanjut = document.getElementById('btn-selesai-subbab41');
        if (btnLanjut) {
            btnLanjut.disabled = false;
            btnLanjut.className = 'btn btn-success rounded-3 fw-semibold px-4';
            btnLanjut.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut';
        }
    }

</script>
@endpush