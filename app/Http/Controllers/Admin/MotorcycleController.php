<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\MarkSoldRequest;
use App\Http\Requests\Admin\StoreMotorcycleRequest;
use App\Models\Motorcycle;
use App\Models\MotorcyclePhoto;
use App\Models\Submission;
use App\Models\Transaction;
use App\Services\ExcelExportService;
use App\Services\TransactionService;
use App\Services\WatermarkService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MotorcycleController extends Controller
{
    public function __construct(private readonly WatermarkService $watermarkService) {}
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'brand' => trim((string) $request->query('brand', '')),
            'style' => trim((string) $request->query('style', '')),
            'status' => (string) $request->query('status', 'all'),
        ];

        $isTrashedView = $filters['status'] === 'trashed';

        $motorcyclesQuery = $isTrashedView
            ? Motorcycle::onlyTrashed()
                ->with(['primaryPhoto', 'saleTransaction'])
                ->filter([...$filters, 'status' => 'all'])
                ->latest('deleted_at')
                ->orderByDesc('id')
            : Motorcycle::query()
                ->with(['primaryPhoto', 'saleTransaction'])
                ->filter($filters)
                ->orderByRaw("CASE WHEN status = 'ready' THEN 0 ELSE 1 END")
                ->latest('created_at')
                ->latest('updated_at')
                ->orderByDesc('id');

        $motorcycles = $motorcyclesQuery
            ->paginate(10)
            ->withQueryString();

        $webSubmissions = Submission::query()
            ->where('type', Submission::TYPE_TRADE_IN)
            ->whereNotIn('status', [Submission::STATUS_DEAL, Submission::STATUS_REJECTED])
            ->latest()
            ->limit(30)
            ->get()
            ->map(fn (Submission $s): array => [
                'id' => $s->id,
                'label' => "#{$s->ticket_code} — {$s->customer_name} ({$s->typeLabel()})",
                'customer_name' => $s->customer_name,
                'customer_wa' => $s->customer_wa,
                'customer_city' => $s->customer_city ?? '',
                'target_motorcycle_id' => $s->target_motorcycle_id,
                'payment_method' => 'cash',
                'dp_amount' => null,
                'tenor_months' => null,
            ]);

        return view('admin.motorcycles.index', [
            'motorcycles' => $motorcycles,
            'filters' => $filters,
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
            'webSubmissions' => $webSubmissions,
            'stats' => [
                'ready_count' => Motorcycle::query()->ready()->count(),
                'sold_month' => Transaction::query()->sales()->whereMonth('transaction_date', now()->month)->count(),
                'asset_value' => (int) Motorcycle::query()->ready()->sum('price'),
                'trashed_count' => Motorcycle::onlyTrashed()->count(),
            ],
        ]);
    }

    public function create(): View
    {
        return view('admin.motorcycles.form', [
            'motorcycle' => new Motorcycle(['year' => now()->year, 'status' => Motorcycle::STATUS_READY]),
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
        ]);
    }

    public function store(StoreMotorcycleRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $photos = $request->file('photos', []);
        unset($data['photos']);

        $motorcycle = Motorcycle::query()->create([
            ...$data,
            'status' => Motorcycle::STATUS_READY,
            'created_by' => $request->user()->id,
            'updated_by' => $request->user()->id,
        ]);

        $this->storePhotos($motorcycle, $photos, true);

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', "Unit {$motorcycle->full_name} berhasil ditambahkan ke stok.");
    }

    public function edit(Motorcycle $motorcycle): View
    {
        $motorcycle->load('photos');

        return view('admin.motorcycles.form', [
            'motorcycle' => $motorcycle,
            'brands' => Motorcycle::BRANDS,
            'styles' => Motorcycle::STYLES,
        ]);
    }

    public function update(StoreMotorcycleRequest $request, Motorcycle $motorcycle): RedirectResponse
    {
        $data = $request->validated();
        $photos = $request->file('photos', []);
        unset($data['photos']);

        $motorcycle->update([
            ...$data,
            'updated_by' => $request->user()->id,
        ]);

        if ($request->filled('primary_photo_id')) {
            $motorcycle->photos()->update(['is_primary' => false]);
            $motorcycle->photos()->whereKey((int) $request->input('primary_photo_id'))->update(['is_primary' => true]);
        }

        if ($photos !== []) {
            $hasPrimary = $motorcycle->photos()->where('is_primary', true)->exists();
            $this->storePhotos($motorcycle, $photos, ! $hasPrimary);
        }

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', "Data unit {$motorcycle->full_name} berhasil diperbarui.");
    }

    public function destroyPhoto(Motorcycle $motorcycle, MotorcyclePhoto $photo): RedirectResponse
    {
        abort_unless($photo->motorcycle_id === $motorcycle->id, 404);

        if (! str_starts_with($photo->file_path, 'http') && ! str_starts_with(ltrim($photo->file_path, '/'), 'images/')) {
            Storage::disk('public')->delete($photo->file_path);
            $this->watermarkService->deleteBackup($photo->file_path);
        }

        $wasPrimary = $photo->is_primary;
        $photo->delete();

        if ($wasPrimary) {
            $motorcycle->photos()->first()?->update(['is_primary' => true]);
        }

        return back()->with('success', 'Foto unit berhasil dihapus.');
    }

    public function destroy(Request $request, Motorcycle $motorcycle): RedirectResponse
    {
        $name = $motorcycle->full_name;
        $motorcycle->update(['updated_by' => $request->user()->id]);
        $motorcycle->delete();

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', "Unit {$name} dipindahkan ke Arsip Dihapus (Soft Delete) dan dapat dipulihkan kapan saja.");
    }

    public function restore(Request $request, Motorcycle $motorcycle): RedirectResponse
    {
        if ($motorcycle->trashed()) {
            $motorcycle->restore();
            $motorcycle->created_at = now();
            $motorcycle->updated_by = $request->user()->id;
            $motorcycle->save();
        }

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', "Unit {$motorcycle->full_name} berhasil dipulihkan dan tampil paling atas di daftar stok aktif.");
    }

    public function markSold(
        MarkSoldRequest $request,
        Motorcycle $motorcycle,
        TransactionService $transactionService
    ): RedirectResponse {
        abort_if($motorcycle->status === Motorcycle::STATUS_SOLD, 422, 'Unit ini sudah berstatus terjual.');

        $transaction = $transactionService->markMotorcycleAsSold(
            $motorcycle,
            $request->validated(),
            $request->user()
        );

        return redirect()
            ->route('admin.transactions.invoice', $transaction)
            ->with('success', "Unit {$motorcycle->full_name} berhasil ditandai TERJUAL. Faktur {$transaction->invoice_number} siap dicetak.");
    }

    public function revertSold(
        Request $request,
        Motorcycle $motorcycle,
        TransactionService $transactionService
    ): RedirectResponse {
        abort_if($motorcycle->status !== Motorcycle::STATUS_SOLD, 422, 'Unit ini tidak berstatus terjual.');

        $invoiceNumber = $transactionService->revertMotorcycleSale($motorcycle, $request->user());

        $message = $invoiceNumber
            ? "Penjualan unit {$motorcycle->full_name} ({$invoiceNumber}) dibatalkan. Unit kembali berstatus READY dan tampil di katalog."
            : "Status unit {$motorcycle->full_name} berhasil dikembalikan ke READY dan tampil di katalog.";

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', $message);
    }

    public function exportCsv(ExcelExportService $excel): StreamedResponse
    {
        $units = Motorcycle::query()->orderByRaw("CASE WHEN status = 'ready' THEN 0 ELSE 1 END")->latest()->get();

        $headers = ['No', 'Merek', 'Model / Tipe', 'Style', 'Tahun', 'Warna', 'Kilometer', 'CC', 'Plat Nomor', 'No. Rangka', 'No. Mesin', 'Status Pajak', 'Harga Jual', 'Status'];
        $types = ['number', 'string', 'string', 'string', 'number', 'string', 'number', 'number', 'string', 'string', 'string', 'string', 'currency', 'string'];

        $rows = [];
        foreach ($units as $idx => $u) {
            $rows[] = [
                $idx + 1,
                $u->brand,
                $u->model,
                $u->style,
                $u->year,
                $u->color,
                $u->mileage,
                $u->engine_cc,
                $u->plate_number ?: '-',
                $u->frame_number ?: '-',
                $u->engine_number ?: '-',
                $u->tax_status,
                $u->price,
                strtoupper($u->status),
            ];
        }

        return $excel->download(
            'laporan-stok-motor-sanjaya-' . now()->format('Ymd-His') . '.xlsx',
            'Stok Motor',
            'LAPORAN STOK MOTOR SHOWROOM SANJAYA MOTOR',
            $headers,
            $rows,
            $types
        );
    }

    /**
     * @param  array<int, \Illuminate\Http\UploadedFile>  $photos
     */
    private function storePhotos(Motorcycle $motorcycle, array $photos, bool $makeFirstPrimary): void
    {
        $nextOrder = (int) $motorcycle->photos()->max('sort_order') + 1;

        foreach ($photos as $index => $file) {
            $path = $file->store('motorcycles', 'public');
            $this->watermarkService->backupAndApply($path);

            $motorcycle->photos()->create([
                'file_path' => $path,
                'is_primary' => $makeFirstPrimary && $index === 0,
                'sort_order' => $nextOrder + $index,
            ]);
        }
    }
}
