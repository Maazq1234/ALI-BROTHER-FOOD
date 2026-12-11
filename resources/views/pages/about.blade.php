@extends('layouts.public')
@section('title','About | Ali Brother Foods')
@section('content')<div class="max-w-2xl mx-auto"><h1 class="text-3xl text-yellow-500 mb-3">About Ali Brother Foods</h1>
<div class="whitespace-pre-line">{{ $text ?: 'Our story is coming soon.' }}</div></div>@endsection
