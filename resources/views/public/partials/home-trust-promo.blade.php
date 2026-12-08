@php
    $trustPillars = [
        [
            'icon' => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
            'title' => 'Inspeksi 50 Titik',
            'desc' => 'Lolos pengecekan mesin & rangka mekanik showroom',
        ],
        [
            'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
            'title' => 'Garansi Mesin 30 Hari',
            'desc' => 'Perlindungan resmi pasca serah terima unit',
        ],
        [
            'icon' => 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
            'title' => 'Surat 100% Asli',
            'desc' => 'BPKB, STNK & Faktur terverifikasi bebas blokir',
        ],
        [
            'icon' => 'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z',
            'title' => 'Harga Transparan',
            'desc' => 'Harga jujur & bisa cek unit langsung di tempat',
        ],
        [
            'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z',
            'title' => 'Respon Cepat WA',
            'desc' => 'Konsultasi langsung dengan tim sales showroom',
        ],
    ];
@endphp

{{-- 5-Column Trust Strip: Kenapa Pilih Sanjaya Motor? --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <p class="text-xs font-extrabold uppercase tracking-wider text-cta">JAMINAN KUALITAS OTISTA 128</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink mt-1">Kenapa Pilih Sanjaya Motor?</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        @foreach ($trustPillars as $pillar)
            <div class="sm-card p-5 flex flex-col items-center text-center gap-2.5">
                <div class="w-12 h-12 rounded-full bg-navy-light text-navy flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="{{ $pillar['icon'] }}"/>
                    </svg>
                </div>
                <h3 class="text-sm font-extrabold text-ink">{{ $pillar['title'] }}</h3>
                <p class="text-xs text-muted leading-relaxed">{{ $pillar['desc'] }}</p>
            </div>
        @endforeach
    </div>
</section>

{{-- Promotional Split Banner: Jual Motor & Tukar Tambah --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="relative overflow-hidden rounded-[20px] bg-[#0F172A] text-white shadow-md grid grid-cols-1 lg:grid-cols-12 items-stretch">
        <div class="lg:col-span-7 bg-gradient-to-r from-[#0F172A] via-[#0F172A] to-[#1E3A8A] p-7 sm:p-10 lg:p-12 flex flex-col justify-center items-start gap-4 z-10">
            <span class="text-xs font-extrabold uppercase tracking-wider text-gold">CASH INSTAN &amp; TRADE-IN</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                Mau Jual Motor Lama atau Tukar Tambah?
            </h2>
            <p class="text-sm sm:text-base text-blue-100/85 leading-relaxed max-w-xl">
                Dapatkan penilaian harga yang transparan dan adil dari tim showroom kami. Pencairan tunai langsung di hari yang sama atau tukar tambah langsung dengan unit ready pilihan di showroom.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a
                    href="{{ route('public.sell.index') }}"
                    class="px-5 py-3 rounded-[10px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold transition shadow-xs"
                >
                    Jual Motor Cash Instan
                </a>
                <a
                    href="{{ route('public.trade-in.index') }}"
                    class="px-5 py-3 rounded-[10px] bg-white hover:bg-navy-light text-navy text-sm font-extrabold transition"
                >
                    Ajukan Tukar Tambah
                </a>
            </div>
        </div>

        <div class="lg:col-span-5 relative min-h-[240px] bg-slate-900">
            <img
                src="{{ asset('images/banners/banner-tradein.jpg') }}"
                alt="Layanan Jual Motor Cash Instan dan Tukar Tambah Sanjaya Motor"
                loading="lazy"
                class="w-full h-full object-cover"
            >
            <div class="hidden lg:block absolute inset-y-0 left-0 w-24 bg-gradient-to-r from-[#1E3A8A] to-transparent"></div>
        </div>
    </div>
</section>
