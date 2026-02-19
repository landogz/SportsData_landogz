<?php

namespace App\Http\Controllers;

use App\Http\Controllers\OddsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class InmateExchangeController extends Controller
{
    public function index()
    {
        $generatedText = session('generated_text');
        $generatedLeague = session('generated_league');
        $generatedDate = session('generated_date');
        return view('auth.admin.insidescore.inmate-exchange.index', compact('generatedText', 'generatedLeague', 'generatedDate'));
    }

    protected static function allLeagues(): array
    {
        return ['NFL', 'NBA', 'NCAAB', 'NCAAFB', 'MLB', 'NHL', 'CFL', 'WNBA', 'SOCCER', 'GOLF'];
    }

    /**
     * Preview: generate text and show it on the page below Summary (then user can download).
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'league' => 'required|string|max:50',
            'date'   => 'required|date',
        ]);
        $league = $validated['league'];
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        if (strtoupper($league) === 'ALL') {
            $parts = [];
            foreach (self::allLeagues() as $l) {
                $t = $oddsController->generateOddsText($l, $date);
                if (strpos($t, 'Unknown league') === false) {
                    $parts[] = $t;
                }
            }
            $text = implode("\n\n", $parts);
        } else {
            $text = $oddsController->generateOddsText($league, $date);
        }
        return redirect()->route('inmate-exchange.index')->withInput()->with([
            'generated_text'   => $text,
            'generated_league' => $league,
            'generated_date'   => $date,
        ]);
    }

    /**
     * Generate odds text file for selected league and date (like /odds).
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'league' => 'required|string|max:50',
            'date'   => 'required|date',
        ]);
        $league = $validated['league'];
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        if (strtoupper($league) === 'ALL') {
            $parts = [];
            foreach (self::allLeagues() as $l) {
                $t = $oddsController->generateOddsText($l, $date);
                if (strpos($t, 'Unknown league') === false) {
                    $parts[] = $t;
                }
            }
            $text = implode("\n\n", $parts);
        } else {
            $text = $oddsController->generateOddsText($league, $date);
        }
        $filename = 'odds-' . preg_replace('/[^a-z0-9]/i', '-', $league) . '-' . str_replace(['-'], '', $date) . '.txt';
        return Response::make($text, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
