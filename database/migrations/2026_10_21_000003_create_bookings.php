<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $t) {
            $t->id();
            $t->string('reference', 20)->unique();
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('name'); $t->string('phone', 20); $t->string('email')->nullable();
            $t->string('event_type', 60); $t->date('event_date')->index(); $t->time('event_time')->nullable();
            $t->string('location'); $t->unsignedInteger('guests')->nullable();
            $t->text('notes')->nullable();
            $t->json('snapshot');                       // saved PricingService output at request time
            $t->decimal('estimated_total', 12, 2);
            $t->string('status', 30)->default('new_request')->index();
            $t->string('idempotency_key', 64)->nullable()->unique(); // blocks double-submit
            $t->timestamps();
        });
        Schema::create('booking_status_history', function (Blueprint $t) {
            $t->id();
            $t->foreignId('booking_id')->constrained()->cascadeOnDelete();
            $t->string('from_status', 30)->nullable(); $t->string('to_status', 30);
            $t->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $t->string('note')->nullable();
            $t->timestamps();
        });
        Schema::create('blocked_dates', function (Blueprint $t) {
            $t->id(); $t->date('date')->unique(); $t->string('reason')->nullable(); $t->timestamps();
        });
        Schema::table('quotations', function (Blueprint $t) {
            $t->foreignId('booking_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });
    }
    public function down(): void
    {
        Schema::table('quotations', fn (Blueprint $t) => $t->dropConstrainedForeignId('booking_id'));
        foreach (['blocked_dates', 'booking_status_history', 'bookings'] as $x) Schema::dropIfExists($x);
    }
};
