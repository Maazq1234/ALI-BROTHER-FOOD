<!doctype html>
@php
  $s = \App\Models\Setting::pluck('value', 'key'); $name = $s['business_name'] ?? 'Ali Brother Foods';
  $links = [
    ['Home', route('home'), request()->routeIs('home'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>'],
    ['Menu', route('menu'), request()->routeIs('menu', 'menu.*'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 2v7c0 1.1.9 2 2 2h4a2 2 0 0 0 2-2V2"/><path d="M7 2v20"/><path d="M21 15V2a5 5 0 0 0-5 5v6c0 1.1.9 2 2 2h3Zm0 0v7"/></svg>'],
    ['Services', route('services'), request()->routeIs('services'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 20V4a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/><rect width="20" height="14" x="2" y="6" rx="2"/></svg>'],
    ['Packages', route('packages'), request()->routeIs('packages'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7.5 4.27 9 5.15"/><path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z"/><path d="m3.3 7 8.7 5 8.7-5"/><path d="M12 22V12"/></svg>'],
    ['Gallery', route('gallery'), request()->routeIs('gallery'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 22H4a2 2 0 0 1-2-2V6"/><path d="m22 13-1.296-1.296a2.41 2.41 0 0 0-3.408 0L11 18"/><circle cx="12" cy="8" r="2"/><rect width="16" height="16" x="6" y="2" rx="2"/></svg>'],
    ['Contact', route('contact'), request()->routeIs('contact'), '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>'],
  ];
@endphp
<html lang="en" dir="ltr">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', $name.' | Catering & Food')</title>
  <meta name="description" content="@yield('desc', 'Catering and food for weddings, events and families.')">
  <meta name="theme-color" content="#142B4A">
  <link rel="icon" type="image/svg+xml" href="{{ asset('images/logo-mark.svg') }}">
  <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/favicon-64.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
  <link rel="canonical" href="{{ url()->current() }}">
  <meta property="og:title" content="@yield('title', $name)"><meta property="og:type" content="website">
  <meta property="og:description" content="@yield('desc', 'Catering and food for weddings, events and families.')">
  <script type="application/ld+json">{!! json_encode(['@'.'context' => 'https://schema.org', '@type' => 'FoodEstablishment', 'name' => $name,
    'url' => url('/'), 'telephone' => '+92' . ltrim(preg_replace('/\D+/', '', (string) config('abf.contact_person.phone', '')), '0'), 'address' => $s['address'] ?? null], JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) !!}</script>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <style>
/* ===== Ali Brother Foods FINAL theme: Deep Navy #142B4A, White #FFFFFF, Champagne Gold #C5A46D. Nothing else. ===== */
:root{--navy:#142B4A;--white:#FFFFFF;--gold:#C5A46D;--gold-light:#C5A46D;--gold-rgb:197 164 109;--on-gold:#142B4A;--green:#142B4A;--green-deep:#142B4A;--cream:#FFFFFF;--text:#142B4A;--muted-c:rgba(20,43,74,.78);--border:rgba(197,164,109,.5);--wa:#25D366;--gold-ink:#142B4A;
 --bg:#FFFFFF;--fg:#142B4A;--muted:rgba(20,43,74,.78);--card:#FFFFFF;--card-2:#FFFFFF;--line:rgba(197,164,109,.5);--head:#142B4A;--ink:#142B4A;--err:#B42318;--shadow:0 6px 20px rgba(20,43,74,.10)}
[x-cloak]{display:none!important}
main section[style*="background"],.site-header,.site-footer,.video-modal{--gold:#C5A46D;--gold-light:#C5A46D;--gold-rgb:197 164 109;--on-gold:#142B4A;--ink:#C5A46D}
html{scroll-behavior:smooth;overflow-x:clip}
body{margin:0;background:var(--cream);color:var(--text);font-family:Poppins,system-ui,sans-serif;font-size:1rem;line-height:1.7;overflow-x:clip}
::selection{background:var(--green);color:#FFFFFF}
:focus-visible{outline:2px solid var(--gold);outline-offset:2px}
img{max-width:100%;height:auto}

/* ---- section bands: cream and white alternate; hero and call-to-action bands are forest green ---- */
main>section:nth-of-type(even),main>div[x-data]>section:nth-of-type(even){--bg:#FFFFFF;--card:#FFFFFF;--card-2:#FFFFFF}
main section[style*="background"]{--bg:#142B4A;--fg:#FFFFFF;--muted:rgba(255,255,255,.88);--card:rgba(255,255,255,.08);--card-2:rgba(255,255,255,.12);--line:rgba(197,164,109,.55);--head:#FFFFFF;--ink:#C5A46D;--err:#FFFFFF;--shadow:0 10px 30px rgba(0,0,0,.25)}
main>section+section,main>div[x-data]>section+section{border-top:1px solid rgba(197,164,109,.35)}
main>section,main>div[x-data]>section,main>div:not([x-data]){position:relative;color:var(--fg)}
main>section::before,main>div[x-data]>section::before,main>div:not([x-data])::before{content:"";position:absolute;top:0;bottom:0;left:-100vmax;right:-100vmax;background:var(--bg);z-index:-1}
main>section,main>div[x-data]>section{margin-top:0!important;margin-bottom:0!important;padding-top:4.5rem!important;padding-bottom:4.5rem!important}
main>div:not([x-data]){padding-bottom:4.5rem}
main>section.hero{padding-top:7rem!important;padding-bottom:7rem!important;min-height:min(80vh,44rem);display:flex;align-items:center}
.hero>div{width:100%}
.hero-actions{display:flex;flex-wrap:wrap;justify-content:center;gap:.75rem;margin-top:2rem}
@media(max-width:640px){main>section,main>div[x-data]>section{padding-top:3.25rem!important;padding-bottom:3.25rem!important}main>section.hero{padding-top:4.5rem!important;padding-bottom:4.5rem!important}main>div:not([x-data]){padding-bottom:3.25rem}}
@keyframes fadeIn{from{opacity:0}to{opacity:1}}
main>section,main>div{animation:fadeIn .6s ease both}
@media(prefers-reduced-motion:reduce){*{animation:none!important;transition:none!important}html{scroll-behavior:auto}}

/* ---- typography: Playfair Display headings, Poppins text ---- */
h1,h2,h3,h4,.serif{font-family:'Playfair Display',Georgia,serif;font-weight:700;letter-spacing:0;line-height:1.2}
main{overflow-wrap:break-word}
main h1{text-align:center;font-size:clamp(2.1rem,5vw,3.5rem);color:var(--head);margin:0}
main h2{font-size:clamp(1.6rem,3.2vw,2.2rem);color:var(--head)}
main h3{font-size:1.25rem;font-weight:600;color:var(--head)}
main section>h2{text-align:center}
main section>h2::after{content:"";display:block;width:3.5rem;height:2px;background:var(--gold);margin:.75rem auto 0}
h1+p,h2+p,h3+p{margin-top:.75rem}
main p{color:var(--muted);line-height:1.75;max-width:72ch}
main strong{color:var(--fg)}
.text-center p,p.text-center{margin-inline:auto}
.gold-text{background:none;color:var(--head)}
.eyebrow,.eyebrow-left{display:block;color:var(--ink);letter-spacing:.3em;font-size:.75rem;text-transform:uppercase;font-weight:500;margin:0 0 .5rem}
.eyebrow{text-align:center;margin-inline:auto;max-width:none}
.lead{text-align:center;margin:.75rem auto 0;max-width:46rem;font-size:1.05rem}
.grid>*{min-width:0}

/* ---- existing utility classes mapped to the palette ---- */
.text-yellow-400,.text-yellow-500,.text-yellow-600{color:var(--ink)}
.hover\:text-yellow-400:hover{color:var(--gold)}
.text-white{color:var(--fg)}.text-red-400{color:var(--err)}.text-black{color:var(--green-deep)}
.bg-yellow-600{background-color:var(--gold)}
.hover\:bg-yellow-500:hover,.hover\:bg-yellow-600:hover{background-color:var(--gold-light)}
.bg-yellow-600\/10,.hover\:bg-yellow-600\/10:hover{background-color:rgb(var(--gold-rgb)/.14)}
.bg-yellow-600\/30{background-color:rgb(var(--gold-rgb)/.7)}
.bg-neutral-900,.bg-neutral-900\/40,.bg-neutral-900\/60,.bg-neutral-950{background-color:var(--card)}
.bg-neutral-800{background-color:var(--card-2)}
.border-neutral-800,.border-neutral-700{border-color:var(--line)}
.border-yellow-500,.border-yellow-600,.hover\:border-yellow-500:hover,.hover\:border-yellow-600:hover,.focus\:border-yellow-500:focus{border-color:var(--gold)}
.border-yellow-600\/30{border-color:rgb(var(--gold-rgb)/.45)}.border-yellow-600\/40{border-color:rgb(var(--gold-rgb)/.55)}.border-yellow-600\/50{border-color:rgb(var(--gold-rgb)/.65)}
.focus\:ring-yellow-500:focus{--tw-ring-color:var(--gold)}
.accent-yellow-600{accent-color:var(--green)}
article,figure.group,.rounded-2xl,.faq-item,.review-card,.rating-summary{box-shadow:var(--shadow)}
main section .rounded-2xl.border,main article{border-top:3px solid var(--gold)}
input,textarea,select{color:var(--fg)}

/* ---- buttons: primary (navy on light, white on dark), secondary, outline, WhatsApp ---- */
:is(.btn-primary,.btn-secondary,.btn-outline,.btn-outline-gold,.btn-whatsapp,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded.bg-yellow-600,button.rounded.bg-yellow-600,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700,a[href*="wa.me"][class*="rounded"],.wa-float){display:inline-flex;align-items:center;justify-content:center;gap:.5rem;min-height:3rem;padding:.7rem 1.75rem;border-radius:9999px;border-width:1px;border-style:solid;font-family:Poppins,sans-serif;font-weight:600;font-size:.95rem;line-height:1.2;text-align:center;white-space:nowrap;max-width:100%;width:auto;text-decoration:none;cursor:pointer;transition:background-color .25s,color .25s,border-color .25s,transform .25s,box-shadow .25s}
:is(.btn-primary,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded.bg-yellow-600,button.rounded.bg-yellow-600){background:#C5A46D;color:#142B4A;border-color:#C5A46D}
:is(.btn-primary,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded.bg-yellow-600,button.rounded.bg-yellow-600):hover{background:#142B4A;border-color:#142B4A;color:#FFFFFF;transform:translateY(-1px);box-shadow:0 6px 14px rgba(20,43,74,.25)}
main section[style*="background"] :is(.btn-primary,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded.bg-yellow-600,button.rounded.bg-yellow-600):hover,.site-header :is(.btn-primary,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded.bg-yellow-600,button.rounded.bg-yellow-600):hover{border-color:#FFFFFF}
:is(.btn-secondary,.btn-outline,.btn-outline-gold,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700){background:#142B4A;color:#FFFFFF;border-color:#142B4A}
:is(.btn-secondary,.btn-outline,.btn-outline-gold,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700):hover{background:#C5A46D;border-color:#C5A46D;color:#142B4A;transform:translateY(-1px);box-shadow:0 6px 14px rgba(20,43,74,.25)}
main section[style*="background"] :is(.btn-secondary,.btn-outline,.btn-outline-gold,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700){background:transparent;border-color:#FFFFFF;color:#FFFFFF}
main section[style*="background"] :is(.btn-secondary,.btn-outline,.btn-outline-gold,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700):hover{background:#C5A46D;border-color:#C5A46D;color:#142B4A}
:is(.btn-whatsapp,a[href*="wa.me"][class*="rounded"],.wa-float){background:var(--wa)!important;color:#FFFFFF!important;border-color:var(--wa)!important}
:is(.btn-whatsapp,a[href*="wa.me"][class*="rounded"],.wa-float):hover{background:#1EBE5B!important;border-color:#1EBE5B!important;transform:translateY(-2px);box-shadow:0 8px 18px rgba(0,0,0,.25)}
.wa-float{position:fixed;inset-inline-end:1rem;bottom:1rem;z-index:900;padding:.7rem 1.25rem!important;box-shadow:0 8px 22px rgba(0,0,0,.35)}
.wa-float svg{width:1.5rem;height:1.5rem;fill:#FFFFFF;flex:none}
.form-actions{display:flex;justify-content:center;margin-top:1.25rem}.form-actions button{min-width:12rem}
@media(max-width:420px){:is(.btn-primary,.btn-secondary,.btn-outline,.btn-outline-gold,a.rounded-full.bg-yellow-600,button.rounded-full.bg-yellow-600,a.rounded-full.border-yellow-600,a.rounded-full.border-neutral-700,a[href*="wa.me"][class*="rounded"]){white-space:normal;padding-inline:1.25rem}}
a[href*="wa.me"]{display:inline-flex;align-items:center;gap:.5rem}
a[href*="wa.me"]:not(.wa-float)::before{content:"";width:1.3em;height:1.3em;flex:none;background:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%2325D366'%3E%3Cpath d='M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z'/%3E%3C/svg%3E") center/contain no-repeat}
a[href*="wa.me"][class*="rounded"]:not(.wa-float)::before{background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23ffffff'%3E%3Cpath d='M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z'/%3E%3C/svg%3E")}

/* ---- header ---- */
.site-header{display:block!important;position:sticky!important;top:0!important;z-index:1000!important;background:#142B4A!important;border-bottom:2px solid #C5A46D;box-shadow:0 2px 14px rgba(20,43,74,.35)}
.site-header .header-bar{display:flex!important;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:.75rem;max-width:72rem;margin:0 auto;padding:.75rem 1rem}
.brand{display:flex;align-items:center;gap:.7rem;text-decoration:none}
.brand img{width:44px;height:44px;flex:none;object-fit:contain}
.brand-text{display:flex;flex-direction:column;line-height:1.05}
.brand-name{font-family:'Playfair Display',Georgia,serif;font-weight:700;font-size:1.15rem;letter-spacing:.14em;color:#FFFFFF}
.brand-sub{font-family:Poppins,sans-serif;font-weight:500;font-size:.62rem;letter-spacing:.5em;color:#FFFFFF;margin-top:.2rem}
.nav-toggle{background:none;border:1px solid #C5A46D;color:#FFFFFF;border-radius:.5rem;padding:.35rem .5rem;cursor:pointer;display:inline-flex}
.nav-wrap{display:none;flex-direction:column;width:100%;gap:.25rem;padding:.5rem 0 .75rem}
.nav-wrap.open{display:flex}
.nav-link{position:relative;display:inline-flex;align-items:center;gap:.45rem;padding:.5rem 0;color:#FFFFFF;font-family:Poppins,sans-serif;font-weight:500;font-size:.92rem;text-decoration:none;transition:color .25s}
.nav-link svg{width:1.05rem;height:1.05rem;flex:none;transition:transform .25s}
.nav-link::after{content:"";position:absolute;left:0;right:0;bottom:2px;height:2px;background:var(--gold);transform:scaleX(0);transform-origin:left;transition:transform .25s}
.nav-link:hover{color:#C5A46D}.nav-link:hover svg{transform:translateY(-1px) scale(1.1)}
.nav-link.active{color:#FFFFFF}.nav-link.active::after{transform:scaleX(1)}
.btn-book{display:inline-flex;align-items:center;justify-content:center;gap:.4rem;min-height:2.5rem;background:#C5A46D;color:#142B4A;font-family:Poppins,sans-serif;font-weight:600;padding:.5rem 1.25rem;border-radius:9999px;border:1px solid var(--gold);text-decoration:none;transition:background-color .25s,transform .25s}
.btn-book:hover{background:#142B4A;color:#FFFFFF;border-color:#FFFFFF;transform:translateY(-1px)}
.btn-book svg{width:1rem;height:1rem;flex:none}
@media(min-width:768px){.site-header .nav-wrap{display:flex!important;flex-direction:row;align-items:center;width:auto;gap:1.5rem;padding:0}.site-header .nav-toggle{display:none!important}}
@media(max-width:767px){.site-header .nav-toggle{display:inline-flex!important}}
@media(max-width:480px){.brand-name{font-size:1rem;letter-spacing:.1em}.brand-sub{letter-spacing:.4em}}

/* ---- footer ---- */
.site-footer{background:#142B4A;color:#FFFFFF;border-top:3px solid #C5A46D}
.footer-grid{max-width:72rem;margin:0 auto;padding:3rem 1rem 2rem;display:grid;gap:2rem;grid-template-columns:1fr}
@media(min-width:768px){.footer-grid{grid-template-columns:1.4fr 1fr 1.2fr}}
.site-footer h4{font-family:'Playfair Display',Georgia,serif;color:var(--gold);font-size:1.1rem;margin:0 0 .75rem}
.site-footer p{color:#FFFFFF;margin:.25rem 0;font-size:.92rem}
.site-footer a{color:#FFFFFF;text-decoration:none;transition:color .2s}
.site-footer a:hover{color:var(--gold)}
.site-footer .links a{display:block;padding:.2rem 0;font-size:.92rem}
.site-footer .brand img{width:40px;height:40px}
.site-footer .copy{text-align:center;font-size:.8rem;color:rgba(255,255,255,.8);border-top:1px solid rgb(var(--gold-rgb)/.25);margin:0;padding:1.25rem 1rem}
@media(max-width:767px){.footer-grid{text-align:center;justify-items:center}.site-footer .brand{justify-content:center}}

/* ---- chips (menu and gallery filters) ---- */
.chip{display:inline-flex;align-items:center;padding:.375rem 1rem;border:1px solid rgb(var(--gold-rgb)/.8);border-radius:9999px;font-size:.875rem;color:var(--head);background:transparent;text-decoration:none;transition:background-color .25s,color .25s,border-color .25s}
.chip:hover,.chip-active{background:var(--gold);border-color:var(--gold);color:var(--on-gold)}
.chipbar{position:sticky;top:68px;z-index:30;display:flex;flex-wrap:wrap;justify-content:center;gap:.5rem;padding:.75rem 0;background:var(--bg)}
figure.group{transition:border-color .3s,box-shadow .3s}
figure.group:hover{border-color:var(--gold)}
[id^=sec-],[id^=pkg-],#packages,#customize,#categories{scroll-margin-top:8rem}

/* ---- FAQ ---- */
.faq-item{border:1px solid var(--line);background:var(--card);border-radius:.9rem;margin-bottom:.75rem;overflow:hidden;transition:border-color .25s}
.faq-item:hover{border-color:var(--gold)}
.faq-q{display:flex;width:100%;align-items:center;justify-content:space-between;gap:1rem;padding:1rem 1.25rem;background:none;border:0;color:var(--head);text-align:start;font-family:Poppins,sans-serif;font-weight:600;font-size:1rem;cursor:pointer}
.faq-icon{flex:none;width:1.75rem;height:1.75rem;display:grid;place-items:center;border:1px solid var(--gold);border-radius:9999px;color:#142B4A;font-size:1.15rem;line-height:1}
.faq-a{padding:0 1.25rem 1.1rem}.faq-a p{margin:0}

/* ---- Wedding Packages ---- */
#packages .pkg-intro{text-align:center;margin:.75rem auto 0;max-width:44rem}
#packages .grid{display:flex;flex-wrap:wrap;justify-content:center;gap:1.5rem;margin-top:2rem}
#packages .grid>article{flex:1 1 20rem;max-width:34rem;min-width:0}
#packages article h3,#packages article p{text-align:center;margin-inline:auto}
#packages article .flex.flex-wrap{justify-content:center}
.pkg-incl{list-style:none;padding:0;margin:1rem 0 0;display:grid;gap:.1rem;text-align:start;flex:1}
.pkg-incl li{display:flex;justify-content:space-between;gap:1rem;border-bottom:1px solid var(--line);padding:.35rem 0;font-size:.9rem;color:var(--fg)}
.pkg-incl li span:last-child{color:var(--ink);font-weight:600}
.card-eq{display:flex;flex-direction:column;height:100%}.card-eq .push{margin-top:auto}
.about-grid{display:grid;gap:2rem;align-items:center}
@media(min-width:768px){.about-grid{grid-template-columns:1fr 1fr;gap:3rem}}
.about-img img{width:100%;border-radius:1rem;aspect-ratio:4/3;object-fit:cover;border:1px solid var(--gold);box-shadow:var(--shadow)}
.about-points{list-style:none;margin:1rem 0 1.5rem;padding:0}
.about-points li{padding:.3rem 0 .3rem 1.5rem;position:relative;color:var(--fg)}
.about-points li::before{content:"";position:absolute;left:0;top:.95rem;width:.6rem;height:.6rem;border-radius:9999px;background:var(--gold)}

/* ---- map, stars, reviews ---- */
.map-frame{position:relative;width:100%;aspect-ratio:16/9;border-radius:1rem;overflow:hidden;border:1px solid var(--gold);background:var(--card)}
.map-frame iframe{position:absolute;inset:0;width:100%;height:100%;border:0}
@media(max-width:640px){.map-frame{aspect-ratio:4/3}}
.stars{display:inline-flex;gap:.15rem;font-size:1.2rem;line-height:1}
.stars span{color:rgba(20,43,74,.28)}.stars span.on{color:var(--gold)}
.rating-summary{display:grid;grid-template-columns:1fr;gap:1.5rem;margin:2rem auto 0;max-width:46rem;padding:1.5rem;border:1px solid var(--line);border-radius:1rem;background:var(--card)}
@media(min-width:640px){.rating-summary{grid-template-columns:auto 1fr;align-items:center}}
.rating-big{text-align:center}
.rating-big .num{font-family:'Playfair Display',Georgia,serif;font-size:3.25rem;font-weight:700;color:var(--head);line-height:1}
.rating-big p{margin:.5rem auto 0;font-size:.9rem}
.bar-row{display:grid;grid-template-columns:2.6rem 1fr 2rem;align-items:center;gap:.6rem;font-size:.85rem;color:var(--fg);margin:.2rem 0}
.rating-bar{height:.55rem;background:var(--card-2);border-radius:9999px;overflow:hidden}
.rating-bar i{display:block;height:100%;background:var(--gold);border-radius:9999px;transition:width .6s ease}
.review-card{display:flex;flex-direction:column;padding:1.25rem;border:1px solid var(--line);border-radius:1rem;background:var(--card);transition:border-color .25s,transform .25s}
.review-card:hover{border-color:var(--gold);transform:translateY(-3px)}
.review-card p{color:var(--fg);margin-top:.75rem}
.review-card .clamp{display:-webkit-box;-webkit-line-clamp:4;-webkit-box-orient:vertical;overflow:hidden}
.read-toggle{align-self:flex-start;background:none;border:0;padding:0;margin-top:.5rem;color:var(--ink);font-family:Poppins,sans-serif;font-weight:600;font-size:.85rem;cursor:pointer}
.read-toggle:hover{color:var(--green)}
.review-card footer{margin-top:auto;padding-top:1rem;display:flex;justify-content:space-between;gap:.5rem;font-size:.85rem;color:var(--muted)}
.review-card footer strong{color:var(--head)}
.star-input{border:0;padding:0;margin:0}.star-input legend{font-size:.875rem;margin-bottom:.25rem;color:var(--head)}
.star-row{display:inline-flex;flex-direction:row-reverse;gap:.25rem}
.star-row input{position:absolute;opacity:0;width:1px;height:1px}
.star-row label{font-size:2.2rem;line-height:1;color:rgba(20,43,74,.3);cursor:pointer;transition:color .2s,transform .2s}
.star-row label:hover{transform:scale(1.15)}
.star-row label:hover,.star-row label:hover~label,.star-row input:checked~label{color:var(--gold)}
.star-row input:focus-visible+label{outline:2px solid var(--gold);outline-offset:2px;border-radius:.25rem}

/* ---- gallery video ---- */
.video-grid{display:flex;flex-wrap:wrap;justify-content:center;gap:1.25rem;margin-top:1.5rem}
.video-card{width:min(100%,18rem);margin:0}
.video-thumb{position:relative;display:block;width:100%;aspect-ratio:3/4;padding:0;border:1px solid var(--gold);border-radius:1rem;overflow:hidden;background:var(--green-deep);cursor:pointer;transition:transform .25s,box-shadow .25s}
.video-thumb:hover{transform:translateY(-4px);box-shadow:0 14px 30px rgba(20,43,74,.3)}
.video-thumb img{width:100%;height:100%;object-fit:cover;display:block;opacity:.92}
.play-icon{position:absolute;inset:0;margin:auto;width:4.25rem;height:4.25rem;border-radius:9999px;background:rgba(20,43,74,.78);border:2px solid #C5A46D;display:grid;place-items:center;transition:transform .25s,background-color .25s}
.video-thumb:hover .play-icon{transform:scale(1.1);background:#C5A46D}
.play-icon svg{width:1.7rem;height:1.7rem;fill:#C5A46D;margin-left:.2rem}.video-thumb:hover .play-icon svg{fill:#142B4A}
.video-thumb:hover .play-icon svg{fill:#142B4A}
.video-card figcaption{margin-top:.6rem;text-align:center;font-size:.85rem;color:var(--muted)}
.video-modal{position:fixed;inset:0;z-index:2000;background:rgba(20,43,74,.94);display:flex;align-items:center;justify-content:center;padding:1rem}
.video-box{position:relative;width:min(100%,56rem)}
.video-box video{display:block;margin:0 auto;max-width:100%;max-height:82vh;border-radius:.75rem;background:#000}
.video-close{position:absolute;top:-2.75rem;right:0;width:2.5rem;height:2.5rem;border-radius:9999px;border:1px solid var(--gold);background:var(--green-deep);color:#fff;font-size:1.5rem;line-height:1;cursor:pointer;display:grid;place-items:center}
.video-close:hover{background:var(--gold);color:var(--on-gold)}

/* ---- contact page (final-update markup) ---- */
main .contact-card{background:var(--card);border-color:rgb(var(--gold-rgb)/.6);box-shadow:var(--shadow)}
main .contact-name{color:var(--head)!important;font-family:'Playfair Display',Georgia,serif!important}
main .contact-role{color:var(--ink);border-color:var(--gold)}
main .contact-link{color:var(--fg)}main .contact-link:hover{color:var(--ink);border-color:var(--gold)}
main .contact-line,main .contact-desc{color:var(--muted)}
main .owner-names li{border-top-color:rgb(var(--gold-rgb)/.5)}
</style>
</head>
<body class="antialiased">
  <header class="site-header" x-data="{ open: false }">
    <div class="header-bar">
      <a href="{{ route('home') }}" class="brand" aria-label="Ali Brother Foods - home"><img src="{{ asset('images/logo-mark.svg') }}" alt="" width="44" height="44"><span class="brand-text"><span class="brand-name">ALI BROTHER</span><span class="brand-sub">FOODS</span></span></a>
      <button type="button" class="nav-toggle" @click="open = !open" :aria-expanded="open" aria-label="Menu">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      </button>
      <nav class="nav-wrap" :class="{ open: open }" aria-label="Main">
        @foreach($links as [$label, $url, $active, $icon])<a href="{{ $url }}" class="nav-link {{ $active ? 'active' : '' }}" @if($active) aria-current="page" @endif>{!! $icon !!}{{ $label }}</a>@endforeach
        <a href="{{ route('booking.create') }}" class="btn-book"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 2v4"/><path d="M16 2v4"/><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M3 10h18"/><path d="m9 16 2 2 4-4"/></svg>Book Now</a>
      </nav>
    </div>
  </header>
  <main>@yield('content')</main>
  <footer class="site-footer">
    @php
      $cp = config('abf.contact_person');
      $fd = preg_replace('/\D+/', '', (string) ($cp['phone'] ?? ''));
      if (str_starts_with($fd, '0')) { $fd = '92' . substr($fd, 1); }
      $fwa = !empty($cp['whatsapp']) ? 'https://wa.me/' . \App\Services\WhatsAppService::normalize($cp['whatsapp']) : \App\Models\Setting::whatsapp()->link();
    @endphp
    <div class="footer-grid">
      <div>
        <a href="{{ route('home') }}" class="brand" aria-label="Ali Brother Foods - home"><img src="{{ asset('images/logo-mark.svg') }}" alt="" width="40" height="40"><span class="brand-text"><span class="brand-name">ALI BROTHER</span><span class="brand-sub">FOODS</span></span></a>
        <p style="margin-top:1rem">Fresh food and catering for weddings, family gatherings, corporate events and bulk orders.</p>
      </div>
      <div class="links">
        <h4>Quick Links</h4>
        <a href="{{ route('home') }}">Home</a><a href="{{ route('menu') }}">Menu</a><a href="{{ route('services') }}">Services</a><a href="{{ route('gallery') }}">Gallery</a><a href="{{ route('reviews') }}">Reviews</a>
        @if(\Illuminate\Support\Facades\Route::has('faq'))<a href="{{ route('faq') }}">FAQ</a>@endif
        <a href="{{ route('about') }}">About</a><a href="{{ route('contact') }}">Contact</a><a href="{{ route('booking.track') }}">Track booking</a>
      </div>
      <div>
        <h4>Contact</h4>
        @if(!empty($cp['name']))<p>{{ $cp['name'] }}</p>@endif
        @if($fd !== '')<p><a href="tel:+{{ $fd }}">{{ $cp['phone'] }}</a></p>@endif
        <p><a href="{{ $fwa }}" target="_blank" rel="noopener">Chat on WhatsApp</a></p>
        @if(!empty($s['address']))<p>{{ $s['address'] }}</p>@endif @if(!empty($s['business_hours']))<p>{{ $s['business_hours'] }}</p>@endif
        @foreach(['facebook_url' => 'Facebook', 'instagram_url' => 'Instagram', 'tiktok_url' => 'TikTok', 'youtube_url' => 'YouTube'] as $sk => $sl)@if(!empty($s[$sk]))<p><a href="{{ $s[$sk] }}" target="_blank" rel="noopener">{{ $sl }}</a></p>@endif @endforeach
      </div>
    </div>
    <p class="copy">&copy; {{ date('Y') }} {{ $name }}. All rights reserved.</p>
  </footer>
  <a href="{{ \App\Models\Setting::whatsapp()->link('Hello '.$name) }}" target="_blank" rel="noopener" class="wa-float" aria-label="Chat on WhatsApp"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>Chat on WhatsApp</a>
</body></html>