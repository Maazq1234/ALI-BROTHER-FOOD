<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('offerings', function (Blueprint $t) {   // services and packages share one table
            $t->id();
            $t->enum('type', ['service', 'package'])->index();
            $t->string('slug')->unique();
            $t->json('title'); $t->json('description')->nullable(); $t->json('included')->nullable();
            $t->string('image')->nullable();
            $t->decimal('price', 12, 2)->nullable();             // null => quotation only
            $t->string('price_note', 60)->nullable();            // e.g. "starting from", "per person"
            $t->unsignedInteger('serves')->nullable();
            $t->boolean('is_published')->default(true); $t->unsignedInteger('sort_order')->default(0);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('offerings'); }
};
