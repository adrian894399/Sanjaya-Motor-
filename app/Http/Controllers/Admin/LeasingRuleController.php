<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LeasingRuleRequest;
use App\Models\LeasingRule;
use App\Models\LeasingRuleLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeasingRuleController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));

        $leasingRules = LeasingRule::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($inner) use ($search): void {
                    $inner->where('nama_leasing', 'like', "%{$search}%")
                        ->orWhere('badge_promo', 'like', "%{$search}%")
                        ->orWhere('estimasi_acc', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('is_active')
            ->orderBy('id')
            ->get();

        $allRules = LeasingRule::query()->get();
        $activeRules = $allRules->where('is_active', true);

        $dpSource = $activeRules->isNotEmpty() ? $activeRules : $allRules;
        $minDpMin = $dpSource->min('min_dp_persen');
        $minDpMax = $dpSource->max('min_dp_persen');
        $avgMinDp = $dpSource->avg('min_dp_persen');

        $allTenors = $dpSource
            ->flatMap(fn (LeasingRule $rule): array => $rule->sortedTenors())
            ->pluck('tenor')
            ->filter()
            ->sort()
            ->values();

        $latestLog = LeasingRuleLog::query()->with('user')->latest()->first();

        $minDpLabel = $minDpMin === null
            ? '-'
            : ($minDpMin === $minDpMax
                ? $this->formatPercent((float) $minDpMin)
                : $this->formatPercent((float) $minDpMin).' – '.$this->formatPercent((float) $minDpMax));

        $tenorRangeLabel = $allTenors->isEmpty()
            ? '-'
            : ($allTenors->first() === $allTenors->last()
                ? $allTenors->first().' Bulan'
                : $allTenors->first().' – '.$allTenors->last().' Bulan');

        $lastChangeLabel = 'Belum ada mutasi';
        $lastChangeSub = 'Riwayat audit siap mencatat';
        if ($latestLog !== null) {
            $actor = $latestLog->user?->roleLabel() ?? 'Sistem';
            $lastChangeLabel = $latestLog->created_at?->isToday()
                ? 'Hari Ini oleh '.($latestLog->user?->isOwner() ? 'Owner' : $actor)
                : ($latestLog->created_at?->translatedFormat('d M Y').' • '.($latestLog->user?->name ?? 'Sistem'));
            $lastChangeSub = $latestLog->nama_leasing_snapshot.' ('.$latestLog->actionLabel().')';
        }

        return view('admin.master-leasing.index', [
            'leasingRules' => $leasingRules,
            'search' => $search,
            'canManage' => (bool) $request->user()?->canManageLeasing(),
            'kpis' => [
                'active_count' => $activeRules->count(),
                'total_count' => $allRules->count(),
                'min_dp_label' => $minDpLabel,
                'avg_min_dp' => $avgMinDp !== null ? $this->formatPercent((float) $avgMinDp) : '-',
                'tenor_range_label' => $tenorRangeLabel,
                'tenor_unique_count' => $allTenors->unique()->count(),
                'last_change_label' => $lastChangeLabel,
                'last_change_sub' => $lastChangeSub,
            ],
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeManage($request);

        $leasingRule = new LeasingRule([
            'estimasi_acc' => '1 - 2 Hari Kerja',
            'min_dp_persen' => 15.00,
            'asuransi_persen' => 2.50,
            'provisi_persen' => 1.00,
            'biaya_admin' => 750000,
            'biaya_masuk_tdp' => true,
            'maks_usia_motor' => 10,
            'is_active' => true,
            'skema_tenor' => [
                ['tenor' => 11, 'bunga' => 1.75],
                ['tenor' => 17, 'bunga' => 1.80],
                ['tenor' => 23, 'bunga' => 1.85],
                ['tenor' => 29, 'bunga' => 1.90],
                ['tenor' => 35, 'bunga' => 1.95],
            ],
            'kelebihan_utama' => [
                'Perlindungan Asuransi TLO menyeluruh selama masa tenor kredit.',
                'Pilihan tenor fleksibel hingga 35 bulan dengan DP transparan.',
            ],
            'dokumen_syarat' => [
                'e-KTP Pemohon & Pasangan / Penjamin',
                'Kartu Keluarga (KK)',
                'Slip Gaji Karyawan / Surat Keterangan Usaha (SKU)',
            ],
        ]);

        return view('admin.master-leasing.create', [
            'leasingRule' => $leasingRule,
        ]);
    }

    public function store(LeasingRuleRequest $request): RedirectResponse
    {
        $this->authorizeManage($request);

        $payload = $this->preparePersistencePayload($request->validated());
        $leasingRule = LeasingRule::query()->create($payload);
        $newSnapshot = $leasingRule->toAuditSnapshot();

        LeasingRuleLog::query()->create([
            'user_id' => $request->user()->id,
            'leasing_rule_id' => $leasingRule->id,
            'nama_leasing_snapshot' => $leasingRule->nama_leasing,
            'aksi' => LeasingRuleLog::ACTION_CREATED,
            'keterangan_perubahan' => sprintf(
                'Menambahkan mitra leasing %s (Min DP %s, Biaya Admin %s, %d pilihan tenor).',
                $leasingRule->nama_leasing,
                $this->formatPercent((float) $leasingRule->min_dp_persen),
                $this->formatRupiah((int) $leasingRule->biaya_admin),
                count($leasingRule->sortedTenors())
            ),
            'data_lama' => null,
            'data_baru' => $newSnapshot,
        ]);

        return redirect()
            ->route('admin.master-leasing.index')
            ->with('success', "Mitra leasing {$leasingRule->nama_leasing} berhasil ditambahkan & dicatat di Riwayat Audit Log.");
    }

    public function edit(Request $request, LeasingRule $leasingRule): View
    {
        $this->authorizeManage($request);

        return view('admin.master-leasing.edit', [
            'leasingRule' => $leasingRule,
        ]);
    }

    public function update(LeasingRuleRequest $request, LeasingRule $leasingRule): RedirectResponse
    {
        $this->authorizeManage($request);

        $oldSnapshot = $leasingRule->toAuditSnapshot();
        $payload = $this->preparePersistencePayload($request->validated());

        $leasingRule->update($payload);
        $leasingRule->refresh();
        $newSnapshot = $leasingRule->toAuditSnapshot();

        $summary = $this->buildDiffSummary($oldSnapshot, $newSnapshot);

        LeasingRuleLog::query()->create([
            'user_id' => $request->user()->id,
            'leasing_rule_id' => $leasingRule->id,
            'nama_leasing_snapshot' => $leasingRule->nama_leasing,
            'aksi' => LeasingRuleLog::ACTION_UPDATED,
            'keterangan_perubahan' => $summary,
            'data_lama' => $oldSnapshot,
            'data_baru' => $newSnapshot,
        ]);

        return redirect()
            ->route('admin.master-leasing.index')
            ->with('success', "Aturan mitra leasing {$leasingRule->nama_leasing} berhasil diperbarui & dicatat di Riwayat Audit Log.");
    }

    public function toggleStatus(Request $request, LeasingRule $leasingRule): RedirectResponse
    {
        $this->authorizeManage($request);

        $oldSnapshot = $leasingRule->toAuditSnapshot();
        $oldStatus = $leasingRule->is_active ? 'Aktif' : 'Nonaktif';

        $leasingRule->update([
            'is_active' => ! $leasingRule->is_active,
        ]);
        $leasingRule->refresh();

        $newSnapshot = $leasingRule->toAuditSnapshot();
        $newStatus = $leasingRule->is_active ? 'Aktif' : 'Nonaktif';

        LeasingRuleLog::query()->create([
            'user_id' => $request->user()->id,
            'leasing_rule_id' => $leasingRule->id,
            'nama_leasing_snapshot' => $leasingRule->nama_leasing,
            'aksi' => LeasingRuleLog::ACTION_STATUS_CHANGED,
            'keterangan_perubahan' => "Status aktif mitra {$leasingRule->nama_leasing} diubah: {$oldStatus} → {$newStatus}.",
            'data_lama' => $oldSnapshot,
            'data_baru' => $newSnapshot,
        ]);

        return redirect()
            ->route('admin.master-leasing.index')
            ->with('success', "Status mitra {$leasingRule->nama_leasing} berhasil diubah menjadi {$newStatus}.");
    }

    public function destroy(Request $request, LeasingRule $leasingRule): RedirectResponse
    {
        $this->authorizeManage($request);

        $oldSnapshot = $leasingRule->toAuditSnapshot();
        $namaLeasing = $leasingRule->nama_leasing;

        $leasingRule->delete();

        LeasingRuleLog::query()->create([
            'user_id' => $request->user()->id,
            'leasing_rule_id' => null,
            'nama_leasing_snapshot' => $namaLeasing,
            'aksi' => LeasingRuleLog::ACTION_DELETED,
            'keterangan_perubahan' => "Menghapus mitra leasing {$namaLeasing} beserta skema pembiayaannya.",
            'data_lama' => $oldSnapshot,
            'data_baru' => null,
        ]);

        return redirect()
            ->route('admin.master-leasing.index')
            ->with('success', "Mitra leasing {$namaLeasing} berhasil dihapus & tercatat di Riwayat Audit Log.");
    }

    public function logs(Request $request): View
    {
        $selectedLeasing = trim((string) $request->query('leasing', ''));
        $selectedAction = trim((string) $request->query('aksi', ''));

        $logs = LeasingRuleLog::query()
            ->with(['user', 'leasingRule'])
            ->when($selectedLeasing !== '', function ($query) use ($selectedLeasing): void {
                $query->where('nama_leasing_snapshot', $selectedLeasing);
            })
            ->when($selectedAction !== '', function ($query) use ($selectedAction): void {
                $query->where('aksi', $selectedAction);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $leasingOptions = LeasingRule::query()
            ->pluck('nama_leasing')
            ->merge(LeasingRuleLog::query()->distinct()->pluck('nama_leasing_snapshot'))
            ->filter()
            ->unique()
            ->sort()
            ->values();

        return view('admin.master-leasing.logs', [
            'logs' => $logs,
            'selectedLeasing' => $selectedLeasing,
            'selectedAction' => $selectedAction,
            'leasingOptions' => $leasingOptions,
            'stats' => [
                'total' => LeasingRuleLog::query()->count(),
                'this_month' => LeasingRuleLog::query()
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->count(),
                'updated_count' => LeasingRuleLog::query()
                    ->where('aksi', LeasingRuleLog::ACTION_UPDATED)
                    ->count(),
                'status_count' => LeasingRuleLog::query()
                    ->where('aksi', LeasingRuleLog::ACTION_STATUS_CHANGED)
                    ->count(),
            ],
        ]);
    }

    protected function authorizeManage(Request $request): void
    {
        abort_unless(
            (bool) $request->user()?->canManageLeasing(),
            403,
            'Akses ditolak. Hanya Owner atau tim Finance yang dapat mengubah aturan Master Leasing.'
        );
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    protected function preparePersistencePayload(array $validated): array
    {
        $sortedTenors = collect($validated['skema_tenor'])
            ->map(fn (array $row): array => [
                'tenor' => (int) $row['tenor'],
                'bunga' => round((float) $row['bunga'], 2),
            ])
            ->sortBy('tenor')
            ->values()
            ->all();

        return [
            'nama_leasing' => $validated['nama_leasing'],
            'badge_promo' => $validated['badge_promo'],
            'estimasi_acc' => $validated['estimasi_acc'],
            'deskripsi' => $validated['deskripsi'],
            'min_dp_persen' => round((float) $validated['min_dp_persen'], 2),
            'asuransi_persen' => round((float) $validated['asuransi_persen'], 2),
            'provisi_persen' => round((float) $validated['provisi_persen'], 2),
            'biaya_admin' => (int) $validated['biaya_admin'],
            'biaya_masuk_tdp' => (bool) $validated['biaya_masuk_tdp'],
            'maks_usia_motor' => (int) $validated['maks_usia_motor'],
            'skema_tenor' => $sortedTenors,
            'kelebihan_utama' => array_values($validated['kelebihan_utama']),
            'dokumen_syarat' => array_values($validated['dokumen_syarat']),
            'is_active' => (bool) $validated['is_active'],
        ];
    }

    /**
     * @param  array<string, mixed>  $old
     * @param  array<string, mixed>  $new
     */
    protected function buildDiffSummary(array $old, array $new): string
    {
        $changes = [];

        if (($old['nama_leasing'] ?? null) !== ($new['nama_leasing'] ?? null)) {
            $changes[] = "Nama: {$old['nama_leasing']} → {$new['nama_leasing']}";
        }
        if (($old['badge_promo'] ?? null) !== ($new['badge_promo'] ?? null)) {
            $changes[] = 'Badge Promo: '.($old['badge_promo'] ?: '-').' → '.($new['badge_promo'] ?: '-');
        }
        if (($old['estimasi_acc'] ?? null) !== ($new['estimasi_acc'] ?? null)) {
            $changes[] = "Estimasi ACC: {$old['estimasi_acc']} → {$new['estimasi_acc']}";
        }
        if ((float) ($old['min_dp_persen'] ?? 0) !== (float) ($new['min_dp_persen'] ?? 0)) {
            $changes[] = 'Min DP: '.$this->formatPercent((float) $old['min_dp_persen']).' → '.$this->formatPercent((float) $new['min_dp_persen']);
        }
        if ((float) ($old['asuransi_persen'] ?? 0) !== (float) ($new['asuransi_persen'] ?? 0)) {
            $changes[] = 'Asuransi TLO: '.$this->formatPercent((float) $old['asuransi_persen']).' → '.$this->formatPercent((float) $new['asuransi_persen']);
        }
        if ((float) ($old['provisi_persen'] ?? 0) !== (float) ($new['provisi_persen'] ?? 0)) {
            $changes[] = 'Provisi: '.$this->formatPercent((float) $old['provisi_persen']).' → '.$this->formatPercent((float) $new['provisi_persen']);
        }
        if ((int) ($old['biaya_admin'] ?? 0) !== (int) ($new['biaya_admin'] ?? 0)) {
            $changes[] = 'Biaya Admin: '.$this->formatRupiah((int) $old['biaya_admin']).' → '.$this->formatRupiah((int) $new['biaya_admin']);
        }
        if ((bool) ($old['biaya_masuk_tdp'] ?? true) !== (bool) ($new['biaya_masuk_tdp'] ?? true)) {
            $oldMode = ($old['biaya_masuk_tdp'] ?? true) ? 'Masuk TDP' : 'Dilebur ke Pokok';
            $newMode = ($new['biaya_masuk_tdp'] ?? true) ? 'Masuk TDP' : 'Dilebur ke Pokok';
            $changes[] = "Skema Biaya: {$oldMode} → {$newMode}";
        }
        if ((int) ($old['maks_usia_motor'] ?? 0) !== (int) ($new['maks_usia_motor'] ?? 0)) {
            $changes[] = "Maks Usia Motor: {$old['maks_usia_motor']} Thn → {$new['maks_usia_motor']} Thn";
        }
        if ((bool) ($old['is_active'] ?? true) !== (bool) ($new['is_active'] ?? true)) {
            $changes[] = 'Status: '.(($old['is_active'] ?? true) ? 'Aktif' : 'Nonaktif').' → '.(($new['is_active'] ?? true) ? 'Aktif' : 'Nonaktif');
        }
        if (($old['deskripsi'] ?? null) !== ($new['deskripsi'] ?? null)) {
            $changes[] = 'Deskripsi diperbarui';
        }
        if (($old['skema_tenor'] ?? []) !== ($new['skema_tenor'] ?? [])) {
            $changes[] = 'Skema Tenor & Bunga diperbarui ('.count($new['skema_tenor'] ?? []).' tenor)';
        }
        if (($old['kelebihan_utama'] ?? []) !== ($new['kelebihan_utama'] ?? [])) {
            $changes[] = 'Kelebihan Utama diperbarui ('.count($new['kelebihan_utama'] ?? []).' poin)';
        }
        if (($old['dokumen_syarat'] ?? []) !== ($new['dokumen_syarat'] ?? [])) {
            $changes[] = 'Dokumen Syarat diperbarui ('.count($new['dokumen_syarat'] ?? []).' item)';
        }

        if ($changes === []) {
            return 'Menyimpan ulang aturan mitra tanpa perubahan nilai.';
        }

        return implode('; ', $changes);
    }

    protected function formatPercent(float $value): string
    {
        return rtrim(rtrim(number_format($value, 2, '.', ''), '0'), '.').'%';
    }

    protected function formatRupiah(int $value): string
    {
        return 'Rp '.number_format($value, 0, ',', '.');
    }
}
