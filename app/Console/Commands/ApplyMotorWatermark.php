<?php

namespace App\Console\Commands;

use App\Models\MotorcyclePhoto;
use App\Services\WatermarkService;
use Illuminate\Console\Command;
use Throwable;

class ApplyMotorWatermark extends Command
{
    protected $signature = 'motor:watermark
                            {--photo= : Proses hanya satu ID record motorcycle_photos tertentu}
                            {--limit= : Batasi jumlah foto yang diproses (opsional untuk uji coba)}';

    protected $description = 'Terapkan watermark teks "sanjaya motor" secara idempoten ke seluruh foto katalog unit motor (dengan backup asli di storage/app/motor_originals).';

    public function handle(WatermarkService $watermarkService): int
    {
        try {
            $watermarkService->assertGdWithFreeType();
            $fontPath = $watermarkService->resolveFontPath();
        } catch (Throwable $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        $query = MotorcyclePhoto::query()->orderBy('id');

        if ($this->option('photo') !== null && $this->option('photo') !== '') {
            $query->whereKey((int) $this->option('photo'));
        }

        if ($this->option('limit') !== null && $this->option('limit') !== '') {
            $query->limit(max(1, (int) $this->option('limit')));
        }

        $photos = $query->get();
        $total = $photos->count();

        if ($total === 0) {
            $this->warn('Tidak ada data foto katalog motor yang ditemukan untuk diproses.');

            return self::SUCCESS;
        }

        $this->info('Memulai proses watermark katalog motor...');
        $this->line('Font   : ' . $fontPath);
        $this->line('Teks   : "' . WatermarkService::WATERMARK_TEXT . '"');
        $this->line('Backup : ' . storage_path('app/' . WatermarkService::BACKUP_DIR_NAME));
        $this->line("Total  : {$total} foto");
        $this->newLine();

        $succeeded = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($photos as $photo) {
            $relativePath = trim((string) $photo->file_path);

            if ($relativePath === '' || str_starts_with($relativePath, 'http://') || str_starts_with($relativePath, 'https://')) {
                $this->warn("[LEWATI] Foto #{$photo->id}: path kosong atau URL eksternal ({$relativePath}).");
                $skipped++;

                continue;
            }

            try {
                $publicPath = $watermarkService->resolvePublicFilePath($relativePath);
                $backupPath = $watermarkService->backupPathFor($relativePath);

                if ($publicPath === null) {
                    $this->warn("[LEWATI] Foto #{$photo->id}: path tidak dapat diresolusi ({$relativePath}).");
                    $skipped++;

                    continue;
                }

                $hasBackup = is_file($backupPath);
                $hasPublic = is_file($publicPath);

                if (! $hasBackup && ! $hasPublic) {
                    $this->warn("[LEWATI] Foto #{$photo->id}: file tidak ditemukan di publik maupun backup ({$relativePath}).");
                    $skipped++;

                    continue;
                }

                if ($hasBackup) {
                    // Idempoten: selalu proses ulang dari cadangan polos asli agar watermark tidak menumpuk
                    $watermarkService->applyToFile($backupPath, $publicPath);
                } else {
                    $watermarkService->backupAndApply($relativePath);
                }

                $succeeded++;
            } catch (Throwable $e) {
                $this->error("[GAGAL] Foto #{$photo->id} ({$relativePath}): {$e->getMessage()}");
                $failed++;
            }
        }

        $this->newLine();
        $this->info('Ringkasan proses watermark:');
        $this->table(
            ['Status', 'Jumlah'],
            [
                ['Berhasil', $succeeded],
                ['Dilewati', $skipped],
                ['Gagal', $failed],
                ['Total', $total],
            ]
        );

        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }
}
