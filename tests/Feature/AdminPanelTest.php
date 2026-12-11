<?php

namespace Tests\Feature;

use App\Models\{Booking, ContactInquiry, GalleryItem, MenuDish, MenuSection, Quotation, Review, User};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AdminPanelTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User { return User::factory()->create(['role' => 'admin']); }

    private function booking(array $o = []): Booking
    {
        $sec = MenuSection::firstOrCreate(['sort_order' => 1], ['name' => ['en' => 'Rice']]);
        $d = MenuDish::create(['section_id' => $sec->id, 'name' => ['en' => 'Pulao']]);
        $this->post('/menu/book', $o + ['name' => 'Ali', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(), 'event_time' => '18:00',
            'location' => 'Lahore', 'guests' => 200, 'accept_terms' => '1', 'nonce' => 'n' . random_int(1, 999999), 'menu_type' => 'multiple', 'dishes' => [$d->id]]);
        return Booking::latest('id')->first();
    }

    /** Every link in the admin navigation must open (no 403/404/500). */
    public function test_every_admin_page_opens(): void
    {
        $a = $this->admin();
        $b = $this->booking();
        $inq = ContactInquiry::create(['name' => 'Sara', 'phone' => '03001112222', 'email' => 's@example.com', 'message' => 'Hello there']);
        $urls = ['/admin', '/admin/bookings', '/admin/bookings/' . $b->id, '/admin/customers', '/admin/customers/view?phone=' . urlencode($b->phone), '/admin/inquiries', '/admin/inquiries/' . $inq->id,
            '/admin/calendar', '/admin/calendar?m=2027-01', '/admin/menu/dishes', '/admin/menu/sections', '/admin/menu/pricing', '/admin/menu/packages', '/admin/offerings/service', '/admin/offerings/package',
            '/admin/food', '/admin/food/create', '/admin/categories', '/admin/gallery', '/admin/reviews', '/admin/faqs', '/admin/settings', '/profile', '/dashboard'];
        foreach ($urls as $u) {
            $r = $this->actingAs($a)->get($u);
            $this->assertTrue(in_array($r->getStatusCode(), [200, 302], true), "$u returned " . $r->getStatusCode());
        }
        foreach (['/admin', '/admin/bookings', '/admin/menu/pricing', '/admin/calendar', '/admin/settings'] as $u) $this->actingAs($a)->get($u)->assertOk()->assertSee('Contact messages');
        $this->actingAs($a)->get('/admin/bookings')->assertSee('/admin/bookings/' . $b->id, false)->assertSee($b->reference);   // reference is a link
    }

    public function test_quotation_adds_charges_discount_advance_and_balance(): void
    {
        $a = $this->admin(); $b = $this->booking(['guests' => 200]);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '1200', 'charges' => [['title' => 'Service', 'amount' => '5000']], 'discount' => '2000', 'advance' => '50000'])->assertSessionHasNoErrors();
        $q = Quotation::first();
        $this->assertEquals(240000, $q->subtotal);   // 200 x 1200
        $this->assertEquals(5000, $q->charges_total);
        $this->assertEquals(243000, $q->total);      // 240000 + 5000 - 2000
        $this->assertEquals(193000, $q->balance);    // 243000 - 50000
        $this->actingAs($a)->get('/admin/bookings/' . $b->id)->assertOk()->assertSee('Service');
    }

    public function test_quotation_rejects_a_discount_or_advance_that_is_too_large(): void
    {
        $a = $this->admin(); $b = $this->booking(['guests' => 10]);
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '100', 'discount' => '5000'])->assertSessionHasErrors('discount');
        $this->actingAs($a)->post('/admin/bookings/' . $b->id . '/menu-quote', ['per_head_rate' => '100', 'advance' => '5000'])->assertSessionHasErrors('advance');
        $this->assertSame(0, Quotation::count());
        $this->assertSame('new_request', $b->fresh()->status);
    }

    public function test_opening_a_booking_never_confirms_it(): void
    {
        $a = $this->admin(); $b = $this->booking();
        $this->actingAs($a)->get('/admin/bookings/' . $b->id)->assertOk();
        $this->assertSame('new_request', $b->fresh()->status);
    }

    public function test_contact_messages_can_be_read_unread_and_deleted(): void
    {
        $a = $this->admin();
        $i = ContactInquiry::create(['name' => 'Sara', 'message' => 'Need a quote']);
        $this->actingAs($a)->get('/admin')->assertSee('New messages');
        $this->assertFalse((bool) $i->fresh()->handled);
        $this->actingAs($a)->get('/admin/inquiries/' . $i->id)->assertOk()->assertSee('Need a quote');
        $this->assertTrue((bool) $i->fresh()->handled);                       // opening marks it read
        $this->actingAs($a)->post('/admin/inquiries/' . $i->id . '/toggle');
        $this->assertFalse((bool) $i->fresh()->handled);                      // back to unread
        $this->actingAs($a)->delete('/admin/inquiries/' . $i->id)->assertRedirect('/admin/inquiries');
        $this->assertSame(0, ContactInquiry::count());
    }

    public function test_calendar_shows_confirmed_events_and_blocking_a_date_works(): void
    {
        $a = $this->admin(); $b = $this->booking();
        $b->update(['status' => 'confirmed']);
        $this->actingAs($a)->get('/admin/calendar?m=' . $b->event_date->format('Y-m'))->assertOk()->assertSee('/admin/bookings/' . $b->id, false);
        $day = now()->addMonths(2)->toDateString();
        $this->actingAs($a)->post('/admin/calendar', ['date' => $day, 'reason' => 'Holiday'])->assertSessionHasNoErrors();
        $this->assertTrue(DB::table('blocked_dates')->whereDate('date', $day)->exists());
    }

    public function test_gallery_item_can_be_edited_and_reviews_can_be_deleted(): void
    {
        $a = $this->admin();
        $g = GalleryItem::create(['path' => 'gallery/x.jpg', 'type' => 'image', 'alt' => 'old', 'sort_order' => 0, 'is_published' => true]);
        $this->actingAs($a)->put('/admin/gallery/' . $g->id, ['alt' => 'New caption', 'category' => 'Barat', 'sort_order' => 3, 'is_published' => '1'])->assertSessionHasNoErrors();
        $this->assertSame('New caption', $g->fresh()->alt);
        $this->assertSame(3, (int) $g->fresh()->sort_order);
        $r = Review::create(['display_name' => 'Zed', 'rating' => 5, 'body' => 'spam', 'status' => 'pending']);
        $this->actingAs($a)->post('/admin/reviews/' . $r->id, ['status' => 'approved']);
        $this->assertSame('approved', $r->fresh()->status);
        $this->actingAs($a)->delete('/admin/reviews/' . $r->id);
        $this->assertSame(0, Review::count());
    }

    public function test_settings_save_social_links_and_maps_url(): void
    {
        $a = $this->admin();
        $this->actingAs($a)->post('/admin/settings', ['business_name' => 'Ali Brother Foods', 'whatsapp_number' => '+923135020472', 'facebook_url' => 'https://facebook.com/alibrother',
            'google_maps_url' => 'https://maps.google.com/?q=lahore'])->assertSessionHasNoErrors();
        $this->assertSame('https://facebook.com/alibrother', DB::table('settings')->where('key', 'facebook_url')->value('value'));
        $this->assertSame('https://maps.google.com/?q=lahore', DB::table('settings')->where('key', 'google_maps_url')->value('value'));
        $this->get('/contact')->assertSee('https://facebook.com/alibrother', false);
    }

    public function test_staff_roles_are_limited_to_their_own_area(): void
    {
        $content = User::factory()->create(['role' => 'content_manager']);
        $this->actingAs($content)->get('/admin/gallery')->assertOk();
        $this->actingAs($content)->get('/admin/bookings')->assertForbidden();
        $this->actingAs($content)->get('/admin')->assertOk();   // the dashboard opens for any staff role
    }
}
