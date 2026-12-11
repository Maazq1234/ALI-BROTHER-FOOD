@extends('layouts.public')
@section('title', 'Order submitted | Ali Brother Foods')
@section('content')
<div class="max-w-xl mx-auto px-4 pt-16 text-center space-y-3" role="status">
  <div style="width:4rem;height:4rem;margin:0 auto;border-radius:9999px;background:var(--green);color:#fff;display:grid;place-items:center;font-size:2rem" aria-hidden="true">&#10003;</div>
  <h1 class="serif">Your Order Has Been Submitted Successfully!</h1>
  <p>Thank you! Your menu selection has been received and is currently under review. Our team will contact you shortly.</p>
  <div dir="rtl" lang="ur" style="font-family:'Noto Nastaliq Urdu','Jameel Noori Nastaleeq','Segoe UI',Tahoma,serif;line-height:2.2;margin:.5rem auto 0">
    <p style="margin:0;font-weight:700;color:var(--head)">آپ کا آرڈر کامیابی سے جمع کر دیا گیا ہے!</p>
    <p style="margin:0;max-width:none">شکریہ! آپ کا مینو موصول ہو گیا ہے اور اس کا جائزہ لیا جا رہا ہے۔ ہماری ٹیم جلد آپ سے رابطہ کرے گی۔</p>
  </div>
  <p style="margin:1rem auto 0">Your booking reference</p>
  <p style="font:700 2rem Georgia,serif;color:var(--head);letter-spacing:.08em;margin:0">{{ $ref }}</p>
  <p style="margin:0 auto">Keep it: you can check your booking status any time with this reference and your phone number.</p>
  <p class="muted">This is not yet a confirmed booking. We will send you a per-head quotation first.</p>
  <div class="hero-actions"><a href="{{ $wa }}" target="_blank" rel="noopener" class="btn-whatsapp">Chat on WhatsApp</a>
  <a href="{{ route('booking.track') }}" class="btn-outline">Track this request</a></div>
  <p><a href="{{ route('menu') }}">Back to menu</a></p>
</div>
@endsection
