<x-app-layout><div class="adm-page">
@php
  $menu = $booking->menuByCategory();
  $latest = $booking->quotations->first();
  $closed = $booking->isClosed();
  $locked = in_array($booking->status, ['confirmed', 'in_preparation'], true);
  $steps = ['new_request', 'under_review', 'quotation_sent', 'confirmed', 'completed'];
  $at = array_search($booking->status === 'in_preparation' ? 'confirmed' : $booking->status, $steps, true);
  $money = fn ($v) => \App\Services\MenuPricing::money($v);
@endphp
<div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;margin-bottom:1rem">
  <h1 class="adm-title" style="margin:0">{{ $booking->reference }}</h1><span class="badge s-{{ $booking->status }}">{{ $booking->statusLabel() }}</span>
  <a class="btn outline" style="margin-left:auto" href="{{ route('admin.bookings.index') }}">&larr; All bookings</a>
</div>

<div class="adm-card" style="padding:.8rem 1.2rem"><div style="display:flex;flex-wrap:wrap;gap:.4rem 1.4rem;align-items:center">
  @foreach($steps as $i => $st)
    @php $done = $at !== false && $i <= $at && !in_array($booking->status, ['cancelled', 'rejected'], true); @endphp
    <span style="display:flex;align-items:center;gap:.4rem;font-weight:{{ $done ? 600 : 400 }};color:{{ $done ? 'var(--navy)' : 'var(--muted)' }}"><span style="display:inline-grid;place-items:center;width:1.5rem;height:1.5rem;border-radius:9999px;font-size:.75rem;background:{{ $done ? 'var(--gold)' : '#fff' }};color:var(--navy);border:1px solid {{ $done ? 'var(--gold)' : 'var(--navy)' }}">{{ $i + 1 }}</span>{{ \App\Models\Booking::label($st) }}</span>
  @endforeach
  @if(in_array($booking->status, ['cancelled', 'rejected'], true))<span class="badge s-cancelled">{{ $booking->statusLabel() }}</span>@endif
</div></div>

<div class="adm-grid c2">
<div class="adm-card"><h2>Customer &amp; event</h2><dl class="adm-kv">
<dt>Customer</dt><dd>{{ $booking->name }}</dd><dt>Phone / WhatsApp</dt><dd>{{ $booking->phone }}</dd><dt>Email</dt><dd>{{ $booking->email ?: 'Not given' }}</dd>
<dt>Event type</dt><dd>{{ $booking->event_type }}</dd><dt>Date &amp; time</dt><dd>{{ $booking->event_date->format('d M Y') }}{{ $booking->event_time ? ' at ' . substr($booking->event_time, 0, 5) : '' }}</dd>
<dt>Location</dt><dd>{{ $booking->location }}</dd><dt>Guests</dt><dd>{{ $booking->guests }}</dd>
<dt>Menu type</dt><dd>{{ $booking->menuTypeLabel() }}@if($booking->package_name && $booking->menu_type) <span class="muted">({{ $booking->package_name }})</span>@endif</dd>
<dt>Submitted</dt><dd>{{ $booking->created_at->format('d M Y H:i') }}</dd>
@if($booking->accepted_at)<dt>Customer accepted</dt><dd>{{ $booking->accepted_at->format('d M Y H:i') }}</dd>@endif
@if($booking->notes)<dt>Instructions</dt><dd>{{ $booking->notes }}</dd>@endif
@if($booking->cancellation_reason)<dt>Cancelled because</dt><dd class="err">{{ $booking->cancellation_reason }}</dd>@endif
</dl></div>

<div class="adm-card"><h2>Selected menu</h2>
@forelse($menu as $cat => $names)<p style="margin:.3rem 0"><b>{{ $cat }}</b> ({{ $names->count() }}): {{ $names->join(', ') }}</p>@empty
@if($booking->booking_type === 'menu')<p class="muted">No dishes were saved with this request.</p>@else
@foreach(($booking->snapshot['lines'] ?? []) as $l)<p style="margin:.3rem 0">{{ $l['title'] ?? '' }}: {{ ($l['qty'] ?? 0) + 0 }} {{ $l['unit'] ?? '' }}</p>@endforeach @endif
@endforelse</div>
</div>

@if(!$closed)
<div class="adm-card"><h2>Actions</h2>
<div class="adm-actions">
  @if($booking->status === 'new_request')<form method="POST" action="{{ route('admin.bookings.review', $booking) }}">@csrf<button class="btn navy">Start review</button></form>@endif
  @if(!$locked && $booking->booking_type === 'menu')<a class="btn" href="#quote">Set rate &amp; quotation</a>@endif
  @if($latest && !$locked)<a class="btn ok" href="#confirm">Confirm booking</a>@endif
  @if($locked)<form method="POST" action="{{ route('admin.bookings.complete', $booking) }}" onsubmit="return confirm('Mark this event as completed?')">@csrf<button class="btn navy">Mark completed</button></form>@endif
  <a class="btn danger" href="#cancel">Cancel booking</a>
</div>
@if(!$latest)<p class="muted" style="margin:.6rem 0 0">Confirming becomes available after a quotation has been prepared and sent. Opening a booking never confirms it.</p>@endif
</div>
@endif

@if($booking->booking_type === 'menu' && !$closed && !$locked)
<div class="adm-card" id="quote"><h2>Per-head rate &amp; quotation</h2>
<p class="muted">Total = rate x guests + additional charges - discount. Balance = total - advance. This rate belongs to THIS booking only: changing a default menu rate later never changes a quotation already issued.</p>
<form method="POST" action="{{ route('admin.bookings.menuQuote', $booking) }}" x-data="quoteForm({{ \Illuminate\Support\Js::from(['guests' => (int) $booking->guests, 'rate' => (string) old('per_head_rate', $defaultRate ?? ''), 'charges' => array_values(old('charges', [])), 'discount' => (string) old('discount', ''), 'advance' => (string) old('advance', '')]) }})">@csrf
<div class="adm-grid c3">
  <div><label class="f">Per-head rate (PKR) *</label><input type="number" step="0.01" min="0.01" name="per_head_rate" x-model="rate" required placeholder="Enter rate">@if($defaultRate)<span class="muted">Default for this menu type is pre-filled. You can change it.</span>@else<span class="muted">No default rate is set for this menu type.</span>@endif</div>
  <div><label class="f">Guests</label><input type="text" value="{{ $booking->guests }}" disabled></div>
  <div><label class="f">Valid for (days)</label><input type="number" name="valid_days" value="{{ old('valid_days', 7) }}" min="1" max="90"></div>
</div>
<h3 style="margin:1rem 0 .4rem;font-size:1rem">Additional charges</h3>
<template x-for="(c, i) in charges" :key="i"><div class="adm-actions" style="margin-bottom:.4rem;flex-wrap:nowrap">
  <input type="text" :name="'charges[' + i + '][title]'" x-model="c.title" placeholder="Charge name (e.g. Service, Transport)">
  <input type="number" step="0.01" min="0" :name="'charges[' + i + '][amount]'" x-model="c.amount" placeholder="Amount" style="max-width:10rem">
  <button type="button" class="btn sm danger" @click="charges.splice(i, 1)" aria-label="Remove charge">&times;</button></div></template>
<button type="button" class="btn sm outline" @click="charges.push({ title: '', amount: '' })" x-show="charges.length < 10">+ Add charge</button>
<div class="adm-grid c3" style="margin-top:1rem">
  <div><label class="f">Discount (PKR)</label><input type="number" step="0.01" min="0" name="discount" x-model="discount" placeholder="0"></div>
  <div><label class="f">Advance payment (PKR)</label><input type="number" step="0.01" min="0" name="advance" x-model="advance" placeholder="0"></div>
</div>
<div class="adm-card" style="margin:1rem 0 0;border-top-color:var(--navy)"><dl class="adm-kv" style="grid-template-columns:12rem 1fr">
  <dt>Subtotal (rate x guests)</dt><dd x-text="fmt(subtotal())"></dd><dt>Additional charges</dt><dd x-text="fmt(chargesTotal())"></dd><dt>Discount</dt><dd x-text="'- ' + fmt(num(discount))"></dd>
  <dt><b>Total quotation</b></dt><dd><b x-text="fmt(total())"></b></dd><dt>Advance payment</dt><dd x-text="fmt(num(advance))"></dd><dt><b>Remaining balance</b></dt><dd><b x-text="fmt(balance())"></b></dd></dl>
  <p class="err" x-show="total() < 0 || balance() < 0">The discount or advance is too large.</p></div>
<div style="margin-top:.8rem"><label class="f">Quotation notes (shown to the customer)</label><textarea name="admin_notes" rows="2">{{ old('admin_notes') }}</textarea></div>
<div class="adm-actions" style="margin-top:.8rem"><button class="btn" onclick="return confirm('Save this quotation and send it to the customer?')">Calculate, save &amp; send quotation</button></div>
</form></div>
@endif

@if($latest && !$closed && !$locked)
<div class="adm-card" id="confirm"><h2>Confirm booking</h2>
<form method="POST" action="{{ route('admin.bookings.confirm', $booking) }}" onsubmit="return confirm('Confirm this booking? The customer will be notified by email if an address is on file.')">@csrf
<label class="chk"><input type="checkbox" name="customer_accepted" value="1" required> The customer has accepted the quotation {{ $latest->reference }}</label>
<div style="margin-top:.6rem"><label class="f">Note (optional)</label><input name="note" maxlength="255"></div>
<div class="adm-actions" style="margin-top:.8rem"><button class="btn ok">Confirm booking</button></div></form></div>
@endif

@if($booking->quotations->isNotEmpty())
<div class="adm-card"><h2>Quotations</h2><div class="adm-tablewrap"><table><tr><th>Reference</th><th>Per head</th><th>Guests</th><th>Charges</th><th>Discount</th><th>Total</th><th>Advance</th><th>Balance</th><th>Valid until</th><th></th></tr>
@foreach($booking->quotations as $q)<tr><td>{{ $q->reference }}@if($q->admin_notes)<br><span class="muted">{{ $q->admin_notes }}</span>@endif</td><td>{{ $q->per_head_rate !== null ? $money($q->per_head_rate) : '-' }}</td><td>{{ $q->guest_quantity ?? '-' }}</td>
<td>{{ $q->charges_total !== null ? $money($q->charges_total) : '-' }}</td><td>{{ $q->discount !== null ? $money($q->discount) : '-' }}</td><td><b>{{ $money($q->total) }}</b></td>
<td>{{ $q->advance_amount !== null ? $money($q->advance_amount) : '-' }}</td><td>{{ $q->balance !== null ? $money($q->balance) : '-' }}</td>
<td>{{ $q->valid_until?->format('d M Y') }}</td><td><a href="{{ $links[$q->id] }}">PDF</a></td></tr>@endforeach</table></div></div>
@endif

@if($latest || in_array($booking->status, ['confirmed', 'cancelled'], true))
<div class="adm-card"><h2>Send to customer on WhatsApp</h2>
<p class="muted">These buttons open WhatsApp with the message ready. You press Send yourself, so the site cannot confirm that it was delivered.</p>
<div class="adm-actions">
@if($latest)<form method="POST" action="{{ route('admin.bookings.whatsapp', [$booking, 'quotation']) }}" target="_blank">@csrf<button class="btn wa">WhatsApp: quotation</button></form>@endif
@if($booking->status === 'confirmed')<form method="POST" action="{{ route('admin.bookings.whatsapp', [$booking, 'confirmed']) }}" target="_blank">@csrf<button class="btn wa">WhatsApp: confirmation</button></form>@endif
@if($booking->status === 'cancelled')<form method="POST" action="{{ route('admin.bookings.whatsapp', [$booking, 'cancelled']) }}" target="_blank">@csrf<button class="btn wa">WhatsApp: cancellation</button></form>@endif
</div></div>
@endif

<div class="adm-card"><h2>Payments</h2>
@forelse($invoices as $inv)<div class="adm-row"><a href="{{ route('admin.invoices.show', $inv) }}"><b>{{ $inv->number }}</b></a><span>Total {{ $money($inv->total) }}</span><span>Paid {{ $money($inv->paidAmount()) }}</span><span class="badge {{ $inv->paymentStatus() === 'paid' ? 'ok' : 'warn' }}">{{ strtoupper($inv->paymentStatus()) }}</span></div>@empty
<p class="muted" style="margin:0 0 .6rem">No invoice or payment has been recorded for this booking.</p>@endforelse
@if($booking->quotations->isNotEmpty() && $invoices->isEmpty())<form method="POST" action="{{ route('admin.invoices.store', $booking) }}">@csrf<button class="btn navy">Create invoice</button></form>@endif</div>

@if(!$closed)
<div class="adm-card" id="cancel"><h2>Cancel booking</h2>
<form method="POST" action="{{ route('admin.bookings.cancel', $booking) }}" onsubmit="return confirm('Cancel this booking? This notifies the customer and cannot be undone.')">@csrf
<label class="f">Cancellation reason (saved and sent to the customer) *</label><input type="text" name="reason" required maxlength="500" value="{{ old('reason') }}">
<div class="adm-actions" style="margin-top:.6rem"><button class="btn danger">Cancel booking</button></div></form></div>
@endif

<div class="adm-grid c2">
<div class="adm-card"><h2>Booking history</h2>
@forelse($booking->history as $h)<p style="margin:.3rem 0"><span class="muted">{{ $h->created_at->format('d M Y H:i') }}</span> &middot; <b>{{ $h->from_status ? \App\Models\Booking::label($h->from_status) . ' → ' : '' }}{{ \App\Models\Booking::label($h->to_status) }}</b>
 &middot; <span class="muted">{{ $h->user_id ? ($users[$h->user_id] ?? 'Admin') : 'Customer / system' }}</span>@if($h->note)<br><span class="muted">{{ $h->note }}</span>@endif</p>@empty<p class="muted">No history.</p>@endforelse</div>
<div class="adm-card"><h2>Notifications</h2>
@forelse($notices as $n)<p style="margin:.3rem 0"><span class="muted">{{ $n->created_at->format('d M H:i') }}</span> &middot; {{ $n->channel }} &middot; {{ str_replace('booking_', '', $n->type) }} &middot; <b>{{ str_replace('_', ' ', $n->status) }}</b>@if($n->error)<br><span class="err">{{ $n->error }}</span>@endif</p>@empty<p class="muted">Nothing sent yet.</p>@endforelse
<p class="muted" style="margin-top:.6rem">"queued" = waiting for the mail queue. "sent" = accepted by the mail server. "logged only" = mail is set to log, nothing was delivered. "link prepared" = WhatsApp link opened by admin.</p></div>
</div>

@if(!$closed)
<div class="adm-card"><h2>Other status updates</h2>
<form method="POST" action="{{ route('admin.bookings.status', $booking) }}" class="adm-actions">@csrf
<select name="status" style="max-width:14rem">@foreach(['under_review', 'awaiting_customer', 'awaiting_payment', 'in_preparation', 'rejected'] as $s)<option value="{{ $s }}">{{ \App\Models\Booking::label($s) }}</option>@endforeach</select>
<input name="note" placeholder="Note (optional)" style="max-width:18rem"><button class="btn outline">Update</button></form>
@if($booking->booking_type !== 'menu')<div class="adm-actions" style="margin-top:.8rem"><form method="POST" action="{{ route('admin.bookings.quotation', $booking) }}">@csrf<button class="btn outline">Issue quotation (priced order)</button></form></div>@endif</div>
@endif

<script>
function quoteForm(init) {
  return {
    guests: init.guests, rate: init.rate, charges: init.charges, discount: init.discount, advance: init.advance,
    num(v) { v = parseFloat(v); return isNaN(v) ? 0 : v; },
    r2(v) { return Math.round(v * 100) / 100; },
    subtotal() { return this.r2(this.num(this.rate) * this.guests); },
    chargesTotal() { return this.r2(this.charges.reduce((s, c) => s + this.num(c.amount), 0)); },
    total() { return this.r2(this.subtotal() + this.chargesTotal() - this.num(this.discount)); },
    balance() { return this.r2(this.total() - this.num(this.advance)); },
    fmt(v) { return 'Rs. ' + v.toLocaleString('en-PK', { minimumFractionDigits: 0, maximumFractionDigits: 2 }); }
  };
}
</script>
</div></x-app-layout>
