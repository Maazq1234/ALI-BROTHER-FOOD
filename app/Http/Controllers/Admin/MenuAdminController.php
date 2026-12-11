<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, MenuDish, MenuPackage, MenuSection, Setting};
use App\Support\ImageStore;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MenuAdminController extends Controller
{
    public function home() { return redirect()->route('admin.menu.sections'); }

    // ---- sections (categories)
    public function sections() { return view('admin.menu.sections', ['sections' => MenuSection::withCount('dishes')->orderBy('sort_order')->get()]); }

    public function saveSection(Request $r, ?MenuSection $section = null)
    {
        $d = $r->validate(['name.en' => 'required|max:80', 'name.ur' => 'nullable|max:80', 'sort_order' => 'nullable|integer']);
        $section = $section ?? new MenuSection;
        $section->fill(['name' => array_filter($d['name']), 'sort_order' => $d['sort_order'] ?? 0, 'is_active' => $r->boolean('is_active')])->save();
        AuditLog::record('menu.section.saved', $section);
        return back();
    }

    public function deleteSection(MenuSection $section)
    {
        if ($section->dishes()->exists()) return back()->withErrors(['section' => 'Move or delete the dishes in this section first.']);
        $section->delete(); AuditLog::record('menu.section.deleted');
        return back();
    }

    // ---- dishes
    public function dishes(Request $r)
    {
        return view('admin.menu.dishes', ['sections' => MenuSection::orderBy('sort_order')->with(['dishes' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])->get(),
            'edit' => $r->edit ? MenuDish::findOrFail($r->edit) : new MenuDish]);
    }

    public function saveDish(Request $r, ?MenuDish $dish = null)
    {
        $d = $r->validate(['section_id' => 'required|exists:menu_sections,id', 'name.en' => 'required|max:120', 'name.ur' => 'nullable|max:120',
            'description.en' => 'nullable|max:1000', 'ingredients.en' => 'nullable|max:1000', 'rate' => 'nullable|numeric|min:0|max:99999999', 'sort_order' => 'nullable|integer',
            'single_slot' => ['nullable', Rule::in(array_keys(config('abf.single_slots')))],
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096']);
        if (empty($d['single_slot']) && !$r->boolean('in_multiple')) {
            return back()->withInput()->withErrors(['in_multiple' => 'Choose at least one menu for this dish: Single Dish category and/or Multiple Dish Menu.']);
        }
        $dish = $dish ?? new MenuDish;
        $dish->fill(['section_id' => $d['section_id'], 'name' => array_filter($d['name']), 'description' => array_filter($d['description'] ?? []) ?: null,
            'ingredients' => array_filter($d['ingredients'] ?? []) ?: null, 'rate' => $d['rate'] ?? null, 'sort_order' => $d['sort_order'] ?? 0, 'is_active' => $r->boolean('is_active'),
            'single_slot' => $d['single_slot'] ?? null, 'in_multiple' => $r->boolean('in_multiple')]);
        if ($r->hasFile('image')) { if ($dish->image) Storage::disk('public')->delete($dish->image); $dish->image = ImageStore::store($r->file('image'), 'menu'); }
        $dish->save();
        AuditLog::record('menu.dish.saved', $dish);
        return redirect()->route('admin.menu.dishes');
    }

    public function deleteDish(MenuDish $dish) { $dish->delete(); AuditLog::record('menu.dish.deleted'); return back(); }

    // ---- packages
    public function packages(Request $r)
    {
        return view('admin.menu.packages', ['packages' => MenuPackage::withCount('dishes')->orderBy('sort_order')->get(),
            'sections' => MenuSection::orderBy('sort_order')->with(['dishes' => fn ($q) => $q->orderBy('sort_order')->orderBy('id')])->get(),
            'edit' => $r->edit ? MenuPackage::with('dishes')->findOrFail($r->edit) : new MenuPackage, 'hero' => Setting::get('menu_hero_image')]);
    }

    public function savePackage(Request $r, ?MenuPackage $package = null)
    {
        $d = $r->validate(['name.en' => 'required|max:120', 'name.ur' => 'nullable|max:120', 'description.en' => 'nullable|max:2000', 'description.ur' => 'nullable|max:2000',
            'package_type' => 'required|in:single,multiple,custom', 'per_head_rate' => 'nullable|numeric|min:0|max:99999999', 'sort_order' => 'nullable|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096', 'dish_ids' => 'nullable|array', 'dish_ids.*' => 'integer|exists:menu_dishes,id']);
        $package = $package ?? new MenuPackage;
        $package->fill(['name' => array_filter($d['name']), 'description' => array_filter($d['description'] ?? []) ?: null, 'package_type' => $d['package_type'],
            'per_head_rate' => $d['per_head_rate'] ?? null, 'sort_order' => $d['sort_order'] ?? 0, 'is_active' => $r->boolean('is_active')]);
        if ($r->hasFile('image')) { if ($package->image) Storage::disk('public')->delete($package->image); $package->image = ImageStore::store($r->file('image'), 'menu'); }
        $package->save();
        $package->dishes()->sync($d['dish_ids'] ?? []);
        AuditLog::record('menu.package.saved', $package);
        return redirect()->route('admin.menu.packages');
    }

    public function deletePackage(MenuPackage $package) { $package->delete(); AuditLog::record('menu.package.deleted'); return back(); }

    public function hero(Request $r)
    {
        $r->validate(['image' => 'required|image|mimes:jpg,jpeg,png,webp|max:4096']);
        Setting::updateOrCreate(['key' => 'menu_hero_image'], ['value' => ImageStore::store($r->file('image'), 'menu')]);
        AuditLog::record('menu.hero.changed');
        return back();
    }
}