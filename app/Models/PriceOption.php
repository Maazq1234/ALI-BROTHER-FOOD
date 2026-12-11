<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PriceOption extends Model
{
    protected $guarded = ['id'];
    protected $casts = ['is_available' => 'bool'];
    public function foodItem() { return $this->belongsTo(FoodItem::class); }
}
