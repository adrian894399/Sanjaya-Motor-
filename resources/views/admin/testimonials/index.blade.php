@extends('layouts.admin')

@section('title', 'Rating & Ulasan Pembeli — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-navy">MANAJEMEN TESTIMONI BERANDA</p>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight mt-0.5">Rating &amp; Ulasan Pembeli</h1>
            <p class="text-sm text-muted">Tambah, ubah, atur urutan, atau sembunyikan ulasan pelanggan yang tampil di beranda showroom</p>
        </div>
        <a
            href="{{ route('public.home') }}#ulasan-pembeli"
            target="_blank"
            rel="noopener"
            class="px-4 py-2.5 rounded-[8px] bg-white border border-line text-navy hover:bg-canvas text-xs sm:text-sm font-bold shadow-xs transition w-fit"
        >
            Lihat Ulasan di Web Pembeli &rarr;
        </a>
    </div>

    @include('admin.testimonials.partials.manager', [
        'testimonials' => $testimonials,
        'showDedicatedLink' => false,
    ])

    @include('admin.testimonials.partials.modals')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-testimonials.js') }}" defer></script>
@endpush
