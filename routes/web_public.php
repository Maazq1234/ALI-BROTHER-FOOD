<?php
use App\Http\Controllers\{EstimateController, MenuController};
use Illuminate\Support\Facades\Route;

// Append the SetLocale middleware to the 'web' group in bootstrap/app.php.
Route::get('/', \App\Http\Controllers\HomeController::class)->name('home');
Route::get('/menu', [MenuController::class, 'index'])->name('menu');
Route::get('/menu/{slug}', [MenuController::class, 'show'])->name('menu.show');
Route::post('/estimate', EstimateController::class)->middleware('throttle:30,1')->name('estimate');

use App\Http\Controllers\BookingController;
Route::get('/book', [BookingController::class, 'create'])->name('booking.create');
Route::post('/book', [BookingController::class, 'store'])->middleware('throttle:6,1')->name('booking.store');
Route::get('/book/thanks/{ref}', [BookingController::class, 'thanks'])->name('booking.thanks');
Route::get('/quotation/{quotation}/pdf', [BookingController::class, 'quotationPdf'])->name('quotation.pdf');

// Exempt from CSRF in bootstrap/app.php (validateCsrfTokens(except: ['webhooks/*'])); security comes from signature verification.
Route::post('/webhooks/payments/{driver}', \App\Http\Controllers\PaymentWebhookController::class)->middleware('throttle:120,1');

use App\Http\Controllers\ContactController;
Route::get('/contact', [ContactController::class, 'show'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:5,1')->name('contact.store');
Route::get('/reviews', [ContactController::class, 'reviews'])->name('reviews');
Route::post('/reviews', [ContactController::class, 'storeReview'])->middleware('throttle:3,10')->name('reviews.store');
Route::get('/gallery', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery');

use App\Http\Controllers\PagesController;
Route::get('/services', fn () => app(PagesController::class)->offerings('service'))->name('services');
Route::get('/packages', fn () => app(PagesController::class)->offerings('package'))->name('packages');
Route::get('/about', [PagesController::class, 'about'])->name('about');
Route::get('/sitemap.xml', [PagesController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PagesController::class, 'robots']);

// storage-fallback: serve public-disk files even when public/storage link is missing (Windows).
Route::get('/storage/{path}', function (string $path) {
    abort_if(str_contains($path, '..'), 404);
    abort_unless(\Illuminate\Support\Facades\Storage::disk('public')->exists($path), 404);
    return response()->file(\Illuminate\Support\Facades\Storage::disk('public')->path($path));   // supports Range requests, so videos play and seek on phones
})->where('path', '.*')->name('storage-fallback');
Route::get('/faq', fn () => view('pages.faq', ['faqs' => \App\Models\Faq::where('is_published', true)->orderBy('sort_order')->get()]))->name('faq');

// ---- menu system (later definitions replace the older priced menu routes)
Route::get('/menu', [\App\Http\Controllers\MenuPageController::class, 'index'])->name('menu');
Route::post('/menu/book', [\App\Http\Controllers\MenuPageController::class, 'book'])->middleware('throttle:6,1')->name('menu.book');
Route::get('/menu/thanks/{ref}', [\App\Http\Controllers\MenuPageController::class, 'thanks'])->name('menu.thanks');
Route::get('/menu/{slug}', fn () => redirect()->route('menu'))->name('menu.show');
Route::get('/book', fn () => redirect(route('menu') . '#booking'))->name('booking.create');
Route::get('/packages', fn () => redirect(route('menu') . '#packages'))->name('packages');
Route::post('/estimate', fn () => abort(404))->name('estimate');

// ---- reviews with star ratings (replaces the older reviews routes)
Route::get('/reviews', [\App\Http\Controllers\ReviewController::class, 'index'])->name('reviews');
Route::post('/reviews', [\App\Http\Controllers\ReviewController::class, 'store'])->middleware('throttle:3,10')->name('reviews.store');

// gallery-video-v1: gallery page with photos and videos
Route::get('/gallery', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery');

// ---- customer booking tracking (reference + phone) and customer dashboard
Route::get('/track', [\App\Http\Controllers\CustomerDashboardController::class, 'track'])->middleware('throttle:20,1')->name('booking.track');
