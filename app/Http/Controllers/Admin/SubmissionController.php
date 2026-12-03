<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StorePurchaseTransactionRequest;
use App\Models\InspectionBooking;
use App\Models\Leasing;
use App\Models\Submission;
use App\Services\ExcelExportService;
use App\Services\TransactionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'sell');
        $search = trim((string) $request->query('search', ''));
        $status = trim((string) $request->query('status', ''));
        $leasingCode = trim((string) $request->query('leasing', ''));

        $pendingSubs = Submission::query()->where('status', Submission::STATUS_PENDING)->count();
        $pendingBookings = InspectionBooking::query()->where('status', 'pending')->count();

        $counts = [
            'sell' => Submission::query()->ofType([Submission::TYPE_SELL, Submission::TYPE_CONSIGNMENT])->count(),
            'trade_in' => Submission::query()->ofType(Submission::TYPE_TRADE_IN)->count(),
            'credit' => Submission::query()->ofType(Submission::TYPE_CREDIT)->count(),
            'bookings' => InspectionBooking::query()->count(),
            'pending_bookings' => $pendingBookings,
            'pending' => $pendingSubs + $pendingBookings,
            'inspection' => Submission::query()->where('status', Submission::STATUS_INSPECTION)->count() + $pendingBookings,
            'deal' => Submission::query()->where('status', Submission::STATUS_DEAL)->count() + InspectionBooking::query()->where('status', 'completed')->count(),
        ];

        $submissions = collect();
        $bookings = collect();

        if ($tab === 'bookings') {
            $bookings = InspectionBooking::query()
                ->with('motorcycle')
                ->when($search !== '', function ($q) use ($search): void {
                    $q->where(function ($inner) use ($search): void {
                        $inner->where('customer_name', 'like', "%{$search}%")
                            ->orWhere('customer_wa', 'like', "%{$search}%")
                            ->orWhereHas('motorcycle', function ($mq) use ($search): void {
                                $mq->where('brand', 'like', "%{$search}%")
                                    ->orWhere('model', 'like', "%{$search}%")
                                    ->orWhere('plate_number', 'like', "%{$search}%");
                            });
                    });
                })
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->latest()
                ->paginate(10)
                ->withQueryString();
        } else {
            $types = match ($tab) {
                'trade_in' => [Submission::TYPE_TRADE_IN],
                'credit' => [Submission::TYPE_CREDIT],
                default => [Submission::TYPE_SELL, Submission::TYPE_CONSIGNMENT],
            };

            $submissions = Submission::query()
                ->with(['targetMotorcycle', 'transaction', 'handler'])
                ->ofType($types)
                ->when($search !== '', function ($q) use ($search): void {
                    $q->where(function ($inner) use ($search): void {
                        $inner->where('ticket_code', 'like', "%{$search}%")
                            ->orWhere('customer_name', 'like', "%{$search}%")
                            ->orWhere('customer_wa', 'like', "%{$search}%");
                    });
                })
                ->when($status !== '', fn ($q) => $q->where('status', $status))
                ->when($tab === 'credit' && $leasingCode !== '', fn ($q) => $q->where('payload_json->leasing_code', $leasingCode))
                ->latest()
                ->paginate(10)
                ->withQueryString();
        }

        return view('admin.submissions.index', [
            'tab' => $tab,
            'search' => $search,
            'status' => $status,
            'leasingCode' => $leasingCode,
            'counts' => $counts,
            'submissions' => $submissions,
            'bookings' => $bookings,
            'leasings' => Leasing::query()->active()->get(),
        ]);
    }

    public function updateStatus(Request $request, Submission $submission): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                Submission::STATUS_PENDING,
                Submission::STATUS_CONTACTED,
                Submission::STATUS_INSPECTION,
                Submission::STATUS_DEAL,
                Submission::STATUS_REJECTED,
            ])],
        ]);

        $submission->update([
            'status' => $validated['status'],
            'handled_by' => $request->user()->id,
        ]);

        return back()->with('success', "Status tiket #{$submission->ticket_code} diperbarui menjadi {$submission->statusLabel()}.");
    }

    public function recordPurchase(
        StorePurchaseTransactionRequest $request,
        Submission $submission,
        TransactionService $transactionService
    ): RedirectResponse {
        $transaction = $transactionService->recordPurchaseFromSubmission(
            $submission,
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('admin.transactions.invoice', $transaction)
            ->with('success', "Transaksi pembelian tiket #{$submission->ticket_code} tercatat. Faktur {$transaction->invoice_number} siap dicetak.");
    }

    public function updateBookingStatus(Request $request, InspectionBooking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'confirmed', 'completed', 'cancelled'])],
        ]);

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status jadwal cek unit {$booking->customer_name} berhasil diperbarui.");
    }

    public function exportCsv(Request $request, ExcelExportService $excel): StreamedResponse
    {
        $tab = (string) $request->query('tab', 'all');

        if ($tab === 'bookings') {
            $rowsData = InspectionBooking::query()->with('motorcycle')->latest()->get();
            $headers = ['No', 'Kode Booking', 'Tanggal Daftar', 'Nama Pengunjung', 'No. WhatsApp', 'Unit Dicek', 'Plat Nomor', 'Tanggal Kunjungan', 'Sesi Jam', 'Catatan', 'Status'];
            $types = ['number', 'string', 'string', 'string', 'string', 'string', 'string', 'string', 'string', 'string', 'string'];

            $rows = [];
            foreach ($rowsData as $idx => $row) {
                $rows[] = [
                    $idx + 1,
                    'BK-' . str_pad((string) $row->id, 4, '0', STR_PAD_LEFT),
                    $row->created_at?->format('d/m/Y H:i') ?? '-',
                    $row->customer_name,
                    $row->customer_wa,
                    $row->motorcycle?->full_name ?? '-',
                    $row->motorcycle?->plate_number ?? '-',
                    $row->visit_date?->format('d/m/Y') ?? '-',
                    $row->visit_slot,
                    $row->notes ?: '-',
                    strtoupper($row->status),
                ];
            }

            return $excel->download(
                'laporan-jadwal-cek-unit-' . now()->format('Ymd-His') . '.xlsx',
                'Jadwal Cek Unit',
                'LAPORAN JADWAL CEK UNIT SHOWROOM SANJAYA MOTOR',
                $headers,
                $rows,
                $types
            );
        }

        $query = Submission::query()->with('targetMotorcycle')->latest();
        $label = 'SEMUA PENGAJUAN PELANGGAN';

        if ($tab === 'sell') {
            $query->ofType([Submission::TYPE_SELL, Submission::TYPE_CONSIGNMENT]);
            $label = 'PENGAJUAN JUAL & TITIP MOTOR';
        } elseif ($tab === 'trade_in') {
            $query->ofType(Submission::TYPE_TRADE_IN);
            $label = 'PENGAJUAN TUKAR TAMBAH (TRADE-IN)';
        } elseif ($tab === 'credit') {
            $query->ofType(Submission::TYPE_CREDIT);
            $label = 'PENGAJUAN KREDIT MULTI-LEASING';
        }

        $rowsData = $query->get();
        $headers = ['No', 'Kode Tiket', 'Tanggal Masuk', 'Jenis Layanan', 'Nama Pelanggan', 'No. WhatsApp', 'Domisili', 'Detail Unit / Pengajuan', 'Status'];
        $types = ['number', 'string', 'string', 'string', 'string', 'string', 'string', 'string', 'string'];

        $rows = [];
        foreach ($rowsData as $idx => $row) {
            $p = $row->payload_json ?? [];
            $detail = match ($row->type) {
                Submission::TYPE_CREDIT => ($row->targetMotorcycle?->full_name ?? '-') . ' | ' . ($p['leasing_name'] ?? '-') . ' | DP Rp ' . number_format((int) ($p['dp_amount'] ?? 0), 0, ',', '.') . ' | ' . ($p['tenor_months'] ?? '-') . ' bln',
                Submission::TYPE_TRADE_IN => trim(($p['old_brand'] ?? '') . ' ' . ($p['old_model'] ?? '') . ' (' . ($p['old_year'] ?? '-') . ')') . ' -> ' . ($row->targetMotorcycle?->full_name ?? '-'),
                default => trim(($p['brand'] ?? '') . ' ' . ($p['model'] ?? '') . ' (' . ($p['year'] ?? '-') . ')') . ' | Plat ' . ($p['plate_number'] ?? '-'),
            };

            $rows[] = [
                $idx + 1,
                '#' . $row->ticket_code,
                $row->created_at?->format('d/m/Y H:i') ?? '-',
                $row->typeLabel(),
                $row->customer_name,
                $row->customer_wa,
                $row->customer_city ?: '-',
                $detail,
                $row->statusLabel(),
            ];
        }

        return $excel->download(
            "laporan-pengajuan-{$tab}-" . now()->format('Ymd-His') . '.xlsx',
            'Pengajuan Masuk',
            "LAPORAN {$label} — SANJAYA MOTOR",
            $headers,
            $rows,
            $types
        );
    }
}
