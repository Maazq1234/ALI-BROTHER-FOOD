<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ config('app.name', 'Ali Brother Foods') }}</title>
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  @include('layouts.admin-theme')
  <style>
  body.guest{margin:0;min-height:100vh;display:flex;flex-direction:column;align-items:center;justify-content:center;background:var(--navy);font-family:Poppins,system-ui,sans-serif;padding:1.5rem 1rem;box-sizing:border-box}
  .guest-brand{display:flex;flex-direction:column;align-items:center;text-decoration:none;margin-bottom:1.2rem}.guest-brand img{width:72px;height:72px}
  .guest-brand b{font-family:'Playfair Display',serif;color:#FFFFFF;letter-spacing:.16em;font-size:1.25rem;margin-top:.4rem}.guest-brand small{color:#fff;letter-spacing:.5em;font-size:.65rem}
  .guest-card{width:100%;max-width:26rem;background:#fff;border-top:4px solid #C5A46D;border-radius:1rem;padding:1.5rem;box-shadow:0 14px 40px rgba(0,0,0,.3);box-sizing:border-box}
  .guest-card input{width:100%;box-sizing:border-box;border:1px solid rgba(20,43,74,.35);border-radius:.5rem;padding:.55rem .75rem}
  .guest-card input[type=checkbox]{width:auto}.guest-card input:focus{outline:2px solid var(--gold);border-color:var(--gold)}
  .guest-card label{color:var(--green);font-weight:500;font-size:.85rem}.guest-card a{color:var(--gold-ink)}
  .guest-card button{background:#C5A46D!important;color:#142B4A!important;border:1px solid #C5A46D!important;border-radius:9999px!important;padding:.6rem 1.4rem!important;font:600 .85rem Poppins,sans-serif!important;text-transform:none!important;letter-spacing:0!important;cursor:pointer}
  .guest-card button:hover{background:#142B4A!important;color:#FFFFFF!important;border-color:#142B4A!important}
  .guest-back{margin-top:1rem;color:#FFFFFF;font-size:.85rem;text-decoration:none}
  </style>
</head>
<body class="guest">
  <a href="{{ route('home') }}" class="guest-brand"><img src="{{ asset('images/logo-mark.png') }}" alt=""><b>ALI BROTHER</b><small>FOODS</small></a>
  <div class="guest-card">{{ $slot }}</div>
  <a href="{{ route('home') }}" class="guest-back">&larr; Back to website</a>
</body>
</html>
