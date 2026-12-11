<x-app-layout><div class="adm-page" style="max-width:66rem">
<h1 class="adm-title">Dishes</h1>
@include('admin.menu._tabs')
<div class="adm-card"><h2>{{ $edit->exists ? 'Edit dish' : 'Add dish' }}</h2>
<form method="POST" enctype="multipart/form-data" action="{{ $edit->exists ? route('admin.menu.dishes.update', $edit) : route('admin.menu.dishes.create') }}">@csrf
<div class="adm-grid c2">
 <div><label class="f">Category (section) *</label><select name="section_id" required><option value="">Choose...</option>@foreach($sections as $s)<option value="{{ $s->id }}" @selected(old('section_id', $edit->section_id) == $s->id)>{{ $s->name['en'] ?? '' }}</option>@endforeach</select></div>
 <div><label class="f">Display order</label><input type="number" name="sort_order" value="{{ old('sort_order', $edit->sort_order) }}"></div>
 <div><label class="f">Dish name *</label><input name="name[en]" required maxlength="120" value="{{ old('name.en', $edit->name['en'] ?? '') }}"></div>
 <div><label class="f">Image (optional)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@if($edit->image)<img src="{{ asset('storage/' . $edit->image) }}" alt="" style="height:3.5rem;margin-top:.4rem;border-radius:.4rem">@endif</div>
 <div style="grid-column:1/-1"><label class="f">Description (optional)</label><input name="description[en]" maxlength="1000" value="{{ old('description.en', $edit->description['en'] ?? '') }}"></div>
 <div style="grid-column:1/-1"><label class="f">Ingredients (optional)</label><input name="ingredients[en]" maxlength="1000" value="{{ old('ingredients.en', $edit->ingredients['en'] ?? '') }}"></div>
 <div><label class="f">Single Dish Menu category</label><select name="single_slot"><option value="">Not in the Single Dish Menu</option>@foreach(config('abf.single_slots') as $k => $l)<option value="{{ $k }}" @selected(old('single_slot', $edit->single_slot) === $k)>{{ $l }} (customer picks exactly one)</option>@endforeach</select></div>
 <div><label class="f">Availability</label>
   <label class="chk"><input type="checkbox" name="in_multiple" value="1" @checked(old('in_multiple', $edit->exists ? $edit->in_multiple : true))> Show in the Multiple Dish Menu</label>
   <label class="chk"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $edit->exists ? $edit->is_active : true))> Active (visible to customers)</label></div>
 <div><label class="f">Dish rate PKR (admin only, optional)</label><input type="number" step="0.01" min="0" name="rate" value="{{ old('rate', $edit->rate) }}"></div>
</div>
<div class="adm-actions" style="margin-top:.8rem"><button class="btn navy">Save dish</button>@if($edit->exists)<a class="btn outline" href="{{ route('admin.menu.dishes') }}">Cancel / new dish</a>@endif</div></form></div>

@foreach($sections as $s)
<div class="adm-card"><h3 style="margin:0 0 .4rem">{{ $s->name['en'] ?? '' }} @unless($s->is_active)<span class="badge">Hidden</span>@endunless</h3>
@forelse($s->dishes as $d)<div class="adm-row">
 @if($d->image)<img src="{{ asset('storage/' . $d->image) }}" alt="" style="height:2.4rem;width:2.4rem;object-fit:cover;border-radius:.4rem">@endif
 <span style="flex:1;min-width:12rem">{{ $d->name['en'] ?? '' }} @unless($d->is_active)<span class="badge bad">Off</span>@endunless
  @if($d->single_slot)<span class="badge">Single: {{ config('abf.single_slots')[$d->single_slot] ?? $d->single_slot }}</span>@endif @if($d->in_multiple)<span class="badge">Multiple</span>@endif</span>
 <a class="btn sm outline" href="{{ route('admin.menu.dishes', ['edit' => $d->id]) }}">Edit</a>
 <form method="POST" action="{{ route('admin.menu.dishes.delete', $d) }}" onsubmit="return confirm('Delete this dish?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div>
@empty<p class="muted">No dishes.</p>@endforelse</div>
@endforeach
</div></x-app-layout>
