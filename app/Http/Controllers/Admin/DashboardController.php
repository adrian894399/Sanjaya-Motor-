<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InspectionBooking;
use App\Models\Motorcycle;
use App\Models\ShowroomSetting;
use App\Models\Submission;
use App\Models\Testimonial;
use App\Models\Transaction;
use App\Models\WhatsappAdmin;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $readyCount = Motorcycle::query()->ready()->count();
        $soldThisMonth = Transaction::query()
            ->sales()
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->count();

        $pendingSubmissions = Submission::query()->where('status', Submission::STATUS_PENDING)->count();
        $pendingBookings = InspectionBooking::query()->where('status', 'pending')->count();

        $readyAssetValue = (int) Motorcycle::query()->ready()->sum('price');
        $monthlyRevenue = (int) Transaction::query()
            ->sales()
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->sum('final_price');

        $waAdmins = WhatsappAdmin::query()->orderByDesc('total_clicks')->get();
        $totalWaClicks = (int) $waAdmins->sum('total_clicks');

        $rawStyleCounts = Motorcycle::query()
            ->ready()
            ->selectRaw('style, COUNT(*) as total')
            ->groupBy('style')
            ->pluck('total', 'style')
            ->all();

        $styleDistribution = collect(Motorcycle::STYLES)->map(function (string $style) use ($rawStyleCounts, $readyCount): array {
            $count = (int) ($rawStyleCounts[$style] ?? 0);
            $pct = $readyCount > 0 ? (int) round(($count / $readyCount) * 100) : 0;

            return ['style' => $style, 'count' => $count, 'percent' => $pct];
        });

        return view('admin.dashboard', [
            'kpi' => [
                'ready_count' => $readyCount,
                'sold_month' => $soldThisMonth,
                'pending_submissions' => $pendingSubmissions + $pendingBookings,
                'pending_bookings' => $pendingBookings,
                'ready_asset_value' => $readyAssetValue,
                'monthly_revenue' => $monthlyRevenue,
                'total_wa_clicks' => $totalWaClicks,
                'avg_unit_price' => $readyCount > 0 ? (int) round($readyAssetValue / $readyCount) : 0,
            ],
            'recentActivities' => $this->buildRecentActivities(),
            'styleDistribution' => $styleDistribution,
            'waAdmins' => $waAdmins,
            'slotCapacity' => 35,
            'testimonials' => Testimonial::query()->ordered()->get(),
        ]);
    }

    public function exportPdf(Request $request): Response
    {
        $readyCount = Motorcycle::query()->ready()->count();
        $soldThisMonth = Transaction::query()
            ->sales()
            ->whereYear('transaction_date', now()->year)
            ->whereMonth('transaction_date', now()->month)
            ->count();

        $kpi = [
            'ready_count' => $readyCount,
            'sold_month' => $soldThisMonth,
            'monthly_revenue' => (int) Transaction::query()
                ->sales()
                ->whereYear('transaction_date', now()->year)
                ->whereMonth('transaction_date', now()->month)
                ->sum('final_price'),
            'ready_asset_value' => (int) Motorcycle::query()->ready()->sum('price'),
        ];

        $pdf = Pdf::loadView('pdf.dashboard-summary', [
            'kpi' => $kpi,
            'recentTransactions' => Transaction::query()->latest('transaction_date')->limit(15)->get(),
            'waAdmins' => WhatsappAdmin::query()->orderByDesc('total_clicks')->get(),
            'settings' => ShowroomSetting::getAllCached(),
            'user' => $request->user(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('ringkasan-showroom-sanjaya-' . now()->format('Ymd') . '.pdf');
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    private function buildRecentActivities(): Collection
    {
        $subRows = Submission::query()
            ->with('targetMotorcycle')
            ->latest()
            ->limit(6)
            ->get()
            ->map(function (Submission $sub): array {
                $p = $sub->payload_json ?? [];
                $detail = $sub->targetMotorcycle?->full_name
                    ?? trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? '-'));
                $subInfo = $sub->type === Submission::TYPE_CREDIT
                    ? (($p['leasing_name'] ?? 'Leasing') . ' • Rp ' . number_format((int) ($p['monthly_installment'] ?? 0), 0, ',', '.') . '/bln')
                    : ($p['scheme'] ?? ($p['trade_in_payment'] ?? 'Pengajuan Web'));

                $tab = match ($sub->type) {
                    Submission::TYPE_TRADE_IN => 'trade_in',
                    Submission::TYPE_CREDIT => 'credit',
                    default => 'sell',
                };

                return [
                    'kind' => 'submission',
                    'code' => '#' . $sub->ticket_code,
                    'customer_name' => $sub->customer_name,
                    'customer_wa' => $sub->customer_wa,
                    'service_label' => $sub->typeLabel(),
                    'detail_title' => $detail,
                    'detail_sub' => $subInfo,
                    'status' => $sub->status,
                    'status_label' => $sub->statusLabel(),
                    'detail_url' => route('admin.submissions.index', ['tab' => $tab]),
                    'wa_text' => "Halo {$sub->customer_name}, kami dari Sanjaya Motor Bandung menindaklanjuti tiket #{$sub->ticket_code}.",
                    'created_at' => $sub->created_at,
                ];
            });

        $bookingStatusLabels = [
            'pending' => 'Menunggu',
            'confirmed' => 'Terkonfirmasi',
            'completed' => 'Selesai',
            'cancelled' => 'Batal',
        ];

        $bookingRows = InspectionBooking::query()
            ->with('motorcycle')
            ->latest()
            ->limit(6)
            ->get()
            ->map(function (InspectionBooking $bk) use ($bookingStatusLabels): array {
                $code = '#BK-' . str_pad((string) $bk->id, 4, '0', STR_PAD_LEFT);
                $unitName = $bk->motorcycle?->full_name ?? 'Unit Showroom';
                $visitDate = $bk->visit_date?->translatedFormat('d M Y') ?? '-';

                return [
                    'kind' => 'booking',
                    'code' => $code,
                    'customer_name' => $bk->customer_name,
                    'customer_wa' => $bk->customer_wa,
                    'service_label' => 'Jadwal Cek Unit',
                    'detail_title' => $unitName,
                    'detail_sub' => "{$visitDate} • {$bk->visit_slot}",
                    'status' => $bk->status,
                    'status_label' => $bookingStatusLabels[$bk->status] ?? ucfirst($bk->status),
                    'detail_url' => route('admin.submissions.index', ['tab' => 'bookings']),
                    'wa_text' => "Halo {$bk->customer_name}, kami dari Sanjaya Motor Bandung mengonfirmasi jadwal cek unit {$unitName} pada {$visitDate} sesi {$bk->visit_slot} di Jl. Ibu Inggit Garnasih (Ciateul) No. 147, Bandung.",
                    'created_at' => $bk->created_at,
                ];
            });

        return $subRows
            ->concat($bookingRows)
            ->sortByDesc('created_at')
            ->take(7)
            ->values();
    }
}
