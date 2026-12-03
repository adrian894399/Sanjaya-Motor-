@php
    $pricePresets = [
        'under_15' => '< 15 Juta',
        '15_25' => '15 – 25 Juta',
        '25_35' => '25 – 35 Juta',
        'over_35' => '> 35 Juta',
    ];
    $yearOptions = [
        '2024' => '2024',
        '2023' => '2023',
        '2022' => '2022',
        '2021' => '2021',
        'older' => '2020 & sebelumnya',
    ];
    $mileageOptions = [
        'all' => 'Semua Kilometer',
        'under_10k' => '< 10.000 km (Sangat Rendah)',
        '10k_25k' => '10.000 – 25.000 km',
        'over_25k' => '> 25.000 km',
    ];
@endphp

<form id="catalog-filter-form" action="{{ route('public.catalog') }}" method="GET" class="sm-card p-4 sm:p-5 space-y-5">
    <input type="hidden" name="sort" id="sidebar-sort-input" value="{{ $filters['sort'] }}">
    <input type="hidden" name="status" id="sidebar-status-input" value="{{ $filters['status'] }}">
    <input type="hidden" name="style" id="sidebar-style-input" value="{{ $filters['style'] }}">
    <input type="hidden" name="price_range" id="sidebar-price-input" value="{{ $filters['price_range'] }}">

    {{-- Header --}}
    <div class="flex items-center justify-between pb-3 border-b border-line">
        <div class="flex items-center gap-2">
            <span class="text-navy font-extrabold text-sm">&#9881;</span>
            <h2 class="text-sm font-extrabold text-ink">Filter Unit</h2>
        </div>
        <a href="{{ route('public.catalog') }}" class="text-[11px] font-bold text-cta hover:underline">Reset Semua</a>
    </div>

    {{-- Pencarian Cepat --}}
    <div>
        <label for="sidebar-search" class="block text-xs font-bold text-ink mb-1.5">Pencarian Cepat</label>
        <div class="relative">
            <input
                id="sidebar-search"
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Misal: Vario, NMAX, KLX..."
                class="w-full h-9 pl-8 pr-3 text-xs bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
            >
            <svg class="w-3.5 h-3.5 text-muted absolute left-2.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </div>
    </div>

    {{-- Status Ketersediaan --}}
    <div>
        <p class="text-xs font-bold text-ink mb-2">Status Ketersediaan</p>
        <div class="grid grid-cols-3 gap-1 p-1 rounded-[8px] bg-canvas border border-line text-[11px]">
            <button type="button" data-status-btn="all" class="py-1.5 px-1 rounded-[6px] font-bold transition cursor-pointer {{ $filters['status'] === 'all' ? 'bg-surface text-navy shadow-xs' : 'text-muted hover:text-ink' }}">
                Semua
            </button>
            <button type="button" data-status-btn="ready" class="py-1.5 px-1 rounded-[6px] font-bold transition cursor-pointer {{ $filters['status'] === 'ready' ? 'bg-navy text-white shadow-xs' : 'text-muted hover:text-ink' }}">
                Ready ({{ $counts['ready'] }})
            </button>
            <button type="button" data-status-btn="sold" class="py-1.5 px-1 rounded-[6px] font-bold transition cursor-pointer {{ $filters['status'] === 'sold' ? 'bg-sold text-white shadow-xs' : 'text-muted hover:text-ink' }}">
                Terjual ({{ $counts['sold'] }})
            </button>
        </div>
    </div>

    {{-- Merek Motor (Multi-Select Checkboxes) --}}
    <div class="pt-3 border-t border-line/70">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-bold text-ink">Merek Motor</p>
            <span class="text-[11px] font-semibold text-muted">{{ count($filters['brands']) }} Terpilih</span>
        </div>
        <div class="space-y-2">
            @foreach ($brands as $brand)
                <label class="flex items-center justify-between gap-2 text-xs cursor-pointer group">
                    <span class="inline-flex items-center gap-2">
                        <input
                            type="checkbox"
                            name="brands[]"
                            value="{{ $brand }}"
                            @checked(in_array($brand, $filters['brands'], true))
                            data-auto-submit
                            class="w-4 h-4 rounded accent-[#1E3A8A]"
                        >
                        <span class="font-semibold text-ink group-hover:text-navy">{{ $brand }}</span>
                    </span>
                    <span class="px-1.5 py-0.5 rounded bg-canvas text-[10px] font-bold text-muted">{{ $brandCounts[$brand] ?? 0 }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Kategori & Tipe --}}
    <div class="pt-3 border-t border-line/70">
        <p class="text-xs font-bold text-ink mb-2">Kategori &amp; Tipe</p>
        <div class="flex flex-wrap gap-1.5">
            @foreach ($styles as $style)
                @php $activeStyle = $filters['style'] === $style; @endphp
                <button
                    type="button"
                    data-style-btn="{{ $activeStyle ? '' : $style }}"
                    class="px-2.5 py-1.5 rounded-[8px] text-[11px] font-bold border transition cursor-pointer {{ $activeStyle ? 'bg-navy text-white border-navy' : 'bg-canvas text-ink border-line hover:border-navy' }}"
                >
                    {{ $style }} ({{ $styleCounts[$style] ?? 0 }})
                </button>
            @endforeach
        </div>
    </div>

    {{-- Rentang Harga --}}
    <div class="pt-3 border-t border-line/70">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs font-bold text-ink">Rentang Harga</p>
            <span class="text-[11px] font-extrabold text-cta">10 – 50 Jt</span>
        </div>
        <div class="grid grid-cols-2 gap-1.5">
            @foreach ($pricePresets as $pKey => $pLabel)
                @php $activePrice = $filters['price_range'] === $pKey; @endphp
                <button
                    type="button"
                    data-price-btn="{{ $activePrice ? '' : $pKey }}"
                    class="py-1.5 px-2 rounded-[6px] text-[11px] font-bold border transition cursor-pointer {{ $activePrice ? 'bg-navy text-white border-navy' : 'bg-canvas text-ink border-line hover:border-navy' }}"
                >
                    {{ $pLabel }}
                </button>
            @endforeach
        </div>
    </div>

    {{-- Tahun Pembuatan --}}
    <div class="pt-3 border-t border-line/70">
        <p class="text-xs font-bold text-ink mb-2">Tahun Pembuatan</p>
        <div class="flex flex-wrap gap-x-3 gap-y-2">
            @foreach ($yearOptions as $yKey => $yLabel)
                <label class="inline-flex items-center gap-1.5 text-xs cursor-pointer">
                    <input
                        type="checkbox"
                        name="years[]"
                        value="{{ $yKey }}"
                        @checked(in_array((string) $yKey, array_map('strval', $filters['years']), true))
                        data-auto-submit
                        class="w-3.5 h-3.5 rounded accent-[#1E3A8A]"
                    >
                    <span class="font-semibold text-ink">{{ $yLabel }}</span>
                </label>
            @endforeach
        </div>
    </div>

    {{-- Jarak Tempuh (Kilometer) --}}
    <div class="pt-3 border-t border-line/70">
        <p class="text-xs font-bold text-ink mb-2">Jarak Tempuh (Kilometer)</p>
        <div class="space-y-2">
            @foreach ($mileageOptions as $kmKey => $kmLabel)
                <label class="flex items-center gap-2 text-xs cursor-pointer">
                    <input
                        type="radio"
                        name="mileage_range"
                        value="{{ $kmKey }}"
                        @checked(($filters['mileage_range'] ?: 'all') === $kmKey)
                        data-auto-submit
                        class="accent-[#1E3A8A]"
                    >
                    <span class="font-medium text-ink">{{ $kmLabel }}</span>
                </label>
            @endforeach
        </div>
    </div>

    <button type="submit" class="w-full py-2 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs font-bold transition cursor-pointer">
        Terapkan Filter
    </button>
</form>

{{-- Jaminan Buyback 30 Hari Card (Figma 1:4006 Bottom Left) --}}
<div class="rounded-[12px] bg-gradient-to-br from-[#1E3A8A] via-[#172554] to-[#0F172A] p-5 text-white shadow-sm space-y-2.5">
    <div class="w-9 h-9 rounded-[8px] bg-white/15 border border-white/20 flex items-center justify-center text-gold font-extrabold text-sm">
        &#10003;
    </div>
    <h3 class="text-sm font-extrabold">Jaminan Buyback 30 Hari</h3>
    <p class="text-xs text-blue-100/90 leading-relaxed">
        Jika mesin terbukti pernah turun mesin atau dokumen bermasalah, uang kembali 100% tanpa potongan.
    </p>
    <button
        type="button"
        data-open-wa-modal
        data-wa-context="Halo Admin Sanjaya Motor Bandung, saya ingin tahu detail syarat Jaminan Buyback & Garansi Mesin 30 Hari."
        class="inline-flex items-center gap-1 text-xs font-extrabold text-gold hover:underline pt-1 cursor-pointer"
    >
        Pelajari Syarat Garansi &rarr;
    </button>
</div>
