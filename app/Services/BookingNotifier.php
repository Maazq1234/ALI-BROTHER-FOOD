<?php

namespace App\Services;

use App\Jobs\SendLoggedMail;
use App\Models\{Booking, NotificationLog, Quotation, Setting};
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

/**
 * Builds the customer messages for quotation / confirmation / cancellation.
 * Email goes through the existing queued, logged mail job. WhatsApp is only ever a prepared
 * click-to-chat link for the admin to send by hand: it is logged as "link_prepared", never "sent".
 */
class BookingNotifier
{
    public const TYPES = ['quotation', 'confirmed', 'cancelled'];

    private function details(Booking $b): array
    {
        $when = $b->event_date->format('d M Y') . ($b->event_time ? ' at ' . substr($b->event_time, 0, 5) : '');
        $out = ['Booking reference: ' . $b->reference, 'Name: ' . $b->name, 'Event date: ' . $when, 'Menu type: ' . $b->menuTypeLabel(),
            'Guests: ' . $b->guests];
        foreach ($b->menuByCategory() as $cat => $names) $out[] = $cat . ': ' . $names->join(', ');
        return $out;
    }

    private function waNumberText(): string
    {
        try { return '+' . Setting::whatsapp()->number(); } catch (\Throwable) { return ''; }
    }

    public function subject(Booking $b, string $type, ?Quotation $q = null): string
    {
        return match ($type) {
            'quotation' => 'Your Ali Brother Foods quotation ' . ($q->reference ?? $b->reference),
            'confirmed' => 'Your booking ' . $b->reference . ' is confirmed',
            default => 'Your booking ' . $b->reference . ' has been cancelled',
        };
    }

    /** Paragraph lines (email) for a message type. */
    public function lines(Booking $b, string $type, ?Quotation $q = null, ?string $pdfUrl = null): array
    {
        $d = $this->details($b);
        if ($type === 'quotation') {
            $rate = $q?->per_head_rate !== null ? MenuPricing::money($q->per_head_rate) : null;
            $lines = ['Dear ' . $b->name . ', your quotation from Ali Brother Foods is ready.', implode("\n", $d)];
            if ($q) {
                $m = ['Per-head rate: ' . ($rate ?? '-') . ' x ' . $b->guests . ' guests'];
                foreach (($q->snapshot['charges'] ?? []) as $c) $m[] = $c['title'] . ': ' . MenuPricing::money($c['amount']);
                if ($q->discount !== null && (float) $q->discount > 0) $m[] = 'Discount: -' . MenuPricing::money($q->discount);
                $m[] = 'Total quotation: ' . MenuPricing::money($q->total);
                if ($q->advance_amount !== null && (float) $q->advance_amount > 0) {
                    $m[] = 'Advance payment: ' . MenuPricing::money($q->advance_amount);
                    $m[] = 'Remaining balance: ' . MenuPricing::money($q->balance);
                }
                $lines[] = implode("\n", $m);
                if ($q->admin_notes) $lines[] = 'Note: ' . $q->admin_notes;
            }
            if ($q?->valid_until) $lines[] = 'Valid until: ' . $q->valid_until->format('d M Y');
            if ($pdfUrl) $lines[] = 'Download your quotation (PDF): ' . $pdfUrl;
            $wa = $this->waNumberText();
            $lines[] = 'To ACCEPT, reply with: ACCEPT ' . $b->reference . '. To DECLINE, reply with: DECLINE ' . $b->reference
                . ($wa ? '. You can reply to this email or message us on WhatsApp ' . $wa . '.' : '.')
                . ' Your booking is confirmed only after our team confirms it.';
            return $lines;
        }
        if ($type === 'confirmed') {
            return ['Your Ali Brother Foods booking has been confirmed successfully. Thank you for choosing us!', implode("\n", $d)];
        }
        $lines = ['We regret to inform you that your Ali Brother Foods booking has been cancelled. Please contact us if you need further assistance.',
            'Booking reference: ' . $b->reference];
        if ($b->cancellation_reason) $lines[] = 'Reason: ' . $b->cancellation_reason;
        return $lines;
    }

    /** Plain text (WhatsApp) for a message type. */
    public function text(Booking $b, string $type, ?Quotation $q = null, ?string $pdfUrl = null): string
    {
        return Str::limit(implode("\n\n", $this->lines($b, $type, $q, $pdfUrl)), 1500, '...');
    }

    public function pdfUrl(Quotation $q): string
    {
        return URL::temporarySignedRoute('quotation.pdf', now()->addDays(14), $q);
    }

    /** Queue the email (if the customer gave one). Returns true when an email was queued. */
    public function email(Booking $b, string $type, ?Quotation $q = null): bool
    {
        if (!$b->email) return false;
        $pdf = ($type === 'quotation' && $q) ? $this->pdfUrl($q) : null;
        SendLoggedMail::notify('booking_' . $type, $b->email, $this->subject($b, $type, $q), $this->lines($b, $type, $q, $pdf), $b->id);
        return true;
    }

    /** wa.me click-to-chat link to the CUSTOMER with the message pre-filled. Throws InvalidArgumentException on a bad phone. */
    public function whatsappUrl(Booking $b, string $type, ?Quotation $q = null): string
    {
        $pdf = ($type === 'quotation' && $q) ? $this->pdfUrl($q) : null;
        $number = WhatsAppService::normalize($b->phone);
        return 'https://wa.me/' . $number . '?text=' . rawurlencode($this->text($b, $type, $q, $pdf));
    }

    public function logWhatsApp(Booking $b, string $type): void
    {
        NotificationLog::create(['type' => 'booking_' . $type, 'recipient' => $b->phone, 'status' => 'link_prepared',
            'booking_id' => $b->id, 'channel' => 'whatsapp', 'subject' => $this->subject($b, $type)]);
    }
}
