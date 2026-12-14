@extends('layouts.admin')

@section('title', 'Riwayat Perubahan Aturan & Harga (Audit Log) — Admin SANJAYA MOTOR')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.pricing.index') }}" class="text-xs font-bold text-navy hover:underline">&larr; Kembali ke Master Harga &amp; Leasing</a>
            <h1 class="text-2xl font-extrabold text-[#0B1C30] tracking-tight mt-1">Riwayat Perubahan Aturan &amp; Harga</h1>
            <p class="text-sm text-muted">Catatan otomatis seluruh mutasi patokan harga taksiran, aturan potongan, dan bunga leasing</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <span class="px-3 py-1.5 rounded-full bg-navy-light text-navy text-[11px] font-extrabold uppercase">LOG AUDIT AKTIF &bull; SHA-256</span>
            <a href="{{ route('admin.audit.export') }}" class="px-4 py-2.5 rounded-[8px] bg-navy hover:bg-navy-dark text-white text-xs sm:text-sm font-bold shadow-xs transition">
                Export Log (CSV)
            </a>
        </div>
    </div>

    {{-- 4 KPI Cards (Figma 25:3931) --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">TOTAL ENTRI LOG</p>
            <p class="text-2xl font-extrabold text-[#0B1C30] mt-1">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Sepanjang waktu</p>
        </div>
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">PERUBAHAN BULAN INI</p>
            <p class="text-2xl font-extrabold text-navy mt-1">{{ $stats['this_month'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Periode {{ now()->translatedFormat('M Y') }}</p>
        </div>
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">KATEGORI TERBANYAK</p>
            <p class="text-lg font-extrabold text-ink mt-1">{{ $stats['top_category'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">{{ $stats['top_count'] }} penyesuaian</p>
        </div>
        <div class="sm-card p-4">
            <p class="text-[11px] font-bold uppercase text-muted">INTEGRITAS HASH</p>
            <p class="text-lg font-extrabold text-ready mt-1">Valid &bull; SHA-256</p>
            <p class="text-[11px] font-mono text-muted mt-0.5">{{ $stats['hash'] }}</p>
        </div>
    </div>

    {{-- Filter & Audit Table --}}
    <div class="sm-card overflow-hidden">
        <form action="{{ route('admin.audit.index') }}" method="GET" class="p-4 border-b border-line flex flex-wrap items-center gap-2.5">
            <input type="search" name="search" value="{{ $search }}" placeholder="Cari nama motor, aturan, atau perubahan..." class="flex-1 min-w-[200px] h-10 px-3 text-sm bg-canvas border border-line rounded-[8px]">
            <div class="flex flex-wrap gap-1.5">
                <a href="{{ route('admin.audit.index') }}" class="px-3 py-1.5 rounded-md text-xs font-bold {{ $category === '' ? 'bg-navy text-white' : 'bg-canvas text-muted' }}">Semua Aktivitas</a>
                @foreach ($categories as $cat)
                    <a href="{{ route('admin.audit.index', ['category' => $cat]) }}" class="px-3 py-1.5 rounded-md text-xs font-bold {{ $category === $cat ? 'bg-navy text-white' : 'bg-canvas text-muted' }}">{{ $cat }}</a>
                @endforeach
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] text-[11px] uppercase text-muted border-b border-line">
                    <tr>
                        <th class="px-4 py-3 font-bold">Waktu &amp; Tanggal</th>
                        <th class="px-4 py-3 font-bold">Diubah Oleh</th>
                        <th class="px-4 py-3 font-bold">Kategori</th>
                        <th class="px-4 py-3 font-bold">Item / Aturan yang Diubah</th>
                        <th class="px-4 py-3 font-bold">Perubahan Nilai (Sebelum &rarr; Sesudah)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/80">
                    @forelse ($logs as $log)
                        <tr>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <p class="font-bold text-ink">{{ $log->created_at?->translatedFormat('d M Y') }}</p>
                                <p class="text-[11px] text-muted">{{ $log->created_at?->format('H:i') }} WIB</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="font-bold text-ink">{{ $log->user?->name ?? 'Sistem' }}</span>
                                @if ($log->user)
                                    <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $log->user->isOwner() ? 'bg-gold text-gold-ink' : 'bg-navy-light text-navy' }}">
                                        {{ $log->user->role }}
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-navy-light text-navy">{{ $log->category }}</span>
                            </td>
                            <td class="px-4 py-3 font-bold text-ink">{{ $log->item_name }}</td>
                            <td class="px-4 py-3">
                                <span class="line-through text-muted text-xs">{{ $log->old_value ?: '-' }}</span>
                                <span class="mx-1.5 text-muted">&rarr;</span>
                                <span class="px-2 py-0.5 rounded bg-cta-soft text-cta font-extrabold text-xs">{{ $log->new_value }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-8 text-center text-muted">Belum ada catatan perubahan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4 border-t border-line">{{ $logs->links() }}</div>
    </div>

    {{-- Bottom Integrity Banner (Figma 25:3931) --}}
    <div class="rounded-[12px] bg-[#1E3A8A] text-white p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="max-w-2xl">
            <h2 class="text-base font-extrabold">Kerahasiaan &amp; Akuntabilitas Data Terjamin</h2>
            <p class="text-xs sm:text-sm text-blue-100 mt-1">
                Seluruh log mutasi harga acuan, potongan kondisi, serta parameter leasing tersimpan permanen untuk audit kepatuhan Showroom Sanjaya Motor Bandung.
            </p>
        </div>

        @if (auth()->user()->isOwner())
            <a href="{{ route('admin.audit.certificate') }}" class="shrink-0 px-5 py-2.5 rounded-[8px] bg-white/15 hover:bg-white/25 border border-white/25 text-white text-xs sm:text-sm font-bold transition">
                Unduh Sertifikat Audit (PDF)
            </a>
        @endif
    </div>
@endsection
