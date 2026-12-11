<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Offering};
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OfferingAdminController extends Controller
{
    public function index(string $type, Request $r)
    {
        abort_unless(in_array($type, ['service', 'package']), 404);
        return view('admin.offerings.index', ['type' => $type, 'items' => Offering::where('type', $type)->orderBy('sort_order')->get(),
            'edit' => $r->edit ? Offering::where('type', $type)->findOrFail($r->edit) : new Offering]);
    }

    public function save(Request $r, string $type, ?Offering $offering = null)
    {
        abort_unless(in_array($type, ['service', 'package']), 404);
        $d = $r->validate(['title.en' => 'required|max:160', 'title.ur' => 'nullable|max:160', 'description.en' => 'nullable|max:3000', 'description.ur' => 'nullable|max:3000',
            'included' => 'nullable|string|max:3000', 'price' => 'nullable|numeric|min:0', 'price_note' => 'nullable|max:60', 'serves' => 'nullable|integer|min:1', 'sort_order' => 'nullable|integer|min:0|max:100000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        $o = $offering ?? new Offering(['type' => $type, 'slug' => Str::slug($d['title']['en']) . '-' . Str::lower(Str::random(3))]);
        abort_if($o->exists && $o->type !== $type, 404);
        $o->fill(['title' => array_filter($d['title']), 'description' => array_filter($d['description'] ?? []) ?: null,
            'included' => $d['included'] ? array_values(array_filter(array_map('trim', explode("\n", $d['included'])))) : null,
            'price' => $d['price'] ?? null, 'price_note' => $d['price_note'] ?? null, 'serves' => $d['serves'] ?? null, 'sort_order' => $d['sort_order'] ?? 0, 'is_published' => $r->boolean('is_published')]);
        if ($r->hasFile('image')) { if ($o->image) Storage::disk('public')->delete($o->image); $o->image = ImageStore::store($r->file('image'), 'offerings'); }
        $o->save(); AuditLog::record("$type.saved", $o);
        return redirect()->route('admin.offerings', $type)->with('ok', 'Saved.');
    }

    public function destroy(string $type, Offering $offering) { $offering->delete(); AuditLog::record("$type.deleted"); return back()->with('ok', 'Deleted.'); }
}
