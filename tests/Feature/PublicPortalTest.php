<?php

namespace Tests\Feature;

use App\Models\InspectionBooking;
use App\Models\LeasingRule;
use App\Models\Motorcycle;
use App\Models\Submission;
use App\Models\User;
use App\Models\WhatsappAdmin;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicPortalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_home_and_catalog_pages_render_and_filter_correctly(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('SANJAYA MOTOR')
            ->assertSee('Sprint S 150 i-get ABS')
            ->assertSee('Garansi Mesin 30 Hari');

        $this->get('/katalog?brand=Honda&style=Matic&status=ready')
            ->assertOk()
            ->assertSee('Katalog Motor Bekas Pilihan')
            ->assertSee('Filter Aktif:')
            ->assertSee('Vario 160 ABS Grande')
            ->assertDontSee('Ninja 250 FI Smart Key');

        $this->get('/katalog?brands[]=Honda&brands[]=Yamaha&price_range=15_25&mileage_range=under_10k')
            ->assertOk()
            ->assertSee('Vario 160 ABS Grande')
            ->assertSee('Jaminan Buyback 30 Hari');
    }

    public function test_motorcycle_detail_booking_appears_in_admin_dashboard_and_submissions(): void
    {
        $motor = Motorcycle::query()->ready()->firstOrFail();

        $this->get(route('public.motorcycle.show', $motor))
            ->assertOk()
            ->assertSee($motor->model)
            ->assertSee('Jadwalkan Cek Unit');

        $response = $this->post(route('public.motorcycle.booking', $motor), [
            'customer_name' => 'Andi Wijaya',
            'customer_wa' => '081234567890',
            'visit_date' => now()->addDay()->toDateString(),
            'visit_slot' => InspectionBooking::SLOTS[0],
            'notes' => 'Cek surat dan test ride',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('inspection_bookings', [
            'motorcycle_id' => $motor->id,
            'customer_name' => 'Andi Wijaya',
            'customer_wa' => '6281234567890',
        ]);

        $owner = User::query()->where('role', User::ROLE_OWNER)->firstOrFail();

        $this->actingAs($owner)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee('Jadwal Cek Unit');

        $this->actingAs($owner)->get(route('admin.submissions.index', ['tab' => 'bookings', 'status' => 'pending']))
            ->assertOk()
            ->assertSee('Andi Wijaya')
            ->assertSee($motor->full_name);
    }

    public function test_whatsapp_redirect_tracks_clicks_and_redirects(): void
    {
        $admin = WhatsappAdmin::query()->active()->firstOrFail();
        $before = $admin->total_clicks;

        $response = $this->get(route('public.whatsapp.redirect', [
            'admin' => $admin,
            'message' => 'Halo tes leads',
        ]));

        $response->assertRedirect();
        $this->assertStringContainsString('https://wa.me/'.$admin->phone, (string) $response->headers->get('Location'));
        $this->assertSame($before + 1, $admin->fresh()->total_clicks);
    }

    public function test_credit_page_shows_leasing_detail_modal_and_generates_kr_ticket(): void
    {
        $motor = Motorcycle::query()->ready()->firstOrFail();
        $leasing = LeasingRule::query()->active()->firstOrFail();

        $this->get(route('public.credit.index'))
            ->assertOk()
            ->assertSee('FIFGROUP')
            ->assertSee('ADIRA Finance')
            ->assertSee('ACC Kilat 1 Hari')
            ->assertSee('leasing-detail-modal')
            ->assertSee('Lihat Detail &amp; Kelebihan', false);

        $response = $this->post(route('public.credit.store'), [
            'target_motorcycle_id' => $motor->id,
            'leasing_rule_id' => $leasing->id,
            'dp_amount' => 4000000,
            'tenor_months' => 23,
            'customer_name' => 'Bambang Sutrisno',
            'customer_wa' => '085612345678',
            'customer_city' => 'Dago, Kota Bandung',
            'occupation' => 'Karyawan Swasta',
            'verification_method' => 'Datang ke Showroom',
        ]);

        $submission = Submission::query()->where('customer_name', 'Bambang Sutrisno')->firstOrFail();
        $this->assertStringStartsWith('KR-', $submission->ticket_code);
        $this->assertGreaterThan(0, $submission->payload_json['monthly_installment']);

        $response->assertRedirect(route('public.ticket.show', $submission->ticket_code));
        $this->get(route('public.ticket.show', $submission->ticket_code))
            ->assertOk()
            ->assertSee('#'.$submission->ticket_code);
    }

    public function test_sell_and_trade_in_require_all_three_photos_and_render_visual_picker(): void
    {
        Storage::fake('public');

        $this->get(route('public.sell.index'))
            ->assertOk()
            ->assertSee('Cash Instan')
            ->assertSee('Wajib diisi semua')
            ->assertDontSee('Estimasi Taksiran Hybrid');

        // Missing photos must fail validation on Sell
        $this->post(route('public.sell.store'), [
            'scheme' => 'sell',
            'brand' => 'Honda',
            'model' => 'Vario 125 CBS-ISS',
            'year' => 2022,
            'mileage' => 11000,
            'customer_name' => 'Tanpa Foto',
            'customer_wa' => '081398765432',
            'customer_city' => 'Bandung',
        ])->assertSessionHasErrors(['photo_front', 'photo_side', 'photo_speedometer']);

        // Valid Sell submission with 3 required photos
        $sellRes = $this->post(route('public.sell.store'), [
            'scheme' => 'sell',
            'brand' => 'Honda',
            'model' => 'Vario 125 CBS-ISS',
            'year' => 2022,
            'mileage' => 11000,
            'plate_number' => 'D 1234 ABC',
            'conditions' => ['Pajak Hidup'],
            'customer_name' => 'Cecep Supriatna',
            'customer_wa' => '081398765432',
            'customer_city' => 'Setiabudi, Bandung',
            'photo_front' => UploadedFile::fake()->image('front.jpg', 640, 480),
            'photo_side' => UploadedFile::fake()->image('side.jpg', 640, 480),
            'photo_speedometer' => UploadedFile::fake()->image('speedo.jpg', 640, 480),
        ]);

        $sellSub = Submission::query()->where('customer_name', 'Cecep Supriatna')->firstOrFail();
        $this->assertStringStartsWith('JM-', $sellSub->ticket_code);
        $this->assertNull($sellSub->estimated_value);
        $this->assertCount(3, $sellSub->payload_json['photos'] ?? []);
        $sellRes->assertRedirect(route('public.ticket.show', $sellSub->ticket_code));

        // Trade-In renders visual motor picker modal instead of plain select
        $targetMotor = Motorcycle::query()->ready()->firstOrFail();
        $this->get(route('public.trade-in.index'))
            ->assertOk()
            ->assertSee('Tukar Tambah')
            ->assertSee('tradein-motor-modal')
            ->assertSee('Wajib diisi semua')
            ->assertDontSee('Estimasi Selisih Tukar Tambah');

        // Missing photos must fail validation on Trade-In
        $this->post(route('public.trade-in.store'), [
            'target_motorcycle_id' => $targetMotor->id,
            'old_brand' => 'Honda',
            'old_model' => 'Beat CBS / Street',
            'old_year' => 2021,
            'old_mileage' => 15000,
            'trade_in_payment' => 'Konversi DP Kredit',
            'customer_name' => 'Tanpa Foto TT',
            'customer_wa' => '087811223344',
            'customer_city' => 'Cimahi',
        ])->assertSessionHasErrors(['photo_front', 'photo_side', 'photo_speedometer']);

        // Valid Trade-In submission with 3 required photos
        $tiRes = $this->post(route('public.trade-in.store'), [
            'target_motorcycle_id' => $targetMotor->id,
            'old_brand' => 'Honda',
            'old_model' => 'Beat CBS / Street',
            'old_year' => 2021,
            'old_mileage' => 15000,
            'conditions' => ['Body Mulus Terawat'],
            'trade_in_payment' => 'Konversi DP Kredit',
            'customer_name' => 'Dewi Anggraeni',
            'customer_wa' => '087811223344',
            'customer_city' => 'Cimahi',
            'photo_front' => UploadedFile::fake()->image('ti-front.jpg', 640, 480),
            'photo_side' => UploadedFile::fake()->image('ti-side.jpg', 640, 480),
            'photo_speedometer' => UploadedFile::fake()->image('ti-speedo.jpg', 640, 480),
        ]);

        $tiSub = Submission::query()->where('customer_name', 'Dewi Anggraeni')->firstOrFail();
        $this->assertStringStartsWith('TT-', $tiSub->ticket_code);
        $this->assertNull($tiSub->estimated_value);
        $this->assertCount(3, $tiSub->payload_json['photos'] ?? []);
        $tiRes->assertRedirect(route('public.ticket.show', $tiSub->ticket_code));
    }
}
