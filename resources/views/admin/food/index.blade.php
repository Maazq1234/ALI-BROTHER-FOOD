<x-app-layout><div class="adm-page" style="max-width:66rem">
<h1 class="adm-title">Priced dishes</h1>
<div class="adm-actions" style="margin-bottom:1rem"><a class="btn navy" href="{{ route('admin.food.index') }}">Dishes</a><a class="btn outline" href="{{ route('admin.categories') }}">Categories</a><a class="btn" href="{{ route('admin.food.create') }}">+ New dish</a></div>
<form method="GET" class="adm-card adm-filter"><div><label class="f">Search</label><input type="search" name="q" value="{{ request('q') }}" placeholder="Dish name"></div><div class="adm-actions"><button class="btn navy">Search</button><a class="btn outline" href="{{ route('admin.food.index') }}">Reset</a></div></form>
<div class="adm-card"><div class="adm-tablewrap"><table><tr><th>Dish</th><th>Category</th><th>Status</th><th>Available</th><th>Rates</th><th></th></tr>
@forelse($items as $i)<tr><td><b>{{ $i->t('title') }}</b></td><td>{{ $i->category->name['en'] ?? '-' }}</td><td><span class="badge {{ $i->status === 'published' ? 'ok' : '' }}">{{ ucfirst($i->status) }}</span></td>
<td><form method="POST" action="{{ route('admin.food.toggle', $i) }}">@csrf<button class="btn sm {{ $i->is_available ? 'ok' : 'outline' }}">{{ $i->is_available ? 'Available' : 'Off' }}</button></form></td>
<td>{{ $i->priceOptions->map(fn ($o) => 'Rs. ' . number_format($o->unit_price) . ' / ' . $o->unit_label)->join(', ') ?: 'No rate set' }}</td>
<td><div class="adm-actions" style="flex-wrap:nowrap"><a class="btn sm outline" href="{{ route('admin.food.edit', $i) }}">Edit</a>
<form method="POST" action="{{ route('admin.food.destroy', $i) }}" onsubmit="return confirm('Archive this dish? Old quotations keep their prices.')">@csrf @method('DELETE')<button class="btn sm danger">Archive</button></form></div></td></tr>
@empty<tr><td colspan="6" class="muted">No dishes found.</td></tr>@endforelse</table></div>{{ $items->links('admin.pagination') }}</div></div></x-app-layout>
