<?php
namespace App\Services;

use InvalidArgumentException;

/**
 * Decimal-safe (bcmath) pricing. Inputs are TRUSTED DB rows, never client totals.
 * Order: line totals + add-ons -> discount (on items) -> order charges (fixed, or % of
 * discounted items) -> tax (on discounted items + charges) -> total.
 * The returned array is the snapshot saved on quotations/bookings/invoices.
 */
class PricingService
{
    private const S = 2;

    public function calculate(array $lines, array $charges = [], string $discount = '0', string $taxPercent = '0'): array
    {
        if (!$lines) throw new InvalidArgumentException('No items selected.');
        $out = [];
        $subtotal = '0';
        foreach ($lines as $l) {
            $o = $l['option'];
            $qty = (string) $l['qty'];
            $this->validateQty($o, $qty);
            $lineTotal = bcmul((string) $o['unit_price'], $qty, self::S);
            $addons = [];
            foreach ($l['addons'] ?? [] as $a) {
                $amt = $a['method'] === 'per_unit' ? bcmul((string) $a['price'], $qty, self::S) : bcadd((string) $a['price'], '0', self::S);
                $addons[] = ['title' => $a['title'], 'method' => $a['method'], 'price' => $a['price'], 'amount' => $amt];
                $lineTotal = bcadd($lineTotal, $amt, self::S);
            }
            $out[] = ['title' => $o['title'], 'unit' => $o['unit_label'], 'unit_price' => bcadd((string) $o['unit_price'], '0', self::S),
                'qty' => $qty, 'addons' => $addons, 'line_total' => $lineTotal];
            $subtotal = bcadd($subtotal, $lineTotal, self::S);
        }
        if (bccomp($discount, '0', self::S) < 0 || bccomp($discount, $subtotal, self::S) > 0) throw new InvalidArgumentException('Invalid discount.');
        if (bccomp($taxPercent, '0', 4) < 0 || bccomp($taxPercent, '100', 4) > 0) throw new InvalidArgumentException('Invalid tax rate.');

        $afterDiscount = bcsub($subtotal, $discount, self::S);
        $rows = [];
        $chargeTotal = '0';
        foreach ($charges as $c) {
            $amt = $c['method'] === 'percent'
                ? bcdiv(bcmul($afterDiscount, (string) $c['amount'], 4), '100', self::S)
                : bcadd((string) $c['amount'], '0', self::S);
            if (bccomp($amt, '0', self::S) < 0) throw new InvalidArgumentException('Negative charge.');
            $rows[] = ['title' => $c['title'], 'method' => $c['method'], 'rate' => $c['amount'], 'amount' => $amt];
            $chargeTotal = bcadd($chargeTotal, $amt, self::S);
        }
        $taxable = bcadd($afterDiscount, $chargeTotal, self::S);
        $tax = bcdiv(bcmul($taxable, $taxPercent, 4), '100', self::S);
        return ['currency' => 'PKR', 'lines' => $out, 'subtotal' => $subtotal, 'discount' => bcadd($discount, '0', self::S),
            'charges' => $rows, 'charges_total' => $chargeTotal, 'tax_percent' => $taxPercent, 'tax' => $tax, 'total' => bcadd($taxable, $tax, self::S)];
    }

    private function validateQty(array $o, string $qty): void
    {
        if (!($o['is_available'] ?? true)) throw new InvalidArgumentException('Option unavailable.');
        if (!preg_match('/^\d+(\.\d{1,2})?$/', $qty) || bccomp($qty, '0', self::S) <= 0) throw new InvalidArgumentException('Invalid quantity.');
        $min = (string) $o['min_qty']; $step = (string) $o['qty_step'];
        if (bccomp($qty, $min, self::S) < 0) throw new InvalidArgumentException("Minimum quantity is $min.");
        if (!empty($o['max_qty']) && bccomp($qty, (string) $o['max_qty'], self::S) > 0) throw new InvalidArgumentException('Above maximum quantity.');
        if (bccomp($step, '0', self::S) > 0 && bccomp(bcmod(bcsub($qty, $min, self::S), $step, self::S), '0', self::S) !== 0)
            throw new InvalidArgumentException("Quantity must increase in steps of $step.");
    }
}
