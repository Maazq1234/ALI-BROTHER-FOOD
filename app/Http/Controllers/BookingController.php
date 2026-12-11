<?php
namespace App\Http\Controllers;

use App\Models\{Quotation, Setting};
use App\Services\{BookingService, WhatsAppService};
use Illuminate\Http\Request;
use RuntimeException;
use InvalidArgumentException;

class BookingController extends Controller
{
    public function create() { return view('booking.create'); }

    public function store(Request $r, BookingService $svc)
    {
        $d = $r->validate([
            'name' => 'required|string|max:120', 'phone' => ['required', 'regex:/^\+?[0-9 \-]{10,16}$/'], 'email' => 'nullable|email',
            'event_type' => 'required|string|max:60', 'event_date' => 'required|date|after:today', 'event_time' => 'nullable|date_format:H:i',
            'location' => 'required|string|max:255', 'guests' => 'nullable|integer|min:1|max:5000', 'notes' => 'nullable|string|max:2000',
            'items' => 'required|array|min:1', 'items.*.price_option_id' => 'required|integer', 'items.*.qty' => 'required|numeric',
            'nonce' => 'required|string|max:64', 'accept_terms' => 'accepted', 'website' => 'prohibited', // honeypot: bots fill it
        ]);
        try {
            $b = $svc->create($d, hash('sha256', (string) $r->input('nonce')));
        } catch (RuntimeException | InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['booking' => $e->getMessage()]);
        }
        \App\Jobs\SendLoggedMail::notify('booking_received', $b->email, 'We received your request ' . $b->reference,
            ['Thank you ' . $b->name . '. Your request is under review and is not yet confirmed.', 'Reference: ' . $b->reference]);
        \App\Jobs\SendLoggedMail::notify('admin_new_booking', \App\Models\Setting::get('business_email'), 'New booking ' . $b->reference, [$b->name . ' ' . $b->phone . ', ' . $b->event_date->toDateString()]);
        return redirect()->route('booking.thanks', $b->reference);
    }

    public function thanks(string $ref)
    {
        $b = \App\Models\Booking::where('reference', $ref)->firstOrFail();
        $wa = Setting::whatsapp()->link("Booking {$b->reference}"); // link only; no claim a message was sent
        return view('booking.thanks', ['b' => $b->only('reference', 'estimated_total'), 'wa' => $wa]);
    }

    /** Signed URL only: customers get a tamper-proof link; no one can enumerate other quotations. */
    public function quotationPdf(Request $r, Quotation $quotation)
    {
        abort_unless($r->hasValidSignature(), 403);
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.quotation', ['q' => $quotation->load('booking')])->download($quotation->reference . '.pdf');
    }
}
