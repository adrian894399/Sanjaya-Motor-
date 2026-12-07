@extends('layouts.app')

@section('title', 'Info & Simulasi Kredit Multi-Leasing — SANJAYA MOTOR Bandung')

@section('content')
    @php
        $firstRule = $leasingRules->first();
        $initialTenors = $firstRule ? $firstRule->sortedTenors() : [];
        $defaultTenorVal = collect($initialTenors)->firstWhere('tenor', 23)['tenor']
            ?? ($initialTenors[0]['tenor'] ?? 23);
        $formatPct = static fn (float $v): string => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') . '%';
    @endphp

    <section class="bg-navy text-white py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <span class="inline-block px-3 py-1 rounded-full bg-gold text-gold-ink text-xs font-extrabold uppercase">Kalkulator Bunga Flat Transparan</span>
            <h1 class="text-2xl sm:text-3xl font-extrabold mt-2">Simulasi &amp; Pengajuan Kredit Multi-Leasing</h1>
            <p class="text-sm text-blue-100 mt-1 max-w-2xl">
                @if ($leasingRules->isNotEmpty())
                    Bandingkan langsung estimasi cicilan bulanan dari {{ $leasingRules->count() }} mitra leasing resmi ({{ $leasingRules->pluck('nama_leasing')->implode(', ') }}) lalu ajukan secara instan.
                @else
                    Hitung estimasi cicilan motor bekas pilihan Anda bersama tim kredit resmi Sanjaya Motor Bandung.
                @endif
            </p>
        </div>
    </section>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-6 space-y-10">
        @if ($errors->any())
            <div class="p-4 rounded-[12px] bg-red-50 border border-red-200 text-red-800 text-sm">
                <p class="font-bold">Periksa kembali data pengajuan kredit Anda:</p>
                <ul class="list-disc list-inside mt-1 text-xs space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if ($leasingRules->isEmpty())
            <div class="sm-card p-8 text-center space-y-2">
                <p class="text-base font-extrabold text-ink">Belum Ada Mitra Leasing Aktif</p>
                <p class="text-sm text-muted">Saat ini belum ada skema pembiayaan aktif. Silakan hubungi Admin Kredit kami via WhatsApp untuk konsultasi langsung.</p>
            </div>
        @else
            {{-- Interactive Simulator --}}
            <section id="credit-calculator" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
                <div class="lg:col-span-7 space-y-5">
                    {{-- Step 1: Pilih Unit --}}
                    <div class="sm-card p-5">
                        <div class="flex items-center gap-2 mb-3">
                            <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">1</span>
                            <h2 class="text-base font-extrabold text-ink">Pilih Unit Motor Ready</h2>
                        </div>

                        <select id="sim-motor-select" class="w-full h-11 px-3 text-sm font-semibold bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy">
                            @foreach ($motorcycles as $motor)
                                <option value="{{ $motor->id }}" @selected($motor->id === $selectedMotorId)>
                                    {{ $motor->full_name }} ({{ $motor->year }}) — Rp {{ number_format($motor->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>

                        <div id="sim-motor-preview" class="mt-3 p-3 rounded-[10px] bg-canvas border border-line flex items-center gap-3.5">
                            <img id="sim-motor-img" src="" alt="Unit Pilihan" class="w-20 h-14 rounded-[8px] object-cover bg-slate-200 shrink-0">
                            <div class="min-w-0">
                                <p id="sim-motor-name" class="text-sm font-bold text-ink truncate">-</p>
                                <p id="sim-motor-price" class="text-base font-extrabold text-cta tabular-nums">Rp 0</p>
                            </div>
                        </div>
                    </div>

                    {{-- Step 2: Pilih Mitra Leasing --}}
                    <div class="sm-card p-5">
                        <div class="flex items-center justify-between gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">2</span>
                                <h2 class="text-base font-extrabold text-ink">Pilih Mitra Leasing &amp; Bandingkan</h2>
                            </div>
                            <span class="text-[11px] font-semibold text-muted">Estimasi per bulan</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3" id="sim-leasing-cards">
                            @foreach ($leasingRules as $idx => $rule)
                                <button
                                    type="button"
                                    data-leasing-card="{{ $rule->id }}"
                                    class="text-left p-3.5 rounded-[10px] border-2 transition cursor-pointer {{ $idx === 0 ? 'border-cta bg-cta-soft/60' : 'border-line bg-surface hover:border-navy' }}"
                                >
                                    <div class="flex items-start justify-between gap-2">
                                        <span class="text-sm font-extrabold text-navy">{{ $rule->nama_leasing }}</span>
                                        @if ($rule->badge_promo)
                                            <span class="px-2 py-0.5 rounded-[6px] text-[10px] font-extrabold bg-[#FACC15] text-[#713F12] shrink-0">
                                                {{ $rule->badge_promo }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-[11px] text-muted mt-1">
                                        Min DP {{ $formatPct((float) $rule->min_dp_persen) }}
                                        <span class="font-semibold text-ink tabular-nums" data-leasing-min-dp-amount="{{ $rule->id }}"></span>
                                    </p>
                                    <p class="text-[11px] text-muted mt-0.5">
                                        ACC {{ $rule->estimasi_acc }} &bull; Admin Rp {{ number_format($rule->biaya_admin, 0, ',', '.') }}
                                    </p>
                                    <p class="mt-2 text-sm font-extrabold text-cta tabular-nums" data-leasing-mini-price="{{ $rule->id }}">Rp - /bln</p>
                                </button>
                            @endforeach
                        </div>
                    </div>

                    {{-- Step 3: Atur DP & Tenor --}}
                    <div class="sm-card p-5 space-y-4">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-full bg-navy text-white text-xs font-extrabold flex items-center justify-center">3</span>
                            <h2 class="text-base font-extrabold text-ink">Atur Uang Muka (DP) &amp; Tenor</h2>
                        </div>

                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-1 text-xs mb-1.5">
                                <label for="sim-dp-input" class="font-bold text-ink">Uang Muka Murni / DP (Rp)</label>
                                <span id="sim-min-dp-label" class="font-semibold text-muted tabular-nums">Minimal DP: Rp 0</span>
                            </div>
                            <input
                                id="sim-dp-input"
                                type="number"
                                step="100000"
                                class="w-full h-11 px-3.5 text-base font-extrabold text-navy tabular-nums bg-canvas border border-line rounded-[8px] focus:outline-none focus:border-navy"
                            >
                            <input id="sim-dp-range" type="range" step="100000" class="w-full mt-2 accent-[#EA580C]">
                            <div class="flex flex-wrap gap-2 mt-2">
                                <button type="button" data-dp-preset="min" class="px-3 py-1 rounded-md border border-navy/30 bg-navy-light text-navy text-xs font-bold hover:border-navy cursor-pointer">Min DP</button>
                                <button type="button" data-dp-preset="0.20" class="px-3 py-1 rounded-md border border-line text-xs font-bold hover:border-navy cursor-pointer">DP 20%</button>
                                <button type="button" data-dp-preset="0.30" class="px-3 py-1 rounded-md border border-line text-xs font-bold hover:border-navy cursor-pointer">DP 30%</button>
                                <button type="button" data-dp-preset="0.40" class="px-3 py-1 rounded-md border border-line text-xs font-bold hover:border-navy cursor-pointer">DP 40%</button>
                            </div>
                        </div>

                        <div>
                            <p class="text-xs font-bold text-ink mb-2">Pilih Tenor Cicilan (Bulan)</p>
                            <div id="sim-tenor-buttons" class="grid grid-cols-3 sm:grid-cols-5 gap-2">
                                @foreach ($initialTenors as $tenorItem)
                                    <button
                                        type="button"
                                        data-tenor-btn="{{ $tenorItem['tenor'] }}"
                                        class="py-2.5 rounded-[8px] border text-xs sm:text-sm font-extrabold transition cursor-pointer {{ (int) $tenorItem['tenor'] === (int) $defaultTenorVal ? 'bg-navy text-white border-navy' : 'bg-canvas text-ink border-line hover:border-navy' }}"
                                    >
                                        {{ $tenorItem['tenor'] }} bln
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Right Column: Live Summary + Instant Application Form --}}
                <div class="lg:col-span-5 space-y-5 lg:sticky lg:top-24">
                    <div class="sm-card overflow-hidden">
                        <div class="bg-navy px-5 py-4 text-white">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold text-blue-100">Estimasi Angsuran per Bulan</p>
                                <span id="sim-result-badge" class="hidden px-2 py-0.5 rounded bg-gold text-gold-ink text-[10px] font-extrabold"></span>
                            </div>
                            <p id="sim-result-monthly" class="text-3xl font-extrabold text-gold mt-0.5 tabular-nums">Rp 0</p>
                            <p id="sim-result-meta" class="text-xs text-blue-100 mt-1">-</p>
                        </div>
                        <div class="p-5 space-y-2.5 text-xs sm:text-sm">
                            <div class="flex justify-between gap-2"><span class="text-muted">Harga Motor</span><strong id="sim-detail-price" class="text-ink tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between gap-2"><span class="text-muted">Uang Muka Murni (DP)</span><strong id="sim-detail-dp" class="text-ink tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between gap-2"><span class="text-muted">Biaya Admin Leasing</span><strong id="sim-detail-admin" class="text-ink tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between gap-2"><span id="sim-detail-insurance-label" class="text-muted">Asuransi TLO</span><strong id="sim-detail-insurance" class="text-ink tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between gap-2"><span id="sim-detail-provisi-label" class="text-muted">Biaya Provisi</span><strong id="sim-detail-provisi" class="text-ink tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between items-center gap-2 pt-1">
                                <span class="text-muted">Skema Pembayaran Biaya</span>
                                <span id="sim-detail-tdp-mode" class="px-2 py-0.5 rounded bg-navy-light text-navy text-[11px] font-bold">-</span>
                            </div>
                            <div class="flex justify-between gap-2 pt-2 border-t border-line">
                                <span class="font-bold text-ink">Estimasi Total DP Awal (TDP)</span>
                                <strong id="sim-detail-total-dp" class="text-cta font-extrabold tabular-nums">Rp 0</strong>
                            </div>
                            <div class="flex justify-between gap-2"><span class="font-bold text-ink">Pokok Pembiayaan</span><strong id="sim-detail-principal" class="text-navy tabular-nums">Rp 0</strong></div>
                            <div class="flex justify-between gap-2"><span class="text-muted">Suku Bunga Flat / Bulan</span><strong id="sim-detail-interest" class="text-ink tabular-nums">0%</strong></div>

                            <button
                                type="button"
                                id="sim-wa-button"
                                data-open-wa-modal
                                data-wa-context="Halo Admin Kredit Sanjaya Motor Bandung, saya ingin konsultasi simulasi kredit."
                                class="mt-3 w-full py-2.5 px-4 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs sm:text-sm font-bold transition cursor-pointer"
                            >
                                Tanya Admin Kredit via WhatsApp
                            </button>
                        </div>
                    </div>

                    {{-- Form Ajukan Kredit Instan --}}
                    <form action="{{ route('public.credit.store') }}" method="POST" class="sm-card p-5 space-y-3.5">
                        @csrf
                        <input type="hidden" name="target_motorcycle_id" id="form-credit-motor" value="{{ $selectedMotorId }}">
                        <input type="hidden" name="leasing_rule_id" id="form-credit-leasing" value="{{ $firstRule?->id }}">
                        <input type="hidden" name="dp_amount" id="form-credit-dp" value="2500000">
                        <input type="hidden" name="tenor_months" id="form-credit-tenor" value="{{ $defaultTenorVal }}">

                        <div>
                            <h3 class="text-base font-extrabold text-ink">Ajukan Kredit Instan</h3>
                            <p class="text-xs text-muted mt-0.5">Dapatkan nomor tiket prioritas <code>#KR-...</code> untuk diproses Admin Kredit.</p>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-ink mb-1">Nama Lengkap (Sesuai KTP) *</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" required placeholder="Nama lengkap Anda" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-ink mb-1">No. WhatsApp *</label>
                                <input type="tel" name="customer_wa" value="{{ old('customer_wa') }}" required placeholder="08xxxxxxxxxx" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-ink mb-1">Domisili (Kec/Kota) *</label>
                                <input type="text" name="customer_city" value="{{ old('customer_city') }}" required placeholder="Contoh: Antapani, Bandung" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-ink mb-1">Pekerjaan *</label>
                                <input type="text" name="occupation" value="{{ old('occupation') }}" required placeholder="Karyawan / Wiraswasta / PNS" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-ink mb-1">Metode Verifikasi *</label>
                                <select name="verification_method" required class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px]">
                                    <option value="Datang ke Showroom" @selected(old('verification_method') === 'Datang ke Showroom')>Datang ke Showroom</option>
                                    <option value="Survei Rumah" @selected(old('verification_method') === 'Survei Rumah')>Survei Rumah</option>
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="w-full py-3 px-4 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-sm font-extrabold shadow-xs transition cursor-pointer">
                            Kirim Pengajuan Kredit Sekarang
                        </button>
                    </form>
                </div>
            </section>

            @include('public.partials.leasing-education', ['leasingRules' => $leasingRules])
        @endif
    </div>

    <script type="application/json" id="credit-simulator-config">@json($simulatorConfig)</script>
@endsection

@push('scripts')
    <script src="{{ asset('js/credit-simulator.js') }}" defer></script>
@endpush
