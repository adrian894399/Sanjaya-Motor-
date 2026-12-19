<?php

namespace App\Services;

use App\Models\Motorcycle;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use RuntimeException;

/**
 * Bulk-imports motorcycles from .xlsx or .csv (supporting both official template
 * and direct showroom Excel format) and optionally attaches photos from a .zip
 * archive matched automatically by license plate number.
 */
class MotorcycleImportService
{
    /** @var array<string, array<int, string>> */
    private const HEADER_ALIASES = [
        'brand' => ['merek', 'merk', 'brand'],
        'model' => ['model', 'tipe', 'type', 'nama_motor', 'unit'],
        'style' => ['style', 'kategori', 'jenis', 'tipe_body'],
        'year' => ['tahun', 'year', 'thn'],
        'color' => ['warna', 'color'],
        'mileage' => ['kilometer', 'km', 'mileage', 'odometer'],
        'engine_cc' => ['engine_cc', 'cc', 'kapasitas_mesin'],
        'plate_number' => ['plat_nomor', 'nopol', 'no_polisi', 'plat', 'plate_number'],
        'frame_number' => ['no_rangka', 'frame_number', 'rangka'],
        'engine_number' => ['no_mesin', 'engine_number', 'mesin'],
        'tax_status' => ['status_pajak', 'pajak', 'tax_status'],
        'price' => ['harga', 'price', 'harga_jual', 'harga_otr'],
        'status' => ['status', 'ketersediaan'],
        'highlight_badge' => ['badge', 'highlight_badge', 'label'],
        'description' => ['deskripsi', 'description', 'keterangan'],
        'dp' => ['dp', 'uang_muka'],
        'ccl35x' => ['ccl35x', 'cicilan', 'angsuran'],
    ];

    public function __construct(
        private readonly SpreadsheetReaderService $spreadsheetReader,
        private readonly ZipPhotoAttachmentService $photoAttachmentService,
    ) {}

    /**
     * @return array{
     *     created: int,
     *     updated: int,
     *     skipped: int,
     *     photos_attached: int,
     *     units_with_photos: int,
     *     errors: array<int, string>
     * }
     */
    public function import(UploadedFile $dataFile, ?UploadedFile $photosZip, User $actor): array
    {
        $rows = $this->spreadsheetReader->readRows(
            $dataFile->getRealPath(),
            $dataFile->getClientOriginalExtension()
        );

        if ($rows === []) {
            throw new RuntimeException('File yang diunggah kosong atau tidak memiliki baris data.');
        }

        [$headerRowNum, $colMap] = $this->detectHeaderRow($rows);
        if ($headerRowNum === null || ! isset($colMap['model'], $colMap['plate_number'])) {
            throw new RuntimeException(
                'Header kolom tidak dikenali. Pastikan minimal terdapat kolom "model" (atau "tipe") dan "plat_nomor" (atau "nopol").'
            );
        }

        $zipPath = $photosZip?->getRealPath() ?: null;
        $photoIndex = $zipPath ? $this->photoAttachmentService->indexPhotos($zipPath) : [];

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $photosAttached = 0;
        $unitsWithPhotos = 0;
        $errors = [];

        foreach ($rows as $rowNum => $cols) {
            if ($rowNum <= $headerRowNum) {
                continue;
            }

            $parsed = $this->parseRow($cols, $colMap, $rowNum);
            if ($parsed['error'] !== null) {
                $skipped++;
                $errors[] = $parsed['error'];
                continue;
            }

            $data = $parsed['data'];
            $compactPlate = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) $data['plate_number'])) ?? '';
            $existing = Motorcycle::withTrashed()
                ->whereRaw("REPLACE(UPPER(plate_number), ' ', '') = ?", [$compactPlate])
                ->first();

            if ($existing) {
                if ($existing->trashed()) {
                    $existing->restore();
                    $existing->created_at = now();
                }
                $existing->update([
                    ...$data,
                    'updated_by' => $actor->id,
                ]);
                $motorcycle = $existing;
                $updated++;
            } else {
                $motorcycle = Motorcycle::query()->create([
                    ...$data,
                    'created_by' => $actor->id,
                    'updated_by' => $actor->id,
                ]);
                $created++;
            }

            if ($zipPath !== null) {
                $attached = $this->photoAttachmentService->attachToMotorcycle($motorcycle, $zipPath, $photoIndex);
                if ($attached > 0) {
                    $photosAttached += $attached;
                    $unitsWithPhotos++;
                }
            }
        }

        return [
            'created' => $created,
            'updated' => $updated,
            'skipped' => $skipped,
            'photos_attached' => $photosAttached,
            'units_with_photos' => $unitsWithPhotos,
            'errors' => $errors,
        ];
    }

    /**
     * @param  array<int, array<int, string>>  $rows
     * @return array{0: ?int, 1: array<string, int>}
     */
    private function detectHeaderRow(array $rows): array
    {
        $checked = 0;
        foreach ($rows as $rowNum => $cols) {
            $checked++;
            $map = [];

            foreach ($cols as $colIdx => $cell) {
                $norm = strtolower(preg_replace('/[^a-z0-9]+/i', '_', trim($cell)) ?? '');
                $norm = trim($norm, '_');
                if ($norm === '') {
                    continue;
                }

                foreach (self::HEADER_ALIASES as $field => $aliases) {
                    if (in_array($norm, $aliases, true) && ! isset($map[$field])) {
                        $map[$field] = $colIdx;
                    }
                }
            }

            if (isset($map['model'], $map['plate_number']) && ! isset($map['brand']) && $map['model'] >= 1) {
                $candidateBrandCol = $map['model'] - 1;
                if (! in_array($candidateBrandCol, $map, true)) {
                    $map['brand'] = $candidateBrandCol;
                }
            }

            if (isset($map['model'], $map['plate_number'])) {
                return [$rowNum, $map];
            }

            if ($checked >= 10) {
                break;
            }
        }

        return [null, []];
    }

    /**
     * @param  array<int, string>  $cols
     * @param  array<string, int>  $colMap
     * @return array{error: ?string, data: array<string, mixed>}
     */
    private function parseRow(array $cols, array $colMap, int $rowNum): array
    {
        $get = static fn (string $field): string => isset($colMap[$field]) ? trim((string) ($cols[$colMap[$field]] ?? '')) : '';

        $rawModel = $get('model');
        $rawPlate = strtoupper(preg_replace('/\s+/', ' ', $get('plate_number')) ?? '');

        if ($rawModel === '' || $rawPlate === '') {
            return ['error' => "Baris {$rowNum}: Model dan Plat Nomor wajib diisi.", 'data' => []];
        }

        $brand = $this->normalizeBrand($get('brand'), $rawModel);
        if ($brand === null) {
            $allowed = implode(', ', Motorcycle::BRANDS);

            return ['error' => "Baris {$rowNum} ({$rawPlate}): Merek tidak valid. Pilihan: {$allowed}.", 'data' => []];
        }

        $year = (int) preg_replace('/[^0-9]/', '', $get('year'));
        $maxYear = now()->year + 1;
        if ($year < 2005 || $year > $maxYear) {
            return ['error' => "Baris {$rowNum} ({$rawPlate}): Tahun rakitan harus antara 2005 dan {$maxYear}.", 'data' => []];
        }

        [$inferredStyle, $inferredCc] = $this->inferStyleAndCc($rawModel);
        $style = $this->normalizeStyle($get('style')) ?? $inferredStyle;

        $rawCc = $get('engine_cc');
        $engineCc = $rawCc !== '' ? (int) preg_replace('/[^0-9]/', '', $rawCc) : $inferredCc;

        $rawPrice = strtoupper($get('price'));
        $rawStatus = strtolower($get('status'));
        $isSold = in_array($rawStatus, ['sold', 'terjual', 'laku'], true)
            || str_contains($rawPrice, 'TERJUAL')
            || str_contains($rawPrice, 'SOLD');

        $price = $isSold ? 0 : (int) preg_replace('/[^0-9]/', '', $rawPrice);
        if (! $isSold && $price <= 0) {
            return ['error' => "Baris {$rowNum} ({$rawPlate}): Harga wajib angka positif untuk unit berstatus Ready.", 'data' => []];
        }

        $mileage = (int) preg_replace('/[^0-9]/', '', $get('mileage'));
        $color = $get('color') !== '' ? $get('color') : 'Sesuai Unit Showroom';
        $region = str_starts_with($rawPlate, 'Z ') ? 'Plat Z' : 'Plat D Bandung';
        $taxStatus = $get('tax_status') !== '' ? $get('tax_status') : "{$region} • Surat Lengkap";
        $badge = $get('highlight_badge') !== '' ? $get('highlight_badge') : null;

        $description = $get('description');
        if ($description === '') {
            $dp = (int) preg_replace('/[^0-9]/', '', $get('dp'));
            $ccl = (int) preg_replace('/[^0-9]/', '', $get('ccl35x'));
            $creditNote = ($dp > 0 && $ccl > 0)
                ? ' Tersedia kredit DP mulai Rp ' . number_format($dp, 0, ',', '.') . ' dengan angsuran 35x Rp ' . number_format($ccl, 0, ',', '.') . '/bln.'
                : '';

            $description = $isSold
                ? "Unit {$brand} {$rawModel} tahun {$year} ({$rawPlate}) telah terjual melalui showroom Sanjaya Motor Bandung."
                : "Unit {$brand} {$rawModel} tahun {$year} ({$rawPlate}) lolos inspeksi showroom Sanjaya Motor Bandung.{$creditNote} Surat lengkap BPKB & STNK asli, garansi mesin 30 hari.";
        }

        return [
            'error' => null,
            'data' => [
                'brand' => $brand,
                'model' => mb_substr($rawModel, 0, 120),
                'style' => $style,
                'year' => $year,
                'color' => mb_substr($color, 0, 60),
                'mileage' => max(0, min($mileage, 500_000)),
                'engine_cc' => max(0, min($engineCc, 1500)),
                'plate_number' => mb_substr($rawPlate, 0, 25),
                'frame_number' => $get('frame_number') !== '' ? mb_substr($get('frame_number'), 0, 60) : null,
                'engine_number' => $get('engine_number') !== '' ? mb_substr($get('engine_number'), 0, 60) : null,
                'tax_status' => mb_substr($taxStatus, 0, 80),
                'price' => $price,
                'highlight_badge' => $badge !== null ? mb_substr($badge, 0, 50) : null,
                'status' => $isSold ? Motorcycle::STATUS_SOLD : Motorcycle::STATUS_READY,
                'description' => mb_substr($description, 0, 2000),
            ],
        ];
    }

    private function normalizeBrand(string $rawBrand, string $rawModel): ?string
    {
        if (str_contains(strtoupper($rawModel), 'VARIO')) {
            return 'Honda';
        }

        foreach (Motorcycle::BRANDS as $brand) {
            if (strcasecmp($rawBrand, $brand) === 0) {
                return $brand;
            }
        }

        return null;
    }

    private function normalizeStyle(string $rawStyle): ?string
    {
        if ($rawStyle === '') {
            return null;
        }

        foreach (Motorcycle::STYLES as $style) {
            if (strcasecmp($rawStyle, $style) === 0) {
                return $style;
            }
        }

        $lower = strtolower($rawStyle);
        if (str_contains($lower, 'trail') || str_contains($lower, 'off')) {
            return 'Off-Road/Trail';
        }
        if (str_contains($lower, 'sport') || str_contains($lower, 'naked')) {
            return 'Sport';
        }
        if (str_contains($lower, 'bebek') || str_contains($lower, 'cub')) {
            return 'Bebek';
        }
        if (str_contains($lower, 'matic') || str_contains($lower, 'skutik')) {
            return 'Matic';
        }

        return null;
    }

    /**
     * @return array{0: string, 1: int}
     */
    private function inferStyleAndCc(string $rawModel): array
    {
        $m = strtoupper($rawModel);
        if (str_contains($m, 'CUV E')) {
            return ['Matic', 0];
        }
        if (str_contains($m, 'KLX') || str_contains($m, 'CRF') || str_contains($m, 'WR 155') || str_contains($m, 'WR155')) {
            return ['Off-Road/Trail', 150];
        }
        if (str_contains($m, 'SONIC') || str_contains($m, 'SATRIA') || str_contains($m, 'SUPRA') || str_contains($m, 'REVO') || str_contains($m, 'JUPITER')) {
            return ['Bebek', str_contains($m, '150') || str_contains($m, 'SONIC') || str_contains($m, 'SATRIA') ? 150 : 125];
        }
        if (str_contains($m, 'NINJA 250') || str_contains($m, 'CBR 250') || str_contains($m, 'R25')) {
            return ['Sport', 250];
        }
        if (str_contains($m, 'W 175') || str_contains($m, 'W175')) {
            return ['Sport', 177];
        }
        if (str_contains($m, 'VIXION') || str_contains($m, 'CBR 150') || str_contains($m, 'CB150') || str_contains($m, 'GSX')) {
            return ['Sport', 150];
        }
        if (str_contains($m, 'MT 15') || str_contains($m, 'MT-15') || str_contains($m, 'R 15') || str_contains($m, 'R15') || str_contains($m, 'XSR 155')) {
            return ['Sport', 155];
        }
        if (str_contains($m, 'VARIO 160') || str_contains($m, 'PCX 160') || str_contains($m, 'ADV 160') || str_contains($m, 'STYLO 160')) {
            return ['Matic', 160];
        }
        if (str_contains($m, 'AEROX') || str_contains($m, 'NMAX') || str_contains($m, 'LEXI')) {
            return ['Matic', 155];
        }
        if (str_contains($m, 'VARIO 125') || str_contains($m, 'LX 125') || str_contains($m, 'FREE GO') || str_contains($m, 'FREEGO') || str_contains($m, 'GEAR') || str_contains($m, 'MIO') || str_contains($m, 'FAZZIO') || str_contains($m, 'FILANO') || str_contains($m, 'FILLANO')) {
            return ['Matic', 125];
        }

        return ['Matic', 110];
    }
}
