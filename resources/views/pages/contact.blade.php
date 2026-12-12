@extends('layouts.public')
@section('title', 'Contact Us | Ali Brother Foods')
@section('desc', 'Contact Ali Brother Foods for wedding and event catering. Call, message us on WhatsApp or send an enquiry.')
@section('content')
@php
  $main = config('abf.contact_person');
  $owners = config('abf.owners');
  $digits = preg_replace('/\D+/', '', (string) ($main['phone'] ?? ''));
  if (str_starts_with($digits, '0')) { $digits = '92' . substr($digits, 1); }
  $tel = $digits !== '' ? '+' . $digits : null;
  $waDigits = !empty($main['whatsapp']) ? \App\Services\WhatsAppService::normalize($main['whatsapp']) : null;
  $waUrl = $waDigits ? 'https://wa.me/' . $waDigits . '?text=' . rawurlencode('Hello, I would like to ask about catering.') : null;
  $addr = trim($s['address'] ?? ''); $mapsUrl = trim($s['google_maps_url'] ?? ''); $hours = trim($s['business_hours'] ?? '');
@endphp
<style>
.contact-cards{display:grid;grid-template-columns:1fr;gap:1.5rem;margin:2rem auto 0}
@media(min-width:768px){.contact-cards{grid-template-columns:1fr 1fr}}
.contact-card{display:flex;flex-direction:column;align-items:center;text-align:center;padding:2rem 1.5rem;border:1px solid rgb(var(--gold-rgb,20 43 74)/.45);border-radius:1.25rem;background:var(--charcoal,#142B4A);transition:transform .25s,border-color .25s,box-shadow .25s}
.contact-card:hover{transform:translateY(-4px);border-color:var(--gold,#142B4A);box-shadow:0 14px 30px rgba(0,0,0,.4)}
.contact-role{font-family:Poppins,Inter,sans-serif;font-weight:500;font-size:.78rem;letter-spacing:.2em;text-transform:uppercase;color:var(--gold,#142B4A);margin:0 0 .9rem}
.contact-name{font-family:Arial,Helvetica,sans-serif;font-weight:700;font-size:1.65rem;line-height:1.2;color:#FFFFFF;margin:0}
.contact-desc{margin:.75rem auto 0;font-size:.95rem;color:var(--muted,rgba(255,255,255,.85))}
.contact-line{margin:1.1rem 0 0;display:flex;flex-direction:column;align-items:center;gap:.2rem;font-size:.75rem;letter-spacing:.12em;text-transform:uppercase;color:var(--muted,rgba(255,255,255,.85))}
.contact-link{font-family:Inter,system-ui,sans-serif;font-size:1.15rem;font-weight:600;letter-spacing:.02em;text-transform:none;color:#FFFFFF;text-decoration:none;border-bottom:1px solid transparent;transition:color .2s,border-color .2s}
.contact-link:hover{color:var(--gold,#142B4A);border-color:var(--gold,#142B4A)}
.contact-actions{margin-top:auto;padding-top:1.5rem;display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem}
.contact-actions a{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-height:3rem}
.contact-actions svg{width:1.1rem;height:1.1rem}
.contact-actions a.contact-wa{background:#25D366!important;border:1px solid #25D366!important;color:#FFFFFF!important}
.contact-actions a.contact-wa:hover{background:#1EBE5B!important;border-color:#1EBE5B!important}
.owner-names{list-style:none;margin:1.25rem 0 0;padding:0;width:100%}
.owner-names li{padding:.9rem 0;border-top:1px solid rgb(var(--gold-rgb,20 43 74)/.3)}
.owner-names li:first-child{border-top:0;padding-top:0}
.owner-names .contact-name{font-size:1.4rem}
.contact-info{margin:1.5rem auto 0;text-align:center}
.contact-info p{margin:.15rem auto}
</style>

<div class="max-w-3xl mx-auto px-4 pt-10">
  <span class="eyebrow">Get in touch</span>
  <h1 class="serif gold-text">Contact Us</h1>
  <p class="lead">We would love to hear about your event. Call us, message us on WhatsApp or send an enquiry below.</p>

  @if(session('ok'))<p class="mt-6 text-center text-yellow-500">{{ session('ok') }}</p>@endif
  @if($errors->any())<p class="mt-6 text-center text-red-400">{{ $errors->first() }}</p>@endif

  <div class="contact-cards">
    <article class="contact-card">
      <p class="contact-role">{{ $main['role'] }}</p>
      <h2 class="contact-name" style="color:#FFFFFF;font-size:1.65rem">{{ $main['name'] }}</h2>
      <p class="contact-desc">For catering enquiries, quotations and event bookings, please call or message us.</p>
      @if($tel)<p class="contact-line"><span>Phone</span><a href="tel:{{ $tel }}" class="contact-link">{{ $main['phone'] }}</a></p>@endif
      @if($waDigits)<p class="contact-line"><span>WhatsApp</span><a href="https://wa.me/{{ $waDigits }}" target="_blank" rel="noopener" class="contact-link">{{ $main['whatsapp'] }}</a></p>@endif
      <div class="contact-actions">
        @if($tel)<a href="tel:{{ $tel }}" class="bg-yellow-600 hover:bg-yellow-500 text-black px-6 py-3 rounded-full"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>Call Now</a>@endif
        @if($waUrl)<a href="{{ $waUrl }}" target="_blank" rel="noopener" class="contact-wa px-6 py-3 rounded-full">Chat on WhatsApp</a>@endif
      </div>
    </article>

    <article class="contact-card">
      <p class="contact-role">{{ $owners['title'] }}</p>
      <p class="contact-desc" style="margin-top:0">The owners of Ali Brother Foods.</p>
      <ul class="owner-names">
        @foreach($owners['names'] as $n)<li><h3 class="contact-name">{{ $n }}</h3></li>@endforeach
      </ul>
    </article>
  </div>

  @if($addr !== '' || $hours !== '')
  <div class="contact-info">
    @if($addr !== '')<p>Address: <strong>{{ $addr }}</strong></p>@endif
    @if($hours !== '')<p>Hours: <strong>{{ $hours }}</strong></p>@endif
  </div>
  @endif

  <section class="mt-10" aria-labelledby="map-title">
    <h2 id="map-title" class="serif text-center">Find Us</h2>
    @if($addr !== '')
      <p class="lead">{{ $addr }}</p>
      <div class="map-frame mt-6"><iframe title="Ali Brother Foods location map" src="https://www.google.com/maps?q={{ rawurlencode($addr) }}&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe></div>
      <div class="text-center mt-5"><a href="https://www.google.com/maps/dir/?api=1&amp;destination={{ rawurlencode($addr) }}" target="_blank" rel="noopener" class="btn-outline-gold">Get Directions</a></div>
    @elseif($mapsUrl !== '')
      <div class="text-center mt-5"><a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="btn-outline-gold">Open in Google Maps</a></div>
    @else
      <p class="lead">Our location will be shown here soon.</p>
    @endif
  </section>

  <form method="POST" action="{{ route('contact.store') }}" class="mt-8 rounded-2xl border border-neutral-800 bg-neutral-900/40 p-6 space-y-4">
    @csrf
    <input name="website" class="hidden" tabindex="-1" autocomplete="off">
    <div class="grid gap-4 sm:grid-cols-2">
      <label class="block text-sm">Name *<input name="name" required class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1" value="{{ old('name') }}"></label>
      <label class="block text-sm">Phone<input name="phone" class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1" value="{{ old('phone') }}"></label>
    </div>
    <label class="block text-sm">Email<input type="email" name="email" class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1" value="{{ old('email') }}"></label>
    <label class="block text-sm">Message *<textarea name="message" rows="5" required class="w-full bg-neutral-900 border border-neutral-700 focus:border-yellow-500 focus:ring-1 focus:ring-yellow-500 rounded-lg px-3 py-2.5 outline-none mt-1">{{ old('message') }}</textarea></label>
    <div class="form-actions"><button type="submit" class="bg-yellow-600 hover:bg-yellow-500 text-black px-8 py-3 rounded-full"><svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>Send Message</button></div>
  </form>
</div>
@endsection