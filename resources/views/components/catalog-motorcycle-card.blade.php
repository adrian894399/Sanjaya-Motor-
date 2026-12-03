@props(['motorcycle'])

@php
    $isReady = $motorcycle->status === \App\Models\Motorcycle::STATUS_READY;
    $estDp = max(1500000, (int) (round(($motorcycle->price * 0.12) / 100000) * 100000));
    $estMonthly = (int) (ceil(((($motorcycle->price - $estDp + 900000) * (1 + 0.0185 * 35)) / 35) / 10000) * 10000);
    $waText = "Halo Admin Sanjaya Motor Bandung, saya tertarik dengan unit {$motorcycle->full_name} ({$motorcycle->year}, Plat {$motorcycle->plate_number}) harga Rp " . number_format($motorcycle->price, 0, ',', '.') . '. Mohon info ketersediaan & simulasi kreditnya.';
@endphp

<article class="catalog-card sm-card overflow-hidden flex flex-col group hover:shadow-md hover:border-navy/30 transition duration-200">
    <a href="{{ route('public.motorcycle.show', $motorcycle) }}" class="catalog-card-media relative block aspect-[4/3] bg-slate-100 overflow-hidden shrink-0">
        <img
            src="{{ $motorcycle->primary_photo_url }}"
            alt="{{ $motorcycle->full_name }} {{ $motorcycle->year }}"
            loading="lazy"
            class="w-full h-full object-cover group-hover:scale-105 transition duration-300 {{ $isReady ? '' : 'grayscale opacity-75' }}"
        >

        {{-- Top Badges (Figma 1:4006: Left READY pill, Right Gold Highlight pill) --}}
        <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wide shadow-xs {{ $isReady ? 'bg-white/95 text-ready' : 'bg-slate-800/90 text-white' }}">
            &bull; {{ $isReady ? 'READY' : 'TERJUAL' }}
        </span>

        @if ($motorcycle->highlight_badge && $isReady)
            <span class="absolute top-2.5 right-2.5 px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-gold text-gold-ink shadow-xs">
                {{ $motorcycle->highlight_badge }}
            </span>
        @endif

        @if (! $isReady)
            <div class="absolute inset-0 flex items-center justify-center bg-slate-900/25">
                <span class="px-3.5 py-1.5 rounded-[8px] bg-slate-900/85 text-white text-[11px] font-extrabold tracking-wider uppercase shadow-md">
                    UNIT TELAH TERJUAL
                </span>
            </div>
        @endif

        {{-- Bottom-Left Plate & Tax Pill (Figma 1:4006) --}}
        <span class="absolute bottom-2.5 left-2.5 max-w-[calc(100%-20px)] truncate px-2.5 py-1 rounded-[6px] bg-white/95 text-[10px] font-bold text-ink shadow-xs">
            {{ $motorcycle->plate_number ?: 'Plat D Bandung' }} &bull; {{ $motorcycle->tax_status }}
        </span>
    </a>

    <div class="p-3.5 sm:p-4 flex flex-col flex-1">
        <h3 class="text-sm sm:text-[15px] font-extrabold text-[#0F172A] line-clamp-2 min-h-[2.4rem] leading-snug group-hover:text-navy transition">
            <a href="{{ route('public.motorcycle.show', $motorcycle) }}">
                {{ $motorcycle->full_name }}
            </a>
        </h3>

        {{-- 3-Column Icon Spec Row (Figma 1:4006) --}}
        <div class="mt-2.5 pb-3 border-b border-line/70 grid grid-cols-3 gap-1 text-[11px] text-muted font-semibold">
            <span class="inline-flex items-center gap-1 truncate">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ $motorcycle->year }}
            </span>
            <span class="inline-flex items-center gap-1 truncate">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                {{ number_format($motorcycle->mileage, 0, ',', '.') }} km
            </span>
            <span class="inline-flex items-center gap-1 truncate">
                <svg class="w-3.5 h-3.5 text-slate-400 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                {{ $motorcycle->engine_cc }}cc
            </span>
        </div>

        <div class="mt-3 space-y-2 flex-1 flex flex-col">
            <div>
                <p class="text-[10px] font-semibold text-muted">{{ $isReady ? 'Harga Tunai OTR' : 'Harga Terakhir' }}</p>
                <p class="text-base sm:text-lg font-extrabold {{ $isReady ? 'text-cta' : 'text-sold' }}">
                    Rp {{ number_format($motorcycle->price, 0, ',', '.') }}
                </p>
            </div>

            @if ($isReady)
                <div class="px-2.5 py-1.5 rounded-[8px] bg-[#EFF6FF] flex flex-wrap items-center justify-between gap-1 text-[10px] sm:text-[11px] font-bold text-navy">
                    <span>DP Mulai Rp {{ number_format($estDp / 1000000, 1, ',', '.') }} Jt</span>
                    <span>Cicilan Rp {{ number_format($estMonthly / 1000, 0, ',', '.') }}rb/bln</span>
                </div>
            @else
                <div class="px-2.5 py-1.5 rounded-[8px] bg-slate-100 text-[10px] sm:text-[11px] font-semibold text-muted">
                    Unit sudah laku terjual di showroom
                </div>
            @endif

            {{-- Bottom CTA Row: Detail Unit + Green WA Square Button (Figma 1:4006) --}}
            <div class="mt-auto pt-2 flex items-center gap-2">
                <a
                    href="{{ route('public.motorcycle.show', $motorcycle) }}"
                    class="flex-1 py-2.5 px-3 rounded-[8px] text-center text-xs font-extrabold transition {{ $isReady ? 'bg-navy hover:bg-navy-dark text-white' : 'bg-slate-200 text-slate-700 hover:bg-slate-300' }}"
                >
                    {{ $isReady ? 'Detail Unit' : 'Lihat Arsip' }}
                </a>

                @if ($isReady)
                    <button
                        type="button"
                        data-open-wa-modal
                        data-wa-context="{{ $waText }}"
                        aria-label="Chat WhatsApp tentang {{ $motorcycle->full_name }}"
                        title="Tanya unit via WhatsApp"
                        class="w-10 h-10 rounded-[8px] bg-whatsapp hover:bg-ready text-white flex items-center justify-center shrink-0 transition cursor-pointer"
                    >
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M20.52 3.48A11.86 11.86 0 0012.06 0C5.49 0 .15 5.34.15 11.91c0 2.1.55 4.15 1.59 5.95L0 24l6.31-1.65a11.85 11.85 0 005.75 1.47h.01c6.57 0 11.91-5.34 11.91-11.91 0-3.18-1.24-6.17-3.46-8.43zM12.07 21.8h-.01a9.87 9.87 0 01-5.04-1.38l-.36-.21-3.74.98 1-3.65-.24-.37a9.84 9.84 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 012.9 7c0 5.45-4.44 9.88-9.9 9.88zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.65.07-.3-.15-1.26-.46-2.4-1.48-.89-.79-1.49-1.77-1.66-2.07-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.08-.15-.67-1.62-.92-2.22-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                    </button>
                @endif
            </div>
        </div>
    </div>
</article>
