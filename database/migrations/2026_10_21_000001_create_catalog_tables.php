<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $t) {
            $t->string('key')->primary();
            $t->text('value')->nullable(); // secrets must be encrypted by the app layer
            $t->timestamps();
        });
        Schema::create('categories', function (Blueprint $t) {
            $t->id();
            $t->string('slug')->unique();
            $t->json('name'); // {"en":"Biryani","ur":"بریانی"}
            $t->unsignedInteger('sort_order')->default(0);
            $t->boolean('is_published')->default(true);
            $t->timestamps();
        });
        Schema::create('food_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->restrictOnDelete();
            $t->string('slug')->unique();
            $t->json('title');
            $t->json('short_description')->nullable();
            $t->json('description')->nullable();
            $t->json('ingredients')->nullable(); // optional
            $t->json('allergens')->nullable();   // optional
            $t->string('main_image')->nullable();
            $t->enum('status', ['draft', 'published', 'archived'])->default('draft');
            $t->boolean('is_available')->default(true);
            $t->boolean('is_featured')->default(false);
            $t->boolean('quote_only')->default(false);
            $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
            $t->softDeletes();
            $t->index(['status', 'is_available']);
        });
        Schema::create('price_options', function (Blueprint $t) {
            $t->id();
            $t->foreignId('food_item_id')->constrained()->cascadeOnDelete();
            $t->string('unit_label'); // free text: "per kg", "per handi"...
            $t->decimal('unit_price', 12, 2);
            $t->decimal('min_qty', 10, 2)->default(1);
            $t->decimal('qty_step', 10, 2)->default(1);
            $t->decimal('max_qty', 10, 2)->nullable();
            $t->boolean('is_available')->default(true);
            $t->timestamps();
        });
        Schema::create('addons', function (Blueprint $t) {
            $t->id();
            $t->json('title');
            $t->decimal('price', 12, 2);
            $t->enum('method', ['fixed', 'per_unit'])->default('fixed');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('extra_charges', function (Blueprint $t) {
            $t->id();
            $t->json('title');
            $t->decimal('amount', 12, 2);
            $t->enum('method', ['fixed', 'percent'])->default('fixed');
            $t->boolean('is_active')->default(true);
            $t->timestamps();
        });
        Schema::create('quotations', function (Blueprint $t) {
            $t->id();
            $t->string('reference')->unique();
            $t->unsignedInteger('version')->default(1);
            $t->json('snapshot'); // immutable output of PricingService::calculate()
            $t->decimal('total', 12, 2);
            $t->date('valid_until')->nullable();
            $t->string('status')->default('draft');
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['quotations','extra_charges','addons','price_options','food_items','categories','settings'] as $x) Schema::dropIfExists($x);
    }
};
