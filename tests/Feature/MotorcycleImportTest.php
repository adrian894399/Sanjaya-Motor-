<?php

namespace Tests\Feature;

use App\Models\Motorcycle;
use App\Models\User;
use App\Services\ExcelExportService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class MotorcycleImportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_admin_can_view_import_button_and_download_and_roundtrip_excel_template(): void
    {
        $this->get(route('admin.motorcycles.import.template'))->assertRedirect('/admin/login');

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.motorcycles.index'))
            ->assertOk()
            ->assertSee('Import Excel')
            ->assertSee('Import Stok Motor Massal (Excel)')
            ->assertSee('Download Template Excel (.xlsx)')
            ->assertDontSee('Template CSV');

        $xlsxRes = $this->actingAs($admin)->get(route('admin.motorcycles.import.template'));
        $xlsxRes->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxRes->headers->get('content-type'));

        $xlsxBin = $xlsxRes->streamedContent();
        $this->assertStringStartsWith("PK\x03\x04", $xlsxBin);

        $tmpXlsx = tempnam(sys_get_temp_dir(), 'tpl_xlsx_') . '.xlsx';
        file_put_contents($tmpXlsx, $xlsxBin);

        try {
            // Round-trip 1: creates 3 sample rows
            $this->actingAs($admin)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpXlsx, 'template.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            ])->assertRedirect(route('admin.motorcycles.index'))
                ->assertSessionHas('import_summary', static fn (array $s): bool => $s['created'] === 3 && $s['skipped'] === 0);

            // Round-trip 2: updates the same 3 plates without duplicates
            $this->actingAs($admin)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpXlsx, 'template.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            ])->assertRedirect(route('admin.motorcycles.index'))
                ->assertSessionHas('import_summary', static fn (array $s): bool => $s['updated'] === 3 && $s['skipped'] === 0);
        } finally {
            @unlink($tmpXlsx);
        }
    }

    public function test_admin_can_import_excel_and_csv_upsert_by_plate_and_report_row_errors(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $existing = Motorcycle::query()->ready()->firstOrFail();
        $existingPlate = (string) $existing->plate_number;

        // Also accepts CSV uploads cleanly (e.g. semicolon CSV from Excel) while rejecting unsupported extensions
        $tmpPdf = tempnam(sys_get_temp_dir(), 'rej_pdf_') . '.pdf';
        file_put_contents($tmpPdf, '%PDF-1.4 dummy');
        try {
            $this->actingAs($admin)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpPdf, 'stok.pdf', 'application/pdf', null, true),
            ])->assertSessionHasErrors('file');
        } finally {
            @unlink($tmpPdf);
        }

        $tmpCsv = tempnam(sys_get_temp_dir(), 'ok_csv_') . '.csv';
        file_put_contents($tmpCsv, "sep=;\r\nmerek;model;tahun;plat_nomor;harga\r\nHonda;Beat CSV Backup;2024;D 8809 CSV;15500000\r\n");
        try {
            $this->actingAs($admin)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpCsv, 'stok.csv', 'text/csv', null, true),
            ])->assertRedirect(route('admin.motorcycles.index'))
                ->assertSessionHas('import_summary', static fn (array $s): bool => $s['created'] === 1 && $s['skipped'] === 0);
            $this->assertDatabaseHas('motorcycles', ['plate_number' => 'D 8809 CSV', 'model' => 'Beat CSV Backup']);
        } finally {
            @unlink($tmpCsv);
        }

        // Valid Excel workbook with 1 update, 2 new units (incl. EV & Sold), and 1 invalid row
        $excel = app(ExcelExportService::class);
        $xlsxBin = $excel->buildXlsxBinary(
            'Import Test',
            'IMPORT TEST',
            ['merek', 'model', 'style', 'tahun', 'warna', 'kilometer', 'engine_cc', 'plat_nomor', 'status_pajak', 'harga', 'status', 'badge', 'deskripsi'],
            [
                ['Honda', 'Updated Bulk Model', 'Matic', 2025, 'Putih', 3400, 160, $existingPlate, 'Plat D Bandung', 26500000, 'ready', 'KM Rendah', 'Diperbarui lewat import'],
                ['Honda', 'CUV e: Bulk Test', 'Matic', 2025, 'Putih', 1250, 0, 'D 8801 IMP', 'Plat D Bandung', 29000000, 'ready', 'Motor Listrik', 'Unit listrik baru'],
                ['Yamaha', 'Aerox Sold Test', 'Matic', 2024, 'Hitam', 9500, 155, 'D 8802 IMP', 'Plat D Bandung', 0, 'sold', '', 'Sudah terjual'],
                ['MerekSalah', 'Motor Gagal', 'Matic', 2024, 'Merah', 1000, 110, 'D 8803 ERR', 'Plat D Bandung', 15000000, 'ready', '', 'Baris error'],
            ],
            ['string', 'string', 'string', 'number', 'string', 'number', 'number', 'string', 'string', 'number', 'string', 'string', 'string']
        );

        $tmpXlsx = tempnam(sys_get_temp_dir(), 'xlsx_upsert_') . '.xlsx';
        file_put_contents($tmpXlsx, $xlsxBin);

        try {
            $res = $this->actingAs($admin)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpXlsx, 'stok-baru.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
            ]);

            $res->assertRedirect(route('admin.motorcycles.index'));
            $res->assertSessionHas('import_summary', static function (array $summary): bool {
                return $summary['created'] === 2
                    && $summary['updated'] === 1
                    && $summary['skipped'] === 1
                    && count($summary['errors']) === 1;
            });

            $this->assertSame(1, Motorcycle::query()->where('plate_number', $existingPlate)->count());
            $this->assertSame('Updated Bulk Model', $existing->fresh()->model);
            $this->assertSame(26500000, $existing->fresh()->price);

            $ev = Motorcycle::query()->where('plate_number', 'D 8801 IMP')->firstOrFail();
            $this->assertSame(0, $ev->engine_cc);
            $this->assertSame('ready', $ev->status);

            $sold = Motorcycle::query()->where('plate_number', 'D 8802 IMP')->firstOrFail();
            $this->assertSame('sold', $sold->status);
            $this->assertSame(0, $sold->price);

            $this->assertDatabaseMissing('motorcycles', ['plate_number' => 'D 8803 ERR']);
        } finally {
            @unlink($tmpXlsx);
        }
    }

    public function test_admin_can_import_showroom_xlsx_and_attach_photos_from_optional_zip(): void
    {
        Storage::fake('public');
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();

        $xlsxBinary = $this->buildZip([
            'xl/sharedStrings.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<sst xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" count="14" uniqueCount="14">'
                . '<si><t>No</t></si><si><t>tipe</t></si><si><t>harga</t></si><si><t>nopol</t></si><si><t>tahun</t></si><si><t>dp</t></si><si><t>ccl35x</t></si>'
                . '<si><t>YAMAHA</t></si><si><t>NMAX TURBO TECH MAX</t></si><si><t>D 7711 IMP</t></si>'
                . '<si><t>HONDA</t></si><si><t>SONIC 150 R</t></si><si><t>TERJUAL</t></si><si><t>D 7722 IMP</t></si>'
                . '</sst>',
            'xl/worksheets/sheet1.xml' => '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
                . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>'
                . '<row r="2"><c r="A2" t="s"><v>0</v></c><c r="C2" t="s"><v>1</v></c><c r="D2" t="s"><v>2</v></c><c r="E2" t="s"><v>3</v></c><c r="F2" t="s"><v>4</v></c><c r="G2" t="s"><v>5</v></c><c r="H2" t="s"><v>6</v></c></row>'
                . '<row r="3"><c r="A3"><v>1</v></c><c r="B3" t="s"><v>7</v></c><c r="C3" t="s"><v>8</v></c><c r="D3"><v>39500000</v></c><c r="E3" t="s"><v>9</v></c><c r="F3"><v>2025</v></c><c r="G3"><v>6000000</v></c><c r="H3"><v>1650000</v></c></row>'
                . '<row r="4"><c r="A4"><v>2</v></c><c r="B4" t="s"><v>10</v></c><c r="C4" t="s"><v>11</v></c><c r="D4" t="s"><v>12</v></c><c r="E4" t="s"><v>13</v></c><c r="F4"><v>2023</v></c><c r="G4"><v>3500000</v></c><c r="H4"><v>820000</v></c></row>'
                . '</sheetData></worksheet>',
        ], deflate: true);

        $jpegMain = $this->makeTinyJpeg(160, 120, 30, 58, 138);
        $jpegSpeedo = $this->makeTinyJpeg(160, 120, 234, 88, 12);
        $zipBinary = $this->buildZip([
            'FOTO/D 7711 IMP 1.jpeg' => $jpegSpeedo,
            'FOTO/D 7711 IMP.jpeg' => $jpegMain,
            'FOTO/D 9999 XYX.jpeg' => $jpegMain,
        ], deflate: true);

        $tmpXlsx = tempnam(sys_get_temp_dir(), 'xlsx_imp_') . '.xlsx';
        $tmpZip = tempnam(sys_get_temp_dir(), 'zip_imp_') . '.zip';
        file_put_contents($tmpXlsx, $xlsxBinary);
        file_put_contents($tmpZip, $zipBinary);

        try {
            $res = $this->actingAs($owner)->post(route('admin.motorcycles.import.store'), [
                'file' => new UploadedFile($tmpXlsx, 'WEB_UPDATE.xlsx', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', null, true),
                'photos_zip' => new UploadedFile($tmpZip, 'FOTO.zip', 'application/zip', null, true),
            ]);

            $res->assertRedirect(route('admin.motorcycles.index'));
            $res->assertSessionHas('import_summary', static function (array $summary): bool {
                return $summary['created'] === 2
                    && $summary['updated'] === 0
                    && $summary['skipped'] === 0
                    && $summary['photos_attached'] === 2
                    && $summary['units_with_photos'] === 1;
            });

            $nmax = Motorcycle::query()->with('photos')->where('plate_number', 'D 7711 IMP')->firstOrFail();
            $this->assertSame('Yamaha', $nmax->brand);
            $this->assertSame('Matic', $nmax->style);
            $this->assertSame(155, $nmax->engine_cc);
            $this->assertSame(39500000, $nmax->price);
            $this->assertStringContainsString('6.000.000', (string) $nmax->description);
            $this->assertCount(2, $nmax->photos);
            $this->assertTrue($nmax->photos[0]->is_primary);
            $this->assertFalse($nmax->photos[1]->is_primary);
            Storage::disk('public')->assertExists($nmax->photos[0]->file_path);
            Storage::disk('public')->assertExists($nmax->photos[1]->file_path);

            $sonic = Motorcycle::query()->with('photos')->where('plate_number', 'D 7722 IMP')->firstOrFail();
            $this->assertSame('Honda', $sonic->brand);
            $this->assertSame('Bebek', $sonic->style);
            $this->assertSame(150, $sonic->engine_cc);
            $this->assertSame('sold', $sonic->status);
            $this->assertSame(0, $sonic->price);
            $this->assertCount(0, $sonic->photos);
        } finally {
            @unlink($tmpXlsx);
            @unlink($tmpZip);
        }
    }

    /**
     * @param  array<string, string>  $entries
     */
    private function buildZip(array $entries, bool $deflate): string
    {
        $body = '';
        $central = '';
        $offset = 0;

        foreach ($entries as $name => $content) {
            $crc = crc32($content) & 0xFFFFFFFF;
            $uncompLen = strlen($content);
            $method = $deflate ? 8 : 0;
            $comp = $deflate ? (gzdeflate($content) ?: $content) : $content;
            $compLen = strlen($comp);
            $nameLen = strlen($name);

            $local = "PK\x03\x04" . pack('vvvvvVVVvv', 20, 0, $method, 0, 0, $crc, $compLen, $uncompLen, $nameLen, 0) . $name . $comp;
            $central .= "PK\x01\x02" . pack('vvvvvvVVVvvvvvVV', 20, 20, 0, $method, 0, 0, $crc, $compLen, $uncompLen, $nameLen, 0, 0, 0, 0, 0, $offset) . $name;

            $body .= $local;
            $offset += strlen($local);
        }

        $count = count($entries);
        $eocd = "PK\x05\x06" . pack('vvvvVVv', 0, 0, $count, $count, strlen($central), $offset, 0);

        return $body . $central . $eocd;
    }

    private function makeTinyJpeg(int $w, int $h, int $r, int $g, int $b): string
    {
        $im = imagecreatetruecolor($w, $h);
        $col = imagecolorallocate($im, $r, $g, $b);
        imagefill($im, 0, 0, $col);
        ob_start();
        imagejpeg($im, null, 85);
        $bytes = (string) ob_get_clean();
        imagedestroy($im);

        return $bytes;
    }
}
