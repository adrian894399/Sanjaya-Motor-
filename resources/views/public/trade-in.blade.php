@extends('layouts.app')

@section('title', 'Tukar Tambah Motor (Trade-In) — SANJAYA MOTOR Bandung')

@section('content')
    <section class="bg-navy text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-gold text-gold-ink text-xs font-extrabold uppercase">Upgrade Unit Lebih Mudah</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Tukar Tambah (Trade-In) Motor Bekas</h1>
            <p class="text-sm text-blue-100 mt-1 max-w-2xl">
                Masukkan data motor lama Anda dan pilih unit ready incaran di Sanjaya Motor Bandung. Tim appraisal kami siap membantu penilaian transparan di showroom.
            </p>
        </div>
    </section>

    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
        @if ($errors->any())
            <div class="mb-5 p-4 rounded-[12px] bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold">Periksa kembali data tukar tambah Anda:</p>
                <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('public.trade-in.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf

            {{-- Panel 1: Old Motor Data --}}
            <div class="sm-card p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">1</span>
                    <h2 class="text-base font-extrabold text-ink">Data Motor Lama Anda</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Merek Motor Lama *</label>
                        <select name="old_brand" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            <option value="">-- Pilih Merek --</option>
                            @foreach ($brands as $brand)
                                <option value="{{ $brand }}" @selected(old('old_brand') === $brand)>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Model / Tipe Motor Lama *</label>
                        <input type="text" name="old_model" value="{{ old('old_model') }}" required placeholder="Contoh: Beat Deluxe, Scoopy" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Tahun *</label>
                        <select name="old_year" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            @for ($y = now()->year; $y >= 2010; $y--)
                                <option value="{{ $y }}" @selected((int) old('old_year', 2021) === $y)>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Kilometer (KM) *</label>
                        <input type="number" name="old_mileage" value="{{ old('old_mileage', 15000) }}" min="0" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Plat Nomor (Opsional)</label>
                        <input type="text" name="old_plate_number" value="{{ old('old_plate_number') }}" placeholder="Contoh: D 5120 KBA" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div>
                    <p class="text-xs font-bold text-ink mb-2">Kondisi Motor Lama (Opsional)</p>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5">
                        @foreach ($conditionOptions as $cond)
                            <label class="flex items-start gap-2.5 p-3 rounded-[8px] bg-canvas border border-line hover:border-navy cursor-pointer">
                                <input type="checkbox" name="conditions[]" value="{{ $cond }}" @checked(in_array($cond, old('conditions', []), true)) class="mt-0.5 accent-[#1E3A8A]">
                                <span class="text-xs font-semibold text-ink">{{ $cond }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Panel 2: Target Ready Motorcycle (Visual Modal Picker) --}}
            <div class="sm-card p-6 space-y-4">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">2</span>
                        <h2 class="text-base font-extrabold text-ink">Pilih Unit Ready Incaran</h2>
                    </div>
                    <button
                        type="button"
                        data-open-ti-modal
                        class="px-3.5 py-2 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs font-extrabold transition cursor-pointer"
                    >
                        Pilih / Ganti Motor &darr;
                    </button>
                </div>

                <input type="hidden" id="ti-target-motor-id" name="target_motorcycle_id" value="{{ old('target_motorcycle_id', $selectedMotorId) }}">

                <div
                    role="button"
                    tabindex="0"
                    data-open-ti-modal
                    class="p-4 rounded-[12px] bg-canvas border-2 border-navy/20 hover:border-cta transition flex flex-col sm:flex-row sm:items-center justify-between gap-4 cursor-pointer"
                >
                    <div class="flex items-center gap-4 min-w-0">
                        <img id="ti-target-img" src="" alt="Unit Incaran" class="w-28 h-20 rounded-[10px] object-cover bg-slate-200 shrink-0 border border-line">
                        <div class="min-w-0">
                            <span class="inline-block px-2 py-0.5 rounded bg-emerald-100 text-ready text-[10px] font-extrabold uppercase">UNIT READY TERPILIH</span>
                            <p id="ti-target-name" class="text-sm sm:text-base font-extrabold text-ink truncate mt-1">-</p>
                            <p id="ti-target-meta" class="text-xs text-muted mt-0.5">-</p>
                            <p id="ti-target-price" class="text-lg font-extrabold text-cta mt-0.5">Rp 0</p>
                        </div>
                    </div>
                    <span class="shrink-0 px-4 py-2 rounded-[8px] bg-white border border-line text-xs font-bold text-navy text-center">
                        Buka Pilihan Motor
                    </span>
                </div>

                <div>
                    <p class="text-xs font-bold text-ink mb-2">Opsi Pembayaran Selisih *</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="flex items-center gap-2.5 p-3.5 rounded-[10px] border border-line bg-canvas hover:border-navy cursor-pointer">
                            <input type="radio" name="trade_in_payment" value="Bayar Tunai Selisih" @checked(old('trade_in_payment', 'Bayar Tunai Selisih') === 'Bayar Tunai Selisih') class="accent-[#EA580C]">
                            <div>
                                <p class="text-xs font-extrabold text-ink">Bayar Tunai Selisih</p>
                                <p class="text-[11px] text-muted">Pelunasan selisih cash / transfer</p>
                            </div>
                        </label>
                        <label class="flex items-center gap-2.5 p-3.5 rounded-[10px] border border-line bg-canvas hover:border-navy cursor-pointer">
                            <input type="radio" name="trade_in_payment" value="Konversi DP Kredit" @checked(old('trade_in_payment') === 'Konversi DP Kredit') class="accent-[#EA580C]">
                            <div>
                                <p class="text-xs font-extrabold text-ink">Konversi DP Kredit</p>
                                <p class="text-[11px] text-muted">Motor lama jadi DP via 4 Leasing</p>
                            </div>
                        </label>
                    </div>
                </div>
            </div>

            {{-- Panel 3: Photos & Contact --}}
            <div class="sm-card p-6 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">3</span>
                    <h2 class="text-base font-extrabold text-ink">Foto Motor Lama &amp; Kontak Pemohon</h2>
                </div>

                @include('public.partials.photo-upload-grid')

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Nama Lengkap *</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp *</label>
                        <input type="tel" name="customer_wa" value="{{ old('customer_wa') }}" required placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Domisili *</label>
                        <input type="text" name="customer_city" value="{{ old('customer_city') }}" required placeholder="Bandung / Cimahi" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Catatan (Opsional)</label>
                    <textarea name="notes" rows="2" class="w-full p-2.5 text-sm bg-canvas border border-line rounded-[8px]">{{ old('notes') }}</textarea>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-xs transition cursor-pointer">
                    Ajukan Tukar Tambah &amp; Dapatkan Tiket #TT
                </button>
            </div>
        </form>
    </div>

    @include('public.partials.tradein-motor-modal', ['motorcycles' => $motorcycles, 'brands' => $brands, 'selectedMotorId' => $selectedMotorId])
    <script type="application/json" id="tradein-config">@json($tradeInConfig)</script>
@endsection

@push('scripts')
    <script src="{{ asset('js/trade-in-calculator.js') }}" defer></script>
    <script src="{{ asset('js/photo-upload-preview.js') }}" defer></script>
@endpush
