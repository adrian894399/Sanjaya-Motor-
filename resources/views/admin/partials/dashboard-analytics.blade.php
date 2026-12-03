@php
    $slotPercent = min(100, (int) round(($kpi['ready_count'] / max(1, $slotCapacity)) * 100));
    $barColors = [
        'Matic' => 'bg-[#1E3A8A]',
        'Sport' => 'bg-cta',
        'Bebek' => 'bg-[#00236F]',
        'Off-Road/Trail' => 'bg-[#CEA700]',
    ];
@endphp

<div class="xl:col-span-4 space-y-5">
    <div class="sm-card p-5 space-y-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-base font-extrabold text-[#0B1C30]">Distribusi Stok</h2>
                <p class="text-xs text-muted">Berdasarkan Style / Tipe Motor</p>
            </div>
            <span class="px-2.5 py-1 rounded-md bg-navy-light text-navy text-xs font-bold">Total {{ $kpi['ready_count'] }} Unit</span>
        </div>

        <div class="space-y-3">
            @foreach ($styleDistribution as $item)
                <div class="space-y-1.5">
                    <div class="flex items-center justify-between text-xs sm:text-sm">
                        <span class="font-semibold text-ink">{{ $item['style'] }}</span>
                        <span class="font-extrabold text-muted">{{ $item['count'] }} Unit ({{ $item['percent'] }}%)</span>
                    </div>
                    <div class="h-2.5 rounded-full bg-[#E5EEFF] overflow-hidden">
                        <div class="h-full rounded-full {{ $barColors[$item['style']] ?? 'bg-navy' }}" style="width: {{ $item['percent'] }}%"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="rounded-[12px] bg-[#EFF4FF] border border-blue-100 p-5">
        <div class="bg-white rounded-[10px] p-4 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold">
                <span class="text-muted uppercase">Kapasitas Slot Otista 128</span>
                <span class="text-ink">{{ $slotPercent }}% Terisi</span>
            </div>
            <div class="flex items-center justify-between text-xs">
                <span class="text-muted">{{ $kpi['ready_count'] }} / {{ $slotCapacity }} Slot Terpakai</span>
                <span class="font-bold text-cta">Sisa {{ max(0, $slotCapacity - $kpi['ready_count']) }} Slot</span>
            </div>
            <div class="h-2 rounded-full bg-[#E5EEFF] overflow-hidden">
                <div class="h-full rounded-full bg-navy" style="width: {{ $slotPercent }}%"></div>
            </div>
        </div>
    </div>

    <div class="sm-card p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-sm font-extrabold text-[#0B1C30]">Statistik Klik Leads Admin WA</h2>
            <span class="text-xs font-bold text-ready">{{ number_format($kpi['total_wa_clicks'], 0, ',', '.') }} total</span>
        </div>
        <div class="space-y-2.5">
            @foreach ($waAdmins as $wa)
                <div class="flex items-center justify-between text-xs p-2.5 rounded-[8px] bg-canvas border border-line/70">
                    <div>
                        <p class="font-bold text-ink">{{ $wa->name }}</p>
                        <p class="text-[11px] text-muted">{{ $wa->division }}</p>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-ready font-extrabold">
                        {{ $wa->total_clicks }} klik
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</div>
