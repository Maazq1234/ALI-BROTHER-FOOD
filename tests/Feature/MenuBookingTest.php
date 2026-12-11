<?php
namespace Tests\Feature;

use App\Models\{Booking, MenuDish, MenuPackage, MenuSection, Quotation, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MenuBookingTest extends TestCase
{
    use RefreshDatabase;

    private function setupMenu(): array
    {
        $s = MenuSection::create(['name' => ['en' => 'Drinks'], 'sort_order' => 1]);
        $d1 = MenuDish::create(['section_id' => $s->id, 'name' => ['en' => 'Pepsi'], 'rate' => 98765.43]);
        $d2 = MenuDish::create(['section_id' => $s->id, 'name' => ['en' => 'Sprite']]);
        $off = MenuDish::create(['section_id' => $s->id, 'name' => ['en' => 'Hidden Drink'], 'is_active' => false]);
        $p = MenuPackage::create(['name' => ['en' => 'Single Dish Wedding Menu'], 'package_type' => 'single', 'per_head_rate' => 54321]);
        $p->dishes()->attach([$d1->id, $d2->id]);
        return [$p, $d1, $d2, $off];
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Ali', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(),
            'event_time' => '18:00', 'menu_type' => 'multiple', 'location' => 'Lahore', 'guests' => 120, 'accept_terms' => '1', 'nonce' => 'm1'];
    }

    public function test_public_menu_shows_dishes_but_no_prices_or_inactive_items(): void
    {
        $this->setupMenu();
        $this->get('/menu')->assertOk()->assertSee('Pepsi')->assertDontSee('Single Dish Wedding Menu')   // the old package cards are gone from the public menu
            ->assertDontSee('98765')->assertDontSee('54321')->assertDontSee('Rs.')->assertDontSee('Hidden Drink');
    }

    public function test_menu_booking_saves_package_and_dishes(): void
    {
        [$p, $d1, $d2] = $this->setupMenu();
        $this->post('/menu/book', $this->payload(['package_id' => $p->id, 'dishes' => [$d1->id, $d2->id]]))->assertRedirect();
        $b = Booking::first();
        $this->assertSame('menu', $b->booking_type);
        $this->assertSame(2, DB::table('booking_menu_dishes')->where('booking_id', $b->id)->count());
        $this->assertSame('Single Dish Wedding Menu', $b->package_name);
    }

    public function test_inactive_or_missing_selection_is_rejected_and_double_submit_is_safe(): void
    {
        [$p, $d1, $d2, $off] = $this->setupMenu();
        $this->post('/menu/book', $this->payload(['dishes' => [$off->id]]))->assertSessionHasErrors('dishes');
        $this->post('/menu/book', $this->payload())->assertSessionHasErrors('dishes');
        $this->post('/menu/book', $this->payload(['nonce' => 'm2', 'dishes' => [$d1->id]]));
        $this->post('/menu/book', $this->payload(['nonce' => 'm2', 'dishes' => [$d1->id]]));
        $this->assertSame(1, Booking::count());
    }

    public function test_admin_per_head_quotation_totals_rate_times_guests(): void
    {
        [$p, $d1] = $this->setupMenu();
        $this->post('/menu/book', $this->payload(['dishes' => [$d1->id]]));
        $b = Booking::first();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1500'])->assertSessionHasNoErrors();
        $this->assertEquals(180000, Quotation::first()->total);
        $this->assertSame('quotation_sent', $b->fresh()->status);
        $this->actingAs(User::factory()->create(['role' => 'customer']))->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1'])->assertForbidden();
    }
}