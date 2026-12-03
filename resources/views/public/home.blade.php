@extends('layouts.app')

@section('title', 'SANJAYA MOTOR — Pusat Motor Bekas Terlengkap & Terpercaya Bandung')

@section('content')
    @include('public.partials.hero-slider', ['banners' => $banners])

    {{-- Brand Category Bar (Figma Spec) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        <div class="flex items-end justify-between gap-4 mb-4">
            <div>
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-cta">PILIHAN SHOWROOM</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-ink mt-0.5">Pilih Berdasarkan Merek Populer</h2>
            </div>
            <a href="{{ route('public.catalog') }}" class="text-xs sm:text-sm font-bold text-navy hover:text-cta transition shrink-0">
                Lihat Semua &rarr;
            </a>
        </div>

        <div class="flex items-center gap-2.5 overflow-x-auto no-scrollbar pb-1">
            <a
                href="{{ route('public.home') }}#katalog-motor"
                class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-[10px] text-xs sm:text-sm font-bold border transition {{ empty($filters['brand']) ? 'bg-navy text-white border-navy shadow-xs' : 'bg-surface text-ink border-line hover:border-navy' }}"
            >
                <span>Semua Merek</span>
                <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ empty($filters['brand']) ? 'bg-white/20 text-white' : 'bg-canvas text-muted' }}">{{ $stats['total_count'] }}</span>
            </a>

            @foreach ($brands as $brand)
                @php $activeBrand = ($filters['brand'] ?? '') === $brand; @endphp
                <a
                    href="{{ route('public.home', ['brand' => $brand]) }}#katalog-motor"
                    class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 rounded-[10px] text-xs sm:text-sm font-bold border transition {{ $activeBrand ? 'bg-cta text-white border-cta shadow-xs' : 'bg-surface text-ink border-line hover:border-navy' }}"
                >
                    <span>{{ $brand }}</span>
                    <span class="px-1.5 py-0.5 rounded-full text-[11px] {{ $activeBrand ? 'bg-white/25 text-white' : 'bg-navy-light text-navy' }}">{{ $brandCounts[$brand] ?? 0 }}</span>
                </a>
            @endforeach
        </div>

        {{-- 4 Style Category Cards (Figma Spec) --}}
        @php
            $styleMeta = [
                'Matic' => 'Praktis harian & irit bensin',
                'Sport' => 'Performa tinggi & berkarakter',
                'Off-Road/Trail' => 'Siap trabas & petualangan',
                'Bebek' => 'Tangguh, handal & ekonomis',
            ];
        @endphp
        <div class="mt-5 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            @foreach ($styles as $style)
                <a
                    href="{{ route('public.catalog', ['style' => $style]) }}"
                    class="sm-card p-4 sm:p-5 hover:border-navy/40 hover:shadow-sm transition group flex flex-col justify-between"
                >
                    <div>
                        <div class="w-10 h-10 rounded-[10px] bg-navy-light text-navy flex items-center justify-center font-extrabold text-sm">
                            {{ strtoupper(substr($style, 0, 2)) }}
                        </div>
                        <h3 class="text-sm sm:text-base font-extrabold text-ink mt-3 group-hover:text-navy transition">{{ $style }}</h3>
                        <p class="text-xs text-muted mt-0.5">{{ $styleMeta[$style] ?? 'Pilihan unit siap pakai' }}</p>
                    </div>
                    <div class="mt-4 flex items-center justify-between text-xs font-extrabold text-cta">
                        <span>{{ $styleCounts[$style] ?? 0 }} Unit Siap Pakai</span>
                        <span class="text-ink group-hover:translate-x-1 transition">&rarr;</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Catalog Section --}}
    <section id="katalog-motor" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10">
        @include('public.partials.catalog-filters', [
            'actionUrl' => route('public.home') . '#katalog-motor',
            'filters' => $filters,
            'brands' => $brands,
            'styles' => $styles,
            'years' => $years,
        ])

        @if ($motorcycles->isNotEmpty())
            <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                @foreach ($motorcycles as $motorcycle)
                    <x-motorcycle-card :motorcycle="$motorcycle" />
                @endforeach
            </div>

            <div class="mt-8">
                {{ $motorcycles->links() }}
            </div>
        @else
            <div class="mt-6 sm-card p-10 text-center">
                <p class="text-base font-bold text-ink">Unit tidak ditemukan sesuai filter Anda</p>
                <a href="{{ route('public.home') }}#katalog-motor" class="inline-block mt-4 px-5 py-2.5 rounded-[8px] bg-navy text-white text-sm font-bold">
                    Tampilkan Semua Unit
                </a>
            </div>
        @endif
    </section>

    {{-- Trust Banner Strip (Figma Spec) --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-12">
        <div class="sm-card p-6 sm:p-8 grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-[10px] bg-cta-soft text-cta font-extrabold flex items-center justify-center shrink-0">30H</div>
                <div>
                    <h3 class="text-sm font-extrabold text-ink">Garansi Mesin 30 Hari</h3>
                    <p class="text-xs text-muted mt-1 leading-relaxed">Jaminan keamanan mesin & transmisi internal sejak serah terima unit di showroom.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-[10px] bg-navy-light text-navy font-extrabold flex items-center justify-center shrink-0">&#10003;</div>
                <div>
                    <h3 class="text-sm font-extrabold text-ink">Dokumen 100% Asli</h3>
                    <p class="text-xs text-muted mt-1 leading-relaxed">Semua unit dilengkapi BPKB, STNK, dan Faktur terverifikasi bebas blokir Samsat.</p>
                </div>
            </div>
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-[10px] bg-emerald-50 text-ready font-extrabold flex items-center justify-center shrink-0">&#8644;</div>
                <div>
                    <h3 class="text-sm font-extrabold text-ink">Tukar Tambah Adil</h3>
                    <p class="text-xs text-muted mt-1 leading-relaxed">Bawa motor lama Anda, tim appraisal kami menilai transparan dengan harga pasar terbaik.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
