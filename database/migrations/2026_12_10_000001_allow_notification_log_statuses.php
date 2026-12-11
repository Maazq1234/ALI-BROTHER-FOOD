<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * notification_logs.status was created with CHECK (status IN ('queued','sent','failed')), but the app also records
 *   link_prepared : a WhatsApp click-to-chat link was opened by the admin (NOT a delivery)
 *   logged_only   : mail driver is "log", nothing was delivered
 * SQLite cannot alter a CHECK constraint, so the table is rebuilt WITH a CHECK that lists all five values.
 * Every existing row is copied across unchanged. Constraints stay on; nothing is deleted.
 */
return new class extends Migration
{
    private const STATUSES = "'queued', 'sent', 'failed', 'logged_only', 'link_prepared'";

    public function up(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('notification_logs', fn (Blueprint $t) => $t->string('status', 20)->default('queued')->change());
            return;
        }
        $wanted = ['id', 'type', 'recipient', 'status', 'error', 'created_at', 'updated_at', 'booking_id', 'channel', 'subject'];
        $have = Schema::getColumnListing('notification_logs');
        $copy = implode(', ', array_map(fn ($c) => '"' . $c . '"', array_values(array_intersect($wanted, $have))));

        DB::transaction(function () use ($copy) {
            DB::unprepared('DROP TABLE IF EXISTS "notification_logs_new"');
            DB::unprepared('CREATE TABLE "notification_logs_new" ('
                . '"id" integer primary key autoincrement not null, "type" varchar not null, "recipient" varchar not null, '
                . '"status" varchar check ("status" in (' . self::STATUSES . ')) not null default \'queued\', "error" text, '
                . '"created_at" datetime, "updated_at" datetime, "booking_id" integer, "channel" varchar not null default \'email\', "subject" varchar)');
            DB::unprepared("INSERT INTO \"notification_logs_new\" ($copy) SELECT $copy FROM \"notification_logs\"");
            DB::unprepared('DROP TABLE "notification_logs"');
            DB::unprepared('ALTER TABLE "notification_logs_new" RENAME TO "notification_logs"');
            DB::unprepared('CREATE INDEX IF NOT EXISTS "notification_logs_booking_id_index" ON "notification_logs" ("booking_id")');
        });
    }

    public function down(): void
    {
        // Intentionally empty: narrowing the constraint again would make saved link_prepared / logged_only rows invalid.
    }
};
