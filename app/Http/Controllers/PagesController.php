<?php
namespace App\Http\Controllers;

use App\Models\{FoodItem, Offering, Setting};
use Illuminate\Support\Facades\Response;

class PagesController extends Controller
{
    public function offerings(string $type)
    {
        abort_unless(in_array($type, ['service', 'package']), 404);
        return view('pages.offerings', ['type' => $type, 'items' => Offering::where('type', $type)->where('is_published', true)->orderBy('sort_order')->get(),
            'wa' => Setting::whatsapp()]);
    }

    public function about() { return view('pages.about', ['text' => Setting::get('about_text')]); }

    public function sitemap()
    {
        $urls = collect([route('menu'), route('services'), route('packages'), route('gallery'), route('reviews'), route('contact'), route('about'), route('booking.create')]);
        $urls = $urls->merge(FoodItem::public()->pluck('slug')->map(fn ($s) => route('menu.show', $s)));
        $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'
            . $urls->map(fn ($u) => '<url><loc>' . e($u) . '</loc></url>')->join('') . '</urlset>';
        return Response::make($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        return response("User-agent: *\nDisallow: /admin\nDisallow: /webhooks\nDisallow: /book/thanks\nSitemap: " . route('sitemap') . "\n", 200, ['Content-Type' => 'text/plain']);
    }
}
