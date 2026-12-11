<?php
namespace App\Http\Controllers;

use App\Models\GalleryItem;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $r)
    {
        $base = GalleryItem::where('is_published', true);
        $cats = (clone $base)->where('type', 'image')->whereNotNull('category')->distinct()->pluck('category');
        $images = (clone $base)->where('type', 'image')->when($r->category, fn ($q, $c) => $q->where('category', $c))->orderBy('sort_order')->orderBy('id')->get();
        $videos = (clone $base)->where('type', 'video')->orderBy('sort_order')->orderBy('id')->get();
        return view('pages.gallery', ['images' => $images, 'videos' => $videos, 'cats' => $cats, 'active' => $r->category]);
    }
}