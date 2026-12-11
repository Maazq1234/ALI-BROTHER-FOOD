<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Booking, Invoice};
use App\Services\{InvoiceService, PaymentService};
use Illuminate\Http\Request;
use RuntimeException;

class InvoiceAdminController extends Controller
{
    public function store(Booking $booking, InvoiceService $svc)
    {
        try { $inv = $svc->createFromBooking($booking); } catch (RuntimeException $e) { return back()->withErrors(['invoice' => $e->getMessage()]); }
        return redirect()->route('admin.invoices.show', $inv);
    }

    public function show(Invoice $invoice) { return view('admin.invoices.show', ['invoice' => $invoice->load('booking', 'payments')]); }

    public function pay(Request $r, Invoice $invoice, PaymentService $svc)
    {
        $d = $r->validate(['amount' => 'required|numeric|gt:0', 'method' => 'required|in:cash,bank_transfer,easypaisa,jazzcash', 'reference' => 'nullable|string|max:100']);
        try { $svc->recordManual($invoice, (string) $d['amount'], $d['method'], $d['reference'] ?? null); }
        catch (RuntimeException $e) { return back()->withErrors(['amount' => $e->getMessage()]); }
        return back()->with('ok', 'Payment recorded.');
    }

    public function pdf(Invoice $invoice)
    {
        return \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', ['i' => $invoice->load('booking')])->download($invoice->number . '.pdf');
    }
}
