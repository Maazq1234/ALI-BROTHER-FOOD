<?php

namespace App\Services;

use App\Models\Setting;

/**
 * Default per-head rates for the two menu types. These are ONLY ever entered by the admin.
 * Nothing here has a built-in value: no rate set (or switched off) means "no public price".
 */
class MenuPricing
{
    public const TYPES = ['single' => 'Single Dish Menu', 'multiple' => 'Multiple Dish Menu'];

    public static function rate(string $type): ?string
    {
        $v = Setting::get("menu_rate_$type");
        return ($v !== null && $v !== '' && is_numeric($v) && (float) $v > 0) ? (string) $v : null;
    }

    public static function active(string $type): bool
    {
        return Setting::get("menu_rate_{$type}_active") === '1';
    }

    /** Rate shown to customers: only when admin has set it AND switched it on. */
    public static function publicRate(string $type): ?string
    {
        return self::active($type) ? self::rate($type) : null;
    }

    public static function money($v): string
    {
        $n = number_format((float) $v, 2, '.', ',');
        return 'Rs. ' . (str_ends_with($n, '.00') ? substr($n, 0, -3) : $n);
    }
}
