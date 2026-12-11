<?php
namespace App\Http\Controllers;

use App\Jobs\SendLoggedMail;
use App\Models\{ContactInquiry, Review, Setting};
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function show() { return view('pages.contact', ['s' => Setting::pluck('value', 'key'), 'wa' => Setting::whatsapp()->link('Hello Ali Brother Foods')]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name' => 'required|max:120', 'phone' => 'nullable|max:20', 'email' => 'nullable|email|required_without:phone',
            'message' => 'required|max:3000', 'website' => 'prohibited']);   // honeypot
        $i = ContactInquiry::create($d);
        SendLoggedMail::notify('admin_inquiry', Setting::get('business_email'), 'New inquiry from ' . $i->name, [$i->message, $i->phone . ' ' . $i->email]);
        return back()->with('ok', 'Thank you. We received your message.');
    }

    public function reviews() { return view('pages.reviews', ['reviews' => Review::where('status', 'approved')->latest()->paginate(12)]); }

    public function storeReview(Request $r)
    {
        $d = $r->validate(['display_name' => 'required|max:80', 'rating' => 'required|integer|between:1,5', 'body' => 'required|min:10|max:1500', 'website' => 'prohibited']);
        Review::create($d + ['status' => 'pending']);   // never auto-published
        return back()->with('ok', 'Thanks. Your review will appear after moderation.');
    }

    public function gallery() { return view('pages.gallery', ['items' => \App\Models\GalleryItem::where('is_published', true)->orderBy('sort_order')->get()]); }
}
