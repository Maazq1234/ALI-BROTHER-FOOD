<?php
namespace Tests\Unit;

use App\Services\PricingService;
use App\Services\WhatsAppService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PricingServiceTest extends TestCase
{
    private function opt(array $o = []): array
    {
        return $o + ['title' => 'Chicken Biryani', 'unit_label' => 'per kg', 'unit_price' => '2000', 'min_qty' => '1', 'qty_step' => '0.5', 'max_qty' => '50', 'is_available' => true];
    }

    public function test_srs_examples(): void
    {
        $this->assertSame('6000.00', (new PricingService)->calculate([['option' => $this->opt(), 'qty' => '3']])['total']);
        $r = (new PricingService)->calculate([['option' => $this->opt(['unit_price' => '1200', 'qty_step' => '1']), 'qty' => '50']]);
        $this->assertSame('60000.00', $r['total']);
    }

    public function test_addons_charges_discount_tax_order(): void
    {
        $r = (new PricingService)->calculate(
            [['option' => $this->opt(), 'qty' => '2', 'addons' => [['title' => 'Extra meat', 'method' => 'per_unit', 'price' => '100']]]],
            [['title' => 'Delivery', 'method' => 'fixed', 'amount' => '500'], ['title' => 'Service', 'method' => 'percent', 'amount' => '10']],
            '200', '5');
        // items 4200-200=4000; charges 500+400; taxable 4900; tax 245; total 5145
        $this->assertSame('5145.00', $r['total']);
    }

    public function test_rejects_bad_quantities(): void
    {
        foreach (['1.3', '-2', '0', '51'] as $q) {
            try { (new PricingService)->calculate([['option' => $this->opt(), 'qty' => $q]]); $this->fail("accepted $q"); }
            catch (InvalidArgumentException) { $this->assertTrue(true); }
        }
    }

    public function test_whatsapp(): void
    {
        $w = new WhatsAppService(null, '+923135020472');
        $this->assertSame('https://wa.me/923135020472?text=Biryani%203%20kg', $w->link('Biryani 3 kg'));
        $this->assertSame('923001234567', (new WhatsAppService('0300 1234567', '+923135020472'))->number());
    }
}
