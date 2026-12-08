@extends('layouts.admin')

@section('title', 'Pengajuan Masuk Pelanggan — Admin SANJAYA MOTOR')

@section('content')
    @php
        $tabs = [
            'sell' => ['label' => 'Pengajuan Jual Motor', 'count' => $counts['sell']],
            'trade_in' => ['label' => 'Pengajuan Tukar Tambah', 'count' => $counts['trade_in']],
            'credit' => ['label' => 'Pengajuan Kredit', 'count' => $counts['credit']],
            'bookings' => ['label' => 'Jadwal Cek Unit', 'count' => $counts['bookings']],
        ];
        $statuses = [
            'pending' => 'Menunggu',
            'contacted' => 'Sudah Dihubungi',
            'inspection_scheduled' => 'Jadwal Inspeksi',
            'deal' => 'Deal / Selesai',
            'rejected' => 'Dibatalkan',
        ];
        $editableStatuses = [
            'pending' => 'Menunggu',
            'contacted' => 'Sudah Dihubungi',
            'inspection_scheduled' => 'Jadwal Inspeksi',
            'rejected' => 'Dibatalkan',
        ];
        $bookingStatuses = [
            'pending' => 'Menunggu',
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Batal',
        ];
        $conditionLabelMap = [
            'tax_late' => 'Pajak Telat',
            'tax_dead' => 'Pajak Mati',
            'minor_scratch' => 'Baret Wajar',
            'needs_service' => 'Perlu Servis',
        ];
        $photoLabels = [
            'front' => 'Tampak Depan',
            'rear' => 'Tampak Belakang',
            'side' => 'Tampak Samping',
            'speedometer' => 'Speedometer',
        ];
        $isInvoiceTab = in_array($tab, ['sell', 'trade_in'], true);
    @endphp

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight">Pengajuan Masuk Pelanggan</h1>
            <p class="text-sm text-muted">Kelola permohonan jual motor, tukar tambah, kredit multi-leasing, dan jadwal cek unit showroom</p>
        </div>
        <a href="{{ route('admin.submissions.export', ['tab' => $tab]) }}" class="px-4 py-2.5 rounded-[8px] bg-white border border-line text-navy hover:bg-canvas text-xs sm:text-sm font-bold shadow-xs transition w-fit">
            Export {{ $tab === 'bookings' ? 'Jadwal Cek Unit' : 'Data Pengajuan' }} (Excel)
        </a>
    </div>

    {{-- 4 KPI Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">TOTAL PENGAJUAN &amp; JADWAL</p>
            <p class="text-2xl font-extrabold text-ink mt-1">{{ $counts['sell'] + $counts['trade_in'] + $counts['credit'] + $counts['bookings'] }}</p>
        </div>
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">MENUNGGU RESPON WA</p>
            <p class="text-2xl font-extrabold text-cta mt-1">{{ $counts['pending'] }}</p>
        </div>
        <a href="{{ route('admin.submissions.index', ['tab' => 'bookings']) }}" class="sm-card p-4 hover:border-navy/40 transition block">
            <p class="text-[11px] font-bold uppercase text-muted">JADWAL CEK UNIT AKTIF</p>
            <p class="text-2xl font-extrabold text-navy mt-1">{{ $counts['bookings'] }} <span class="text-xs font-bold text-cta">({{ $counts['pending_bookings'] }} baru)</span></p>
        </a>
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">TOTAL DEAL / SELESAI</p>
            <p class="text-2xl font-extrabold text-ready mt-1">{{ $counts['deal'] }}</p>
        </div>
    </div>

    {{-- Tabs & Filter Card --}}
    <div class="sm-card overflow-hidden">
        <div class="px-4 pt-3 border-b border-line flex items-center gap-2 overflow-x-auto no-scrollbar">
            @foreach ($tabs as $key => $meta)
                <a
                    href="{{ route('admin.submissions.index', ['tab' => $key]) }}"
                    class="shrink-0 inline-flex items-center gap-2 px-4 py-2.5 text-xs sm:text-sm font-bold border-b-2 transition {{ $tab === $key ? 'border-navy text-navy' : 'border-transparent text-muted hover:text-ink' }}"
                >
                    <span>{{ $meta['label'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[11px] {{ $tab === $key ? 'bg-cta text-white' : ($key === 'bookings' && $counts['pending_bookings'] > 0 ? 'bg-emerald-100 text-ready' : 'bg-slate-100 text-muted') }}">
                        {{ $meta['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        <form action="{{ route('admin.submissions.index') }}" method="GET" class="p-4 border-b border-line flex flex-wrap items-center gap-2.5">
            <input type="hidden" name="tab" value="{{ $tab }}">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="{{ $tab === 'bookings' ? 'Cari nama, WA, unit, atau plat...' : 'Cari nama, WA, atau kode tiket...' }}"
                class="flex-1 min-w-[200px] h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]"
            >

            <select name="status" class="h-10 px-3 text-xs sm:text-sm bg-canvas border border-line rounded-[8px]">
                <option value="">Semua Status</option>
                @foreach ($tab === 'bookings' ? $bookingStatuses : $statuses as $stKey => $stLabel)
                    <option value="{{ $stKey }}" @selected($status === $stKey)>{{ $stLabel }}</option>
                @endforeach
            </select>

            @if ($tab === 'credit')
                <select name="leasing" class="h-10 px-3 text-xs sm:text-sm bg-canvas border border-line rounded-[8px]">
                    <option value="">Semua Mitra Leasing</option>
                    @foreach ($leasings as $leasing)
                        <option value="{{ $leasing->code }}" @selected($leasingCode === $leasing->code)>{{ $leasing->name }}</option>
                    @endforeach
                </select>
            @endif

            <button type="submit" class="h-10 px-4 rounded-[8px] bg-navy text-white text-xs font-bold cursor-pointer">Terapkan</button>
        </form>

        @if ($tab === 'bookings')
            @include('admin.submissions.partials.bookings-table')
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                        <tr>
                            <th class="px-4 py-3 font-bold">Tiket &amp; Pemohon</th>
                            <th class="px-4 py-3 font-bold">Detail Unit &amp; Skema</th>
                            <th class="px-4 py-3 font-bold">{{ $tab === 'credit' ? 'Simulasi Cicilan' : 'Info / Kondisi' }}</th>
                            <th class="px-4 py-3 font-bold">Status Proses</th>
                            <th class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/80">
                        @forelse ($submissions as $sub)
                            @php
                                $p = $sub->payload_json ?? [];
                                $rawConditions = array_slice((array) ($p['conditions'] ?? []), 0, 3);
                                $formattedConditions = array_map(fn ($c) => $conditionLabelMap[$c] ?? $c, $rawConditions);
                                $photoItems = [];
                                foreach ((array) ($p['photos'] ?? []) as $slotKey => $relPath) {
                                    if (is_string($relPath) && $relPath !== '') {
                                        $photoItems[] = [
                                            'label' => $photoLabels[$slotKey] ?? ucfirst((string) $slotKey),
                                            'url' => str_starts_with($relPath, 'http') ? $relPath : asset('storage/' . ltrim($relPath, '/')),
                                        ];
                                    }
                                }
                                $unitSummary = $tab === 'trade_in'
                                    ? trim(($p['old_brand'] ?? '') . ' ' . ($p['old_model'] ?? '')) . ' (' . ($p['old_year'] ?? '-') . ')'
                                    : trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? '')) . ' (' . ($p['year'] ?? '-') . ')';
                                $isDealt = $sub->status === \App\Models\Submission::STATUS_DEAL || $sub->transaction !== null;
                            @endphp
                            <tr class="hover:bg-canvas/70">
                                <td class="px-4 py-3">
                                    <span class="text-[11px] font-extrabold text-navy">#{{ $sub->ticket_code }}</span>
                                    <p class="font-bold text-ink">{{ $sub->customer_name }}</p>
                                    <p class="text-[11px] text-muted">{{ $sub->customer_wa }} &bull; {{ $sub->customer_city ?: '-' }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if ($tab === 'credit')
                                        <p class="font-bold text-ink">{{ $sub->targetMotorcycle?->full_name ?? '-' }}</p>
                                        <p class="text-[11px] text-navy font-bold">{{ $p['leasing_name'] ?? '-' }} &bull; DP Rp {{ number_format((int) ($p['dp_amount'] ?? 0), 0, ',', '.') }} &bull; {{ $p['tenor_months'] ?? '-' }} bln</p>
                                        <p class="text-[11px] text-muted">{{ $p['occupation'] ?? '-' }} ({{ $p['verification_method'] ?? '-' }})</p>
                                    @elseif ($tab === 'trade_in')
                                        <p class="font-bold text-ink">Lama: {{ $unitSummary }}</p>
                                        <p class="text-[11px] text-navy font-semibold">&rarr; Incaran: {{ $sub->targetMotorcycle?->full_name ?? '-' }}</p>
                                        <p class="text-[11px] text-muted">Opsi: {{ $p['trade_in_payment'] ?? '-' }}</p>
                                    @else
                                        <p class="font-bold text-ink">{{ $unitSummary }}</p>
                                        <span class="inline-block px-2 py-0.5 rounded bg-cta-soft text-cta text-[11px] font-bold mt-0.5">{{ $p['scheme'] ?? $sub->typeLabel() }}</span>
                                        <p class="text-[11px] text-muted mt-0.5">{{ number_format((int) ($p['mileage'] ?? 0), 0, ',', '.') }} km &bull; Plat {{ $p['plate_number'] ?? '-' }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($tab === 'credit')
                                        <span class="font-bold text-cta">Rp {{ number_format((int) ($p['monthly_installment'] ?? 0), 0, ',', '.') }}/bln</span>
                                    @elseif ($tab === 'trade_in')
                                        <p class="text-xs font-bold text-cta">Target: Rp {{ number_format((int) ($sub->targetMotorcycle?->price ?? ($p['target_unit_price'] ?? 0)), 0, ',', '.') }}</p>
                                        <p class="text-[11px] text-muted">{{ implode(', ', $formattedConditions) ?: 'Menunggu inspeksi' }}</p>
                                    @else
                                        <p class="text-xs text-ink font-semibold">{{ implode(', ', $formattedConditions) ?: 'Menunggu inspeksi fisik' }}</p>
                                        @if (! empty($p['notes']))
                                            <p class="text-[11px] text-muted line-clamp-1">{{ $p['notes'] }}</p>
                                        @endif
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($isInvoiceTab && $isDealt)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-emerald-100 text-ready text-xs font-extrabold whitespace-nowrap">
                                            &#10003; Deal / Selesai
                                        </span>
                                    @else
                                        <form action="{{ route('admin.submissions.status', $sub) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <select name="status" onchange="this.form.submit()" class="h-8 px-2 text-xs font-bold bg-canvas border border-line rounded-[6px]">
                                                @foreach ($isInvoiceTab ? $editableStatuses : $statuses as $stKey => $stLabel)
                                                    <option value="{{ $stKey }}" @selected($sub->status === $stKey)>{{ $stLabel }}</option>
                                                @endforeach
                                            </select>
                                        </form>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                        @if (! empty($photoItems))
                                            <button
                                                type="button"
                                                data-open-photos-modal
                                                data-ticket="#{{ $sub->ticket_code }}"
                                                data-unit="{{ $unitSummary }}"
                                                data-photos="{{ json_encode($photoItems, JSON_UNESCAPED_SLASHES) }}"
                                                class="px-2.5 py-1.5 rounded-[6px] bg-navy-light text-navy hover:bg-navy hover:text-white text-xs font-bold cursor-pointer transition"
                                            >
                                                Foto ({{ count($photoItems) }})
                                            </button>
                                        @endif

                                        <a href="https://wa.me/{{ $sub->customer_wa }}?text={{ rawurlencode('Halo ' . $sub->customer_name . ', terkait tiket #' . $sub->ticket_code . ' di Sanjaya Motor Bandung.') }}" target="_blank" rel="noopener" class="px-2.5 py-1.5 rounded-[6px] bg-whatsapp text-white text-xs font-bold">
                                            Follow Up WA
                                        </a>

                                        @if ($isInvoiceTab)
                                            @if ($sub->transaction)
                                                <a href="{{ route('admin.transactions.invoice', $sub->transaction) }}" class="px-2.5 py-1.5 rounded-[6px] bg-navy text-white text-xs font-bold">
                                                    {{ $tab === 'trade_in' ? 'Faktur Tukar Tambah' : 'Faktur Beli' }}
                                                </a>
                                            @else
                                                <button
                                                    type="button"
                                                    data-open-purchase-modal
                                                    data-sub-type="{{ $sub->type }}"
                                                    data-purchase-action="{{ route('admin.submissions.purchase', $sub) }}"
                                                    data-ticket="#{{ $sub->ticket_code }}"
                                                    data-unit-label="{{ $unitSummary }}"
                                                    data-target-unit="{{ $sub->targetMotorcycle?->full_name ?? '' }}"
                                                    data-target-price="{{ $sub->targetMotorcycle?->price ?? ($p['target_unit_price'] ?? 0) }}"
                                                    data-tradein-payment="{{ $p['trade_in_payment'] ?? '' }}"
                                                    data-party-name="{{ $sub->customer_name }}"
                                                    data-party-wa="{{ $sub->customer_wa }}"
                                                    data-party-city="{{ $sub->customer_city }}"
                                                    data-est-price="{{ $sub->estimated_value ?? 15000000 }}"
                                                    class="px-2.5 py-1.5 rounded-[6px] bg-cta text-white text-xs font-bold cursor-pointer"
                                                >
                                                    {{ $tab === 'trade_in' ? 'Deal & Cetak Faktur' : 'Deal & Faktur Beli' }}
                                                </button>
                                            @endif
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada pengajuan pada kategori ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-line">{{ $submissions->links() }}</div>
        @endif
    </div>

    @include('admin.submissions.partials.purchase-modal')
    @include('admin.submissions.partials.photos-modal')
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-submissions.js') }}" defer></script>
@endpush
