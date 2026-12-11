<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, GalleryItem, Review};
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ContentAdminController extends Controller
{
    public function reviews(Request $r)
    {
        $reviews = Review::query()->when(in_array($r->status, ['pending', 'approved', 'rejected'], true), fn ($q) => $q->where('status', $r->status))
            ->orderByRaw("status='pending' desc")->latest()->paginate(20)->withQueryString();
        return view('admin.reviews.index', ['reviews' => $reviews, 'counts' => Review::selectRaw('status, count(*) c')->groupBy('status')->pluck('c', 'status')]);
    }
    public function destroyReview(Review $review) { $review->delete(); AuditLog::record('review.deleted'); return back()->with('ok', 'Review deleted.'); }
    public function updateImage(Request $r, GalleryItem $item)
    {
        $d = $r->validate(['alt' => 'nullable|max:160', 'category' => 'nullable|max:60', 'sort_order' => 'nullable|integer|min:0|max:100000']);
        $item->update(['alt' => $d['alt'] ?? null, 'category' => $d['category'] ?? null, 'sort_order' => $d['sort_order'] ?? 0, 'is_published' => $r->boolean('is_published')]);
        AuditLog::record('gallery.updated', $item);
        return back()->with('ok', 'Gallery item saved.');
    }

    public function moderate(Request $r, Review $review)
    {
        $review->update(['status' => $r->validate(['status' => 'required|in:approved,rejected,pending'])['status']]);
        AuditLog::record('review.' . $review->status, $review);
        return back()->with('ok', 'Review marked ' . $review->status . '.');
    }

    public function gallery() { return view('admin.gallery.index', ['items' => GalleryItem::orderBy('type')->orderBy('sort_order')->orderBy('id')->get()]); }

    public function upload(Request $r)
    {
        $d = $r->validate([
            'images.*' => 'image|mimes:jpg,jpeg,png,webp|max:4096',
            'video' => 'nullable|file|mimetypes:video/mp4,video/webm,video/quicktime|max:51200',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'alt' => 'nullable|max:160', 'category' => 'nullable|max:60',
        ]);
        if (!$r->hasFile('images') && !$r->hasFile('video')) return back()->withErrors(['images' => 'Choose at least one photo or a video.']);
        foreach ($r->file('images', []) as $f) {
            GalleryItem::create(['path' => ImageStore::store($f, 'gallery'), 'alt' => $d['alt'] ?? null, 'category' => $d['category'] ?? null, 'type' => 'image']);
        }
        if ($r->hasFile('video')) {
            $v = $r->file('video');
            $ext = ['video/mp4' => 'mp4', 'video/webm' => 'webm', 'video/quicktime' => 'mov'][$v->getMimeType()] ?? abort(422);
            $path = $v->storeAs('gallery/videos', Str::uuid() . '.' . $ext, 'public');
            $poster = $r->hasFile('poster') ? ImageStore::store($r->file('poster'), 'gallery/videos') : null;
            GalleryItem::create(['path' => $path, 'poster' => $poster, 'alt' => $d['alt'] ?? null, 'type' => 'video']);
        }
        AuditLog::record('gallery.uploaded');
        return back()->with('ok', 'Uploaded.');
    }

    public function destroyImage(GalleryItem $item)
    {
        Storage::disk('public')->delete(array_filter([$item->path, $item->poster]));
        $item->delete();
        AuditLog::record('gallery.deleted');
        return back()->with('ok', 'Deleted.');
    }
}