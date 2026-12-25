<?php

namespace Tests\Feature;

use App\Models\Banner;
use App\Models\InspectionBooking;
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
            ->assertSee('Gratis Helm + Oli')
            ->assertSee('Kios Samsat')
            ->assertSee('Service + Garansi')
            ->assertSee('Dana Tunai')
            ->assertSee('images/benefits/gratis-helm-oli.jpg')
            ->assertSee('images/benefits/kios-samsat.jpg')
            ->assertSee('images/benefits/service-garansi.jpg')
            ->assertSee('images/benefits/dana-tunai.jpg')
            ->assertSee('testimonials-carousel')
            ->assertSee('data-testimonial-prev')
            ->assertSee('data-testimonial-next')
            ->assertSee('Cek Unit &amp; Test Ride Langsung di Showroom Sanjaya Motor', false)
            ->assertSee('google.com/maps/embed')
            ->assertSee('Jl. Ibu Inggit Garnasih')
            ->assertDontSee('Otista')
            ->assertDontSee('Jelajahi Berdasarkan Merek')
            ->assertDontSee('Kategori Tipe Motor')
            ->assertDontSee('Terapkan Filter')
            ->assertDontSee('Portal Admin');

        $this->get('/katalog?brand=Honda&style=Matic&status=ready')
            ->assertOk()
            ->assertSee('Katalog Motor Bekas Pilihan')
            ->assertSee('Filter Aktif:')
            ->assertSee('PCX 160 ABS')
            ->assertDontSee('Ninja 250 ABS SE Smart Key');

        $this->get('/katalog?brands[]=Honda&brands[]=Yamaha&price_range=15_25&mileage_range=under_10k')
            ->assertOk()
            ->assertSee('Gear 125 S')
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

    public function test_footer_and_wa_popup_group_contacts_into_marketing_and_trade_in_with_mike_only_in_trade_in(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $this->assertStringContainsString('Kontak Marketing &amp; Sales (WhatsApp)', $html);
        $this->assertStringContainsString('Jual Beli &amp; Tukar Tambah (WhatsApp)', $html);
        $this->assertStringContainsString('Minggu: Tutup', $html);
        $this->assertStringContainsString('https://www.instagram.com/sanjayamotorcom?bqrl=MW4wNGNucGVzNmFzcw==', $html);
        $this->assertStringContainsString('https://www.facebook.com/sanjayamotorsri', $html);
        $this->assertStringContainsString('https://www.tiktok.com/@sanjayamotor_bandung?_r=1&amp;_t=ZS-9CW1ePfqz38', $html);
        $this->assertStringNotContainsString('social-embed-modal', $html);
        $this->assertStringNotContainsString('youtube.com', $html);
        $this->assertStringNotContainsString('YouTube', $html);

        // Extract footer trade_in block and verify ONLY Mike is listed there (without "Chat ->" label)
        $this->assertMatchesRegularExpression('/data-footer-wa-group="trade_in".*?<\/div>\s*<\/div>/s', $html);
        preg_match('/data-footer-wa-group="trade_in"(.*?)<\/div>\s*<\/div>/s', $html, $footerTradeIn);
        $this->assertStringContainsString('Mike', $footerTradeIn[1] ?? '');
        $this->assertStringContainsString('0877-2238-8807', $footerTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Chat &rarr;', $footerTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Wildan', $footerTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Echi', $footerTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Ditha', $footerTradeIn[1] ?? '');

        // Extract footer marketing block and verify ALL 4 (Wildan, Mike, Echi, Ditha) are listed
        preg_match('/data-footer-wa-group="marketing"(.*?)data-footer-wa-group="trade_in"/s', $html, $footerMarketing);
        foreach (['Wildan', 'Mike', 'Echi', 'Ditha'] as $name) {
            $this->assertStringContainsString($name, $footerMarketing[1] ?? '');
        }

        // Extract WA popup trade_in group and verify ONLY Mike is listed
        preg_match('/data-wa-group="trade_in"(.*?)<\/div>\s*<\/div>\s*<\/div>\s*<\/div>/s', $html, $modalTradeIn);
        $this->assertStringContainsString('Mike', $modalTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Wildan', $modalTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Echi', $modalTradeIn[1] ?? '');
        $this->assertStringNotContainsString('Ditha', $modalTradeIn[1] ?? '');

        // Extract WA popup marketing group and verify ALL 4 (including Mike) are listed
        preg_match('/data-wa-group="marketing"(.*?)data-wa-group="trade_in"/s', $html, $modalMarketing);
        foreach (['Wildan', 'Mike', 'Echi', 'Ditha'] as $name) {
            $this->assertStringContainsString($name, $modalMarketing[1] ?? '');
        }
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

        $soldUnit = Motorcycle::query()->sold()->latest()->orderByDesc('id')->firstOrFail();
        $soldPriceFormatted = 'Rp ' . number_format($soldUnit->price, 0, ',', '.');

        $this->get('/katalog?status=sold')
            ->assertOk()
            ->assertSee($soldUnit->full_name)
            ->assertSee('bg-red-600')
            ->assertSee('UNIT TELAH TERJUAL')
            ->assertDontSee('Lihat Arsip')
            ->assertDontSee('Harga Terakhir');
        if ($soldUnit->price > 0) {
            $this->get('/katalog?status=sold')->assertDontSee($soldPriceFormatted);
        }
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

    public function test_banner_upload_works_without_title_or_subtitle_and_renders_full_image_hero(): void
    {
        Storage::fake('public');
        Banner::query()->delete();

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.showroom.index'))
            ->assertOk()
            ->assertDontSee('Judul Banner *')
            ->assertDontSee('Subjudul / Deskripsi Singkat');

        // Upload banner without title, subtitle, or CTA
        $this->actingAs($admin)->post(route('admin.showroom.banners.store'), [
            'image' => UploadedFile::fake()->image('promo-portrait.jpg', 800, 1200),
        ])->assertRedirect();

        $plainBanner = Banner::query()->firstOrFail();
        $this->assertNull($plainBanner->title);
        $this->assertNull($plainBanner->subtitle);
        $this->assertNull($plainBanner->cta_text);
        $this->assertNull($plainBanner->cta_link);

        // Upload banner with optional CTA button only
        $this->actingAs($admin)->post(route('admin.showroom.banners.store'), [
            'image' => UploadedFile::fake()->image('promo-square.jpg', 1080, 1080),
            'cta_text' => 'Cek Stok Sekarang',
            'cta_link' => '/katalog',
        ])->assertRedirect();

        $ctaBanner = Banner::query()->where('id', '!=', $plainBanner->id)->firstOrFail();
        $this->assertNull($ctaBanner->title);
        $this->assertSame('Cek Stok Sekarang', $ctaBanner->cta_text);
        $this->assertSame('/katalog', $ctaBanner->cta_link);

        // Upload promo video banner (MP4) without title/subtitle
        $this->actingAs($admin)->post(route('admin.showroom.banners.store'), [
            'image' => UploadedFile::fake()->create('promo-showroom.mp4', 1024, 'video/mp4'),
            'cta_text' => 'Jual Motor Sekarang',
            'cta_link' => '/jual-motor',
        ])->assertRedirect();

        $videoBanner = Banner::query()->where('cta_text', 'Jual Motor Sekarang')->firstOrFail();
        $this->assertTrue($videoBanner->is_video);

        // Most recently uploaded banner must automatically become sort_order #1 (top/first slide)
        $this->assertSame(1, $videoBanner->sort_order);
        $this->assertSame(2, $ctaBanner->fresh()->sort_order);
        $this->assertSame(3, $plainBanner->fresh()->sort_order);
        $this->assertSame($videoBanner->id, Banner::query()->active()->firstOrFail()->id);

        // Verify unlimited slots (no "/ 5" cap) and Admin banner reordering (down, up, and direct sort_order)
        $this->actingAs($admin)->get(route('admin.showroom.index'))
            ->assertOk()
            ->assertSee('Bebas (Unlimited)')
            ->assertDontSee('/ 5')
            ->assertSee('Posisi #1');

        // Move #1 videoBanner down to #2
        $this->actingAs($admin)->patch(route('admin.showroom.banners.reorder', $videoBanner), [
            'direction' => 'down',
        ])->assertRedirect();
        $this->assertSame(2, $videoBanner->fresh()->sort_order);
        $this->assertSame(1, $ctaBanner->fresh()->sort_order);

        // Jump #3 plainBanner directly to #1
        $this->actingAs($admin)->patch(route('admin.showroom.banners.reorder', $plainBanner), [
            'sort_order' => 1,
        ])->assertRedirect();
        $this->assertSame(1, $plainBanner->fresh()->sort_order);
        $this->assertSame(2, $ctaBanner->fresh()->sort_order);
        $this->assertSame(3, $videoBanner->fresh()->sort_order);

        // Move #3 videoBanner up to #2
        $this->actingAs($admin)->patch(route('admin.showroom.banners.reorder', $videoBanner), [
            'direction' => 'up',
        ])->assertRedirect();
        $this->assertSame(2, $videoBanner->fresh()->sort_order);
        $this->assertSame(3, $ctaBanner->fresh()->sort_order);

        $this->get('/')
            ->assertOk()
            ->assertSee($plainBanner->image_url, false)
            ->assertSee($ctaBanner->image_url, false)
            ->assertSee($videoBanner->image_url, false)
            ->assertSee('<video', false)
            ->assertSee('data-hero-video-bg', false)
            ->assertSee('data-hero-play-toggle', false)
            ->assertSee('data-icon-play', false)
            ->assertSee('data-icon-pause', false)
            ->assertSee('data-hero-mute', false)
            ->assertDontSee('data-play-label', false)
            ->assertSee('Suara Aktif')
            ->assertSee('Cek Stok Sekarang')
            ->assertSee('Jual Motor Sekarang')
            ->assertDontSee('100% Lolos Inspeksi 50 Titik')
            ->assertDontSee('+ Unit Ready')
            ->assertDontSee('CASH INSTAN &bull; TUKAR TAMBAH', false);
    }
}
