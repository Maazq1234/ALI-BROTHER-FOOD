<x-app-layout><div class="adm-page">
<h1 class="adm-title">Dashboard</h1>
<div class="adm-actions" style="margin-bottom:1rem">
  <a class="btn" href="{{ route('admin.bookings.index', ['status' => 'new_request']) }}">Review pending requests</a>
  <a class="btn navy" href="{{ route('admin.bookings.index') }}">All bookings</a>
  <a class="btn navy" href="{{ route('admin.calendar') }}">Calendar</a>
  <a class="btn outline" href="{{ route('admin.menu.dishes') }}">Add a dish</a>
  <a class="btn outline" href="{{ route('admin.menu.pricing') }}">Menu pricing</a>
  <a class="btn outline" href="{{ route('admin.inquiries', ['filter' => 'unread']) }}">Messages</a>
</div>
<div class="adm-stats">
@foreach($stats as [$label, $value, $url])<a class="adm-stat" href="{{ $url }}"><small>{{ $label }}</small><b>{{ $value }}</b></a>@endforeach
</div>

<div class="adm-grid c2">
<div class="adm-card"><h2>Booking status overview</h2>
@foreach($overview as $o)<div style="margin-bottom:.6rem"><div style="display:flex;justify-content:space-between"><a href="{{ route('admin.bookings.index', ['status' => $o['status']]) }}">{{ $o['label'] }}</a><b>{{ $o['count'] }}</b></div><div class="adm-bar"><i style="width:{{ $o['pct'] }}%"></i></div></div>@endforeach</div>
<div class="adm-card"><h2>Revenue summary</h2>
<dl class="adm-kv" style="grid-template-columns:12rem 1fr">
<dt>Confirmed &amp; completed (quoted)</dt><dd><b>Rs. {{ number_format($revenue['quoted'], 2) }}</b></dd>
<dt>Invoiced</dt><dd>Rs. {{ number_format($revenue['invoiced'], 2) }}</dd>
<dt>Payments received</dt><dd>Rs. {{ number_format($revenue['received'], 2) }}</dd>
<dt>Outstanding on invoices</dt><dd>Rs. {{ number_format($revenue['outstanding'], 2) }}</dd></dl>
<p class="muted" style="margin:.6rem 0 0">Calculated only from saved quotations, invoices and recorded payments.</p></div>
</div>

<div class="adm-card"><h2>Recent booking requests</h2>
<div class="adm-tablewrap"><table><tr><th>Reference</th><th>Customer</th><th>Event</th><th>Menu</th><th>Guests</th><th>Status</th><th></th></tr>
@forelse($recent as $b)<tr><td><a href="{{ route('admin.bookings.show', $b) }}"><b>{{ $b->reference }}</b></a></td><td>{{ $b->name }}<br><span class="muted">{{ $b->phone }}</span></td>
<td>{{ $b->event_date->format('d M Y') }}</td><td>{{ $b->menuTypeLabel() }}</td><td>{{ $b->guests }}</td><td><span class="badge s-{{ $b->status }}">{{ $b->statusLabel() }}</span></td>
<td><a class="ico" href="{{ route('admin.bookings.show', $b) }}" title="View details" aria-label="View details"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg></a></td></tr>
@empty<tr><td colspan="7" class="muted">No bookings yet.</td></tr>@endforelse</table></div></div>

<div class="adm-grid c2">
<div class="adm-card"><h2>Upcoming events</h2>@forelse($upcoming as $b)<div class="adm-row"><b>{{ $b->event_date->format('d M') }}</b><a href="{{ route('admin.bookings.show', $b) }}">{{ $b->reference }}</a><span>{{ $b->name }}</span><span class="muted">{{ $b->guests }} guests</span></div>@empty<p class="muted">No confirmed upcoming events.</p>@endforelse</div>
<div class="adm-card"><h2>Recent admin activity</h2>@forelse($activity as $a)<div class="adm-row"><span class="muted">{{ $a->created_at->format('d M H:i') }}</span><span>{{ str_replace(['.', '_'], ' ', $a->action) }}</span></div>@empty<p class="muted">Nothing yet.</p>@endforelse</div>
</div></div></x-app-layout>
