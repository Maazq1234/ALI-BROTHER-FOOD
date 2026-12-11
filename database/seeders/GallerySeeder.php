<?php
namespace Database\Seeders;

use App\Models\GalleryItem;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ["gallery/wedding-buffet-gold.jpg", "Wedding buffet with golden serving dishes and white flowers"],
            ["gallery/wedding-feast-biryani-kebabs.jpg", "Grand wedding reception buffet with biryani, kebabs and curries"],
            ["gallery/outdoor-catering-trays.jpg", "Outdoor catering trays of rice, chicken and fresh lemon garnish"],
            ["gallery/chicken-biryani-serving.jpg", "Fragrant chicken biryani served in a steel chafing dish"],
        ];
        foreach ($items as $i => [$path, $alt]) {
            GalleryItem::firstOrCreate(['path' => $path], ['alt' => $alt, 'category' => 'Catering', 'sort_order' => $i, 'is_published' => true]);
        }
    }
}