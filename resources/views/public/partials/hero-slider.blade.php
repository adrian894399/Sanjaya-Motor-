@if ($banners->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12" aria-label="Promo Showroom">
        <div id="hero-slider" class="relative select-none">
            <div class="relative rounded-[20px] overflow-hidden bg-[#0B1C30] shadow-md border border-line/60">
                @foreach ($banners as $index => $banner)
                    @php
                        $ctaHref = $banner->cta_link === '#katalog-motor'
                            ? route('public.catalog')
                            : ($banner->cta_link ?: null);
                        $hasButton = filled($banner->cta_text);
                        $buttonHref = $ctaHref ?: route('public.catalog');
                        $altText = $banner->title ?: 'Banner Promo Sanjaya Motor #' . ($index + 1);
                    @endphp

                    <div
                        data-hero-slide
                        class="{{ $index === 0 ? 'block' : 'hidden' }} relative w-full aspect-[1920/860] bg-[#0B1C30] overflow-hidden"
                    >
                        @if ($banner->is_video)
                            <video
                                src="{{ $banner->image_url }}"
                                data-hero-video
                                class="w-full h-full object-cover"
                                @if ($index === 0) autoplay @endif
                                muted
                                loop
                                playsinline
                                preload="metadata"
                            ></video>

                            {{-- Tombol Mute / Unmute untuk Video Promosi --}}
                            <button
                                type="button"
                                data-hero-mute
                                aria-label="Aktifkan suara video"
                                class="absolute bottom-3 left-3 sm:bottom-5 sm:left-5 z-20 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/70 hover:bg-slate-950/90 text-white text-[11px] sm:text-xs font-bold backdrop-blur-xs border border-white/25 shadow-md transition cursor-pointer"
                            >
                                <span data-mute-label>Suara Mati</span>
                            </button>
                        @elseif ($ctaHref && ! $hasButton)
                            <a href="{{ $ctaHref }}" class="block w-full h-full">
                                <img
                                    src="{{ $banner->image_url }}"
                                    alt="{{ $altText }}"
                                    class="w-full h-full object-cover"
                                >
                            </a>
                        @else
                            <img
                                src="{{ $banner->image_url }}"
                                alt="{{ $altText }}"
                                class="w-full h-full object-cover"
                            >
                        @endif

                        {{-- Tombol Navigasi CTA di Dalam Foto / Video (sesuai redaksi banner) --}}
                        @if ($hasButton)
                            <div class="absolute bottom-3 right-3 sm:bottom-5 sm:right-5 z-20">
                                <a
                                    href="{{ $buttonHref }}"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 sm:px-5 sm:py-2.5 rounded-[10px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-extrabold shadow-xl ring-2 ring-white/40 transition"
                                >
                                    <span>{{ $banner->cta_text }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach

                {{-- Panah Navigasi Kiri / Kanan --}}
                @if ($banners->count() > 1)
                    <button
                        type="button"
                        data-hero-prev
                        aria-label="Banner sebelumnya"
                        class="absolute left-2.5 sm:left-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-950/55 hover:bg-slate-950/85 border border-white/30 text-white text-sm sm:text-base font-bold backdrop-blur-xs flex items-center justify-center shadow-lg transition cursor-pointer"
                    >
                        &larr;
                    </button>
                    <button
                        type="button"
                        data-hero-next
                        aria-label="Banner berikutnya"
                        class="absolute right-2.5 sm:right-4 top-1/2 -translate-y-1/2 z-20 w-9 h-9 sm:w-11 sm:h-11 rounded-full bg-slate-950/55 hover:bg-slate-950/85 border border-white/30 text-white text-sm sm:text-base font-bold backdrop-blur-xs flex items-center justify-center shadow-lg transition cursor-pointer"
                    >
                        &rarr;
                    </button>
                @endif
            </div>

            {{-- Indikator Dot di Bawah Banner (tidak menutupi teks banner) --}}
            @if ($banners->count() > 1)
                <div class="mt-3.5 flex items-center justify-center gap-2">
                    @foreach ($banners as $dotIndex => $dotBanner)
                        <button
                            type="button"
                            data-hero-dot="{{ $dotIndex }}"
                            aria-label="Banner {{ $dotIndex + 1 }}"
                            class="h-2 rounded-full transition-all cursor-pointer {{ $dotIndex === 0 ? 'w-7 bg-navy' : 'w-2 bg-slate-300 hover:bg-slate-400' }}"
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endif
