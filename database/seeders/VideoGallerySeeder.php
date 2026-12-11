<?php
namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class VideoGallerySeeder extends Seeder
{
    public function run(): void
    {
        $path = 'gallery/videos/ali-brother-foods-video.mp4';
        if (!Storage::disk('public')->exists($path)) return;
        GalleryItem::firstOrCreate(['path' => $path], ['type' => 'video', 'poster' => 'gallery/videos/ali-brother-foods-video.jpg',
            'alt' => 'Biryani being served at an Ali Brother Foods event', 'sort_order' => 0, 'is_published' => true]);
    }
}