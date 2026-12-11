<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * The old "Single Dish Wedding Menu" / "Multiple Dishes Wedding Menu" / "Single Dish Menu" package cards are replaced by the
 * latest Single Dish Menu and Multiple Dish Menu on /menu. They are only switched OFF (is_active = 0), never deleted, so every
 * existing booking that mentions them (menu_package_id / package_name) stays intact. No table structure changes.
 */
return new class extends Migration
{
    public function up(): void
    {
        $old = ['Single Dish Wedding Menu', 'Multiple Dishes Wedding Menu', 'Single Dish Menu', 'Multiple Dish Wedding Menu', 'Multiple Dish Menu'];
        foreach (DB::table('menu_packages')->whereIn('package_type', ['single', 'multiple'])->get() as $p) {
            $name = json_decode($p->name, true)['en'] ?? '';
            if (in_array($name, $old, true)) DB::table('menu_packages')->where('id', $p->id)->update(['is_active' => false]);
        }
    }

    public function down(): void
    {
        // Intentionally empty: we do not know which packages were active before.
    }
};
