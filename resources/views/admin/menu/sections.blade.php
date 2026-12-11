<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">Menu categories</h1>
@include('admin.menu._tabs')
<div class="adm-card"><h2>Add category</h2>
<form method="POST" action="{{ route('admin.menu.sections.create') }}" class="adm-actions" style="align-items:flex-end">@csrf
<div style="flex:1;min-width:12rem"><label class="f">Name *</label><input name="name[en]" required maxlength="80"></div>
<div style="width:7rem"><label class="f">Display order</label><input type="number" name="sort_order" value="0"></div>
<label class="chk"><input type="checkbox" name="is_active" value="1" checked> Active</label><button class="btn navy">Add category</button></form></div>
<div class="adm-card"><h2>All categories ({{ $sections->count() }})</h2>
@foreach($sections as $s)
<div class="adm-row"><form method="POST" action="{{ route('admin.menu.sections.update', $s) }}" class="adm-actions" style="flex:1;align-items:flex-end">@csrf
  <div style="flex:1;min-width:10rem"><label class="f">Name</label><input name="name[en]" value="{{ $s->name['en'] ?? '' }}" required maxlength="80"></div>
  <div style="width:6rem"><label class="f">Order</label><input type="number" name="sort_order" value="{{ $s->sort_order }}"></div>
  <label class="chk"><input type="checkbox" name="is_active" value="1" @checked($s->is_active)> Active</label>
  <button class="btn sm navy">Save</button><span class="muted">{{ $s->dishes_count }} dishes</span></form>
  <form method="POST" action="{{ route('admin.menu.sections.delete', $s) }}" onsubmit="return confirm('Delete this category?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div>
@endforeach</div>
</div></x-app-layout>
