<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Booking, ContactInquiry, Invoice, Payment};

class DashboardController extends Controller
{
    /** Every figure is a live query; nothing is hardcoded. */
    public function __invoke()
    {
        $count = fn (string ...$s) => Booking::whereIn('status', $s)->count();
        $list = fn (array $q = []) => route('admin.bookings.index', $q);
        $stats = [
            ['Total bookings', Booking::count(), $list()],
            ['Pending requests', $count('new_request'), $list(['status' => 'new_request'])],
            ['Under review', $count('under_review'), $list(['status' => 'under_review'])],
            ['Quotations sent', $count('quotation_sent'), $list(['status' => 'quotation_sent'])],
            ['Confirmed', $count('confirmed'), $list(['status' => 'confirmed'])],
            ['Cancelled', $count('cancelled'), $list(['status' => 'cancelled'])],
            ['Completed', $count('completed'), $list(['status' => 'completed'])],
            ['Upcoming events', Booking::whereIn('status', ['confirmed', 'in_preparation'])->whereDate('event_date', '>=', today())->count(), route('admin.calendar')],
            ['Total customers', Booking::query()->distinct()->count('phone'), route('admin.customers')],
            ['New messages', ContactInquiry::where('handled', false)->count(), route('admin.inquiries', ['filter' => 'unread'])],
        ];
        $total = max(1, Booking::count());
        $overview = [];
        foreach (['new_request', 'under_review', 'quotation_sent', 'confirmed', 'completed', 'cancelled'] as $st) {
            $n = Booking::where('status', $st)->count();
            $overview[] = ['status' => $st, 'label' => Booking::label($st), 'count' => $n, 'pct' => round($n * 100 / $total)];
        }
        // Revenue comes only from real records: invoices issued, payments marked successful, and confirmed quotation totals.
        $invoiced = (float) Invoice::sum('total');
        $received = (float) Payment::where('status', 'successful')->sum('amount');
        $revenue = ['quoted' => (float) Booking::whereIn('status', ['confirmed', 'in_preparation', 'completed'])->sum('estimated_total'),
            'invoiced' => $invoiced, 'received' => $received, 'outstanding' => max(0, $invoiced - $received)];
        return view('admin.dashboard', [
            'stats' => $stats, 'overview' => $overview, 'revenue' => $revenue,
            'recent' => Booking::latest('id')->limit(8)->get(),
            'upcoming' => Booking::whereIn('status', ['confirmed', 'in_preparation'])->whereDate('event_date', '>=', today())->orderBy('event_date')->limit(5)->get(),
            'activity' => AuditLog::latest()->limit(8)->get(),
        ]);
    }
}
