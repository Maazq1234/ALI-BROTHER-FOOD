@extends('layouts.public')
@section('title', ($type === 'service' ? 'Catering Services' : 'Catering Packages') . ' | Ali Brother Foods')
@section('content')
<div class="max-w-6xl mx-auto px-4 pt-10">
  <span class="eyebrow">What we offer</span>
  <h1 class="serif gold-text">{{ $type === 'service' ? 'Catering Services' : 'Catering Packages' }}</h1>
  <p class="lead">Tell us about your event and we will send you a quotation.</p>
  <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
  @forelse($items as $i)
    <article class="card-eq rounded-2xl overflow-hidden border border-yellow-600/30 bg-neutral-900 hover:border-yellow-500 transition">
      @if($i->image)<img src="{{ asset('storage/'.$i->image) }}" alt="{{ $i->t('title') }}" loading="lazy" class="aspect-[4/3] w-full object-cover">@endif
      <div class="p-5 flex-1 flex flex-col">
        <h2 class="serif" style="font-size:1.35rem">{{ $i->t('title') }}</h2>
        <p class="text-sm">{{ $i->t('description') }}</p>
        @if($i->included)<ul class="list-disc ps-5 text-sm mt-2 text-white">@foreach($i->included as $x)<li>{{ $x }}</li>@endforeach</ul>@endif
        @if($i->serves)<p class="text-sm mt-2">Serves about {{ $i->serves }} guests</p>@endif
        <div class="push pt-4 flex flex-wrap gap-2">
          <a href="{{ route('booking.create') }}" class="bg-yellow-600 hover:bg-yellow-500 text-black px-5 py-2 rounded-full text-sm">Request a Quote</a>
          <a href="{{ $wa->link('Inquiry: '.$i->t('title')) }}" target="_blank" rel="noopener" class="px-5 py-2 rounded-full text-sm">Chat on WhatsApp</a>
        </div>
      </div>
    </article>
  @empty<p class="opacity-70 text-center col-span-full">Coming soon.</p>@endforelse
  </div>
</div>
@endsection