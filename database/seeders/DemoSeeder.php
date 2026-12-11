<?php
namespace Database\Seeders;

use App\Models\{Category, FoodItem, Offering, Setting};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

/** DEMO data. Sample items and prices: edit or delete everything from the admin panel. No reviews are created. */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $cats = [["biryani","Biryani","\u{628}\u{631}\u{6CC}\u{627}\u{646}\u{6CC}"],["bbq","BBQ","\u{628}\u{627}\u{631} \u{628}\u{6CC} \u{6A9}\u{6CC}\u{648}"],["desi","Desi Food","\u{62F}\u{6CC}\u{633}\u{6CC} \u{6A9}\u{6BE}\u{627}\u{646}\u{6D2}"],["chinese","Chinese","\u{686}\u{627}\u{626}\u{646}\u{6CC}\u{632}"],["desserts","Desserts","\u{645}\u{6CC}\u{679}\u{6BE}\u{627}"],["drinks","Drinks","\u{645}\u{634}\u{631}\u{648}\u{628}\u{627}\u{62A}"]];
        $dishes = [["biryani","chicken-biryani","Chicken Biryani","\u{686}\u{6A9}\u{646} \u{628}\u{631}\u{6CC}\u{627}\u{646}\u{6CC}","Fragrant basmati rice layered with spiced chicken and slow cooked on dum.",true,[["per kg",2000,1,0.5],["per plate",450,1,1]]],["biryani","mutton-biryani","Mutton Biryani","\u{645}\u{679}\u{646} \u{628}\u{631}\u{6CC}\u{627}\u{646}\u{6CC}","Tender mutton and aromatic rice, a royal centrepiece for any dawat.",true,[["per kg",3200,1,0.5],["per plate",700,1,1]]],["desi","chicken-karahi","Chicken Karahi","\u{686}\u{6A9}\u{646} \u{6A9}\u{691}\u{627}\u{6C1}\u{6CC}","Chicken cooked in a wok with tomatoes, ginger and green chillies.",true,[["per kg",2400,1,0.5]]],["desi","mutton-karahi","Mutton Karahi","\u{645}\u{679}\u{646} \u{6A9}\u{691}\u{627}\u{6C1}\u{6CC}","Rich, slow cooked mutton karahi finished with fresh coriander.",false,[["per kg",4200,1,0.5]]],["desi","chicken-handi","Chicken Handi","\u{686}\u{6A9}\u{646} \u{6C1}\u{627}\u{646}\u{688}\u{6CC}","Creamy, mildly spiced chicken handi served in a traditional pot.",false,[["per handi",3500,1,1]]],["bbq","bbq-platter","BBQ Platter","\u{628}\u{627}\u{631} \u{628}\u{6CC} \u{6A9}\u{6CC}\u{648} \u{67E}\u{644}\u{6CC}\u{679}\u{631}","A mixed platter of tikka, kebabs and malai boti with chutney and naan.",true,[["per tray",4500,1,1]]],["bbq","chicken-tikka","Chicken Tikka","\u{686}\u{6A9}\u{646} \u{62A}\u{6A9}\u{6C1}","Marinated chicken pieces grilled over charcoal.",true,[["per piece",180,4,1]]],["bbq","seekh-kabab","Seekh Kabab","\u{633}\u{6CC}\u{62E} \u{6A9}\u{628}\u{627}\u{628}","Juicy minced meat kebabs with herbs and spices.",false,[["per dozen",1500,1,1]]],["chinese","chicken-chowmein","Chicken Chowmein","\u{686}\u{6A9}\u{646} \u{686}\u{627}\u{624} \u{645}\u{6CC}\u{646}","Stir fried noodles with chicken and fresh vegetables.",false,[["per plate",600,1,1],["per tray",3500,1,1]]],["desserts","gulab-jamun","Gulab Jamun","\u{6AF}\u{644}\u{627}\u{628} \u{62C}\u{627}\u{645}\u{646}","Soft milk dumplings soaked in warm rose scented syrup.",true,[["per dozen",800,1,1]]],["drinks","rose-sharbat","Rose Sharbat","\u{6AF}\u{644}\u{627}\u{628} \u{634}\u{631}\u{628}\u{62A}","Chilled rose sharbat, refreshing for weddings and summer events.",false,[["per litre",500,2,1]]]];
        $services = [["wedding-catering","Wedding Catering","Complete menus for baraat, walima and mehndi, planned around your guest count."],["corporate-events","Corporate Events","Lunch boxes, buffets and refreshments for meetings, launches and office events."],["birthday-parties","Birthday Parties","Party food and desserts for birthdays and celebrations of any size."],["family-gatherings","Family Gatherings","Home style dishes for dawats and get togethers."],["bulk-orders","Bulk Food Orders","Large quantity orders by the kg, tray or handi, packed and delivered."]];
        $packages = [["family-dawat","Family Dawat",20,["Chicken Biryani","Chicken Karahi","Naan","Raita and Salad","Gulab Jamun"]],["bbq-night","BBQ Night",30,["BBQ Platter","Chicken Tikka","Seekh Kabab","Naan","Chutney and Salad","Cold Drinks"]],["wedding-feast","Wedding Feast",100,["Mutton Biryani","Chicken Karahi","Chicken Handi","Naan","Kheer and Gulab Jamun","Rose Sharbat"]]];
        $c = [];
        foreach ($cats as $i => [$slug, $en, $ur]) {
            $c[$slug] = Category::firstOrCreate(['slug' => $slug], ['name' => ['en' => $en, 'ur' => $ur], 'sort_order' => $i]);
        }
        foreach ($dishes as $i => [$cat, $slug, $en, $ur, $desc, $feat, $opts]) {
            $img = 'food/' . $slug . '.svg';
            Storage::disk('public')->put($img, file_get_contents(database_path('seeders/assets/' . $slug . '.svg')));
            $f = FoodItem::firstOrCreate(['slug' => $slug], ['category_id' => $c[$cat]->id, 'title' => ['en' => $en, 'ur' => $ur],
                'short_description' => ['en' => $desc], 'description' => ['en' => $desc], 'main_image' => $img,
                'status' => 'published', 'is_featured' => $feat, 'sort_order' => $i]);
            if ($f->wasRecentlyCreated) {
                foreach ($opts as [$label, $price, $min, $step]) {
                    $f->priceOptions()->create(['unit_label' => $label, 'unit_price' => $price, 'min_qty' => $min, 'qty_step' => $step, 'is_available' => true]);
                }
            }
        }
        foreach ($services as $i => [$slug, $title, $desc]) {
            Offering::firstOrCreate(['slug' => $slug], ['type' => 'service', 'title' => ['en' => $title], 'description' => ['en' => $desc], 'sort_order' => $i]);
        }
        foreach ($packages as $i => [$slug, $title, $serves, $inc]) {
            Offering::firstOrCreate(['slug' => $slug], ['type' => 'package', 'title' => ['en' => $title], 'serves' => $serves, 'included' => $inc,
                'description' => ['en' => 'Sample package. Final menu and price are confirmed in your quotation.'], 'sort_order' => $i]);
        }
        foreach (['business_name' => 'Ali Brother Foods', 'phone' => '+923135020472', 'whatsapp_number' => '+923135020472', 'quotation_valid_days' => '7',
            'about_text' => 'Ali Brother Foods prepares fresh food and catering for weddings, family gatherings, corporate events and bulk orders. Tell us your date and guest count and we will send you a quotation.'] as $k => $v) {
            Setting::firstOrCreate(['key' => $k], ['value' => $v]);
        }
    }
}