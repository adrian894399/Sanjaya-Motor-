@if ($banners->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-14" aria-label="Promo Showroom">
        <div id="hero-slider" class="relative rounded-[20px] overflow-hidden bg-gradient-to-br from-[#1E3A8A] via-[#1E3A8A] to-[#0F172A] shadow-md">
            <div class="pointer-events-none absolute -top-24 -right-20 w-96 h-96 rounded-full bg-white/10 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-blue-400/15 blur-3xl"></div>

            @foreach ($banners as $index => $banner)
                @php
                    $ctaHref = $banner->cta_link === '#katalog-motor' ? route('public.catalog') : ($banner->cta_link ?: route('public.catalog'));
                @endphp
                <div data-hero-slide class="{{ $index === 0 ? 'block' : 'hidden' }} relative z-10 px-6 sm:px-10 lg:px-12 py-8 sm:py-12">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                        {{-- Left Content (60%) --}}
                        <div class="lg:col-span-7 space-y-5">
                            <span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-gold text-gold-ink text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                CASH INSTAN &bull; TUKAR TAMBAH &bull; GARANSI 30 HARI
                            </span>

                            <h1 class="text-2xl sm:text-4xl lg:text-[42px] font-extrabold text-white leading-[1.15] tracking-tight">
                                {{ $banner->title }}
                            </h1>

                            @if ($banner->subtitle)
                                <p class="text-sm sm:text-base text-blue-100/90 leading-relaxed max-w-xl">
                                    {{ $banner->subtitle }}
                                </p>
                            @endif

                            <div class="pt-1 flex flex-wrap gap-3">
                                <a
                                    href="{{ $ctaHref }}"
                                    class="px-5 py-3.5 rounded-[10px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-sm transition"
                                >
                                    {{ $banner->cta_text ?: 'Jelajahi Katalog Unit' }} &rarr;
                                </a>
                                <a
                                    href="{{ route('public.sell.index') }}"
                                    class="px-5 py-3.5 rounded-[10px] bg-white/10 hover:bg-white/20 border border-white/30 text-white text-sm font-bold backdrop-blur-xs transition"
                                >
                                    Jual &amp; Tukar Tambah Motor
                                </a>
                            </div>

                            {{-- 3 Inline Trust Metrics (Stitch Spec) --}}
                            <div class="pt-4 border-t border-white/15 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs sm:text-sm font-bold text-white">
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                                    <span>{{ $readyCount ?? 12 }}+ Unit Ready</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                                    <span>Garansi Mesin 30 Hari</span>
                                </span>
                                <span class="inline-flex items-center gap-1.5">
                                    <span class="w-2 h-2 rounded-full bg-gold"></span>
                                    <span>100% Surat Asli</span>
                                </span>
                            </div>
                        </div>

                        {{-- Right Visual Showcase with 2 Floating Glass Badges (Stitch Spec) --}}
                        <div class="lg:col-span-5 flex flex-col items-center gap-3.5">
                            <div class="relative w-full rounded-[16px] overflow-hidden border border-white/20 shadow-xl aspect-[4/3] bg-slate-900">
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/50 via-transparent to-transparent"></div>

                                <div class="absolute top-3 left-3 bg-white/95 backdrop-blur rounded-[10px] px-3 py-2 shadow-md border border-line flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full bg-emerald-100 text-ready flex items-center justify-center text-[11px] font-extrabold">&#10003;</span>
                                    <span class="text-[11px] font-extrabold text-ink">100% Lolos Inspeksi 50 Titik</span>
                                </div>

                                <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur rounded-[10px] px-3 py-2 shadow-md border border-line flex items-center gap-2">
                                    <span class="w-5 h-5 rounded-full bg-amber-100 text-cta flex items-center justify-center text-[11px] font-extrabold">&#9733;</span>
                                    <span class="text-[11px] font-extrabold text-ink">Garansi Mesin 30 Hari</span>
                                </div>
                            </div>

                            @if ($banners->count() > 1)
                                <div class="flex items-center gap-3">
                                    <button type="button" data-hero-prev aria-label="Slide sebelumnya" class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs flex items-center justify-center cursor-pointer">&larr;</button>
                                    <div class="flex items-center gap-1.5">
                                        @foreach ($banners as $dotIndex => $dotBanner)
                                            <button
                                                type="button"
                                                data-hero-dot="{{ $dotIndex }}"
                                                aria-label="Slide {{ $dotIndex + 1 }}"
                                                class="h-2 rounded-full transition-all cursor-pointer {{ $dotIndex === $index ? 'w-6 bg-gold' : 'w-2 bg-white/40' }}"
                                            ></button>
                                        @endforeach
                                    </div>
                                    <button type="button" data-hero-next aria-label="Slide berikutnya" class="w-7 h-7 rounded-full bg-white/15 hover:bg-white/25 text-white text-xs flex items-center justify-center cursor-pointer">&rarr;</button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
