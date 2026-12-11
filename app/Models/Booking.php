<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class Booking extends Model
{
    public const STATUSES = ['new_request', 'under_review', 'quotation_sent', 'awaiting_customer', 'awaiting_payment',
        'confirmed', 'in_preparation', 'completed', 'cancelled', 'rejected'];

    /** The customer-facing workflow, in order. Older statuses stay valid for existing records. */
    public const WORKFLOW = ['new_request', 'under_review', 'quotation_sent', 'confirmed', 'cancelled', 'completed'];

    public const LABELS = ['new_request' => 'Pending', 'under_review' => 'Under Review', 'quotation_sent' => 'Quotation Sent',
        'awaiting_customer' => 'Awaiting Customer', 'awaiting_payment' => 'Awaiting Payment', 'confirmed' => 'Confirmed',
        'in_preparation' => 'In Preparation', 'completed' => 'Completed', 'cancelled' => 'Cancelled', 'rejected' => 'Rejected'];

    protected $guarded = ['id'];
    protected $casts = ['snapshot' => 'array', 'event_date' => 'date', 'accepted_at' => 'datetime'];

    public function history() { return $this->hasMany(BookingStatusHistory::class)->latest(); }
    public function quotations() { return $this->hasMany(Quotation::class)->latest('version'); }

    public static function label(?string $status): string
    {
        return self::LABELS[$status] ?? ucfirst(str_replace('_', ' ', (string) $status));
    }

    public function statusLabel(): string { return self::label($this->status); }

    public function menuTypeLabel(): string
    {
        return match ($this->menu_type) {
            'single' => 'Single Dish Menu',
            'multiple' => 'Multiple Dish Menu',
            default => $this->booking_type === 'menu' ? ($this->package_name ?: 'Menu request') : 'Priced order',
        };
    }

    public function isClosed(): bool { return in_array($this->status, ['cancelled', 'rejected', 'completed'], true); }

    /** Selected dishes grouped by category name, exactly as the customer chose them. */
    public function menuByCategory()
    {
        return DB::table('booking_menu_dishes')->where('booking_id', $this->id)->orderBy('id')->get()
            ->groupBy('section_name')->map->pluck('dish_name');
    }
}
