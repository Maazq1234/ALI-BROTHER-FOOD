@php
  $sortUrl = fn ($col) => request()->fullUrlWithQuery(['sort' => $col, 'dir' => (request('sort', 'id') === $col && request('dir', 'desc') === 'asc') ? 'desc' : 'asc', 'page' => null]);
  $arrow = fn ($col) => request('sort', 'id') === $col ? (request('dir', 'desc') === 'asc' ? ' ▲' : ' ▼') : '';
@endphp
<x-app-layout><div class="adm-page">
<h1 class="adm-title">Bookings</h1>
<form class="adm-card adm-filter" method="GET">
  <div><label class="f">Search</label><input type="search" name="q" value="{{ request('q') }}" placeholder="Reference, name or phone"></div>
  <div><label class="f">Status</label><select name="status"><option value="">All</option>@foreach(\App\Models\Booking::STATUSES as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ \App\Models\Booking::label($s) }}</option>@endforeach</select></div>
  <div><label class="f">Menu type</label><select name="menu_type"><option value="">All</option><option value="single" @selected(request('menu_type') === 'single')>Single Dish Menu</option><option value="multiple" @selected(request('menu_type') === 'multiple')>Multiple Dish Menu</option><option value="other" @selected(request('menu_type') === 'other')>Older / other</option></select></div>
  <div><label class="f">Event from</label><input type="date" name="from" value="{{ request('from') }}"></div>
  <div><label class="f">Event to</label><input type="date" name="to" value="{{ request('to') }}"></div>
  <div class="adm-actions"><button class="btn navy">Filter</button><a class="btn outline" href="{{ route('admin.bookings.index') }}">Reset</a></div>
</form>
<div class="adm-card"><div class="adm-tablewrap"><table>
<tr><th><a href="{{ $sortUrl('reference') }}">Reference{{ $arrow('reference') }}</a></th><th><a href="{{ $sortUrl('name') }}">Customer{{ $arrow('name') }}</a></th><th><a href="{{ $sortUrl('event_date') }}">Event{{ $arrow('event_date') }}</a></th><th>Menu type</th><th><a href="{{ $sortUrl('guests') }}">Guests{{ $arrow('guests') }}</a></th><th><a href="{{ $sortUrl('estimated_total') }}">Quotation{{ $arrow('estimated_total') }}</a></th><th><a href="{{ $sortUrl('status') }}">Status{{ $arrow('status') }}</a></th><th><a href="{{ $sortUrl('id') }}">Submitted{{ $arrow('id') }}</a></th><th></th></tr>
@forelse($bookings as $b)<tr>
<td><a href="{{ route('admin.bookings.show', $b) }}"><b>{{ $b->reference }}</b></a></td>
<td>{{ $b->name }}<br><span class="muted">{{ $b->phone }}</span></td>
<td>{{ $b->event_date->format('d M Y') }}@if($b->event_time)<br><span class="muted">{{ substr($b->event_time, 0, 5) }}</span>@endif</td>
<td>{{ $b->menuTypeLabel() }}</td><td>{{ $b->guests }}</td>
<td>{{ $b->estimated_total > 0 ? \App\Services\MenuPricing::money($b->estimated_total) : 'Not set' }}</td>
<td><span class="badge s-{{ $b->status }}">{{ $b->statusLabel() }}</span></td><td class="muted">{{ $b->created_at->format('d M Y H:i') }}</td>
<td style="white-space:nowrap"><a class="ico" href="{{ route('admin.bookings.show', $b) }}" title="View details" aria-label="View details"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8S1 12 1 12Z"/><circle cx="12" cy="12" r="3"/></svg></a>
<a class="btn sm outline" href="{{ route('admin.bookings.show', $b) }}">View details</a></td></tr>
@empty<tr><td colspan="9" class="muted">No bookings match.</td></tr>@endforelse
</table></div>{{ $bookings->links('admin.pagination') }}</div></div></x-app-layout>
