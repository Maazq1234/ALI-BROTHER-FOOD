@extends('layouts.public')
@section('title', 'Track your booking | Ali Brother Foods')
@section('content')
<div class="max-w-2xl mx-auto px-4 pt-16 space-y-6">
<h1 class="serif">Track your booking</h1>
<p class="lead">Enter the reference we gave you and the phone number you used for the booking.</p>
<form method="GET" action="{{ route('booking.track') }}" class="space-y-3">
  <label class="block text-sm">Booking reference<input name="ref" value="{{ request('ref') }}" required placeholder="e.g. ABF-1024" style="width:100%;box-sizing:border-box;border:1px solid rgba(20,43,74,.3);border-radius:.6rem;padding:.6rem .8rem;background:#fff"></label>
  <label class="block text-sm">Phone number<input name="phone" value="{{ request('phone') }}" required style="width:100%;box-sizing:border-box;border:1px solid rgba(20,43,74,.3);border-radius:.6rem;padding:.6rem .8rem;background:#fff"></label>
  <div class="form-actions" style="justify-content:flex-start"><button class="btn-primary">Check status</button></div>
</form>
@if($searched && !$b)<p style="color:var(--err)">We could not find a booking with that reference and phone number. Please check both and try again.</p>@endif
@if($b)
<div style="background:#fff;border:1px solid var(--line);border-top:3px solid var(--gold);border-radius:1rem;padding:1.25rem;box-shadow:var(--shadow)">
  <h3 class="serif" style="margin:0">{{ $b->reference }} &middot; {{ $b->statusLabel() }}</h3>
  <p style="margin:.5rem 0 0"><strong>Confirmation:</strong> {{ in_array($b->status, ['confirmed', 'in_preparation', 'completed'], true) ? 'Confirmed' : ($b->status === 'quotation_sent' ? 'Waiting for your confirmation' : (in_array($b->status, ['cancelled', 'rejected'], true) ? 'Not confirmed' : 'Not confirmed yet')) }}</p>
  <p style="margin:.5rem 0 0">{{ $b->event_type }} on {{ $b->event_date->format('d M Y') }}{{ $b->event_time ? ' at ' . substr($b->event_time, 0, 5) : '' }}, {{ $b->guests }} guests<br>Menu: {{ $b->menuTypeLabel() }}</p>
  @foreach($b->menuByCategory() as $cat => $names)<p style="margin:.3rem 0"><strong>{{ $cat }}:</strong> {{ $names->join(', ') }}</p>@endforeach
  @if($q)<hr style="margin:1rem 0;border-color:var(--line)">
    <p style="margin:0"><strong>Quotation {{ $q->reference }}</strong><br>
    @if($q->per_head_rate !== null)Per-head rate: {{ \App\Services\MenuPricing::money($q->per_head_rate) }} x {{ $q->guest_quantity }} guests<br>@endif
    Total: <strong>{{ \App\Services\MenuPricing::money($q->total) }}</strong>@if($q->valid_until) &middot; valid until {{ $q->valid_until->format('d M Y') }}@endif</p>
    <p style="margin:.5rem 0 0">To accept or decline, message us on WhatsApp with ACCEPT {{ $b->reference }} or DECLINE {{ $b->reference }}.</p>
    <div class="hero-actions" style="justify-content:flex-start"><a class="btn-primary" href="{{ $pdf }}">Download quotation (PDF)</a>
    <a class="btn-whatsapp" target="_blank" rel="noopener" href="{{ \App\Models\Setting::whatsapp()->link('Booking ' . $b->reference) }}">WhatsApp us</a></div>
  @else<p style="margin:.8rem 0 0">Your request is being reviewed. We will send a per-head quotation soon.</p>@endif
  @if($b->status === 'cancelled' && $b->cancellation_reason)<p style="color:var(--err)">Cancelled: {{ $b->cancellation_reason }}</p>@endif
</div>@endif
</div>
@endsection
