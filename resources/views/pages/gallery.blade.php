@extends('layouts.public')
@section('title', 'Gallery | Ali Brother Foods')
@section('desc', 'Photos and videos of Ali Brother Foods catering, buffets and wedding food.')
@section('content')
@php $limit = 6; $vlimit = 3; @endphp
<div class="max-w-6xl mx-auto px-4 pt-10">
  <span class="eyebrow">Our work</span>
  <h1 class="serif gold-text">Gallery</h1>
  <p class="lead">A look at our catering, buffets and wedding food.</p>

  @if($cats->count() > 1)
  <div class="mt-6 flex flex-wrap justify-center gap-2">
    <a href="{{ route('gallery') }}" class="chip {{ $active ? '' : 'chip-active' }}">All</a>
    @foreach($cats as $c)<a href="{{ route('gallery', ['category' => $c]) }}" class="chip {{ $active === $c ? 'chip-active' : '' }}">{{ $c }}</a>@endforeach
  </div>
  @endif

  <div x-data="{ all: false }">
    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
      @forelse($images as $i => $g)
      <figure class="group overflow-hidden rounded-xl border border-neutral-800 bg-neutral-900" x-show="all || {{ $i }} < {{ $limit }}" @if($i >= $limit) style="display:none" @endif>
        <div class="overflow-hidden"><img src="{{ asset('storage/'.$g->path) }}" alt="{{ $g->alt ?? 'Ali Brother Foods' }}" loading="lazy" class="aspect-[4/3] w-full object-cover group-hover:scale-105 transition duration-500" onerror="var f=this.closest('figure'); if(f) f.remove();"></div>
        @if($g->category)<figcaption class="p-3 text-xs text-center text-yellow-500">{{ $g->category }}</figcaption>@endif
      </figure>
      @empty<p class="opacity-70 text-center col-span-full">Photos coming soon.</p>@endforelse
    </div>
    @if($images->count() > $limit)
    <div class="text-center mt-6"><button type="button" class="btn-secondary" @click="all = !all" x-text="all ? 'View Less' : 'View More Photos'">View More Photos</button></div>
    @endif
  </div>

  @if($videos->isNotEmpty())
  <section id="videos" class="mt-14" x-data="{ play: null, all: false }" aria-labelledby="videos-title">
    <h2 id="videos-title" class="serif text-center">Videos</h2>
    <div class="video-grid">
      @foreach($videos as $i => $v)
      <figure class="video-card" x-show="all || {{ $i }} < {{ $vlimit }}" @if($i >= $vlimit) style="display:none" @endif>
        <button type="button" class="video-thumb" @click="play = {{ $v->id }}" aria-label="Play video: {{ $v->alt ?? 'Ali Brother Foods' }}">
          @if($v->poster)<img src="{{ asset('storage/'.$v->poster) }}" alt="" loading="lazy" onerror="this.remove()">@endif
          <span class="play-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 5v14l11-7z"/></svg></span>
        </button>
        @if($v->alt)<figcaption>{{ $v->alt }}</figcaption>@endif
      </figure>
      @endforeach
    </div>
    @if($videos->count() > $vlimit)
    <div class="text-center mt-6"><button type="button" class="btn-secondary" @click="all = !all" x-text="all ? 'View Less' : 'View More Videos'">View More Videos</button></div>
    @endif

    <div class="video-modal" x-show="play !== null" style="display:none" @click.self="play = null" @keydown.escape.window="play = null" role="dialog" aria-modal="true" aria-label="Video player">
      <div class="video-box">
        <button type="button" class="video-close" @click="play = null" aria-label="Close video">&times;</button>
        @foreach($videos as $v)
        @php $ext = strtolower(pathinfo($v->path, PATHINFO_EXTENSION)); $mime = ['webm' => 'video/webm', 'mov' => 'video/quicktime'][$ext] ?? 'video/mp4'; @endphp
        <template x-if="play === {{ $v->id }}"><video controls autoplay playsinline preload="metadata" @if($v->poster) poster="{{ asset('storage/'.$v->poster) }}" @endif><source src="{{ asset('storage/'.$v->path) }}" type="{{ $mime }}">Your browser does not support video playback.</video></template>
        @endforeach
      </div>
    </div>
  </section>
  @endif
</div>
@endsection