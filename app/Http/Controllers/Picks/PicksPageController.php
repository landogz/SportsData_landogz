<?php

namespace App\Http\Controllers\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PicksPageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PicksPageController extends Controller
{
    public function index(Request $request, PicksPageService $service)
    {
        return view('pages.picks.index', $service->build($request));
    }

    public function cart(Request $request)
    {
        // Cart is the floating bet slip on Today's Picks — no dedicated page.
        return redirect()->route('picks.index', array_merge(
            $request->only(['expert', 'sport', 'type']),
            ['view' => 'active', 'slip' => '1']
        ));
    }

    public function purchase(Request $request, PicksPageService $service)
    {
        if (! Auth::check()) {
            $return = '/picks/purchase';
            $qs = $request->getQueryString();
            if ($qs) {
                $return .= '?'.$qs;
            }

            return redirect()->route('login', ['redirect' => $return]);
        }

        $request->merge(['view' => 'purchase']);

        return view('pages.picks.index', $service->build($request));
    }
}
