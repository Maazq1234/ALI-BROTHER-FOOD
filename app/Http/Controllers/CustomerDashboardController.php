<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingNotifier;
use Illuminate\Http\Request;

class CustomerDashboardController extends Controller
{
    /** There is no customer account area any more. Staff who log in go to the admin panel; anyone else goes to the home page. */
    public function __invoke(Request $r)
    {
        $staff = ['admin', 'menu_manager', 'booking_manager', 'content_manager'];
        return in_array($r->user()->role, $staff, true) ? redirect()->route('admin.dashboard') : redirect()->route('home');
    }

    /** Public status check: needs the booking reference AND the phone number used for the booking. */
    public function track(Request $r, BookingNotifier $n)
    {
        $ref = trim((string) $r->query('ref')); $phone = (string) $r->query('phone');
        $b = null; $q = null; $pdf = null; $searched = $ref !== '' || $phone !== '';
        if ($ref !== '' && $phone !== '') {
            $tail = substr(preg_replace('/\D+/', '', $phone), -10);
            $cand = Booking::where('reference', \App\Support\BookingReference::normalize($ref))->first();
            if ($cand && strlen($tail) >= 10 && substr(preg_replace('/\D+/', '', (string) $cand->phone), -10) === $tail) {
                $b = $cand; $q = $b->quotations()->first(); $pdf = $q ? $n->pdfUrl($q) : null;
            }
        }
        return view('booking.track', ['b' => $b, 'q' => $q, 'pdf' => $pdf, 'searched' => $searched]);
    }
}
