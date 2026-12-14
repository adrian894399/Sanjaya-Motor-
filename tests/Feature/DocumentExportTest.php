<?php

namespace Tests\Feature;

use App\Models\Transaction;
use App\Models\User;
use App\Services\TerbilangService;
use Database\Seeders\DatabaseSeeder;
use DOMDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DocumentExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_terbilang_formats_indonesian_rupiah_properly(): void
    {
        $this->assertSame('Dua Puluh Empat Juta Lima Ratus Ribu Rupiah', TerbilangService::rupiah(24500000));
        $this->assertSame('Seratus Juta Rupiah', TerbilangService::rupiah(100000000));
    }

    public function test_sale_and_purchase_a4_invoices_render_and_export_valid_pdf(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();
        $saleTx = Transaction::query()->sales()->firstOrFail();
        $purchaseTx = Transaction::query()->purchases()->firstOrFail();

        $this->actingAs($owner)->get(route('admin.transactions.invoice', $saleTx))
            ->assertOk()
            ->assertSee('KWITANSI PENJUALAN')
            ->assertSee('Jl. Ibu Inggit Garnasih (Ciateul) No. 147')
            ->assertSee('Setelah bukti pembayaran ini ditandatangani')
            ->assertSee($saleTx->invoice_number);

        $salePdf = $this->actingAs($owner)->get(route('admin.transactions.pdf', $saleTx));
        $salePdf->assertOk();
        $this->assertStringStartsWith('%PDF-1.', $salePdf->getContent());

        $this->actingAs($owner)->get(route('admin.transactions.invoice', $purchaseTx))
            ->assertOk()
            ->assertSee('KWITANSI PEMBELIAN')
            ->assertSee('Setelah bukti pembayaran ini ditandatangani')
            ->assertSee($purchaseTx->invoice_number);

        $purchasePdf = $this->actingAs($owner)->get(route('admin.transactions.pdf', $purchaseTx));
        $purchasePdf->assertOk();
        $this->assertStringStartsWith('%PDF-1.', $purchasePdf->getContent());
    }

    public function test_dashboard_summary_exports_valid_pdf_for_owner_and_admin(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $ownerPdf = $this->actingAs($owner)->get(route('admin.dashboard.export-pdf'));
        $ownerPdf->assertOk();
        $this->assertStringStartsWith('%PDF-1.', $ownerPdf->getContent());

        $adminPdf = $this->actingAs($admin)->get(route('admin.dashboard.export-pdf'));
        $adminPdf->assertOk();
        $this->assertStringStartsWith('%PDF-1.', $adminPdf->getContent());
    }

    public function test_excel_xlsx_exports_are_valid_open_xml_workbooks_for_stock_submissions_and_bookings(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $stockRes = $this->actingAs($admin)->get(route('admin.motorcycles.export'));
        $stockRes->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $stockRes->headers->get('content-type'));
        $stockEntries = $this->extractStoredZipEntries($stockRes->streamedContent());
        $this->assertArrayHasKey('xl/worksheets/sheet1.xml', $stockEntries);
        $this->assertStringContainsString('Plat Nomor', $stockEntries['xl/worksheets/sheet1.xml']);

        $subRes = $this->actingAs($admin)->get(route('admin.submissions.export'));
        $subRes->assertOk();
        $subEntries = $this->extractStoredZipEntries($subRes->streamedContent());
        $this->assertStringContainsString('Kode Tiket', $subEntries['xl/worksheets/sheet1.xml']);

        $bookingRes = $this->actingAs($admin)->get(route('admin.submissions.export', ['tab' => 'bookings']));
        $bookingRes->assertOk();
        $bookingEntries = $this->extractStoredZipEntries($bookingRes->streamedContent());
        $this->assertStringContainsString('Tanggal Kunjungan', $bookingEntries['xl/worksheets/sheet1.xml']);
    }

    /**
     * Parses uncompressed ZIP entries from an OOXML .xlsx binary and validates every XML part.
     *
     * @return array<string, string>
     */
    private function extractStoredZipEntries(string $binary): array
    {
        $this->assertStringStartsWith("PK\x03\x04", $binary);
        $entries = [];
        $offset = 0;
        $length = strlen($binary);

        while ($offset + 30 <= $length && substr($binary, $offset, 4) === "PK\x03\x04") {
            $header = unpack('vmethod/vtime/vdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen', substr($binary, $offset + 8, 22));
            $this->assertSame(0, $header['method']);
            $name = substr($binary, $offset + 30, $header['nameLen']);
            $dataStart = $offset + 30 + $header['nameLen'] + $header['extraLen'];
            $data = substr($binary, $dataStart, $header['compSize']);
            $entries[$name] = $data;

            $dom = new DOMDocument();
            $this->assertTrue($dom->loadXML($data), "Invalid XML in {$name}");

            $offset = $dataStart + $header['compSize'];
        }

        $this->assertNotEmpty($entries);

        return $entries;
    }
}
