<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $guarded = ['id']; protected $casts = ['snapshot' => 'array', 'due_date' => 'date'];
    public function booking() { return $this->belongsTo(Booking::class); }
    public function payments() { return $this->hasMany(Payment::class); }
    public function paidAmount(): string { return number_format((float) $this->payments()->where('status', 'successful')->sum('amount'), 2, '.', ''); }
    /** Derived from verified payment rows only; never set by hand, so an unpaid invoice can't look paid. */
    public function paymentStatus(): string
    {
        $paid = $this->paidAmount();
        return bccomp($paid, '0', 2) === 0 ? 'unpaid' : (bccomp($paid, (string) $this->total, 2) >= 0 ? 'paid' : 'partial');
    }
}
