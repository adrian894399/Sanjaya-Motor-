@php
    $waMarketingAdmins = $waMarketingAdmins ?? ($activeWaAdmins ?? collect());
    $waTradeInAdmins = $waTradeInAdmins ?? collect();

    $socialLinks = [
        [
            'name' => 'Instagram',
            'handle' => '@sanjayamotorcom',
            'url' => 'https://www.instagram.com/sanjayamotorcom?bqrl=MW4wNGNucGVzNmFzcw==',
            'badgeClass' => 'bg-gradient-to-tr from-amber-500 via-pink-500 to-purple-600 text-white',
            'icon' => 'M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.8A3.95 3.95 0 003.8 7.75v8.5a3.95 3.95 0 003.95 3.95h8.5a3.95 3.95 0 003.95-3.95v-8.5a3.95 3.95 0 00-3.95-3.95h-8.5zm8.9 2.35a1.15 1.15 0 110 2.3 1.15 1.15 0 010-2.3zM12 7a5 5 0 110 10 5 5 0 010-10zm0 1.8a3.2 3.2 0 100 6.4 3.2 3.2 0 000-6.4z',
        ],
        [
            'name' => 'Facebook',
            'handle' => 'sanjayamotorsri',
            'url' => 'https://www.facebook.com/sanjayamotorsri',
            'badgeClass' => 'bg-[#1877F2] text-white',
            'icon' => 'M13.5 22v-8.2h2.75l.42-3.2H13.5V8.55c0-.93.26-1.56 1.6-1.56h1.7V4.12c-.3-.04-1.3-.12-2.48-.12-2.45 0-4.12 1.5-4.12 4.24v2.36H7.45v3.2h2.75V22h3.3z',
        ],
        [
            'name' => 'TikTok',
            'handle' => '@sanjayamotor_bandung',
            'url' => 'https://www.tiktok.com/@sanjayamotor_bandung?_r=1&_t=ZS-9CW1ePfqz38',
            'badgeClass' => 'bg-slate-900 text-white',
            'icon' => 'M16.6 5.82A4.28 4.28 0 0115.54 3h-3.09v12.4a2.59 2.59 0 01-2.59 2.5c-1.42 0-2.6-1.16-2.6-2.6a2.6 2.6 0 012.6-2.6c.27 0 .52.04.76.12V9.67a5.7 5.7 0 00-.76-.05A5.7 5.7 0 004.15 15.3 5.7 5.7 0 009.86 21a5.7 5.7 0 005.68-5.7V9.02a7.3 7.3 0 004.31 1.4V7.33a4.28 4.28 0 01-3.25-1.51z',
        ],
    ];
@endphp

<footer class="bg-surface text-ink mt-16 border-t border-line">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-[8px] bg-navy-light border border-line p-1.5 flex items-center justify-center">
                        <img src="{{ asset('images/sanjaya-logo.png') }}" alt="Logo Sanjaya Motor" class="w-full h-full object-contain">
                    </div>
                    <p class="font-extrabold text-navy tracking-tight">{{ $showroomSettings['showroom_name'] ?? 'SANJAYA MOTOR' }}</p>
                </div>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['tagline'] ?? 'Pusat Motor Bekas Terlengkap & Terpercaya di Bandung.' }}
                    Jual beli, tukar tambah, cash &amp; kredit dengan unit KM rendah siap pakai.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Jam Operasional</h3>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['opening_hours'] ?? 'Senin – Sabtu: 08.30 – 17.30 WIB | Minggu: Tutup' }}
                </p>
                <span class="inline-flex items-center gap-1.5 mt-3 px-3 py-1 rounded-full bg-navy-light text-navy text-xs font-bold">
                    <span class="w-2 h-2 rounded-full bg-cta"></span>
                    Showroom Siap Melayani
                </span>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Lokasi &amp; Kontak</h3>
                <p class="text-xs sm:text-sm text-muted leading-relaxed">
                    {{ $showroomSettings['address'] ?? 'Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Kota Bandung' }}
                </p>
                <p class="text-xs text-muted mt-2">Telepon: {{ $showroomSettings['phone_display'] ?? '(022) 5200541' }}</p>
                <p class="text-xs text-muted">Email: {{ $showroomSettings['email'] ?? 'halo@sanjayamotor.com' }}</p>
            </div>

            <div>
                <h3 class="text-sm font-extrabold text-ink mb-3">Layanan Pembeli</h3>
                <ul class="space-y-2 text-xs sm:text-sm text-muted">
                    <li><a href="{{ route('public.catalog') }}" class="hover:text-navy font-medium transition">Katalog Motor Ready</a></li>
                    <li><a href="{{ route('public.sell.index') }}" class="hover:text-navy font-medium transition">Jual &amp; Tukar Tambah Motor</a></li>
                    <li><a href="{{ route('public.trade-in.index') }}" class="hover:text-navy font-medium transition">Tukar Tambah (Trade-In)</a></li>
                </ul>
            </div>
        </div>

        {{-- Kontak WhatsApp Tim Sanjaya Motor (Per Kategori — Klik Langsung ke WA) --}}
        @if ($waMarketingAdmins->isNotEmpty() || $waTradeInAdmins->isNotEmpty())
            <div class="mt-9 pt-8 border-t border-line grid grid-cols-1 lg:grid-cols-12 gap-6">
                @if ($waMarketingAdmins->isNotEmpty())
                    <div class="lg:col-span-8 space-y-3" data-footer-wa-group="marketing">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-navy"></span>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-navy">
                                Kontak Marketing &amp; Sales (WhatsApp)
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
                            @foreach ($waMarketingAdmins as $admin)
                                <a
                                    href="{{ route('public.whatsapp.redirect', ['admin' => $admin, 'message' => 'Halo ' . $admin->name . ' (Marketing & Sales Sanjaya Motor Bandung), saya ingin menanyakan info stok motor bekas yang ready.']) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="group flex items-center gap-2.5 p-2.5 rounded-[10px] bg-canvas border border-line hover:border-ready hover:bg-emerald-50/60 transition"
                                >
                                    <span class="w-8 h-8 rounded-full bg-whatsapp text-white text-[11px] font-extrabold flex items-center justify-center shrink-0 group-hover:bg-ready transition">
                                        WA
                                    </span>
                                    <span class="min-w-0 leading-tight">
                                        <span class="block text-xs font-extrabold text-ink group-hover:text-navy truncate">{{ $admin->name }}</span>
                                        <span class="block text-[11px] text-muted font-medium truncate">{{ $admin->formatted_phone }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($waTradeInAdmins->isNotEmpty())
                    <div class="lg:col-span-4 space-y-3" data-footer-wa-group="trade_in">
                        <div class="flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-cta"></span>
                            <h3 class="text-xs font-extrabold uppercase tracking-wider text-cta">
                                Jual Beli &amp; Tukar Tambah (WhatsApp)
                            </h3>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2.5">
                            @foreach ($waTradeInAdmins as $admin)
                                <a
                                    href="{{ route('public.whatsapp.redirect', ['admin' => $admin, 'message' => 'Halo ' . $admin->name . ' (Jual Beli & Tukar Tambah Sanjaya Motor Bandung), saya ingin konsultasi jual atau tukar tambah motor.']) }}"
                                    target="_blank"
                                    rel="noopener"
                                    class="group flex items-center gap-2.5 p-2.5 rounded-[10px] bg-cta-soft/50 border border-cta/25 hover:border-ready hover:bg-emerald-50/60 transition"
                                >
                                    <span class="w-8 h-8 rounded-full bg-whatsapp text-white text-[11px] font-extrabold flex items-center justify-center shrink-0 group-hover:bg-ready transition">
                                        WA
                                    </span>
                                    <span class="min-w-0 leading-tight">
                                        <span class="block text-xs font-extrabold text-ink group-hover:text-navy truncate">{{ $admin->name }}</span>
                                        <span class="block text-[11px] text-muted font-medium truncate">{{ $admin->formatted_phone }}</span>
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        @endif

        {{-- Media Sosial Resmi Sanjaya Motor --}}
        <div class="mt-7 pt-7 border-t border-line/80 space-y-3" data-footer-socials>
            <div class="flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-gold"></span>
                <h3 class="text-xs font-extrabold uppercase tracking-wider text-ink">
                    Media Sosial Resmi Sanjaya Motor
                </h3>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @foreach ($socialLinks as $social)
                    <a
                        href="{{ $social['url'] }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="group flex items-center gap-2.5 p-2.5 rounded-[10px] bg-canvas border border-line hover:border-navy/40 hover:bg-navy-light/50 transition"
                    >
                        <span class="w-8 h-8 rounded-full {{ $social['badgeClass'] }} flex items-center justify-center shrink-0 shadow-xs">
                            <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="{{ $social['icon'] }}"/>
                            </svg>
                        </span>
                        <span class="min-w-0 leading-tight">
                            <span class="block text-xs font-extrabold text-ink group-hover:text-navy truncate">{{ $social['name'] }}</span>
                            <span class="block text-[11px] text-muted font-medium truncate">{{ $social['handle'] }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-line flex items-center justify-center text-center text-xs text-muted">
            <p>Hak Cipta &copy; {{ now()->year }} {{ $showroomSettings['showroom_name'] ?? 'SANJAYA MOTOR' }} Bandung.</p>
        </div>
    </div>
</footer>
