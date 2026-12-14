<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RuleAuditLog;
use App\Models\ShowroomSetting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AuditLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $category = trim((string) $request->query('category', ''));

        $logs = RuleAuditLog::query()
            ->with('user')
            ->when($search !== '', fn ($q) => $q->where('item_name', 'like', "%{$search}%")->orWhere('new_value', 'like', "%{$search}%"))
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        $topCategory = RuleAuditLog::query()
            ->selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->orderByDesc('total')
            ->first();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'search' => $search,
            'category' => $category,
            'categories' => ['Harga Acuan', 'Aturan Potongan', 'Leasing'],
            'stats' => [
                'total' => RuleAuditLog::query()->count(),
                'this_month' => RuleAuditLog::query()
                    ->whereYear('created_at', now()->year)
                    ->whereMonth('created_at', now()->month)
                    ->count(),
                'top_category' => $topCategory?->category ?? 'Belum ada',
                'top_count' => $topCategory?->total ?? 0,
                'hash' => strtoupper(substr(hash('sha256', (string) RuleAuditLog::query()->max('id') . '-SANJAYA'), 0, 12)),
            ],
        ]);
    }

    public function exportCsv(): StreamedResponse
    {
        $logs = RuleAuditLog::query()->with('user')->latest('created_at')->get();
        $filename = 'audit-log-sanjaya-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($logs): void {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'Waktu', 'Diubah Oleh', 'Role', 'Kategori', 'Item / Aturan', 'Nilai Lama', 'Nilai Baru']);
            foreach ($logs as $log) {
                fputcsv($out, [
                    $log->id,
                    $log->created_at?->format('Y-m-d H:i:s'),
                    $log->user?->name ?? 'Sistem',
                    $log->user?->role ?? '-',
                    $log->category,
                    $log->item_name,
                    $log->old_value ?? '-',
                    $log->new_value ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function downloadCertificatePdf(Request $request): Response
    {
        $logs = RuleAuditLog::query()->with('user')->latest('created_at')->limit(50)->get();
        $settings = ShowroomSetting::getAllCached();
        $integrityHash = strtoupper(hash('sha256', $logs->pluck('id')->implode('-') . '|SANJAYA-CIATEUL-147'));

        $pdf = Pdf::loadView('pdf.sertifikat-audit', [
            'logs' => $logs,
            'settings' => $settings,
            'owner' => $request->user(),
            'integrityHash' => $integrityHash,
            'generatedAt' => now(),
        ])->setPaper('a4', 'portrait');

        return $pdf->download('sertifikat-audit-sanjaya-motor-' . now()->format('Ymd') . '.pdf');
    }
}
