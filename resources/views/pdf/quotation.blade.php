<!doctype html><html><head><meta charset="utf-8"><style>
body{font-family:DejaVu Sans,sans-serif;font-size:12px;color:#142B4A}h1{color:#142B4A;border-bottom:3px solid #C5A46D;padding-bottom:6px}th{background:#142B4A;color:#fff}table{width:100%;border-collapse:collapse}
td,th{border-bottom:1px solid #ccc;padding:6px;text-align:left}.r{text-align:right}</style></head><body>
<h1>Ali Brother Foods: Quotation</h1>
<p>No. {{ $q->reference }} (v{{ $q->version }}) &middot; Issued {{ $q->created_at->format('d M Y') }} &middot; Valid until {{ $q->valid_until?->format('d M Y') }}</p>
<p>{{ $q->booking->name }} &middot; {{ $q->booking->phone }}<br>{{ $q->booking->event_type }}, {{ $q->booking->event_date->format('d M Y') }}{{ $q->booking->event_time ? ' at ' . substr($q->booking->event_time, 0, 5) : '' }}, {{ $q->booking->location }}<br>Booking {{ $q->booking->reference }} &middot; {{ $q->booking->menuTypeLabel() }} &middot; {{ $q->booking->guests }} guests</p>
<table><tr><th>Item</th><th>Rate</th><th>Qty</th><th class="r">Total (PKR)</th></tr>
@foreach($q->snapshot['lines'] as $l)<tr><td>{{ $l['title'] }}</td><td>{{ number_format($l['unit_price']) }} / {{ $l['unit'] }}</td><td>{{ $l['qty']+0 }}</td><td class="r">{{ number_format($l['line_total'], 2) }}</td></tr>@endforeach
<tr><td colspan="3">Subtotal</td><td class="r">{{ number_format($q->snapshot['subtotal'], 2) }}</td></tr>
@foreach($q->snapshot['charges'] as $c)<tr><td colspan="3">{{ $c['title'] }}</td><td class="r">{{ number_format($c['amount'], 2) }}</td></tr>@endforeach
@if($q->snapshot['discount'] > 0)<tr><td colspan="3">Discount</td><td class="r">-{{ number_format($q->snapshot['discount'], 2) }}</td></tr>@endif
@if($q->snapshot['tax'] > 0)<tr><td colspan="3">Tax ({{ $q->snapshot['tax_percent'] }}%)</td><td class="r">{{ number_format($q->snapshot['tax'], 2) }}</td></tr>@endif
<tr><th colspan="3">Total</th><th class="r">Rs. {{ number_format($q->total, 2) }}</th></tr>
@if($q->advance_amount !== null && (float) $q->advance_amount > 0)<tr><td colspan="3">Advance payment</td><td class="r">{{ number_format($q->advance_amount, 2) }}</td></tr>
<tr><td colspan="3"><strong>Remaining balance</strong></td><td class="r"><strong>{{ number_format($q->balance, 2) }}</strong></td></tr>@endif</table>
@if($q->admin_notes)<p><strong>Notes:</strong> {{ $q->admin_notes }}</p>@endif
@if(!empty($q->snapshot['menu']))<h3>Selected menu</h3>@foreach($q->snapshot['menu'] as $sec => $names)<p><strong>{{ $sec }}:</strong> {{ implode(', ', $names) }}</p>@endforeach @endif
<p>Prices are fixed as of the issue date. This quotation is not a confirmed booking until accepted and confirmed by Ali Brother Foods.</p>
</body></html>
