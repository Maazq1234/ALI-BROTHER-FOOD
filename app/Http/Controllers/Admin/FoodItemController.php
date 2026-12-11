<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Category, FoodImage, FoodItem};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{DB, Storage};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class FoodItemController extends Controller
{
    public function index(Request $r)
    {
        $items = FoodItem::with('category', 'priceOptions')
            ->when($r->q, fn ($q, $s) => $q->where('slug', 'like', '%' . Str::slug($s) . '%'))
            ->latest()->paginate(20)->withQueryString();
        return view('admin.food.index', compact('items'));
    }

    public function create() { return view('admin.food.form', ['item' => new FoodItem, 'categories' => Category::all()]); }
    public function edit(FoodItem $food) { return view('admin.food.form', ['item' => $food->load('priceOptions', 'images'), 'categories' => Category::all()]); }

    public function store(Request $r)
    {
        $item = DB::transaction(fn () => $this->save(new FoodItem, $r));
        AuditLog::record('food.created', $item);
        return redirect()->route('admin.food.edit', $item)->with('ok', 'Saved.');
    }

    public function update(Request $r, FoodItem $food)
    {
        DB::transaction(fn () => $this->save($food, $r));
        AuditLog::record('food.updated', $food, $food->getChanges());
        return back()->with('ok', 'Saved.');
    }

    public function toggle(FoodItem $food)
    {
        $food->update(['is_available' => !$food->is_available]);
        AuditLog::record('food.availability', $food);
        return back()->with('ok', $food->is_available ? 'Dish is available.' : 'Dish is switched off.');
    }
    /** Soft-delete only: historical quotations keep their own price snapshots. */
    public function destroy(FoodItem $food)
    {
        $food->update(['status' => 'archived']);
        $food->delete();
        AuditLog::record('food.deleted', $food);
        return redirect()->route('admin.food.index');
    }

    private function save(FoodItem $item, Request $r): FoodItem
    {
        $d = $r->validate([
            'category_id' => 'required|exists:categories,id',
            'title.en' => 'required|string|max:160', 'title.ur' => 'nullable|string|max:160',
            'short_description.en' => 'nullable|string|max:300', 'short_description.ur' => 'nullable|string|max:300',
            'description.en' => 'nullable|string|max:5000', 'description.ur' => 'nullable|string|max:5000',
            'ingredients.en' => 'nullable|string|max:2000', 'ingredients.ur' => 'nullable|string|max:2000', // optional
            'allergens.en' => 'nullable|string|max:1000', 'allergens.ur' => 'nullable|string|max:1000',
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'slug' => ['nullable', 'alpha_dash', Rule::unique('food_items', 'slug')->ignore($item->id)],
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'extra_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'alt' => 'nullable|string|max:160',
            'options' => 'array', 'options.*.unit_label' => 'required|string|max:60',
            'options.*.unit_price' => 'required|numeric|min:0|max:99999999',
            'options.*.min_qty' => 'required|numeric|gt:0', 'options.*.qty_step' => 'required|numeric|gt:0',
            'options.*.max_qty' => 'nullable|numeric|gte:options.*.min_qty',
        ]);
        $clean = fn (?array $a) => $a ? array_filter(array_map('trim', $a)) ?: null : null; // blank ingredients => null, not shown publicly
        $item->fill([
            'category_id' => $d['category_id'], 'title' => $clean($d['title']),
            'short_description' => $clean($d['short_description'] ?? null), 'description' => $clean($d['description'] ?? null),
            'ingredients' => $clean($d['ingredients'] ?? null), 'allergens' => $clean($d['allergens'] ?? null),
            'status' => $d['status'], 'slug' => $d['slug'] ?: Str::slug($d['title']['en']) . '-' . Str::lower(Str::random(4)),
            'is_featured' => $r->boolean('is_featured'), 'is_available' => $r->has('is_available') ? $r->boolean('is_available') : true, 'quote_only' => $r->boolean('quote_only'),
        ]);
        if ($r->hasFile('main_image')) {
            if ($item->main_image) Storage::disk('public')->delete($item->main_image);
            $item->main_image = $this->storeImage($r->file('main_image'));
        }
        $item->save();
        foreach ($r->file('extra_images', []) as $i => $f) {
            FoodImage::create(['food_item_id' => $item->id, 'path' => $this->storeImage($f), 'alt' => $d['alt'] ?? null, 'sort_order' => $i]);
        }
        // Replace price options. Past quotations are unaffected: they hold snapshots.
        $item->priceOptions()->delete();
        foreach ($d['options'] ?? [] as $o) $item->priceOptions()->create($o + ['is_available' => true]);
        return $item;
    }

    /** Random server-generated name; extension derived from the real MIME type, never the client's. */
    private function storeImage($file): string
    {
        $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$file->getMimeType()] ?? abort(422);
        return $file->storeAs('food', Str::uuid() . '.' . $ext, 'public');
    }
}

