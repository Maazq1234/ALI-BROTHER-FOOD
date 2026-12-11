@php $o = old('options', $item->priceOptions->map->only('unit_label', 'unit_price', 'min_qty', 'qty_step', 'max_qty')->all() ?: [['unit_label' => 'per kg', 'unit_price' => '', 'min_qty' => 1, 'qty_step' => 1, 'max_qty' => '']]); @endphp
<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">{{ $item->exists ? 'Edit priced dish' : 'New priced dish' }}</h1>
<form method="POST" enctype="multipart/form-data" action="{{ $item->exists ? route('admin.food.update', $item) : route('admin.food.store') }}">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="adm-card"><div class="adm-grid c2">
    <div><label class="f">Category *</label><select name="category_id" required>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $item->category_id) == $c->id)>{{ $c->name['en'] ?? '' }}</option>@endforeach</select></div>
    <div><label class="f">Title *</label><input name="title[en]" required maxlength="160" value="{{ old('title.en', $item->title['en'] ?? '') }}"></div>
    <div style="grid-column:1/-1"><label class="f">Description</label><textarea name="description[en]" rows="3" maxlength="5000">{{ old('description.en', $item->description['en'] ?? '') }}</textarea></div>
    <div style="grid-column:1/-1"><label class="f">Ingredients (optional)</label><textarea name="ingredients[en]" rows="2" maxlength="2000">{{ old('ingredients.en', $item->ingredients['en'] ?? '') }}</textarea></div>
    <div><label class="f">Main image</label><input type="file" name="main_image" accept="image/jpeg,image/png,image/webp">@if($item->main_image)<img src="{{ asset('storage/' . $item->main_image) }}" alt="" style="height:4rem;margin-top:.4rem;border-radius:.4rem">@endif</div>
    <div><label class="f">More images</label><input type="file" name="extra_images[]" multiple accept="image/jpeg,image/png,image/webp"></div>
  </div></div>
  <div class="adm-card" x-data="{ rows: {{ \Illuminate\Support\Js::from($o) }} }"><h2>Rates (any unit label)</h2>
    <template x-for="(r, i) in rows" :key="i"><div class="adm-grid" style="grid-template-columns:repeat(auto-fit,minmax(7rem,1fr));margin-bottom:.5rem">
      <div><label class="f">Unit (per kg)</label><input :name="`options[${i}][unit_label]`" x-model="r.unit_label"></div>
      <div><label class="f">Price PKR</label><input :name="`options[${i}][unit_price]`" x-model="r.unit_price"></div>
      <div><label class="f">Min qty</label><input :name="`options[${i}][min_qty]`" x-model="r.min_qty"></div>
      <div><label class="f">Step</label><input :name="`options[${i}][qty_step]`" x-model="r.qty_step"></div>
      <div><label class="f">Max qty</label><input :name="`options[${i}][max_qty]`" x-model="r.max_qty"></div>
      <div style="align-self:end"><button type="button" class="btn sm danger" @click="rows.splice(i, 1)">Remove</button></div></div></template>
    <button type="button" @click="rows.push({ unit_label: '', unit_price: '', min_qty: 1, qty_step: 1, max_qty: '' })" class="btn sm outline">+ Add rate</button>
  </div>
  <div class="adm-card"><div class="adm-grid c3">
    <div><label class="f">Status</label><select name="status">@foreach(['draft', 'published', 'archived'] as $s)<option value="{{ $s }}" @selected(old('status', $item->status ?? 'draft') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
    <div><label class="f">Options</label>
      <input type="hidden" name="is_available" value="0"><label class="chk"><input type="checkbox" name="is_available" value="1" @checked(old('is_available', $item->exists ? $item->is_available : true))> Available to order</label>
      <label class="chk"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $item->is_featured))> Featured</label>
      <label class="chk"><input type="checkbox" name="quote_only" value="1" @checked(old('quote_only', $item->quote_only))> Quotation only (no online price)</label></div>
  </div></div>
  <div class="adm-actions"><button class="btn navy">Save dish</button><a class="btn outline" href="{{ route('admin.food.index') }}">Back to list</a></div>
</form></div></x-app-layout>
