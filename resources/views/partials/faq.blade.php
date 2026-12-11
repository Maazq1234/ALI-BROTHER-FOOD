@php $faqs = \App\Models\Faq::where('is_published', true)->orderBy('sort_order')->get(); $limit = $limit ?? 4; @endphp
@if($faqs->isNotEmpty())
<section class="max-w-3xl mx-auto px-4 {{ $spacing ?? 'mt-20' }}" x-data="{ open: null, all: false }">
  @if(($title ?? 'x') !== '')<h2 class="serif text-3xl text-yellow-500 mb-6 text-center">{{ $title ?? 'Frequently asked questions' }}</h2>@endif
  @foreach($faqs as $i => $f)
  <div class="faq-item" x-show="all || {{ $i }} < {{ $limit }}" @if($i >= $limit) style="display:none" @endif>
    <button type="button" class="faq-q" @click="open = open === {{ $i }} ? null : {{ $i }}" :aria-expanded="open === {{ $i }}">
      <span>{{ $f->t('question') }}</span><span class="faq-icon" x-text="open === {{ $i }} ? '\u2212' : '+'">+</span>
    </button>
    <div class="faq-a" x-show="open === {{ $i }}" x-transition.duration.250ms style="display:none"><p>{{ $f->t('answer') }}</p></div>
  </div>
  @endforeach
  @if($faqs->count() > $limit)<div class="text-center mt-5"><button type="button" class="btn-outline-gold" @click="all = !all; if (!all) open = null" x-text="all ? 'View Less' : 'View More'">View More</button></div>@endif
</section>
@endif