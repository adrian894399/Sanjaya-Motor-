<?php

namespace Tests\Feature;

use App\Models\Motorcycle;
use App\Models\MotorcyclePhoto;
use App\Models\User;
use App\Services\WatermarkService;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MotorWatermarkTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $createdBackups = [];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(UserSeeder::class);
    }

    protected function tearDown(): void
    {
        foreach ($this->createdBackups as $path) {
            if (is_file($path)) {
                @unlink($path);
            }
        }

        parent::tearDown();
    }

    public function test_uploading_and_deleting_motorcycle_photo_manages_watermark_and_original_backup(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $watermarkService = app(WatermarkService::class);

        $wideImage = UploadedFile::fake()->image('unit-wide.jpg', 1800, 1200);

        $this->actingAs($admin)->post(route('admin.motorcycles.store'), [
            'brand' => 'Honda',
            'model' => 'Vario 160 ABS Test',
            'style' => 'Matic',
            'year' => 2024,
            'color' => 'Hitam Doff',
            'mileage' => 4500,
            'engine_cc' => 160,
            'plate_number' => 'D 9999 WMK',
            'tax_status' => 'Hidup',
            'price' => 24500000,
            'photos' => [$wideImage],
        ])->assertRedirect(route('admin.motorcycles.index'));

        $motor = Motorcycle::query()->where('plate_number', 'D 9999 WMK')->firstOrFail();
        $photo = $motor->photos()->firstOrFail();

        $publicPath = Storage::disk('public')->path($photo->file_path);
        $backupPath = $watermarkService->backupPathFor($photo->file_path);
        $this->createdBackups[] = $backupPath;

        $this->assertFileExists($publicPath);
        $this->assertFileExists($backupPath);

        // Public watermarked copy must be resized to max 1400px wide while backup keeps original 1800px width
        [$pubW, $pubH] = getimagesize($publicPath);
        [$origW, $origH] = getimagesize($backupPath);

        $this->assertSame(1400, $pubW);
        $this->assertSame(933, $pubH);
        $this->assertSame(1800, $origW);
        $this->assertSame(1200, $origH);
        $this->assertNotSame(md5_file($origPath = $backupPath), md5_file($publicPath));

        // Deleting photo from Manajemen Stok must remove both public file and original backup
        $this->actingAs($admin)
            ->delete(route('admin.motorcycles.photo.destroy', [$motor, $photo]))
            ->assertRedirect();

        $this->assertFileDoesNotExist($publicPath);
        $this->assertFileDoesNotExist($backupPath);
    }

    public function test_watermark_preserves_png_transparency_and_supports_webp(): void
    {
        $watermarkService = app(WatermarkService::class);
        $tmpDir = storage_path('app/motor_originals/_test_tmp');
        @mkdir($tmpDir, 0755, true);

        $pngSrc = $tmpDir . '/transparent.png';
        $pngOut = $tmpDir . '/transparent_out.png';
        $this->createdBackups[] = $pngSrc;
        $this->createdBackups[] = $pngOut;

        $png = imagecreatetruecolor(800, 600);
        imagealphablending($png, false);
        imagesavealpha($png, true);
        $transparent = imagecolorallocatealpha($png, 0, 0, 0, 127);
        imagefilledrectangle($png, 0, 0, 799, 599, $transparent);
        $blue = imagecolorallocatealpha($png, 30, 58, 138, 0);
        imagefilledrectangle($png, 150, 150, 650, 450, $blue);
        imagepng($png, $pngSrc);
        imagedestroy($png);

        $watermarkService->applyToFile($pngSrc, $pngOut);
        $this->assertFileExists($pngOut);

        $outImg = imagecreatefrompng($pngOut);
        $cornerColor = imagecolorsforindex($outImg, imagecolorat($outImg, 5, 5));
        imagedestroy($outImg);
        // Corner pixel must remain fully transparent (alpha = 127), not filled with black
        $this->assertSame(127, $cornerColor['alpha']);

        if (function_exists('imagewebp')) {
            $webpSrc = $tmpDir . '/sample.webp';
            $webpOut = $tmpDir . '/sample_out.webp';
            $this->createdBackups[] = $webpSrc;
            $this->createdBackups[] = $webpOut;

            $wp = imagecreatetruecolor(900, 600);
            imagefilledrectangle($wp, 0, 0, 899, 599, imagecolorallocate($wp, 40, 60, 90));
            imagewebp($wp, $webpSrc, 85);
            imagedestroy($wp);

            $watermarkService->applyToFile($webpSrc, $webpOut);
            $this->assertFileExists($webpOut);
            $this->assertSame(IMAGETYPE_WEBP, getimagesize($webpOut)[2]);
        }

        @rmdir($tmpDir);
    }

    public function test_batch_command_is_idempotent_and_skips_missing_files(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $watermarkService = app(WatermarkService::class);

        $motor = Motorcycle::query()->create([
            'brand' => 'Yamaha',
            'model' => 'NMAX 155 Batch Test',
            'style' => 'Matic',
            'year' => 2023,
            'color' => 'Biru',
            'mileage' => 8200,
            'engine_cc' => 155,
            'plate_number' => 'D 8888 BTH',
            'tax_status' => 'Hidup',
            'price' => 27500000,
            'status' => Motorcycle::STATUS_READY,
            'created_by' => $admin->id,
            'updated_by' => $admin->id,
        ]);

        // Create a real JPEG on fake public disk
        $relPath = 'motorcycles/batch-test-unit.jpg';
        $publicPath = Storage::disk('public')->path($relPath);
        @mkdir(dirname($publicPath), 0755, true);
        $img = imagecreatetruecolor(1000, 750);
        imagefilledrectangle($img, 0, 0, 999, 749, imagecolorallocate($img, 25, 45, 75));
        imagejpeg($img, $publicPath, 90);
        imagedestroy($img);

        $backupPath = $watermarkService->backupPathFor($relPath);
        $this->createdBackups[] = $backupPath;
        if (is_file($backupPath)) {
            @unlink($backupPath);
        }

        MotorcyclePhoto::query()->create([
            'motorcycle_id' => $motor->id,
            'file_path' => $relPath,
            'is_primary' => true,
            'sort_order' => 0,
        ]);

        // Missing file entry must be skipped gracefully
        MotorcyclePhoto::query()->create([
            'motorcycle_id' => $motor->id,
            'file_path' => 'motorcycles/does-not-exist-999.jpg',
            'is_primary' => false,
            'sort_order' => 1,
        ]);

        $this->artisan('motor:watermark')
            ->expectsOutputToContain('Berhasil')
            ->assertExitCode(0);

        $this->assertFileExists($backupPath);
        $firstHash = md5_file($publicPath);
        $backupHash = md5_file($backupPath);

        // Run a second time: must process from backup and produce identical output (no stacked watermark)
        $this->artisan('motor:watermark')
            ->assertExitCode(0);

        $this->assertSame($backupHash, md5_file($backupPath));
        $this->assertSame($firstHash, md5_file($publicPath));
    }
}
