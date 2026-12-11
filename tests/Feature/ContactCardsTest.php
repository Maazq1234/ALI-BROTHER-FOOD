<?php
namespace Tests\Feature;

use Tests\TestCase;

class ContactCardsTest extends TestCase
{
    public function test_contact_page_has_main_contact_and_one_owners_card(): void
    {
        $html = $this->get('/contact')->assertOk()
            ->assertSee('Main Contact Person')->assertSee('Ali Qureshi')->assertSee('03165776251')->assertSee('+923165776251')
            ->assertSee('href="tel:+923165776251"', false)->assertSee('https://wa.me/923165776251', false)->assertSee('Call Now')->assertSee('Chat on WhatsApp')
            ->assertSee('BUSINESS OWNERS')->assertSee('Muhammad Zubair Qureshi')->assertSee('Send Message')
            ->assertDontSee('03135020472')->assertDontSee('@gmail')
            ->getContent();
        $this->assertSame(2, substr_count($html, 'class="contact-card"'));
        preg_match_all('/href="tel:([^"]+)"/', $html, $m);
        $this->assertNotEmpty($m[1]);
        foreach ($m[1] as $n) { $this->assertSame('+923165776251', $n); }   // only Ali's number is ever a phone link
        $this->assertSame(1, substr_count($html, 'Muhammad Zubair Qureshi'));
    }
}