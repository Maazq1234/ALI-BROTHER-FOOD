<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">Reviews</h1>
<div class="adm-actions" style="margin-bottom:1rem">
  <a class="btn {{ request('status') ? 'outline' : 'navy' }}" href="{{ route('admin.reviews') }}">All</a>
  @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $k => $l)<a class="btn {{ request('status') === $k ? 'navy' : 'outline' }}" href="{{ route('admin.reviews', ['status' => $k]) }}">{{ $l }} ({{ $counts[$k] ?? 0 }})</a>@endforeach</div>
@forelse($reviews as $r)
<div class="adm-card"><div style="display:flex;flex-wrap:wrap;gap:.6rem;align-items:center"><b>{{ $r->display_name }}</b><span style="color:var(--gold-dark);letter-spacing:.1em">{{ str_repeat('★', max(0, min(5, (int) $r->rating))) }}</span>
<span class="badge {{ $r->status === 'approved' ? 'ok' : ($r->status === 'rejected' ? 'bad' : 'warn') }}">{{ ucfirst($r->status) }}</span><span class="muted" style="margin-left:auto">{{ $r->created_at->format('d M Y') }}</span></div>
<p style="margin:.6rem 0;white-space:pre-line">{{ $r->body }}</p>
<div class="adm-actions">
<form method="POST" action="{{ route('admin.reviews.moderate', $r) }}">@csrf<button name="status" value="approved" class="btn sm ok">Approve</button></form>
<form method="POST" action="{{ route('admin.reviews.moderate', $r) }}">@csrf<button name="status" value="rejected" class="btn sm outline">Reject</button></form>
<form method="POST" action="{{ route('admin.reviews.destroy', $r) }}" onsubmit="return confirm('Delete this review permanently?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div></div>
@empty<div class="adm-card"><p class="muted">No reviews here.</p></div>@endforelse
{{ $reviews->links('admin.pagination') }}</div></x-app-layout>
