<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, BlockedDate, Booking};
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class BlockedDateAdminController extends Controller
{
    /** Month grid of real bookings (never cancelled/rejected) plus blocked dates, and the date-blocking form. */
    public function index(Request $r)
    {
        $month = preg_match('/^\d{4}-\d{2}$/', (string) $r->query('m')) ? Carbon::createFromFormat('Y-m-d', $r->query('m') . '-01')->startOfDay() : today()->startOfMonth();
        $start = $month->copy()->startOfMonth()->startOfWeek(Carbon::MONDAY);
        $end = $month->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);
        $events = Booking::whereBetween('event_date', [$start->toDateString(), $end->toDateString()])
            ->whereNotIn('status', ['cancelled', 'rejected'])->orderBy('event_time')->get()->groupBy(fn ($b) => $b->event_date->toDateString());
        $blocked = BlockedDate::whereBetween('date', [$start->toDateString(), $end->toDateString()])->get()->keyBy(fn ($d) => $d->date->toDateString());
        return view('admin.blocked.index', [
            'month' => $month, 'start' => $start, 'end' => $end, 'events' => $events, 'blocked' => $blocked,
            'dates' => BlockedDate::whereDate('date', '>=', today())->orderBy('date')->get(),
            'upcoming' => Booking::whereIn('status', ['confirmed', 'in_preparation'])->whereDate('event_date', '>=', today())->orderBy('event_date')->limit(15)->get(),
        ]);
    }

    public function store(Request $r)
    {
        $d = $r->validate(['date' => 'required|date|after_or_equal:today|unique:blocked_dates,date', 'reason' => 'nullable|max:120']);
        BlockedDate::create($d); AuditLog::record('date.blocked', null, $d);
        return back()->with('ok', 'Date blocked. New requests for that date are refused.');
    }

    public function destroy(BlockedDate $blocked) { $blocked->delete(); AuditLog::record('date.unblocked'); return back()->with('ok', 'Date is open again.'); }
}
