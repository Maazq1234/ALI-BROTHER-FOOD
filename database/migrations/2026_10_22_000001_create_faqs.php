<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faqs', function (Blueprint $t) {
            $t->id(); $t->json('question'); $t->json('answer');
            $t->unsignedInteger('sort_order')->default(0); $t->boolean('is_published')->default(true); $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('faqs'); }
};