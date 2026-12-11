@extends('layouts.public')
@section('title', 'Customer Reviews | Ali Brother Foods')
@section('desc', 'Read reviews from Ali Brother Foods customers, or share your own experience.')
@section('content')
<div class="max-w-5xl mx-auto px-4 pt-10">
  <span class="eyebrow">Testimonials</span>
  <h1 class="serif gold-text">Customer Reviews</h1>
  <p class="lead">Honest feedback from our customers. Every review is checked before it is published.</p>
  @if(session('ok'))<p class="mt-6 text-center text-yellow-500">{{ session('ok') }}</p>@endif

  @if($count > 0)
  <div class="rating-summary">
    <div class="rating-big"><div class="num">{{ number_format($avg, 1) }}</div>@include('partials.stars', ['rating' => $avg])<p>Based on {{ $count }} {{ $count === 1 ? 'review' : 'reviews' }}</p></div>
    <div>@for($i = 5; $i >= 1; $i--)@php $c = $dist[$i] ?? 0; $pct = $count ? round($c / $count * 100) : 0; @endphp
      <div class="bar-row"><span>{{ $i }} &#9733;</span><div class="rating-bar"><i style="width: {{ $pct }}%"></i></div><span>{{ $c }}</span></div>@endfor</div>
  </div>
  <div class="mt-8 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
    @foreach($reviews as $r)
    <article class="review-card" x-data="{ open: false }">@include('partials.stars', ['rating' => $r->rating])<p :class="open ? '' : 'clamp'">{{ $r->body }}</p>@if(mb_strlen($r->body) > 170)<button type="button" class="read-toggle" @click="open = !open" x-text="open ? 'Read Less' : 'Read More'">Read More</button>@endif<footer><strong>{{ $r->display_name }}</strong><span>{{ $r->created_at->format('M Y') }}</span></footer></article>
    @endforeach
  </div>
  @if($reviews->hasPages())
  <div class="mt-8 flex flex-wrap justify-center items-center gap-2">
    @if($reviews->previousPageUrl())<a class="chip" href="{{ $reviews->previousPageUrl() }}">Previous</a>@endif
    <span class="chip chip-active">Page {{ $reviews->currentPage() }} of {{ $reviews->lastPage() }}</span>
    @if($reviews->nextPageUrl())<a class="chip" href="{{ $reviews->nextPageUrl() }}">Next</a>@endif
  </div>
  @endif
  @else
  <p class="mt-10 text-center">No reviews yet. Be the first to share your experience.</p>
  @endif

  <section class="max-w-xl mx-auto mt-14 rounded-2xl border border-neutral-800 bg-neutral-900/40 p-6" aria-labelledby="review-form-title">
    <h2 id="review-form-title" class="serif text-center">Write a Review</h2>
    @if($errors->any())<p class="mt-4 text-center text-red-400">{{ $errors->first() }}</p>@endif
    <form method="POST" action="{{ route('reviews.store') }}" class="mt-5 space-y-4">
      @csrf
      <input name="website" class="hidden" tabindex="-1" autocomplete="off">
      <label class="block text-sm">Your name *<input name="display_name" required maxlength="80" class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1" value="{{ old('display_name') }}"></label>
      <fieldset class="star-input">
        <legend>Your rating *</legend>
        <div class="star-row">@for($i = 5; $i >= 1; $i--)<input type="radio" id="star{{ $i }}" name="rating" value="{{ $i }}" required @checked((int) old('rating') === $i)><label for="star{{ $i }}" title="{{ $i }} {{ $i === 1 ? 'star' : 'stars' }}">&#9733;</label>@endfor</div>
      </fieldset>
      <label class="block text-sm">Your review *<textarea name="body" rows="4" required minlength="10" maxlength="1500" class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1">{{ old('body') }}</textarea></label>
      <div class="text-center"><button class="bg-yellow-600 hover:bg-yellow-500 text-black px-8 py-3 rounded-full">Submit Review</button></div>
      <p class="text-center text-xs">Your review will be published after it has been approved.</p>
    </form>
  </section>
</div>
@endsection