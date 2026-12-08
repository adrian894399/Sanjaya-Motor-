<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreTradeInSubmissionRequest;
use App\Models\Motorcycle;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TradeInController extends Controller
{
    private const CONDITION_OPTIONS = [
        'Surat Lengkap (BPKB & STNK Asli)',
        'Pajak Hidup',
        'Pajak Telat / Mati',
        'Body Mulus Terawat',
        'Baret Wajar Pemakaian',
        'Perlu Servis Ringan',
    ];

    public function index(Request $request): View
    {
        $motorcycles = Motorcycle::query()
            ->with('primaryPhoto')
            ->ready()
            ->orderBy('brand')
            ->orderBy('model')
            ->get();

        $selectedMotorId = (int) $request->query('motor', $motorcycles->first()?->id ?? 0);

        return view('public.trade-in', [
            'brands' => Motorcycle::BRANDS,
            'motorcycles' => $motorcycles,
            'conditionOptions' => self::CONDITION_OPTIONS,
            'selectedMotorId' => $selectedMotorId,
            'tradeInConfig' => [
                'selectedMotorId' => $selectedMotorId,
                'motorcycles' => $motorcycles->map(fn (Motorcycle $m): array => [
                    'id' => $m->id,
                    'name' => "{$m->full_name} ({$m->year})",
                    'price' => $m->price,
                    'photo' => $m->primary_photo_url,
                    'mileage' => $m->mileage,
                    'plate' => $m->plate_number,
                ])->values(),
            ],
        ]);
    }

    public function store(
        StoreTradeInSubmissionRequest $request,
        SubmissionService $submissionService
    ): RedirectResponse {
        $data = $request->validated();
        $targetUnit = Motorcycle::query()->findOrFail($data['target_motorcycle_id']);

        $photos = $submissionService->storeUploadedPhotos([
            'front' => $request->file('photo_front'),
            'rear' => $request->file('photo_rear'),
            'side' => $request->file('photo_side'),
            'speedometer' => $request->file('photo_speedometer'),
        ]);

        $submission = $submissionService->createSubmission(Submission::TYPE_TRADE_IN, [
            'customer_name' => $data['customer_name'],
            'customer_wa' => $data['customer_wa'],
            'customer_city' => $data['customer_city'],
            'target_motorcycle_id' => $targetUnit->id,
            'estimated_value' => null,
            'payload_json' => [
                'old_brand' => $data['old_brand'],
                'old_model' => trim($data['old_model']),
                'old_year' => (int) $data['old_year'],
                'old_mileage' => (int) $data['old_mileage'],
                'old_plate_number' => trim($data['old_plate_number']),
                'conditions' => $data['conditions'],
                'target_unit_price' => $targetUnit->price,
                'trade_in_payment' => $data['trade_in_payment'],
                'notes' => $data['notes'] ?? null,
                'photos' => $photos,
            ],
        ]);

        return redirect()->route('public.ticket.show', $submission->ticket_code);
    }
}
