<div class="space-y-6">
    @foreach ($leasings as $leasing)
        <form action="{{ route('admin.pricing.leasing.update', $leasing) }}" method="POST" class="sm-card overflow-hidden">
            @csrf
            @method('PUT')
            <div class="px-5 py-4 bg-canvas border-b border-line flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded bg-navy text-white text-xs font-extrabold">{{ $leasing->code }}</span>
                        <h2 class="text-base font-extrabold text-[#0B1C30]">{{ $leasing->name }}</h2>
                    </div>
                    <p class="text-xs text-muted mt-1">{{ $leasing->description }}</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <div>
                        <label class="block text-[10px] font-bold uppercase text-muted">Minimal DP (Rp)</label>
                        <input type="number" name="min_dp" value="{{ $leasing->min_dp }}" step="100000" class="w-36 h-9 px-2.5 text-xs font-bold bg-white border border-line rounded-[6px]">
                    </div>
                    <label class="inline-flex items-center gap-2 text-xs font-bold text-ink mt-4 cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" @checked($leasing->is_active) class="accent-[#1E3A8A]">
                        <span>Mitra Aktif</span>
                    </label>
                    <button type="submit" class="mt-4 px-4 py-2 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold cursor-pointer">
                        Simpan {{ $leasing->code }}
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                        <tr>
                            <th class="px-4 py-2.5 font-bold">Tenor (Bulan)</th>
                            <th class="px-4 py-2.5 font-bold">Bunga Flat / Bln (Desimal, mis. 0.0185 = 1.85%)</th>
                            <th class="px-4 py-2.5 font-bold">Biaya Admin (Rp)</th>
                            <th class="px-4 py-2.5 font-bold">Asuransi TLO (Rp)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/80">
                        @foreach ($leasing->tenors as $tenor)
                            <tr>
                                <td class="px-4 py-2.5 font-extrabold text-navy">{{ $tenor->tenor_months }} Bulan</td>
                                <td class="px-4 py-2.5">
                                    <input
                                        type="number"
                                        step="0.0005"
                                        name="tenors[{{ $tenor->id }}][flat_interest_monthly]"
                                        value="{{ number_format($tenor->flat_interest_monthly, 4, '.', '') }}"
                                        class="w-32 h-9 px-2.5 text-xs font-bold bg-canvas border border-line rounded-[6px]"
                                    >
                                    <span class="text-[11px] text-muted ml-1">({{ number_format($tenor->flat_interest_monthly * 100, 2) }}%)</span>
                                </td>
                                <td class="px-4 py-2.5">
                                    <input
                                        type="number"
                                        step="25000"
                                        name="tenors[{{ $tenor->id }}][admin_fee]"
                                        value="{{ $tenor->admin_fee }}"
                                        class="w-36 h-9 px-2.5 text-xs font-bold bg-canvas border border-line rounded-[6px]"
                                    >
                                </td>
                                <td class="px-4 py-2.5">
                                    <input
                                        type="number"
                                        step="10000"
                                        name="tenors[{{ $tenor->id }}][insurance_fee]"
                                        value="{{ $tenor->insurance_fee }}"
                                        class="w-36 h-9 px-2.5 text-xs font-bold bg-canvas border border-line rounded-[6px]"
                                    >
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </form>
    @endforeach
</div>
