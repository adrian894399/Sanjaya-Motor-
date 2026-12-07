@extends('layouts.admin')

@section('title', 'Master Leasing & Skema Pembiayaan — Admin SANJAYA MOTOR')

@section('content')
    {{-- Page Header & Toolbar --}}
    <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-4">
        <div class="space-y-1 max-w-2xl">
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#0B1C30] tracking-tight leading-tight">
                Master Leasing &amp; Skema Pembiayaan
            </h1>
            <p class="text-sm text-muted">
                Kelola ketentuan minimal DP, suku bunga flat per tenor, asuransi, estimasi ACC, dan syarat dokumen mitra leasing.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <form action="{{ route('admin.master-leasing.index') }}" method="GET" class="relative">
                <svg class="w-4 h-4 text-muted absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z"/>
                </svg>
                <input
                    type="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari mitra leasing..."
                    class="h-10 w-56 sm:w-64 pl-9 pr-3 text-sm bg-white border border-line rounded-[8px] text-ink placeholder:text-muted focus:outline-none focus:border-[#1E3A8A] focus:ring-2 focus:ring-blue-100 transition"
                >
            </form>

            <a
                href="{{ route('admin.master-leasing.logs') }}"
                class="inline-flex items-center gap-2 h-10 px-4 rounded-[8px] bg-white border border-line text-[#1E3A8A] hover:bg-[#EFF6FF] text-xs sm:text-sm font-bold shadow-2xs transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>Riwayat Audit Log</span>
            </a>

            @if ($canManage)
                <a
                    href="{{ route('admin.master-leasing.create') }}"
                    class="inline-flex items-center gap-1.5 h-10 px-4 sm:px-5 rounded-[8px] bg-[#EA580C] hover:bg-[#C2410C] text-white text-xs sm:text-sm font-extrabold shadow-xs transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    <span>+ Tambah Mitra Leasing</span>
                </a>
            @endif
        </div>
    </div>

    @if (! $canManage)
        <div class="p-3.5 rounded-[10px] bg-[#EFF6FF] border border-blue-200 text-[#1E3A8A] text-xs sm:text-sm font-semibold flex items-center gap-2.5">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span>Mode Lihat Saja ({{ auth()->user()?->roleLabel() }}): Anda dapat melihat daftar skema pembiayaan aktif. Perubahan aturan hanya tersedia untuk Owner &amp; Finance.</span>
        </div>
    @endif

    {{-- 4 KPI Summary Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-white border border-line rounded-[12px] p-5 shadow-2xs flex items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Mitra Leasing Aktif</p>
                <p class="text-2xl font-extrabold text-[#0B1C30] tabular-nums">{{ $kpis['active_count'] }} Mitra</p>
                <p class="text-[11px] text-muted">Dari {{ $kpis['total_count'] }} mitra terdaftar</p>
            </div>
            <div class="w-11 h-11 rounded-[10px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M3 10h18M5 6l7-3 7 3M4 10v11m16-11v11M8 14v3m4-3v3m4-3v3"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-line rounded-[12px] p-5 shadow-2xs flex items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Rata-rata Min. DP</p>
                <p class="text-2xl font-extrabold text-[#0B1C30] tabular-nums">{{ $kpis['min_dp_label'] }}</p>
                <p class="text-[11px] text-muted">Rata-rata {{ $kpis['avg_min_dp'] }} dari harga OTR</p>
            </div>
            <div class="w-11 h-11 rounded-[10px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-line rounded-[12px] p-5 shadow-2xs flex items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Pilihan Tenor</p>
                <p class="text-2xl font-extrabold text-[#0B1C30] tabular-nums">{{ $kpis['tenor_range_label'] }}</p>
                <p class="text-[11px] text-muted">{{ $kpis['tenor_unique_count'] }} opsi tenor aktif</p>
            </div>
            <div class="w-11 h-11 rounded-[10px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
        </div>

        <div class="bg-white border border-line rounded-[12px] p-5 shadow-2xs flex items-center justify-between gap-3">
            <div class="space-y-1 min-w-0">
                <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Perubahan Terakhir</p>
                <p class="text-base sm:text-lg font-extrabold text-[#0B1C30] truncate" title="{{ $kpis['last_change_label'] }}">
                    {{ $kpis['last_change_label'] }}
                </p>
                <p class="text-[11px] text-muted truncate" title="{{ $kpis['last_change_sub'] }}">
                    {{ $kpis['last_change_sub'] }}
                </p>
            </div>
            <div class="w-11 h-11 rounded-[10px] bg-[#EFF6FF] text-[#1E3A8A] flex items-center justify-center shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                </svg>
            </div>
        </div>
    </section>

    {{-- Leasing Partner Cards (2-Column Full View) --}}
    @if ($leasingRules->isEmpty())
        <div class="bg-white border border-line rounded-[12px] p-10 text-center space-y-3">
            <p class="text-base font-extrabold text-[#0B1C30]">
                {{ $search !== '' ? 'Tidak ada mitra leasing yang cocok dengan pencarian "' . $search . '"' : 'Belum ada data mitra leasing.' }}
            </p>
            <p class="text-sm text-muted">
                {{ $search !== '' ? 'Coba kata kunci lain atau hapus filter pencarian Anda.' : 'Tambahkan mitra leasing pertama untuk mengaktifkan kalkulator kredit di website publik.' }}
            </p>
            <div class="pt-2 flex items-center justify-center gap-3">
                @if ($search !== '')
                    <a href="{{ route('admin.master-leasing.index') }}" class="px-4 py-2 rounded-[8px] border border-line text-sm font-bold text-[#1E3A8A] hover:bg-[#EFF6FF]">
                        Reset Pencarian
                    </a>
                @endif
                @if ($canManage)
                    <a href="{{ route('admin.master-leasing.create') }}" class="px-5 py-2.5 rounded-[8px] bg-[#EA580C] hover:bg-[#C2410C] text-white text-sm font-extrabold">
                        + Tambah Mitra Leasing
                    </a>
                @endif
            </div>
        </div>
    @else
        <section class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            @foreach ($leasingRules as $rule)
                @php
                    $tenors = $rule->sortedTenors();
                    $kelebihanCount = count($rule->kelebihan_utama ?? []);
                    $dokumenCount = count($rule->dokumen_syarat ?? []);
                    $formatPct = static fn (float $v): string => rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.') . '%';
                @endphp
                <article class="bg-white border {{ $rule->is_active ? 'border-line' : 'border-slate-200 opacity-85' }} rounded-[12px] p-6 shadow-2xs hover:shadow-md hover:border-slate-300 transition flex flex-col justify-between gap-5">
                    <div class="space-y-5">
                        {{-- Card Header: Name, Badge Promo, Toggle --}}
                        <div class="flex items-start justify-between gap-4">
                            <div class="flex items-center gap-2.5 flex-wrap">
                                <h2 class="text-xl font-extrabold text-[#0B1C30] tracking-tight">{{ $rule->nama_leasing }}</h2>
                                @if ($rule->badge_promo)
                                    <span class="px-2.5 py-1 rounded-[6px] bg-[#FACC15] text-[#713F12] text-[11px] font-extrabold tracking-wide">
                                        {{ $rule->badge_promo }}
                                    </span>
                                @endif
                                @if (! $rule->is_active)
                                    <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[11px] font-bold">
                                        Nonaktif
                                    </span>
                                @endif
                            </div>

                            @if ($canManage)
                                <form action="{{ route('admin.master-leasing.toggle', $rule) }}" method="POST" class="shrink-0">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        role="switch"
                                        aria-checked="{{ $rule->is_active ? 'true' : 'false' }}"
                                        aria-label="Ubah status aktif {{ $rule->nama_leasing }}"
                                        title="{{ $rule->is_active ? 'Aktif — klik untuk menonaktifkan' : 'Nonaktif — klik untuk mengaktifkan' }}"
                                        class="w-11 h-6 rounded-full p-0.5 flex items-center transition-colors duration-200 cursor-pointer {{ $rule->is_active ? 'bg-[#16A34A] justify-end' : 'bg-slate-300 justify-start' }}"
                                    >
                                        <span class="w-5 h-5 rounded-full bg-white shadow-xs block"></span>
                                    </button>
                                </form>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold shrink-0 {{ $rule->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $rule->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            @endif
                        </div>

                        {{-- 2x3 Metrics Grid --}}
                        <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 p-4 rounded-[10px] bg-[#EFF6FF]/75 border border-[#DCE9FF]">
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Minimal DP</p>
                                <p class="text-sm font-extrabold text-[#0B1C30] tabular-nums">{{ $formatPct((float) $rule->min_dp_persen) }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Asuransi TLO</p>
                                <p class="text-sm font-extrabold text-[#0B1C30] tabular-nums">{{ $formatPct((float) $rule->asuransi_persen) }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Biaya Provisi</p>
                                <p class="text-sm font-extrabold text-[#0B1C30] tabular-nums">{{ $formatPct((float) $rule->provisi_persen) }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Biaya Admin</p>
                                <p class="text-sm font-extrabold text-[#0B1C30] tabular-nums">Rp {{ number_format($rule->biaya_admin, 0, ',', '.') }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Estimasi ACC</p>
                                <p class="text-sm font-extrabold text-[#0B1C30]">{{ $rule->estimasi_acc }}</p>
                            </div>
                            <div class="space-y-0.5">
                                <p class="text-xs text-muted">Maks. Usia Motor</p>
                                <p class="text-sm font-extrabold text-[#0B1C30] tabular-nums">{{ $rule->maks_usia_motor }} Tahun</p>
                            </div>
                        </div>

                        {{-- Tenor & Flat Interest Pills --}}
                        <div class="space-y-2">
                            <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Skema Tenor &amp; Bunga Flat</p>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($tenors as $item)
                                    <span class="px-3 py-1.5 rounded-[8px] bg-[#E5EEFF] text-[#1E3A8A] text-xs font-bold tabular-nums">
                                        {{ $item['tenor'] }} Bln ({{ number_format((float) $item['bunga'], 2, '.', '') }}%)
                                    </span>
                                @endforeach
                            </div>
                        </div>

                        {{-- Summary Line --}}
                        <div class="flex items-center gap-2 text-xs text-muted pt-0.5">
                            <svg class="w-4 h-4 text-[#1E3A8A] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <span>
                                {{ $kelebihanCount }} Kelebihan Utama &bull; {{ $dokumenCount }} Dokumen Wajib &bull;
                                {{ $rule->biaya_masuk_tdp ? 'Biaya Masuk Total DP' : 'Biaya Dilebur ke Pokok Hutang' }}
                            </span>
                        </div>
                    </div>

                    @if ($canManage)
                        <div class="flex items-center justify-end gap-2.5 pt-4 border-t border-line">
                            <a
                                href="{{ route('admin.master-leasing.edit', $rule) }}"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[8px] border border-[#1E3A8A] text-[#1E3A8A] hover:bg-[#EFF6FF] text-xs sm:text-sm font-bold transition"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                <span>Edit Aturan</span>
                            </a>

                            <form
                                action="{{ route('admin.master-leasing.destroy', $rule) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus mitra leasing {{ addslashes($rule->nama_leasing) }} secara permanen? Riwayat log tetap tersimpan.');"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-4 py-2 rounded-[8px] border border-red-200 text-red-700 hover:bg-red-50 text-xs sm:text-sm font-bold transition cursor-pointer"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    @endif
                </article>
            @endforeach
        </section>
    @endif
@endsection
