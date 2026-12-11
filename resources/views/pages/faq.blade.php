@extends('layouts.public')
@section('title', 'FAQ | Ali Brother Foods')
@section('content')
<div class="max-w-3xl mx-auto px-4 pt-10 text-center"><h1 class="serif gold-text">Frequently asked questions</h1></div>
@include('partials.faq', ['limit' => 6, 'title' => '', 'spacing' => 'mt-8'])
<p class="text-center mt-8 mb-4">Still have a question? <a class="text-yellow-500 underline" href="{{ route('contact') }}">Contact us</a></p>
@endsection