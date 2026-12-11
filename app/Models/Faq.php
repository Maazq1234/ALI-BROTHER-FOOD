<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['question' => 'array', 'answer' => 'array', 'is_published' => 'bool'];
    public function t(string $f): ?string { $v = $this->$f ?? []; return $v[app()->getLocale()] ?? $v['en'] ?? null; }
}