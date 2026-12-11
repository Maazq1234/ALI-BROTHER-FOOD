<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuDish extends Model
{
    protected $guarded = ['id'];
    protected $hidden = ['rate'];   // never serialised to public JSON
    protected $casts = ['name' => 'array', 'description' => 'array', 'ingredients' => 'array', 'is_active' => 'bool', 'in_multiple' => 'bool'];
    public function section() { return $this->belongsTo(MenuSection::class, 'section_id'); }
    public function t(string $f = 'name'): ?string { $v = $this->$f ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}