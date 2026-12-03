@extends('layouts.app')

@section('title', 'Katalog Motor Bekas Pilihan — SANJAYA MOTOR Bandung')

@section('content')
    {{-- Clean White Catalog Header (Figma 1:4006) --}}
    <section class="bg-surface border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <nav class="flex items-center gap-1.5 text-xs text-muted mb-3" aria-label="Breadcrumb">
                <a href="{{ route('public.home') }}" class="hover:text-navy font-medium">Beranda</a>
                <span>/</span>
                <span class="font-bold text-ink">Katalog Motor</span>
            </nav>

            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-5">
                <div class="max-w-2xl">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EFF6FF] text-navy text-[10px] font-extrabold uppercase tracking-wider">
                        <span class="w-1.5 h-1.5 rounded-full bg-navy"></span>
                        STOK TERVERIFIKASI SHOWROOM
                    </span>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-[#0F172A] tracking-tight mt-2">
                        Katalog Motor Bekas Pilihan
                    </h1>
                    <p class="text-xs sm:text-sm text-muted mt-1 leading-relaxed">
                        Temukan {{ $counts['ready'] }} unit motor siap pakai dengan garansi mesin 30 hari &amp; kelengkapan surat resmi terjamin bebas sengketa.
                    </p>
                </div>

                {{-- 3 Compact Trust Stat Pills (Figma 1:4006) --}}
                <div class="grid grid-cols-3 gap-2.5 shrink-0">
                    <div class="px-3 py-2.5 rounded-[10px] bg-canvas border border-line flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-[8px] bg-navy-light text-navy font-extrabold text-xs flex items-center justify-center shrink-0">
                            {{ $counts['ready'] }}
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-ink">{{ $counts['ready'] }} Unit</p>
                            <p class="text-[10px] text-muted">Siap Pakai</p>
                        </div>
                    </div>

                    <div class="px-3 py-2.5 rounded-[10px] bg-canvas border border-line flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-[8px] bg-cta-soft text-cta font-extrabold text-xs flex items-center justify-center shrink-0">
                            30H
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-ink">Garansi 30 Hari</p>
                            <p class="text-[10px] text-muted">Mesin &amp; Surat</p>
                        </div>
                    </div>

                    <div class="px-3 py-2.5 rounded-[10px] bg-canvas border border-line flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-[8px] bg-amber-100 text-gold-ink font-extrabold text-xs flex items-center justify-center shrink-0">
                            DP
                        </span>
                        <div class="leading-tight">
                            <p class="text-xs font-extrabold text-ink">Bisa Kredit</p>
                            <p class="text-[10px] text-muted">DP Mulai 1,5 Jt</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2-Column Main Catalog Layout: Left Filter Sidebar + Right 3-Col Grid --}}
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-7">
        <div class="lg:hidden mb-4 flex items-center justify-between gap-2">
            <button
                type="button"
                id="mobile-filter-toggle"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-[8px] bg-surface border border-line text-xs font-extrabold text-navy shadow-xs"
            >
                <span>&#9776;</span>
                <span>Filter Unit</span>
                @if (count($activeChips) > 0)
                    <span class="px-1.5 py-0.5 rounded-full bg-cta text-white text-[10px]">{{ count($activeChips) }}</span>
                @endif
            </button>
            <span class="text-xs font-semibold text-muted">{{ $motorcycles->total() }} Motor ditemukan</span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Filter Sidebar --}}
            <aside id="catalog-filter-panel" class="hidden lg:block lg:col-span-3 space-y-4">
                @include('public.partials.catalog-sidebar')
            </aside>

            {{-- Right Product Listing --}}
            <div class="lg:col-span-9 space-y-4">
                {{-- Toolbar Row: Result Count + Sort + View Mode --}}
                <div class="sm-card px-4 py-3 flex flex-wrap items-center justify-between gap-3">
                    <p class="text-xs sm:text-sm text-muted">
                        Menampilkan <strong class="text-ink">{{ $motorcycles->count() }}</strong> dari <strong class="text-ink">{{ $motorcycles->total() }}</strong> Motor Bekas
                    </p>

                    <div class="flex items-center gap-2.5">
                        <label for="catalog-sort-select" class="text-xs font-semibold text-muted">Urutkan:</label>
                        <select
                            id="catalog-sort-select"
                            class="h-9 px-3 text-xs font-bold text-ink bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                        >
                            <option value="latest" @selected($filters['sort'] === 'latest')>Terbaru Ditambahkan</option>
                            <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Harga Terendah</option>
                            <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Harga Tertinggi</option>
                            <option value="mileage_asc" @selected($filters['sort'] === 'mileage_asc')>KM Terendah</option>
                            <option value="year_desc" @selected($filters['sort'] === 'year_desc')>Tahun Terbaru</option>
                        </select>

                        <div class="hidden sm:inline-flex items-center p-0.5 rounded-[8px] bg-canvas border border-line">
                            <button type="button" data-view-mode="grid" aria-label="Tampilan Grid" class="w-8 h-8 rounded-[6px] bg-navy text-white text-xs font-bold flex items-center justify-center cursor-pointer">&#9638;</button>
                            <button type="button" data-view-mode="list" aria-label="Tampilan Daftar" class="w-8 h-8 rounded-[6px] text-muted hover:text-navy text-xs font-bold flex items-center justify-center cursor-pointer">&#9776;</button>
                        </div>
                    </div>
                </div>

                {{-- Active Filter Chips Row --}}
                @if (count($activeChips) > 0)
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-semibold text-muted">Filter Aktif:</span>
                        @foreach ($activeChips as $chip)
                            <a
                                href="{{ $chip['remove_url'] }}"
                                class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#EFF6FF] border border-blue-200 text-navy font-bold hover:bg-blue-100 transition"
                            >
                                <span>{{ $chip['label'] }}</span>
                                <span class="text-navy/70 font-extrabold">&times;</span>
                            </a>
                        @endforeach
                        <a href="{{ route('public.catalog') }}" class="text-xs font-extrabold text-cta hover:underline ml-1">
                            Hapus Semua
                        </a>
                    </div>
                @endif

                {{-- 3-Column Desktop / 2-Column Mobile Grid --}}
                @if ($motorcycles->isNotEmpty())
                    <div id="catalog-grid" class="grid grid-cols-2 md:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-5">
                        @foreach ($motorcycles as $motorcycle)
                            <x-catalog-motorcycle-card :motorcycle="$motorcycle" />
                        @endforeach
                    </div>

                    <div class="pt-4">
                        {{ $motorcycles->links() }}
                    </div>
                @else
                    <div class="sm-card p-10 text-center">
                        <p class="text-base font-extrabold text-ink">Belum ada unit yang cocok dengan filter tersebut</p>
                        <p class="text-sm text-muted mt-1">Ubah filter di sebelah kiri atau hubungi tim sales kami untuk dicarikan unit incaran Anda.</p>
                        <div class="mt-4 flex flex-wrap justify-center gap-3">
                            <a href="{{ route('public.catalog') }}" class="px-5 py-2.5 rounded-[8px] bg-navy text-white text-xs font-bold">
                                Reset Semua Filter
                            </a>
                            <button
                                type="button"
                                data-open-wa-modal
                                data-wa-context="Halo Admin Sanjaya Motor Bandung, saya mencari unit motor yang belum tampil di katalog."
                                class="px-5 py-2.5 rounded-[8px] bg-whatsapp text-white text-xs font-bold cursor-pointer"
                            >
                                Tanya Sales via WA
                            </button>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/catalog-filter.js') }}" defer></script>
@endpush
