<?php

namespace App\Http\Controllers\TwoMinutesOverall;

use App\Http\Controllers\Controller;
use App\Services\TwoMinutesOverall\TwoMinutesOverallService;
use Illuminate\Contracts\View\View;

class TwoMinutesOverallPageController extends Controller
{
    public function __construct(private TwoMinutesOverallService $service)
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('auth.admin.twominutes-overall.index', [
            'payload' => $this->service->index(),
            'sports' => TwoMinutesOverallService::SPORTS,
            'types' => TwoMinutesOverallService::TYPES,
        ]);
    }
}
