<x-app-layout><div class="adm-page">
<h1 class="adm-title">Contact messages <span class="badge warn" style="vertical-align:middle">{{ $unread }} unread</span></h1>
<form class="adm-card adm-filter" method="GET"><div><label class="f">Search</label><input type="search" name="q" value="{{ request('q') }}" placeholder="Name, phone, email or text"></div>
<div><label class="f">Show</label><select name="filter"><option value="">All</option><option value="unread" @selected(request('filter') === 'unread')>Unread</option><option value="read" @selected(request('filter') === 'read')>Read</option></select></div>
<div class="adm-actions"><button class="btn navy">Filter</button><a class="btn outline" href="{{ route('admin.inquiries') }}">Reset</a></div></form>
<div class="adm-card"><div class="adm-tablewrap"><table><tr><th>From</th><th>Message</th><th>Received</th><th>Status</th><th></th></tr>
@forelse($items as $i)<tr><td><a href="{{ route('admin.inquiries.show', $i) }}"><b>{{ $i->name }}</b></a><br><span class="muted">{{ $i->phone }} {{ $i->email }}</span></td>
<td>{{ \Illuminate\Support\Str::limit($i->message, 90) }}</td><td class="muted">{{ $i->created_at->format('d M Y H:i') }}</td><td><span class="badge {{ $i->handled ? '' : 'warn' }}">{{ $i->handled ? 'Read' : 'Unread' }}</span></td>
<td><div class="adm-actions" style="flex-wrap:nowrap"><a class="btn sm navy" href="{{ route('admin.inquiries.show', $i) }}">Open</a>
<form method="POST" action="{{ route('admin.inquiries.toggle', $i) }}">@csrf<button class="btn sm outline">{{ $i->handled ? 'Mark unread' : 'Mark read' }}</button></form>
<form method="POST" action="{{ route('admin.inquiries.destroy', $i) }}" onsubmit="return confirm('Delete this message permanently?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div></td></tr>
@empty<tr><td colspan="5" class="muted">No messages.</td></tr>@endforelse</table></div>{{ $items->links('admin.pagination') }}</div></div></x-app-layout>
