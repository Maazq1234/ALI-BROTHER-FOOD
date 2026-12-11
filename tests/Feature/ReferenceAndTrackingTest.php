<?php

namespace Tests\Feature;

use App\Models\{Booking, MenuDish, MenuSection};
use App\Support\BookingReference;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReferenceAndTrackingTest extends TestCase
{
    use RefreshDatabase;

    private function attrs(string $ref): array
    {
        return ['reference' => $ref, 'name' => 'T', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(),
            'location' => 'L', 'snapshot' => ['type' => 'menu', 'lines' => []], 'estimated_total' => 0, 'booking_type' => 'menu'];
    }

    private function submit(array $o = []): void
    {
        $sec = MenuSection::firstOrCreate(['sort_order' => 1], ['name' => ['en' => 'Rice']]);
        $d = MenuDish::firstOrCreate(['section_id' => $sec->id, 'sort_order' => 0], ['name' => ['en' => 'Pulao']]);
        $this->post('/menu/book', $o + ['name' => 'Zubair Customer', 'phone' => '+923001234567', 'event_type' => 'Wedding', 'event_date' => now()->addMonth()->toDateString(),
            'event_time' => '18:00', 'location' => 'Secret Address Lahore', 'guests' => 80, 'accept_terms' => '1', 'nonce' => 'n' . random_int(1, 999999), 'menu_type' => 'multiple', 'dishes' => [$d->id]]);
    }

    public function test_new_references_are_short_sequential_and_unique(): void
    {
        $this->submit(['phone' => '+923001111111']);
        $this->submit(['phone' => '+923002222222']);
        $this->submit(['phone' => '+923003333333']);
        $refs = Booking::orderBy('id')->pluck('reference')->all();
        $this->assertSame(['ABF-1001', 'ABF-1002', 'ABF-1003'], $refs);
        foreach ($refs as $r) $this->assertMatchesRegularExpression('/^ABF-\d{4}$/', $r);
        $this->assertCount(3, array_unique($refs));
    }

    public function test_old_long_references_are_untouched_and_numbering_continues_after_them(): void
    {
        Booking::create($this->attrs('ABF-261208-3MXRU'));
        Booking::create($this->attrs('ABF-1005'));
        $this->assertSame('ABF-1006', BookingReference::next());
        $this->assertSame('ABF-261208-3MXRU', Booking::first()->reference);
    }

    public function test_two_customers_never_get_the_same_reference_even_when_they_collide(): void
    {
        Booking::create($this->attrs('ABF-1001'));
        $calls = 0;
        $b = BookingReference::retry(function ($ref) use (&$calls) { $calls++; return Booking::create($this->attrs($calls === 1 ? 'ABF-1001' : $ref)); });   // first try collides on purpose
        $this->assertSame(2, $calls);
        $this->assertNotSame('ABF-1001', $b->reference);
        $this->assertSame(2, Booking::count());
        $this->assertSame(2, Booking::distinct()->count('reference'));
    }

    public function test_customers_can_type_the_reference_in_a_friendly_way(): void
    {
        foreach (['1024', 'abf 1024', 'ABF-1024', ' abf1024 '] as $in) $this->assertSame('ABF-1024', BookingReference::normalize($in));
        $this->assertSame('ABF-261208-3MXRU', BookingReference::normalize('abf-261208-3mxru'));
    }

    public function test_tracking_needs_the_phone_number_and_shows_no_private_details(): void
    {
        $this->submit();
        $b = Booking::first();
        $this->get('/track?ref=' . $b->reference . '&phone=03111111111')->assertSee('could not find')->assertDontSee('Zubair');
        $this->get('/track?ref=1001')->assertDontSee('Zubair');                                  // guessing the reference alone shows nothing
        $this->get('/track?ref=1002&phone=03001234567')->assertSee('could not find');           // a reference that does not exist
        $page = $this->get('/track?ref=abf-1001&phone=0300-1234567')->assertOk();
        $page->assertSee('ABF-1001')->assertSee('Pending')->assertSee('Confirmation')->assertSee('Pulao');
        $page->assertDontSee('Zubair')->assertDontSee('Secret Address')->assertDontSee('+923001234567')->assertDontSee('03001234567');
    }

    public function test_tracking_is_rate_limited_against_guessing(): void
    {
        for ($i = 0; $i < 20; $i++) $this->get('/track?ref=' . (1001 + $i) . '&phone=03000000000');
        $this->get('/track?ref=1100&phone=03000000000')->assertStatus(429);
    }
}
