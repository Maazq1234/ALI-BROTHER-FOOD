<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Quotation};
use App\Services\{BookingNotifier, BookingService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MenuQuoteController extends Controller
{
    /**
     * Admin sets the per-head rate for THIS booking.
     *   subtotal = rate x guests;  total = subtotal + additional charges - discount;  balance = total - advance.
     * Everything is frozen in the quotation: later changes to the default menu rate never touch it. All math is decimal-safe (bcmath).
     */
    public function store(Request $r, Booking $booking, BookingService $svc, BookingNotifier $n)
    {
        abort_unless($booking->booking_type === 'menu' && $booking->guests, 404);
        if ($booking->isClosed() || in_array($booking->status, ['confirmed', 'in_preparation'], true)) {
            return back()->withErrors(['status' => 'A quotation cannot be changed once the booking is ' . $booking->statusLabel() . '.']);
        }
        $d = $r->validate([
            'per_head_rate' => 'required|numeric|gt:0|max:1000000', 'valid_days' => 'nullable|integer|min:1|max:90', 'admin_notes' => 'nullable|string|max:1000',
            'charges' => 'nullable|array|max:10', 'charges.*.title' => 'nullable|string|max:80', 'charges.*.amount' => 'nullable|numeric|min:0|max:100000000',
            'discount' => 'nullable|numeric|min:0|max:100000000', 'advance' => 'nullable|numeric|min:0|max:100000000',
        ]);
        $rate = bcadd((string) $d['per_head_rate'], '0', 2);
        $subtotal = bcmul($rate, (string) $booking->guests, 2);
        $charges = [];
        foreach ($d['charges'] ?? [] as $c) {
            $amt = $c['amount'] ?? null;
            if ($amt === null || $amt === '' || (float) $amt <= 0) continue;
            if (trim((string) ($c['title'] ?? '')) === '') return back()->withInput()->withErrors(['charges' => 'Give every additional charge a name.']);
            $charges[] = ['title' => trim($c['title']), 'method' => 'fixed', 'amount' => bcadd((string) $amt, '0', 2)];
        }
        $chargesTotal = array_reduce($charges, fn ($c, $x) => bcadd($c, $x['amount'], 2), '0.00');
        $gross = bcadd($subtotal, $chargesTotal, 2);
        $discount = bcadd((string) ($d['discount'] ?? 0), '0', 2);
        if (bccomp($discount, $gross, 2) > 0) return back()->withInput()->withErrors(['discount' => 'The discount cannot be more than the subtotal plus charges.']);
        $total = bcsub($gross, $discount, 2);
        $advance = bcadd((string) ($d['advance'] ?? 0), '0', 2);
        if (bccomp($advance, $total, 2) > 0) return back()->withInput()->withErrors(['advance' => 'The advance cannot be more than the total quotation.']);
        $balance = bcsub($total, $advance, 2);

        $menu = $booking->menuByCategory()->map->all()->all();
        $title = ($booking->package_name ?: $booking->menuTypeLabel()) . ' (per head)';
        $q = DB::transaction(function () use ($booking, $rate, $subtotal, $charges, $chargesTotal, $discount, $total, $advance, $balance, $menu, $title, $d, $svc) {
            $v = ($booking->quotations()->max('version') ?? 0) + 1;
            $q = Quotation::create(['booking_id' => $booking->id, 'reference' => $booking->reference . '-Q' . $v, 'version' => $v,
                'per_head_rate' => $rate, 'guest_quantity' => $booking->guests, 'subtotal' => $subtotal, 'charges_total' => $chargesTotal, 'discount' => $discount,
                'total' => $total, 'advance_amount' => $advance, 'balance' => $balance, 'status' => 'issued', 'admin_notes' => $d['admin_notes'] ?? null,
                'valid_until' => now()->addDays((int) ($d['valid_days'] ?? 7)),
                'snapshot' => ['currency' => 'PKR', 'lines' => [['title' => $title, 'unit' => 'per person', 'unit_price' => $rate, 'qty' => (string) $booking->guests,
                    'addons' => [], 'line_total' => $subtotal]], 'subtotal' => $subtotal, 'discount' => $discount, 'charges' => $charges, 'charges_total' => $chargesTotal,
                    'tax_percent' => '0', 'tax' => '0.00', 'total' => $total, 'menu' => $menu]]);
            $booking->update(['estimated_total' => $total]);
            $svc->changeStatus($booking, 'quotation_sent', "Quotation v$v issued ($rate x {$booking->guests}, total $total)");
            return $q;
        });
        $queued = $n->email($booking->fresh(), 'quotation', $q);
        return back()->with('ok', 'Quotation ' . $q->reference . ' saved. Total Rs. ' . number_format((float) $total, 2) . ', balance Rs. ' . number_format((float) $balance, 2) . '. '
            . ($queued ? 'Email queued for the customer.' : 'No customer email on file: use the WhatsApp button to send it.'));
    }
}
