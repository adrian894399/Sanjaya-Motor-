@extends('layouts.admin')

@section('title', 'Dashboard Ringkasan — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2">
                <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight">Dashboard Ringkasan</h1>
                <span class="px-2 py-0.5 rounded-full bg-[#D3E4FE] text-[#264191] text-[11px] font-bold uppercase tracking-wider">LIVE</span>
            </div>
            <p class="text-sm text-muted mt-0.5">Pantau performa stok unit, trafik leads WA, dan pengajuan pelanggan hari ini</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.dashboard.export-pdf') }}" class="px-4 py-2.5 rounded-[8px] bg-white border border-line text-navy hover:bg-canvas text-xs sm:text-sm font-bold shadow-xs transition">
                Export Ringkasan (PDF)
            </a>
            <a href="{{ route('admin.motorcycles.create') }}" class="px-4 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-bold shadow-sm transition">
                + Tambah Unit Motor
            </a>
        </div>
    </div>

    {{-- 4-Column KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
        <div class="sm-card p-5 flex flex-col justify-between gap-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">TOTAL STOK READY</p>
                    <p class="text-3xl font-extrabold text-[#0B1C30] mt-1">
                        {{ $kpi['ready_count'] }} <span class="text-base font-semibold text-muted">Unit</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-[8px] bg-[#DCE9FF] text-navy flex items-center justify-center font-extrabold text-sm">ST</div>
            </div>
            <p class="text-xs text-muted">Siap tayang &amp; cek fisik di Showroom Sanjaya Motor</p>
        </div>

        <div class="sm-card p-5 flex flex-col justify-between gap-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">UNIT TERJUAL (BULAN INI)</p>
                    <p class="text-3xl font-extrabold text-[#0B1C30] mt-1">
                        {{ $kpi['sold_month'] }} <span class="text-base font-semibold text-muted">Unit</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-[8px] bg-cta-soft text-cta flex items-center justify-center font-extrabold text-sm">SL</div>
            </div>
            <p class="text-xs text-muted">Omzet bulan ini: <strong class="text-navy">Rp {{ number_format($kpi['monthly_revenue'], 0, ',', '.') }}</strong></p>
        </div>

        <div class="sm-card p-5 flex flex-col justify-between gap-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">PENGAJUAN &amp; JADWAL BARU</p>
                    <p class="text-3xl font-extrabold text-cta mt-1">
                        {{ $kpi['pending_submissions'] }} <span class="text-base font-semibold text-muted">Menunggu</span>
                    </p>
                </div>
                <div class="w-11 h-11 rounded-[8px] bg-amber-100 text-gold-ink flex items-center justify-center font-extrabold text-sm">IN</div>
            </div>
            <p class="text-xs text-muted">Termasuk <strong>{{ $kpi['pending_bookings'] }}</strong> jadwal cek unit menunggu konfirmasi</p>
        </div>

        <div class="sm-card p-5 flex flex-col justify-between gap-5">
            <div class="flex items-start justify-between gap-2">
                <div>
                    <p class="text-[11px] font-bold uppercase tracking-wider text-muted">ESTIMASI NILAI STOK</p>
                    <p class="text-xl sm:text-2xl font-extrabold text-[#0B1C30] mt-1">
                        Rp {{ number_format($kpi['ready_asset_value'], 0, ',', '.') }}
                    </p>
                </div>
                <div class="w-11 h-11 rounded-[8px] bg-[#DCE9FF] text-navy flex items-center justify-center font-extrabold text-sm">RP</div>
            </div>
            <p class="text-xs text-muted">Rata-rata <strong>Rp {{ number_format($kpi['avg_unit_price'], 0, ',', '.') }}</strong> / unit</p>
        </div>
    </div>

    {{-- Lower 2-Column Dashboard Grid --}}
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6 items-start">
        <div class="xl:col-span-8 sm-card overflow-hidden">
            <div class="px-5 py-4 border-b border-line flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-extrabold text-[#0B1C30]">Pengajuan &amp; Jadwal Cek Unit Terbaru</h2>
                    <p class="text-xs text-muted mt-0.5">Mencakup pengajuan jual, tukar tambah, kredit, serta jadwal cek unit showroom</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('admin.submissions.index', ['tab' => 'bookings']) }}" class="text-xs font-bold text-ready hover:underline">
                        Jadwal Cek Unit ({{ $kpi['pending_bookings'] }})
                    </a>
                    <a href="{{ route('admin.submissions.index') }}" class="text-xs sm:text-sm font-bold text-navy hover:text-cta">
                        Lihat Semua &rarr;
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                        <tr>
                            <th class="px-4 py-3 font-bold">Pelanggan</th>
                            <th class="px-4 py-3 font-bold">Layanan</th>
                            <th class="px-4 py-3 font-bold">Detail Unit / Jadwal</th>
                            <th class="px-4 py-3 font-bold">Status</th>
                            <th class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/80">
                        @forelse ($recentActivities as $item)
                            <tr class="hover:bg-canvas/70">
                                <td class="px-4 py-3">
                                    <p class="font-bold text-ink">{{ $item['customer_name'] }}</p>
                                    <p class="text-[11px] text-muted">{{ $item['code'] }} &bull; {{ $item['customer_wa'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-md text-[11px] font-bold whitespace-nowrap {{ $item['kind'] === 'booking' ? 'bg-emerald-100 text-ready' : 'bg-navy-light text-navy' }}">
                                        {{ $item['service_label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <p class="font-semibold text-ink">{{ $item['detail_title'] }}</p>
                                    <p class="text-[11px] text-muted">{{ $item['detail_sub'] }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold {{ in_array($item['status'], ['deal', 'confirmed', 'completed'], true) ? 'bg-emerald-100 text-ready' : ($item['status'] === 'pending' ? 'bg-amber-100 text-gold-ink' : 'bg-blue-100 text-navy') }}">
                                        {{ $item['status_label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ $item['detail_url'] }}" class="inline-flex items-center px-2.5 py-1.5 rounded-[8px] border border-line bg-canvas hover:bg-navy-light text-navy text-xs font-bold mr-1 transition">
                                        Detail
                                    </a>
                                    <a
                                        href="https://wa.me/{{ $item['customer_wa'] }}?text={{ rawurlencode($item['wa_text']) }}"
                                        target="_blank"
                                        rel="noopener"
                                        class="inline-flex items-center px-3 py-1.5 rounded-[8px] bg-whatsapp hover:bg-ready text-white text-xs font-bold transition"
                                    >
                                        Chat WA
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada pengajuan atau jadwal cek unit masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @include('admin.partials.dashboard-analytics', [
            'kpi' => $kpi,
            'styleDistribution' => $styleDistribution,
            'waAdmins' => $waAdmins,
            'slotCapacity' => $slotCapacity,
        ])
    </div>

    {{-- CRUD Rating & Ulasan Pelanggan (Sinkron langsung ke Beranda Pembeli) --}}
    @include('admin.testimonials.partials.manager', [
        'testimonials' => $testimonials,
        'showDedicatedLink' => true,
    ])

    @include('admin.testimonials.partials.modals')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-testimonials.js') }}" defer></script>
@endpush
