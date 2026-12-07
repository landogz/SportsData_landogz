<?php

namespace App\Http\Controllers\Insidescore\Checkout;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class CheckoutOrdersPageController extends Controller
{
    public function index(): View
    {
        return view('auth.admin.insidescore.checkout-orders.index');
    }
}
