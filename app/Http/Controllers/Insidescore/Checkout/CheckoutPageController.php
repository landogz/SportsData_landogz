<?php

namespace App\Http\Controllers\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use App\Models\InmateFacility;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutPageController extends Controller
{
    public function show(Request $request): View
    {
        return view('pages.insidescore-checkout.index', [
            'prefill' => [
                'inmate' => trim((string) $request->query('inmate', '')),
                'package' => strtolower(trim((string) $request->query('package', ''))),
                'membership' => strtolower(trim((string) $request->query('membership', ''))),
            ],
            'facilities' => InmateFacility::query()->orderBy('name')->get(['id', 'name']),
            'paypalClientId' => (string) config('services.paypal.client_id'),
            'paypalMode' => (string) config('services.paypal.mode', 'sandbox'),
        ]);
    }
}
