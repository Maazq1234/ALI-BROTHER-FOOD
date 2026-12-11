<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingNotifier;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    /** Staff go to the admin panel; customers see their own bookings. */
    public function __invoke(Request $r, BookingNotifier $n)
    {
        $u = $r->user();
        if (in_array($u->role, ['admin', 'menu_manager', 'booking_manager', 'content_manager'], true)) return redirect()->route('admin.dashboard');
        $bookings = Booking::where(fn ($q) => $q->where('user_id', $u->id)->when($u->email, fn ($w) => $w->orWhere('email', $u->email)))->orderByDesc('id')->get();
        $quotes = [];
        foreach ($bookings as $b) { $q = $b->quotations()->first(); if ($q) $quotes[$b->id] = ['q' => $q, 'pdf' => $n->pdfUrl($q)]; }
        return view('customer.dashboard', ['bookings' => $bookings, 'quotes' => $quotes]);
    }

    /** Public status check: needs the booking reference AND the phone number used for the booking. */
    public function track(Request $r, BookingNotifier $n)
    {
        $ref = trim((string) $r->query('ref')); $phone = (string) $r->query('phone');
        $b = null; $q = null; $pdf = null; $searched = $ref !== '' || $phone !== '';
        if ($ref !== '' && $phone !== '') {
            $tail = substr(preg_replace('/\D+/', '', $phone), -10);
            $cand = Booking::where('reference', $ref)->first();
            if ($cand && strlen($tail) >= 10 && substr(preg_replace('/\D+/', '', (string) $cand->phone), -10) === $tail) {
                $b = $cand; $q = $b->quotations()->first(); $pdf = $q ? $n->pdfUrl($q) : null;
            }
        }
        return view('booking.track', ['b' => $b, 'q' => $q, 'pdf' => $pdf, 'searched' => $searched]);
    }
}
