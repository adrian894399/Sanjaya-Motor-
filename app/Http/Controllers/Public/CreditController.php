<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreCreditSubmissionRequest;
use App\Models\Leasing;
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

        $leasings = Leasing::query()
            ->active()
            ->with('tenors')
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

        $leasingPayload = $leasings->map(fn (Leasing $l): array => [
            'id' => $l->id,
            'name' => $l->name,
            'code' => $l->code,
            'min_dp' => $l->min_dp,
            'description' => $l->description,
            'tenors' => $l->tenors->map(fn ($t): array => [
                'tenor_months' => $t->tenor_months,
                'flat_interest_monthly' => $t->flat_interest_monthly,
                'admin_fee' => $t->admin_fee,
                'insurance_fee' => $t->insurance_fee,
            ])->values()->all(),
        ])->values();

        return view('public.credit', [
            'motorcycles' => $motorcycles,
            'leasings' => $leasings,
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
        $leasing = Leasing::query()->active()->with('tenors')->findOrFail($data['leasing_id']);
        $tenor = $leasing->tenors->firstWhere('tenor_months', (int) $data['tenor_months']);

        abort_unless($tenor !== null, 422, 'Tenor leasing tidak valid.');

        $dpAmount = max($leasing->min_dp, (int) $data['dp_amount']);
        $calc = $calculator->calculate($motorcycle->price, $dpAmount, $tenor);

        $submission = $submissionService->createSubmission(Submission::TYPE_CREDIT, [
            'customer_name' => $data['customer_name'],
            'customer_wa' => $data['customer_wa'],
            'customer_city' => $data['customer_city'],
            'target_motorcycle_id' => $motorcycle->id,
            'estimated_value' => $motorcycle->price,
            'payload_json' => [
                'leasing_id' => $leasing->id,
                'leasing_code' => $leasing->code,
                'leasing_name' => $leasing->name,
                'dp_amount' => $calc['dp_amount'],
                'tenor_months' => $calc['tenor_months'],
                'monthly_installment' => $calc['monthly_installment'],
                'principal' => $calc['principal'],
                'admin_fee' => $calc['admin_fee'],
                'insurance_fee' => $calc['insurance_fee'],
                'occupation' => $data['occupation'],
                'verification_method' => $data['verification_method'],
            ],
        ]);

        return redirect()->route('public.ticket.show', $submission->ticket_code);
    }
}
