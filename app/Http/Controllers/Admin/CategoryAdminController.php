<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Category};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategoryAdminController extends Controller
{
    public function index() { return view('admin.categories.index', ['categories' => Category::withCount('foodItems')->orderBy('sort_order')->get()]); }

    public function store(Request $r)
    {
        $d = $r->validate(['name.en' => 'required|max:80', 'name.ur' => 'nullable|max:80', 'sort_order' => 'nullable|integer']);
        $c = Category::create(['name' => array_filter($d['name']), 'slug' => Str::slug($d['name']['en']) . '-' . Str::lower(Str::random(3)), 'sort_order' => $d['sort_order'] ?? 0]);
        AuditLog::record('category.created', $c);
        return back();
    }

    public function update(Request $r, Category $category)
    {
        $d = $r->validate(['name.en' => 'required|max:80', 'name.ur' => 'nullable|max:80', 'sort_order' => 'nullable|integer']);
        $category->update(['name' => array_filter($d['name']), 'sort_order' => $d['sort_order'] ?? 0, 'is_published' => $r->boolean('is_published')]);
        AuditLog::record('category.updated', $category);
        return back();
    }

    /** Never orphans dishes: if the category has items, they must be moved to another category first. */
    public function destroy(Request $r, Category $category)
    {
        if ($category->foodItems()->withTrashed()->exists()) {
            $to = $r->validate(['reassign_to' => 'required|exists:categories,id|different:id'])['reassign_to'] ?? null;
            abort_if((int) $to === $category->id, 422);
            DB::transaction(fn () => $category->foodItems()->withTrashed()->update(['category_id' => $to]));
        }
        $category->delete();
        AuditLog::record('category.deleted', $category);
        return back();
    }
}
