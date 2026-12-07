@php
    $formatPct = static fn (float $v): string => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') . '%';

    $modalDataset = $leasingRules->map(fn ($rule): array => [
        'id' => $rule->id,
        'nama_leasing' => $rule->nama_leasing,
        'badge_promo' => $rule->badge_promo,
        'estimasi_acc' => $rule->estimasi_acc,
        'deskripsi' => $rule->deskripsi,
        'min_dp_persen' => (float) $rule->min_dp_persen,
        'asuransi_persen' => (float) $rule->asuransi_persen,
        'provisi_persen' => (float) $rule->provisi_persen,
        'biaya_admin' => (int) $rule->biaya_admin,
        'biaya_masuk_tdp' => (bool) $rule->biaya_masuk_tdp,
        'maks_usia_motor' => (int) $rule->maks_usia_motor,
        'skema_tenor' => $rule->sortedTenors(),
        'kelebihan_utama' => array_values($rule->kelebihan_utama ?? []),
        'dokumen_syarat' => array_values($rule->dokumen_syarat ?? []),
    ])->values();
@endphp

<section class="pt-4">
    <div class="mb-5">
        <span class="text-xs font-extrabold uppercase tracking-wider text-cta">Mitra Pembiayaan Resmi</span>
        <h2 class="text-xl font-extrabold text-ink mt-0.5">Mengenal {{ $leasingRules->count() }} Mitra Leasing Sanjaya Motor</h2>
        <p class="text-sm text-muted mt-1">Klik salah satu kartu mitra leasing di bawah untuk melihat detail kelebihan, persyaratan dokumen, dan rincian skema tenor resminya.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($leasingRules as $rule)
            @php
                $tenorList = collect($rule->sortedTenors())->pluck('tenor')->implode(', ');
            @endphp
            <div
                role="button"
                tabindex="0"
                data-open-leasing-detail="{{ $rule->id }}"
                class="sm-card p-5 flex flex-col justify-between hover:border-navy hover:shadow-md transition cursor-pointer group text-left"
            >
                <div>
                    <div class="flex items-center justify-between gap-2 flex-wrap">
                        @if ($rule->badge_promo)
                            <span class="px-2.5 py-1 rounded-md bg-[#FACC15] text-[#713F12] text-[11px] font-extrabold">{{ $rule->badge_promo }}</span>
                        @else
                            <span class="px-2.5 py-1 rounded-md bg-navy text-white text-[11px] font-extrabold">Mitra Resmi</span>
                        @endif
                        <span class="text-[11px] font-bold text-ready bg-emerald-50 px-2 py-0.5 rounded-full">Resmi OJK</span>
                    </div>
                    <h3 class="text-base font-extrabold text-ink mt-3 group-hover:text-navy transition">{{ $rule->nama_leasing }}</h3>
                    <p class="text-xs text-muted leading-relaxed mt-1.5">{{ $rule->deskripsi }}</p>

                    <div class="mt-3 pt-3 border-t border-line/70 text-xs space-y-1">
                        <p class="text-muted">Minimal DP: <strong class="text-ink tabular-nums">{{ $formatPct((float) $rule->min_dp_persen) }}</strong> <span class="text-[11px] text-cta font-bold tabular-nums" data-edu-min-dp="{{ $rule->id }}"></span></p>
                        <p class="text-muted">Estimasi ACC: <strong class="text-ink">{{ $rule->estimasi_acc }}</strong></p>
                        <p class="text-muted">Pilihan Tenor: <strong class="text-ink tabular-nums">{{ $tenorList }} bln</strong></p>
                    </div>
                </div>

                <span class="mt-4 w-full py-2 px-3 rounded-[8px] border border-navy text-navy group-hover:bg-navy group-hover:text-white text-center text-xs font-bold transition block">
                    Lihat Detail &amp; Kelebihan &rarr;
                </span>
            </div>
        @endforeach
    </div>
</section>

{{-- Modal Detail Kelebihan Leasing (100% Dinamis dari Database) --}}
<div
    id="leasing-detail-modal"
    class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs"
    role="dialog"
    aria-modal="true"
    aria-labelledby="leasing-detail-title"
>
    <div class="bg-surface w-full max-w-2xl rounded-[14px] border border-line shadow-2xl overflow-hidden max-h-[90vh] flex flex-col">
        <div class="bg-navy px-6 py-4 flex items-center justify-between text-white shrink-0">
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span id="ld-badge-promo" class="px-2.5 py-0.5 rounded bg-gold text-gold-ink text-[11px] font-extrabold">PROMO</span>
                    <span class="text-[11px] font-semibold text-blue-100">Resmi Terdaftar &amp; Diawasi OJK</span>
                </div>
                <h2 id="leasing-detail-title" class="text-lg font-extrabold mt-1">Detail Mitra Leasing</h2>
            </div>
            <button type="button" data-close-leasing-detail class="w-8 h-8 rounded-[8px] bg-white/10 hover:bg-white/20 text-white flex items-center justify-center cursor-pointer">&times;</button>
        </div>

        <div class="p-6 space-y-5 overflow-y-auto text-sm">
            <p id="ld-description" class="text-muted leading-relaxed"></p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Minimal DP</p>
                    <p id="ld-min-dp" class="text-sm font-extrabold text-cta mt-0.5 tabular-nums">-</p>
                    <p id="ld-min-dp-note" class="text-[11px] text-muted mt-0.5 tabular-nums"></p>
                </div>
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Estimasi ACC</p>
                    <p id="ld-approval" class="text-sm font-extrabold text-navy mt-0.5">-</p>
                </div>
                <div class="p-3 rounded-[10px] bg-canvas border border-line">
                    <p class="text-muted font-semibold">Maks. Usia Motor</p>
                    <p id="ld-max-age" class="text-sm font-extrabold text-ink mt-0.5 tabular-nums">-</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="p-4 rounded-[10px] bg-emerald-50/70 border border-ready/25">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-ready mb-2">Kelebihan Utama</h3>
                    <ul id="ld-advantages" class="space-y-1.5 text-xs text-ink"></ul>
                </div>

                <div class="p-4 rounded-[10px] bg-navy-light/60 border border-navy/15">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-navy mb-2">Persyaratan Dokumen Wajib</h3>
                    <ul id="ld-requirements" class="space-y-1.5 text-xs text-ink"></ul>
                </div>
            </div>

            <div class="space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h3 class="text-xs font-extrabold uppercase tracking-wider text-ink">Rincian Skema Tenor &amp; Biaya</h3>
                    <span id="ld-fee-mode-badge" class="px-2.5 py-0.5 rounded-full bg-navy-light text-navy text-[11px] font-bold"></span>
                </div>
                <div class="overflow-x-auto border border-line rounded-[10px]">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-canvas text-muted border-b border-line">
                            <tr>
                                <th class="px-3 py-2 font-bold">Tenor</th>
                                <th class="px-3 py-2 font-bold">Bunga Flat / Bln</th>
                                <th class="px-3 py-2 font-bold">Biaya Admin</th>
                                <th class="px-3 py-2 font-bold">Asuransi TLO</th>
                                <th class="px-3 py-2 font-bold">Provisi</th>
                            </tr>
                        </thead>
                        <tbody id="ld-tenors-body" class="divide-y divide-line/80"></tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-canvas border-t border-line flex flex-wrap items-center justify-end gap-2.5 shrink-0">
            <button type="button" data-close-leasing-detail class="px-4 py-2 rounded-[8px] border border-line bg-white text-xs font-bold text-muted hover:text-ink cursor-pointer">
                Tutup
            </button>
            <button
                type="button"
                id="ld-wa-button"
                data-open-wa-modal
                data-wa-context="Halo Admin Kredit Sanjaya Motor Bandung, saya ingin bertanya tentang kredit leasing."
                class="px-5 py-2 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-extrabold cursor-pointer"
            >
                Tanya Admin Kredit via WA
            </button>
        </div>
    </div>
</div>

<script type="application/json" id="leasing-detail-dataset">@json($modalDataset)</script>
