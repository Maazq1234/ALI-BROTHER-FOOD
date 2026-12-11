<!doctype html><html><head><meta charset="utf-8"><style>body{font-family:DejaVu Sans,sans-serif;font-size:12px}h1{color:#9a7b1c}
table{width:100%;border-collapse:collapse}td,th{border-bottom:1px solid #ccc;padding:6px;text-align:left}.r{text-align:right}</style></head><body>
<h1>Ali Brother Foods: Invoice</h1><p>{{ $i->number }} &middot; {{ $i->created_at->format('d M Y') }} &middot; Booking {{ $i->booking->reference }}</p>
<p>{{ $i->booking->name }} &middot; {{ $i->booking->phone }}</p>
<table><tr><th>Item</th><th>Unit price</th><th>Qty</th><th class="r">Total (PKR)</th></tr>
@foreach($i->snapshot['lines'] as $l)<tr><td>{{ $l['title'] }}</td><td>{{ number_format($l['unit_price']) }} / {{ $l['unit'] }}</td><td>{{ $l['qty']+0 }}</td><td class="r">{{ number_format($l['line_total'],2) }}</td></tr>@endforeach
@foreach($i->snapshot['charges'] as $c)<tr><td colspan="3">{{ $c['title'] }}</td><td class="r">{{ number_format($c['amount'],2) }}</td></tr>@endforeach
<tr><th colspan="3">Total</th><th class="r">Rs. {{ number_format($i->total,2) }}</th></tr>
<tr><td colspan="3">Paid</td><td class="r">Rs. {{ number_format($i->paidAmount(),2) }}</td></tr>
<tr><th colspan="3">Status</th><th class="r">{{ strtoupper($i->paymentStatus()) }}</th></tr></table></body></html>
