@php
    $trustPillars = [
        [
            'image' => 'images/benefits/gratis-helm-oli.jpg',
            'badge' => 'BONUS PEMBELIAN',
            'title' => 'Gratis Helm + Oli',
            'desc' => 'Bonus Helm Exclusive & Gratis Oli Federal untuk setiap pembelian unit secara cash maupun kredit.',
        ],
        [
            'image' => 'images/benefits/kios-samsat.jpg',
            'badge' => '5 MENIT JADI',
            'title' => 'Kios Samsat',
            'desc' => 'Perpanjangan STNK & bayar pajak kendaraan se-Jawa Barat langsung di Kios Samsat Sanjaya Motor.',
        ],
        [
            'image' => 'images/benefits/service-garansi.jpg',
            'badge' => '3 BLN • 6X SERVICE',
            'title' => 'Service + Garansi',
            'desc' => 'Bergaransi mesin resmi 3 bulan plus service gratis 6 kali agar performa motor selalu prima.',
        ],
        [
            'image' => 'images/benefits/dana-tunai.jpg',
            'badge' => 'SOLUSI DANA',
            'title' => 'Dana Tunai',
            'desc' => 'Beli cash kurang dana 30% bisa dicicil 1–3 bulan, serta tersedia fasilitas dana tunai jaminan BPKB.',
        ],
    ];
@endphp

{{-- 4-Column Visual Benefit Cards: Kenapa Pilih Sanjaya Motor? --}}
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-16">
    <div class="text-center max-w-2xl mx-auto mb-8">
        <p class="text-xs font-extrabold uppercase tracking-wider text-cta">JAMINAN KUALITAS SEJAK 1981</p>
        <h2 class="text-2xl sm:text-3xl font-extrabold text-ink mt-1">Kenapa Pilih Sanjaya Motor?</h2>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ($trustPillars as $pillar)
            <article class="sm-card group overflow-hidden flex flex-col hover:shadow-md hover:border-navy/30 transition duration-200">
                <div class="relative aspect-[4/3] bg-[#00288A] overflow-hidden border-b border-line/70">
                    <img
                        src="{{ asset($pillar['image']) }}"
                        alt="{{ $pillar['title'] }} — Sanjaya Motor Bandung"
                        loading="lazy"
                        class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300"
                    >
                </div>
                <div class="p-5 flex flex-col gap-1.5 flex-1">
                    <span class="w-fit px-2 py-0.5 rounded-full bg-navy-light text-navy text-[10px] font-extrabold uppercase tracking-wider">
                        {{ $pillar['badge'] }}
                    </span>
                    <h3 class="text-base font-extrabold text-ink mt-0.5">{{ $pillar['title'] }}</h3>
                    <p class="text-xs sm:text-sm text-muted leading-relaxed">{{ $pillar['desc'] }}</p>
                </div>
            </article>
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
