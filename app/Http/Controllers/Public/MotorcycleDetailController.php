<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreBookingRequest;
use App\Models\InspectionBooking;
use App\Models\Motorcycle;
use App\Services\CreditCalculatorService;
use App\Services\SubmissionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MotorcycleDetailController extends Controller
{
    public function show(Motorcycle $motorcycle, CreditCalculatorService $creditCalculator): View
    {
        $motorcycle->load(['photos', 'primaryPhoto']);

        $relatedUnits = Motorcycle::query()
            ->with('primaryPhoto')
            ->ready()
            ->where('id', '!=', $motorcycle->id)
            ->orderByRaw('CASE WHEN style = ? THEN 0 ELSE 1 END', [$motorcycle->style])
            ->latest()
            ->limit(4)
            ->get();

        $lowestMonthly = $creditCalculator->resolveLowestMonthlyEstimate($motorcycle->price);

        $waMessage = "Halo Admin Sanjaya Motor Bandung, saya tertarik dengan unit {$motorcycle->full_name} ({$motorcycle->year}, Plat {$motorcycle->plate_number}) seharga Rp " . number_format($motorcycle->price, 0, ',', '.') . '. Apakah unit ini masih tersedia?';

        return view('public.motorcycle-detail', [
            'motorcycle' => $motorcycle,
            'relatedUnits' => $relatedUnits,
            'lowestMonthly' => $lowestMonthly,
            'bookingSlots' => InspectionBooking::SLOTS,
            'waMessage' => $waMessage,
        ]);
    }

    public function storeBooking(
        StoreBookingRequest $request,
        Motorcycle $motorcycle,
        SubmissionService $submissionService
    ): RedirectResponse {
        $data = $request->validated();

        $booking = InspectionBooking::query()->create([
            'motorcycle_id' => $motorcycle->id,
            'customer_name' => $data['customer_name'],
            'customer_wa' => $submissionService->normalizeWhatsapp($data['customer_wa']),
            'visit_date' => $data['visit_date'],
            'visit_slot' => $data['visit_slot'],
            'notes' => $data['notes'] ?? null,
            'status' => 'pending',
        ]);

        return back()->with('booking_success', [
            'code' => '#BK-' . str_pad((string) $booking->id, 4, '0', STR_PAD_LEFT),
            'customer_name' => $booking->customer_name,
            'visit_date' => $booking->visit_date->translatedFormat('d F Y'),
            'visit_slot' => $booking->visit_slot,
            'unit' => $motorcycle->full_name,
        ]);
    }
}
