<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportMotorcyclesRequest;
use App\Services\ExcelExportService;
use App\Services\MotorcycleImportService;
use Illuminate\Http\RedirectResponse;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MotorcycleImportController extends Controller
{
    public function downloadTemplate(ExcelExportService $excel): StreamedResponse
    {
        $headers = [
            'merek',
            'model',
            'style',
            'tahun',
            'warna',
            'kilometer',
            'engine_cc',
            'plat_nomor',
            'no_rangka',
            'no_mesin',
            'status_pajak',
            'harga',
            'status',
            'badge',
            'deskripsi',
        ];

        $columnTypes = [
            'string',
            'string',
            'string',
            'number',
            'string',
            'number',
            'number',
            'string',
            'string',
            'string',
            'string',
            'number',
            'string',
            'string',
            'string',
        ];

        $sampleRows = [
            [
                'Honda',
                'All New Beat Deluxe Smart Key',
                'Matic',
                2026,
                'Hitam Doff',
                8500,
                110,
                'D 9001 CON',
                '',
                '',
                'Plat D Bandung - Surat Lengkap',
                18900000,
                'ready',
                'Tahun 2026',
                'Unit contoh (hapus baris ini sebelum import). Garansi mesin 30 hari.',
            ],
            [
                'Yamaha',
                'NMAX Turbo Tech MAX',
                'Matic',
                2025,
                'Magma Black',
                1200,
                155,
                'D 9002 CON',
                '',
                '',
                'Plat D Bandung - Surat Lengkap',
                39800000,
                'ready',
                'KM Rendah',
                'Unit contoh KM rendah. Surat lengkap BPKB & STNK asli.',
            ],
            [
                'Honda',
                'CUV e: (Listrik)',
                'Matic',
                2025,
                'Putih',
                2500,
                0,
                'D 9003 CON',
                '',
                '',
                'Plat D Bandung - Surat Lengkap',
                29000000,
                'ready',
                'Motor Listrik',
                'Isi engine_cc = 0 untuk motor listrik. Isi status = sold dan harga = 0 untuk unit terjual.',
            ],
        ];

        return $excel->download(
            'template-import-stok-sanjaya-motor.xlsx',
            'Template Import Stok',
            'TEMPLATE IMPORT STOK MOTOR — SANJAYA MOTOR BANDUNG',
            $headers,
            $sampleRows,
            $columnTypes
        );
    }

    public function store(ImportMotorcyclesRequest $request, MotorcycleImportService $importService): RedirectResponse
    {
        try {
            $summary = $importService->import(
                $request->file('file'),
                $request->file('photos_zip'),
                $request->user()
            );
        } catch (RuntimeException $e) {
            return redirect()
                ->route('admin.motorcycles.index')
                ->withErrors(['import' => $e->getMessage()]);
        }

        $totalImported = $summary['created'] + $summary['updated'];
        $photoMsg = $summary['photos_attached'] > 0
            ? " serta {$summary['photos_attached']} foto otomatis terpasang ke {$summary['units_with_photos']} unit"
            : '';

        return redirect()
            ->route('admin.motorcycles.index')
            ->with('success', "Import selesai: {$summary['created']} unit baru ditambahkan, {$summary['updated']} unit diperbarui{$photoMsg} (total {$totalImported} unit diproses).")
            ->with('import_summary', $summary);
    }
}
