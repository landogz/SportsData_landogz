<?php

namespace App\Http\Controllers;

use App\Http\Controllers\OddsController;
use Carbon\Carbon;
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

    /** Remove trailing "thanks and be safe" / "#thanks and be safe" and blank lines from a league block. */
    protected static function stripThanksAndBeSafe(string $text): string
    {
        $lines = explode("\n", $text);
        while (count($lines) > 0) {
            $last = trim(end($lines));
            if ($last === '' || strpos($last, 'thanks and be safe') !== false) {
                array_pop($lines);
            } else {
                break;
            }
        }
        return implode("\n", $lines);
    }

    /** Return true if generated text contains at least one game row (not just header + "thanks and be safe"). */
    protected static function hasOddsData(string $text): bool
    {
        $lines = explode("\n", $text);
        $endIdx = null;
        foreach ($lines as $i => $line) {
            if (strpos(trim($line), 'thanks and be safe') !== false) {
                $endIdx = $i;
                break;
            }
        }
        if ($endIdx === null || $endIdx <= 2) {
            return false;
        }
        // Content block: lines 2 to $endIdx-1 (line 0 = league+date, line 1 = blank, line 2 = header)
        $content = array_slice($lines, 2, $endIdx - 2);
        $nonBlank = array_filter($content, fn ($l) => trim($l) !== '');
        return count($nonBlank) > 1;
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

        $now = Carbon::now('America/New_York');
        // Only 1:00 AM–6:00 AM: show previous day (with final score) + selected date; otherwise selected date only
        $isEarlyMorning = $now->hour >= 1 && $now->hour < 6;
        $lastDay = Carbon::parse($date, 'America/New_York')->subDay()->format('Y-m-d');
        $nextDate = $date;

        if (strtoupper($league) === 'ALL') {
            $parts = [];
            if ($isEarlyMorning) {
                foreach (self::allLeagues() as $l) {
                    $t = $oddsController->generateOddsText($l, $lastDay);
                    if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                        $parts[] = self::stripThanksAndBeSafe($t);
                    }
                }
                foreach (self::allLeagues() as $l) {
                    $t = $oddsController->generateOddsText($l, $nextDate);
                    if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                        $parts[] = self::stripThanksAndBeSafe($t);
                    }
                }
            } else {
                foreach (self::allLeagues() as $l) {
                    $t = $oddsController->generateOddsText($l, $date);
                    if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                        $parts[] = self::stripThanksAndBeSafe($t);
                    }
                }
            }
            $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';
        } else {
            if ($isEarlyMorning) {
                $rawLast = $oddsController->generateOddsText($league, $lastDay);
                $rawNext = $oddsController->generateOddsText($league, $nextDate);
                $parts = [];
                if (strpos($rawLast, 'Unknown league') === false && self::hasOddsData($rawLast)) {
                    $parts[] = self::stripThanksAndBeSafe($rawLast);
                }
                if (strpos($rawNext, 'Unknown league') === false && self::hasOddsData($rawNext)) {
                    $parts[] = self::stripThanksAndBeSafe($rawNext);
                }
                $text = count($parts) > 0 ? implode("\n\n", $parts) . "\n\nthanks and be safe" : $oddsController->generateOddsText($league, $date);
            } else {
                $text = $oddsController->generateOddsText($league, $date);
            }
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
                if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                    $parts[] = self::stripThanksAndBeSafe($t);
                }
            }
            $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';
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
