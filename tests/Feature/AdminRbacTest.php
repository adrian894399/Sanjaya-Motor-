<?php

namespace Tests\Feature;

use App\Models\Motorcycle;
use App\Models\Submission;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WhatsappAdmin;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminRbacTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_admin_login_and_login_works(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk()->assertSee('Selamat Datang Kembali');

        $this->post('/admin/login', [
            'email' => 'owner@sanjayamotor.id',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticated();
    }

    public function test_two_role_rbac_matrix_and_wa_admin_moved_to_akun_menu(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        // Owner access: all operational modules + Kelola Akun Admin + Daftar Admin WA (Master Leasing removed)
        $this->actingAs($owner)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('ESTIMASI NILAI STOK')
            ->assertSee('Kelola Akun Admin')
            ->assertDontSee('Master Leasing')
            ->assertDontSee('Master Harga & Leasing')
            ->assertDontSee('Riwayat Perubahan');
        $this->actingAs($owner)->get('/admin/stok')->assertOk();
        $this->actingAs($owner)->get('/admin/pengajuan')->assertOk();
        $this->actingAs($owner)->get('/admin/showroom')
            ->assertOk()
            ->assertDontSee('Daftar Admin WhatsApp');
        $this->actingAs($owner)->get('/admin/akun')
            ->assertOk()
            ->assertSee('Daftar Admin WhatsApp')
            ->assertSee('Admin Showroom')
            ->assertDontSee('Tim Pemasaran')
            ->assertDontSee('Tim Finance');
        $this->actingAs($owner)->get('/admin/master-leasing')->assertNotFound();
        $this->actingAs($owner)->get('/admin/master-harga')->assertNotFound();
        $this->actingAs($owner)->get('/admin/audit-log')->assertNotFound();

        // Admin role: full access to Dashboard, Stok CRUD, Pengajuan, Showroom — forbidden ONLY on Kelola Akun & WA Admins
        $this->actingAs($admin)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('ESTIMASI NILAI STOK')
            ->assertDontSee('Kelola Akun Admin');
        $this->actingAs($admin)->get('/admin/stok')->assertOk();
        $this->actingAs($admin)->get('/admin/stok/tambah')->assertOk();
        $this->actingAs($admin)->get('/admin/pengajuan')->assertOk();
        $this->actingAs($admin)->get('/admin/showroom')->assertOk();
        $this->actingAs($admin)->get('/admin/akun')->assertForbidden();
        $this->actingAs($admin)->post(route('admin.users.wa.store'), [
            'name' => 'Blocked WA',
            'division' => 'Sales',
            'phone' => '081200001111',
        ])->assertForbidden();
    }

    public function test_owner_can_manage_whatsapp_admins_from_kelola_akun_admin(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();

        $this->actingAs($owner)->post(route('admin.users.wa.store'), [
            'name' => 'Kang Dani Baru',
            'division' => 'Sales Unit',
            'phone' => '081299887766',
        ])->assertRedirect();

        $wa = WhatsappAdmin::query()->where('name', 'Kang Dani Baru')->firstOrFail();
        $this->assertSame('6281299887766', $wa->phone);

        $this->actingAs($owner)->put(route('admin.users.wa.update', $wa), [
            'name' => 'Kang Dani Updated',
            'division' => 'Admin Kredit',
            'phone' => '6281299887700',
            'is_active' => 1,
        ])->assertRedirect();
        $this->assertSame('Kang Dani Updated', $wa->fresh()->name);

        $this->actingAs($owner)->delete(route('admin.users.wa.destroy', $wa))
            ->assertRedirect();
        $this->assertDatabaseMissing('whatsapp_admins', ['id' => $wa->id]);
    }

    public function test_admin_can_mark_unit_sold_and_generate_sale_invoice_pdf(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $unit = Motorcycle::query()->ready()->firstOrFail();

        $res = $this->actingAs($admin)->post(route('admin.motorcycles.sold', $unit), [
            'party_name' => 'Asep Sunandar',
            'party_nik' => '3273011204910005',
            'party_wa' => '081234001122',
            'party_address' => 'Jl. Buahbatu No. 50, Kota Bandung',
            'payment_method' => 'cash',
            'final_price' => $unit->price - 300000,
            'document_checklist' => ['BPKB Asli', 'STNK Asli', 'Kunci Cadangan'],
            'transaction_date' => now()->toDateString(),
        ]);

        $tx = Transaction::query()->where('motorcycle_id', $unit->id)->firstOrFail();
        $this->assertSame(Motorcycle::STATUS_SOLD, $unit->fresh()->status);
        $this->assertStringStartsWith('FKT-JUAL/', $tx->invoice_number);

        $res->assertRedirect(route('admin.transactions.invoice', $tx));
        $this->actingAs($admin)->get(route('admin.transactions.invoice', $tx))
            ->assertOk()
            ->assertSee($tx->invoice_number)
            ->assertSee('ASEP SUNANDAR');

        $pdfRes = $this->actingAs($admin)->get(route('admin.transactions.pdf', $tx));
        $pdfRes->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfRes->headers->get('content-type'));
    }

    public function test_owner_cannot_delete_self_and_admin_can_record_purchase_invoice(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($owner)
            ->delete(route('admin.users.destroy', $owner))
            ->assertSessionHasErrors('user');
        $this->assertDatabaseHas('users', ['id' => $owner->id]);

        $sellSub = Submission::query()->create([
            'ticket_code' => 'JM-20261130-99',
            'type' => Submission::TYPE_SELL,
            'customer_name' => 'Ujang Maman',
            'customer_wa' => '6281211112222',
            'customer_city' => 'Kiaracondong, Bandung',
            'payload_json' => ['brand' => 'Honda', 'model' => 'Beat CBS', 'year' => 2022],
            'estimated_value' => null,
            'status' => Submission::STATUS_PENDING,
        ]);

        $res = $this->actingAs($admin)->post(route('admin.submissions.purchase', $sellSub), [
            'party_name' => 'Ujang Maman',
            'party_nik' => '3273051908850002',
            'party_wa' => '081211112222',
            'party_address' => 'Jl. Kiaracondong No. 11, Bandung',
            'payment_method' => 'transfer',
            'final_price' => 12800000,
            'bank_account_info' => 'BRI 0011223344 a.n. Ujang Maman',
            'document_checklist' => ['BPKB Asli', 'STNK Asli'],
            'transaction_date' => now()->toDateString(),
        ]);

        $tx = Transaction::query()->where('submission_id', $sellSub->id)->firstOrFail();
        $this->assertStringStartsWith('FKT-BELI/', $tx->invoice_number);
        $this->assertSame(Submission::STATUS_DEAL, $sellSub->fresh()->status);
        $res->assertRedirect(route('admin.transactions.invoice', $tx));
    }

    public function test_sell_and_trade_in_disallow_manual_deal_status_render_clean_photo_json_and_support_trade_in_faktur(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $targetUnit = Motorcycle::query()->ready()->firstOrFail();

        $tradeInSub = Submission::query()->create([
            'ticket_code' => 'TT-20261208-88',
            'type' => Submission::TYPE_TRADE_IN,
            'customer_name' => 'Asep TradeIn',
            'customer_wa' => '6281233334444',
            'customer_city' => 'Cimahi',
            'target_motorcycle_id' => $targetUnit->id,
            'payload_json' => [
                'old_brand' => 'Honda',
                'old_model' => 'Vario 125',
                'old_year' => 2020,
                'old_mileage' => 14000,
                'old_plate_number' => 'D 9090 TT',
                'trade_in_payment' => 'Bayar Tunai Selisih',
                'photos' => [
                    'front' => 'submissions/sample-front.jpg',
                    'side' => 'submissions/sample-side.jpg',
                ],
            ],
            'status' => Submission::STATUS_PENDING,
        ]);

        // Manual status=deal on trade_in must be rejected
        $this->actingAs($admin)
            ->patch(route('admin.submissions.status', $tradeInSub), ['status' => Submission::STATUS_DEAL])
            ->assertSessionHasErrors('status');
        $this->assertSame(Submission::STATUS_PENDING, $tradeInSub->fresh()->status);

        // Trade-in tab must show Deal & Cetak Faktur button and single-escaped photo JSON (no &amp;quot;)
        $page = $this->actingAs($admin)->get(route('admin.submissions.index', ['tab' => 'trade_in']));
        $page->assertOk()
            ->assertSee('Deal &amp; Cetak Faktur', false)
            ->assertSee('Foto (2)')
            ->assertDontSee('&amp;quot;', false);

        // Submitting Deal & Cetak Faktur on Trade-In automatically flips status to deal and renders FAKTUR TUKAR TAMBAH
        $res = $this->actingAs($admin)->post(route('admin.submissions.purchase', $tradeInSub), [
            'party_name' => 'Asep TradeIn',
            'party_nik' => '3273051908850009',
            'party_wa' => '081233334444',
            'party_address' => 'Jl. Amir Machmud No. 10, Cimahi',
            'payment_method' => 'trade_in',
            'final_price' => 14500000,
            'document_checklist' => ['BPKB Asli', 'STNK Asli'],
            'transaction_date' => now()->toDateString(),
        ]);

        $tx = Transaction::query()->where('submission_id', $tradeInSub->id)->firstOrFail();
        $this->assertSame(Submission::STATUS_DEAL, $tradeInSub->fresh()->status);
        $res->assertRedirect(route('admin.transactions.invoice', $tx));

        $this->actingAs($admin)->get(route('admin.transactions.invoice', $tx))
            ->assertOk()
            ->assertSee('KWITANSI TUKAR TAMBAH')
            ->assertSee('HONDA')
            ->assertSee('VARIO 125')
            ->assertSee(strtoupper($targetUnit->full_name));

        // Once dealt via faktur, manual status change must be blocked
        $this->actingAs($admin)
            ->patch(route('admin.submissions.status', $tradeInSub), ['status' => Submission::STATUS_PENDING])
            ->assertSessionHasErrors('status');
    }

    public function test_motorcycle_delete_uses_soft_delete_with_confirmation_modal_and_can_be_restored(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $unit = Motorcycle::query()->ready()->has('photos')->firstOrFail();
        $photoCountBefore = $unit->photos()->count();

        // Confirmation modal & Arsip Dihapus filter are rendered on /admin/stok
        $this->actingAs($admin)->get(route('admin.motorcycles.index'))
            ->assertOk()
            ->assertSee('Konfirmasi Hapus Unit Motor')
            ->assertSee('data-open-delete-modal', false)
            ->assertSee('Arsip Dihapus');

        // Soft delete keeps record & photos in database, hides from active catalog
        $this->actingAs($admin)->delete(route('admin.motorcycles.destroy', $unit))
            ->assertRedirect(route('admin.motorcycles.index'));

        $this->assertSoftDeleted('motorcycles', ['id' => $unit->id]);
        $this->assertSame($photoCountBefore, $unit->photos()->count());
        $this->get(route('public.motorcycle.show', $unit))->assertNotFound();

        // Appears in Arsip Dihapus view and can be restored cleanly
        $this->actingAs($admin)->get(route('admin.motorcycles.index', ['status' => 'trashed', 'search' => $unit->plate_number]))
            ->assertOk()
            ->assertSee($unit->plate_number)
            ->assertSee('Pulihkan');

        $this->travel(5)->seconds();

        $this->actingAs($admin)->post(route('admin.motorcycles.restore', $unit))
            ->assertRedirect(route('admin.motorcycles.index'));

        $this->assertNotSoftDeleted('motorcycles', ['id' => $unit->id]);
        $this->get(route('public.motorcycle.show', $unit))->assertOk();

        // Restored unit must appear #1 (first row) on Manajemen Stok Motor
        $stockPage = $this->actingAs($admin)->get(route('admin.motorcycles.index'))->assertOk();
        $firstUnit = $stockPage->viewData('motorcycles')->first();
        $this->assertNotNull($firstUnit);
        $this->assertSame($unit->id, $firstUnit->id);
    }

    public function test_owner_and_admin_can_revert_sold_motorcycle_back_to_ready_and_remove_sale_invoice(): void
    {
        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();
        $unit = Motorcycle::query()->ready()->firstOrFail();

        $tradeInSub = Submission::query()->create([
            'ticket_code' => 'TT-20261225-01',
            'type' => Submission::TYPE_TRADE_IN,
            'customer_name' => 'Simulasi Pembeli',
            'customer_wa' => '6281200009999',
            'customer_city' => 'Bandung',
            'target_motorcycle_id' => $unit->id,
            'payload_json' => ['old_brand' => 'Honda', 'old_model' => 'Beat', 'old_year' => 2020],
            'status' => Submission::STATUS_PENDING,
        ]);

        // Admin marks unit sold (simulating a sale linked to a web submission)
        $this->actingAs($admin)->post(route('admin.motorcycles.sold', $unit), [
            'submission_id' => $tradeInSub->id,
            'party_name' => 'Simulasi Pembeli',
            'party_nik' => '3273011204910099',
            'party_wa' => '081200009999',
            'party_address' => 'Jl. Ibu Inggit Garnasih No. 147, Bandung',
            'payment_method' => 'cash',
            'final_price' => max(1000000, $unit->price),
            'document_checklist' => ['BPKB Asli', 'STNK Asli'],
            'transaction_date' => now()->toDateString(),
        ])->assertRedirect();

        $tx = Transaction::query()->sales()->where('motorcycle_id', $unit->id)->firstOrFail();
        $this->assertSame(Motorcycle::STATUS_SOLD, $unit->fresh()->status);
        $this->assertSame(Submission::STATUS_DEAL, $tradeInSub->fresh()->status);

        // Button & confirmation modal appear on sold list
        $this->actingAs($admin)->get(route('admin.motorcycles.index', ['status' => 'sold']))
            ->assertOk()
            ->assertSee('Kembalikan Ready')
            ->assertSee('data-open-revert-sold-modal', false)
            ->assertSee($tx->invoice_number);

        // Admin reverts sold unit back to ready
        $this->actingAs($admin)->post(route('admin.motorcycles.revert-sold', $unit))
            ->assertRedirect(route('admin.motorcycles.index'));

        $this->assertSame(Motorcycle::STATUS_READY, $unit->fresh()->status);
        $this->assertDatabaseMissing('transactions', ['id' => $tx->id]);
        $this->assertSame(Submission::STATUS_PENDING, $tradeInSub->fresh()->status);

        // Owner can also revert a sold unit without a sale transaction record
        $unit->update(['status' => Motorcycle::STATUS_SOLD]);
        $this->actingAs($owner)->post(route('admin.motorcycles.revert-sold', $unit))
            ->assertRedirect(route('admin.motorcycles.index'));
        $this->assertSame(Motorcycle::STATUS_READY, $unit->fresh()->status);

        // Reverting an already-ready unit returns 422
        $this->actingAs($owner)->post(route('admin.motorcycles.revert-sold', $unit))
            ->assertStatus(422);
    }

    public function test_formatted_dot_prices_and_credit_sale_without_leasing_work_cleanly(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        // Sold modal must not show Mitra Leasing
        $this->actingAs($admin)->get(route('admin.motorcycles.index'))
            ->assertOk()
            ->assertDontSee('Mitra Leasing')
            ->assertDontSee('name="leasing_id"', false)
            ->assertSee('data-currency-input', false);

        // Create motorcycle with dot-formatted price "20.000.000"
        $this->actingAs($admin)->post(route('admin.motorcycles.store'), [
            'brand' => 'Honda',
            'model' => 'Vario 125 Test Format',
            'style' => 'Matic',
            'year' => 2024,
            'color' => 'Hitam',
            'mileage' => 4500,
            'engine_cc' => 125,
            'plate_number' => 'D 9988 FMT',
            'tax_status' => 'Hidup Panjang',
            'price' => '20.000.000',
        ])->assertRedirect(route('admin.motorcycles.index'));

        $unit = Motorcycle::query()->where('plate_number', 'D 9988 FMT')->firstOrFail();
        $this->assertSame(20000000, $unit->price);

        // Mark sold via Credit without leasing_id, using dot-formatted final_price & dp_amount
        $res = $this->actingAs($admin)->post(route('admin.motorcycles.sold', $unit), [
            'party_name' => 'Budi Kredit',
            'party_nik' => '3273011204910088',
            'party_wa' => '081234008899',
            'party_address' => 'Jl. Ciateul No. 10, Bandung',
            'payment_method' => 'credit',
            'final_price' => '19.850.000',
            'dp_amount' => '3.500.000',
            'tenor_months' => 23,
            'document_checklist' => ['STNK Asli', 'Kunci Cadangan'],
            'transaction_date' => now()->toDateString(),
        ]);

        $tx = Transaction::query()->sales()->where('motorcycle_id', $unit->id)->firstOrFail();
        $this->assertSame(19850000, $tx->final_price);
        $this->assertSame(3500000, $tx->dp_amount);
        $this->assertSame(23, $tx->tenor_months);
        $res->assertRedirect(route('admin.transactions.invoice', $tx));

        $this->actingAs($admin)->get(route('admin.transactions.invoice', $tx))
            ->assertOk()
            ->assertSee('KREDIT')
            ->assertSee('UANG MUKA Rp. 3.500.000,-')
            ->assertSee('(23 X)')
            ->assertDontSee('FIFGROUP')
            ->assertDontSee('ADIRA');
    }
}
