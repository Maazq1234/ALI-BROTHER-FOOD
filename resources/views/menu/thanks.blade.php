@extends('layouts.public')
@section('title', 'Request received | Ali Brother Foods')
@section('content')
<div class="max-w-xl mx-auto px-4 pt-16 text-center space-y-3"><h1 class="serif">Request received</h1>
<p>Your reference is <strong>{{ $ref }}</strong>.</p>
<p>Your booking request has been submitted successfully. Our team will review your selected menu and send you a per-head quotation.</p>
<p class="muted">This is not yet a confirmed booking.</p>
<div class="hero-actions"><a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-whatsapp">Chat on WhatsApp</a>
<a href="{{ route('booking.track') }}" class="btn-outline">Track this request</a></div>
<p><a href="{{ route('menu') }}">Back to menu</a></p></div>
@endsection
