<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExtraCharge extends Model
{
    protected $guarded = ['id']; protected $casts = ['title' => 'array', 'is_active' => 'bool'];
}
