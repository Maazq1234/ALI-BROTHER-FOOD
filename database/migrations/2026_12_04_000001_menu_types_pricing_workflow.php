<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Adds Single/Multiple menu support, booking menu type + cancellation reason,
 * quotation admin notes and notification tracking columns.
 * Only ADDS columns and flags existing rows. No table is created twice, no data is deleted.
 * No price is ever written here: prices are entered by the admin in the panel.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('menu_dishes', function (Blueprint $t) {
            if (!Schema::hasColumn('menu_dishes', 'single_slot')) $t->string('single_slot', 20)->nullable();
            if (!Schema::hasColumn('menu_dishes', 'in_multiple')) $t->boolean('in_multiple')->default(true);
            if (!Schema::hasColumn('menu_dishes', 'image')) $t->string('image')->nullable();
        });
        Schema::table('bookings', function (Blueprint $t) {
            if (!Schema::hasColumn('bookings', 'menu_type')) $t->string('menu_type', 20)->nullable();
            if (!Schema::hasColumn('bookings', 'cancellation_reason')) $t->text('cancellation_reason')->nullable();
        });
        Schema::table('quotations', function (Blueprint $t) {
            if (!Schema::hasColumn('quotations', 'admin_notes')) $t->text('admin_notes')->nullable();
        });
        Schema::table('notification_logs', function (Blueprint $t) {
            if (!Schema::hasColumn('notification_logs', 'booking_id')) $t->unsignedBigInteger('booking_id')->nullable()->index();
            if (!Schema::hasColumn('notification_logs', 'channel')) $t->string('channel', 20)->default('email');
            if (!Schema::hasColumn('notification_logs', 'subject')) $t->string('subject')->nullable();
        });

        // Flag EXISTING dishes for the Single Dish Menu. Only the examples named by the owner
        // (and every dish in the existing Drinks section) are flagged; admin can change any of it.
        $sections = DB::table('menu_sections')->get()->mapWithKeys(fn ($s) => [$s->id => (json_decode($s->name, true)['en'] ?? '')]);
        $byName = ['Chicken Pulao' => 'rice', 'Chicken Biryani' => 'rice', 'Vegetable Rice' => 'rice',
            'Chicken Qorma' => 'qorma', 'Beef Qorma' => 'qorma', 'Kheer' => 'sweet', 'Zarda' => 'sweet', 'Custard' => 'sweet', 'Simple Naan' => 'bread'];
        foreach (DB::table('menu_dishes')->whereNull('single_slot')->get() as $d) {
            $name = json_decode($d->name, true)['en'] ?? '';
            $slot = $byName[$name] ?? (($sections[$d->section_id] ?? '') === 'Drinks' ? 'drink' : null);
            if ($slot) DB::table('menu_dishes')->where('id', $d->id)->update(['single_slot' => $slot]);
        }

        // Official business WhatsApp number confirmed by the owner.
        DB::table('settings')->updateOrInsert(['key' => 'whatsapp_number'], ['value' => '+923135020472', 'updated_at' => now()]);
    }

    public function down(): void
    {
        Schema::table('notification_logs', fn (Blueprint $t) => $t->dropColumn(['booking_id', 'channel', 'subject']));
        Schema::table('quotations', fn (Blueprint $t) => $t->dropColumn('admin_notes'));
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn(['menu_type', 'cancellation_reason']));
        Schema::table('menu_dishes', fn (Blueprint $t) => $t->dropColumn(['single_slot', 'in_multiple', 'image']));
    }
};
