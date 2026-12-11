<div class="adm-actions" style="margin-bottom:.8rem">
@foreach([['Dishes', route('admin.menu.dishes'), 'admin.menu.dishes*'], ['Categories', route('admin.menu.sections'), 'admin.menu.sections*'], ['Menu pricing', route('admin.menu.pricing'), 'admin.menu.pricing*'], ['Wedding packages', route('admin.menu.packages'), 'admin.menu.packages*']] as [$l, $u, $pat])
<a href="{{ $u }}" class="btn {{ request()->routeIs($pat) ? 'navy' : 'outline' }}">{{ $l }}</a>@endforeach
<a href="{{ route('menu') }}" target="_blank" rel="noopener" class="btn outline">View public menu</a></div>
