<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\{BookingNotifier, BookingService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use RuntimeException;

/** Review / confirm / cancel / complete, plus the WhatsApp click-to-chat links. */
class BookingWorkflowController extends Controller
{
    public function review(Booking $booking, BookingService $svc)
    {
        if ($booking->status !== 'new_request') return back()->withErrors(['status' => 'Only a Pending request can be moved to Under Review.']);
        $svc->changeStatus($booking, 'under_review', 'Admin started reviewing the menu');
        return back()->with('ok', 'Booking is now Under Review.');
    }

    public function confirm(Request $r, Booking $booking, BookingService $svc, BookingNotifier $n)
    {
        $r->validate(['note' => 'nullable|string|max:255', 'customer_accepted' => 'accepted'], ['customer_accepted.accepted' => 'Tick the box to confirm that the customer has accepted the quotation.']);
        if ($booking->isClosed()) return back()->withErrors(['status' => 'This booking is already ' . $booking->statusLabel() . '.']);
        if ($booking->quotations()->doesntExist()) return back()->withErrors(['status' => 'Send a quotation before confirming this booking.']);
        try {
            DB::transaction(function () use ($booking, $svc, $r) {
                $svc->changeStatus($booking, 'confirmed', $r->input('note') ?: 'Confirmed by admin after the customer accepted the quotation');
                $booking->update(['accepted_at' => now()]);
            });
        } catch (RuntimeException $e) { return back()->withErrors(['status' => $e->getMessage()]); }
        $queued = $n->email($booking->fresh(), 'confirmed');
        return back()->with('ok', 'Booking confirmed. ' . ($queued ? 'A confirmation email has been queued.' : 'No customer email on file: use the WhatsApp button to message the customer.'));
    }

    public function cancel(Request $r, Booking $booking, BookingService $svc, BookingNotifier $n)
    {
        $d = $r->validate(['reason' => 'required|string|max:500']);
        if ($booking->isClosed()) return back()->withErrors(['status' => 'This booking is already ' . $booking->statusLabel() . '.']);
        DB::transaction(function () use ($booking, $svc, $d) {
            $svc->changeStatus($booking, 'cancelled', 'Cancelled: ' . $d['reason']);
            $booking->update(['cancellation_reason' => $d['reason']]);
        });
        $queued = $n->email($booking->fresh(), 'cancelled');
        return back()->with('ok', 'Booking cancelled. ' . ($queued ? 'A cancellation email has been queued.' : 'No customer email on file: use the WhatsApp button to message the customer.'));
    }

    public function complete(Booking $booking, BookingService $svc)
    {
        if (!in_array($booking->status, ['confirmed', 'in_preparation'], true)) return back()->withErrors(['status' => 'Only a Confirmed booking can be marked Completed.']);
        $svc->changeStatus($booking, 'completed', 'Event completed');
        return back()->with('ok', 'Booking marked Completed.');
    }

    /** Opens WhatsApp with the message pre-filled. Logged as "link_prepared": we cannot know if the admin actually sent it. */
    public function whatsapp(Booking $booking, string $type, BookingNotifier $n)
    {
        abort_unless(in_array($type, BookingNotifier::TYPES, true), 404);
        $q = $booking->quotations()->first();
        if ($type === 'quotation' && !$q) return back()->withErrors(['status' => 'Prepare a quotation first.']);
        try { $url = $n->whatsappUrl($booking, $type, $q); }
        catch (InvalidArgumentException $e) { return back()->withErrors(['status' => 'The customer phone number is not a valid WhatsApp number.']); }
        try { $n->logWhatsApp($booking, $type); }
        catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['status' => 'The WhatsApp message could not be prepared because the notification record could not be saved. Run "php artisan migrate" and try again.']);
        }
        session()->flash('ok', 'WhatsApp opened with the message ready. It is only prepared: it counts as sent only after you press Send in WhatsApp.');
        return redirect()->away($url);
    }
}
