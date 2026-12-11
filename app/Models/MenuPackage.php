<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuPackage extends Model
{
    protected $guarded = ['id'];
    protected $hidden = ['per_head_rate'];
    protected $casts = ['name' => 'array', 'description' => 'array', 'is_active' => 'bool'];
    public function dishes() { return $this->belongsToMany(MenuDish::class, 'menu_package_dish', 'package_id', 'dish_id'); }
    public function t(string $f = 'name'): ?string { $v = $this->$f ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}