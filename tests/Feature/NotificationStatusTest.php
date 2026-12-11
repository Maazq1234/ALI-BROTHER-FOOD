<?php

namespace Tests\Feature;

use App\Models\NotificationLog;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationStatusTest extends TestCase
{
    use RefreshDatabase;

    public function test_every_status_the_app_uses_can_be_saved(): void
    {
        foreach (['queued', 'sent', 'failed', 'logged_only', 'link_prepared'] as $s) {
            $n = NotificationLog::create(['type' => 'booking_quotation', 'recipient' => '+923001234567', 'status' => $s, 'channel' => 'whatsapp']);
            $this->assertSame($s, $n->fresh()->status);
        }
    }

    public function test_the_database_constraint_is_still_on(): void
    {
        $this->expectException(QueryException::class);
        NotificationLog::create(['type' => 'x', 'recipient' => 'y', 'status' => 'delivered']);   // not a legitimate status
    }
}
