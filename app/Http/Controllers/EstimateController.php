<?php
namespace App\Http\Controllers;

use App\Models\{ExtraCharge, FoodItem, PriceOption};
use App\Services\PricingService;
use Illuminate\Http\Request;
use InvalidArgumentException;

/** Server-side estimate. Client sends only ids and a quantity; prices always come from the database. */
class EstimateController extends Controller
{
    public function __invoke(Request $r, PricingService $pricing)
    {
        $d = $r->validate(['price_option_id' => 'required|integer', 'qty' => 'required|numeric']);
        $opt = PriceOption::with('foodItem')->findOrFail($d['price_option_id']);
        abort_unless($opt->foodItem->status === 'published' && !$opt->foodItem->quote_only, 404);
        $charges = \App\Models\ExtraCharge::where('is_active', true)->get()
            ->map(fn ($c) => ['title' => $c->title['en'] ?? '', 'method' => $c->method, 'amount' => $c->amount])->all();
        try {
            return $pricing->calculate([[ 'qty' => (string) $d['qty'], 'option' => [
                'title' => $opt->foodItem->title['en'], 'unit_label' => $opt->unit_label, 'unit_price' => $opt->unit_price,
                'min_qty' => $opt->min_qty, 'qty_step' => $opt->qty_step, 'max_qty' => $opt->max_qty, 'is_available' => $opt->is_available]]], $charges);
        } catch (InvalidArgumentException $e) {
            return response()->json(['error' => $e->getMessage()], 422);
        }
    }
}
