<x-app-layout><div class="adm-page">
<h1 class="adm-title">Gallery</h1>
<div class="adm-card"><h2>Upload</h2>
<form method="POST" action="{{ route('admin.gallery.upload') }}" enctype="multipart/form-data">@csrf
<div class="adm-grid c2">
  <div><label class="f">Photos (several allowed)</label><input type="file" name="images[]" multiple accept="image/jpeg,image/png,image/webp"></div>
  <div><label class="f">Video (mp4, webm or mov, up to 50 MB)</label><input type="file" name="video" accept="video/mp4,video/webm,video/quicktime"></div>
  <div><label class="f">Video thumbnail (optional)</label><input type="file" name="poster" accept="image/jpeg,image/png,image/webp"></div>
  <div><label class="f">Caption / description</label><input name="alt" maxlength="160" placeholder="Shown as the picture description"></div>
  <div><label class="f">Category</label><input name="category" list="gcats" maxlength="60" placeholder="e.g. Buffet Setup"></div>
</div>
<datalist id="gcats"><option value="Buffet Setup"><option value="Barat"><option value="Walima"><option value="Mehndi"><option value="Live BBQ"><option value="Outdoor Catering"><option value="Wedding Food"><option value="Biryani"></datalist>
<div class="adm-actions" style="margin-top:.8rem"><button class="btn">Upload</button></div>
<p class="muted" style="margin:.6rem 0 0">Large videos need a higher PHP upload limit (upload_max_filesize and post_max_size in php.ini).</p>
</form></div>

<div class="adm-card"><h2>Photos and videos ({{ $items->count() }})</h2>
@forelse($items as $g)
<div class="adm-row" style="align-items:flex-start;gap:1rem">
  <div style="width:9rem;flex:none">
  @if($g->type === 'video')
    <div style="position:relative;height:6rem;border-radius:.5rem;overflow:hidden;background:#142B4A">@if($g->poster)<img src="{{ asset('storage/' . $g->poster) }}" alt="" style="height:6rem;width:100%;object-fit:cover;opacity:.8">@endif<span style="position:absolute;inset:0;display:grid;place-items:center;color:#fff;font-weight:600;font-size:.8rem">VIDEO</span></div>
  @else<img src="{{ asset('storage/' . $g->path) }}" alt="{{ $g->alt }}" loading="lazy" style="height:6rem;width:100%;object-fit:cover;border-radius:.5rem">@endif
  </div>
  <form method="POST" action="{{ route('admin.gallery.update', $g) }}" class="adm-grid c3" style="flex:1;min-width:15rem;align-items:end">@csrf @method('PUT')
    <div><label class="f">Caption</label><input name="alt" value="{{ $g->alt }}" maxlength="160"></div>
    <div><label class="f">Category</label><input name="category" value="{{ $g->category }}" maxlength="60"></div>
    <div><label class="f">Display order</label><input type="number" name="sort_order" value="{{ $g->sort_order }}" min="0"></div>
    <label class="chk"><input type="checkbox" name="is_published" value="1" @checked($g->is_published)> Show on website</label>
    <div class="adm-actions"><button class="btn sm navy">Save</button></div>
  </form>
  <form method="POST" action="{{ route('admin.gallery.destroy', $g) }}" onsubmit="return confirm('Delete this item permanently?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form>
</div>
@empty<p class="muted">Nothing uploaded yet.</p>@endforelse</div>
</div></x-app-layout>
