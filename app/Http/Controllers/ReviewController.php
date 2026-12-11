<?php
namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    /** Only approved reviews are counted or shown. */
    public function index()
    {
        $approved = Review::where('status', 'approved');
        $count = (clone $approved)->count();
        $avg = $count ? round((float) (clone $approved)->avg('rating'), 1) : null;
        $dist = (clone $approved)->selectRaw('rating, count(*) as c')->groupBy('rating')->pluck('c', 'rating');
        $reviews = (clone $approved)->latest()->paginate(9);
        return view('pages.reviews', compact('count', 'avg', 'dist', 'reviews'));
    }

    public function store(Request $r)
    {
        $d = $r->validate(['display_name' => 'required|max:80', 'rating' => 'required|integer|between:1,5', 'body' => 'required|min:10|max:1500', 'website' => 'prohibited']);
        Review::create(['display_name' => $d['display_name'], 'rating' => $d['rating'], 'body' => $d['body'], 'status' => 'pending']);
        return redirect()->route('reviews')->with('ok', 'Thank you. Your review will appear after it has been approved.');
    }
}