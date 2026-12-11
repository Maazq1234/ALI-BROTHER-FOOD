<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menu_sections', function (Blueprint $t) {
            $t->id(); $t->json('name'); $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('menu_dishes', function (Blueprint $t) {
            $t->id(); $t->foreignId('section_id')->constrained('menu_sections')->restrictOnDelete();
            $t->json('name'); $t->json('description')->nullable(); $t->json('ingredients')->nullable();
            $t->decimal('rate', 12, 2)->nullable();            // admin only, never shown publicly
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('menu_packages', function (Blueprint $t) {
            $t->id(); $t->json('name'); $t->json('description')->nullable(); $t->string('package_type', 20)->default('custom');
            $t->string('image')->nullable(); $t->decimal('per_head_rate', 12, 2)->nullable();   // admin only
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('menu_package_dish', function (Blueprint $t) {
            $t->id();
            $t->foreignId('package_id')->constrained('menu_packages')->cascadeOnDelete();
            $t->foreignId('dish_id')->constrained('menu_dishes')->cascadeOnDelete();
            $t->unique(['package_id', 'dish_id']);
        });
        Schema::create('booking_menu_dishes', function (Blueprint $t) {
            $t->id(); $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->foreignId('menu_dish_id')->nullable()->constrained('menu_dishes')->nullOnDelete();
            $t->string('dish_name'); $t->string('section_name');          // saved names: history survives menu edits
            $t->timestamps();
        });
        Schema::table('bookings', function (Blueprint $t) {
            $t->foreignId('menu_package_id')->nullable()->constrained('menu_packages')->nullOnDelete();
            $t->string('package_name')->nullable();
            $t->string('booking_type', 10)->default('priced');
        });
        Schema::table('quotations', function (Blueprint $t) {
            $t->decimal('per_head_rate', 12, 2)->nullable(); $t->unsignedInteger('guest_quantity')->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('quotations', fn (Blueprint $t) => $t->dropColumn(['per_head_rate', 'guest_quantity']));
        Schema::table('bookings', function (Blueprint $t) { $t->dropConstrainedForeignId('menu_package_id'); $t->dropColumn(['package_name', 'booking_type']); });
        foreach (['booking_menu_dishes', 'menu_package_dish', 'menu_packages', 'menu_dishes', 'menu_sections'] as $x) Schema::dropIfExists($x);
    }
};