<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Leasing;
use App\Models\LeasingTenor;
use App\Models\Motorcycle;
use App\Models\PriceDeductionRule;
use App\Models\ReferencePrice;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasterPricingController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'reference');
        $search = trim((string) $request->query('search', ''));
        $brand = trim((string) $request->query('brand', ''));

        $deductionRules = PriceDeductionRule::query()->orderBy('id')->get();
        $referencePrices = ReferencePrice::query()
            ->when($search !== '', fn ($q) => $q->where('model_variant', 'like', "%{$search}%")->orWhere('brand', 'like', "%{$search}%"))
            ->when($brand !== '', fn ($q) => $q->where('brand', $brand))
            ->orderBy('brand')
            ->orderBy('model_variant')
            ->orderByDesc('year')
            ->paginate(10)
            ->withQueryString();

        $leasings = Leasing::query()->with('tenors')->orderBy('id')->get();

        return view('admin.master-pricing.index', [
            'tab' => $tab,
            'search' => $search,
            'brand' => $brand,
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
            'deductionRules' => $deductionRules,
            'referencePrices' => $referencePrices,
            'leasings' => $leasings,
        ]);
    }

    public function updateDeductionRules(Request $request, AuditLogService $audit): RedirectResponse
    {
        $validated = $request->validate([
            'rules' => ['required', 'array'],
            'rules.*.value' => ['required', 'numeric', 'min:0'],
            'rules.*.deduction_type' => ['required', Rule::in(['fixed', 'percentage'])],
        ]);

        foreach ($validated['rules'] as $id => $input) {
            $rule = PriceDeductionRule::query()->find($id);
            if (! $rule) {
                continue;
            }

            $oldLabel = $rule->deduction_type === 'percentage'
                ? "{$rule->value}%"
                : 'Rp ' . number_format((float) $rule->value, 0, ',', '.');
            $newVal = (float) $input['value'];
            $newLabel = $input['deduction_type'] === 'percentage'
                ? "{$newVal}%"
                : 'Rp ' . number_format($newVal, 0, ',', '.');

            if ($oldLabel !== $newLabel) {
                $rule->update([
                    'deduction_type' => $input['deduction_type'],
                    'value' => $newVal,
                ]);
                $audit->record('Aturan Potongan', $rule->label, $oldLabel, $newLabel, $request->user());
            }
        }

        return back()->with('success', 'Aturan potongan kondisi berhasil diperbarui & dicatat di Audit Log.');
    }

    public function storeReferencePrice(Request $request, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate([
            'brand' => ['required', 'string', 'max:60'],
            'category' => ['required', 'string', 'max:50'],
            'model_variant' => ['required', 'string', 'max:120'],
            'year' => ['required', 'integer', 'min:2005', 'max:' . (now()->year + 1)],
            'min_price' => ['required', 'integer', 'min:1000000'],
            'max_price' => ['required', 'integer', 'gte:min_price'],
        ]);

        $ref = ReferencePrice::query()->create([...$data, 'is_active' => true]);
        $newVal = 'Rp ' . number_format($ref->min_price, 0, ',', '.') . ' – Rp ' . number_format($ref->max_price, 0, ',', '.');
        $audit->record('Harga Acuan', "{$ref->brand} {$ref->model_variant} ({$ref->year})", 'Baru Ditambahkan', $newVal, $request->user());

        return back()->with('success', "Harga acuan {$ref->brand} {$ref->model_variant} berhasil ditambahkan.");
    }

    public function updateReferencePrice(Request $request, ReferencePrice $referencePrice, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate([
            'min_price' => ['required', 'integer', 'min:1000000'],
            'max_price' => ['required', 'integer', 'gte:min_price'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldVal = 'Rp ' . number_format($referencePrice->min_price, 0, ',', '.') . ' – Rp ' . number_format($referencePrice->max_price, 0, ',', '.');
        $referencePrice->update([
            'min_price' => $data['min_price'],
            'max_price' => $data['max_price'],
            'is_active' => $request->boolean('is_active', true),
        ]);
        $newVal = 'Rp ' . number_format($referencePrice->min_price, 0, ',', '.') . ' – Rp ' . number_format($referencePrice->max_price, 0, ',', '.');

        if ($oldVal !== $newVal) {
            $audit->record('Harga Acuan', "{$referencePrice->brand} {$referencePrice->model_variant} ({$referencePrice->year})", $oldVal, $newVal, $request->user());
        }

        return back()->with('success', 'Harga acuan berhasil diperbarui & tercatat di Audit Log.');
    }

    public function destroyReferencePrice(Request $request, ReferencePrice $referencePrice, AuditLogService $audit): RedirectResponse
    {
        $oldVal = 'Rp ' . number_format($referencePrice->min_price, 0, ',', '.') . ' – Rp ' . number_format($referencePrice->max_price, 0, ',', '.');
        $label = "{$referencePrice->brand} {$referencePrice->model_variant} ({$referencePrice->year})";
        $referencePrice->delete();
        $audit->record('Harga Acuan', $label, $oldVal, 'Dihapus', $request->user());

        return back()->with('success', "Harga acuan {$label} berhasil dihapus.");
    }

    public function updateLeasing(Request $request, Leasing $leasing, AuditLogService $audit): RedirectResponse
    {
        $data = $request->validate([
            'min_dp' => ['required', 'integer', 'min:500000'],
            'is_active' => ['nullable', 'boolean'],
            'tenors' => ['required', 'array'],
            'tenors.*.flat_interest_monthly' => ['required', 'numeric', 'min:0.001', 'max:0.15'],
            'tenors.*.admin_fee' => ['required', 'integer', 'min:0'],
            'tenors.*.insurance_fee' => ['required', 'integer', 'min:0'],
        ]);

        $oldDp = 'Min DP Rp ' . number_format($leasing->min_dp, 0, ',', '.');
        $leasing->update([
            'min_dp' => (int) $data['min_dp'],
            'is_active' => $request->boolean('is_active'),
        ]);
        $newDp = 'Min DP Rp ' . number_format($leasing->min_dp, 0, ',', '.');
        if ($oldDp !== $newDp) {
            $audit->record('Leasing', "{$leasing->name} — Minimal DP", $oldDp, $newDp, $request->user());
        }

        foreach ($data['tenors'] as $tenorId => $input) {
            $tenor = LeasingTenor::query()->where('leasing_id', $leasing->id)->find($tenorId);
            if (! $tenor) {
                continue;
            }

            $oldSummary = number_format($tenor->flat_interest_monthly * 100, 2) . '% | Adm ' . number_format($tenor->admin_fee, 0, ',', '.') . ' | Asr ' . number_format($tenor->insurance_fee, 0, ',', '.');
            $tenor->update([
                'flat_interest_monthly' => (float) $input['flat_interest_monthly'],
                'admin_fee' => (int) $input['admin_fee'],
                'insurance_fee' => (int) $input['insurance_fee'],
            ]);
            $newSummary = number_format($tenor->flat_interest_monthly * 100, 2) . '% | Adm ' . number_format($tenor->admin_fee, 0, ',', '.') . ' | Asr ' . number_format($tenor->insurance_fee, 0, ',', '.');

            if ($oldSummary !== $newSummary) {
                $audit->record('Leasing', "{$leasing->name} — Tenor {$tenor->tenor_months} Bulan", $oldSummary, $newSummary, $request->user());
            }
        }

        return back()->with('success', "Parameter leasing {$leasing->name} berhasil disimpan & dicatat di Audit Log.");
    }
}
