<?php

namespace App\Support;

use App\Models\Booking;
use Illuminate\Database\UniqueConstraintViolationException;

/**
 * Short customer-friendly booking reference: ABF-1001, ABF-1002, ...
 * Unique by the database (unique index on bookings.reference). If two customers submit at the same moment and both
 * pick the same number, the database refuses the second one and we simply take the next number: nobody ever shares one.
 * Older long references (ABF-261208-3MXRU) are left exactly as they are and still work for tracking.
 */
class BookingReference
{
    public const PREFIX = 'ABF-';
    public const FIRST = 1001;

    /** The next free short reference. $skip steps past numbers another request has just taken. */
    public static function next(int $skip = 0): string
    {
        $max = self::FIRST - 1;
        foreach (Booking::query()->where('reference', 'like', self::PREFIX . '%')->pluck('reference') as $ref) {
            if (preg_match('/^ABF-(\d{3,7})$/', $ref, $m)) $max = max($max, (int) $m[1]);
        }
        return self::PREFIX . ($max + 1 + $skip);
    }

    /** Run $create($reference) and retry with the next number if the unique index says the reference was just taken. */
    public static function retry(callable $create, int $tries = 10)
    {
        for ($i = 0; ; $i++) {
            try {
                return $create(self::next($i));
            } catch (UniqueConstraintViolationException $e) {
                if ($i + 1 >= $tries || !str_contains(strtolower($e->getMessage()), 'reference')) throw $e;
            }
        }
    }

    /** What a customer typed -> the stored format. "1024", "abf 1024", "abf-1024" all become ABF-1024. Old long references pass through. */
    public static function normalize(string $input): string
    {
        $s = strtoupper(preg_replace('/\s+/', '', trim($input)));
        if (preg_match('/^(?:ABF-?)?(\d{3,7})$/', $s, $m)) return self::PREFIX . $m[1];
        return $s;
    }
}
