<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quotation extends Model
{
    protected $guarded = ['id']; protected $casts = ['snapshot' => 'array', 'valid_until' => 'date'];
    public function booking() { return $this->belongsTo(Booking::class); }
}
