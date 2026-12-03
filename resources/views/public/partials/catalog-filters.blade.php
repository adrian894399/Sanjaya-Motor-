@props(['actionUrl', 'filters', 'brands', 'styles', 'years'])

<div class="space-y-4">
    {{-- Horizontal Scroll Quick Pills (Mobile-friendly) --}}
    <div class="flex items-center gap-2 overflow-x-auto no-scrollbar pb-1">
        <a
            href="{{ $actionUrl }}"
            class="shrink-0 px-3.5 py-2 rounded-full text-xs sm:text-sm font-bold border transition {{ empty($filters['brand']) && empty($filters['style']) ? 'bg-navy text-white border-navy' : 'bg-surface text-ink border-line hover:border-navy' }}"
        >
            Semua Unit
        </a>
        @foreach ($brands as $brand)
            <a
                href="{{ $actionUrl . '?' . http_build_query(array_filter(array_merge($filters, ['brand' => $filters['brand'] === $brand ? '' : $brand]))) }}"
                class="shrink-0 px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition {{ ($filters['brand'] ?? '') === $brand ? 'bg-cta text-white border-cta' : 'bg-surface text-ink border-line hover:border-navy' }}"
            >
                {{ $brand }}
            </a>
        @endforeach
        <span class="shrink-0 w-px h-5 bg-line mx-1"></span>
        @foreach ($styles as $style)
            <a
                href="{{ $actionUrl . '?' . http_build_query(array_filter(array_merge($filters, ['style' => $filters['style'] === $style ? '' : $style]))) }}"
                class="shrink-0 px-3.5 py-2 rounded-full text-xs sm:text-sm font-semibold border transition {{ ($filters['style'] ?? '') === $style ? 'bg-navy text-white border-navy' : 'bg-surface text-muted border-line hover:border-navy hover:text-ink' }}"
            >
                {{ $style }}
            </a>
        @endforeach
    </div>

    {{-- Full Filter Bar --}}
    <form action="{{ $actionUrl }}" method="GET" class="sm-card p-4">
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-7 gap-3">
            <div class="col-span-2 sm:col-span-3 lg:col-span-2">
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Kata Kunci</label>
                <input
                    type="text"
                    name="search"
                    value="{{ $filters['search'] ?? '' }}"
                    placeholder="Contoh: Vario, NMAX, Vespa..."
                    class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                >
            </div>

            <div>
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Merek</label>
                <select name="brand" class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                    <option value="">Semua Merek</option>
                    @foreach ($brands as $brand)
                        <option value="{{ $brand }}" @selected(($filters['brand'] ?? '') === $brand)>{{ $brand }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Style</label>
                <select name="style" class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                    <option value="">Semua Style</option>
                    @foreach ($styles as $style)
                        <option value="{{ $style }}" @selected(($filters['style'] ?? '') === $style)>{{ $style }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Tahun</label>
                <select name="year" class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                    <option value="">Semua Tahun</option>
                    @foreach ($years as $year)
                        <option value="{{ $year }}" @selected((string) ($filters['year'] ?? '') === (string) $year)>{{ $year }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Status</label>
                <select name="status" class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                    <option value="ready" @selected(($filters['status'] ?? '') === 'ready')>Unit Ready</option>
                    <option value="all" @selected(($filters['status'] ?? '') === 'all')>Semua (Ready & Terjual)</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-muted uppercase mb-1">Urutkan</label>
                <select name="sort" class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                    <option value="latest" @selected(($filters['sort'] ?? 'latest') === 'latest')>Terbaru</option>
                    <option value="price_asc" @selected(($filters['sort'] ?? '') === 'price_asc')>Harga Terendah</option>
                    <option value="price_desc" @selected(($filters['sort'] ?? '') === 'price_desc')>Harga Tertinggi</option>
                    <option value="mileage_asc" @selected(($filters['sort'] ?? '') === 'mileage_asc')>KM Terendah</option>
                    <option value="year_desc" @selected(($filters['sort'] ?? '') === 'year_desc')>Tahun Terbaru</option>
                </select>
            </div>
        </div>

        <div class="mt-3 pt-3 border-t border-line/70 flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-2">
                <span class="text-xs font-semibold text-muted">Rentang Harga:</span>
                <input
                    type="number"
                    name="min_price"
                    value="{{ $filters['min_price'] ?? '' }}"
                    step="500000"
                    placeholder="Min Rp"
                    class="w-32 h-9 px-2.5 text-xs bg-canvas border border-line rounded-[8px]"
                >
                <span class="text-xs text-muted">–</span>
                <input
                    type="number"
                    name="max_price"
                    value="{{ $filters['max_price'] ?? '' }}"
                    step="500000"
                    placeholder="Max Rp"
                    class="w-32 h-9 px-2.5 text-xs bg-canvas border border-line rounded-[8px]"
                >
            </div>

            <div class="flex items-center gap-2">
                <a href="{{ $actionUrl }}" class="px-3.5 py-2 rounded-[8px] border border-line text-xs font-semibold text-muted hover:text-ink hover:bg-canvas transition">
                    Reset
                </a>
                <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-bold transition cursor-pointer">
                    Terapkan Filter
                </button>
            </div>
        </div>
    </form>
</div>
