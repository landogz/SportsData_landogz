<?php

namespace App\Http\Controllers\Picks;

use App\Http\Controllers\Controller;
use App\Services\Picks\PicksPageService;
use Illuminate\Http\Request;

class PicksPageController extends Controller
{
    public function index(Request $request, PicksPageService $service)
    {
        return view('pages.picks.index', $service->build($request));
    }
}
