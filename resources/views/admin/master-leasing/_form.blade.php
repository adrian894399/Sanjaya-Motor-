@php
    $isEdit = $leasingRule->exists;

    $rawTenors = old('skema_tenor', $leasingRule->sortedTenors());
    if (! is_array($rawTenors) || count($rawTenors) === 0) {
        $rawTenors = [
            ['tenor' => 11, 'bunga' => 1.75],
            ['tenor' => 23, 'bunga' => 1.85],
            ['tenor' => 35, 'bunga' => 1.95],
        ];
    }

    $rawKelebihan = old('kelebihan_utama', $leasingRule->kelebihan_utama ?? []);
    if (! is_array($rawKelebihan) || count($rawKelebihan) === 0) {
        $rawKelebihan = [''];
    }

    $rawDokumen = old('dokumen_syarat', $leasingRule->dokumen_syarat ?? []);
    if (! is_array($rawDokumen) || count($rawDokumen) === 0) {
        $rawDokumen = [''];
    }

    $isActiveChecked = filter_var(old('is_active', $leasingRule->is_active ?? true), FILTER_VALIDATE_BOOLEAN);
    $biayaTdpChecked = filter_var(old('biaya_masuk_tdp', $leasingRule->biaya_masuk_tdp ?? true), FILTER_VALIDATE_BOOLEAN);
@endphp

<div class="space-y-6">
    {{-- Back Link & Page Title --}}
    <div>
        <a
            href="{{ route('admin.master-leasing.index') }}"
            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#1E3A8A] hover:underline"
        >
            <span>&larr;</span>
            <span>Kembali ke Master Leasing</span>
        </a>
        <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#0B1C30] tracking-tight mt-2">
            {{ $isEdit ? 'Edit Mitra Leasing: ' . $leasingRule->nama_leasing : 'Tambah Mitra Leasing Baru' }}
        </h1>
        <p class="text-sm text-muted mt-0.5">
            Atur profil mitra pembiayaan, parameter bunga flat, DP minimal, serta kelebihan &amp; persyaratan dokumen kredit.
        </p>
    </div>

    <form
        action="{{ $isEdit ? route('admin.master-leasing.update', $leasingRule) : route('admin.master-leasing.store') }}"
        method="POST"
        id="master-leasing-form"
        class="space-y-6"
    >
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        {{-- 2-Column 50% / 50% Layout --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
            {{-- LEFT COLUMN: Card 1 & Card 2 --}}
            <div class="space-y-6">
                {{-- Card 1: Profil & Informasi Mitra --}}
                <section class="bg-white rounded-[12px] border border-line p-6 shadow-2xs space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-line">
                        <span class="w-8 h-8 rounded-[8px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3"/>
                            </svg>
                        </span>
                        <h2 class="text-base font-extrabold text-[#0B1C30]">Profil &amp; Informasi Mitra</h2>
                    </div>

                    <div class="space-y-4">
                        <div>
                            <label for="nama_leasing" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Nama Mitra Leasing <span class="text-red-600">*</span>
                            </label>
                            <input
                                id="nama_leasing"
                                name="nama_leasing"
                                type="text"
                                required
                                value="{{ old('nama_leasing', $leasingRule->nama_leasing) }}"
                                placeholder="Contoh: ADIRA Finance"
                                class="w-full h-11 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink placeholder:text-muted focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100 transition"
                            >
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="badge_promo" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                    Badge Promo
                                </label>
                                <input
                                    id="badge_promo"
                                    name="badge_promo"
                                    type="text"
                                    value="{{ old('badge_promo', $leasingRule->badge_promo) }}"
                                    placeholder="Contoh: Bunga Ringan"
                                    class="w-full h-11 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink placeholder:text-muted focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100 transition"
                                >
                            </div>

                            <div>
                                <label for="estimasi_acc" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                    Estimasi ACC <span class="text-red-600">*</span>
                                </label>
                                <input
                                    id="estimasi_acc"
                                    name="estimasi_acc"
                                    type="text"
                                    required
                                    value="{{ old('estimasi_acc', $leasingRule->estimasi_acc ?? '1 - 2 Hari Kerja') }}"
                                    placeholder="Contoh: 1 - 2 Hari Kerja"
                                    class="w-full h-11 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink placeholder:text-muted focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100 transition"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="deskripsi" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Deskripsi Singkat Leasing
                            </label>
                            <textarea
                                id="deskripsi"
                                name="deskripsi"
                                rows="3"
                                placeholder="Jaringan pembiayaan nasional dengan pilihan tenor fleksibel dan asuransi TLO menyeluruh..."
                                class="w-full px-3.5 py-2.5 text-sm bg-white border border-line rounded-[8px] text-ink placeholder:text-muted focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100 transition"
                            >{{ old('deskripsi', $leasingRule->deskripsi) }}</textarea>
                            <p class="text-[11px] text-muted mt-1">Ditampilkan pada kartu mitra &amp; pop-up detail di halaman publik <code>/info-kredit</code>.</p>
                        </div>

                        {{-- Toggle Status Aktif --}}
                        <div class="flex items-center justify-between gap-4 pt-2 border-t border-line/70">
                            <div>
                                <p class="text-sm font-bold text-ink">Status Mitra Aktif</p>
                                <p class="text-xs text-muted">Tampilkan mitra ini di kalkulator kredit publik</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer shrink-0">
                                <input type="hidden" name="is_active" value="0">
                                <input
                                    type="checkbox"
                                    name="is_active"
                                    value="1"
                                    @checked($isActiveChecked)
                                    class="sr-only peer"
                                >
                                <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-200 rounded-full peer peer-checked:bg-[#1E3A8A] after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                            </label>
                        </div>
                    </div>
                </section>

                {{-- Card 2: Parameter Biaya & Batas Kredit --}}
                <section class="bg-white rounded-[12px] border border-line p-6 shadow-2xs space-y-5">
                    <div class="flex items-center gap-2.5 pb-4 border-b border-line">
                        <span class="w-8 h-8 rounded-[8px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                            </svg>
                        </span>
                        <h2 class="text-base font-extrabold text-[#0B1C30]">Parameter Biaya &amp; Batas Kredit</h2>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="min_dp_persen" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Minimal DP <span class="text-red-600">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <input
                                    id="min_dp_persen"
                                    name="min_dp_persen"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    max="90"
                                    required
                                    value="{{ old('min_dp_persen', $leasingRule->min_dp_persen ?? 15) }}"
                                    class="w-full h-11 pl-3.5 pr-11 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <span class="absolute right-3.5 text-xs font-extrabold text-muted">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="asuransi_persen" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Asuransi TLO <span class="text-red-600">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <input
                                    id="asuransi_persen"
                                    name="asuransi_persen"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    max="50"
                                    required
                                    value="{{ old('asuransi_persen', $leasingRule->asuransi_persen ?? 2.5) }}"
                                    class="w-full h-11 pl-3.5 pr-11 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <span class="absolute right-3.5 text-xs font-extrabold text-muted">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="provisi_persen" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Biaya Provisi <span class="text-red-600">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <input
                                    id="provisi_persen"
                                    name="provisi_persen"
                                    type="number"
                                    step="0.01"
                                    min="0"
                                    max="50"
                                    required
                                    value="{{ old('provisi_persen', $leasingRule->provisi_persen ?? 1.0) }}"
                                    class="w-full h-11 pl-3.5 pr-11 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <span class="absolute right-3.5 text-xs font-extrabold text-muted">%</span>
                            </div>
                        </div>

                        <div>
                            <label for="biaya_admin" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Biaya Admin <span class="text-red-600">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-xs font-extrabold text-muted">Rp</span>
                                <input
                                    id="biaya_admin"
                                    name="biaya_admin"
                                    type="number"
                                    step="10000"
                                    min="0"
                                    required
                                    value="{{ old('biaya_admin', $leasingRule->biaya_admin ?? 750000) }}"
                                    class="w-full h-11 pl-10 pr-3.5 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                            </div>
                        </div>

                        <div class="sm:col-span-2">
                            <label for="maks_usia_motor" class="block text-xs sm:text-sm font-bold text-ink mb-1.5">
                                Maks. Usia Motor <span class="text-red-600">*</span>
                            </label>
                            <div class="relative flex items-center">
                                <input
                                    id="maks_usia_motor"
                                    name="maks_usia_motor"
                                    type="number"
                                    min="1"
                                    max="30"
                                    required
                                    value="{{ old('maks_usia_motor', $leasingRule->maks_usia_motor ?? 10) }}"
                                    class="w-full h-11 pl-3.5 pr-16 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <span class="absolute right-3.5 text-xs font-extrabold text-muted">Tahun</span>
                            </div>
                        </div>
                    </div>

                    {{-- Highlighted Light-Blue Info Box for biaya_masuk_tdp --}}
                    <div class="rounded-[10px] bg-[#EFF6FF] border border-[#BFDBFE] p-4 flex items-start justify-between gap-4">
                        <div class="space-y-1">
                            <p class="text-sm font-extrabold text-[#1E3A8A]">
                                Masukkan Biaya Admin &amp; Asuransi ke Total DP (TDP)
                            </p>
                            <p class="text-xs text-muted leading-relaxed">
                                Jika aktif, biaya admin, asuransi TLO, dan provisi dibayar di awal saat serah terima unit (masuk Total DP). Jika nonaktif, biaya dilebur ke pokok pembiayaan.
                            </p>
                        </div>
                        <label class="relative inline-flex items-center cursor-pointer shrink-0 mt-0.5">
                            <input type="hidden" name="biaya_masuk_tdp" value="0">
                            <input
                                type="checkbox"
                                name="biaya_masuk_tdp"
                                value="1"
                                @checked($biayaTdpChecked)
                                class="sr-only peer"
                            >
                            <div class="w-11 h-6 bg-slate-300 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-blue-200 rounded-full peer peer-checked:bg-[#1E3A8A] after:content-[''] after:absolute after:top-0.5 after:left-0.5 after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:after:translate-x-5"></div>
                        </label>
                    </div>
                </section>
            </div>

            {{-- RIGHT COLUMN: Card 3, Card 4, Card 5 (Dynamic Repeaters) --}}
            <div class="space-y-6">
                {{-- Card 3: Skema Tenor & Bunga Flat --}}
                <section class="bg-white rounded-[12px] border border-line p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-line">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-[8px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </span>
                            <h2 class="text-base font-extrabold text-[#0B1C30]">Skema Tenor &amp; Bunga Flat</h2>
                        </div>
                        <button
                            type="button"
                            id="add-tenor-row"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[8px] border border-[#1E3A8A] text-[#1E3A8A] hover:bg-[#EFF6FF] text-xs font-extrabold transition cursor-pointer shrink-0"
                        >
                            + Tambah Tenor
                        </button>
                    </div>

                    <div class="grid grid-cols-12 gap-3 px-1">
                        <div class="col-span-5 text-xs font-bold text-muted">Tenor (Bulan)</div>
                        <div class="col-span-5 text-xs font-bold text-muted">Bunga Flat (%/Bln)</div>
                        <div class="col-span-2 text-right text-xs font-bold text-muted">Aksi</div>
                    </div>

                    <div id="tenor-repeater-list" class="space-y-2.5" data-next-index="{{ count($rawTenors) }}">
                        @foreach (array_values($rawTenors) as $idx => $row)
                            <div class="repeater-row grid grid-cols-12 gap-3 items-center">
                                <div class="col-span-5">
                                    <input
                                        type="number"
                                        name="skema_tenor[{{ $idx }}][tenor]"
                                        value="{{ $row['tenor'] ?? '' }}"
                                        min="1"
                                        max="120"
                                        required
                                        placeholder="Contoh: 23"
                                        class="w-full h-10 px-3 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>
                                <div class="col-span-5">
                                    <input
                                        type="number"
                                        name="skema_tenor[{{ $idx }}][bunga]"
                                        value="{{ $row['bunga'] ?? '' }}"
                                        step="0.01"
                                        min="0"
                                        max="20"
                                        required
                                        placeholder="Contoh: 1.85"
                                        class="w-full h-10 px-3 text-sm font-bold tabular-nums bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                    >
                                </div>
                                <div class="col-span-2 flex justify-end">
                                    <button
                                        type="button"
                                        data-remove-row
                                        aria-label="Hapus baris tenor"
                                        class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Card 4: Kelebihan Utama Leasing --}}
                <section class="bg-white rounded-[12px] border border-line p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-line">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-[8px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </span>
                            <h2 class="text-base font-extrabold text-[#0B1C30]">Kelebihan Utama Leasing</h2>
                        </div>
                        <button
                            type="button"
                            id="add-kelebihan-row"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[8px] border border-[#1E3A8A] text-[#1E3A8A] hover:bg-[#EFF6FF] text-xs font-extrabold transition cursor-pointer shrink-0"
                        >
                            + Tambah Poin
                        </button>
                    </div>

                    <div id="kelebihan-repeater-list" class="space-y-2.5">
                        @foreach (array_values($rawKelebihan) as $poin)
                            <div class="repeater-row flex items-center gap-2.5">
                                <input
                                    type="text"
                                    name="kelebihan_utama[]"
                                    value="{{ $poin }}"
                                    required
                                    placeholder="Masukkan poin keunggulan leasing..."
                                    class="flex-1 h-10 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <button
                                    type="button"
                                    data-remove-row
                                    aria-label="Hapus poin kelebihan"
                                    class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>

                {{-- Card 5: Persyaratan Dokumen Wajib --}}
                <section class="bg-white rounded-[12px] border border-line p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-line">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-[8px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </span>
                            <h2 class="text-base font-extrabold text-[#0B1C30]">Persyaratan Dokumen Wajib</h2>
                        </div>
                        <button
                            type="button"
                            id="add-dokumen-row"
                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-[8px] border border-[#1E3A8A] text-[#1E3A8A] hover:bg-[#EFF6FF] text-xs font-extrabold transition cursor-pointer shrink-0"
                        >
                            + Tambah Dokumen
                        </button>
                    </div>

                    <div id="dokumen-repeater-list" class="space-y-2.5">
                        @foreach (array_values($rawDokumen) as $dokumen)
                            <div class="repeater-row flex items-center gap-2.5">
                                <input
                                    type="text"
                                    name="dokumen_syarat[]"
                                    value="{{ $dokumen }}"
                                    required
                                    placeholder="Masukkan nama dokumen wajib..."
                                    class="flex-1 h-10 px-3.5 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100"
                                >
                                <button
                                    type="button"
                                    data-remove-row
                                    aria-label="Hapus dokumen syarat"
                                    class="p-2 rounded-[8px] text-red-600 hover:bg-red-50 transition cursor-pointer shrink-0"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>
        </div>

        {{-- Form Action Footer Bar --}}
        <div class="bg-white rounded-[12px] border border-line px-6 py-4 shadow-2xs flex flex-wrap items-center justify-end gap-3">
            <a
                href="{{ route('admin.master-leasing.index') }}"
                class="px-5 py-2.5 rounded-[8px] border border-line bg-white hover:bg-[#F8FAFC] text-sm font-bold text-muted hover:text-ink transition"
            >
                Batal
            </a>
            <button
                type="submit"
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-[8px] bg-[#EA580C] hover:bg-[#C2410C] text-white text-sm font-extrabold shadow-xs transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
                <span>Simpan Aturan Leasing</span>
            </button>
        </div>
    </form>
</div>

@push('scripts')
    <script src="{{ asset('js/master-leasing-form.js') }}" defer></script>
@endpush
