@if ($banners->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6" aria-label="Promo Showroom">
        <div id="hero-slider" class="relative rounded-[18px] overflow-hidden bg-gradient-to-br from-[#1E3A8A] via-[#172554] to-[#0F172A] shadow-md">
            <div class="pointer-events-none absolute -top-20 -right-16 w-80 h-80 rounded-full bg-cta/15 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 w-72 h-72 rounded-full bg-blue-400/15 blur-3xl"></div>

            @foreach ($banners as $index => $banner)
                <div data-hero-slide class="{{ $index === 0 ? 'block' : 'hidden' }} relative z-10 px-6 sm:px-10 lg:px-12 py-8 sm:py-11">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        {{-- Left Content --}}
                        <div class="lg:col-span-7 space-y-4">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gold text-gold-ink text-[11px] font-extrabold uppercase tracking-wider shadow-xs">
                                &#9889; CASH • KREDIT • TUKAR TAMBAH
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
                                @if ($banner->cta_text && $banner->cta_link)
                                    <a
                                        href="{{ $banner->cta_link }}"
                                        class="px-5 py-3 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-md transition"
                                    >
                                        {{ $banner->cta_text }} &rarr;
                                    </a>
                                @endif
                                <a
                                    href="{{ route('public.credit.index') }}"
                                    class="px-5 py-3 rounded-[8px] bg-white/10 hover:bg-white/20 border border-white/25 text-white text-sm font-bold backdrop-blur-xs transition"
                                >
                                    Simulasi Cicilan Kredit
                                </a>
                            </div>

                            @if ($banners->count() > 1)
                                <div class="pt-4 flex items-center gap-3">
                                    <div class="flex items-center gap-1.5">
                                        <button type="button" data-hero-prev aria-label="Slide sebelumnya" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center cursor-pointer">&larr;</button>
                                        <button type="button" data-hero-next aria-label="Slide berikutnya" class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white flex items-center justify-center cursor-pointer">&rarr;</button>
                                    </div>
                                    <div class="flex items-center gap-1.5">
                                        @foreach ($banners as $dotIndex => $dotBanner)
                                            <button
                                                type="button"
                                                data-hero-dot="{{ $dotIndex }}"
                                                aria-label="Slide {{ $dotIndex + 1 }}"
                                                class="h-2 rounded-full transition-all cursor-pointer {{ $dotIndex === $index ? 'w-7 bg-cta' : 'w-2 bg-white/45' }}"
                                            ></button>
                                        @endforeach
                                    </div>
                                    <span class="text-xs font-medium text-blue-200 hidden sm:inline">Promo Spesial Bulan Ini</span>
                                </div>
                            @endif
                        </div>

                        {{-- Right Visual Showcase with Floating Trust Badges (Figma Spec) --}}
                        <div class="lg:col-span-5 relative">
                            <div class="relative rounded-[14px] overflow-hidden border border-white/15 shadow-2xl aspect-[4/3] bg-slate-900">
                                <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-slate-950/60 via-transparent to-transparent"></div>

                                <div class="absolute top-3 left-3 bg-white/95 backdrop-blur rounded-[10px] px-3 py-2 shadow-md flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-emerald-100 text-ready flex items-center justify-center text-xs font-extrabold">&#10003;</span>
                                    <div class="leading-tight">
                                        <p class="text-[11px] font-extrabold text-ink">100% Lolos Inspeksi</p>
                                        <p class="text-[10px] text-muted">Standar 50 Titik Mesin</p>
                                    </div>
                                </div>

                                <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur rounded-[10px] px-3 py-2 shadow-md flex items-center gap-2">
                                    <span class="w-6 h-6 rounded-full bg-gold/40 text-gold-ink flex items-center justify-center text-xs font-extrabold">&#9733;</span>
                                    <div class="leading-tight">
                                        <p class="text-[11px] font-extrabold text-ink">Garansi Mesin 30 Hari</p>
                                        <p class="text-[10px] text-muted">Jaminan Surat Asli Otista</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endif
