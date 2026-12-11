<?php
namespace App\Services;

use App\Models\{Booking, Invoice};
use Illuminate\Support\Facades\DB;
use RuntimeException;

class InvoiceService
{
    public function createFromBooking(Booking $b): Invoice
    {
        return DB::transaction(function () use ($b) {
            $q = $b->quotations()->first();
            if (!$q) throw new RuntimeException('Issue a quotation first.');
            $n = Invoice::lockForUpdate()->count() + 1;
            return Invoice::create(['number' => 'INV-' . now()->format('Y') . '-' . str_pad($n, 5, '0', STR_PAD_LEFT),
                'booking_id' => $b->id, 'quotation_id' => $q->id, 'snapshot' => $q->snapshot, 'total' => $q->total]);
        });
    }
}
