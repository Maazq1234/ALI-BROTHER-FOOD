<?php
namespace App\Http\Controllers;

use App\Models\{GalleryItem, Offering, Setting};

class HomeController extends Controller
{
    /** Public pages show no prices: priced dishes/packages are not listed here; the latest menu lives on /menu. Customer reviews live only on /reviews. */
    public function __invoke()
    {
        return view('home', [
            'featured' => collect(),
            'services' => Offering::where('type', 'service')->where('is_published', true)->orderBy('sort_order')->limit(4)->get(),
            'packages' => collect(),
            'gallery' => GalleryItem::where('is_published', true)->where('type', 'image')->orderBy('sort_order')->orderBy('id')->limit(4)->get(),
            'wa' => Setting::whatsapp(), 's' => Setting::pluck('value', 'key'),
        ]);
    }
}