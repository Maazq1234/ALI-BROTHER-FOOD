<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">Priced dish categories</h1>
<div class="adm-actions" style="margin-bottom:1rem"><a class="btn outline" href="{{ route('admin.food.index') }}">&larr; Priced dishes</a></div>
<div class="adm-card"><h2>Add category</h2><form method="POST" action="{{ route('admin.categories.store') }}" class="adm-actions" style="align-items:flex-end">@csrf
<div style="flex:1;min-width:12rem"><label class="f">Name *</label><input name="name[en]" required maxlength="80"></div><div style="width:7rem"><label class="f">Order</label><input type="number" name="sort_order" value="0"></div><button class="btn navy">Add</button></form></div>
<div class="adm-card"><h2>All categories ({{ $categories->count() }})</h2>
@foreach($categories as $c)<div class="adm-row" style="align-items:flex-end">
<form method="POST" action="{{ route('admin.categories.update', $c) }}" class="adm-actions" style="flex:1;align-items:flex-end">@csrf @method('PUT')
<div style="flex:1;min-width:10rem"><label class="f">Name</label><input name="name[en]" value="{{ $c->name['en'] ?? '' }}" required maxlength="80"></div><div style="width:6rem"><label class="f">Order</label><input type="number" name="sort_order" value="{{ $c->sort_order }}"></div>
<label class="chk"><input type="checkbox" name="is_published" value="1" @checked($c->is_published)> Shown</label><button class="btn sm navy">Save</button><span class="muted">{{ $c->food_items_count }} dishes</span></form>
<form method="POST" action="{{ route('admin.categories.destroy', $c) }}" class="adm-actions" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')
@if($c->food_items_count)<select name="reassign_to" style="max-width:14rem">@foreach($categories->where('id', '!=', $c->id) as $o)<option value="{{ $o->id }}">Move dishes to {{ $o->name['en'] ?? '' }}</option>@endforeach</select>@endif<button class="btn sm danger">Delete</button></form></div>@endforeach</div>
</div></x-app-layout>
