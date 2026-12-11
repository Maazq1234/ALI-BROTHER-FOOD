<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuSection extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['name' => 'array', 'is_active' => 'bool'];
    public function dishes() { return $this->hasMany(MenuDish::class, 'section_id'); }
    public function t(string $f = 'name'): ?string { $v = $this->$f ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}