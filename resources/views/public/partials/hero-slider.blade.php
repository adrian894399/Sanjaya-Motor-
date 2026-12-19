@if ($banners->isNotEmpty())
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 sm:pt-5 pb-10" aria-label="Promo Showroom">
        <div id="hero-slider" class="relative select-none max-w-[960px] mx-auto">
            <div class="relative rounded-[18px] overflow-hidden bg-[#0B1C30] shadow-md border border-line/60">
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
                            <div class="relative w-full h-full group/video overflow-hidden bg-[#0B1C30]">
                                {{-- Latar Blur Halus (otomatis aktif khusus untuk video portrait/kotak agar video utama tetap tajam & utuh) --}}
                                <video
                                    data-hero-video-bg
                                    muted
                                    @if ($banners->count() <= 1) loop @endif
                                    playsinline
                                    aria-hidden="true"
                                    tabindex="-1"
                                    class="hidden absolute inset-0 w-full h-full object-cover scale-110 blur-2xl brightness-50 pointer-events-none select-none"
                                ></video>

                                <video
                                    src="{{ $banner->image_url }}"
                                    data-hero-video
                                    class="relative z-10 w-full h-full object-cover cursor-pointer"
                                    @if ($index === 0) autoplay @endif
                                    @if ($banners->count() <= 1) loop @endif
                                    playsinline
                                    preload="metadata"
                                ></video>

                                {{-- Tombol Play / Pause Transparan di Tengah Video (hilang saat diputar, muncul saat hover atau dijeda) --}}
                                <button
                                    type="button"
                                    data-hero-play-toggle
                                    data-paused="false"
                                    aria-label="Jeda video"
                                    class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 z-20 w-14 h-14 sm:w-16 sm:h-16 rounded-full bg-black/30 hover:bg-black/45 border border-white/45 text-white/90 hover:text-white backdrop-blur-xs flex items-center justify-center shadow-lg transition-opacity duration-200 cursor-pointer opacity-0 pointer-events-none group-hover/video:opacity-100 group-hover/video:pointer-events-auto focus-visible:opacity-100 focus-visible:pointer-events-auto data-[paused=true]:opacity-100 data-[paused=true]:pointer-events-auto"
                                >
                                    <svg data-icon-pause class="w-7 h-7 sm:w-8 sm:h-8 drop-shadow" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M6 5h4v14H6V5zm8 0h4v14h-4V5z"/>
                                    </svg>
                                    <svg data-icon-play class="w-7 h-7 sm:w-8 sm:h-8 ml-0.5 drop-shadow hidden" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M8 5v14l11-7z"/>
                                    </svg>
                                </button>

                                {{-- Tombol Suara di Pojok Kiri Bawah --}}
                                <button
                                    type="button"
                                    data-hero-mute
                                    aria-label="Bisukan video"
                                    class="absolute bottom-3 left-3 sm:bottom-4 sm:left-4 z-20 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-950/70 hover:bg-slate-950/90 text-white text-[11px] sm:text-xs font-bold backdrop-blur-xs border border-white/25 shadow-md transition cursor-pointer"
                                >
                                    <svg data-icon-sound-on class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.54 8.46a5 5 0 010 7.07M19.07 4.93a10 10 0 010 14.14"/>
                                    </svg>
                                    <svg data-icon-sound-off class="w-3.5 h-3.5 shrink-0 hidden" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5L6 9H3v6h3l5 4V5z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M23 9l-6 6M17 9l6 6"/>
                                    </svg>
                                    <span data-mute-label>Suara Aktif</span>
                                </button>
                            </div>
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
                            <div class="absolute bottom-2.5 right-2.5 sm:bottom-3.5 sm:right-3.5 z-20">
                                <a
                                    href="{{ $buttonHref }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 sm:px-4 sm:py-2 rounded-[9px] bg-cta hover:bg-cta-hover text-white text-[11px] sm:text-xs font-extrabold shadow-lg ring-2 ring-white/40 transition"
                                >
                                    <span>{{ $banner->cta_text }}</span>
                                    <span aria-hidden="true">&rarr;</span>
                                </a>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Panah Navigasi Kiri / Kanan (ditempatkan rapi di tepi luar pada desktop agar tidak menutupi teks banner) --}}
            @if ($banners->count() > 1)
                <button
                    type="button"
                    data-hero-prev
                    aria-label="Banner sebelumnya"
                    class="absolute left-2 lg:-left-5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-slate-950/60 hover:bg-slate-950/85 lg:bg-white lg:hover:bg-navy lg:text-navy lg:hover:text-white border border-white/30 lg:border-line text-white text-sm font-bold backdrop-blur-xs flex items-center justify-center shadow-md transition cursor-pointer"
                >
                    &larr;
                </button>
                <button
                    type="button"
                    data-hero-next
                    aria-label="Banner berikutnya"
                    class="absolute right-2 lg:-right-5 top-1/2 -translate-y-1/2 z-20 w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-slate-950/60 hover:bg-slate-950/85 lg:bg-white lg:hover:bg-navy lg:text-navy lg:hover:text-white border border-white/30 lg:border-line text-white text-sm font-bold backdrop-blur-xs flex items-center justify-center shadow-md transition cursor-pointer"
                >
                    &rarr;
                </button>
            @endif

            {{-- Indikator Dot di Bawah Banner (tidak menutupi teks banner) --}}
            @if ($banners->count() > 1)
                <div class="mt-3 flex items-center justify-center gap-2">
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
