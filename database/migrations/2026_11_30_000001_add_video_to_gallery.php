<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('gallery_items', function (Blueprint $t) {
            $t->string('type', 10)->default('image')->index();   // image | video
            $t->string('poster')->nullable();                     // video thumbnail
        });
    }
    public function down(): void
    {
        Schema::table('gallery_items', fn (Blueprint $t) => $t->dropColumn(['type', 'poster']));
    }
};