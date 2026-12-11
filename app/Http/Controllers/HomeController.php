<?php
namespace App\Http\Controllers;

use App\Models\{GalleryItem, Offering, Review, Setting};

class HomeController extends Controller
{
    /** Public pages show no prices: priced dishes/packages are not listed here; the Wedding menu section comes from MenuPackage. */
    public function __invoke()
    {
        return view('home', [
            'featured' => collect(),
            'services' => Offering::where('type', 'service')->where('is_published', true)->orderBy('sort_order')->limit(4)->get(),
            'packages' => collect(),
            'gallery' => GalleryItem::where('is_published', true)->orderBy('sort_order')->limit(4)->get(),
            'reviews' => Review::where('status', 'approved')->latest()->limit(3)->get(),
            'wa' => Setting::whatsapp(), 's' => Setting::pluck('value', 'key'),
        ]);
    }
}