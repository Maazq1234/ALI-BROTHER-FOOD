@php $selected = $edit->exists ? $edit->dishes->pluck('id')->all() : []; @endphp
<x-app-layout><div class="adm-page" style="max-width:66rem">
<h1 class="adm-title">Wedding packages</h1>
@include('admin.menu._tabs')
<div class="adm-card"><h2>{{ $edit->exists ? 'Edit package' : 'Add package' }}</h2>
<form method="POST" enctype="multipart/form-data" action="{{ $edit->exists ? route('admin.menu.packages.update', $edit) : route('admin.menu.packages.create') }}">@csrf
<div class="adm-grid c2">
 <div><label class="f">Package name *</label><input name="name[en]" required maxlength="120" value="{{ old('name.en', $edit->name['en'] ?? '') }}"></div>
 <div><label class="f">Type</label><select name="package_type">@foreach(['single' => 'Single dish', 'multiple' => 'Multiple dishes', 'custom' => 'Custom'] as $k => $l)<option value="{{ $k }}" @selected(old('package_type', $edit->package_type ?? 'custom') === $k)>{{ $l }}</option>@endforeach</select></div>
 <div><label class="f">Display order</label><input type="number" name="sort_order" value="{{ old('sort_order', $edit->sort_order) }}"></div>
 <div><label class="f">Per-head rate PKR (admin only, optional)</label><input type="number" step="0.01" min="0" name="per_head_rate" value="{{ old('per_head_rate', $edit->per_head_rate) }}"></div>
 <div style="grid-column:1/-1"><label class="f">Description</label><textarea name="description[en]" rows="2" maxlength="2000">{{ old('description.en', $edit->description['en'] ?? '') }}</textarea></div>
 <div><label class="f">Package image</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@if($edit->image)<img src="{{ asset('storage/' . $edit->image) }}" alt="" style="height:4rem;margin-top:.4rem;border-radius:.4rem">@endif</div>
 <label class="chk"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $edit->exists ? $edit->is_active : true))> Active (visible on the menu page)</label>
</div>
<h3 style="margin:1rem 0 .3rem;font-size:1rem">Dishes included in this package</h3>
@foreach($sections as $s)@if($s->dishes->isNotEmpty())<div style="margin-top:.6rem"><b>{{ $s->name['en'] ?? '' }}</b><div class="adm-grid c3" style="margin-top:.3rem">
@foreach($s->dishes as $d)<label class="chk"><input type="checkbox" name="dish_ids[]" value="{{ $d->id }}" @checked(in_array($d->id, old('dish_ids', $selected)))> {{ $d->name['en'] ?? '' }}</label>@endforeach</div></div>@endif @endforeach
<div class="adm-actions" style="margin-top:1rem"><button class="btn navy">Save package</button>@if($edit->exists)<a class="btn outline" href="{{ route('admin.menu.packages') }}">Cancel / new package</a>@endif</div></form></div>

<div class="adm-card"><h2>All packages ({{ $packages->count() }})</h2>
@forelse($packages as $p)<div class="adm-row">@if($p->image)<img src="{{ asset('storage/' . $p->image) }}" alt="" style="height:2.6rem;width:3.6rem;object-fit:cover;border-radius:.4rem">@endif<span style="flex:1;min-width:10rem"><b>{{ $p->name['en'] ?? '' }}</b> <span class="muted">({{ $p->dishes_count }} dishes)</span> @unless($p->is_active)<span class="badge">Hidden</span>@endunless</span>
<a class="btn sm outline" href="{{ route('admin.menu.packages', ['edit' => $p->id]) }}">Edit</a>
<form method="POST" action="{{ route('admin.menu.packages.delete', $p) }}" onsubmit="return confirm('Delete this package?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div>@empty<p class="muted">No packages yet.</p>@endforelse</div>

<div class="adm-card"><h2>Menu page banner image</h2>
@if($hero)<img src="{{ asset('storage/' . $hero) }}" alt="" style="height:6rem;border-radius:.5rem;margin-bottom:.6rem">@endif
<form method="POST" action="{{ route('admin.menu.hero') }}" enctype="multipart/form-data" class="adm-actions">@csrf<input type="file" name="image" required accept="image/jpeg,image/png,image/webp" style="max-width:24rem"><button class="btn navy">Upload banner</button></form></div>
</div></x-app-layout>
