<x-app-layout><div class="adm-page" style="max-width:52rem">
<h1 class="adm-title">Settings</h1>
<form method="POST" action="{{ route('admin.settings.update') }}">@csrf
@php
  $groups = [
   'Business information' => ['business_name' => 'Business name', 'business_email' => 'Business email', 'address' => 'Address', 'business_hours' => 'Business hours', 'about_text' => 'About us text'],
   'Contact details' => ['phone' => 'Phone', 'whatsapp_number' => 'WhatsApp number (e.g. +923135020472)', 'google_maps_url' => 'Google Maps link (optional)'],
   'Social media links' => ['facebook_url' => 'Facebook page URL', 'instagram_url' => 'Instagram URL', 'tiktok_url' => 'TikTok URL', 'youtube_url' => 'YouTube URL'],
   'Booking rules' => ['max_events_per_day' => 'Max confirmed events per day (0 = no limit)', 'quotation_valid_days' => 'Quotation valid for (days)'],
  ];
@endphp
@foreach($groups as $title => $fields)
<div class="adm-card"><h2>{{ $title }}</h2><div class="adm-grid c2">
@foreach($fields as $k => $l)
  <div @if($k === 'about_text' || $k === 'address') style="grid-column:1/-1" @endif><label class="f">{{ $l }}</label>
  @if($k === 'about_text')<textarea name="{{ $k }}" rows="4" maxlength="5000">{{ old($k, $s[$k] ?? '') }}</textarea>
  @else<input name="{{ $k }}" value="{{ old($k, $s[$k] ?? ($k === 'whatsapp_number' ? config('abf.whatsapp_number') : '')) }}" @if(str_ends_with($k, '_url')) type="url" placeholder="https://" @endif>@endif</div>
@endforeach
</div></div>
@endforeach
<button class="btn">Save settings</button>
<p class="muted" style="margin-top:.8rem">Email (SMTP) and payment secrets live in the .env file, never here.</p>
</form></div></x-app-layout>
