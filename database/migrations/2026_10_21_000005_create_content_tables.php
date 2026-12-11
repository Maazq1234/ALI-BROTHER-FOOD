<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $t) {
            $t->id(); $t->string('name', 120); $t->string('phone', 20)->nullable(); $t->string('email')->nullable();
            $t->text('message'); $t->boolean('handled')->default(false); $t->timestamps();
        });
        Schema::create('reviews', function (Blueprint $t) {
            $t->id(); $t->foreignId('booking_id')->nullable()->constrained()->nullOnDelete();
            $t->string('display_name', 80); $t->unsignedTinyInteger('rating'); $t->text('body');
            $t->enum('status', ['pending', 'approved', 'rejected'])->default('pending')->index(); $t->timestamps();
        });
        Schema::create('gallery_items', function (Blueprint $t) {
            $t->id(); $t->string('path'); $t->string('alt')->nullable(); $t->string('category', 60)->nullable();
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_published')->default(true); $t->timestamps();
        });
    }
    public function down(): void { foreach (['gallery_items', 'reviews', 'contact_inquiries'] as $x) Schema::dropIfExists($x); }
};
