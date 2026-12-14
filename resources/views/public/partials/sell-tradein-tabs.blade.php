@props(['activeTab' => 'sell'])

{{-- Clean Hero Banner (tanpa tab navigasi di dalam banner) --}}
<section class="bg-navy text-white py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <span class="inline-block px-3 py-1 rounded-full bg-gold text-gold-ink text-xs font-extrabold uppercase">
            Layanan Jual &amp; Tukar Tambah
        </span>
        <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">
            Jual &amp; Tukar Tambah Motor — Sanjaya Motor Bandung
        </h1>
        <p class="text-sm text-blue-100 mt-1 max-w-2xl">
            Pilih layanan di bawah ini: jual motor langsung secara Cash Instan atau tukar tambah (Trade-In) ke unit ready berkualitas di Showroom Sanjaya Motor Bandung.
        </p>
    </div>
</section>

{{-- 2 Card Navigasi Utama: Jual Motor (Oranye tetap) vs Tukar Tambah (Navy tetap) --}}
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
    <section class="grid grid-cols-1 md:grid-cols-2 gap-5" aria-label="Pilih Layanan Jual atau Tukar Tambah">
        {{-- Card 1: Jual Motor (Cash Instan) — Tombol tetap Oranye --}}
        <div class="sm-card p-6 border-2 transition flex flex-col justify-between {{ $activeTab === 'sell' ? 'border-cta ring-2 ring-cta/15 bg-white' : 'border-line hover:border-cta' }}">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-cta-soft text-cta text-xs font-extrabold">Dana Cair di Hari yang Sama</span>
                    @if ($activeTab === 'sell')
                        <span class="px-2.5 py-0.5 rounded-full bg-cta text-white text-[10px] font-extrabold uppercase">Aktif</span>
                    @endif
                </div>
                <h2 class="text-xl font-extrabold text-ink mt-3">Jual Motor (Cash Instan)</h2>
                <p class="text-sm text-muted mt-1.5 leading-relaxed">
                    Cocok bagi Anda yang ingin menjual motor cepat tanpa menunggu pembeli. Inspeksi fisik dilakukan oleh Tim Penilai Sanjaya Motor dan pelunasan langsung via transfer / tunai.
                </p>
                <ul class="mt-3 space-y-1 text-xs font-semibold text-ink">
                    <li>&#10003; Penilaian langsung dan transparan oleh Tim Showroom</li>
                    <li>&#10003; Pencairan dana cepat setelah cek fisik &amp; surat</li>
                    <li>&#10003; Dilengkapi Faktur Pembelian resmi Sanjaya Motor</li>
                </ul>
            </div>

            <a
                href="{{ $activeTab === 'sell' ? '#sell-form-section' : route('public.sell.index') }}"
                class="mt-5 w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold text-center transition"
            >
                {{ $activeTab === 'sell' ? 'Isi Formulir Jual Motor ↓' : 'Pilih Jual Motor (Cash Instan) →' }}
            </a>
        </div>

        {{-- Card 2: Tukar Tambah (Trade-In) — Tombol tetap Deep Navy --}}
        <div class="sm-card p-6 border-2 transition flex flex-col justify-between {{ $activeTab === 'trade-in' ? 'border-navy ring-2 ring-navy/15 bg-white' : 'border-line hover:border-navy' }}">
            <div>
                <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-1 rounded-md bg-navy-light text-navy text-xs font-extrabold">Upgrade Unit Lebih Mudah</span>
                    @if ($activeTab === 'trade-in')
                        <span class="px-2.5 py-0.5 rounded-full bg-navy text-white text-[10px] font-extrabold uppercase">Aktif</span>
                    @endif
                </div>
                <h2 class="text-xl font-extrabold text-ink mt-3">Tukar Tambah (Trade-In)</h2>
                <p class="text-sm text-muted mt-1.5 leading-relaxed">
                    Tukar motor lama Anda langsung dengan unit ready pilihan di showroom Sanjaya Motor Bandung. Pilih unit incaran beserta fotonya, proses transparan dan praktis.
                </p>
                <ul class="mt-3 space-y-1 text-xs font-semibold text-ink">
                    <li>&#10003; Pilih langsung unit ready incaran bergaransi mesin 30 hari</li>
                    <li>&#10003; Tersedia opsi pelunasan tunai selisih atau konversi DP</li>
                    <li>&#10003; Dilengkapi Faktur Tukar Tambah resmi Sanjaya Motor</li>
                </ul>
            </div>

            <a
                href="{{ $activeTab === 'trade-in' ? '#tradein-form-section' : route('public.trade-in.index') }}"
                class="mt-5 w-full py-3 px-4 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-sm font-extrabold text-center transition"
            >
                {{ $activeTab === 'trade-in' ? 'Isi Formulir Tukar Tambah ↓' : 'Pilih Tukar Tambah (Trade-In) →' }}
            </a>
        </div>
    </section>
</div>
