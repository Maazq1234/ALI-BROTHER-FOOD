<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Admin | {{ config('app.name', 'Ali Brother Foods') }}</title>
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @include('layouts.admin-theme')
</head>
<body class="adm" x-data="{ nav: false }">
<div class="adm-shell">
  <aside class="adm-side" :class="{ open: nav }">@include('layouts.navigation')</aside>
  <div class="adm-scrim" :class="{ open: nav }" @click="nav = false"></div>
  <div class="adm-content">
    <div class="adm-mobilebar"><button type="button" class="adm-burger" @click="nav = true" aria-label="Open menu">&#9776;</button><b>ALI BROTHER</b></div>
    @isset($header)<div style="background:#fff;border-bottom:1px solid var(--line)"><div class="adm-page" style="padding-block:.8rem">{{ $header }}</div></div>@endisset
    <main class="adm-main">
      @if(session('ok') || $errors->any())
      <div class="adm-flashwrap">
        @if(session('ok'))<div class="adm-flash ok" role="status"><span>{{ session('ok') }}</span><button type="button" onclick="this.parentNode.remove()" aria-label="Dismiss">&times;</button></div>@endif
        @if($errors->any())<div class="adm-flash err" role="alert"><span>@if($errors->count() === 1){{ $errors->first() }}@else Please fix these problems:<br>@foreach(array_unique($errors->all()) as $e)&bull; {{ $e }}<br>@endforeach @endif</span><button type="button" onclick="this.parentNode.remove()" aria-label="Dismiss">&times;</button></div>@endif
      </div>
      @endif
      {{ $slot }}
    </main>
  </div>
</div>
<script>
// Success messages fade away; a submit button shows a busy state so a double click cannot send a form twice.
setTimeout(function () { document.querySelectorAll('.adm-flash.ok').forEach(function (el) { el.style.transition = 'opacity .6s'; el.style.opacity = '0'; setTimeout(function () { el.remove(); }, 700); }); }, 8000);
document.addEventListener('submit', function (e) {
  var f = e.target;
  if (e.defaultPrevented || f.target === '_blank' || f.hasAttribute('data-nolock')) return;
  f.querySelectorAll('button:not([type=button])').forEach(function (b) { b.classList.add('loading'); });
});
window.addEventListener('pageshow', function () { document.querySelectorAll('.loading').forEach(function (b) { b.classList.remove('loading'); }); });
</script>
</body>
</html>
