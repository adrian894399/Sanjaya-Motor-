<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreSellSubmissionRequest;
use App\Models\Motorcycle;
use App\Models\Submission;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SellController extends Controller
{
    private const CONDITION_OPTIONS = [
        'Surat Lengkap (BPKB & STNK Asli)',
        'Pajak Hidup',
        'Pajak Telat / Mati',
        'Body Mulus Terawat',
        'Baret Wajar Pemakaian',
        'Perlu Servis Ringan',
    ];

    public function index(): View
    {
        return view('public.sell', [
            'brands' => Motorcycle::BRANDS,
            'conditionOptions' => self::CONDITION_OPTIONS,
        ]);
    }

    public function store(
        StoreSellSubmissionRequest $request,
        SubmissionService $submissionService
    ): RedirectResponse {
        $data = $request->validated();

        $photos = $submissionService->storeUploadedPhotos([
            'front' => $request->file('photo_front'),
            'rear' => $request->file('photo_rear'),
            'side' => $request->file('photo_side'),
            'speedometer' => $request->file('photo_speedometer'),
        ]);

        $submission = $submissionService->createSubmission(Submission::TYPE_SELL, [
            'customer_name' => $data['customer_name'],
            'customer_wa' => $data['customer_wa'],
            'customer_city' => $data['customer_city'],
            'estimated_value' => null,
            'payload_json' => [
                'scheme' => 'Cash Instan (Jual Putus)',
                'brand' => $data['brand'],
                'model' => trim($data['model']),
                'year' => (int) $data['year'],
                'mileage' => (int) $data['mileage'],
                'plate_number' => trim($data['plate_number']),
                'conditions' => $data['conditions'],
                'notes' => $data['notes'] ?? null,
                'photos' => $photos,
            ],
        ]);

        return redirect()->route('public.ticket.show', $submission->ticket_code);
    }
}
