<x-app-layout><div class="adm-page" style="max-width:52rem">
<div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;margin-bottom:1rem"><h1 class="adm-title" style="margin:0">{{ $invoice->number }}</h1><span class="badge {{ $invoice->paymentStatus() === 'paid' ? 'ok' : 'warn' }}">{{ strtoupper($invoice->paymentStatus()) }}</span>
<a class="btn outline" style="margin-left:auto" href="{{ route('admin.bookings.show', $invoice->booking) }}">&larr; Booking {{ $invoice->booking->reference }}</a></div>
<div class="adm-card"><dl class="adm-kv"><dt>Total</dt><dd><b>Rs. {{ number_format($invoice->total, 2) }}</b></dd><dt>Paid</dt><dd>Rs. {{ number_format($invoice->paidAmount(), 2) }}</dd><dt>Remaining</dt><dd>Rs. {{ number_format(max(0, $invoice->total - $invoice->paidAmount()), 2) }}</dd></dl>
<div class="adm-actions" style="margin-top:.8rem"><a class="btn navy" href="{{ route('admin.invoices.pdf', $invoice) }}">Download PDF</a></div></div>
<div class="adm-card"><h2>Record a payment</h2><form method="POST" action="{{ route('admin.invoices.pay', $invoice) }}" class="adm-actions" style="align-items:flex-end">@csrf
<div><label class="f">Amount *</label><input name="amount" type="number" step="0.01" min="0.01" required></div>
<div><label class="f">Method</label><select name="method"><option value="cash">Cash</option><option value="bank_transfer">Bank transfer</option><option value="easypaisa">Easypaisa</option><option value="jazzcash">JazzCash</option></select></div>
<div><label class="f">Reference</label><input name="reference" maxlength="100"></div><button class="btn">Record payment</button></form></div>
<div class="adm-card"><h2>Payments</h2>@forelse($invoice->payments as $p)<div class="adm-row"><span class="muted">{{ $p->created_at->format('d M Y H:i') }}</span><span>{{ str_replace('_', ' ', $p->method) }}</span><b>Rs. {{ number_format($p->amount, 2) }}</b><span class="badge">{{ $p->status }}</span></div>@empty<p class="muted">No payments yet.</p>@endforelse</div>
</div></x-app-layout>
