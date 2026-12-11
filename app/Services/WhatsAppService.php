<?php
namespace App\Services;

use InvalidArgumentException;

/** Single source of the WhatsApp number: DB setting first, then .env fallback. */
class WhatsAppService
{
    public function __construct(private ?string $dbNumber = null, private ?string $envNumber = null) {}

    public static function normalize(string $raw): string
    {
        $d = preg_replace('/\D+/', '', $raw);
        if (str_starts_with($d, '0')) $d = '92' . substr($d, 1);
        if (!preg_match('/^\d{10,15}$/', $d)) throw new InvalidArgumentException('Invalid WhatsApp number.');
        return $d;
    }

    public function number(): string
    {
        $n = $this->dbNumber ?: $this->envNumber;
        if (!$n) throw new InvalidArgumentException('WhatsApp number not configured.');
        return self::normalize($n);
    }

    public function link(?string $message = null): string
    {
        $url = 'https://wa.me/' . $this->number();
        return $message ? $url . '?text=' . rawurlencode($message) : $url;
    }
}
