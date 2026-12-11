<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Adds quotation money columns (charges, discount, advance, balance) and the customer-acceptance timestamp. Adds only; deletes nothing. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quotations', function (Blueprint $t) {
            foreach (['subtotal', 'charges_total', 'discount', 'advance_amount', 'balance'] as $c) {
                if (!Schema::hasColumn('quotations', $c)) $t->decimal($c, 12, 2)->nullable();
            }
        });
        Schema::table('bookings', function (Blueprint $t) {
            if (!Schema::hasColumn('bookings', 'accepted_at')) $t->timestamp('accepted_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('bookings', fn (Blueprint $t) => $t->dropColumn('accepted_at'));
        Schema::table('quotations', fn (Blueprint $t) => $t->dropColumn(['subtotal', 'charges_total', 'discount', 'advance_amount', 'balance']));
    }
};
