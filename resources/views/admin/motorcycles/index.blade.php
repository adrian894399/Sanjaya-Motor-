@extends('layouts.admin')

@section('title', 'Manajemen Stok Motor — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-cta">&bull; INVENTARISASI TERPUSAT</p>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight mt-0.5">Manajemen Stok Motor</h1>
            <p class="text-sm text-muted">Kelola unit ready, foto katalog, status terjual, dan cetak faktur penjualan</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.motorcycles.export') }}" class="px-4 py-2.5 rounded-[8px] bg-white border border-line text-navy hover:bg-canvas text-xs sm:text-sm font-bold shadow-xs transition">
                Export Laporan Stok (Excel)
            </a>
            <button
                type="button"
                data-open-import-modal
                class="px-4 py-2.5 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs sm:text-sm font-bold shadow-xs transition cursor-pointer"
            >
                Import Excel
            </button>
            <a href="{{ route('admin.motorcycles.create') }}" class="px-4 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-bold shadow-sm transition">
                + Tambah Unit Motor
            </a>
        </div>
    </div>

    @if (session('import_summary'))
        @php $imp = session('import_summary'); @endphp
        <div class="sm-card p-4 border-l-4 border-navy bg-navy-light/40 space-y-2">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <p class="text-xs sm:text-sm font-extrabold text-navy">Ringkasan Hasil Import Massal</p>
                <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold">
                    <span class="px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-800">+{{ $imp['created'] }} Unit Baru</span>
                    <span class="px-2.5 py-0.5 rounded-full bg-blue-100 text-navy">{{ $imp['updated'] }} Diperbarui</span>
                    @if ($imp['photos_attached'] > 0)
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-900">{{ $imp['photos_attached'] }} Foto Terpasang ({{ $imp['units_with_photos'] }} Unit)</span>
                    @endif
                    @if ($imp['skipped'] > 0)
                        <span class="px-2.5 py-0.5 rounded-full bg-red-100 text-red-700">{{ $imp['skipped'] }} Dilewati</span>
                    @endif
                </div>
            </div>
            @if (! empty($imp['errors']))
                <details class="text-xs text-red-800 bg-red-50/80 border border-red-200 rounded-[8px] p-3">
                    <summary class="font-bold cursor-pointer">Lihat {{ count($imp['errors']) }} catatan baris yang dilewati</summary>
                    <ul class="list-disc list-inside mt-2 space-y-0.5 max-h-40 overflow-y-auto">
                        @foreach ($imp['errors'] as $errLine)
                            <li>{{ $errLine }}</li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    @endif

    {{-- 3 KPI Strip --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="sm-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase text-muted">TOTAL UNIT READY</p>
                <p class="text-2xl font-extrabold text-[#0B1C30] mt-1">{{ $stats['ready_count'] }} <span class="text-sm font-semibold text-muted">Unit</span></p>
            </div>
            <span class="w-11 h-11 rounded-[10px] bg-navy-light text-navy font-extrabold flex items-center justify-center">RD</span>
        </div>

        <div class="sm-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase text-muted">UNIT TERJUAL BULAN INI</p>
                <p class="text-2xl font-extrabold text-[#0B1C30] mt-1">{{ $stats['sold_month'] }} <span class="text-sm font-semibold text-muted">Unit</span></p>
            </div>
            <span class="w-11 h-11 rounded-[10px] bg-cta-soft text-cta font-extrabold flex items-center justify-center">TJ</span>
        </div>

        <div class="sm-card p-5 flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase text-muted">TOTAL NILAI STOK READY</p>
                <p class="text-xl sm:text-2xl font-extrabold text-cta mt-1">Rp {{ number_format($stats['asset_value'], 0, ',', '.') }}</p>
            </div>
            <span class="w-11 h-11 rounded-[10px] bg-navy-light text-navy font-extrabold flex items-center justify-center">RP</span>
        </div>
    </div>

    {{-- Filter Bar & Table --}}
    <div class="sm-card overflow-hidden">
        <form action="{{ route('admin.motorcycles.index') }}" method="GET" class="p-4 border-b border-line flex flex-wrap items-center gap-2.5">
            <input
                type="search"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="Cari nama motor, plat nomor, warna..."
                class="flex-1 min-w-[200px] h-10 px-3.5 text-sm bg-canvas border border-line rounded-[8px]"
            >
            <select name="brand" class="h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                <option value="">Semua Merek</option>
                @foreach ($brands as $brand)
                    <option value="{{ $brand }}" @selected($filters['brand'] === $brand)>{{ $brand }}</option>
                @endforeach
            </select>
            <select name="style" class="h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                <option value="">Semua Style</option>
                @foreach ($styles as $style)
                    <option value="{{ $style }}" @selected($filters['style'] === $style)>{{ $style }}</option>
                @endforeach
            </select>
            <select name="status" class="h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                <option value="all" @selected($filters['status'] === 'all')>Semua Status</option>
                <option value="ready" @selected($filters['status'] === 'ready')>Ready</option>
                <option value="sold" @selected($filters['status'] === 'sold')>Terjual</option>
                <option value="trashed" @selected($filters['status'] === 'trashed')>Arsip Dihapus ({{ $stats['trashed_count'] ?? 0 }})</option>
            </select>
            <button type="submit" class="h-10 px-4 rounded-[8px] bg-navy text-white text-xs font-bold cursor-pointer">Filter</button>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                    <tr>
                        <th class="px-4 py-3 font-bold">Unit Motor</th>
                        <th class="px-4 py-3 font-bold">Merek &amp; Style</th>
                        <th class="px-4 py-3 font-bold">Tahun &amp; KM</th>
                        <th class="px-4 py-3 font-bold">Harga Jual</th>
                        <th class="px-4 py-3 font-bold">Status</th>
                        <th class="px-4 py-3 font-bold text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/80">
                    @forelse ($motorcycles as $unit)
                        @php $isReady = $unit->status === \App\Models\Motorcycle::STATUS_READY; @endphp
                        <tr class="hover:bg-canvas/70">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $unit->primary_photo_url }}" alt="{{ $unit->full_name }}" class="w-14 h-11 rounded-[8px] object-cover bg-slate-100 shrink-0 {{ $isReady ? '' : 'grayscale opacity-75' }}">
                                    <div>
                                        <p class="font-bold text-ink">{{ $unit->full_name }}</p>
                                        <p class="text-[11px] text-muted">{{ $unit->color }} &bull; {{ $unit->plate_number }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-block px-2 py-0.5 rounded bg-navy-light text-navy text-[11px] font-bold">{{ $unit->brand }}</span>
                                <span class="inline-block px-2 py-0.5 rounded bg-slate-100 text-muted text-[11px] font-semibold mt-1">{{ $unit->style }}</span>
                            </td>
                            <td class="px-4 py-3">
                                <p class="font-bold text-ink">{{ $unit->year }}</p>
                                <p class="text-[11px] text-muted">{{ $unit->mileage > 0 ? number_format($unit->mileage, 0, ',', '.') . ' km' : '-' }}</p>
                            </td>
                            <td class="px-4 py-3 font-extrabold {{ $isReady ? 'text-cta' : 'text-sold' }}">
                                {{ $unit->price > 0 ? 'Rp ' . number_format($unit->price, 0, ',', '.') : 'Terjual' }}
                            </td>
                            <td class="px-4 py-3">
                                @if ($unit->trashed())
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-red-100 text-red-700">
                                        &bull; DIHAPUS
                                    </span>
                                    <p class="text-[10px] text-muted mt-1">{{ $unit->deleted_at?->format('d/m/Y H:i') }}</p>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $isReady ? 'bg-blue-50 text-navy' : 'bg-slate-200 text-sold' }}">
                                        &bull; {{ $isReady ? 'READY' : 'TERJUAL' }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center justify-end gap-1.5 flex-wrap">
                                    @if ($unit->trashed())
                                        <form action="{{ route('admin.motorcycles.restore', $unit) }}" method="POST" onsubmit="return confirm('Pulihkan unit {{ $unit->full_name }} ({{ $unit->plate_number }}) kembali ke stok aktif?');">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-[6px] bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-extrabold transition cursor-pointer">
                                                Pulihkan
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('admin.motorcycles.edit', $unit) }}" class="px-2.5 py-1.5 rounded-[6px] bg-navy-light text-navy hover:bg-navy hover:text-white text-xs font-bold transition">
                                            Edit
                                        </a>

                                        @if ($isReady)
                                            <button
                                                type="button"
                                                data-open-sold-modal
                                                data-sold-action="{{ route('admin.motorcycles.sold', $unit) }}"
                                                data-unit-id="{{ $unit->id }}"
                                                data-unit-name="{{ $unit->full_name }} ({{ $unit->year }} — {{ $unit->plate_number }})"
                                                data-unit-price="{{ $unit->price }}"
                                                class="px-3 py-1.5 rounded-[6px] bg-cta hover:bg-cta-hover text-white text-xs font-extrabold transition cursor-pointer"
                                            >
                                                Terjual
                                            </button>
                                        @else
                                            @if ($unit->saleTransaction)
                                                <a href="{{ route('admin.transactions.invoice', $unit->saleTransaction) }}" class="px-3 py-1.5 rounded-[6px] bg-navy hover:bg-navy-dark text-white text-xs font-bold transition">
                                                    Faktur
                                                </a>
                                            @endif
                                            <button
                                                type="button"
                                                data-open-revert-sold-modal
                                                data-revert-action="{{ route('admin.motorcycles.revert-sold', $unit) }}"
                                                data-revert-name="{{ $unit->full_name }}"
                                                data-revert-meta="Tahun {{ $unit->year }} • Plat {{ $unit->plate_number ?: '-' }} • {{ $unit->color }}"
                                                data-revert-invoice="{{ $unit->saleTransaction?->invoice_number ?? '' }}"
                                                class="px-2.5 py-1.5 rounded-[6px] bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white text-xs font-bold transition cursor-pointer"
                                            >
                                                Kembalikan Ready
                                            </button>
                                        @endif

                                        <button
                                            type="button"
                                            data-open-delete-modal
                                            data-delete-action="{{ route('admin.motorcycles.destroy', $unit) }}"
                                            data-delete-name="{{ $unit->full_name }}"
                                            data-delete-meta="Tahun {{ $unit->year }} • Plat {{ $unit->plate_number ?: '-' }} • {{ $unit->color }}"
                                            class="px-2.5 py-1.5 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold transition cursor-pointer"
                                        >
                                            Hapus
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-muted">Tidak ada unit motor ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-line">
            {{ $motorcycles->links() }}
        </div>
    </div>

    @include('admin.motorcycles.partials.sold-modal', ['webSubmissions' => $webSubmissions])
    @include('admin.motorcycles.partials.import-modal')
    @include('admin.motorcycles.partials.delete-modal')
    @include('admin.motorcycles.partials.revert-sold-modal')
    <script type="application/json" id="sold-submissions-data">@json($webSubmissions)</script>
@endsection

@push('scripts')
    <script src="{{ asset('js/admin-sold-modal.js') }}" defer></script>
    <script src="{{ asset('js/admin-import-modal.js') }}" defer></script>
    <script src="{{ asset('js/admin-delete-modal.js') }}" defer></script>
    <script src="{{ asset('js/admin-revert-sold-modal.js') }}" defer></script>
@endpush
