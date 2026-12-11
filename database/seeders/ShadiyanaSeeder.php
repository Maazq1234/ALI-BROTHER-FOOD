<?php
namespace Database\Seeders;

use App\Models\{Category, Faq, FoodItem, GalleryItem, Offering};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** DEMO wedding menu data. Prices are samples: edit everything in the admin panel. */
class ShadiyanaSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [["starters","Starters","\u{627}\u{633}\u{679}\u{627}\u{631}\u{679}\u{631}\u{632}",10],["bread","Naan & Bread","\u{646}\u{627}\u{646} \u{627}\u{648}\u{631} \u{631}\u{648}\u{679}\u{6CC}",11],["salads","Salads & Raita","\u{633}\u{644}\u{627}\u{62F} \u{627}\u{648}\u{631} \u{631}\u{627}\u{626}\u{62A}\u{6C1}",12]];
        $dishes = [["desi","chicken-qorma","Chicken Qorma","\u{686}\u{6A9}\u{646} \u{642}\u{648}\u{631}\u{645}\u{6C1}","Classic chicken qorma in a rich, mildly spiced yoghurt and onion gravy.",false,[["per kg",2300,1,0.5]]],["desi","mutton-qorma","Mutton Qorma","\u{645}\u{679}\u{646} \u{642}\u{648}\u{631}\u{645}\u{6C1}","Slow cooked mutton qorma, a traditional wedding favourite.",false,[["per kg",4300,1,0.5]]],["desi","beef-nihari","Beef Nihari","\u{628}\u{6CC}\u{641} \u{646}\u{6C1}\u{627}\u{631}\u{6CC}","Slow cooked nihari with bone marrow flavour, served with ginger and green chillies.",false,[["per kg",2600,1,0.5]]],["desserts","zarda","Zarda","\u{632}\u{631}\u{62F}\u{6C1}","Sweet saffron rice with dry fruits, a classic at weddings and walima.",false,[["per kg",1000,1,0.5]]],["desserts","kheer","Kheer","\u{6A9}\u{6BE}\u{6CC}\u{631}","Creamy rice pudding with cardamom and nuts.",false,[["per kg",1200,1,0.5]]],["desserts","gajar-halwa","Gajar Halwa","\u{6AF}\u{627}\u{62C}\u{631} \u{6A9}\u{627} \u{62D}\u{644}\u{648}\u{6C1}","Slow cooked carrot halwa with milk, khoya and almonds.",false,[["per kg",1800,1,0.5]]],["bread","naan","Naan","\u{646}\u{627}\u{646}","Fresh tandoori naan.",false,[["per piece",40,20,10]]],["bread","roghni-naan","Roghni Naan","\u{631}\u{648}\u{63A}\u{646}\u{6CC} \u{646}\u{627}\u{646}","Soft naan topped with sesame seeds.",false,[["per piece",70,20,10]]],["salads","raita","Raita","\u{631}\u{627}\u{626}\u{62A}\u{6C1}","Chilled yoghurt raita with cucumber and mint.",false,[["per litre",600,2,1]]],["salads","fresh-salad","Fresh Salad","\u{62A}\u{627}\u{632}\u{6C1} \u{633}\u{644}\u{627}\u{62F}","Cucumber, tomato, onion and lemon.",false,[["per kg",500,2,1]]],["starters","chicken-samosa","Chicken Samosa","\u{686}\u{6A9}\u{646} \u{633}\u{645}\u{648}\u{633}\u{6D2}","Crisp samosas filled with spiced chicken.",false,[["per dozen",1200,1,1]]],["starters","fruit-chaat","Fruit Chaat","\u{641}\u{631}\u{648}\u{679} \u{686}\u{627}\u{679}","Seasonal fruit chaat with chaat masala.",false,[["per kg",900,2,1]]]];
        $packages = [["barat-package","Barat Package",100,["Chicken Biryani","Chicken Qorma","Naan","Raita and Salad","Zarda","Soft Drinks"]],["walima-package","Walima Package",100,["Mutton Biryani","Beef Nihari","Roghni Naan","Raita and Salad","Kheer","Rose Sharbat"]],["mehndi-package","Mehndi Package",50,["BBQ Platter","Chicken Karahi","Naan","Fresh Salad","Gajar Halwa","Chai"]]];
        $faqs = [["How early should I book?","As early as possible, especially in wedding season. Send a quote request with your date and we will confirm availability in your quotation."],["Is there a minimum quantity?","Each dish has its own minimum quantity and step, shown on its menu page. Larger events are priced in your quotation."],["Can the menu be customised?","Yes. Tell us your dishes and guest count in the request and we will prepare a quotation to match."],["How do I get a price?","Use the price estimate on any dish page or send a quote request. Your quotation has fixed prices and an expiry date."],["Is a quotation the same as a confirmed booking?","No. A request or a quotation is not a confirmed booking. Your booking is confirmed only after we confirm it with you."],["How can I contact you?","Use the WhatsApp button, the contact page or the quote request form."]];
        foreach ($cats as [$slug, $en, $ur, $sort]) {
            Category::firstOrCreate(['slug' => $slug], ['name' => ['en' => $en, 'ur' => $ur], 'sort_order' => $sort]);
        }
        foreach ($dishes as $i => [$cat, $slug, $en, $ur, $desc, $feat, $opts]) {
            $img = 'food/' . $slug . '.svg';
            Storage::disk('public')->put($img, file_get_contents(database_path('seeders/assets/' . $slug . '.svg')));
            $f = FoodItem::firstOrCreate(['slug' => $slug], ['category_id' => Category::where('slug', $cat)->value('id'), 'title' => ['en' => $en, 'ur' => $ur],
                'short_description' => ['en' => $desc], 'description' => ['en' => $desc], 'main_image' => $img, 'status' => 'published', 'is_featured' => $feat, 'sort_order' => 20 + $i]);
            if ($f->wasRecentlyCreated) {
                foreach ($opts as [$label, $price, $min, $step]) {
                    $f->priceOptions()->create(['unit_label' => $label, 'unit_price' => $price, 'min_qty' => $min, 'qty_step' => $step, 'is_available' => true]);
                }
            }
        }
        foreach ($packages as $i => [$slug, $title, $serves, $inc]) {
            Offering::firstOrCreate(['slug' => $slug], ['type' => 'package', 'title' => ['en' => $title], 'serves' => $serves, 'included' => $inc,
                'description' => ['en' => 'Sample menu. Dishes, quantities and per person price are customised and confirmed in your quotation.'], 'sort_order' => 10 + $i]);
        }
        if (Faq::count() === 0) {
            foreach ($faqs as $i => [$q, $a]) { Faq::create(['question' => ['en' => $q], 'answer' => ['en' => $a], 'sort_order' => $i]); }
        }
        foreach (['gallery/wedding-buffet-gold.jpg' => 'Buffet Setup', 'gallery/wedding-feast-biryani-kebabs.jpg' => 'Wedding Food',
                  'gallery/outdoor-catering-trays.jpg' => 'Outdoor Catering', 'gallery/chicken-biryani-serving.jpg' => 'Biryani'] as $p => $c) {
            GalleryItem::where('path', $p)->update(['category' => $c]);
        }
    }
}