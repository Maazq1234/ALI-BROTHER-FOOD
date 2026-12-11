<?php
namespace Tests\Feature;

use Tests\TestCase;

class ThemeTest extends TestCase
{
    public function test_home_hero_and_palette(): void
    {
        $this->get('/')->assertOk()->assertSee('Making Every Occasion Extraordinary')->assertSee('Explore Our Menu')->assertSee('Book Your Event')
            ->assertSee('About Ali Brother Foods')->assertSee('--green:#173D32', false)->assertSee('site-header', false)->assertSee('Book Now');
    }

    public function test_every_public_page_renders_with_header_and_footer(): void
    {
        foreach (['/', '/menu', '/services', '/gallery', '/contact', '/reviews', '/about'] as $url) {
            $this->get($url)->assertOk()->assertSee('class="site-header"', false)->assertSee('site-footer', false)->assertSee('Quick Links');
        }
    }
}