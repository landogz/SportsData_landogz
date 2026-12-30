<?php

namespace App\Http\Controllers\YdayRecap;

use App\Http\Controllers\Controller;
use App\Services\YdayRecap\YdayRecapService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class YdayRecapPageController extends Controller
{
    public function index(Request $request, YdayRecapService $service): View
    {
        $product = $request->query('product');
        $sport = $request->query('sport');

        return view('pages.yday-recap.index', [
            'recap' => $service->build(
                is_string($product) ? $product : null,
                is_string($sport) ? $sport : null,
                $request->user()
            ),
        ]);
    }
}
