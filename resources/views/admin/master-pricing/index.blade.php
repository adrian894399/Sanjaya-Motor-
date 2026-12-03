@extends('layouts.admin')

@section('title', 'Master Harga Taksiran & Mitra Leasing — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight">Master Harga Taksiran &amp; Mitra Leasing</h1>
            <p class="text-sm text-muted">Atur harga beli acuan otomatis, potongan kondisi, serta parameter bunga 4 mitra leasing</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('admin.audit.index') }}" class="px-4 py-2.5 rounded-[8px] bg-white border border-line text-navy hover:bg-canvas text-xs sm:text-sm font-bold shadow-xs transition">
                Riwayat Perubahan Aturan
            </a>
            <button type="button" data-open-modal="add-reference-modal" class="px-4 py-2.5 rounded-[8px] bg-cta hover:bg-cta-hover text-white text-xs sm:text-sm font-bold shadow-sm transition cursor-pointer">
                + Tambah Patokan Motor
            </button>
        </div>
    </div>

    {{-- Tab Switcher --}}
    <div class="flex items-center gap-2 border-b border-line">
        <a
            href="{{ route('admin.pricing.index', ['tab' => 'reference']) }}"
            class="px-4 py-2.5 text-sm font-bold border-b-2 transition {{ $tab !== 'leasing' ? 'border-navy text-navy' : 'border-transparent text-muted hover:text-ink' }}"
        >
            Harga Acuan Taksiran Motor
        </a>
        <a
            href="{{ route('admin.pricing.index', ['tab' => 'leasing']) }}"
            class="px-4 py-2.5 text-sm font-bold border-b-2 transition {{ $tab === 'leasing' ? 'border-navy text-navy' : 'border-transparent text-muted hover:text-ink' }}"
        >
            Mitra Leasing &amp; Aturan Cicilan
        </a>
    </div>

    @if ($tab === 'leasing')
        @include('admin.master-pricing.partials.leasing-tab', ['leasings' => $leasings])
    @else
        {{-- Deduction Rules Form (Figma 1:3606) --}}
        <form action="{{ route('admin.pricing.deductions.update') }}" method="POST" class="sm-card p-6 space-y-5">
            @csrf
            @method('PUT')
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#0B1C30]">Aturan Penyesuaian Kondisi Fisik &amp; Legalitas Otomatis</h2>
                    <p class="text-xs text-muted mt-0.5">Kalkulator taksiran web pembeli otomatis memotong harga acuan sesuai aturan aktif ini.</p>
                </div>
                <span class="px-3 py-1 rounded-full bg-navy-light text-navy text-xs font-bold">&bull; Rumus Algoritma Aktif</span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
                @foreach ($deductionRules as $rule)
                    <div class="p-4 rounded-[10px] bg-canvas border border-line space-y-3">
                        <p class="text-xs font-extrabold text-ink">{{ $rule->label }}</p>
                        <div class="grid grid-cols-2 gap-2">
                            <select name="rules[{{ $rule->id }}][deduction_type]" class="h-9 px-2 text-xs bg-white border border-line rounded-[6px]">
                                <option value="fixed" @selected($rule->deduction_type === 'fixed')>Nominal (Rp)</option>
                                <option value="percentage" @selected($rule->deduction_type === 'percentage')>Persen (%)</option>
                            </select>
                            <input
                                type="number"
                                step="0.5"
                                name="rules[{{ $rule->id }}][value]"
                                value="{{ $rule->value }}"
                                class="h-9 px-2.5 text-xs font-extrabold text-cta bg-white border border-line rounded-[6px]"
                            >
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="flex justify-end">
                <button type="submit" class="px-5 py-2.5 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs sm:text-sm font-bold transition cursor-pointer">
                    Simpan Aturan Penyesuaian
                </button>
            </div>
        </form>

        {{-- Reference Price Table --}}
        <div class="sm-card overflow-hidden">
            <form action="{{ route('admin.pricing.index') }}" method="GET" class="p-4 border-b border-line flex flex-wrap items-center justify-between gap-3">
                <input type="search" name="search" value="{{ $search }}" placeholder="Cari tipe motor atau merek..." class="flex-1 min-w-[200px] h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                <div class="flex flex-wrap gap-1.5">
                    <a href="{{ route('admin.pricing.index') }}" class="px-3 py-1.5 rounded-md text-xs font-bold {{ $brand === '' ? 'bg-navy text-white' : 'bg-canvas text-muted' }}">Semua</a>
                    @foreach ($brands as $b)
                        <a href="{{ route('admin.pricing.index', ['brand' => $b]) }}" class="px-3 py-1.5 rounded-md text-xs font-bold {{ $brand === $b ? 'bg-navy text-white' : 'bg-canvas text-muted' }}">{{ $b }}</a>
                    @endforeach
                </div>
            </form>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs sm:text-sm">
                    <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                        <tr>
                            <th class="px-4 py-3 font-bold">Merek &amp; Tipe Motor</th>
                            <th class="px-4 py-3 font-bold">Tahun</th>
                            <th class="px-4 py-3 font-bold">Batas Bawah (Min Rp)</th>
                            <th class="px-4 py-3 font-bold">Batas Atas (Max Rp)</th>
                            <th class="px-4 py-3 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-line/80">
                        @foreach ($referencePrices as $ref)
                            <tr>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded bg-navy-light text-navy text-[10px] font-extrabold uppercase">{{ $ref->brand }}</span>
                                    <p class="font-bold text-ink mt-1">{{ $ref->model_variant }}</p>
                                    <p class="text-[11px] text-muted">{{ $ref->category }}</p>
                                </td>
                                <td class="px-4 py-3 font-bold text-navy">{{ $ref->year }}</td>
                                <td class="px-4 py-3" colspan="2">
                                    <form id="ref-update-{{ $ref->id }}" action="{{ route('admin.pricing.reference.update', $ref) }}" method="POST" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="hidden" name="is_active" value="1">
                                        <input type="number" name="min_price" value="{{ $ref->min_price }}" step="100000" class="w-36 h-9 px-2.5 text-xs font-bold bg-canvas border border-line rounded-[6px]">
                                        <span class="text-muted">–</span>
                                        <input type="number" name="max_price" value="{{ $ref->max_price }}" step="100000" class="w-36 h-9 px-2.5 text-xs font-bold bg-canvas border border-line rounded-[6px]">
                                        <button type="submit" class="px-3 py-1.5 rounded-[6px] bg-navy text-white text-xs font-bold cursor-pointer">Simpan</button>
                                    </form>
                                </td>
                                <td class="px-4 py-3 text-right">
                                    <form action="{{ route('admin.pricing.reference.destroy', $ref) }}" method="POST" onsubmit="return confirm('Hapus patokan harga ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1.5 rounded-[6px] bg-red-50 text-red-700 hover:bg-red-600 hover:text-white text-xs font-bold cursor-pointer">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-line">{{ $referencePrices->links() }}</div>
        </div>
    @endif

    {{-- Modal Add Reference Price --}}
    <div id="add-reference-modal" data-admin-modal class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-surface w-full max-w-md rounded-[12px] border border-line shadow-2xl overflow-hidden">
            <div class="bg-navy px-5 py-4 flex items-center justify-between text-white">
                <h2 class="text-base font-extrabold">Tambah Patokan Harga Acuan Motor</h2>
                <button type="button" data-close-modal class="w-8 h-8 rounded bg-white/10 text-white cursor-pointer">&times;</button>
            </div>
            <form action="{{ route('admin.pricing.reference.store') }}" method="POST" class="p-5 space-y-3.5">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Merek *</label>
                        <select name="brand" required class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px]">
                            @foreach ($brands as $b)<option value="{{ $b }}">{{ $b }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Kategori *</label>
                        <select name="category" required class="w-full h-10 px-2.5 text-sm bg-canvas border border-line rounded-[8px]">
                            @foreach ($styles as $s)<option value="{{ $s }}">{{ $s }}</option>@endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Model / Varian *</label>
                    <input type="text" name="model_variant" required placeholder="Contoh: Vario 160 CBS-ISS" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-ink mb-1">Tahun *</label>
                    <input type="number" name="year" value="2023" min="2005" max="{{ now()->year + 1 }}" required class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Harga Min (Rp) *</label>
                        <input type="number" name="min_price" required step="100000" placeholder="18000000" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-ink mb-1">Harga Max (Rp) *</label>
                        <input type="number" name="max_price" required step="100000" placeholder="20000000" class="w-full h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
                    </div>
                </div>
                <div class="pt-2 flex justify-end gap-2">
                    <button type="button" data-close-modal class="px-4 py-2 rounded-[8px] border border-line text-xs font-bold text-muted cursor-pointer">Batal</button>
                    <button type="submit" class="px-5 py-2 rounded-[8px] bg-cta text-white text-xs font-extrabold cursor-pointer">Simpan Patokan</button>
                </div>
            </form>
        </div>
    </div>
@endsection
