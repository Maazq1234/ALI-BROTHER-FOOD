@extends('layouts.public')
@section('content')
@php $heroImg = \App\Models\Setting::get('home_hero_image') ?: \App\Models\Setting::get('menu_hero_image'); @endphp
<section class="hero" style="background-color:#0E2038;@if($heroImg)background-image:linear-gradient(rgba(14,32,56,.72),rgba(14,32,56,.84)),url('{{ asset('storage/'.$heroImg) }}');background-size:cover;background-position:center;@endif">
  <div class="max-w-4xl mx-auto px-4 text-center">
    <span class="eyebrow">Ali Brother Foods</span>
    <h1>Making Every Occasion Extraordinary</h1>
    <p class="lead">Ali Brother Foods brings fresh, generous catering to weddings, family gatherings, corporate events and bulk orders, made with care.</p>
    <div class="hero-actions">
      <a href="{{ route('menu') }}" class="bg-yellow-600 hover:bg-yellow-500 text-black px-6 py-3 rounded-full">Explore Our Menu</a>
      <a href="{{ route('booking.create') }}" class="border border-yellow-600 text-yellow-400 px-6 py-3 rounded-full">Book Your Event</a>
    </div>
  </div>
</section>

@php
  $aboutText = \App\Models\Setting::get('about_text');
  $aboutImg = \App\Models\Setting::get('about_image') ?: (\Illuminate\Support\Facades\Storage::disk('public')->exists('gallery/outdoor-catering-trays.jpg') ? 'gallery/outdoor-catering-trays.jpg' : null);
@endphp
<section class="max-w-6xl mx-auto px-4" id="about">
  <div class="about-grid">
    @if($aboutImg)<div class="about-img"><img src="{{ asset('storage/'.$aboutImg) }}" alt="Ali Brother Foods catering" loading="lazy"></div>@endif
    <div>
      <span class="eyebrow-left">About us</span>
      <h2>About Ali Brother Foods</h2>
      <p>{{ $aboutText ?: 'Ali Brother Foods prepares fresh food and catering for weddings, family gatherings, corporate events and bulk orders. Tell us your date and guest count, and we will send you a quotation.' }}</p>
      <ul class="about-points"><li>Weddings and family events</li><li>Corporate events and bulk orders</li><li>Custom menus with a quotation after your request</li></ul>
      <a href="{{ route('about') }}" class="btn-outline-gold">Learn More</a>
    </div>
  </div>
</section>

@php $mp = \App\Models\MenuPackage::where('is_active', true)->orderBy('sort_order')->limit(2)->get(); @endphp
@if($mp->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-16">
  <h2 class="serif text-3xl text-yellow-500 mb-6 text-center">Wedding Menus</h2>
  <div class="grid gap-5 md:grid-cols-2">
  @foreach($mp as $p)
    <a href="{{ route('menu') }}#pkg-{{ $p->id }}" class="group rounded-2xl overflow-hidden border border-yellow-600/30 bg-neutral-900 hover:border-yellow-500 transition">
      @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" alt="{{ $p->t('name') }}" loading="lazy" class="aspect-[16/9] w-full object-cover group-hover:scale-105 transition duration-500">@endif
      <div class="p-5"><h3 class="serif text-xl text-yellow-400">{{ $p->t('name') }}</h3><p class="text-sm opacity-70 mt-1">{{ $p->t('description') }}</p><span class="inline-block mt-3 text-yellow-500">View menu &rarr;</span></div>
    </a>
  @endforeach</div>
</section>
@endif
@if($featured->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-16">
  <h2 class="serif text-3xl text-yellow-500 mb-6">Featured dishes</h2>
  <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
  @foreach($featured as $i)
    <a href="{{ route('menu.show', $i->slug) }}" class="group block rounded-2xl overflow-hidden border border-yellow-600/30 bg-neutral-900 hover:border-yellow-500 transition">
      @if($i->main_image)<img src="{{ asset('storage/'.$i->main_image) }}" alt="{{ $i->t('title') }}" loading="lazy" class="h-48 w-full object-cover group-hover:scale-105 transition duration-500">
      @else<div class="h-48 grid place-items-center text-5xl bg-neutral-800">ðŸ›</div>@endif
      <div class="p-4"><h3 class="font-semibold text-lg">{{ $i->t('title') }}</h3>
      <p class="text-sm opacity-70 line-clamp-2">{{ $i->t('short_description') }}</p>
      <p class="mt-2 text-yellow-500 font-semibold">@if($i->quote_only || $i->priceOptions->isEmpty())Quotation only @else From Rs. {{ number_format($i->priceOptions->min('unit_price')) }} / {{ $i->priceOptions->sortBy('unit_price')->first()->unit_label }}@endif</p></div>
    </a>
  @endforeach</div>
</section>
@endif

@if($services->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-20">
  <h2 class="serif text-3xl text-yellow-500 mb-6">Our services</h2>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">@foreach($services as $x)
    <div class="rounded-2xl border border-yellow-600/30 p-5 bg-neutral-900"><h3 class="font-semibold">{{ $x->t('title') }}</h3><p class="text-sm opacity-70 mt-1 line-clamp-3">{{ $x->t('description') }}</p></div>@endforeach</div>
  <a class="inline-block mt-4 text-yellow-500 underline" href="{{ route('services') }}">All services</a>
</section>
@endif

@if($packages->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-20">
  <h2 class="serif text-3xl text-yellow-500 mb-6">Catering packages</h2>
  <div class="grid gap-5 md:grid-cols-3">@foreach($packages as $p)
    <div class="rounded-2xl border border-yellow-600/40 p-6 bg-gradient-to-b from-neutral-900 to-black"><h3 class="serif text-xl text-yellow-400">{{ $p->t('title') }}</h3>
      @if($p->serves)<p class="text-sm opacity-70">Serves about {{ $p->serves }}</p>@endif
      <p class="mt-2 text-2xl font-semibold">{{ $p->price ? 'Rs. '.number_format($p->price) : 'Quotation only' }}</p>
      <a href="{{ route('booking.create') }}" class="inline-block mt-4 bg-yellow-600 text-black font-semibold px-4 py-2 rounded-full">Request a quote</a></div>@endforeach</div>
</section>
@endif

@if($gallery->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-20">
  <h2 class="serif text-3xl text-yellow-500 mb-6">Gallery</h2>
  <div class="grid grid-cols-2 md:grid-cols-4 gap-3">@foreach($gallery as $g)<img src="{{ asset('storage/'.$g->path) }}" alt="{{ $g->alt ?? 'Ali Brother Foods' }}" loading="lazy" class="rounded-xl h-40 w-full object-cover">@endforeach</div>
</section>
@endif

@if($reviews->isNotEmpty())
<section class="max-w-6xl mx-auto px-4 mt-20">
  <h2 class="serif text-3xl text-yellow-500 mb-6">What customers say</h2>
  <div class="grid gap-4 md:grid-cols-3">@foreach($reviews as $r)
    <div class="rounded-2xl border border-yellow-600/30 p-5 bg-neutral-900"><p class="text-yellow-500">{{ str_repeat('â˜…', $r->rating) }}</p><p class="mt-2 text-sm">{{ $r->body }}</p><p class="mt-3 text-xs opacity-60">{{ $r->display_name }}</p></div>@endforeach</div>
</section>
@endif

@php $faqs = \App\Models\Faq::where('is_published', true)->orderBy('sort_order')->limit(4)->get(); @endphp
@if($faqs->isNotEmpty())
<section class="max-w-3xl mx-auto px-4 mt-20">
  <h2 class="serif text-3xl text-yellow-500 mb-6 text-center">Frequently asked questions</h2>
  @foreach($faqs as $f)
  <details class="group border border-yellow-600/30 rounded-xl bg-neutral-900/60 mb-3 p-4"><summary class="cursor-pointer font-medium list-none flex justify-between gap-4">{{ $f->t('question') }}<span class="text-yellow-500 transition group-open:rotate-45">+</span></summary><p class="mt-3 text-sm opacity-80">{{ $f->t('answer') }}</p></details>
  @endforeach
  <p class="text-center mt-4"><a class="text-yellow-500 underline" href="{{ route('faq') }}">All questions</a></p>
</section>
@endif
<section class="max-w-4xl mx-auto px-4 mt-20 text-center rounded-3xl border border-yellow-600/40 py-12" style="background:radial-gradient(ellipse at center,rgba(201,151,43,.15),transparent 70%)">
  <h2 class="serif text-3xl gold-text">Planning an event?</h2><p class="mt-2 opacity-80">Tell us the date and number of guests and we will send you a quotation.</p>
  <div class="mt-6 flex flex-wrap justify-center gap-3">
    <a href="{{ route('booking.create') }}" class="bg-yellow-600 hover:bg-yellow-500 text-black font-semibold px-6 py-3 rounded-full">Request a Quote</a>
    <a href="{{ $wa->link('Hello, I would like to ask about catering') }}" target="_blank" rel="noopener" class="border border-yellow-600 text-yellow-400 px-6 py-3 rounded-full">WhatsApp us</a></div>
</section>
@endsection