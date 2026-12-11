<?php
namespace App\Services;

use App\Models\{AuditLog, Booking, BookingStatusHistory, BlockedDate, PriceOption, Quotation, Setting, ExtraCharge};
use App\Support\BookingReference;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class BookingService
{
    public function __construct(private PricingService $pricing) {}

    /** Builds trusted lines from DB rows; the client only supplies ids and quantities. */
    public function price(array $items): array
    {
        $lines = [];
        foreach ($items as $it) {
            $o = PriceOption::with('foodItem')->findOrFail($it['price_option_id']);
            if ($o->foodItem->status !== 'published' || $o->foodItem->quote_only) throw new RuntimeException('Item not orderable online.');
            $lines[] = ['qty' => (string) $it['qty'], 'option' => ['title' => $o->foodItem->title['en'], 'unit_label' => $o->unit_label,
                'unit_price' => $o->unit_price, 'min_qty' => $o->min_qty, 'qty_step' => $o->qty_step, 'max_qty' => $o->max_qty, 'is_available' => $o->is_available]];
        }
        $charges = ExtraCharge::where('is_active', true)->get()->map(fn ($c) => ['title' => $c->title['en'] ?? '', 'method' => $c->method, 'amount' => $c->amount])->all();
        return $this->pricing->calculate($lines, $charges);
    }

    public function create(array $d, ?string $key = null): Booking
    {
        if ($key && ($dup = Booking::where('idempotency_key', $key)->first())) return $dup; // double-submit safe
        $snap = $this->price($d['items']);
        return DB::transaction(function () use ($d, $snap, $key) {
            $this->assertDateOpen($d['event_date']);   // request stage: only blocked dates refused
            $b = BookingReference::retry(fn ($ref) => Booking::create(['reference' => $ref,
                'name' => $d['name'], 'phone' => $d['phone'], 'email' => $d['email'] ?? null, 'event_type' => $d['event_type'],
                'event_date' => $d['event_date'], 'event_time' => $d['event_time'] ?? null, 'location' => $d['location'],
                'guests' => $d['guests'] ?? null, 'notes' => $d['notes'] ?? null, 'snapshot' => $snap,
                'estimated_total' => $snap['total'], 'idempotency_key' => $key, 'user_id' => auth()->id()]));
            BookingStatusHistory::create(['booking_id' => $b->id, 'to_status' => 'new_request', 'note' => 'Submitted online']);
            return $b;
        });
    }

    public function assertDateOpen(string $date): void
    {
        if (BlockedDate::whereDate('date', $date)->exists()) throw new RuntimeException('That date is not available.');
    }

    public function changeStatus(Booking $b, string $to, ?string $note = null): void
    {
        abort_unless(in_array($to, Booking::STATUSES, true), 422);
        DB::transaction(function () use ($b, $to, $note) {
            $b = Booking::whereKey($b->id)->lockForUpdate()->first();
            if ($to === 'confirmed') {            // capacity check under lock to stop conflicting confirmations
                $this->assertDateOpen($b->event_date->toDateString());
                $max = (int) Setting::get('max_events_per_day', 0);
                $taken = Booking::where('event_date', $b->event_date)->whereIn('status', ['confirmed', 'in_preparation'])->where('id', '!=', $b->id)->lockForUpdate()->count();
                if ($max && $taken >= $max) throw new RuntimeException('Daily capacity reached for that date.');
            }
            BookingStatusHistory::create(['booking_id' => $b->id, 'from_status' => $b->status, 'to_status' => $to, 'user_id' => auth()->id(), 'note' => $note]);
            $b->update(['status' => $to]);
            AuditLog::record('booking.status', $b, ['to' => $to]);
        });
    }

    /** Re-prices from the live menu ONCE, then freezes it. Later menu changes never touch it. Re-issue = new version. */
    public function issueQuotation(Booking $b, int $validDays = 7): Quotation
    {
        return DB::transaction(function () use ($b, $validDays) {
            $v = ($b->quotations()->max('version') ?? 0) + 1;
            $q = Quotation::create(['booking_id' => $b->id, 'reference' => $b->reference . '-Q' . $v, 'version' => $v,
                'snapshot' => $b->snapshot, 'total' => $b->snapshot['total'], 'valid_until' => now()->addDays($validDays), 'status' => 'issued']);
            $this->changeStatus($b, 'quotation_sent', "Quotation v$v issued");
            return $q;
        });
    }
}
