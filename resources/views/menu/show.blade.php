@extends('layouts.public')
@section('title', $item->t('title').' | Ali Brother Foods')
@section('desc', $item->t('short_description'))
@section('content')
<div class="grid md:grid-cols-2 gap-6" x-data="est()">
  <div>@if($item->main_image)<img src="{{ asset('storage/'.$item->main_image) }}" alt="{{ $item->t('title') }}" class="rounded-lg w-full">@endif
  @foreach($item->images as $im)<img src="{{ asset('storage/'.$im->path) }}" alt="{{ $im->alt ?? $item->t('title') }}" loading="lazy" class="inline-block h-20 mt-2 rounded">@endforeach</div>
  <div>
    <h1 class="text-3xl text-yellow-500">{{ $item->t('title') }}</h1>
    <p class="mt-2">{{ $item->t('description') }}</p>
    @if($item->t('ingredients'))<h3 class="mt-4 text-yellow-500">Ingredients</h3><p>{{ $item->t('ingredients') }}</p>@endif
    @if($item->t('allergens'))<h3 class="mt-4 text-yellow-500">Allergens</h3><p>{{ $item->t('allergens') }}</p>@endif

    @unless($item->quote_only || $item->priceOptions->isEmpty())
    <div class="mt-6 space-y-3 border border-yellow-600/40 rounded p-4">
      <select x-model="opt" @change="go()" class="w-full bg-neutral-900 border border-yellow-600/40 rounded p-2">
        @foreach($item->priceOptions->where('is_available', true) as $o)
          <option value="{{ $o->id }}" data-min="{{ $o->min_qty+0 }}">Rs. {{ number_format($o->unit_price) }} / {{ $o->unit_label }} (min {{ $o->min_qty+0 }}, step {{ $o->qty_step+0 }})</option>
        @endforeach</select>
      <input type="number" step="any" x-model="qty" @input.debounce.400ms="go()" class="w-full bg-neutral-900 border border-yellow-600/40 rounded p-2" aria-label="Quantity">
      <p x-show="err" x-text="err" class="text-red-400"></p>
      <template x-if="r"><div>
        <template x-for="l in r.lines"><p><span x-text="l.title"></span>: <span x-text="l.qty"></span> × Rs. <span x-text="l.unit_price"></span> = Rs. <span x-text="l.line_total"></span></p></template>
        <template x-for="c in r.charges"><p><span x-text="c.title"></span>: Rs. <span x-text="c.amount"></span></p></template>
        <p class="text-yellow-500 text-xl">Estimated total: Rs. <span x-text="r.total"></span></p>
        <p class="text-sm opacity-70">Estimate only. Final price is confirmed in your quotation.</p>
        <a :href="wa()" target="_blank" rel="noopener" class="inline-block mt-2 bg-yellow-600 text-black px-4 py-2 rounded">Ask on WhatsApp</a>
      </div></template>
    </div>
    @else<a href="{{ $wa }}?text={{ rawurlencode('Quote request: '.$item->t('title')) }}" class="inline-block mt-6 bg-yellow-600 text-black px-4 py-2 rounded">Request a quote</a>@endunless
  </div>
</div>
<script>
function est(){return{opt:{{ $item->priceOptions->first()->id ?? 0 }},qty:{{ $item->priceOptions->first()->min_qty ?? 1 }}+0,r:null,err:'',
 async go(){const x=await fetch('{{ route('estimate') }}',{method:'POST',headers:{'Content-Type':'application/json','Accept':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}'},body:JSON.stringify({price_option_id:this.opt,qty:this.qty})});
  const j=await x.json(); if(x.ok){this.r=j;this.err=''}else{this.r=null;this.err=j.error||'Invalid quantity'}},
 wa(){return '{{ $wa }}?text='+encodeURIComponent('{{ addslashes($item->t('title')) }} x '+this.qty+(this.r?' (est. Rs. '+this.r.total+')':''))},
 init(){this.go()}}}
</script>
@endsection
