<?php
namespace App\Http\Controllers;

use App\Models\{Category, FoodItem, Setting};

class MenuController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_published', true)->orderBy('sort_order')
            ->with(['foodItems' => fn ($q) => $q->public()->with('priceOptions')->orderBy('sort_order')])->get();
        return view('menu.index', compact('categories'));
    }

    public function show(string $slug)
    {
        $item = FoodItem::public()->where('slug', $slug)->with('priceOptions', 'images', 'category')->firstOrFail();
        return view('menu.show', ['item' => $item, 'wa' => Setting::whatsapp()->link()]);
    }
}
