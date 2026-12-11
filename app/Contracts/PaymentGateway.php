<?php
namespace App\Contracts;

use Illuminate\Http\Request;

/**
 * Implement one class per real provider (follow ITS official docs) and register it in config/payments.php.
 * verify() MUST check the provider's signature over the RAW body with the provider secret (constant-time compare).
 * parse() returns: event_id, invoice_number, amount, currency, status (successful|failed|pending|refunded), reference.
 */
interface PaymentGateway
{
    public function verify(Request $request): bool;
    public function parse(Request $request): array;
}
