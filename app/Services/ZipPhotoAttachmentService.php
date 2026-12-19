<?php

namespace App\Services;

use App\Models\Motorcycle;
use App\Models\MotorcyclePhoto;
use Illuminate\Support\Facades\Storage;

/**
 * Matches motorcycle photos inside a .zip archive by normalized license plate
 * number, auto-orients/optimizes images via GD, and attaches them to a unit.
 */
class ZipPhotoAttachmentService
{
    private const IMAGE_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp'];

    public function __construct(
        private readonly ZipReaderService $zipReader,
        private readonly WatermarkService $watermarkService,
    ) {}

    /**
     * @return array<string, array<int, array{name: string, method: int, comp_size: int, uncomp_size: int, local_offset: int}>>
     */
    public function indexPhotos(string $zipPath): array
    {
        $byCompact = [];

        foreach ($this->zipReader->listEntries($zipPath) as $entry) {
            $ext = strtolower(pathinfo($entry['name'], PATHINFO_EXTENSION));
            if (! in_array($ext, self::IMAGE_EXTENSIONS, true)) {
                continue;
            }

            $baseName = pathinfo($entry['name'], PATHINFO_FILENAME);
            $clean = strtoupper(trim($baseName));
            $plateBase = preg_replace('/\s*\(\d+\)\s*$/', '', $clean) ?? $clean;
            $plateBase = preg_replace('/[\s_-]+\d+\s*$/', '', $plateBase) ?? $plateBase;
            $compact = preg_replace('/[^A-Z0-9]/', '', $plateBase) ?? '';

            if ($compact !== '') {
                $byCompact[$compact][] = $entry;
            }
        }

        foreach ($byCompact as &$list) {
            usort($list, static function (array $a, array $b): int {
                $aHasNum = (bool) preg_match('/[\s_-]+\d+\.[^.]+$/', basename($a['name']));
                $bHasNum = (bool) preg_match('/[\s_-]+\d+\.[^.]+$/', basename($b['name']));

                return $aHasNum !== $bHasNum
                    ? $aHasNum <=> $bHasNum
                    : strcmp(basename($a['name']), basename($b['name']));
            });
        }
        unset($list);

        return $byCompact;
    }

    /**
     * @param  array<string, array<int, array{name: string, method: int, comp_size: int, uncomp_size: int, local_offset: int}>>  $photoIndex
     */
    public function attachToMotorcycle(Motorcycle $motorcycle, string $zipPath, array $photoIndex): int
    {
        $compact = preg_replace('/[^A-Z0-9]/', '', strtoupper((string) $motorcycle->plate_number)) ?? '';
        $entries = array_slice($photoIndex[$compact] ?? [], 0, 6);
        if ($entries === []) {
            return 0;
        }

        $slug = strtolower(preg_replace('/[^a-zA-Z0-9]+/', '-', (string) $motorcycle->plate_number) ?? (string) $motorcycle->id);
        $savedCount = 0;

        foreach ($entries as $order => $entry) {
            $binary = $this->zipReader->extractEntry($zipPath, $entry);
            if ($binary === null || $binary === '') {
                continue;
            }

            $optimized = $this->optimizeImageBinary($binary);
            $storagePath = "motorcycles/import-{$slug}-" . ($order + 1) . '.jpg';
            $this->watermarkService->deleteBackup($storagePath);
            Storage::disk('public')->put($storagePath, $optimized);
            $this->watermarkService->backupAndApply($storagePath);

            MotorcyclePhoto::query()->updateOrCreate(
                [
                    'motorcycle_id' => $motorcycle->id,
                    'sort_order' => $order,
                ],
                [
                    'file_path' => $storagePath,
                    'is_primary' => $order === 0,
                ]
            );
            $savedCount++;
        }

        if ($savedCount > 0) {
            $motorcycle->photos()->where('sort_order', '>=', $savedCount)->delete();
            $motorcycle->photos()->update(['is_primary' => false]);
            $motorcycle->photos()->where('sort_order', 0)->update(['is_primary' => true]);
        }

        return $savedCount;
    }

    private function optimizeImageBinary(string $binary): string
    {
        if (! function_exists('imagecreatefromstring')) {
            return $binary;
        }

        $img = @imagecreatefromstring($binary);
        if ($img === false) {
            return $binary;
        }

        $img = $this->applyExifOrientation($img, $binary);

        $w = imagesx($img);
        $h = imagesy($img);
        $maxDim = 1200;

        if ($w > $maxDim || $h > $maxDim) {
            $scale = min($maxDim / $w, $maxDim / $h);
            $nw = max(1, (int) round($w * $scale));
            $nh = max(1, (int) round($h * $scale));
            $resized = imagecreatetruecolor($nw, $nh);
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $w, $h);
            imagedestroy($img);
            $img = $resized;
        }

        ob_start();
        imagejpeg($img, null, 84);
        $out = ob_get_clean();
        imagedestroy($img);

        return is_string($out) && $out !== '' ? $out : $binary;
    }

    private function applyExifOrientation(\GdImage $img, string $binary): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $img;
        }

        $stream = fopen('php://memory', 'r+b');
        if ($stream === false) {
            return $img;
        }

        try {
            fwrite($stream, $binary);
            rewind($stream);
            $exif = @exif_read_data($stream);
            $orient = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;

            return match ($orient) {
                3 => imagerotate($img, 180, 0) ?: $img,
                6 => imagerotate($img, -90, 0) ?: $img,
                8 => imagerotate($img, 90, 0) ?: $img,
                default => $img,
            };
        } finally {
            fclose($stream);
        }
    }
}
