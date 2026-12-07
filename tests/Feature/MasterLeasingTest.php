<?php

namespace Tests\Feature;

use App\Models\LeasingRule;
use App\Models\LeasingRuleLog;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MasterLeasingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeder_populates_four_leasing_partners_and_sidebar_shows_master_leasing(): void
    {
        $this->assertDatabaseCount('leasing_rules', 4);
        $this->assertDatabaseHas('leasing_rules', ['nama_leasing' => 'FIFGROUP']);
        $this->assertDatabaseHas('leasing_rules', ['nama_leasing' => 'ADIRA Finance']);
        $this->assertDatabaseHas('leasing_rules', ['nama_leasing' => 'WOM Finance']);
        $this->assertDatabaseHas('leasing_rules', ['nama_leasing' => 'OTO Finance']);

        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();

        $this->actingAs($owner)
            ->get(route('admin.master-leasing.index'))
            ->assertOk()
            ->assertSee('Master Leasing &amp; Skema Pembiayaan', false)
            ->assertSee('Master Leasing')
            ->assertDontSee('Master Harga &amp; Leasing', false)
            ->assertDontSee('Master Harga & Leasing')
            ->assertSee('FIFGROUP')
            ->assertSee('ADIRA Finance')
            ->assertSee('WOM Finance')
            ->assertSee('OTO Finance')
            ->assertSee('+ Tambah Mitra Leasing')
            ->assertSee('Edit Aturan');
    }

    public function test_owner_and_finance_can_perform_full_crud_toggle_and_record_audit_logs(): void
    {
        $finance = User::query()->create([
            'name' => 'Rina Keuangan',
            'email' => 'finance@sanjayamotor.id',
            'phone' => '6281220030128',
            'role' => User::ROLE_FINANCE,
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        // Create page
        $this->actingAs($finance)->get(route('admin.master-leasing.create'))
            ->assertOk()
            ->assertSee('Tambah Mitra Leasing Baru')
            ->assertSee('Kembali ke Master Leasing');

        // Store
        $storeResponse = $this->actingAs($finance)->post(route('admin.master-leasing.store'), [
            'nama_leasing' => 'BAF Finance',
            'badge_promo' => 'Promo Yamaha',
            'estimasi_acc' => '1 Hari Kerja',
            'deskripsi' => 'Spesialis pembiayaan motor Yamaha & multi-merek dengan cicilan ringan.',
            'min_dp_persen' => 15,
            'asuransi_persen' => 2.5,
            'provisi_persen' => 1.0,
            'biaya_admin' => 725000,
            'biaya_masuk_tdp' => '1',
            'maks_usia_motor' => 10,
            'is_active' => '1',
            'skema_tenor' => [
                ['tenor' => 11, 'bunga' => 1.70],
                ['tenor' => 23, 'bunga' => 1.80],
                ['tenor' => 35, 'bunga' => 1.90],
            ],
            'kelebihan_utama' => [
                'Proses khusus unit Yamaha sangat cepat.',
                'Tenor fleksibel hingga 35 bulan.',
            ],
            'dokumen_syarat' => [
                'e-KTP Pemohon',
                'Kartu Keluarga (KK)',
            ],
        ]);

        $storeResponse->assertRedirect(route('admin.master-leasing.index'));

        $created = LeasingRule::query()->where('nama_leasing', 'BAF Finance')->firstOrFail();
        $this->assertTrue($created->is_active);
        $this->assertTrue($created->biaya_masuk_tdp);
        $this->assertCount(3, $created->skema_tenor);

        $createLog = LeasingRuleLog::query()
            ->where('leasing_rule_id', $created->id)
            ->where('aksi', LeasingRuleLog::ACTION_CREATED)
            ->firstOrFail();
        $this->assertSame($finance->id, $createLog->user_id);
        $this->assertNull($createLog->data_lama);
        $this->assertSame('BAF Finance', $createLog->data_baru['nama_leasing']);

        // Edit & Update
        $this->actingAs($finance)->get(route('admin.master-leasing.edit', $created))
            ->assertOk()
            ->assertSee('Edit Mitra Leasing: BAF Finance');

        $updateResponse = $this->actingAs($finance)->put(route('admin.master-leasing.update', $created), [
            'nama_leasing' => 'BAF Finance Syariah',
            'badge_promo' => 'Bunga Spesial 1.6%',
            'estimasi_acc' => 'Sameday',
            'deskripsi' => 'Pembiayaan syariah cepat untuk semua merek motor.',
            'min_dp_persen' => 17.5,
            'asuransi_persen' => 2.25,
            'provisi_persen' => 0.75,
            'biaya_admin' => 650000,
            'biaya_masuk_tdp' => '0',
            'maks_usia_motor' => 11,
            'is_active' => '1',
            'skema_tenor' => [
                ['tenor' => 11, 'bunga' => 1.60],
                ['tenor' => 23, 'bunga' => 1.75],
            ],
            'kelebihan_utama' => [
                'Akad transparan tanpa denda tersembunyi.',
            ],
            'dokumen_syarat' => [
                'e-KTP Pemohon & Pasangan',
                'Kartu Keluarga (KK)',
            ],
        ]);

        $updateResponse->assertRedirect(route('admin.master-leasing.index'));
        $created->refresh();
        $this->assertSame('BAF Finance Syariah', $created->nama_leasing);
        $this->assertFalse($created->biaya_masuk_tdp);

        $updateLog = LeasingRuleLog::query()
            ->where('leasing_rule_id', $created->id)
            ->where('aksi', LeasingRuleLog::ACTION_UPDATED)
            ->firstOrFail();
        $this->assertSame(15.0, (float) $updateLog->data_lama['min_dp_persen']);
        $this->assertSame(17.5, (float) $updateLog->data_baru['min_dp_persen']);

        // Toggle Status
        $this->actingAs($finance)->patch(route('admin.master-leasing.toggle', $created))
            ->assertRedirect(route('admin.master-leasing.index'));
        $this->assertFalse($created->fresh()->is_active);

        $toggleLog = LeasingRuleLog::query()
            ->where('leasing_rule_id', $created->id)
            ->where('aksi', LeasingRuleLog::ACTION_STATUS_CHANGED)
            ->firstOrFail();
        $this->assertTrue((bool) $toggleLog->data_lama['is_active']);
        $this->assertFalse((bool) $toggleLog->data_baru['is_active']);

        // Logs page renders & filters cleanly
        $this->actingAs($finance)
            ->get(route('admin.master-leasing.logs', ['leasing' => 'BAF Finance Syariah']))
            ->assertOk()
            ->assertSee('Riwayat Perubahan Aturan Leasing')
            ->assertSee('BAF Finance Syariah')
            ->assertSee('Rina Keuangan');

        // Delete
        $deletedId = $created->id;
        $this->actingAs($finance)->delete(route('admin.master-leasing.destroy', $created))
            ->assertRedirect(route('admin.master-leasing.index'));

        $this->assertDatabaseMissing('leasing_rules', ['id' => $deletedId]);
        $deleteLog = LeasingRuleLog::query()
            ->where('aksi', LeasingRuleLog::ACTION_DELETED)
            ->where('nama_leasing_snapshot', 'BAF Finance Syariah')
            ->firstOrFail();
        $this->assertNull($deleteLog->leasing_rule_id);
        $this->assertNull($deleteLog->data_baru);
        $this->assertNotNull($deleteLog->data_lama);
    }

    public function test_marketing_role_is_read_only_on_master_leasing(): void
    {
        $marketing = User::query()->create([
            'name' => 'Dedi Marketing',
            'email' => 'marketing@sanjayamotor.id',
            'phone' => '6281220040128',
            'role' => User::ROLE_MARKETING,
            'password' => Hash::make('password123'),
            'is_active' => true,
        ]);

        $rule = LeasingRule::query()->firstOrFail();

        $this->actingAs($marketing)
            ->get(route('admin.master-leasing.index'))
            ->assertOk()
            ->assertSee('FIFGROUP')
            ->assertSee('Mode Lihat Saja')
            ->assertDontSee('+ Tambah Mitra Leasing')
            ->assertDontSee('Edit Aturan')
            ->assertDontSee('role="switch"', false)
            ->assertDontSee(route('admin.master-leasing.destroy', $rule));

        $this->actingAs($marketing)->get(route('admin.master-leasing.create'))->assertForbidden();
        $this->actingAs($marketing)->post(route('admin.master-leasing.store'), [])->assertForbidden();
        $this->actingAs($marketing)->get(route('admin.master-leasing.edit', $rule))->assertForbidden();
        $this->actingAs($marketing)->put(route('admin.master-leasing.update', $rule), [])->assertForbidden();
        $this->actingAs($marketing)->patch(route('admin.master-leasing.toggle', $rule))->assertForbidden();
        $this->actingAs($marketing)->delete(route('admin.master-leasing.destroy', $rule))->assertForbidden();
    }

    public function test_public_info_kredit_reflects_dynamic_leasing_rules_from_database(): void
    {
        $fif = LeasingRule::query()->where('nama_leasing', 'FIFGROUP')->firstOrFail();
        $wom = LeasingRule::query()->where('nama_leasing', 'WOM Finance')->firstOrFail();

        $fif->update([
            'badge_promo' => 'Promo Merdeka 2026',
            'estimasi_acc' => '3 Jam Cair',
            'deskripsi' => 'Deskripsi dinamis terbaru FIFGROUP langsung dari Master Leasing.',
            'kelebihan_utama' => ['Keunggulan Dinamis Unik 123'],
            'dokumen_syarat' => ['Dokumen Dinamis Unik 456'],
        ]);

        // Deactivate WOM so it disappears from public /info-kredit
        $wom->update(['is_active' => false]);

        $this->get(route('public.credit.index'))
            ->assertOk()
            ->assertSee('Promo Merdeka 2026')
            ->assertSee('3 Jam Cair')
            ->assertSee('Deskripsi dinamis terbaru FIFGROUP langsung dari Master Leasing.')
            ->assertSee('Keunggulan Dinamis Unik 123')
            ->assertSee('Dokumen Dinamis Unik 456')
            ->assertDontSee('WOM Finance');
    }
}
