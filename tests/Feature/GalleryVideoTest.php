<?php
namespace Tests\Feature;

use App\Models\GalleryItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GalleryVideoTest extends TestCase
{
    use RefreshDatabase;

    public function test_videos_are_listed_separately_and_photos_are_limited(): void
    {
        foreach (range(1, 8) as $i) GalleryItem::create(['path' => "gallery/p$i.jpg", 'alt' => "Photo $i", 'category' => 'Buffet', 'type' => 'image']);
        GalleryItem::create(['path' => 'gallery/videos/t.mp4', 'poster' => 'gallery/videos/t.jpg', 'alt' => 'Test video', 'type' => 'video']);
        $html = $this->get('/gallery')->assertOk()->assertSee('Videos')->assertSee('gallery/videos/t.jpg')->assertSee('gallery/videos/t.mp4')
            ->assertSee('View More Photos')->assertSee('video-thumb', false)->getContent();
        $this->assertSame(8, substr_count($html, '<figure class="group'));   // photos only, the video is not a photo
    }

    public function test_no_videos_section_without_videos(): void
    {
        $this->get('/gallery')->assertOk()->assertDontSee('video-thumb', false);
    }
}