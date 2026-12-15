{{-- Gaya mobile untuk materi Bab 1; tidak mengubah layout desktop. --}}
@push('styles')
<style>
    @media (max-width: 767.98px) {
        #area-utama-materi {
            scroll-margin-top: 62px;
        }
        #area-utama-materi .kartu-materi > .p-4,
        #area-utama-materi .kartu-materi .p-4 {
            padding: 1rem !important;
        }
        #area-utama-materi .kartu-materi .header-materi > *,
        #area-utama-materi .segmen-materi,
        #area-utama-materi .segmen-materi .row > *,
        #area-utama-materi .box-aktivitas-modul {
            min-width: 0;
        }
        #area-utama-materi .header-aktivitas-modul {
            padding: .75rem 1rem;
        }
        #area-utama-materi .kartu-materi .badge {
            max-width: 100%;
            white-space: normal;
            overflow-wrap: anywhere;
            line-height: 1.35;
        }
        #area-utama-materi .kartu-materi .btn {
            max-width: 100%;
            min-height: 44px;
            white-space: normal;
            overflow-wrap: anywhere;
        }
        #area-utama-materi .kartu-materi .form-control,
        #area-utama-materi .kartu-materi .form-select {
            max-width: 100%;
            min-height: 44px;
            font-size: 1rem;
        }
        #area-utama-materi .kartu-materi .form-select {
            min-width: 0 !important;
        }
        #area-utama-materi .kartu-materi .form-check-input {
            flex-shrink: 0;
            width: 1.25em;
            height: 1.25em;
        }
        #area-utama-materi .kartu-materi .form-check-label {
            overflow-wrap: anywhere;
        }
        #area-utama-materi .kartu-materi .kotak-notasi,
        #area-utama-materi .kartu-materi .kotak-matriks {
            padding: .75rem;
            min-width: 0;
            max-width: 100%;
            overflow-x: auto;
        }
        #area-utama-materi .kartu-materi mjx-container[display="true"] {
            display: block;
            max-width: 100%;
            overflow-x: auto;
            overflow-y: hidden;
            text-align: left !important;
            padding-block: .2rem;
        }
        #area-utama-materi .kartu-materi .kotak-matriks mjx-container[display="true"] {
            width: max-content;
            min-width: 100%;
            max-width: none;
            text-align: center !important;
        }
        #area-utama-materi .kartu-materi .pagination-obe {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: .35rem;
            width: 100%;
        }
        #area-utama-materi .kartu-materi .pagination-obe .page-link {
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            margin: 0;
            padding: .4rem .65rem;
            font-size: .875rem;
        }
        #area-utama-materi .kartu-materi #area-tombol-selesai,
        #area-utama-materi .kartu-materi #area-tombol-selesai .btn {
            width: 100%;
        }
        #area-utama-materi .kartu-materi [id^="feedback-"] {
            max-width: 100%;
            overflow-wrap: anywhere;
        }
        #area-utama-materi .kartu-materi [id^="feedback-"].ms-2 {
            flex-basis: 100%;
            margin-left: 0 !important;
        }
        #area-utama-materi .kartu-materi > .bg-light.border-top {
            padding-inline: 1rem !important;
        }
    }
</style>
@endpush
