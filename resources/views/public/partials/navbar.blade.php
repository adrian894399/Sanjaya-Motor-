@php
    $navItems = [
        ['label' => 'Beranda', 'route' => 'public.home', 'active' => request()->routeIs('public.home')],
        ['label' => 'Katalog Motor', 'route' => 'public.catalog', 'active' => request()->routeIs('public.catalog', 'public.motorcycle.*')],
        ['label' => 'Jual Motor', 'route' => 'public.sell.index', 'active' => request()->routeIs('public.sell.*')],
        ['label' => 'Tukar Tambah', 'route' => 'public.trade-in.index', 'active' => request()->routeIs('public.trade-in.*')],
        ['label' => 'Info Kredit', 'route' => 'public.credit.index', 'active' => request()->routeIs('public.credit.*')],
    ];
@endphp

<header class="sticky top-0 z-40 shadow-xs">
    {{-- Deep Navy Top Utility Strip (Figma Spec) --}}
    <div class="bg-navy text-blue-100 text-[11px] sm:text-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-8 flex items-center justify-between gap-4">
            <p class="truncate">
                Hotline Showroom: <strong class="text-white">{{ $showroomSettings['phone_display'] ?? '(022) 420-8128' }}</strong>
                <span class="hidden md:inline"> | {{ $showroomSettings['opening_hours'] ?? 'Buka Setiap Hari 08.30 – 17.30 WIB' }}</span>
            </p>
            <p class="hidden sm:flex items-center gap-1.5 font-semibold text-white shrink-0">
                <span class="w-1.5 h-1.5 rounded-full bg-gold"></span>
                <span>Unit Bergaransi & Dokumen Resmi</span>
            </p>
        </div>
    </div>

    {{-- Main Navigation Bar --}}
    <div class="bg-surface/95 backdrop-blur border-b border-line">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between gap-4 h-16">
                <a href="{{ route('public.home') }}" class="flex items-center gap-2.5 shrink-0 group">
                    <div class="w-10 h-10 rounded-[10px] bg-navy-light border border-line flex items-center justify-center p-1.5 shrink-0">
                        <img src="{{ asset('images/sanjaya-logo.png') }}" alt="Logo Sanjaya Motor" class="w-full h-full object-contain">
                    </div>
                    <div class="leading-tight">
                        <span class="block text-sm sm:text-base font-extrabold tracking-tight text-navy group-hover:text-cta transition">SANJAYA MOTOR</span>
                        <span class="hidden sm:block text-[11px] font-medium text-muted">Pusat Motor Bekas • Otista Bandung</span>
                    </div>
                </a>

                <form action="{{ route('public.catalog') }}" method="GET" class="hidden md:flex flex-1 max-w-sm">
                    <div class="relative w-full">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari merek, tipe, atau tahun motor..."
                            class="w-full h-10 pl-9 pr-3 text-sm bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy focus:bg-surface transition"
                        >
                        <button type="submit" aria-label="Cari unit motor" class="absolute left-3 top-1/2 -translate-y-1/2 text-muted hover:text-navy">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                        </button>
                    </div>
                </form>

                <nav class="hidden lg:flex items-center gap-1" aria-label="Navigasi Utama">
                    @foreach ($navItems as $item)
                        <a
                            href="{{ route($item['route']) }}"
                            class="px-3 py-2 rounded-[8px] text-sm font-semibold transition {{ $item['active'] ? 'bg-navy-light text-navy font-bold' : 'text-ink hover:text-navy hover:bg-canvas' }}"
                        >
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        data-open-wa-modal
                        data-wa-context="Halo Admin Sanjaya Motor Bandung, saya ingin menanyakan stok motor bekas yang ready hari ini."
                        class="hidden sm:inline-flex items-center gap-2 px-3.5 py-2 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer"
                    >
                        <span class="w-2 h-2 rounded-full bg-white animate-pulse"></span>
                        <span>Chat WA</span>
                    </button>

                    <button
                        type="button"
                        id="mobile-menu-toggle"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-[8px] border border-line text-ink hover:bg-canvas"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div id="mobile-menu-panel" class="hidden lg:hidden border-b border-line bg-surface px-4 py-4 space-y-3">
        <form action="{{ route('public.catalog') }}" method="GET">
            <input
                type="search"
                name="search"
                value="{{ request('search') }}"
                placeholder="Cari merek, model, atau plat..."
                class="w-full h-10 px-3.5 text-sm bg-canvas border border-line rounded-[8px]"
            >
        </form>

        <div class="grid grid-cols-1 gap-1">
            @foreach ($navItems as $item)
                <a
                    href="{{ route($item['route']) }}"
                    class="px-3 py-2.5 rounded-[8px] text-sm font-semibold {{ $item['active'] ? 'bg-navy text-white' : 'text-ink hover:bg-canvas' }}"
                >
                    {{ $item['label'] }}
                </a>
            @endforeach
        </div>

        <button
            type="button"
            data-open-wa-modal
            data-wa-context="Halo Admin Sanjaya Motor Bandung, saya ingin menanyakan stok motor bekas yang ready hari ini."
            class="w-full py-2.5 px-4 rounded-[8px] bg-whatsapp text-white text-sm font-bold"
        >
            Hubungi Admin WhatsApp
        </button>
    </div>
</header>
