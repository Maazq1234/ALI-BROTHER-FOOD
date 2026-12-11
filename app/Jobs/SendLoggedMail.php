<?php
namespace App\Jobs;

use App\Mail\GenericMail;
use App\Models\NotificationLog;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;
use Throwable;

class SendLoggedMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;
    public int $tries = 3;
    public function __construct(public int $logId, public string $to, public string $subject, public array $lines) {}

    public function handle(): void
    {
        Mail::to($this->to)->send(new GenericMail($this->subject, $this->lines));   // throws on SMTP failure
        // With the "log" or "array" mailer nothing is delivered, so never record that as "sent".
        $status = in_array(config('mail.default'), ['log', 'array'], true) ? 'logged_only' : 'sent';
        NotificationLog::whereKey($this->logId)->update(['status' => $status]);
    }
    public function failed(Throwable $e): void
    {
        NotificationLog::whereKey($this->logId)->update(['status' => 'failed', 'error' => substr($e->getMessage(), 0, 500)]);
    }

    public static function notify(string $type, ?string $to, string $subject, array $lines, ?int $bookingId = null): void
    {
        if (!$to) return;
        $log = NotificationLog::create(['type' => $type, 'recipient' => $to, 'booking_id' => $bookingId, 'channel' => 'email', 'subject' => $subject]);   // 'queued' until the send really succeeds
        static::dispatch($log->id, $to, $subject, $lines);
    }
}
