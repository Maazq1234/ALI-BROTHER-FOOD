<?php
use App\Http\Controllers\Admin\FoodItemController;
use Illuminate\Support\Facades\Route;

// In bootstrap/app.php: ->withRouting(... then) load this file under prefix 'admin' and register alias 'role'.
Route::middleware(['auth', 'verified', 'role:menu_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('food', FoodItemController::class)->except('show');
});

use App\Http\Controllers\Admin\BookingAdminController;
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('bookings', [BookingAdminController::class, 'index'])->name('bookings.index');
    Route::get('bookings/{booking}', [BookingAdminController::class, 'show'])->name('bookings.show');
    Route::post('bookings/{booking}/status', [BookingAdminController::class, 'status'])->name('bookings.status');
    Route::post('bookings/{booking}/quotation', [BookingAdminController::class, 'quotation'])->name('bookings.quotation');
});

use App\Http\Controllers\Admin\{BookingWorkflowController, CustomerAdminController, InquiryAdminController, MenuPricingController};
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('bookings/{booking}/review', [BookingWorkflowController::class, 'review'])->name('bookings.review');
    Route::post('bookings/{booking}/confirm', [BookingWorkflowController::class, 'confirm'])->name('bookings.confirm');
    Route::post('bookings/{booking}/cancel', [BookingWorkflowController::class, 'cancel'])->name('bookings.cancel');
    Route::post('bookings/{booking}/complete', [BookingWorkflowController::class, 'complete'])->name('bookings.complete');
    Route::post('bookings/{booking}/whatsapp/{type}', [BookingWorkflowController::class, 'whatsapp'])->name('bookings.whatsapp');
    Route::get('customers', [CustomerAdminController::class, 'index'])->name('customers');
    Route::get('customers/view', [CustomerAdminController::class, 'show'])->name('customers.show');
    Route::get('inquiries', [InquiryAdminController::class, 'index'])->name('inquiries');
    Route::post('inquiries/{inquiry}/toggle', [InquiryAdminController::class, 'toggle'])->name('inquiries.toggle');
});
Route::middleware(['auth', 'verified', 'role:menu_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('menu/pricing', [MenuPricingController::class, 'edit'])->name('menu.pricing');
    Route::post('menu/pricing', [MenuPricingController::class, 'update'])->name('menu.pricing.update');
});

use App\Http\Controllers\Admin\InvoiceAdminController;
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('bookings/{booking}/invoice', [InvoiceAdminController::class, 'store'])->name('invoices.store');
    Route::get('invoices/{invoice}', [InvoiceAdminController::class, 'show'])->name('invoices.show');
    Route::post('invoices/{invoice}/pay', [InvoiceAdminController::class, 'pay'])->name('invoices.pay');
    Route::get('invoices/{invoice}/pdf', [InvoiceAdminController::class, 'pdf'])->name('invoices.pdf');
});

use App\Http\Controllers\Admin\{ContentAdminController, DashboardController, SettingsController};
Route::middleware(['auth', 'verified', 'role:content_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('reviews', [ContentAdminController::class, 'reviews'])->name('reviews');
    Route::post('reviews/{review}', [ContentAdminController::class, 'moderate'])->name('reviews.moderate');
    Route::get('gallery', [ContentAdminController::class, 'gallery'])->name('gallery');
    Route::post('gallery', [ContentAdminController::class, 'upload'])->name('gallery.upload');
    Route::delete('gallery/{item}', [ContentAdminController::class, 'destroyImage'])->name('gallery.destroy');
});
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('settings', [SettingsController::class, 'edit'])->name('settings');
    Route::post('settings', [SettingsController::class, 'update'])->name('settings.update');
});

use App\Http\Controllers\Admin\{BlockedDateAdminController, CategoryAdminController, OfferingAdminController};
Route::middleware(['auth', 'verified', 'role:menu_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('categories', [CategoryAdminController::class, 'index'])->name('categories');
    Route::post('categories', [CategoryAdminController::class, 'store'])->name('categories.store');
    Route::put('categories/{category}', [CategoryAdminController::class, 'update'])->name('categories.update');
    Route::delete('categories/{category}', [CategoryAdminController::class, 'destroy'])->name('categories.destroy');
    Route::get('offerings/{type}', [OfferingAdminController::class, 'index'])->name('offerings');
    Route::post('offerings/{type}', [OfferingAdminController::class, 'save'])->name('offerings.create');
    Route::post('offerings/{type}/{offering}', [OfferingAdminController::class, 'save'])->name('offerings.update');
    Route::delete('offerings/{type}/{offering}', [OfferingAdminController::class, 'destroy'])->name('offerings.destroy');
});
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('calendar', [BlockedDateAdminController::class, 'index'])->name('calendar');
    Route::post('calendar', [BlockedDateAdminController::class, 'store'])->name('calendar.store');
    Route::delete('calendar/{blocked}', [BlockedDateAdminController::class, 'destroy'])->name('calendar.destroy');
});

use App\Http\Controllers\Admin\FaqAdminController;
Route::middleware(['auth', 'verified', 'role:content_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('faqs', [FaqAdminController::class, 'index'])->name('faqs');
    Route::post('faqs', [FaqAdminController::class, 'save'])->name('faqs.create');
    Route::post('faqs/{faq}', [FaqAdminController::class, 'save'])->name('faqs.update');
    Route::delete('faqs/{faq}', [FaqAdminController::class, 'destroy'])->name('faqs.destroy');
});

use App\Http\Controllers\Admin\{MenuAdminController, MenuQuoteController};
Route::middleware(['auth', 'verified', 'role:menu_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('menu', [MenuAdminController::class, 'home'])->name('menu');
    Route::get('menu/sections', [MenuAdminController::class, 'sections'])->name('menu.sections');
    Route::post('menu/sections', [MenuAdminController::class, 'saveSection'])->name('menu.sections.create');
    Route::post('menu/sections/{section}', [MenuAdminController::class, 'saveSection'])->name('menu.sections.update');
    Route::delete('menu/sections/{section}', [MenuAdminController::class, 'deleteSection'])->name('menu.sections.delete');
    Route::get('menu/dishes', [MenuAdminController::class, 'dishes'])->name('menu.dishes');
    Route::post('menu/dishes', [MenuAdminController::class, 'saveDish'])->name('menu.dishes.create');
    Route::post('menu/dishes/{dish}', [MenuAdminController::class, 'saveDish'])->name('menu.dishes.update');
    Route::delete('menu/dishes/{dish}', [MenuAdminController::class, 'deleteDish'])->name('menu.dishes.delete');
    Route::get('menu/packages', [MenuAdminController::class, 'packages'])->name('menu.packages');
    Route::post('menu/packages', [MenuAdminController::class, 'savePackage'])->name('menu.packages.create');
    Route::post('menu/packages/{package}', [MenuAdminController::class, 'savePackage'])->name('menu.packages.update');
    Route::delete('menu/packages/{package}', [MenuAdminController::class, 'deletePackage'])->name('menu.packages.delete');
    Route::post('menu/hero', [MenuAdminController::class, 'hero'])->name('menu.hero');
});
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('bookings/{booking}/menu-quote', [MenuQuoteController::class, 'store'])->name('bookings.menuQuote');
});

// ---- admin panel upgrade: message details/delete, gallery edit, review delete, dish availability toggle
Route::middleware(['auth', 'verified', 'role:booking_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('inquiries/{inquiry}', [InquiryAdminController::class, 'show'])->name('inquiries.show');
    Route::delete('inquiries/{inquiry}', [InquiryAdminController::class, 'destroy'])->name('inquiries.destroy');
});
Route::middleware(['auth', 'verified', 'role:content_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::put('gallery/{item}', [ContentAdminController::class, 'updateImage'])->name('gallery.update');
    Route::delete('reviews/{review}', [ContentAdminController::class, 'destroyReview'])->name('reviews.destroy');
});
Route::middleware(['auth', 'verified', 'role:menu_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::post('food/{food}/toggle', [FoodItemController::class, 'toggle'])->name('food.toggle');
});

Route::middleware(['auth', 'verified', 'role:booking_manager,menu_manager,content_manager'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
});
