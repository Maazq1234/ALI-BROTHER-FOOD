<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Http\Request;

/** Customers are derived from bookings (grouped by phone). No separate customer table is created. */
class CustomerAdminController extends Controller
{
    public function index(Request $r)
    {
        $rows = Booking::query()
            ->selectRaw('phone, MAX(name) as name, MAX(email) as email, COUNT(*) as bookings, MAX(event_date) as last_event, MAX(id) as last_id')
            ->when($r->q, fn ($q, $s) => $q->where(fn ($w) => $w->where('name', 'like', "%$s%")->orWhere('phone', 'like', "%$s%")->orWhere('email', 'like', "%$s%")))
            ->groupBy('phone')->orderByDesc('last_id')->paginate(25)->withQueryString();
        return view('admin.customers.index', compact('rows'));
    }

    public function show(Request $r)
    {
        $phone = (string) $r->query('phone');
        $bookings = Booking::where('phone', $phone)->orderByDesc('id')->get();
        abort_if($bookings->isEmpty(), 404);
        return view('admin.customers.show', ['phone' => $phone, 'bookings' => $bookings]);
    }
}
