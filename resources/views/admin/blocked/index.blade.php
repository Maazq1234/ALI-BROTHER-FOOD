@php
  $prev = $month->copy()->subMonth()->format('Y-m'); $next = $month->copy()->addMonth()->format('Y-m');
  $day = $start->copy();
@endphp
<x-app-layout><div class="adm-page">
<h1 class="adm-title">Calendar</h1>
<div class="adm-card">
  <div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;margin-bottom:.8rem"><h2 style="margin:0">{{ $month->format('F Y') }}</h2>
    <div class="adm-actions" style="margin-left:auto"><a class="btn sm outline" href="{{ route('admin.calendar', ['m' => $prev]) }}">&larr; Prev</a><a class="btn sm navy" href="{{ route('admin.calendar') }}">Today</a><a class="btn sm outline" href="{{ route('admin.calendar', ['m' => $next]) }}">Next &rarr;</a></div></div>
  <div class="cal">
    @foreach(['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $h)<div class="h">{{ $h }}</div>@endforeach
    @while($day->lte($end))
      @php $key = $day->toDateString(); $list = $events->get($key, collect()); @endphp
      <div class="d {{ $day->month !== $month->month ? 'out' : '' }} {{ $day->isToday() ? 'today' : '' }} {{ $blocked->has($key) ? 'blk' : '' }}"><b>{{ $day->day }}</b>
        @if($blocked->has($key))<span class="ev" style="background:var(--danger);color:#fff" title="{{ $blocked[$key]->reason }}">Blocked</span>@endif
        @foreach($list as $e)<a class="ev s-{{ $e->status }} {{ in_array($e->status, ['confirmed', 'in_preparation', 'completed'], true) ? '' : 'o' }}" href="{{ route('admin.bookings.show', $e) }}" title="{{ $e->reference }} · {{ $e->name }} · {{ $e->event_type }} · {{ $e->guests }} guests · {{ $e->statusLabel() }}">{{ $e->event_time ? substr($e->event_time, 0, 5) . ' ' : '' }}{{ $e->name }}</a>@endforeach
      </div>
      @php $day->addDay(); @endphp
    @endwhile
  </div>
  <p class="muted" style="margin:.7rem 0 0">Green = confirmed, navy = completed, orange = request or quotation still open. Cancelled and rejected bookings are not shown. Click an event to open the booking.</p>
</div>

<div class="adm-grid c2">
<div class="adm-card"><h2>Upcoming confirmed events</h2>
@forelse($upcoming as $e)<div class="adm-row"><b>{{ $e->event_date->format('d M Y') }}</b><a href="{{ route('admin.bookings.show', $e) }}">{{ $e->reference }}</a><span>{{ $e->name }}</span><span class="muted">{{ $e->event_type }} &middot; {{ $e->guests }} guests</span></div>@empty<p class="muted">No confirmed upcoming events.</p>@endforelse</div>
<div class="adm-card"><h2>Block a date</h2>
<p class="muted">A blocked date refuses new requests and confirmations for that day. Dates that already have a confirmed booking are not blocked automatically.</p>
<form method="POST" action="{{ route('admin.calendar.store') }}" class="adm-actions" style="align-items:flex-end">@csrf
<div><label class="f">Date</label><input type="date" name="date" required min="{{ today()->toDateString() }}"></div>
<div style="flex:1;min-width:10rem"><label class="f">Reason (optional)</label><input name="reason" maxlength="120"></div><button class="btn navy">Block date</button></form>
<h3 style="margin:1.1rem 0 .3rem;font-size:1rem">Blocked dates</h3>
@forelse($dates as $d)<div class="adm-row"><b>{{ $d->date->format('d M Y') }}</b><span class="muted" style="flex:1">{{ $d->reason }}</span>
<form method="POST" action="{{ route('admin.calendar.destroy', $d) }}" onsubmit="return confirm('Open this date again?')">@csrf @method('DELETE')<button class="btn sm outline">Open date</button></form></div>@empty<p class="muted">No blocked dates.</p>@endforelse</div>
</div></div></x-app-layout>
