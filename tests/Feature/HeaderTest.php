<?php
namespace Tests\Feature;

use Tests\TestCase;

class HeaderTest extends TestCase
{
    public function test_header_with_logo_and_navigation_is_rendered_on_every_public_page(): void
    {
        foreach (['/', '/menu', '/services', '/gallery', '/contact', '/reviews', '/about'] as $url) {
            $this->get($url)->assertOk()->assertSee('class="site-header"', false)->assertSee('header-bar', false)
                ->assertSee('logo-mark.svg', false)->assertSee('Home')->assertSee('Menu')->assertSee('Services')->assertSee('Gallery')->assertSee('Contact')->assertSee('Book');
        }
    }

    public function test_no_global_bar_class_can_shrink_the_header(): void
    {
        $css = file_get_contents(resource_path('views/layouts/public.blade.php'));
        $this->assertStringNotContainsString('.bar{', $css);
        $this->assertStringNotContainsString('.bar i', $css);
    }
}