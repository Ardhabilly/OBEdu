@extends('layouts.pembelajaran')

@section('judul_halaman', $subbab->judul)

@section('sidebar_kurikulum')
    @include('pembelajaran.partials.sidebar')
@endsection

@section('konten')
    <style>
        .box-rangkuman-modul {
            border: 2px solid #f59e0b;
            border-radius: 16px;
            background-color: #ffffff;
            overflow: hidden;
        }
        .header-rangkuman-modul {
            background: linear-gradient(135deg, #fbbf24 0%, #f59e0b 100%);
            color: #1e293b;
            padding: 12px 20px;
            font-weight: 700;
        }
        .kartu-poin-rangkuman {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-left: 4px solid #2563eb;
            border-radius: 12px;
            padding: 16px 20px;
        }
        .kartu-poin-rangkuman.aksen-kuning {
            border-left-color: #f59e0b;
        }
        .kartu-poin-rangkuman.aksen-hijau {
            border-left-color: #16a34a;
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
                Halaman 1 dari 1
            </span>
        </div>

        <div class="p-4 p-md-5">
            <div class="segmen-materi" data-halaman="1">
                <div class="box-rangkuman-modul">
                    <div class="header-rangkuman-modul d-flex align-items-center justify-content-between">
                        <span><i class="bi bi-journal-bookmark-fill me-2"></i>RANGKUMAN BAB {{ $subbab->bab->nomor_bab }} — {{ strtoupper($subbab->bab->judul_bab) }}</span>
                    </div>

                    <div class="p-4" style="line-height: 1.85;">
                        <p class="mb-4" style="text-align: justify;">
                            <strong>Metode Eliminasi Gauss-Jordan:</strong> Metode penyelesaian <strong>Sistem Persamaan Linear</strong> yang merupakan pengembangan dari <strong>Metode Eliminasi Gauss</strong>, dengan melanjutkan reduksi <strong>matriks yang diperbesar</strong> hingga mencapai <strong>bentuk eselon baris tereduksi</strong> sehingga solusi diperoleh secara langsung tanpa tahap <strong>substitusi balik</strong>.
                        </p>

                        <div class="d-flex flex-column gap-3">
                            <div class="kartu-poin-rangkuman">
                                <p class="mb-0" style="text-align: justify;">
                                    <strong>4.1 Bentuk Eselon Baris Tereduksi:</strong> Suatu matriks berada dalam <strong>bentuk eselon baris tereduksi</strong> apabila memenuhi seluruh syarat <strong>bentuk eselon baris</strong> serta setiap kolom yang memuat <em>angka \(1\) utama</em> memiliki elemen bernilai \(0\) di atas maupun di bawahnya. Hasil bentuk eselon baris tereduksi dari suatu matriks bersifat unik.
                                </p>
                            </div>

                            <div class="kartu-poin-rangkuman aksen-kuning">
                                <p class="mb-0" style="text-align: justify;">
                                    <strong>4.2 Penerapan Operasi Baris Elementer:</strong> Pengubahan <strong>matriks yang diperbesar</strong> dari <strong>bentuk eselon baris</strong> menuju <strong>bentuk eselon baris tereduksi</strong> dilakukan dengan bergerak ke atas mulai dari baris taknol terakhir (dari kolom paling kanan menuju ke kiri atas) untuk mengenolkan seluruh elemen di atas setiap <em>angka \(1\) utama</em>.
                                </p>
                            </div>

                            <div class="kartu-poin-rangkuman aksen-hijau">
                                <p class="mb-0" style="text-align: justify;">
                                    <strong>4.3 Tahap Penentuan Solusi Langsung:</strong> Setelah matriks mencapai <strong>bentuk eselon baris tereduksi</strong>, setiap baris matriks dinyatakan kembali ke dalam persamaan linear sehingga nilai setiap variabel solusi <strong>Sistem Persamaan Linear</strong> langsung terbaca.
                                </p>
                            </div>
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
                    <button type="submit" class="btn btn-success rounded-3 fw-semibold px-4">
                        <i class="bi bi-check-circle-fill me-1"></i>Tandai Selesai & Lanjut ke Kuis Bab 4
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection