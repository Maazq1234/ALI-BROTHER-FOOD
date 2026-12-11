<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FoodItem extends Model
{
    use HasFactory, SoftDeletes;
    protected $guarded = ['id'];
    protected $casts = ['title' => 'array', 'short_description' => 'array', 'description' => 'array',
        'ingredients' => 'array', 'allergens' => 'array', 'is_available' => 'bool', 'is_featured' => 'bool', 'quote_only' => 'bool'];

    public function category() { return $this->belongsTo(Category::class); }
    public function priceOptions() { return $this->hasMany(PriceOption::class); }
    public function images() { return $this->hasMany(FoodImage::class)->orderBy('sort_order'); }
    public function scopePublic($q) { return $q->where('status', 'published')->where('is_available', true); }
    public function t(string $field): ?string { $v = $this->$field ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}
