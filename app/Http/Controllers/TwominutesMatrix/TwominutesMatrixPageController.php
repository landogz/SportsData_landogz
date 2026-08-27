<?php

namespace App\Http\Controllers\TwominutesMatrix;

use App\Http\Controllers\Controller;
use App\Services\TwominutesMatrix\TwominutesMatrixPageService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TwominutesMatrixPageController extends Controller
{
    public function index(Request $request, TwominutesMatrixPageService $service): View|RedirectResponse
    {
        $default = (string) config('twominutes_matrix.default_sport', 'cfb');
        $sport = strtolower(trim((string) $request->query('sport', $default)));

        // MLB Matrix lives on the dedicated 2026 board, not the 4D /2mins-matrix surface.
        if ($sport === 'mlb') {
            return redirect('/mlb2026');
        }

        $gameDate = $request->query('game_date');
        $boardType = $request->query('type', $request->query('side'));

        return view('pages.twominutes-matrix.index', [
            'page' => $this->withLoginReturn(
                $service->build(
                    $sport,
                    $gameDate ? (string) $gameDate : null,
                    $boardType !== null ? (string) $boardType : null
                ),
                $request
            ),
        ]);
    }

    /**
     * @param  array<string, mixed>  $page
     * @return array<string, mixed>
     */
    private function withLoginReturn(array $page, Request $request): array
    {
        $login = url('/login') . '?redirect=' . rawurlencode($request->fullUrl());
        if (! isset($page['access']) || ! is_array($page['access'])) {
            $page['access'] = [];
        }
        $page['access']['login_url'] = $login;

        return $page;
    }
}
