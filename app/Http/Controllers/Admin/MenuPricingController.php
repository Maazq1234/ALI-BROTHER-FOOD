<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{AuditLog, Setting};
use App\Services\MenuPricing;
use Illuminate\Http\Request;

/** Default per-head rates for the Single and Multiple Dish Menus. Nothing is pre-filled: the admin sets every rate. */
class MenuPricingController extends Controller
{
    public function edit()
    {
        $rows = [];
        foreach (MenuPricing::TYPES as $key => $label) {
            $rows[$key] = ['label' => $label, 'rate' => Setting::get("menu_rate_$key"), 'active' => MenuPricing::active($key)];
        }
        return view('admin.pricing.edit', ['rows' => $rows]);
    }

    public function update(Request $r)
    {
        $r->validate(['single_rate' => 'nullable|numeric|min:0|max:1000000', 'multiple_rate' => 'nullable|numeric|min:0|max:1000000']);
        foreach (array_keys(MenuPricing::TYPES) as $key) {
            $rate = $r->input($key . '_rate');
            $rate = ($rate === null || $rate === '') ? null : bcadd((string) $rate, '0', 2);
            $active = $r->boolean($key . '_active') && $rate !== null && (float) $rate > 0;   // cannot publish a rate that is not set
            Setting::updateOrCreate(['key' => "menu_rate_$key"], ['value' => $rate]);
            Setting::updateOrCreate(['key' => "menu_rate_{$key}_active"], ['value' => $active ? '1' : '0']);
        }
        AuditLog::record('menu.pricing.saved');
        return back()->with('ok', 'Default rates saved. Quotations already issued are not changed.');
    }
}
