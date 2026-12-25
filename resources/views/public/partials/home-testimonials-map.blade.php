@php
    $testimonials = $testimonials ?? collect();

    $address = $showroomSettings['address'] ?? 'Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Ciateul, Kec. Regol, Kota Bandung, Jawa Barat 40252';
    $openingHours = $showroomSettings['opening_hours'] ?? 'Senin – Sabtu: 08.30 – 17.30 WIB | Minggu: Tutup';
    $phoneDisplay = $showroomSettings['phone_display'] ?? '(022) 5200541';
    $mapsUrl = ! empty($showroomSettings['maps_url'])
        ? $showroomSettings['maps_url']
        : 'https://maps.google.com/?q=' . urlencode('Sanjaya Motor, Jl. Ibu Inggit Garnasih No. 147, Bandung');
    $mapsEmbedUrl = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.6511050933746!2d107.60809287358683!3d-6.932238267853792!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e88342d00ca7%3A0x89844127f80a58ff!2sSanjaya%20Motor!5e0!3m2!1sen!2sid!4v1754452400815!5m2!1sen!2sid';
@endphp

{{-- Customer Testimonials (Default 3 Visible + Horizontal Slider) --}}
@if ($testimonials->isNotEmpty())
    <section id="ulasan-pembeli" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
        <div class="text-center max-w-2xl mx-auto mb-8">
            <p class="text-xs font-extrabold uppercase tracking-wider text-cta">ULASAN PEMBELI BANDUNG</p>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-ink mt-1">Dipercaya Ratusan Pengendara di Bandung</h2>
        </div>

        <div id="testimonials-carousel" class="relative" data-testimonial-total="{{ $testimonials->count() }}">
            {{-- Desktop Flanking Arrows --}}
            <button
                type="button"
                data-testimonial-prev
                aria-label="Geser ke ulasan sebelumnya"
                class="hidden lg:flex absolute -left-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white hover:bg-navy text-navy hover:text-white border border-line shadow-md items-center justify-center text-sm font-bold transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
            >&larr;</button>

            <button
                type="button"
                data-testimonial-next
                aria-label="Geser ke ulasan berikutnya"
                class="hidden lg:flex absolute -right-5 top-1/2 -translate-y-1/2 z-10 w-10 h-10 rounded-full bg-white hover:bg-navy text-navy hover:text-white border border-line shadow-md items-center justify-center text-sm font-bold transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
            >&rarr;</button>

            {{-- Horizontal Snap Track (3 cards on desktop, 2 on tablet, 1 on mobile) --}}
            <div
                data-testimonial-track
                class="flex gap-5 overflow-x-auto scroll-smooth snap-x snap-mandatory no-scrollbar py-1"
            >
                @foreach ($testimonials as $item)
                    @php $stars = max(1, min(5, (int) $item->rating)); @endphp
                    <article
                        data-testimonial-card
                        class="w-full md:w-[calc((100%-20px)/2)] lg:w-[calc((100%-40px)/3)] shrink-0 snap-start sm-card p-6 flex flex-col justify-between gap-5"
                    >
                        <div class="space-y-3">
                            <div class="flex items-center gap-0.5 text-base" aria-label="Rating {{ $stars }} dari 5 bintang">
                                @for ($star = 1; $star <= 5; $star++)
                                    <span class="{{ $star <= $stars ? 'text-gold' : 'text-slate-200' }}" aria-hidden="true">&#9733;</span>
                                @endfor
                            </div>
                            <p class="text-sm text-muted leading-relaxed">
                                &ldquo;{{ $item->quote }}&rdquo;
                            </p>
                        </div>

                        <div class="flex items-center gap-3 pt-4 border-t border-line/70">
                            <div class="w-10 h-10 rounded-full bg-navy-light text-navy font-extrabold text-xs flex items-center justify-center shrink-0">
                                {{ $item->initials }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-extrabold text-ink truncate">{{ $item->customer_name }}</p>
                                <p class="text-xs text-muted truncate">{{ $item->unit_name }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Bottom Navigation Controls & Dots (auto-hidden if all cards already fit) --}}
            <div data-testimonial-controls class="mt-5 flex items-center justify-center gap-3">
                <button
                    type="button"
                    data-testimonial-prev
                    aria-label="Ulasan sebelumnya"
                    class="lg:hidden w-9 h-9 rounded-full bg-white hover:bg-navy text-navy hover:text-white border border-line shadow-xs flex items-center justify-center text-sm font-bold transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                >&larr;</button>

                <div data-testimonial-dots class="flex items-center gap-1.5"></div>

                <span data-testimonial-counter class="text-xs font-semibold text-muted tabular-nums"></span>

                <button
                    type="button"
                    data-testimonial-next
                    aria-label="Ulasan berikutnya"
                    class="lg:hidden w-9 h-9 rounded-full bg-white hover:bg-navy text-navy hover:text-white border border-line shadow-xs flex items-center justify-center text-sm font-bold transition disabled:opacity-35 disabled:pointer-events-none cursor-pointer"
                >&rarr;</button>
            </div>
        </div>
    </section>
@endif

{{-- Showroom Location & Interactive Google Maps --}}
<section id="lokasi-showroom" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-6">
    <div class="sm-card overflow-hidden grid grid-cols-1 lg:grid-cols-12">
        {{-- Left Showroom Contact Info --}}
        <div class="lg:col-span-5 p-6 sm:p-8 flex flex-col justify-between gap-6">
            <div>
                <p class="text-xs font-extrabold uppercase tracking-wider text-cta">LOKASI SHOWROOM</p>
                <h2 class="text-xl sm:text-2xl font-extrabold text-ink mt-1 leading-snug">
                    Cek Unit &amp; Test Ride Langsung di Showroom Sanjaya Motor
                </h2>
            </div>

            <div class="space-y-4">
                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-[10px] bg-navy-light text-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold text-ink">Alamat Showroom</p>
                        <p class="text-xs sm:text-sm text-muted mt-0.5 leading-relaxed">{{ $address }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-[10px] bg-navy-light text-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold text-ink">Jam Operasional</p>
                        <p class="text-xs sm:text-sm text-muted mt-0.5 leading-relaxed">{{ $openingHours }}</p>
                    </div>
                </div>

                <div class="flex items-start gap-3">
                    <span class="w-10 h-10 rounded-[10px] bg-navy-light text-navy flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </span>
                    <div>
                        <p class="text-xs font-extrabold text-ink">Hotline Showroom</p>
                        <p class="text-xs sm:text-sm text-muted mt-0.5">{{ $phoneDisplay }}</p>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-2.5 pt-1">
                <a
                    href="{{ $mapsUrl }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs sm:text-sm font-extrabold transition"
                >
                    <span>Buka di Google Maps</span>
                    <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                </a>
                <button
                    type="button"
                    data-open-wa-modal
                    data-wa-context="Halo Admin Sanjaya Motor Bandung, saya berencana berkunjung ke showroom Jl. Ibu Inggit Garnasih (Ciateul) No. 147 untuk cek unit."
                    class="px-4 py-2.5 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs sm:text-sm font-extrabold transition cursor-pointer"
                >
                    Chat WhatsApp Showroom
                </button>
            </div>
        </div>

        {{-- Right Interactive Google Maps Embed --}}
        <div class="lg:col-span-7 p-4 sm:p-5 bg-canvas flex">
            <div class="relative w-full min-h-[340px] lg:min-h-[380px] rounded-[12px] border border-line overflow-hidden bg-slate-100 shadow-xs">
                <iframe
                    title="Peta Lokasi Showroom Sanjaya Motor — Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Bandung"
                    src="{{ $mapsEmbedUrl }}"
                    class="w-full h-full min-h-[340px] lg:min-h-[380px] border-0"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen
                ></iframe>
            </div>
        </div>
    </div>
</section>
