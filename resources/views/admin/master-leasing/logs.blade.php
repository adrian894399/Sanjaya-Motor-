@extends('layouts.admin')

@section('title', 'Riwayat Perubahan Aturan Leasing — Admin SANJAYA MOTOR')

@section('content')
    @php
        $fieldLabels = [
            'nama_leasing' => 'Nama Leasing',
            'badge_promo' => 'Badge Promo',
            'estimasi_acc' => 'Estimasi ACC',
            'min_dp_persen' => 'Min. DP',
            'asuransi_persen' => 'Asuransi TLO',
            'provisi_persen' => 'Provisi',
            'biaya_admin' => 'Biaya Admin',
            'biaya_masuk_tdp' => 'Skema Biaya',
            'maks_usia_motor' => 'Maks. Usia Motor',
            'is_active' => 'Status',
        ];

        $formatFieldVal = static function (string $key, mixed $val): string {
            if ($val === null || $val === '') {
                return '-';
            }

            return match ($key) {
                'min_dp_persen', 'asuransi_persen', 'provisi_persen' => rtrim(rtrim(number_format((float) $val, 2, '.', ''), '0'), '.') . '%',
                'biaya_admin' => 'Rp ' . number_format((int) $val, 0, ',', '.'),
                'biaya_masuk_tdp' => $val ? 'Masuk Total DP' : 'Dilebur ke Pokok',
                'maks_usia_motor' => (int) $val . ' Tahun',
                'is_active' => $val ? 'Aktif' : 'Nonaktif',
                default => (string) $val,
            };
        };
    @endphp

    {{-- Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a
                href="{{ route('admin.master-leasing.index') }}"
                class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-bold text-[#1E3A8A] hover:underline"
            >
                <span>&larr;</span>
                <span>Kembali ke Master Leasing</span>
            </a>
            <h1 class="text-2xl sm:text-[28px] font-extrabold text-[#0B1C30] tracking-tight mt-2">
                Riwayat Perubahan Aturan Leasing
            </h1>
            <p class="text-sm text-muted mt-0.5">
                Audit trail otomatis setiap penambahan, pembaruan skema tenor/bunga, perubahan status, dan penghapusan mitra leasing.
            </p>
        </div>
    </div>

    {{-- 4 KPI Cards --}}
    <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white border border-line rounded-[12px] p-4 shadow-2xs">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Total Entri Log</p>
            <p class="text-2xl font-extrabold text-[#0B1C30] mt-1 tabular-nums">{{ $stats['total'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Sepanjang waktu</p>
        </div>
        <div class="bg-white border border-line rounded-[12px] p-4 shadow-2xs">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Perubahan Bulan Ini</p>
            <p class="text-2xl font-extrabold text-[#1E3A8A] mt-1 tabular-nums">{{ $stats['this_month'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Periode {{ now()->translatedFormat('F Y') }}</p>
        </div>
        <div class="bg-white border border-line rounded-[12px] p-4 shadow-2xs">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Pembaruan Aturan</p>
            <p class="text-2xl font-extrabold text-[#EA580C] mt-1 tabular-nums">{{ $stats['updated_count'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Edit bunga, DP, biaya &amp; syarat</p>
        </div>
        <div class="bg-white border border-line rounded-[12px] p-4 shadow-2xs">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-muted">Toggle Status Mitra</p>
            <p class="text-2xl font-extrabold text-[#713F12] mt-1 tabular-nums">{{ $stats['status_count'] }}</p>
            <p class="text-[11px] text-muted mt-0.5">Aktivasi / nonaktifkan mitra</p>
        </div>
    </section>

    {{-- Filter & Audit Log Table --}}
    <section class="bg-white border border-line rounded-[12px] shadow-2xs overflow-hidden">
        <form
            action="{{ route('admin.master-leasing.logs') }}"
            method="GET"
            class="p-4 sm:p-5 border-b border-line flex flex-wrap items-center gap-3 bg-[#F8FAFC]"
        >
            <div class="flex-1 min-w-[200px]">
                <label for="filter-leasing" class="sr-only">Filter Mitra Leasing</label>
                <select
                    id="filter-leasing"
                    name="leasing"
                    class="w-full h-10 px-3 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A]"
                >
                    <option value="">Semua Mitra Leasing</option>
                    @foreach ($leasingOptions as $option)
                        <option value="{{ $option }}" @selected($selectedLeasing === $option)>{{ $option }}</option>
                    @endforeach
                </select>
            </div>

            <div class="w-full sm:w-52">
                <label for="filter-aksi" class="sr-only">Filter Jenis Perubahan</label>
                <select
                    id="filter-aksi"
                    name="aksi"
                    class="w-full h-10 px-3 text-sm bg-white border border-line rounded-[8px] text-ink focus:outline-none focus:border-[#1E3A8A]"
                >
                    <option value="">Semua Jenis Perubahan</option>
                    <option value="created" @selected($selectedAction === 'created')>Tambah Mitra</option>
                    <option value="updated" @selected($selectedAction === 'updated')>Perbarui Aturan</option>
                    <option value="status_changed" @selected($selectedAction === 'status_changed')>Ubah Status</option>
                    <option value="deleted" @selected($selectedAction === 'deleted')>Hapus Mitra</option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="h-10 px-4 rounded-[8px] bg-[#1E3A8A] hover:bg-[#172554] text-white text-xs sm:text-sm font-bold transition cursor-pointer"
                >
                    Terapkan Filter
                </button>
                @if ($selectedLeasing !== '' || $selectedAction !== '')
                    <a
                        href="{{ route('admin.master-leasing.logs') }}"
                        class="h-10 px-3.5 inline-flex items-center rounded-[8px] border border-line bg-white hover:bg-slate-50 text-xs sm:text-sm font-bold text-muted"
                    >
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs sm:text-sm">
                <thead class="bg-[#F8FAFC] text-[11px] uppercase tracking-wider text-muted border-b border-line">
                    <tr>
                        <th class="px-4 py-3 font-extrabold">Waktu</th>
                        <th class="px-4 py-3 font-extrabold">Diubah Oleh</th>
                        <th class="px-4 py-3 font-extrabold">Mitra Leasing</th>
                        <th class="px-4 py-3 font-extrabold">Jenis Perubahan</th>
                        <th class="px-4 py-3 font-extrabold">Detail Nilai Lama &rarr; Baru</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-line/80">
                    @forelse ($logs as $log)
                        @php
                            $oldData = is_array($log->data_lama) ? $log->data_lama : [];
                            $newData = is_array($log->data_baru) ? $log->data_baru : [];
                            $diffRows = [];

                            if ($log->aksi === 'updated' || $log->aksi === 'status_changed') {
                                foreach ($fieldLabels as $key => $label) {
                                    $oldVal = $oldData[$key] ?? null;
                                    $newVal = $newData[$key] ?? null;
                                    if ($oldVal != $newVal) {
                                        $diffRows[] = [
                                            'label' => $label,
                                            'old' => $formatFieldVal($key, $oldVal),
                                            'new' => $formatFieldVal($key, $newVal),
                                        ];
                                    }
                                }
                            }

                            $roleBadgeClass = match ($log->user?->role) {
                                'owner' => 'bg-[#FACC15] text-[#713F12]',
                                'finance' => 'bg-[#EFF6FF] text-[#1E3A8A]',
                                'admin' => 'bg-[#EFF6FF] text-[#1E3A8A]',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp
                        <tr class="hover:bg-[#F8FAFC]/80 align-top">
                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <p class="font-bold text-[#0B1C30] tabular-nums">{{ $log->created_at?->translatedFormat('d M Y') }}</p>
                                <p class="text-[11px] text-muted tabular-nums">{{ $log->created_at?->format('H:i:s') }} WIB</p>
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <p class="font-bold text-ink">{{ $log->user?->name ?? 'Sistem' }}</p>
                                @if ($log->user)
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-extrabold uppercase {{ $roleBadgeClass }}">
                                        {{ $log->user->roleLabel() }}
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <p class="font-extrabold text-[#1E3A8A]">{{ $log->nama_leasing_snapshot }}</p>
                                @if ($log->leasing_rule_id === null)
                                    <span class="text-[10px] font-semibold text-muted">(Mitra telah dihapus)</span>
                                @endif
                            </td>

                            <td class="px-4 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold {{ $log->actionBadgeClass() }}">
                                    {{ $log->actionLabel() }}
                                </span>
                            </td>

                            <td class="px-4 py-3.5 min-w-[280px] space-y-2">
                                <p class="text-xs sm:text-sm font-semibold text-ink leading-relaxed">
                                    {{ $log->keterangan_perubahan }}
                                </p>

                                @if ($diffRows !== [])
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        @foreach ($diffRows as $diff)
                                            <div class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-[6px] bg-[#F8FAFC] border border-line text-[11px]">
                                                <span class="font-bold text-muted">{{ $diff['label'] }}:</span>
                                                <span class="line-through text-slate-400 tabular-nums">{{ $diff['old'] }}</span>
                                                <span class="text-muted">&rarr;</span>
                                                <span class="font-extrabold text-[#EA580C] tabular-nums">{{ $diff['new'] }}</span>
                                            </div>
                                        @endforeach
                                    </div>
                                @elseif ($log->aksi === 'created' && $newData !== [])
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                            Min DP: {{ $formatFieldVal('min_dp_persen', $newData['min_dp_persen'] ?? 0) }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                            Admin: {{ $formatFieldVal('biaya_admin', $newData['biaya_admin'] ?? 0) }}
                                        </span>
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 text-[11px] font-bold">
                                            Asuransi: {{ $formatFieldVal('asuransi_persen', $newData['asuransi_persen'] ?? 0) }}
                                        </span>
                                    </div>
                                @elseif ($log->aksi === 'deleted' && $oldData !== [])
                                    <div class="flex flex-wrap gap-1.5 pt-0.5">
                                        <span class="px-2 py-0.5 rounded bg-red-50 text-red-700 text-[11px] font-bold line-through">
                                            Min DP: {{ $formatFieldVal('min_dp_persen', $oldData['min_dp_persen'] ?? 0) }} &bull;
                                            Admin: {{ $formatFieldVal('biaya_admin', $oldData['biaya_admin'] ?? 0) }}
                                        </span>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-12 text-center text-muted">
                                Belum ada catatan riwayat perubahan aturan leasing.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($logs->hasPages())
            <div class="p-4 border-t border-line">
                {{ $logs->links() }}
            </div>
        @endif
    </section>
@endsection
