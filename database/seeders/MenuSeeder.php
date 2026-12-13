<?php
namespace Database\Seeders;

use App\Models\MenuDish;
use App\Models\MenuPackage;
use App\Models\MenuSection;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            ["Drinks", "مشروبات"],
            ["Soup", "سوپ"],
            ["Rice & Pulao", "چاول اور پلاؤ"],
            ["Chicken & Meat", "چکن اور گوشت"],
            ["BBQ & Dry Items", "بی بی کیو اور ڈرائی آئٹمز"],
            ["Bread", "نان اور روٹی"],
            ["Desserts", "مٹھائیاں"],
            ["Salad & Extras", "سلاد اور ایکسٹرا"],
        ];

        $dishes = [
            ["Drinks", ["Pepsi", "Coca-Cola", "7UP", "Sprite", "Fresh Lime", "Mineral Water"]],
            ["Soup", ["Chicken Corn Soup", "Hot & Sour Soup", "Chicken Vegetable Soup", "Thai Soup"]],
            ["Rice & Pulao", ["Chicken Pulao", "Chicken Biryani", "Beef Pulao", "Mutton Pulao", "Vegetable Rice"]],
            ["Chicken & Meat", ["Chicken Qorma", "Beef Qorma", "Mutton Qorma", "White Karahi", "Chicken Karahi", "Chicken Handi", "Mutton Karahi"]],
            ["BBQ & Dry Items", ["Chicken Pakora", "Chicken Broast", "Chicken Tikka", "Chicken Kabab", "Chicken Tempura", "Malai Boti", "Seekh Kabab", "Chicken Roast"]],
            ["Bread", ["Fresh Naan", "Simple Naan", "Roghni Naan", "Garlic Naan", "Tandoori Roti"]],
            ["Desserts", ["Zarda", "Kheer", "Custard", "Gajar Halwa", "Cake Halwa", "Suji Halwa", "Shahi Tukray", "Gulab Jamun"]],
            ["Salad & Extras", ["Fresh Salad", "Raita", "Green Chutney", "Special Chutney"]],
        ];

        $singleSlots = [
            "Chicken Pulao" => "rice",
            "Chicken Biryani" => "rice",
            "Vegetable Rice" => "rice",

            "Chicken Qorma" => "qorma",
            "Beef Qorma" => "qorma",
            "Mutton Qorma" => "qorma",

            "Zarda" => "sweet",
            "Kheer" => "sweet",
            "Custard" => "sweet",

            "Pepsi" => "drink",
            "Coca-Cola" => "drink",
            "7UP" => "drink",
            "Sprite" => "drink",
            "Fresh Lime" => "drink",
            "Mineral Water" => "drink",

            "Simple Naan" => "bread",
        ];

        $packages = [
            ["Single Dish Wedding Menu", "single", "A complete and delicious wedding dining experience with carefully selected food items.", ["Pepsi", "Coca-Cola", "7UP", "Sprite", "Fresh Lime", "Mineral Water", "Chicken Corn Soup", "Hot & Sour Soup", "Chicken Vegetable Soup", "Thai Soup", "Chicken Pulao", "Chicken Biryani", "Beef Pulao", "Mutton Pulao", "Chicken Qorma", "Beef Qorma", "Mutton Qorma", "White Karahi", "Chicken Pakora", "Chicken Broast", "Chicken Tikka", "Chicken Kabab", "Chicken Tempura", "Fresh Naan", "Roghni Naan", "Zarda", "Kheer", "Custard", "Gajar Halwa", "Cake Halwa", "Suji Halwa", "Shahi Tukray", "Gulab Jamun"], "gallery/wedding-buffet-gold.jpg"],

            ["Multiple Dishes Wedding Menu", "multiple", "A premium wedding catering experience with a wider variety of dishes and food selections.", ["Pepsi", "Coca-Cola", "7UP", "Sprite", "Fresh Lime", "Mineral Water", "Chicken Corn Soup", "Hot & Sour Soup", "Chicken Vegetable Soup", "Thai Soup", "Chicken Pulao", "Chicken Biryani", "Beef Pulao", "Mutton Pulao", "Vegetable Rice", "Chicken Qorma", "Chicken Karahi", "Chicken Handi", "White Karahi", "Beef Qorma", "Mutton Qorma", "Mutton Karahi", "Chicken Tikka", "Malai Boti", "Seekh Kabab", "Chicken Roast", "Chicken Broast", "Chicken Pakora", "Chicken Tempura", "Simple Naan", "Roghni Naan", "Garlic Naan", "Tandoori Roti", "Zarda", "Kheer", "Custard", "Gajar Halwa", "Cake Halwa", "Suji Halwa", "Shahi Tukray", "Gulab Jamun", "Fresh Salad", "Raita", "Green Chutney", "Special Chutney"], "gallery/wedding-feast-biryani-kebabs.jpg"],
        ];

        $sec = [];

        foreach ($sections as $i => [$en, $ur]) {
            $sec[$en] = MenuSection::where('name->en', $en)->first()
                ?? MenuSection::create([
                    'name' => ['en' => $en, 'ur' => $ur],
                    'sort_order' => $i,
                ]);
        }

        $dish = [];

        foreach ($dishes as [$secName, $names]) {
            foreach ($names as $i => $name) {
                $item = MenuDish::where('name->en', $name)->first();

                if (!$item) {
                    $item = MenuDish::create([
                        'section_id' => $sec[$secName]->id,
                        'name' => ['en' => $name],
                        'sort_order' => $i,
                    ]);
                }

                $updates = [];

                if (isset($singleSlots[$name])) {
                    $updates['single_slot'] = $singleSlots[$name];
                }

                if (empty($item->in_multiple) && !isset($singleSlots[$name])) {
                    $updates['in_multiple'] = true;
                } elseif ($item->in_multiple === null) {
                    $updates['in_multiple'] = true;
                }

                if ($updates) {
                    $item->update($updates);
                }

                $dish[$name] = $item;
            }
        }

        foreach ($packages as $i => [$name, $type, $desc, $items, $img]) {
            $package = MenuPackage::where('name->en', $name)->first();

            if (!$package) {
                $package = MenuPackage::create([
                    'name' => ['en' => $name],
                    'package_type' => $type,
                    'description' => ['en' => $desc],
                    'sort_order' => $i,
                    'image' => Storage::disk('public')->exists($img) ? $img : null,
                ]);

                $package->dishes()->sync(
                    array_map(fn ($n) => $dish[$n]->id, array_unique($items))
                );
            }
        }

        if (!Setting::find('menu_hero_image') &&
            Storage::disk('public')->exists('gallery/wedding-feast-biryani-kebabs.jpg')) {
            Setting::create([
                'key' => 'menu_hero_image',
                'value' => 'gallery/wedding-feast-biryani-kebabs.jpg',
            ]);
        }
    }
}
