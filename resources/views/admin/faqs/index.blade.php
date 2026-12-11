<x-app-layout><div class="adm-page" style="max-width:56rem">
<h1 class="adm-title">FAQs</h1>
<div class="adm-card"><h2>{{ $edit->exists ? 'Edit FAQ' : 'Add FAQ' }}</h2>
<form method="POST" action="{{ $edit->exists ? route('admin.faqs.update', $edit) : route('admin.faqs.create') }}">@csrf
<div><label class="f">Question *</label><input name="question[en]" required maxlength="255" value="{{ old('question.en', $edit->question['en'] ?? '') }}"></div>
<div style="margin-top:.7rem"><label class="f">Answer *</label><textarea name="answer[en]" required rows="4" maxlength="2000">{{ old('answer.en', $edit->answer['en'] ?? '') }}</textarea></div>
<div class="adm-actions" style="margin-top:.7rem;align-items:flex-end"><div style="width:7rem"><label class="f">Display order</label><input type="number" name="sort_order" value="{{ old('sort_order', $edit->sort_order) }}"></div>
<label class="chk"><input type="checkbox" name="is_published" value="1" @checked(old('is_published', $edit->exists ? $edit->is_published : true))> Visible on website</label>
<button class="btn navy">Save FAQ</button>@if($edit->exists)<a class="btn outline" href="{{ route('admin.faqs') }}">Cancel</a>@endif</div></form></div>
<div class="adm-card"><h2>All FAQs ({{ $faqs->count() }})</h2>
@forelse($faqs as $f)<div class="adm-row"><span class="muted" style="width:2rem">{{ $f->sort_order }}</span><span style="flex:1;min-width:12rem">{{ $f->question['en'] ?? '' }} @unless($f->is_published)<span class="badge">Hidden</span>@endunless</span>
<a class="btn sm outline" href="{{ route('admin.faqs', ['edit' => $f->id]) }}">Edit</a>
<form method="POST" action="{{ route('admin.faqs.destroy', $f) }}" onsubmit="return confirm('Delete this FAQ?')">@csrf @method('DELETE')<button class="btn sm danger">Delete</button></form></div>@empty<p class="muted">No FAQs yet.</p>@endforelse</div>
</div></x-app-layout>
