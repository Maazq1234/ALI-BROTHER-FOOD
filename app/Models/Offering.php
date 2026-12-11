<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Offering extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['title' => 'array', 'description' => 'array', 'included' => 'array', 'is_published' => 'bool'];
    public function t(string $f): ?string { $v = $this->$f ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}
