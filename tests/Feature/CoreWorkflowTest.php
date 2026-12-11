<?php
namespace Tests\Feature;

use App\Models\{Booking, Category, FoodItem, Invoice, PriceOption, Review, User};
use App\Services\{BookingService, InvoiceService, PaymentService};
use Illuminate\Foundation\Testing\RefreshDatabase;
use RuntimeException;
use Tests\TestCase;

class CoreWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private function dish(array $item = [], string $price = '2000'): PriceOption
    {
        $c = Category::create(['slug' => 'biryani', 'name' => ['en' => 'Biryani']]);
        $f = FoodItem::create($item + ['category_id' => $c->id, 'slug' => 'chicken-biryani', 'title' => ['en' => 'Chicken Biryani'], 'status' => 'published']);
        return $f->priceOptions()->create(['unit_label' => 'per kg', 'unit_price' => $price, 'min_qty' => 1, 'qty_step' => 1]);
    }

    private function payload(PriceOption $o, array $over = []): array
    {
        return $over + ['name' => 'Ali', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(),
            'location' => 'Lahore', 'accept_terms' => '1', 'nonce' => 'n1', 'items' => [['price_option_id' => $o->id, 'qty' => 3]]];
    }

    public function test_customer_cannot_open_admin(): void
    {
        $u = User::factory()->create(['role' => 'customer']);
        $this->actingAs($u)->get('/admin/food')->assertForbidden();
        $this->actingAs($u)->get('/admin/settings')->assertForbidden();
    }

    public function test_menu_manager_cannot_open_settings(): void
    {
        $u = User::factory()->create(['role' => 'menu_manager']);
        $this->actingAs($u)->get('/admin/settings')->assertForbidden();
    }

    public function test_server_ignores_client_supplied_totals(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o, ['total' => '1', 'estimated_total' => '1', 'unit_price' => '1']))->assertRedirect();
        $this->assertEquals(6000, Booking::first()->estimated_total);
    }

    public function test_invalid_quantity_and_quote_only_items_are_rejected(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o, ['items' => [['price_option_id' => $o->id, 'qty' => -5]]]))->assertSessionHasErrors('booking');
        $o->foodItem->update(['quote_only' => true]);
        $this->post('/book', $this->payload($o, ['nonce' => 'n2']))->assertSessionHasErrors('booking');
        $this->assertSame(0, Booking::count());
    }

    public function test_double_submit_creates_one_booking(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o));
        $this->post('/book', $this->payload($o));
        $this->assertSame(1, Booking::count());
    }

    public function test_price_change_never_alters_issued_quotation(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o));
        $b = Booking::first();
        $q = app(BookingService::class)->issueQuotation($b);
        $o->update(['unit_price' => '9999']);
        $this->assertEquals(6000, $q->fresh()->total);
        $this->assertSame('2000.00', $q->fresh()->snapshot['lines'][0]['unit_price']);
    }

    public function test_confirmation_refused_on_blocked_date(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o));
        $b = Booking::first();
        \App\Models\BlockedDate::create(['date' => $b->event_date->toDateString()]);
        $this->expectException(RuntimeException::class);
        app(BookingService::class)->changeStatus($b, 'confirmed');
    }

    public function test_invoice_status_comes_only_from_recorded_payments_and_cannot_overpay(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o));
        $b = Booking::first();
        app(BookingService::class)->issueQuotation($b);
        $inv = app(InvoiceService::class)->createFromBooking($b->fresh());
        $this->assertSame('unpaid', $inv->paymentStatus());
        app(PaymentService::class)->recordManual($inv, '2000', 'cash', 'R1');
        $this->assertSame('partial', $inv->fresh()->paymentStatus());
        $this->expectException(RuntimeException::class);
        app(PaymentService::class)->recordManual($inv, '9000', 'cash', 'R2');
    }

    public function test_webhook_event_is_idempotent_and_rejects_amount_mismatch(): void
    {
        $o = $this->dish();
        $this->post('/book', $this->payload($o));
        $b = Booking::first(); app(BookingService::class)->issueQuotation($b);
        $inv = app(InvoiceService::class)->createFromBooking($b->fresh());
        $e = ['event_id' => 'evt1', 'invoice_number' => $inv->number, 'amount' => '6000', 'currency' => 'PKR', 'status' => 'successful', 'reference' => 'TX1'];
        $svc = app(PaymentService::class);
        $this->assertSame('applied', $svc->applyEvent('gw', $e, $e));
        $this->assertSame('duplicate', $svc->applyEvent('gw', $e, $e));
        $this->assertSame('paid', $inv->fresh()->paymentStatus());
        $bad = ['event_id' => 'evt2', 'amount' => '1', 'reference' => 'TX2'] + $e;
        $this->assertSame('currency_mismatch', $svc->applyEvent('gw', ['currency' => 'USD'] + $bad, $bad));
        $this->assertSame(1, \App\Models\Payment::count());
    }

    public function test_webhook_is_404_when_no_gateway_configured(): void
    {
        $this->postJson('/webhooks/payments/anything', [])->assertNotFound();
    }

    public function test_only_approved_reviews_are_public_and_submissions_start_pending(): void
    {
        Review::create(['display_name' => 'A', 'rating' => 5, 'body' => 'Approved review text', 'status' => 'approved']);
        Review::create(['display_name' => 'B', 'rating' => 1, 'body' => 'Pending review text', 'status' => 'pending']);
        $this->get('/reviews')->assertSee('Approved review text')->assertDontSee('Pending review text');
        $this->post('/reviews', ['display_name' => 'C', 'rating' => 5, 'body' => 'Brand new review here']);
        $this->assertSame('pending', Review::where('display_name', 'C')->first()->status);
    }

    public function test_whatsapp_links_follow_the_admin_setting(): void
    {
        $o = $this->dish();
        config(['abf.whatsapp_number' => '+923135020472']);
        $this->get('/contact')->assertSee('923135020472');
        \App\Models\Setting::create(['key' => 'whatsapp_number', 'value' => '+923001112222']);
        $this->get('/contact')->assertSee('923001112222')->assertDontSee('923135020472');
    }
}
