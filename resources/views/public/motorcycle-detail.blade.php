@extends('layouts.app')

@section('title', $motorcycle->full_name . ' ' . $motorcycle->year . ' — SANJAYA MOTOR Bandung')

@section('content')
    @php
        $isReady = $motorcycle->status === \App\Models\Motorcycle::STATUS_READY;
        $photos = $motorcycle->photos;
        $specs = [
            ['label' => 'Merek', 'value' => $motorcycle->brand],
            ['label' => 'Tahun Rakitan', 'value' => $motorcycle->year],
            ['label' => 'Kilometer', 'value' => number_format($motorcycle->mileage, 0, ',', '.') . ' km'],
            ['label' => 'Tipe / Style', 'value' => $motorcycle->style],
            ['label' => 'Kapasitas Mesin', 'value' => $motorcycle->engine_cc . ' cc'],
            ['label' => 'Warna', 'value' => $motorcycle->color],
            ['label' => 'Plat Nomor', 'value' => $motorcycle->plate_number ?: 'Plat D Bandung'],
            ['label' => 'Status Pajak', 'value' => $motorcycle->tax_status],
        ];
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-24 lg:pb-10">
        {{-- Breadcrumb & Smart Back Button --}}
        <div class="flex flex-wrap items-center justify-between gap-3 mb-5">
            <div class="flex items-center gap-2 text-xs sm:text-sm text-muted">
                <a href="{{ route('public.home') }}" class="hover:text-navy">Beranda</a>
                <span>/</span>
                <a href="{{ route('public.catalog') }}" class="hover:text-navy">Katalog</a>
                <span>/</span>
                <span class="font-semibold text-ink truncate max-w-[200px] sm:max-w-none">{{ $motorcycle->full_name }}</span>
            </div>

            <button
                type="button"
                data-smart-back
                data-fallback-url="{{ route('public.catalog') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-[8px] border border-line bg-surface hover:bg-canvas text-xs sm:text-sm font-bold text-navy transition cursor-pointer"
            >
                &larr; Kembali ke Katalog
            </button>
        </div>

        @if (session('booking_success'))
            @php
                $bs = session('booking_success');
                $bsWa = "Halo Admin Sanjaya Motor Bandung, saya {$bs['customer_name']} sudah menjadwalkan cek unit {$bs['unit']} ({$bs['code']}) untuk tanggal {$bs['visit_date']} sesi {$bs['visit_slot']}.";
            @endphp
            <div id="booking-success-alert" class="mb-5 p-4 rounded-[12px] bg-emerald-50 border border-ready/40 text-emerald-900 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <p class="text-sm font-extrabold">Jadwal Cek Unit Berhasil Tercatat ({{ $bs['code'] ?? '#BK' }})!</p>
                    <p class="text-xs sm:text-sm mt-1">
                        Terima kasih <strong>{{ $bs['customer_name'] }}</strong>, jadwal pengecekan <strong>{{ $bs['unit'] }}</strong> tercatat untuk
                        <strong>{{ $bs['visit_date'] }}</strong> sesi <strong>{{ $bs['visit_slot'] }}</strong> di Jl. Otista No. 128, Bandung.
                    </p>
                </div>
                <button
                    type="button"
                    data-open-wa-modal
                    data-wa-context="{{ $bsWa }}"
                    class="shrink-0 px-4 py-2 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-bold cursor-pointer"
                >
                    Konfirmasi via WA
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-5 p-4 rounded-[12px] bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold">Mohon periksa kembali isian jadwal cek unit:</p>
                <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left Column: Multi-photo Gallery & Specs --}}
            <div class="lg:col-span-7 xl:col-span-8 space-y-6">
                <div class="sm-card overflow-hidden">
                    <div class="relative aspect-[4/3] bg-slate-100">
                        <img
                            id="main-unit-photo"
                            src="{{ $motorcycle->primary_photo_url }}"
                            alt="{{ $motorcycle->full_name }}"
                            class="w-full h-full object-cover"
                        >
                        <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                            <span class="px-3 py-1 rounded-md text-xs font-extrabold uppercase {{ $isReady ? 'bg-ready text-white' : 'bg-sold text-white' }}">
                                {{ $isReady ? 'READY STOK' : 'TERJUAL' }}
                            </span>
                            @if ($motorcycle->highlight_badge && $isReady)
                                <span class="px-3 py-1 rounded-md text-xs font-extrabold bg-gold text-gold-ink">
                                    {{ $motorcycle->highlight_badge }}
                                </span>
                            @endif
                        </div>
                    </div>

                    @if ($photos->count() > 1)
                        <div class="p-3 bg-canvas border-t border-line flex items-center gap-2.5 overflow-x-auto no-scrollbar">
                            @foreach ($photos as $idx => $photo)
                                <button
                                    type="button"
                                    data-gallery-thumb="{{ $photo->url }}"
                                    class="shrink-0 w-24 h-16 rounded-[8px] overflow-hidden border-2 transition cursor-pointer {{ $idx === 0 ? 'border-cta ring-2 ring-cta/25' : 'border-line hover:border-navy' }}"
                                >
                                    <img src="{{ $photo->url }}" alt="Foto {{ $idx + 1 }}" class="w-full h-full object-cover">
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- Specifications Grid --}}
                <div class="sm-card p-5 sm:p-6">
                    <h2 class="text-base sm:text-lg font-extrabold text-ink">Spesifikasi & Legalitas Unit</h2>
                    <div class="mt-4 grid grid-cols-2 sm:grid-cols-4 gap-3">
                        @foreach ($specs as $spec)
                            <div class="p-3 rounded-[10px] bg-canvas border border-line/80">
                                <p class="text-[11px] font-semibold text-muted uppercase">{{ $spec['label'] }}</p>
                                <p class="text-sm font-bold text-ink mt-0.5">{{ $spec['value'] }}</p>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-5 border-t border-line">
                        <h3 class="text-sm font-extrabold text-ink">Deskripsi Kondisi & Kelengkapan Surat</h3>
                        <p class="text-sm text-muted leading-relaxed mt-2">
                            {{ $motorcycle->description ?: 'Unit telah melalui inspeksi 30 titik oleh mekanik Sanjaya Motor Bandung, mesin sehat, kelistrikan normal, siap pakai harian.' }}
                        </p>

                        <div class="mt-4 grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs sm:text-sm font-semibold text-ink">
                            <div class="flex items-center gap-2"><span class="text-ready font-extrabold">&#10003;</span> BPKB & STNK Asli Terverifikasi</div>
                            <div class="flex items-center gap-2"><span class="text-ready font-extrabold">&#10003;</span> Faktur Pembelian & Kunci Cadangan</div>
                            <div class="flex items-center gap-2"><span class="text-ready font-extrabold">&#10003;</span> Garansi Mesin 30 Hari Sanjaya Motor</div>
                            <div class="flex items-center gap-2"><span class="text-ready font-extrabold">&#10003;</span> Bebas Bekas Tabrak & Banjir</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Sticky Summary Card --}}
            <aside class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24 space-y-4">
                <div class="sm-card p-5 sm:p-6 space-y-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-navy">{{ $motorcycle->brand }} • {{ $motorcycle->year }}</p>
                        <h1 class="text-xl sm:text-2xl font-extrabold text-ink mt-1">{{ $motorcycle->model }}</h1>
                        <p class="text-xs text-muted mt-1">Plat {{ $motorcycle->plate_number }} • {{ $motorcycle->tax_status }}</p>
                    </div>

                    <div class="p-4 rounded-[10px] bg-cta-soft border border-cta/20">
                        <p class="text-xs font-semibold text-muted">Harga Cash Showroom</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-cta mt-0.5">
                            Rp {{ number_format($motorcycle->price, 0, ',', '.') }}
                        </p>
                        @if ($lowestMonthly && $isReady)
                            <p class="text-xs font-semibold text-ink mt-2">
                                Estimasi Kredit mulai <strong class="text-navy">Rp {{ number_format($lowestMonthly, 0, ',', '.') }}/bln</strong> (Cash & Kredit 4 Leasing)
                            </p>
                        @endif
                    </div>

                    @if ($isReady)
                        <div class="space-y-2.5">
                            <button
                                type="button"
                                data-open-wa-modal
                                data-wa-context="{{ $waMessage }}"
                                class="w-full py-3 px-4 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-sm font-extrabold shadow-xs transition cursor-pointer"
                            >
                                Tanya Unit / Simulasi Kredit via WA
                            </button>

                            <button
                                type="button"
                                data-open-booking-modal
                                class="w-full py-3 px-4 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-sm font-bold transition cursor-pointer"
                            >
                                Jadwalkan Cek Unit di Showroom
                            </button>

                            <div class="grid grid-cols-2 gap-2.5 pt-1">
                                <a
                                    href="{{ route('public.credit.index', ['motor' => $motorcycle->id]) }}"
                                    class="py-2.5 px-3 rounded-[8px] border border-cta text-cta hover:bg-cta-soft text-center text-xs font-bold transition"
                                >
                                    Hitung Kredit
                                </a>
                                <a
                                    href="{{ route('public.trade-in.index', ['motor' => $motorcycle->id]) }}"
                                    class="py-2.5 px-3 rounded-[8px] border border-navy text-navy hover:bg-navy-light text-center text-xs font-bold transition"
                                >
                                    Tukar Tambah
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="p-3.5 rounded-[8px] bg-slate-100 border border-line text-center">
                            <p class="text-sm font-bold text-sold">Unit Ini Sudah Terjual</p>
                            <p class="text-xs text-muted mt-1">Hubungi sales kami untuk mencarikan unit sejenis yang masih ready.</p>
                            <button
                                type="button"
                                data-open-wa-modal
                                data-wa-context="Halo Admin Sanjaya Motor, saya lihat {{ $motorcycle->full_name }} sudah terjual. Apakah ada stok serupa yang ready?"
                                class="mt-3 w-full py-2.5 px-4 rounded-[8px] bg-whatsapp text-white text-xs font-bold cursor-pointer"
                            >
                                Tanya Unit Sejenis via WA
                            </button>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-line text-xs text-muted space-y-1">
                        <p class="font-bold text-ink">Lokasi Pengecekan Fisik:</p>
                        <p>{{ $showroomSettings['address'] ?? 'Jl. Otto Iskandardinata (Otista) No. 128, Kota Bandung' }}</p>
                    </div>
                </div>
            </aside>
        </div>

        {{-- Related Ready Units --}}
        @if ($relatedUnits->isNotEmpty())
            <section class="mt-12">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg sm:text-xl font-extrabold text-ink">Unit Ready Lainnya di Sanjaya Motor</h2>
                    <a href="{{ route('public.catalog') }}" class="text-sm font-bold text-navy hover:text-cta">Lihat Semua &rarr;</a>
                </div>
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-5">
                    @foreach ($relatedUnits as $unit)
                        <x-motorcycle-card :motorcycle="$unit" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>

    {{-- Mobile Sticky Bottom Bar --}}
    <div class="lg:hidden fixed bottom-0 inset-x-0 z-30 bg-surface/95 backdrop-blur border-t border-line px-4 py-3 shadow-lg">
        <div class="flex items-center gap-2.5">
            @if ($isReady)
                <button
                    type="button"
                    data-open-booking-modal
                    class="flex-1 py-2.5 px-3 rounded-[8px] border border-navy text-navy text-xs font-extrabold"
                >
                    Cek Unit
                </button>
            @endif
            <button
                type="button"
                data-open-wa-modal
                data-wa-context="{{ $waMessage }}"
                class="flex-[2] py-2.5 px-4 rounded-[8px] bg-whatsapp text-white text-xs font-extrabold"
            >
                Chat WA — Rp {{ number_format($motorcycle->price, 0, ',', '.') }}
            </button>
        </div>
    </div>

    @include('public.partials.booking-modal', ['motorcycle' => $motorcycle, 'bookingSlots' => $bookingSlots])
@endsection

@push('scripts')
    <script src="{{ asset('js/motorcycle-gallery.js') }}" defer></script>
@endpush
