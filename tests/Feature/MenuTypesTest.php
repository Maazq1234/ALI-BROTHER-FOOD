<?php

namespace Tests\Feature;

use App\Models\{Booking, MenuDish, MenuSection, NotificationLog, Quotation, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MenuTypesTest extends TestCase
{
    use RefreshDatabase;

    private function single(): array
    {
        $sec = MenuSection::create(['name' => ['en' => 'Main'], 'sort_order' => 1]);
        $out = [];
        $names = ['rice' => ['Pulao', 'Biryani'], 'qorma' => ['Chicken Qorma', 'Beef Qorma'], 'sweet' => ['Kheer', 'Zarda'], 'drink' => ['Lime', 'Cola'], 'bread' => ['Naan']];
        foreach ($names as $slot => $list) foreach ($list as $i => $n) {
            $out[$slot][] = MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => $n], 'single_slot' => $slot, 'in_multiple' => false, 'sort_order' => $i]);
        }
        return $out;
    }

    private function multi(): array
    {
        $sec = MenuSection::create(['name' => ['en' => 'Rice and Pulao'], 'sort_order' => 2]);
        return [MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Plain Rice']]), MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Zarda Rice']]),
            MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Egg Rice']])];
    }

    private function payload(array $o = []): array
    {
        return $o + ['name' => 'Ali', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(), 'event_time' => '18:00',
            'location' => 'Lahore', 'guests' => 100, 'accept_terms' => '1', 'nonce' => 'n' . random_int(1, 999999)];
    }

    private function admin(): User { return User::factory()->create(['role' => 'admin']); }

    private function singleIds(array $d): array
    {
        return [$d['rice'][0]->id, $d['qorma'][0]->id, $d['sweet'][0]->id, $d['drink'][0]->id, $d['bread'][0]->id];
    }

    public function test_single_menu_needs_exactly_one_dish_from_each_category(): void
    {
        $d = $this->single(); $ids = $this->singleIds($d);
        $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => array_slice($ids, 0, 4)]))->assertSessionHasErrors('dishes');
        $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => array_merge($ids, [$d['rice'][1]->id])]))->assertSessionHasErrors('dishes');
        $this->assertSame(0, Booking::count());
        $this->post('/menu/book', $this->payload(['menu_type' => 'single', 'dishes' => $ids]))->assertSessionHasNoErrors();
        $b = Booking::first();
        $this->assertSame('single', $b->menu_type);
        $this->assertSame(5, DB::table('booking_menu_dishes')->where('booking_id', $b->id)->count());
        $this->assertSame(['Rice', 'Qorma', 'Sweet', 'Drinks', 'Breads'], DB::table('booking_menu_dishes')->where('booking_id', $b->id)->orderBy('id')->pluck('section_name')->all());
    }

    public function test_multiple_menu_allows_many_dishes_per_category(): void
    {
        $m = $this->multi();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id, $m[1]->id, $m[2]->id]]))->assertSessionHasNoErrors();
        $b = Booking::first();
        $this->assertSame('multiple', $b->menu_type);
        $this->assertSame(3, DB::table('booking_menu_dishes')->where('booking_id', $b->id)->count());
    }

    public function test_single_only_dishes_cannot_be_booked_in_the_multiple_menu(): void
    {
        $d = $this->single();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$d['rice'][0]->id]]))->assertSessionHasErrors('dishes');
    }

    public function test_prices_come_only_from_admin_and_are_hidden_until_active(): void
    {
        $this->single(); $this->multi();
        $this->get('/menu')->assertOk()->assertSee('Price will be provided after admin review.');
        $a = $this->admin();
        $this->actingAs($a)->post('/admin/menu/pricing', ['single_rate' => '1500', 'single_active' => '1', 'multiple_rate' => '2000'])->assertSessionHasNoErrors();
        $page = $this->get('/menu')->assertOk();
        $page->assertSee('Rs. 1,500 per head')->assertDontSee('2,000');   // multiple rate set but not switched on
        $this->actingAs($a)->post('/admin/menu/pricing', ['single_rate' => '1500', 'multiple_rate' => '2000', 'multiple_active' => '1']);
        $this->get('/menu')->assertSee('Rs. 2,000 per head')->assertDontSee('Rs. 1,500 per head');
    }

    public function test_issued_quotation_is_not_changed_when_the_default_rate_changes(): void
    {
        $m = $this->multi();
        $a = $this->admin();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id], 'guests' => 120]));
        $b = Booking::first();
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1500', 'admin_notes' => 'checked menu'])->assertSessionHasNoErrors();
        $q = Quotation::first();
        $this->assertEquals(180000, $q->total);
        $this->assertSame('checked menu', $q->admin_notes);
        $this->actingAs($a)->post('/admin/menu/pricing', ['multiple_rate' => '9999', 'multiple_active' => '1']);
        $q->refresh();
        $this->assertEquals(180000, $q->total);
        $this->assertEquals(1500, $q->per_head_rate);
    }

    public function test_confirm_needs_a_quotation_and_cancel_needs_a_reason_and_both_are_saved(): void
    {
        $m = $this->multi(); $a = $this->admin();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id], 'email' => 'c@example.com']));
        $b = Booking::first();
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/confirm', ['customer_accepted' => '1'])->assertSessionHasErrors('status');
        $this->assertSame('new_request', $b->fresh()->status);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1000']);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/confirm')->assertSessionHasErrors('customer_accepted');   // customer acceptance must be ticked
        $this->assertSame('quotation_sent', $b->fresh()->status);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/confirm', ['customer_accepted' => '1'])->assertSessionHasNoErrors();
        $this->assertNotNull($b->fresh()->accepted_at);
        $this->assertSame('confirmed', $b->fresh()->status);
        $this->assertTrue(NotificationLog::where('type', 'booking_confirmed')->where('booking_id', $b->id)->exists());
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/cancel', [])->assertSessionHasErrors('reason');
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/cancel', ['reason' => 'Date no longer available']);
        $b->refresh();
        $this->assertSame('cancelled', $b->status);
        $this->assertSame('Date no longer available', $b->cancellation_reason);
        $this->assertTrue(NotificationLog::where('type', 'booking_cancelled')->where('booking_id', $b->id)->exists());
        $this->assertSame($a->id, DB::table('booking_status_history')->where('booking_id', $b->id)->where('to_status', 'cancelled')->value('user_id'));
    }

    public function test_whatsapp_link_is_only_prepared_never_marked_as_sent(): void
    {
        $m = $this->multi(); $a = $this->admin();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id]]));
        $b = Booking::first();
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1000']);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/whatsapp/quotation')->assertRedirectContains('https://wa.me/923001234567');
        $this->assertSame('link_prepared', NotificationLog::where('channel', 'whatsapp')->first()->status);
    }

    public function test_duplicate_open_request_for_same_phone_and_date_is_blocked(): void
    {
        $m = $this->multi();
        $date = now()->addMonth()->toDateString();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id], 'event_date' => $date]));
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[1]->id], 'event_date' => $date, 'phone' => '0300 1234567']))->assertSessionHasErrors('phone');
        $this->assertSame(1, Booking::count());
    }

    public function test_customers_cannot_use_admin_actions_and_tracking_needs_the_phone(): void
    {
        $m = $this->multi();
        $this->post('/menu/book', $this->payload(['menu_type' => 'multiple', 'dishes' => [$m[0]->id]]));
        $b = Booking::first();
        $this->actingAs(User::factory()->create(['role' => 'customer']))->post('/admin/bookings/' . $b->id . '/confirm')->assertForbidden();
        $this->get('/track?ref=' . $b->reference . '&phone=03111111111')->assertSee('could not find');
        $this->get('/track?ref=' . $b->reference . '&phone=03001234567')->assertSee($b->reference)->assertDontSee('could not find');
    }
}
