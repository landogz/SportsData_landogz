<?php

namespace App\Http\Controllers;

use App\Services\WnbaTeamService;
use Illuminate\Contracts\View\View;

class Wnba4CoreAdminController extends Controller
{
    public function __construct(
        protected WnbaTeamService $wnbaTeamService
    ) {
    }

    public function index(): View
    {
        $franchises = $this->wnbaTeamService->franchisesForDropdown();

        return view('auth.admin.wnba4.index', [
            'franchises' => $franchises,
            'teams' => collect($franchises)->pluck('label', 'key')->all(),
            'seasons' => config('wnba4core.seasons', []),
            'months' => config('wnba4core.months', []),
            'atsResults' => config('wnba4core.ats_results', []),
        ]);
    }
}
