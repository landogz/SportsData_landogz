<?php

namespace App\Http\Controllers;

use App\Http\Controllers\OddsController;
use App\Services\WnbaInmateExchange\WnbaInmateExchangeSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class InmateExchangeController extends Controller
{
    public function index()
    {
        $generatedText = session('generated_text');
        $generatedLeague = session('generated_league');
        $generatedLeagues = session('generated_leagues', []);
        if (empty($generatedLeagues) && $generatedLeague !== null && $generatedLeague !== '') {
            $generatedLeagues = strtoupper($generatedLeague) === 'ALL'
                ? self::allLeagues()
                : [strtoupper($generatedLeague)];
        }
        $generatedDate = session('generated_date');
        return view('auth.admin.insidescore.inmate-exchange.index', compact('generatedText', 'generatedLeague', 'generatedLeagues', 'generatedDate'));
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

    /** Resolve list of league keys from request (supports single league, ALL, or leagues[] array). */
    protected function resolveLeagues(Request $request): array
    {
        $all = self::allLeagues();
        $leaguesInput = $request->input('leagues');
        if (is_array($leaguesInput) && count($leaguesInput) > 0) {
            $list = array_values(array_intersect(array_map('strtoupper', $leaguesInput), $all));
            return array_unique($list);
        }
        $league = $request->input('league', '');
        if (strtoupper((string) $league) === 'ALL') {
            return $all;
        }
        if ($league !== '' && in_array(strtoupper($league), $all, true)) {
            return [strtoupper($league)];
        }
        return [];
    }

    /**
     * Preview: generate text and show it on the page below Summary (then user can download).
     */
    public function preview(Request $request)
    {
        $validated = $request->validate([
            'league'  => 'nullable|string|max:50',
            'leagues' => 'nullable|array',
            'leagues.*' => 'string|in:NFL,NBA,NCAAB,NCAAFB,MLB,NHL,CFL,WNBA,SOCCER,GOLF',
            'date'    => 'required|date',
            'feed_wnba4core' => 'nullable|boolean',
        ]);
        $leagues = $this->resolveLeagues($request);
        if (count($leagues) === 0) {
            return redirect()->route('inmate-exchange.index')->withInput()->withErrors(['league' => 'Please select at least one league.']);
        }
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        $feedWnba4Core = $request->boolean('feed_wnba4core');

        $now = Carbon::now('America/New_York');
        $selectedDate = Carbon::parse($date, 'America/New_York')->startOfDay();
        $today = $now->copy()->startOfDay();
        $isEarlyMorning = $now->hour >= 1 && $now->hour < 6;
        $includeFinalScore = $isEarlyMorning || $selectedDate->lt($today);
        $lastDay = Carbon::parse($date, 'America/New_York')->subDay()->format('Y-m-d');
        $nextDate = $date;

        $parts = [];
        if ($isEarlyMorning && count($leagues) === count(self::allLeagues())) {
            foreach ($leagues as $l) {
                $t = $oddsController->generateOddsText($l, $lastDay, 158, true);
                if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                    $parts[] = self::stripThanksAndBeSafe($t);
                }
            }
        }
        foreach ($leagues as $l) {
            $t = $oddsController->generateOddsText($l, $nextDate, 158, $includeFinalScore);
            if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                $parts[] = self::stripThanksAndBeSafe($t);
            }
        }
        $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';

        $wnbaSyncStats = null;
        if ($feedWnba4Core && in_array('WNBA', $leagues, true)) {
            $wnbaSyncStats = $this->syncWnba4Core($date, $isEarlyMorning, $includeFinalScore);
        }

        $displayLeague = count($leagues) === count(self::allLeagues()) ? 'ALL' : implode(', ', $leagues);

        return redirect()->route('inmate-exchange.index')->withInput()->with([
            'generated_text'    => $text,
            'generated_league'  => $displayLeague,
            'generated_leagues' => $leagues,
            'generated_date'    => $date,
            'wnba4core_sync'    => $wnbaSyncStats,
            'feed_wnba4core'    => $feedWnba4Core,
        ]);
    }

    /**
     * Generate odds text file for selected league(s) and date (like /odds).
     */
    public function generate(Request $request)
    {
        $validated = $request->validate([
            'league'  => 'nullable|string|max:50',
            'leagues' => 'nullable|array',
            'leagues.*' => 'string|in:NFL,NBA,NCAAB,NCAAFB,MLB,NHL,CFL,WNBA,SOCCER,GOLF',
            'date'    => 'required|date',
        ]);
        $leagues = $this->resolveLeagues($request);
        if (count($leagues) === 0) {
            return redirect()->route('inmate-exchange.index')->withErrors(['league' => 'Please select at least one league.']);
        }
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        $now = Carbon::now('America/New_York');
        $selectedDate = Carbon::parse($date, 'America/New_York')->startOfDay();
        $today = $now->copy()->startOfDay();
        $includeFinalScore = ($now->hour >= 1 && $now->hour < 6) || $selectedDate->lt($today);

        $parts = [];
        foreach ($leagues as $l) {
            $t = $oddsController->generateOddsText($l, $date, 158, $includeFinalScore);
            if (strpos($t, 'Unknown league') === false && self::hasOddsData($t)) {
                $parts[] = self::stripThanksAndBeSafe($t);
            }
        }
        $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';
        $slug = count($leagues) === 1 ? $leagues[0] : 'multi';
        $filename = 'odds-' . preg_replace('/[^a-z0-9]/i', '-', $slug) . '-' . str_replace(['-'], '', $date) . '.txt';
        return Response::make($text, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * @return array{inserted: int, updated: int, skipped: int, dates: array<string>}
     */
    protected function syncWnba4Core(string $date, bool $isEarlyMorning, bool $includeFinalScore): array
    {
        $sync = app(WnbaInmateExchangeSyncService::class);
        $stats = ['inserted' => 0, 'updated' => 0, 'skipped' => 0, 'dates' => []];

        if ($isEarlyMorning) {
            $lastDay = Carbon::parse($date, 'America/New_York')->subDay()->format('Y-m-d');
            $stats = $sync->mergeStats($stats, $sync->syncForDate($lastDay, true));
        }

        return $sync->mergeStats($stats, $sync->syncForDate($date, $includeFinalScore));
    }
}
