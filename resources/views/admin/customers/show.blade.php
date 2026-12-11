@php
  $first = $bookings->first();
  $wa = preg_replace('/\D+/', '', preg_match('/^0/', $phone) ? '92' . substr($phone, 1) : $phone);
  $done = $bookings->whereIn('status', ['confirmed', 'in_preparation', 'completed']);
@endphp
<x-app-layout><div class="adm-page">
<div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;margin-bottom:1rem"><h1 class="adm-title" style="margin:0">{{ $first->name }}</h1><a class="btn outline" style="margin-left:auto" href="{{ route('admin.customers') }}">&larr; Customers</a></div>
<div class="adm-grid c2">
<div class="adm-card"><h2>Contact information</h2><dl class="adm-kv"><dt>Name</dt><dd>{{ $first->name }}</dd><dt>Phone</dt><dd>{{ $phone }}</dd><dt>Email</dt><dd>{{ $bookings->pluck('email')->filter()->first() ?: 'Not given' }}</dd></dl>
<div class="adm-actions" style="margin-top:.8rem"><a class="btn navy" href="tel:{{ $phone }}">Call</a>@if(strlen($wa) >= 10)<a class="btn wa" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}">WhatsApp</a>@endif
@if($bookings->pluck('email')->filter()->first())<a class="btn outline" href="mailto:{{ $bookings->pluck('email')->filter()->first() }}">Email</a>@endif</div></div>
<div class="adm-card"><h2>Summary</h2><dl class="adm-kv"><dt>Total bookings</dt><dd><b>{{ $bookings->count() }}</b></dd><dt>Confirmed / completed</dt><dd>{{ $done->count() }}</dd><dt>Value of confirmed / completed</dt><dd>{{ \App\Services\MenuPricing::money($done->sum('estimated_total')) }}</dd><dt>First request</dt><dd>{{ $bookings->last()->created_at->format('d M Y') }}</dd></dl></div>
</div>
<div class="adm-card"><h2>Booking history</h2><div class="adm-tablewrap"><table><tr><th>Reference</th><th>Event</th><th>Date</th><th>Menu</th><th>Guests</th><th>Quotation</th><th>Status</th></tr>
@foreach($bookings as $b)<tr><td><a href="{{ route('admin.bookings.show', $b) }}"><b>{{ $b->reference }}</b></a></td><td>{{ $b->event_type }}</td><td>{{ $b->event_date->format('d M Y') }}</td><td>{{ $b->menuTypeLabel() }}</td><td>{{ $b->guests }}</td>
<td>{{ $b->estimated_total > 0 ? \App\Services\MenuPricing::money($b->estimated_total) : 'Not set' }}</td><td><span class="badge s-{{ $b->status }}">{{ $b->statusLabel() }}</span></td></tr>@endforeach</table></div></div></div></x-app-layout>
