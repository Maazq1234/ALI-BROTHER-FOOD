<?php

namespace Tests\Feature;

use App\Models\{GalleryItem, Review};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CleanupTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_gallery_never_uses_a_video_file_as_an_image(): void
    {
        GalleryItem::create(['path' => 'gallery/videos/clip.mp4', 'type' => 'video', 'alt' => 'Biryani being served', 'sort_order' => 0, 'is_published' => true, 'poster' => 'gallery/videos/clip.jpg']);
        GalleryItem::create(['path' => 'gallery/photo.jpg', 'type' => 'image', 'alt' => 'Buffet', 'sort_order' => 0, 'is_published' => true]);
        $this->get('/')->assertOk()->assertSee('gallery/photo.jpg', false)->assertDontSee('clip.mp4', false)->assertDontSee('Biryani being served');
        $this->get('/gallery')->assertOk()->assertSee('gallery/videos/clip.jpg', false);   // the video still appears, in the Videos section
    }

    public function test_reviews_appear_only_on_the_reviews_page(): void
    {
        Review::create(['display_name' => 'Happy Guest', 'rating' => 5, 'body' => 'Wonderful food and service', 'status' => 'approved']);
        $this->get('/')->assertOk()->assertDontSee('What customers say')->assertDontSee('Wonderful food and service');
        $this->get('/reviews')->assertOk()->assertSee('Wonderful food and service');
    }

    public function test_old_booking_link_goes_to_the_latest_menu_booking_form(): void
    {
        $this->get('/book')->assertRedirect(route('menu') . '#booking');
    }
}
