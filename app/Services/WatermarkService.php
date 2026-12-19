<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use RuntimeException;

class WatermarkService
{
    public const WATERMARK_TEXT = 'sanjaya motor';

    public const FONT_RELATIVE_PATH = 'fonts/PlusJakartaSans-Bold.ttf';

    public const LOGO_RELATIVE_PATH = 'images/watermark-sm-logo.png';

    /** Target lebar total (logo SM + jarak + teks) relatif terhadap lebar foto (45%–55%). */
    public const TARGET_WIDTH_RATIO = 0.50;

    public const MIN_WIDTH_RATIO = 0.45;

    public const MAX_WIDTH_RATIO = 0.55;

    /** Tinggi logo SM relatif terhadap tinggi teks, serta jarak antara logo dan teks. */
    public const LOGO_HEIGHT_MULTIPLIER = 1.32;

    public const LOGO_GAP_RATIO = 0.28;

    /**
     * Nilai alpha PHP GD (0 = solid penuh, 127 = transparan penuh).
     * - TEXT_ALPHA = 102 (~20% opacity putih)
     * - SHADOW_ALPHA = 117 (~8% opacity hitam)
     */
    public const TEXT_ALPHA = 102;

    public const SHADOW_ALPHA = 117;

    public const MAX_WIDTH = 1400;

    public const JPEG_QUALITY = 82;

    public const WEBP_QUALITY = 82;

    public const PNG_COMPRESSION = 7;

    public const BACKUP_DIR_NAME = 'motor_originals';

    /**
     * Simpan cadangan foto polos asli ke storage/app/motor_originals/ (jika belum ada),
     * lalu terapkan watermark secara idempoten dari file backup asli ke file publik.
     */
    public function backupAndApply(string $relativePath): void
    {
        $publicPath = $this->resolvePublicFilePath($relativePath);
        if ($publicPath === null || ! is_file($publicPath)) {
            throw new RuntimeException("File foto publik tidak ditemukan: {$relativePath}");
        }

        $backupPath = $this->backupPathFor($relativePath);
        $this->ensureDirectoryExists(dirname($backupPath));

        if (! is_file($backupPath)) {
            if (! @copy($publicPath, $backupPath)) {
                throw new RuntimeException("Gagal menyimpan backup foto asli ke: {$backupPath}");
            }
        }

        $this->applyToFile($backupPath, $publicPath);
    }

    /**
     * Terapkan watermark logo SM + teks "sanjaya motor" ke file gambar menggunakan PHP GD + FreeType.
     */
    public function applyToFile(string $sourcePath, ?string $destinationPath = null): void
    {
        $this->assertGdWithFreeType();

        $fontPath = $this->resolveFontPath();
        $logoPath = $this->resolveLogoPath();
        $targetPath = $destinationPath ?? $sourcePath;

        if (! is_file($sourcePath) || ! is_readable($sourcePath)) {
            throw new RuntimeException("File sumber gambar tidak ditemukan atau tidak dapat dibaca: {$sourcePath}");
        }

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false) {
            throw new RuntimeException("File bukan gambar yang valid: {$sourcePath}");
        }

        $imageType = (int) $imageInfo[2];
        $image = $this->loadImageResource($sourcePath, $imageType);

        try {
            if ($imageType === IMAGETYPE_JPEG) {
                $image = $this->applyExifOrientation($image, $sourcePath);
            }

            $image = $this->resizeIfNeeded($image, $imageType);
            $this->drawCenteredWatermark($image, $fontPath, $logoPath);
            $this->saveImageResource($image, $targetPath, $imageType);
        } finally {
            imagedestroy($image);
        }
    }

    /**
     * Hapus cadangan foto asli di storage/app/motor_originals/ bila tersedia.
     */
    public function deleteBackup(string $relativePath): void
    {
        if ($this->isExternalUrl($relativePath)) {
            return;
        }

        $backupPath = $this->backupPathFor($relativePath);
        if (is_file($backupPath)) {
            @unlink($backupPath);
        }
    }

    /**
     * Path absolut folder backup privat (eksplisit storage_path('app/motor_originals')).
     */
    public function backupPathFor(string $relativePath): string
    {
        $clean = $this->normalizeRelativePath($relativePath);

        return storage_path('app/' . self::BACKUP_DIR_NAME . '/' . $clean);
    }

    /**
     * Resolusi path absolut file publik (mendukung disk 'public' maupun aset seeded di public/images/).
     */
    public function resolvePublicFilePath(string $relativePath): ?string
    {
        if ($this->isExternalUrl($relativePath)) {
            return null;
        }

        $clean = $this->normalizeRelativePath($relativePath);
        if ($clean === '') {
            return null;
        }

        if (str_starts_with($clean, 'images/')) {
            return public_path($clean);
        }

        return Storage::disk('public')->path($clean);
    }

    public function resolveFontPath(): string
    {
        $fontPath = public_path(self::FONT_RELATIVE_PATH);

        if (! is_file($fontPath) || ! is_readable($fontPath)) {
            throw new RuntimeException(
                "File font watermark tidak ditemukan di [{$fontPath}]. Pastikan font TrueType (.ttf) tersedia di public/fonts/."
            );
        }

        return $fontPath;
    }

    public function resolveLogoPath(): ?string
    {
        $logoPath = public_path(self::LOGO_RELATIVE_PATH);

        return (is_file($logoPath) && is_readable($logoPath)) ? $logoPath : null;
    }

    public function assertGdWithFreeType(): void
    {
        if (! extension_loaded('gd')) {
            throw new RuntimeException('Ekstensi PHP GD belum aktif. Aktifkan ekstensi gd di PHP sebelum memproses watermark.');
        }

        $info = gd_info();
        if (empty($info['FreeType Support']) || ! function_exists('imagettftext') || ! function_exists('imagettfbbox')) {
            throw new RuntimeException(
                'Dukungan FreeType pada PHP GD belum aktif (imagettftext/imagettfbbox tidak tersedia). Aktifkan FreeType Support di PHP GD.'
            );
        }
    }

    private function loadImageResource(string $path, int $imageType): \GdImage
    {
        $image = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => $this->loadWebpResource($path),
            default => throw new RuntimeException(
                "Format gambar tidak didukung untuk watermark (hanya JPEG, PNG, dan WebP): {$path}"
            ),
        };

        if (! $image instanceof \GdImage) {
            throw new RuntimeException("Gagal memuat gambar ke memori PHP GD: {$path}");
        }

        if ($imageType === IMAGETYPE_PNG && ! imageistruecolor($image)) {
            imagepalettetotruecolor($image);
        }

        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
            imagesavealpha($image, true);
        }

        return $image;
    }

    private function loadWebpResource(string $path): \GdImage|false
    {
        if (! function_exists('imagecreatefromwebp') || ! function_exists('imagewebp')) {
            throw new RuntimeException('Format WebP tidak didukung oleh instalasi PHP GD di server ini.');
        }

        return @imagecreatefromwebp($path);
    }

    private function applyExifOrientation(\GdImage $image, string $sourcePath): \GdImage
    {
        if (! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($sourcePath);
        if (! is_array($exif)) {
            return $image;
        }

        $orientation = (int) ($exif['Orientation'] ?? 1);
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => null,
        };

        if ($rotated instanceof \GdImage) {
            imagedestroy($image);

            return $rotated;
        }

        return $image;
    }

    private function resizeIfNeeded(\GdImage $image, int $imageType): \GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= self::MAX_WIDTH) {
            return $image;
        }

        $newWidth = self::MAX_WIDTH;
        $newHeight = max(1, (int) round($height * ($newWidth / $width)));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        if ($imageType === IMAGETYPE_PNG || $imageType === IMAGETYPE_WEBP) {
            imagealphablending($resized, false);
            imagesavealpha($resized, true);
            $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
            imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $transparent);
        }

        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
        imagedestroy($image);

        return $resized;
    }

    private function drawCenteredWatermark(\GdImage $image, string $fontPath, ?string $logoPath): void
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $text = self::WATERMARK_TEXT;

        $logoSrc = $logoPath !== null ? @imagecreatefrompng($logoPath) : false;
        $logoAspect = ($logoSrc instanceof \GdImage && imagesy($logoSrc) > 0)
            ? (imagesx($logoSrc) / imagesy($logoSrc))
            : null;

        try {
            $fontSize = $this->calculateDynamicFontSize($width, $height, $fontPath, $text, $logoAspect);
            $bbox = $this->measureTextBox($fontSize, $fontPath, $text);

            $logoHeight = 0;
            $logoWidth = 0;
            $gap = 0;

            if ($logoSrc instanceof \GdImage && $logoAspect !== null) {
                $logoHeight = max(16, (int) round($bbox['height'] * self::LOGO_HEIGHT_MULTIPLIER));
                $logoWidth = max(16, (int) round($logoHeight * $logoAspect));
                $gap = max(6, (int) round($logoWidth * self::LOGO_GAP_RATIO));
            }

            $totalWidth = $logoWidth + $gap + $bbox['width'];
            $startX = (int) round(($width - $totalWidth) / 2);

            $textX = $startX + $logoWidth + $gap - $bbox['min_x'];
            $textY = (int) round((($height - $bbox['height']) / 2) - $bbox['min_y']);

            // Aktifkan alpha blending agar logo & teks transparan menyatu halus tanpa kotak hitam
            imagealphablending($image, true);

            // Skala tipis offset bayangan sesuai resolusi foto (~2px pada foto 1000-1400px)
            $shadowOffset = min(3, max(1, (int) round($width / 550)));

            // 1. Gambar logo SM di sebelah kiri teks (drop shadow + putih transparan halus)
            if ($logoSrc instanceof \GdImage && $logoWidth > 0 && $logoHeight > 0) {
                $logoY = (int) round(($height - $logoHeight) / 2);
                $resizedLogo = $this->resizeLogoPreserveAlpha($logoSrc, $logoWidth, $logoHeight);

                try {
                    $shadowLogo = $this->tintTransparentLogo($resizedLogo, 0, 0, 0, self::SHADOW_ALPHA);
                    $whiteLogo = $this->tintTransparentLogo($resizedLogo, 255, 255, 255, self::TEXT_ALPHA);

                    try {
                        imagecopy($image, $shadowLogo, $startX + $shadowOffset, $logoY + $shadowOffset, 0, 0, $logoWidth, $logoHeight);
                        imagecopy($image, $whiteLogo, $startX, $logoY, 0, 0, $logoWidth, $logoHeight);
                    } finally {
                        imagedestroy($shadowLogo);
                        imagedestroy($whiteLogo);
                    }
                } finally {
                    imagedestroy($resizedLogo);
                }
            }

            // 2. Gambar teks "sanjaya motor" di sebelah kanan logo
            $shadowColor = imagecolorallocatealpha($image, 0, 0, 0, self::SHADOW_ALPHA);
            $textColor = imagecolorallocatealpha($image, 255, 255, 255, self::TEXT_ALPHA);

            imagettftext($image, $fontSize, 0, $textX + $shadowOffset, $textY + $shadowOffset, $shadowColor, $fontPath, $text);
            imagettftext($image, $fontSize, 0, $textX, $textY, $textColor, $fontPath, $text);
        } finally {
            if ($logoSrc instanceof \GdImage) {
                imagedestroy($logoSrc);
            }
        }
    }

    private function calculateDynamicFontSize(
        int $imageWidth,
        int $imageHeight,
        string $fontPath,
        string $text,
        ?float $logoAspect
    ): float {
        $probeSize = 48.0;
        $probeLockupWidth = $this->measureLockupWidth($probeSize, $fontPath, $text, $logoAspect);
        $targetWidth = $imageWidth * self::TARGET_WIDTH_RATIO;

        $fontSize = max(10.0, $probeSize * ($targetWidth / max(1, $probeLockupWidth)));

        // Penyesuaian kedua agar lebar total (logo + teks) akurat berada di 45%–55% lebar foto
        $measuredWidth = $this->measureLockupWidth($fontSize, $fontPath, $text, $logoAspect);
        $minWidth = $imageWidth * self::MIN_WIDTH_RATIO;
        $maxWidth = $imageWidth * self::MAX_WIDTH_RATIO;

        if ($measuredWidth < $minWidth || $measuredWidth > $maxWidth) {
            $fontSize = max(10.0, $fontSize * ($targetWidth / max(1, $measuredWidth)));
        }

        // Jaga agar tinggi lockup tidak melampaui foto yang sangat pipih
        $measuredBox = $this->measureTextBox($fontSize, $fontPath, $text);
        $lockupHeight = $logoAspect !== null
            ? max($measuredBox['height'], (int) round($measuredBox['height'] * self::LOGO_HEIGHT_MULTIPLIER))
            : $measuredBox['height'];
        $maxHeight = $imageHeight * 0.65;
        if ($lockupHeight > $maxHeight && $lockupHeight > 0) {
            $fontSize = max(10.0, $fontSize * ($maxHeight / $lockupHeight));
        }

        return round($fontSize, 2);
    }

    private function measureLockupWidth(float $fontSize, string $fontPath, string $text, ?float $logoAspect): int
    {
        $bbox = $this->measureTextBox($fontSize, $fontPath, $text);
        if ($logoAspect === null) {
            return $bbox['width'];
        }

        $logoHeight = max(16, (int) round($bbox['height'] * self::LOGO_HEIGHT_MULTIPLIER));
        $logoWidth = max(16, (int) round($logoHeight * $logoAspect));
        $gap = max(6, (int) round($logoWidth * self::LOGO_GAP_RATIO));

        return $logoWidth + $gap + $bbox['width'];
    }

    private function resizeLogoPreserveAlpha(\GdImage $logoSrc, int $targetWidth, int $targetHeight): \GdImage
    {
        $resized = imagecreatetruecolor($targetWidth, $targetHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        $transparent = imagecolorallocatealpha($resized, 0, 0, 0, 127);
        imagefilledrectangle($resized, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled(
            $resized,
            $logoSrc,
            0,
            0,
            0,
            0,
            $targetWidth,
            $targetHeight,
            imagesx($logoSrc),
            imagesy($logoSrc)
        );

        return $resized;
    }

    /**
     * Mewarnai ulang logo PNG transparan menjadi warna solid (putih / hitam) dengan target alpha GD (0–127),
     * sambil mempertahankan kehalusan tepi anti-aliased aslinya.
     */
    private function tintTransparentLogo(\GdImage $logo, int $r, int $g, int $b, int $targetAlpha): \GdImage
    {
        $w = imagesx($logo);
        $h = imagesy($logo);

        $tinted = imagecreatetruecolor($w, $h);
        imagealphablending($tinted, false);
        imagesavealpha($tinted, true);
        $transparent = imagecolorallocatealpha($tinted, 0, 0, 0, 127);
        imagefill($tinted, 0, 0, $transparent);

        $targetOpacity = (127 - $targetAlpha) / 127.0;

        for ($y = 0; $y < $h; $y++) {
            for ($x = 0; $x < $w; $x++) {
                $rgba = imagecolorat($logo, $x, $y);
                $srcAlpha = ($rgba >> 24) & 0x7F;
                if ($srcAlpha >= 126) {
                    continue;
                }

                $srcOpacity = (127 - $srcAlpha) / 127.0;
                $finalAlpha = (int) round(127 - ($srcOpacity * $targetOpacity * 127));
                $finalAlpha = max(0, min(127, $finalAlpha));

                $col = imagecolorallocatealpha($tinted, $r, $g, $b, $finalAlpha);
                imagesetpixel($tinted, $x, $y, $col);
            }
        }

        return $tinted;
    }

    /**
     * @return array{width: int, height: int, min_x: int, min_y: int}
     */
    private function measureTextBox(float $fontSize, string $fontPath, string $text): array
    {
        $box = imagettfbbox($fontSize, 0, $fontPath, $text);
        if ($box === false) {
            throw new RuntimeException('Gagal menghitung bounding box teks watermark dengan imagettfbbox().');
        }

        $minX = (int) min($box[0], $box[2], $box[4], $box[6]);
        $maxX = (int) max($box[0], $box[2], $box[4], $box[6]);
        $minY = (int) min($box[1], $box[3], $box[5], $box[7]);
        $maxY = (int) max($box[1], $box[3], $box[5], $box[7]);

        return [
            'width' => $maxX - $minX,
            'height' => $maxY - $minY,
            'min_x' => $minX,
            'min_y' => $minY,
        ];
    }

    private function saveImageResource(\GdImage $image, string $targetPath, int $imageType): void
    {
        $this->ensureDirectoryExists(dirname($targetPath));

        $saved = match ($imageType) {
            IMAGETYPE_JPEG => imagejpeg($image, $targetPath, self::JPEG_QUALITY),
            IMAGETYPE_PNG => $this->savePng($image, $targetPath),
            IMAGETYPE_WEBP => $this->saveWebp($image, $targetPath),
            default => false,
        };

        if (! $saved) {
            throw new RuntimeException("Gagal menyimpan hasil gambar ber-watermark ke: {$targetPath}");
        }
    }

    private function savePng(\GdImage $image, string $targetPath): bool
    {
        imagesavealpha($image, true);

        return imagepng($image, $targetPath, self::PNG_COMPRESSION);
    }

    private function saveWebp(\GdImage $image, string $targetPath): bool
    {
        if (! function_exists('imagewebp')) {
            throw new RuntimeException('Fungsi imagewebp() tidak tersedia di instalasi PHP GD server ini.');
        }

        imagesavealpha($image, true);

        return imagewebp($image, $targetPath, self::WEBP_QUALITY);
    }

    private function normalizeRelativePath(string $relativePath): string
    {
        $clean = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if (str_contains($clean, '..')) {
            throw new RuntimeException("Path foto tidak valid: {$relativePath}");
        }

        return $clean;
    }

    private function isExternalUrl(string $path): bool
    {
        return str_starts_with($path, 'http://') || str_starts_with($path, 'https://');
    }

    private function ensureDirectoryExists(string $dir): void
    {
        if (! is_dir($dir) && ! @mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new RuntimeException("Gagal membuat direktori penyimpanan: {$dir}");
        }
    }
}
