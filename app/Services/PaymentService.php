<?php
namespace App\Services;

use App\Models\{AuditLog, Invoice, Payment, PaymentEvent};
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentService
{
    /** Admin-recorded payment (cash / bank transfer). Audited. Cannot exceed the invoice balance. */
    public function recordManual(Invoice $inv, string $amount, string $method, ?string $ref): Payment
    {
        return DB::transaction(function () use ($inv, $amount, $method, $ref) {
            $inv = Invoice::whereKey($inv->id)->lockForUpdate()->first();
            if (bccomp($amount, '0', 2) <= 0) throw new RuntimeException('Amount must be positive.');
            if (bccomp(bcadd($inv->paidAmount(), $amount, 2), (string) $inv->total, 2) > 0) throw new RuntimeException('Exceeds invoice balance.');
            $p = Payment::create(['invoice_id' => $inv->id, 'amount' => $amount, 'method' => $method, 'reference' => $ref,
                'status' => 'successful', 'source' => 'manual', 'recorded_by' => auth()->id()]);
            AuditLog::record('payment.manual', $p, ['invoice' => $inv->number, 'amount' => $amount]);
            return $p;
        });
    }

    /** Applies a signature-verified gateway event exactly once. Validates invoice, currency and amount. */
    public function applyEvent(string $provider, array $e, array $raw): string
    {
        try { $ev = PaymentEvent::create(['provider' => $provider, 'event_id' => $e['event_id'], 'payload' => $raw]); }
        catch (QueryException) { return 'duplicate'; }          // replayed webhook: acknowledge, do nothing
        $out = DB::transaction(function () use ($provider, $e) {
            $inv = Invoice::where('number', $e['invoice_number'])->lockForUpdate()->first();
            if (!$inv) return 'unknown_invoice';
            if (strtoupper($e['currency']) !== 'PKR') return 'currency_mismatch';
            if (!in_array($e['status'], ['successful', 'failed', 'pending', 'refunded'], true)) return 'bad_status';
            if ($e['status'] === 'successful' && bccomp((string) $e['amount'], (string) $inv->total, 2) !== 0
                && bccomp(bcadd($inv->paidAmount(), (string) $e['amount'], 2), (string) $inv->total, 2) > 0) return 'amount_mismatch';
            Payment::updateOrCreate(['method' => $provider, 'reference' => $e['reference']],
                ['invoice_id' => $inv->id, 'amount' => $e['amount'], 'currency' => 'PKR', 'status' => $e['status'], 'source' => 'webhook']);
            return 'applied';
        });
        $ev->update(['outcome' => $out]);
        return $out;
    }
}
