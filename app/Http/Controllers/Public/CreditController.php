<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreCreditSubmissionRequest;
use App\Models\LeasingRule;
use App\Models\Motorcycle;
use App\Models\Submission;
use App\Services\CreditCalculatorService;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CreditController extends Controller
{
    public function index(Request $request): View
    {
        $motorcycles = Motorcycle::query()
            ->with('primaryPhoto')
            ->ready()
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        $leasingRules = LeasingRule::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        $selectedMotorId = (int) $request->query('motor', $motorcycles->first()?->id ?? 0);

        $motorPayload = $motorcycles->map(fn (Motorcycle $m): array => [
            'id' => $m->id,
            'name' => "{$m->full_name} ({$m->year})",
            'brand' => $m->brand,
            'year' => $m->year,
            'price' => $m->price,
            'photo' => $m->primary_photo_url,
            'plate' => $m->plate_number,
        ])->values();

        $leasingPayload = $leasingRules->map(fn (LeasingRule $rule): array => [
            'id' => $rule->id,
            'nama_leasing' => $rule->nama_leasing,
            'badge_promo' => $rule->badge_promo,
            'estimasi_acc' => $rule->estimasi_acc,
            'deskripsi' => $rule->deskripsi,
            'min_dp_persen' => (float) $rule->min_dp_persen,
            'asuransi_persen' => (float) $rule->asuransi_persen,
            'provisi_persen' => (float) $rule->provisi_persen,
            'biaya_admin' => (int) $rule->biaya_admin,
            'biaya_masuk_tdp' => (bool) $rule->biaya_masuk_tdp,
            'maks_usia_motor' => (int) $rule->maks_usia_motor,
            'skema_tenor' => $rule->sortedTenors(),
            'kelebihan_utama' => array_values($rule->kelebihan_utama ?? []),
            'dokumen_syarat' => array_values($rule->dokumen_syarat ?? []),
        ])->values();

        return view('public.credit', [
            'motorcycles' => $motorcycles,
            'leasingRules' => $leasingRules,
            'selectedMotorId' => $selectedMotorId,
            'simulatorConfig' => [
                'motorcycles' => $motorPayload,
                'leasings' => $leasingPayload,
                'selectedMotorId' => $selectedMotorId,
            ],
        ]);
    }

    public function store(
        StoreCreditSubmissionRequest $request,
        CreditCalculatorService $calculator,
        SubmissionService $submissionService
    ): RedirectResponse {
        $data = $request->validated();

        $motorcycle = Motorcycle::query()->findOrFail($data['target_motorcycle_id']);
        $rule = LeasingRule::query()->active()->findOrFail($data['leasing_rule_id']);
        $tenors = collect($rule->sortedTenors());
        $tenorItem = $tenors->firstWhere('tenor', (int) $data['tenor_months']);

        abort_unless($tenorItem !== null, 422, 'Tenor leasing tidak valid untuk mitra yang dipilih.');

        $calc = $calculator->calculateForRule(
            $motorcycle->price,
            (int) $data['dp_amount'],
            $rule,
            (int) $tenorItem['tenor'],
            (float) $tenorItem['bunga']
        );

        $submission = $submissionService->createSubmission(Submission::TYPE_CREDIT, [
            'customer_name' => $data['customer_name'],
            'customer_wa' => $data['customer_wa'],
            'customer_city' => $data['customer_city'],
            'target_motorcycle_id' => $motorcycle->id,
            'estimated_value' => $motorcycle->price,
            'payload_json' => [
                'leasing_rule_id' => $rule->id,
                'leasing_id' => $rule->id,
                'leasing_name' => $rule->nama_leasing,
                'badge_promo' => $rule->badge_promo,
                'dp_amount' => $calc['dp_amount'],
                'total_dp' => $calc['total_dp'],
                'tenor_months' => $calc['tenor_months'],
                'monthly_installment' => $calc['monthly_installment'],
                'principal' => $calc['principal'],
                'admin_fee' => $calc['admin_fee'],
                'insurance_fee' => $calc['insurance_fee'],
                'provisi_fee' => $calc['provisi_fee'],
                'biaya_masuk_tdp' => $calc['biaya_masuk_tdp'],
                'flat_interest_percent' => $calc['flat_interest_percent'],
                'occupation' => $data['occupation'],
                'verification_method' => $data['verification_method'],
            ],
        ]);

        return redirect()->route('public.ticket.show', $submission->ticket_code);
    }
}
