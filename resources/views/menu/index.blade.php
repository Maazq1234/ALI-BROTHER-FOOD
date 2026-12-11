@extends('layouts.public')
@section('content')
@foreach($categories as $c) @continue($c->foodItems->isEmpty())
  <h2 class="text-2xl text-yellow-500 mt-8 mb-3">{{ $c->name[app()->getLocale()] ?? $c->name['en'] }}</h2>
  <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
  @foreach($c->foodItems as $i)
    <a href="{{ route('menu.show', $i->slug) }}" class="block border border-yellow-600/40 rounded-lg overflow-hidden hover:border-yellow-500">
      @if($i->main_image)<img src="{{ asset('storage/'.$i->main_image) }}" alt="{{ $i->t('title') }}" loading="lazy" class="h-44 w-full object-cover">@endif
      <div class="p-3"><h3 class="font-semibold">{{ $i->t('title') }}</h3>
      @if($i->quote_only || $i->priceOptions->isEmpty())<p class="text-yellow-500">Quotation only</p>
      @else<p class="text-yellow-500">From Rs. {{ number_format($i->priceOptions->min('unit_price')) }} / {{ $i->priceOptions->sortBy('unit_price')->first()->unit_label }}</p>@endif</div>
    </a>
  @endforeach</div>
@endforeach
@endsection
