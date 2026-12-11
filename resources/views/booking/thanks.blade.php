@extends('layouts.public')
@section('content')
<div class="max-w-xl mx-auto text-center space-y-3"><h1 class="text-3xl text-yellow-500">Request received</h1>
<p>Reference <strong>{{ $b['reference'] }}</strong>. Estimated total Rs. {{ number_format($b['estimated_total']) }}.</p>
<p>We will review it and send your quotation. Your booking is not confirmed yet.</p>
<a href="{{ $wa }}" target="_blank" rel="noopener" class="inline-block bg-yellow-600 text-black px-4 py-2 rounded">Chat on WhatsApp</a></div>
@endsection
