<?php
namespace Database\Seeders;

use App\Models\{MenuDish, MenuPackage, MenuSection, Setting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** Menu content from the menu documentation. Everything is editable in the admin panel. No rates are set. */
class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [["Drinks","\u{645}\u{634}\u{631}\u{648}\u{628}\u{627}\u{62A}"],["Soup","\u{633}\u{648}\u{67E}"],["Rice & Pulao","\u{686}\u{627}\u{648}\u{644} \u{627}\u{648}\u{631} \u{67E}\u{644}\u{627}\u{624}"],["Chicken & Meat","\u{686}\u{6A9}\u{646} \u{627}\u{648}\u{631} \u{6AF}\u{648}\u{634}\u{62A}"],["BBQ & Dry Items","\u{628}\u{6CC} \u{628}\u{6CC} \u{6A9}\u{6CC}\u{648} \u{627}\u{648}\u{631} \u{688}\u{631}\u{627}\u{626}\u{6CC} \u{622}\u{626}\u{679}\u{645}\u{632}"],["Bread","\u{646}\u{627}\u{646} \u{627}\u{648}\u{631} \u{631}\u{648}\u{679}\u{6CC}"],["Desserts","\u{645}\u{6CC}\u{679}\u{6BE}\u{627}"],["Salad & Extras","\u{633}\u{644}\u{627}\u{62F} \u{627}\u{648}\u{631} \u{627}\u{6CC}\u{6A9}\u{633}\u{679}\u{631}\u{627}"]];
        $dishes = [["Drinks",["Pepsi","Coca-Cola","7UP","Sprite","Fresh Lime","Mineral Water"]],["Soup",["Chicken Corn Soup","Hot & Sour Soup","Chicken Vegetable Soup","Thai Soup"]],["Rice & Pulao",["Chicken Pulao","Chicken Biryani","Beef Pulao","Mutton Pulao","Vegetable Rice"]],["Chicken & Meat",["Chicken Qorma","Beef Qorma","Mutton Qorma","White Karahi","Chicken Karahi","Chicken Handi","Mutton Karahi"]],["BBQ & Dry Items",["Chicken Pakora","Chicken Broast","Chicken Tikka","Chicken Kabab","Chicken Tempura","Malai Boti","Seekh Kabab","Chicken Roast"]],["Bread",["Fresh Naan","Simple Naan","Roghni Naan","Garlic Naan","Tandoori Roti"]],["Desserts",["Zarda","Kheer","Custard","Gajar Halwa","Cake Halwa","Suji Halwa","Shahi Tukray","Gulab Jamun"]],["Salad & Extras",["Fresh Salad","Raita","Green Chutney","Special Chutney"]]];
        $packages = [["Single Dish Wedding Menu","single","A complete and delicious wedding dining experience with carefully selected food items.",["Pepsi","Coca-Cola","7UP","Sprite","Fresh Lime","Mineral Water","Chicken Corn Soup","Hot & Sour Soup","Chicken Vegetable Soup","Thai Soup","Chicken Pulao","Chicken Biryani","Beef Pulao","Mutton Pulao","Chicken Qorma","Beef Qorma","Mutton Qorma","White Karahi","Chicken Pakora","Chicken Broast","Chicken Tikka","Chicken Kabab","Chicken Tempura","Fresh Naan","Roghni Naan","Zarda","Kheer","Custard","Gajar Halwa","Cake Halwa","Suji Halwa","Shahi Tukray","Gulab Jamun"],"gallery/wedding-buffet-gold.jpg"],["Multiple Dishes Wedding Menu","multiple","A premium wedding catering experience with a wider variety of dishes and food selections.",["Pepsi","Coca-Cola","7UP","Sprite","Fresh Lime","Mineral Water","Chicken Corn Soup","Hot & Sour Soup","Chicken Vegetable Soup","Thai Soup","Chicken Pulao","Chicken Biryani","Beef Pulao","Mutton Pulao","Vegetable Rice","Chicken Qorma","Chicken Karahi","Chicken Handi","White Karahi","Beef Qorma","Mutton Qorma","Mutton Karahi","Chicken Tikka","Malai Boti","Seekh Kabab","Chicken Roast","Chicken Broast","Chicken Pakora","Chicken Tempura","Simple Naan","Roghni Naan","Garlic Naan","Tandoori Roti","Zarda","Kheer","Custard","Gajar Halwa","Cake Halwa","Suji Halwa","Shahi Tukray","Gulab Jamun","Fresh Salad","Raita","Green Chutney","Special Chutney"],"gallery/wedding-feast-biryani-kebabs.jpg"]];
        $sec = [];
        foreach ($sections as $i => [$en, $ur]) {
            $sec[$en] = MenuSection::where('name->en', $en)->first() ?? MenuSection::create(['name' => ['en' => $en, 'ur' => $ur], 'sort_order' => $i]);
        }
        $dish = [];
        foreach ($dishes as [$secName, $names]) {
            foreach ($names as $i => $n) {
                $dish[$n] = MenuDish::where('name->en', $n)->first() ?? MenuDish::create(['section_id' => $sec[$secName]->id, 'name' => ['en' => $n], 'sort_order' => $i]);
            }
        }
        foreach ($packages as $i => [$name, $type, $desc, $items, $img]) {
            $p = MenuPackage::where('name->en', $name)->first();
            if (!$p) {
                $p = MenuPackage::create(['name' => ['en' => $name], 'package_type' => $type, 'description' => ['en' => $desc], 'sort_order' => $i,
                    'image' => Storage::disk('public')->exists($img) ? $img : null]);
                $p->dishes()->sync(array_map(fn ($n) => $dish[$n]->id, array_unique($items)));
            }
        }
        if (!Setting::find('menu_hero_image') && Storage::disk('public')->exists('gallery/wedding-feast-biryani-kebabs.jpg')) {
            Setting::create(['key' => 'menu_hero_image', 'value' => 'gallery/wedding-feast-biryani-kebabs.jpg']);
        }
    }
}