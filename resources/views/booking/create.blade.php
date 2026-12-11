@extends('layouts.public')
@section('content')
<form method="POST" action="{{ route('booking.store') }}" class="max-w-2xl mx-auto space-y-3" x-data="{items:[{price_option_id:'',qty:1}]}">
  @csrf <input type="hidden" name="nonce" value="{{ Str::random(16) }}">
  <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
  @if($errors->any())<ul class="text-red-400">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>@endif
  @php $in='w-full bg-neutral-900 border border-yellow-600/40 rounded p-2'; @endphp
  <label>Name <input name="name" required class="{{ $in }}" value="{{ old('name') }}"></label>
  <label>Phone <input name="phone" required class="{{ $in }}" value="{{ old('phone') }}"></label>
  <label>Email (optional) <input type="email" name="email" class="{{ $in }}" value="{{ old('email') }}"></label>
  <label>Event type <input name="event_type" required class="{{ $in }}" value="{{ old('event_type') }}"></label>
  <label>Event date <input type="date" name="event_date" required class="{{ $in }}" value="{{ old('event_date') }}"></label>
  <label>Start time <input type="time" name="event_time" class="{{ $in }}"></label>
  <label>Location <input name="location" required class="{{ $in }}" value="{{ old('location') }}"></label>
  <label>Guests <input type="number" name="guests" class="{{ $in }}" value="{{ old('guests') }}"></label>
  <fieldset><legend class="text-yellow-500">Items</legend>
    <template x-for="(it,i) in items"><div class="flex gap-2 mb-2">
      <select :name="`items[${i}][price_option_id]`" required class="{{ $in }}"><option value="">Choose…</option>
      @foreach(\App\Models\PriceOption::with('foodItem')->where('is_available',true)->whereHas('foodItem',fn($q)=>$q->public()->where('quote_only',false))->get() as $o)
        <option value="{{ $o->id }}">{{ $o->foodItem->t('title') }}: Rs. {{ number_format($o->unit_price) }} / {{ $o->unit_label }}</option>@endforeach</select>
      <input type="number" step="any" :name="`items[${i}][qty]`" x-model="it.qty" class="{{ $in }} w-28"></div></template>
    <button type="button" @click="items.push({price_option_id:'',qty:1})" class="text-yellow-500">+ Add item</button></fieldset>
  <label>Special requests <textarea name="notes" class="{{ $in }}">{{ old('notes') }}</textarea></label>
  <label><input type="checkbox" name="accept_terms" value="1"> I accept the booking terms</label>
  <button class="bg-yellow-600 text-black font-semibold px-5 py-2 rounded">Submit request</button>
  <p class="text-sm opacity-70">This is a request, not a confirmed booking. We will send you a quotation.</p>
</form>
@endsection
