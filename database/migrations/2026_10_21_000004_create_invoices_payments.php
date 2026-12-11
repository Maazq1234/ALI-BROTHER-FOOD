<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $t) {
            $t->id();
            $t->string('number', 24)->unique();
            $t->foreignId('booking_id')->constrained()->restrictOnDelete();
            $t->foreignId('quotation_id')->nullable()->constrained()->nullOnDelete();
            $t->json('snapshot');                       // frozen copy of the quotation breakdown
            $t->decimal('total', 12, 2);
            $t->date('due_date')->nullable();
            $t->timestamps();
        });
        Schema::create('payments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('invoice_id')->constrained()->restrictOnDelete();
            $t->decimal('amount', 12, 2);
            $t->char('currency', 3)->default('PKR');
            $t->string('method', 30);                   // cash|bank_transfer|easypaisa|jazzcash|gateway...
            $t->string('reference')->nullable();
            $t->enum('status', ['pending', 'successful', 'failed', 'refunded'])->default('pending')->index();
            $t->string('source', 20)->default('manual'); // manual|webhook
            $t->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->unique(['method', 'reference']);         // same bank/gateway reference cannot be booked twice
        });
        Schema::create('payment_events', function (Blueprint $t) {
            $t->id();
            $t->string('provider', 30); $t->string('event_id', 120);
            $t->json('payload'); $t->string('outcome', 40)->nullable();
            $t->timestamps();
            $t->unique(['provider', 'event_id']);        // idempotency: a replayed webhook is ignored
        });
        Schema::create('notification_logs', function (Blueprint $t) {
            $t->id();
            $t->string('type', 40); $t->string('recipient');
            $t->enum('status', ['queued', 'sent', 'failed'])->default('queued');
            $t->text('error')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void
    {
        foreach (['notification_logs', 'payment_events', 'payments', 'invoices'] as $x) Schema::dropIfExists($x);
    }
};
