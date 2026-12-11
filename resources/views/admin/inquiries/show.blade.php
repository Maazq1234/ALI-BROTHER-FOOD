@php $wa = $i->phone ? preg_replace('/\D+/', '', preg_match('/^0/', $i->phone) ? '92' . substr($i->phone, 1) : $i->phone) : ''; @endphp
<x-app-layout><div class="adm-page" style="max-width:48rem">
<div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center;margin-bottom:1rem"><h1 class="adm-title" style="margin:0">Message from {{ $i->name }}</h1><a class="btn outline" style="margin-left:auto" href="{{ route('admin.inquiries') }}">&larr; All messages</a></div>
<div class="adm-card"><dl class="adm-kv"><dt>Name</dt><dd>{{ $i->name }}</dd><dt>Phone</dt><dd>{{ $i->phone ?: 'Not given' }}</dd><dt>Email</dt><dd>{{ $i->email ?: 'Not given' }}</dd><dt>Received</dt><dd>{{ $i->created_at->format('d M Y H:i') }}</dd><dt>Status</dt><dd><span class="badge {{ $i->handled ? '' : 'warn' }}">{{ $i->handled ? 'Read' : 'Unread' }}</span></dd></dl>
<hr style="border:0;border-top:1px solid var(--line);margin:1rem 0"><p style="white-space:pre-line;margin:0">{{ $i->message }}</p></div>
<div class="adm-card"><h2>Reply</h2><div class="adm-actions">
@if($wa !== '' && strlen($wa) >= 10)<a class="btn wa" target="_blank" rel="noopener" href="https://wa.me/{{ $wa }}?text={{ rawurlencode('Hello ' . $i->name . ', thank you for contacting Ali Brother Foods.') }}">Reply on WhatsApp</a>@endif
@if($i->email)<a class="btn navy" href="mailto:{{ $i->email }}?subject={{ rawurlencode('Your message to Ali Brother Foods') }}">Reply by email</a>@endif
@if($i->phone)<a class="btn outline" href="tel:{{ $i->phone }}">Call</a>@endif</div>
<p class="muted" style="margin:.6rem 0 0">Replies open in WhatsApp, your email app or the phone. The site does not send them for you.</p></div>
<div class="adm-actions"><form method="POST" action="{{ route('admin.inquiries.toggle', $i) }}">@csrf<button class="btn outline">{{ $i->handled ? 'Mark as unread' : 'Mark as read' }}</button></form>
<form method="POST" action="{{ route('admin.inquiries.destroy', $i) }}" onsubmit="return confirm('Delete this message permanently?')">@csrf @method('DELETE')<button class="btn danger">Delete message</button></form></div>
</div></x-app-layout>
