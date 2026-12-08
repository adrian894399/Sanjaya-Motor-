@extends('layouts.app')

@section('title', 'SANJAYA MOTOR — Pusat Motor Bekas Terlengkap & Terpercaya Bandung')

@section('content')
    {{-- 1. Hero Showcase Banner --}}
    @include('public.partials.hero-slider', ['banners' => $banners, 'readyCount' => $stats['ready_count']])

    {{-- 2. Featured Ready Units (Curated 4 Units — NO full catalog or filter bar) --}}
    <section id="unit-pilihan" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-6">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-cta">STOK PILIHAN TERBARU</p>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-ink mt-1">Unit Ready Pilihan Minggu Ini</h2>
            </div>
            <a href="{{ route('public.catalog') }}" class="text-sm font-extrabold text-navy hover:text-cta transition shrink-0">
                Lihat Semua Katalog &rarr;
            </a>
        </div>

        @if ($featuredMotorcycles->isNotEmpty())
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach ($featuredMotorcycles as $motorcycle)
                    <x-catalog-motorcycle-card :motorcycle="$motorcycle" :show-installment="false" />
                @endforeach
            </div>

            <div class="mt-8 flex justify-center">
                <a
                    href="{{ route('public.catalog') }}"
                    class="inline-flex items-center justify-center px-6 py-3 rounded-[10px] bg-surface border border-line hover:border-navy hover:bg-navy-light text-navy text-sm font-extrabold shadow-xs transition"
                >
                    Lihat Semua Stok di Katalog Motor &rarr;
                </a>
            </div>
        @else
            <div class="sm-card p-10 text-center">
                <p class="text-base font-bold text-ink">Stok unit terbaru sedang diperbarui</p>
                <a href="{{ route('public.catalog') }}" class="inline-block mt-4 px-5 py-2.5 rounded-[8px] bg-navy text-white text-sm font-bold">
                    Buka Katalog Motor
                </a>
            </div>
        @endif
    </section>

    {{-- 3 & 4. Why Buy Trust Strip + Jual & Tukar Tambah Promo Banner --}}
    @include('public.partials.home-trust-promo')

    {{-- 5 & 6. Customer Testimonials + Interactive Google Maps Showroom Location --}}
    @include('public.partials.home-testimonials-map')
@endsection
