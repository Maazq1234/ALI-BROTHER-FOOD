<x-app-layout><div class="adm-page" style="max-width:60rem">
<h1 class="adm-title">{{ $type === 'service' ? 'Services' : 'Packages' }}</h1>
<div class="adm-actions" style="margin-bottom:1rem"><a class="btn {{ $type === 'service' ? 'navy' : 'outline' }}" href="{{ route('admin.offerings', 'service') }}">Services</a><a class="btn {{ $type === 'package' ? 'navy' : 'outline' }}" href="{{ route('admin.offerings', 'package') }}">Packages</a></div>
<div class="adm-card"><h2>{{ $edit->exists ? 'Edit' : 'Add' }} {{ $type }}</h2>
<form method="POST" enctype="multipart/form-data" action="{{ $edit->exists ? route('admin.offerings.update', [$type, $edit]) : route('admin.offerings.create', $type) }}">@csrf
<div class="adm-grid c2">
 <div style="grid-column:1/-1"><label class="f">Title *</label><input name="title[en]" required maxlength="160" value="{{ old('title.en', $edit->title['en'] ?? '') }}"></div>
 <div style="grid-column:1/-1"><label class="f">Description</label><textarea name="description[en]" rows="3" maxlength="3000">{{ old('description.en', $edit->description['en'] ?? '') }}</textarea></div>
 <div style="grid-column:1/-1"><label class="f">Included items (one per line)</label><textarea name="included" rows="3" maxlength="3000">{{ old('included', implode("\n", $edit->included ?? [])) }}</textarea></div>
 <div><label class="f">Price PKR (leave blank = quotation only)</label><input type="number" step="0.01" min="0" name="price" value="{{ old('price', $edit->price) }}"></div>
 <div><label class="f">Price note (e.g. per person)</label><input name="price_note" maxlength="60" value="{{ old('price_note', $edit->price_note) }}"></div>
 <div><label class="f">Serves (people)</label><input type="number" min="1" name="serves" value="{{ old('serves', $edit->serves) }}"></div>
 <div><label class="f">Display order</label><input type="number" min="0" name="sort_order" value="{{ old('sort_order', $edit->sort_order) }}"></div>
 <div><label class="f">Image</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@if($edit->image)<img src="{{ asset('storage/' . $edit->image) }}" alt="" style="height:4rem;margin-top:.4rem;border-radius:.4rem">@endif</div>
 <label class="chk"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $edit->exists ? $edit->is_published : true))> Visible on website</label>
</div>
<div class="adm-actions" style="margin-top:.8rem"><button class="btn navy">Save</button>@if($edit->exists)<a class="btn outline" href="{{ route('admin.offerings', $type) }}">Cancel</a>@endif</div></form></div>
<div class="adm-card"><h2>All {{ $type === 'service' ? 'services' : 'packages' }} ({{ $items->count() }})</h2>
@forelse($items as $i)<div class="adm-row">@if($i->image)<img src="{{ asset('storage/' . $i->image) }}" alt="" style="height:2.6rem;width:3.6rem;object-fit:cover;border-radius:.4rem">@endif<span style="flex:1;min-width:10rem"><b>{{ $i->title['en'] ?? '' }}</b> @unless($i->is_published)<span class="badge">Hidden</span>@endunless<br><span class="muted">{{ $i->price ? 'Rs. ' . number_format($i->price) . ' ' . $i->price_note : 'Quotation only' }}</span></span>
<a class="btn sm outline" href="{{ route('admin.offerings', [$type, 'edit' => $i->id]) }}">Edit</a>
<form method="POST" action="{{ route('admin.offerings.destroy', [$type, $i]) }}" onsubmit="return confirm('Delete this item?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div>@empty<p class="muted">Nothing here yet.</p>@endforelse</div>
</div></x-app-layout>
