<?php

namespace Tests\Feature;

use App\Models\Testimonial;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TestimonialCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_seeded_static_testimonials_render_on_public_home_and_admin_pages(): void
    {
        $this->assertSame(3, Testimonial::query()->count());

        $this->get('/')
            ->assertOk()
            ->assertSee('Rizky Pratama')
            ->assertSee('Honda Vario 160 ABS')
            ->assertSee('Siti Rahma')
            ->assertSee('Honda Scoopy Prestige')
            ->assertSee('Dedi Kurniawan')
            ->assertSee('Yamaha NMAX 155 Connected');

        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rating &amp; Ulasan Pembeli (Beranda)', false)
            ->assertSee('Rizky Pratama')
            ->assertSee('Siti Rahma')
            ->assertSee('Dedi Kurniawan');

        $this->actingAs($admin)->get(route('admin.testimonials.index'))
            ->assertOk()
            ->assertSee('Rating &amp; Ulasan Pembeli', false)
            ->assertSee('Rizky Pratama')
            ->assertSee('Siti Rahma')
            ->assertSee('Dedi Kurniawan');
    }

    public function test_admin_can_create_edit_toggle_reorder_and_delete_testimonials(): void
    {
        $admin = User::query()->where('role', User::ROLE_ADMIN)->firstOrFail();

        // Guest cannot access or mutate
        $this->get(route('admin.testimonials.index'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.testimonials.store'), [
            'customer_name' => 'Anon',
            'unit_name' => 'Beat',
            'rating' => 5,
            'quote' => 'Unauthorized',
        ])->assertRedirect(route('admin.login'));

        // Create new testimonial -> automatically becomes sort_order #1
        $this->actingAs($admin)->post(route('admin.testimonials.store'), [
            'customer_name' => 'Budi Santoso',
            'unit_name' => 'Honda PCX 160 ABS 2024',
            'rating' => 4,
            'quote' => 'Unit mulus, surat lengkap, proses balik nama dibantu dengan baik.',
            'is_active' => 1,
        ])->assertRedirect();

        $created = Testimonial::query()->where('customer_name', 'Budi Santoso')->firstOrFail();
        $this->assertSame(1, $created->sort_order);
        $this->assertSame(4, $created->rating);
        $this->assertSame('BS', $created->initials);
        $this->assertTrue($created->is_active);
        $this->assertSame(4, Testimonial::query()->count());

        // Renders dynamically on homepage with Rating 4 dari 5 bintang
        $this->get('/')
            ->assertOk()
            ->assertSee('Budi Santoso')
            ->assertSee('Honda PCX 160 ABS 2024')
            ->assertSee('Rating 4 dari 5 bintang');

        // Edit testimonial
        $this->actingAs($admin)->put(route('admin.testimonials.update', $created), [
            'customer_name' => 'Budi Santoso Updated',
            'unit_name' => 'Honda PCX 160 RoadSync',
            'rating' => 5,
            'quote' => 'Pelayanan luar biasa cepat dan transparan!',
            'is_active' => 1,
        ])->assertRedirect();

        $created->refresh();
        $this->assertSame('Budi Santoso Updated', $created->customer_name);
        $this->assertSame(5, $created->rating);
        $this->get('/')->assertOk()->assertSee('Budi Santoso Updated');

        // Reorder: move #1 down to #2
        $secondBefore = Testimonial::query()->where('sort_order', 2)->firstOrFail();
        $this->actingAs($admin)->patch(route('admin.testimonials.reorder', $created), [
            'direction' => 'down',
        ])->assertRedirect();
        $this->assertSame(2, $created->fresh()->sort_order);
        $this->assertSame(1, $secondBefore->fresh()->sort_order);

        // Reorder: jump directly to #4
        $this->actingAs($admin)->patch(route('admin.testimonials.reorder', $created), [
            'sort_order' => 4,
        ])->assertRedirect();
        $this->assertSame(4, $created->fresh()->sort_order);

        // Toggle inactive -> hidden from public homepage
        $this->actingAs($admin)->patch(route('admin.testimonials.toggle', $created))
            ->assertRedirect();
        $this->assertFalse($created->fresh()->is_active);
        $this->get('/')->assertOk()->assertDontSee('Budi Santoso Updated');

        // Delete testimonial -> remaining items re-sequenced 1..3
        $this->actingAs($admin)->delete(route('admin.testimonials.destroy', $created))
            ->assertRedirect();
        $this->assertDatabaseMissing('testimonials', ['id' => $created->id]);
        $this->assertSame([1, 2, 3], Testimonial::query()->ordered()->pluck('sort_order')->all());
    }
}
