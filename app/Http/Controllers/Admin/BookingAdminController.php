<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, NotificationLog};
use App\Services\{BookingService, MenuPricing};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use RuntimeException;

class BookingAdminController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['from' => 'nullable|date', 'to' => 'nullable|date', 'menu_type' => 'nullable|in:single,multiple,other']);
        $sort = in_array($r->sort, ['id', 'event_date', 'guests', 'status', 'reference', 'name', 'estimated_total'], true) ? $r->sort : 'id';
        $dir = $r->dir === 'asc' ? 'asc' : 'desc';
        $bookings = Booking::query()
            ->when($r->status, fn ($q, $s) => $q->where('status', $s))
            ->when($r->menu_type === 'other', fn ($q) => $q->whereNull('menu_type'))
            ->when(in_array($r->menu_type, ['single', 'multiple'], true), fn ($q) => $q->where('menu_type', $r->menu_type))
            ->when($r->from, fn ($q, $d) => $q->whereDate('event_date', '>=', $d))
            ->when($r->to, fn ($q, $d) => $q->whereDate('event_date', '<=', $d))
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('reference', 'like', "%$s%")->orWhere('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")))
            ->orderBy($sort, $dir)->paginate(20)->withQueryString();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function show(Booking $booking)
    {
        $booking->load('history', 'quotations');
        $links = $booking->quotations->mapWithKeys(fn ($q) => [$q->id => URL::temporarySignedRoute('quotation.pdf', now()->addDays(14), $q)]);
        $users = \App\Models\User::whereIn('id', $booking->history->pluck('user_id')->filter()->unique())->pluck('name', 'id');
        $notices = NotificationLog::where('booking_id', $booking->id)->latest()->get();
        $invoices = \App\Models\Invoice::where('booking_id', $booking->id)->with('payments')->get();
        $defaultRate = $booking->menu_type ? MenuPricing::rate($booking->menu_type) : null;   // admin-set default only; null when none
        return view('admin.bookings.show', compact('booking', 'links', 'users', 'notices', 'defaultRate', 'invoices'));
    }

    /** Generic status changes. Confirm / cancel / quotation have their own actions (they validate and notify). */
    public function status(Request $r, Booking $booking, BookingService $svc)
    {
        $d = $r->validate(['status' => 'required|string', 'note' => 'nullable|string|max:255']);
        if (in_array($d['status'], ['confirmed', 'cancelled', 'quotation_sent', 'new_request'], true)) {
            return back()->withErrors(['status' => 'Use the Confirm, Cancel or Send Quotation button for that status.']);
        }
        try { $svc->changeStatus($booking, $d['status'], $d['note'] ?? null); }
        catch (RuntimeException $e) { return back()->withErrors(['status' => $e->getMessage()]); }
        return back()->with('ok', 'Status updated.');
    }

    public function quotation(Booking $booking, BookingService $svc)
    {
        $q = $svc->issueQuotation($booking, (int) \App\Models\Setting::get('quotation_valid_days', 7));
        $url = URL::temporarySignedRoute('quotation.pdf', now()->addDays(14), $q);
        \App\Jobs\SendLoggedMail::notify('quotation_issued', $booking->email, 'Your quotation ' . $q->reference, ['Your quotation is ready:', $url], $booking->id);
        return back()->with('ok', 'Quotation issued.');
    }
}
