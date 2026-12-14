@props(['motorcycle'])

@php
    $isReady = $motorcycle->status === \App\Models\Motorcycle::STATUS_READY;
    $estDp = max(1500000, (int) (round(($motorcycle->price * 0.15) / 100000) * 100000));
    $estMonthly = (int) (ceil(((($motorcycle->price - $estDp + 900000) * (1 + 0.0185 * 35)) / 35) / 10000) * 10000);
@endphp

@if ($isReady)
    <article class="sm-card overflow-hidden flex flex-col group hover:shadow-md hover:border-navy/30 transition duration-200">
        <a href="{{ route('public.motorcycle.show', $motorcycle) }}" class="relative block aspect-[4/3] bg-slate-100 overflow-hidden">
            <img
                src="{{ $motorcycle->primary_photo_url }}"
                alt="{{ $motorcycle->full_name }} {{ $motorcycle->year }}"
                loading="lazy"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
            >

            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold tracking-wide uppercase shadow-xs bg-ready text-white">
                    READY
                </span>

                @if ($motorcycle->highlight_badge)
                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold uppercase bg-gold text-gold-ink shadow-xs">
                        {{ $motorcycle->highlight_badge }}
                    </span>
                @endif
            </div>

            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-900/75 text-white backdrop-blur-xs">
                {{ $motorcycle->plate_number ?: 'Plat D Bandung' }}
            </span>
        </a>

        <div class="p-3 sm:p-4 flex flex-col flex-1">
            <div class="flex items-center justify-between text-[11px] font-semibold text-muted">
                <span>{{ $motorcycle->style }} &bull; {{ $motorcycle->engine_cc > 0 ? $motorcycle->engine_cc . ' cc' : 'Listrik (EV)' }}</span>
                <span class="font-bold text-ink">{{ $motorcycle->year }}</span>
            </div>

            <h3 class="text-sm sm:text-[15px] font-extrabold text-ink line-clamp-1 mt-1 group-hover:text-navy transition">
                <a href="{{ route('public.motorcycle.show', $motorcycle) }}">
                    {{ $motorcycle->full_name }}
                </a>
            </h3>

            <div class="mt-2 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] text-muted">
                <span>{{ $motorcycle->mileage > 0 ? number_format($motorcycle->mileage, 0, ',', '.') . ' km' : 'Cek di Showroom' }}</span>
                <span class="font-semibold text-ready truncate max-w-[130px]">&#10003; {{ $motorcycle->tax_status }}</span>
            </div>

            <div class="mt-auto pt-3 border-t border-line/70 flex flex-col gap-2.5">
                <div>
                    <p class="text-[10px] font-semibold text-muted">Harga Tunai:</p>
                    <p class="text-base sm:text-lg font-extrabold text-cta">
                        Rp {{ number_format($motorcycle->price, 0, ',', '.') }}
                    </p>
                    <p class="text-[10px] text-muted mt-0.5">
                        DP mulai Rp {{ number_format($estDp / 1000000, 1, ',', '.') }} Jt &bull; Cicilan Rp {{ number_format($estMonthly / 1000, 0, ',', '.') }}rb/bln
                    </p>
                </div>

                <a
                    href="{{ route('public.motorcycle.show', $motorcycle) }}"
                    class="w-full py-2 px-3 rounded-[8px] text-center text-xs font-extrabold transition bg-navy-light text-navy hover:bg-navy hover:text-white"
                >
                    Lihat Detail &rarr;
                </a>
            </div>
        </div>
    </article>
@else
    {{-- Static Red Sold Card (tanpa harga & tanpa tombol aksi) --}}
    <article class="rounded-[12px] border border-red-700 bg-red-600 text-white shadow-xs overflow-hidden flex flex-col select-none">
        <div class="relative block aspect-[4/3] bg-red-900 overflow-hidden">
            <img
                src="{{ $motorcycle->primary_photo_url }}"
                alt="{{ $motorcycle->full_name }} {{ $motorcycle->year }}"
                loading="lazy"
                class="w-full h-full object-cover grayscale opacity-75"
            >

            <div class="absolute top-2.5 left-2.5 flex flex-wrap gap-1.5">
                <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold tracking-wide uppercase shadow-xs bg-red-700 text-white border border-white/25">
                    TERJUAL
                </span>
            </div>

            <div class="absolute inset-0 flex items-center justify-center bg-red-950/35">
                <span class="px-4 py-1.5 rounded-full bg-red-700/95 border border-white/30 text-white text-xs font-extrabold tracking-widest uppercase shadow-md">
                    UNIT TELAH TERJUAL
                </span>
            </div>

            <span class="absolute bottom-2 right-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-white/95 text-red-900">
                {{ $motorcycle->plate_number ?: 'Plat D Bandung' }}
            </span>
        </div>

        <div class="p-3 sm:p-4 flex flex-col flex-1">
            <div class="flex items-center justify-between text-[11px] font-semibold text-red-100">
                <span>{{ $motorcycle->style }} &bull; {{ $motorcycle->engine_cc > 0 ? $motorcycle->engine_cc . ' cc' : 'Listrik (EV)' }}</span>
                <span class="font-bold text-white">{{ $motorcycle->year }}</span>
            </div>

            <h3 class="text-sm sm:text-[15px] font-extrabold text-white line-clamp-1 mt-1">
                {{ $motorcycle->full_name }}
            </h3>

            <div class="mt-2 flex flex-wrap items-center gap-x-2.5 gap-y-1 text-[11px] text-red-100">
                <span>{{ $motorcycle->mileage > 0 ? number_format($motorcycle->mileage, 0, ',', '.') . ' km' : 'Terjual' }}</span>
                <span class="font-semibold text-white truncate max-w-[130px]">&#10003; {{ $motorcycle->tax_status }}</span>
            </div>

            <div class="mt-auto pt-3 border-t border-white/20">
                <div class="px-2.5 py-2 rounded-[8px] bg-red-700/85 border border-white/20 text-center text-[11px] font-extrabold text-white">
                    Unit sudah laku terjual di showroom
                </div>
            </div>
        </div>
    </article>
@endif
