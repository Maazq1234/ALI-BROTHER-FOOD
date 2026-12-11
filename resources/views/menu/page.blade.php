@extends('layouts.public')
@section('title', 'Our Catering Menu | Ali Brother Foods')
@section('desc', 'Single Dish Menu and Multiple Dish Menu catering for weddings and events. Choose your dishes and request a per-head quotation.')
@section('content')
@php
  $rateLine = fn ($r) => $r ? \App\Services\MenuPricing::money($r) . ' per head' : 'Price will be provided after admin review.';
  $cfg['old']['f'] = ['name' => old('name'), 'phone' => old('phone'), 'event_type' => old('event_type', 'Wedding'), 'event_date' => old('event_date'), 'event_time' => old('event_time'),
    'guests' => old('guests'), 'location' => old('location')];
  $missing = collect($single)->filter(fn ($s) => $s['dishes']->isEmpty())->pluck('label')->all();
@endphp
<style>
.mn-box{background:var(--card);border:1px solid var(--line);border-top:3px solid var(--gold);border-radius:1rem;padding:1.25rem;box-shadow:var(--shadow)}
.mn-head{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem}
.mn-head h2{margin:0}.mn-head h2::after{display:none!important}
.mn-rate{display:inline-block;margin:.4rem 0 0;padding:.25rem .9rem;border-radius:9999px;background:rgb(var(--gold-rgb)/.18);color:var(--ink);font-weight:600;font-size:.9rem}
.mn-note{margin:.75rem 0;padding:.7rem 1rem;border-radius:.7rem;background:rgb(var(--gold-rgb)/.15);border:1px solid rgb(var(--gold-rgb)/.6);color:var(--fg);font-weight:500}
.mn-slot{margin-top:1.25rem}.mn-slot h3{margin:0 0 .5rem;font-size:1.15rem}.mn-slot h3 small{font-family:Poppins,sans-serif;font-weight:500;color:var(--ink);font-size:.8rem;margin-left:.4rem}
.mn-grid{display:grid;gap:.5rem;grid-template-columns:repeat(auto-fill,minmax(15rem,1fr))}
.mn-opt{display:flex;align-items:center;gap:.65rem;border:1px solid var(--line);border-radius:.7rem;padding:.5rem .75rem;background:#fff;cursor:pointer;transition:border-color .2s,background-color .2s;min-width:0}
.mn-opt:hover{border-color:var(--gold)}.mn-opt.on{border-color:var(--gold);background:rgb(var(--gold-rgb)/.16)}
.mn-opt input{accent-color:var(--green);flex:none;width:1.1rem;height:1.1rem}.mn-opt span{overflow-wrap:anywhere}
.mn-opt img{width:2.6rem;height:2.6rem;object-fit:cover;border-radius:.5rem;flex:none}
.mn-sel{margin:.6rem 0 0;font-size:.88rem;color:var(--ink);font-weight:600}
.mn-toggle{border:1px solid var(--green);background:var(--green);color:#fff;border-radius:9999px;padding:.5rem 1.4rem;font:600 .9rem Poppins,sans-serif;cursor:pointer}.mn-toggle:hover{background:var(--green-deep)}
.mn-types{display:flex;flex-wrap:wrap;gap:.6rem}.mn-type{border:1px solid var(--green);border-radius:9999px;padding:.5rem 1.2rem;cursor:pointer;font-weight:600;font-size:.9rem;color:var(--green);background:#fff}.mn-type.on{background:var(--green);color:#fff}
.mn-chip{display:inline-flex;align-items:center;gap:.4rem;border:1px solid var(--line);background:#fff;border-radius:9999px;padding:.2rem .75rem;font-size:.85rem}.mn-chip button{border:0;background:none;color:var(--err);cursor:pointer;font-size:1.1rem;line-height:1}
.mn-in{width:100%;box-sizing:border-box;background:#fff;color:var(--fg);border:1px solid #DCE2EA;border-radius:.6rem;padding:.6rem .8rem;font:inherit}.mn-in:focus{outline:2px solid var(--gold);border-color:var(--gold)}
.mn-form label.f{display:block;font-size:.85rem;color:var(--head);font-weight:500}
.mn-fields{display:grid;gap:1rem;grid-template-columns:repeat(auto-fit,minmax(15rem,1fr))}.mn-fields .full{grid-column:1/-1}
.mn-err{border:1px solid #F3B6B0;background:#FDECEA;color:var(--err);border-radius:.7rem;padding:.7rem 1rem;font-size:.9rem}.mn-err ul{margin:0;padding-left:1.2rem}
.mn-sum dl{display:grid;grid-template-columns:8rem 1fr;gap:.2rem .8rem;margin:.5rem 0 0}.mn-sum dt{color:var(--muted);font-size:.85rem}.mn-sum dd{margin:0}
@media(max-width:560px){.mn-sum dl{grid-template-columns:1fr}}
</style>
<div x-data="menuBuilder(@js($cfg))">

<section class="relative isolate overflow-hidden" style="background:#142B4A">
  @if($hero)<img src="{{ asset('storage/'.$hero) }}" alt="" class="absolute inset-0 -z-10 h-full w-full object-cover" style="opacity:.35">@endif
  <div class="max-w-4xl mx-auto px-4 text-center">
    <h1 class="serif">Our Catering Menu</h1>
    <p class="lead" style="color:#D5DDEA">Choose the Single Dish Menu or build your own Multiple Dish Menu. We review your selection and send a per-head quotation.</p>
    <div class="hero-actions">
      <a href="#single-menu" @click="openSingle = true" class="btn-primary">Single Dish Menu</a>
      <a href="#multiple-menu" class="btn-outline">Multiple Dish Menu</a>
    </div>
  </div>
</section>

@if($packages->isNotEmpty())
<section id="packages" class="max-w-6xl mx-auto px-4 pt-16 scroll-mt-20">
  <h2 class="serif text-3xl text-yellow-500 text-center">Wedding Packages</h2>
  <p class="pkg-intro">Start from a ready-made menu, then adjust it in the Multiple Dish Menu. The final dishes and price are confirmed in your quotation.</p>
  <div class="mt-8 grid gap-6 md:grid-cols-2">
  @foreach($packages as $p)
    <article class="group rounded-2xl overflow-hidden border border-yellow-600/30 bg-neutral-900 flex flex-col">
      <div class="aspect-[16/9] bg-neutral-800 overflow-hidden">
        @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->t('name') }}" loading="lazy" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
        @else<div class="h-full grid place-items-center serif text-3xl">{{ $p->t('name') }}</div>@endif
      </div>
      <div class="p-5 flex-1 flex flex-col">
        <h3 class="serif text-2xl text-yellow-400">{{ $p->t('name') }}</h3>
        <p class="mt-2 text-sm">{{ $p->t('description') }}</p>
        <ul class="pkg-incl">@foreach($groups[$p->id] as $secId => $ds)<li><span>{{ $secs[$secId]->t('name') }}</span><span>{{ $ds->count() }} {{ $ds->count() === 1 ? 'item' : 'items' }}</span></li>@endforeach</ul>
        <div class="mt-4 flex flex-wrap gap-2">
          <a href="#pkg-{{ $p->id }}" class="btn-outline">View full menu</a>
          <button type="button" @click="setPkg({{ $p->id }}); document.getElementById('booking').scrollIntoView({behavior:'smooth'})" class="btn-primary">Book this menu</button>
        </div>
      </div>
    </article>
  @endforeach
  </div>
</section>
@foreach($packages as $p)
<section id="pkg-{{ $p->id }}" class="max-w-6xl mx-auto px-4 pt-16 scroll-mt-20">
  <div class="flex items-center gap-4"><h2 class="serif text-2xl text-yellow-500">{{ $p->t('name') }}</h2><span class="flex-1 h-px bg-yellow-600/30"></span></div>
  <p class="mt-2 text-sm">The final contents of your menu are confirmed in your quotation.</p>
  <div class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
    @php $i = 0; @endphp
    @foreach($groups[$p->id] as $secId => $ds)
    <div class="rounded-xl border border-neutral-800 bg-neutral-900/50 p-4">
      <h3 class="text-yellow-500 font-semibold mb-2">{{ chr(65 + $i++) }}. {{ $secs[$secId]->t('name') }}</h3>
      <ul>@foreach($ds as $d)<li class="py-1 border-b border-neutral-800 last:border-0">{{ $d->t('name') }}</li>@endforeach</ul>
    </div>
    @endforeach
  </div>
</section>
@endforeach
@endif

<section id="single-menu" class="max-w-5xl mx-auto px-4 pt-20 scroll-mt-20">
  <div class="mn-box">
    <div class="mn-head"><div><h2 class="serif">SINGLE DISH MENU</h2><span class="mn-rate">{{ $rateLine($rates['single']) }}</span></div>
      <button type="button" class="mn-toggle" @click="openSingle = !openSingle" :aria-expanded="openSingle"><span x-text="openSingle ? 'Hide menu' : 'Open menu'"></span></button></div>
    <div x-show="openSingle" x-cloak x-transition>
      <p class="mn-note">Please select ONLY ONE item from each category: Rice, Qorma, Sweet, Drinks and Bread.</p>
      @if(!$singleReady)<div class="mn-err" style="margin-bottom:1rem">The Single Dish Menu is still being set up ({{ implode(', ', $missing) }} {{ count($missing) === 1 ? 'has' : 'have' }} no dishes yet). Please use the Multiple Dish Menu or contact us.</div>@endif
      @foreach($single as $key => $s)
      <div class="mn-slot">
        <h3 class="serif">{{ $loop->iteration }}. {{ $s['label'] }} <small>Select exactly ONE</small></h3>
        <div class="mn-grid">
        @forelse($s['dishes'] as $d)
          <label class="mn-opt" :class="{ on: single['{{ $key }}'] === {{ $d->id }} }">
            <input type="radio" name="single_{{ $key }}" :checked="single['{{ $key }}'] === {{ $d->id }}" @change="pickSingle('{{ $key }}', {{ $d->id }})">
            @if($d->image)<img src="{{ asset('storage/'.$d->image) }}" alt="" loading="lazy">@endif<span>{{ $d->t('name') }}</span>
          </label>
        @empty<p class="muted">No dishes available in this category yet.</p>@endforelse
        </div>
        <p class="mn-sel" x-show="single['{{ $key }}']">Selected: <span x-text="names[single['{{ $key }}']] ? names[single['{{ $key }}']].n : ''"></span></p>
      </div>
      @endforeach
      <div class="hero-actions" style="justify-content:flex-start"><button type="button" class="btn-primary" @click="type = 'single'; document.getElementById('booking').scrollIntoView({behavior:'smooth'})">Continue with Single Dish Menu</button></div>
    </div>
  </div>
</section>

<section id="multiple-menu" class="max-w-6xl mx-auto px-4 pt-20 scroll-mt-20">
  <div class="mn-head" style="justify-content:center;text-align:center"><div><h2 class="serif text-3xl" style="margin:0">MULTIPLE DISH MENU</h2><span class="mn-rate">{{ $rateLine($rates['multiple']) }}</span></div></div>
  <p class="mn-note" style="text-align:center;max-width:46rem;margin:1rem auto">CHOOSE YOUR OWN MENU – Select the dishes you want for your event and create your customized catering menu.</p>
  <div class="chipbar">
    @foreach($sections as $s)<a href="#sec-{{ $s->id }}" class="chip" :class="{ 'chip-active': cat === 'sec-{{ $s->id }}' }">{{ $s->t('name') }}</a>@endforeach
  </div>
  <div class="mt-8 space-y-8">
  @forelse($sections as $s)
    <div>
      <div id="sec-{{ $s->id }}" class="flex items-center gap-4 mb-3"><h3 class="serif text-xl text-yellow-500">{{ $s->t('name') }}</h3><span class="flex-1 h-px bg-yellow-600/30"></span></div>
      <div class="mn-grid">
      @foreach($dishes[$s->id] as $d)
        <label class="mn-opt" :class="{ on: type === 'multiple' && multi.includes({{ $d->id }}) }">
          <input type="checkbox" :checked="type === 'multiple' && multi.includes({{ $d->id }})" @change="toggleMulti({{ $d->id }})">
          @if($d->image)<img src="{{ asset('storage/'.$d->image) }}" alt="" loading="lazy">@endif<span>{{ $d->t('name') }}</span>
        </label>
      @endforeach
      </div>
    </div>
  @empty<p class="text-center">The menu is being prepared. Please contact us.</p>@endforelse
  </div>
  <div class="hero-actions"><button type="button" class="btn-primary" @click="type = 'multiple'; document.getElementById('booking').scrollIntoView({behavior:'smooth'})">Continue with my own menu</button></div>
</section>

<section id="booking" class="max-w-4xl mx-auto px-4 pt-20 scroll-mt-20">
  <h2 class="serif text-3xl text-yellow-500 text-center">Request Your Booking</h2>
  <p class="text-center mt-2" style="margin-inline:auto">Your request is not a confirmed booking. We review your menu and send a per-head quotation.</p>
  <form method="POST" action="{{ route('menu.book') }}" class="mn-form mt-8 space-y-6" @submit="validate($event)" novalidate>
    @csrf
    <input type="hidden" name="nonce" value="{{ Str::random(16) }}">
    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off">
    <input type="hidden" name="menu_type" :value="type ?? ''">
    <input type="hidden" name="package_id" :value="type === 'multiple' && pkg ? pkg : ''">
    <template x-for="id in picked()" :key="id"><input type="hidden" name="dishes[]" :value="id"></template>

    <div class="mn-err" x-show="clientErrors.length" x-cloak><ul><template x-for="e in clientErrors" :key="e"><li x-text="e"></li></template></ul></div>
    @if($errors->any())<div class="mn-err"><ul>@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

    <div class="mn-box"><h3 class="serif" style="margin:0 0 .6rem">1. Menu type</h3>
      <div class="mn-types">
        <button type="button" class="mn-type" :class="{ on: type === 'single' }" @click="type = 'single'">Single Dish Menu</button>
        <button type="button" class="mn-type" :class="{ on: type === 'multiple' }" @click="type = 'multiple'">Multiple Dish Menu</button>
      </div>
      <p class="muted" x-show="!type" style="margin:.6rem 0 0">Choose a menu type, then pick your dishes above.</p>
    </div>

    <div class="mn-box"><h3 class="serif" style="margin:0 0 .6rem">2. Your selected dishes (<span x-text="picked().length"></span>)</h3>
      <p x-show="picked().length === 0" class="muted" style="margin:0">Nothing selected yet. Pick dishes in the menu above.</p>
      <template x-for="(list, sec) in grouped()" :key="sec"><div style="margin-bottom:.7rem">
        <p style="margin:0;font-weight:600;color:var(--ink)" x-text="sec"></p>
        <div style="display:flex;flex-wrap:wrap;gap:.4rem;margin-top:.3rem"><template x-for="item in list" :key="item.id"><span class="mn-chip"><span x-text="item.n"></span><button type="button" @click="remove(item.id)" aria-label="Remove">&times;</button></span></template></div>
      </div></template>
    </div>

    <div class="mn-box"><h3 class="serif" style="margin:0 0 .8rem">3. Your details and event</h3>
      <div class="mn-fields">
        <label class="f">Customer name *<input name="name" required class="mn-in" x-model="f.name" autocomplete="name"></label>
        <label class="f">Mobile / WhatsApp number *<input name="phone" required class="mn-in" x-model="f.phone" autocomplete="tel"></label>
        <label class="f">Email (optional)<input type="email" name="email" class="mn-in" value="{{ old('email') }}"></label>
        <label class="f">Event type *<select name="event_type" required class="mn-in" x-model="f.event_type">@foreach(['Wedding','Barat','Walima','Mehndi','Birthday','Corporate event','Family gathering','Other'] as $t)<option value="{{ $t }}">{{ $t }}</option>@endforeach</select></label>
        <label class="f">Event date *<input type="date" name="event_date" required min="{{ now()->addDay()->toDateString() }}" class="mn-in" x-model="f.event_date"></label>
        <label class="f">Event time *<input type="time" name="event_time" required class="mn-in" x-model="f.event_time"></label>
        <label class="f">Number of guests *<input type="number" min="1" name="guests" required class="mn-in" x-model="f.guests"></label>
        <label class="f full">Event location / address *<input name="location" required class="mn-in" x-model="f.location"></label>
        <label class="f full">Additional instructions<textarea name="notes" rows="3" class="mn-in">{{ old('notes') }}</textarea></label>
      </div>
    </div>

    <div class="mn-box mn-sum"><h3 class="serif" style="margin:0">4. Booking summary</h3>
      <dl>
        <dt>Menu type</dt><dd x-text="type === 'single' ? 'Single Dish Menu' : (type === 'multiple' ? 'Multiple Dish Menu' : 'Not chosen yet')"></dd>
        <dt>Dishes</dt><dd x-text="picked().length + ' selected'"></dd>
        <dt>Customer</dt><dd x-text="(f.name || '-') + ' · ' + (f.phone || '-')"></dd>
        <dt>Event</dt><dd x-text="(f.event_type || '-') + ' · ' + (f.event_date || 'date?') + ' ' + (f.event_time || '')"></dd>
        <dt>Guests</dt><dd x-text="f.guests || '-'"></dd>
        <dt>Location</dt><dd x-text="f.location || '-'"></dd>
        <dt>Price</dt><dd>@php $pr = fn ($r) => $r ? \App\Services\MenuPricing::money($r) . ' per head (default; your quotation is confirmed after admin review)' : 'Price will be provided after admin review.'; @endphp
          <span x-show="type === 'single'">{{ $pr($rates['single']) }}</span><span x-show="type === 'multiple'">{{ $pr($rates['multiple']) }}</span><span x-show="!type">Choose a menu type to see the price note.</span></dd>
      </dl>
    </div>

    <label class="flex items-start gap-2 text-sm"><input type="checkbox" name="accept_terms" value="1" class="mt-1 accent-yellow-600"><span>I understand this is a request, not a confirmed booking. The final menu and price are confirmed in the quotation.</span></label>
    <div class="form-actions" style="justify-content:flex-start"><button class="btn-primary">Submit Booking Request</button></div>
  </form>
</section>
</div>

<script>
function menuBuilder(cfg) {
  return {
    cat: null, openSingle: cfg.old.type === 'single', type: cfg.old.type || null, pkg: cfg.old.pkg || null,
    single: {}, multi: cfg.old.type === 'multiple' ? cfg.old.dishes.slice() : [],
    pk: cfg.packages, names: cfg.names, slots: cfg.slots, slotOf: cfg.slotOf, f: cfg.old.f, clientErrors: [],
    init() {
      if (cfg.old.type === 'single') cfg.old.dishes.forEach(id => { const s = this.slotOf[id]; if (s) this.single[s] = id; });
      const io = new IntersectionObserver(es => { es.forEach(e => { if (e.isIntersecting) this.cat = e.target.id; }); }, { rootMargin: '-35% 0px -55% 0px' });
      document.querySelectorAll('[id^=sec-]').forEach(el => io.observe(el));
    },
    pickSingle(slot, id) { this.single = Object.assign({}, this.single, { [slot]: id }); this.type = 'single'; },
    toggleMulti(id) { this.type = 'multiple'; this.multi = this.multi.includes(id) ? this.multi.filter(x => x !== id) : this.multi.concat([id]); },
    setPkg(id) { this.pkg = id; this.type = 'multiple'; if (id) this.multi = Array.from(new Set(this.pk[id] || [])); },
    picked() { return this.type === 'single' ? Object.values(this.single) : (this.type === 'multiple' ? this.multi : []); },
    remove(id) {
      if (this.type === 'single') { const s = this.slotOf[id]; const c = Object.assign({}, this.single); delete c[s]; this.single = c; }
      else this.multi = this.multi.filter(x => x !== id);
    },
    grouped() {
      const g = {};
      this.picked().forEach(id => { const n = this.names[id]; if (!n) return; const sec = this.type === 'single' ? (this.slots[this.slotOf[id]] || n.s) : n.s; (g[sec] = g[sec] || []).push({ id: id, n: n.n }); });
      return g;
    },
    validate(ev) {
      const e = [];
      if (!this.type) e.push('Please choose the Single Dish Menu or the Multiple Dish Menu.');
      if (this.type === 'single') {
        Object.keys(this.slots).forEach(k => { if (!this.single[k]) e.push('Please select one item from ' + this.slots[k] + '.'); });
      }
      if (this.type === 'multiple' && this.multi.length === 0 && !this.pkg) e.push('Please choose at least one dish for your menu.');
      this.clientErrors = e;
      if (e.length) { ev.preventDefault(); setTimeout(() => document.getElementById('booking').scrollIntoView({ behavior: 'smooth' }), 0); }
    }
  };
}
</script>
@endsection
