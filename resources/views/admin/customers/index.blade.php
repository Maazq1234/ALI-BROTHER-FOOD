<x-app-layout><div class="adm-page">
<h1 class="adm-title">Customers</h1>
<form class="adm-card adm-filter" method="GET"><div><label class="f">Search name, phone or email</label><input type="search" name="q" value="{{ request('q') }}"></div><div class="adm-actions"><button class="btn navy">Search</button><a class="btn outline" href="{{ route('admin.customers') }}">Reset</a></div></form>
<div class="adm-card"><div class="adm-tablewrap"><table><tr><th>Name</th><th>Phone</th><th>Email</th><th>Bookings</th><th>Latest event</th><th></th></tr>
@forelse($rows as $c)<tr><td><a href="{{ route('admin.customers.show', ['phone' => $c->phone]) }}"><b>{{ $c->name }}</b></a></td><td>{{ $c->phone }}</td><td>{{ $c->email ?: '-' }}</td><td>{{ $c->bookings }}</td><td>{{ \Illuminate\Support\Carbon::parse($c->last_event)->format('d M Y') }}</td>
<td><a class="btn sm outline" href="{{ route('admin.customers.show', ['phone' => $c->phone]) }}">View details</a></td></tr>@empty<tr><td colspan="6" class="muted">No customers yet.</td></tr>@endforelse</table></div>{{ $rows->links('admin.pagination') }}</div></div></x-app-layout>
