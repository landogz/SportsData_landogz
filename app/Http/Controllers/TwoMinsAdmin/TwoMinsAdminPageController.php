<?php

namespace App\Http\Controllers\TwoMinsAdmin;

use App\Http\Controllers\Controller;
use App\Services\TwoMinsAdmin\TwoMinsAdminService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

/**
 * Renders the 2 Mins admin shell.
 *
 * It ships the first bundle inline so the grid paints without waiting on a
 * round trip; every action after that is Axios against /api/v1/twomins-admin.
 */
class TwoMinsAdminPageController extends Controller
{
    public function __construct(
        protected TwoMinsAdminService $service
    ) {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $sports = array_keys((array) config('twomins_admin.sports'));

        $sport = in_array((string) $request->get('sport'), $sports, true)
            ? (string) $request->get('sport')
            : ($sports[0] ?? 'nfl');

        $board = array_key_exists((string) $request->get('board'), (array) config('twomins_admin.boards'))
            ? (string) $request->get('board')
            : 'ats';

        $day = array_key_exists((string) $request->get('day'), (array) config('twomins_admin.days'))
            ? (string) $request->get('day')
            : 'today';

        return view('auth.admin.twomins-admin.index', [
            'bundle' => $this->service->bundle($sport, $board, $day),
            'sport' => $sport,
            'board' => $board,
            'day' => $day,
        ]);
    }
}
