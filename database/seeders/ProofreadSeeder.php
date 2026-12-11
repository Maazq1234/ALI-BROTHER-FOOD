<?php
namespace Database\Seeders;

use App\Models\{FoodItem, Offering, Setting};
use Illuminate\Database\Seeder;

/** Spelling, grammar and accuracy fixes for stored website text. Safe to run more than once. */
class ProofreadSeeder extends Seeder
{
    public function run(): void
    {
        $map = [
            'Complete menus for baraat, walima and mehndi, planned around your guest count.' => 'Complete menus for Barat, Walima and Mehndi events, planned around your guest count.',
            'Home style dishes for dawats and get togethers.' => 'Home-style dishes for dawats and get-togethers.',
            'Large quantity orders by the kg, tray or handi, packed and delivered.' => 'Large-quantity orders by the kg, tray or handi, packed and delivered.',
            'Tell us your date and guest count and we will send you a quotation.' => 'Tell us your date and guest count, and we will send you a quotation.',
            'customised' => 'customized', 'Customised' => 'Customized', 'slow cooked' => 'slow-cooked', 'Slow cooked' => 'Slow-cooked',
        ];
        $fix = fn ($v) => is_string($v) ? strtr($v, $map) : $v;
        $models = [Offering::class, FoodItem::class];
        foreach (['App\\Models\\MenuPackage', 'App\\Models\\MenuDish'] as $c) { if (class_exists($c)) $models[] = $c; }
        foreach ($models as $m) {
            foreach ($m::all() as $row) {
                foreach (['title', 'name', 'short_description', 'description'] as $f) {
                    $a = $row->$f ?? null;
                    if (is_array($a)) $row->$f = array_map($fix, $a);
                }
                if ($row->isDirty()) $row->save();
            }
        }
        if ($v = Setting::get('about_text')) Setting::updateOrCreate(['key' => 'about_text'], ['value' => $fix($v)]);
        if (class_exists('App\\Models\\Faq')) {
            foreach (\App\Models\Faq::all() as $f) {
                $a = $f->answer; $q = $f->question['en'] ?? '';
                if ($q === 'How do I get a price?') $a['en'] = 'Send a quote request with your menu, event date and number of guests. We review it and send a quotation with the per-head rate and total.';
                if ($q === 'Is there a minimum quantity?') $a['en'] = 'Minimum quantities depend on the dish and the size of your event. We confirm them in your quotation.';
                $f->answer = array_map($fix, $a); $f->save();
            }
        }
    }
}