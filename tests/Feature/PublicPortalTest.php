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
            ->assertSee('Unit Ready Pilihan Minggu Ini')
            ->assertSee('Kenapa Pilih Sanjaya Motor?')
            ->assertSee('Cek Unit &amp; Test Ride Langsung di Otista Bandung', false)
            ->assertSee('maps.google.com/maps')
            ->assertDontSee('Jelajahi Berdasarkan Merek')
            ->assertDontSee('Kategori Tipe Motor')
            ->assertDontSee('Terapkan Filter');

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

    public function test_info_kredit_is_removed_nav_merges_sell_tradein_and_sold_cards_are_red_static_without_price(): void
    {
        $this->get('/info-kredit')->assertNotFound();

        $this->get('/')
            ->assertOk()
            ->assertSee('Jual &amp; Tukar Tambah Motor', false)
            ->assertDontSee('Info Kredit');

        $this->get('/jual-tukar-tambah')
            ->assertOk()
            ->assertSee('Jual Motor (Cash Instan)')
            ->assertSee('Tukar Tambah (Trade-In)')
            ->assertDontSee('Titip Showroom (Konsinyasi)')
            ->assertDontSee('Jual / Titip Motor');

        $soldUnit = Motorcycle::query()->sold()->firstOrFail();
        $soldPriceFormatted = 'Rp ' . number_format($soldUnit->price, 0, ',', '.');

        $this->get('/katalog?status=sold')
            ->assertOk()
            ->assertSee($soldUnit->full_name)
            ->assertSee('bg-red-600')
            ->assertSee('UNIT TELAH TERJUAL')
            ->assertDontSee('Lihat Arsip')
            ->assertDontSee('Harga Terakhir')
            ->assertDontSee($soldPriceFormatted);
    }

    public function test_sell_and_trade_in_require_plate_conditions_and_three_photos_and_render_visual_picker(): void
    {
        Storage::fake('public');

        $this->get(route('public.sell.index'))
            ->assertOk()
            ->assertSee('Jual Motor (Cash Instan)')
            ->assertSee('Foto Tampak Belakang *')
            ->assertSee('Foto Speedometer *')
            ->assertSee('Wajib diisi semua 4 foto')
            ->assertDontSee('Titip Showroom (Konsinyasi)')
            ->assertDontSee('Estimasi Taksiran Hybrid');

        // Missing plate, conditions, and photos must fail validation on Sell
        $this->post(route('public.sell.store'), [
            'scheme' => 'sell',
            'brand' => 'Honda',
            'model' => 'Vario 125 CBS-ISS',
            'year' => 2022,
            'mileage' => 11000,
            'customer_name' => 'Tanpa Foto',
            'customer_wa' => '081398765432',
            'customer_city' => 'Bandung',
        ])->assertSessionHasErrors(['plate_number', 'conditions', 'photo_front', 'photo_rear', 'photo_side', 'photo_speedometer']);

        // Valid Sell submission with required plate, conditions, and 4 photos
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
            'photo_rear' => UploadedFile::fake()->image('rear.jpg', 640, 480),
            'photo_side' => UploadedFile::fake()->image('side.jpg', 640, 480),
            'photo_speedometer' => UploadedFile::fake()->image('speedo.jpg', 640, 480),
        ]);

        $sellSub = Submission::query()->where('customer_name', 'Cecep Supriatna')->firstOrFail();
        $this->assertStringStartsWith('JM-', $sellSub->ticket_code);
        $this->assertNull($sellSub->estimated_value);
        $this->assertCount(4, $sellSub->payload_json['photos'] ?? []);
        $sellRes->assertRedirect(route('public.ticket.show', $sellSub->ticket_code));

        // Trade-In renders visual motor picker modal & 2 navigation cards
        $targetMotor = Motorcycle::query()->ready()->firstOrFail();
        $this->get(route('public.trade-in.index'))
            ->assertOk()
            ->assertSee('Tukar Tambah (Trade-In)')
            ->assertSee('Jual Motor (Cash Instan)')
            ->assertSee('tradein-motor-modal')
            ->assertSee('Foto Tampak Belakang *')
            ->assertSee('Foto Speedometer *')
            ->assertSee('Wajib diisi semua 4 foto')
            ->assertDontSee('Estimasi Selisih Tukar Tambah');

        // Missing plate, conditions, and photos must fail validation on Trade-In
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
        ])->assertSessionHasErrors(['old_plate_number', 'conditions', 'photo_front', 'photo_rear', 'photo_side', 'photo_speedometer']);

        // Valid Trade-In submission with required plate, conditions, and 4 photos
        $tiRes = $this->post(route('public.trade-in.store'), [
            'target_motorcycle_id' => $targetMotor->id,
            'old_brand' => 'Honda',
            'old_model' => 'Beat CBS / Street',
            'old_year' => 2021,
            'old_mileage' => 15000,
            'old_plate_number' => 'D 9876 ZZZ',
            'conditions' => ['Body Mulus Terawat'],
            'trade_in_payment' => 'Konversi DP Kredit',
            'customer_name' => 'Dewi Anggraeni',
            'customer_wa' => '087811223344',
            'customer_city' => 'Cimahi',
            'photo_front' => UploadedFile::fake()->image('ti-front.jpg', 640, 480),
            'photo_rear' => UploadedFile::fake()->image('ti-rear.jpg', 640, 480),
            'photo_side' => UploadedFile::fake()->image('ti-side.jpg', 640, 480),
            'photo_speedometer' => UploadedFile::fake()->image('ti-speedo.jpg', 640, 480),
        ]);

        $tiSub = Submission::query()->where('customer_name', 'Dewi Anggraeni')->firstOrFail();
        $this->assertStringStartsWith('TT-', $tiSub->ticket_code);
        $this->assertNull($tiSub->estimated_value);
        $this->assertCount(4, $tiSub->payload_json['photos'] ?? []);
        $tiRes->assertRedirect(route('public.ticket.show', $tiSub->ticket_code));
    }
}
