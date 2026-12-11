<?php

namespace Tests\Feature;

use App\Models\{Booking, MenuDish, MenuSection, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MenuSubmissionTest extends TestCase
{
    use RefreshDatabase;

    private function single(): array
    {
        $sec = MenuSection::create(['name' => ['en' => 'Main'], 'sort_order' => 1]);
        $out = [];
        foreach (['rice' => 'Pulao', 'qorma' => 'Chicken Qorma', 'sweet' => 'Kheer', 'drink' => 'Lime', 'bread' => 'Simple Naan'] as $slot => $n) {
            $out[$slot] = MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => $n], 'single_slot' => $slot, 'in_multiple' => false]);
        }
        return $out;
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Ali', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(), 'event_time' => '18:00',
            'location' => 'Lahore', 'guests' => 100, 'accept_terms' => '1', 'nonce' => 'n' . random_int(1, 999999)];
    }

    public function test_single_dish_order_is_saved_confirmed_to_the_customer_and_visible_to_admin(): void
    {
        $d = $this->single();
        $res = $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => collect($d)->pluck('id')->all()]));
        $b = Booking::first();
        $this->assertNotNull($b);
        $this->assertSame(5, DB::table('booking_menu_dishes')->where('booking_id', $b->id)->count());
        $res->assertRedirect(route('menu.thanks', $b->reference));
        $this->get(route('menu.thanks', $b->reference))->assertOk()
            ->assertSee('Your Order Has Been Submitted Successfully!')
            ->assertSee('Your menu selection has been received and is currently under review. Our team will contact you shortly.')
            ->assertSee($b->reference)->assertSee('آپ کا آرڈر کامیابی سے جمع کر دیا گیا ہے');
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin/bookings')->assertOk()->assertSee($b->reference);
        $this->actingAs($admin)->get('/admin/bookings/' . $b->id)->assertOk()->assertSee('Simple Naan')->assertSee('Chicken Qorma');
    }

    public function test_multiple_dish_order_is_saved_and_visible_to_admin(): void
    {
        $sec = MenuSection::create(['name' => ['en' => 'Starters'], 'sort_order' => 1]);
        $a = MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Samosa']]);
        $c = MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Pakora']]);
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$a->id, $c->id]]));
        $b = Booking::first();
        $this->assertSame(2, DB::table('booking_menu_dishes')->where('booking_id', $b->id)->count());
        $this->actingAs(User::factory()->create(['role' => 'admin']))->get('/admin/bookings/' . $b->id)->assertOk()->assertSee('Samosa')->assertSee('Pakora');
    }

    public function test_a_failed_submit_goes_back_to_the_form_and_shows_the_real_message(): void
    {
        $d = $this->single();
        $ids = collect($d)->except('bread')->pluck('id')->all();   // bread missing
        $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => $ids]))->assertRedirect(route('menu') . '#booking')->assertSessionHasErrors('dishes');
        $this->assertSame(0, Booking::count());
        $this->followingRedirects()->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => $ids]))
            ->assertSee('Your request was not submitted')->assertSee('Please select one item from Breads.');
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [], 'event_time' => '']))->assertSessionHasErrors(['event_time']);
    }

    public function test_pressing_submit_twice_saves_one_order_only(): void
    {
        $d = $this->single();
        $p = $this->payload(['menu_type' => 'single', 'dishes' => collect($d)->pluck('id')->all(), 'nonce' => 'same-form']);
        $this->post('/menu/book', $p); $this->post('/menu/book', $p);
        $this->assertSame(1, Booking::count());
    }

    public function test_a_second_open_request_for_the_same_phone_and_date_explains_why(): void
    {
        $d = $this->single(); $ids = collect($d)->pluck('id')->all();
        $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => $ids]));
        $this->followingRedirects()->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => $ids]))->assertSee('You already have an open request');
        $this->assertSame(1, Booking::count());
    }

    public function test_full_menu_button_opens_the_single_dish_menu_and_old_menus_are_gone(): void
    {
        $this->single();
        $this->get('/menu')->assertOk()->assertSee('Full Menu')->assertSee('id="single-menu"', false)->assertSee('SINGLE DISH MENU')->assertSee('MULTIPLE DISH MENU')
            ->assertDontSee('id="packages"', false)->assertDontSee('View full menu');
    }

    public function test_my_account_is_gone_but_admin_login_still_works(): void
    {
        $this->get('/')->assertOk()->assertDontSee('My account')->assertDontSee('My Account');
        $this->get('/menu')->assertOk()->assertDontSee('My account');
        $this->get('/register')->assertNotFound();
        $this->get('/login')->assertOk();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->get('/admin')->assertOk();
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
    }

    public function test_public_tunnel_address_shows_the_website_but_never_login_or_admin(): void
    {
        $this->get('http://abc-def.trycloudflare.com/')->assertOk();
        $this->get('http://abc-def.trycloudflare.com/menu')->assertOk();
        foreach (['/admin', '/admin/bookings', '/login', '/profile', '/dashboard'] as $path) $this->get('http://abc-def.trycloudflare.com' . $path)->assertNotFound();
        $this->get('/admin')->assertRedirect('/login');   // the owner on localhost is unaffected
    }
}
