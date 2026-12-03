@extends('layouts.app')

@section('title', 'Jual Motor Bekas Cash Instan & Konsinyasi — SANJAYA MOTOR Bandung')

@section('content')
    <section class="bg-navy text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-gold text-gold-ink text-xs font-extrabold uppercase">Cash Instan &amp; Titip Jual</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Jual Motor Cepat &amp; Transparan di Bandung</h1>
            <p class="text-sm text-blue-100 mt-1 max-w-2xl">
                Pilih skema Cash Instan (dana langsung cair setelah cek fisik) atau Titip Showroom (Konsinyasi) untuk nilai jual lebih optimal.
            </p>
        </div>
    </section>

    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-8">
        {{-- Scheme Selection Cards --}}
        <section class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div class="sm-card p-6 border-2 border-line hover:border-cta transition flex flex-col justify-between">
                <div>
                    <span class="px-2.5 py-1 rounded-md bg-cta-soft text-cta text-xs font-extrabold">Dana Cair di Hari yang Sama</span>
                    <h2 class="text-xl font-extrabold text-ink mt-3">Cash Instan (Jual Putus)</h2>
                    <p class="text-sm text-muted mt-1.5 leading-relaxed">
                        Cocok bagi Anda yang butuh dana cepat tanpa menunggu pembeli. Inspeksi fisik dilakukan oleh Tim Penilai Sanjaya Motor dan pelunasan langsung via transfer / tunai.
                    </p>
                    <ul class="mt-3 space-y-1 text-xs font-semibold text-ink">
                        <li>&#10003; Penilaian langsung dan transparan oleh Tim Showroom</li>
                        <li>&#10003; Pencairan dana cepat setelah cek fisik &amp; surat</li>
                        <li>&#10003; Dilengkapi Faktur Pembelian resmi Sanjaya Motor</li>
                    </ul>
                </div>
                <button
                    type="button"
                    data-choose-scheme="sell"
                    class="mt-5 w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold transition cursor-pointer"
                >
                    Pilih Cash Instan (Jual Putus) &darr;
                </button>
            </div>

            <div class="sm-card p-6 border-2 border-line hover:border-navy transition flex flex-col justify-between">
                <div>
                    <span class="px-2.5 py-1 rounded-md bg-navy-light text-navy text-xs font-extrabold">Nilai Jual Lebih Optimal</span>
                    <h2 class="text-xl font-extrabold text-ink mt-3">Titip Showroom (Konsinyasi)</h2>
                    <p class="text-sm text-muted mt-1.5 leading-relaxed">
                        Titipkan motor Anda di etalase strategis Jl. Otista No. 128 Bandung &amp; katalog website kami. Tim pemasaran kami bantu foto, promosi, dan melayani pembeli cash maupun kredit.
                    </p>
                    <ul class="mt-3 space-y-1 text-xs font-semibold text-ink">
                        <li>&#10003; Dipajang di showroom &amp; katalog digital Sanjaya Motor</li>
                        <li>&#10003; Tersedia opsi pembiayaan leasing bagi calon pembeli</li>
                        <li>&#10003; Komisi transparan hanya saat unit laku terjual</li>
                    </ul>
                </div>
                <button
                    type="button"
                    data-choose-scheme="consignment"
                    class="mt-5 w-full py-3 px-4 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-sm font-extrabold transition cursor-pointer"
                >
                    Pilih Titip Showroom (Konsinyasi) &darr;
                </button>
            </div>
        </section>

        @if ($errors->any())
            <div class="p-4 rounded-[12px] bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold">Mohon lengkapi data formulir jual motor:</p>
                <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Submission Form (Tanpa Estimasi Taksiran Otomatis) --}}
        <section id="sell-form-section">
            <form action="{{ route('public.sell.store') }}" method="POST" enctype="multipart/form-data" class="sm-card p-6 sm:p-8 space-y-5">
                @csrf
                <input type="hidden" name="scheme" id="sell-scheme-input" value="{{ old('scheme', 'sell') }}">

                <div class="flex flex-wrap items-center justify-between gap-2 pb-4 border-b border-line">
                    <div>
                        <h2 class="text-lg font-extrabold text-ink">Formulir Spesifikasi Motor Anda</h2>
                        <p class="text-xs text-muted">Lengkapi data motor agar Tim Penilai kami dapat menghubungi Anda dengan penawaran terbaik.</p>
                    </div>
                    <span id="sell-scheme-badge" class="px-3 py-1.5 rounded-full text-xs font-extrabold bg-cta-soft text-cta">
                        Skema: Cash Instan (Jual Putus)
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Merek *</label>
                        <select name="brand" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            <option value="">-- Pilih Merek --</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand }}" @selected(old('brand') === $brand)>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Model / Tipe Motor *</label>
                        <input type="text" name="model" value="{{ old('model') }}" required placeholder="Contoh: Vario 160 ABS, NMAX 155" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Tahun Rakitan *</label>
                        <select name="year" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            @for ($y = now()->year; $y >= 2010; $y--)
                                <option value="{{ $y }}" @selected((int) old('year', 2022) === $y)>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Kilometer (KM) *</label>
                        <input type="number" name="mileage" value="{{ old('mileage', 12000) }}" min="0" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Plat Nomor (Opsional)</label>
                        <input type="text" name="plate_number" value="{{ old('plate_number') }}" placeholder="Contoh: D 4521 XYZ" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold text-ink mb-2">Kondisi Unit &amp; Surat Saat Ini (Opsional)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach ($conditionOptions as $cond)
                            <label class="flex items-start gap-2.5 p-3 rounded-[8px] bg-canvas border border-line hover:border-navy cursor-pointer">
                                <input type="checkbox" name="conditions[]" value="{{ $cond }}" @checked(in_array($cond, old('conditions', []), true)) class="mt-0.5 accent-[#1E3A8A]">
                                <span class="text-xs font-semibold text-ink">{{ $cond }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="pt-3 border-t border-line">
                    @include('public.partials.photo-upload-grid')
                </div>

                <div class="pt-3 border-t border-line grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Nama Pemilik *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp *</label>
                        <input type="tel" name="customer_wa" value="{{ old('customer_wa') }}" required placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Domisili *</label>
                        <input type="text" name="customer_city" value="{{ old('customer_city') }}" required placeholder="Kota Bandung / Cimahi" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Catatan Tambahan / Harga Harapan (Opsional)</label>
                    <textarea name="notes" rows="2" placeholder="Kelengkapan surat, riwayat servis, atau harga yang diharapkan..." class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-xs transition cursor-pointer">
                    Ajukan Penawaran &amp; Dapatkan Tiket #JM
                </button>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('js/sell-calculator.js') }}" defer></script>
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
