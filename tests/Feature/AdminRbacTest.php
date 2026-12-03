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

        // Owner access: all operational modules + Kelola Akun Admin + Daftar Admin WA
        $this->actingAs($owner)->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('ESTIMASI NILAI STOK')
            ->assertSee('Kelola Akun Admin')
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
            ->assertSee('Asep Sunandar');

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
}
