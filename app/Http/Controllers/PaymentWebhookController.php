<?php
namespace App\Http\Controllers;

use App\Services\PaymentService;
use Illuminate\Http\Request;

class PaymentWebhookController extends Controller
{
    public function __invoke(Request $r, string $driver, PaymentService $svc)
    {
        $class = config("payments.drivers.$driver");
        abort_unless($class, 404);                                  // no gateway configured => nothing is simulated
        $gw = app($class);
        abort_unless($gw->verify($r), 403);                         // bad signature => rejected, nothing stored
        $out = $svc->applyEvent($driver, $gw->parse($r), $r->all());
        return response()->json(['result' => $out]);                // 2xx so the provider stops retrying
    }
}
