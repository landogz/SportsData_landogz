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

    /**
     * Dates (Y-m-d) that have odds rows in the DB for a league, with pair counts.
     *
     * @return array<string, int>
     */
    protected function availableOddsDatesForLeague(string $league, int $sportsbookId = 158): array
    {
        $oddsController = app(OddsController::class);
        $leagueMap = [
            'NFL' => 'nfl', 'NBA' => 'nba', 'NCAAB' => 'cbk', 'CBB' => 'cbk',
            'NCAAFB' => 'cfb', 'CFB' => 'cfb', 'MLB' => 'mlb', 'NHL' => 'nhl',
            'CFL' => 'cfl', 'WNBA' => 'wnba', 'SOCCER' => 'soc', 'GOLF' => 'golf',
        ];
        $key = $leagueMap[strtoupper($league)] ?? strtolower($league);
        $config = config('staticdata.sports_list.' . $key);
        if (! $config) {
            return [];
        }
        $raw = $oddsController->displayOddsDetails(
            $config['league_id'],
            $config['sport_id'],
            $sportsbookId,
            false
        );
        $dates = [];
        foreach ($raw as $pair) {
            $fromLabel = $oddsController->parseOddsEventDateLabel($pair[0]->event_date ?? null);
            if ($fromLabel) {
                $d = $fromLabel->format('Y-m-d');
                $dates[$d] = ($dates[$d] ?? 0) + 1;
                continue;
            }
            $rawDt = $pair[0]->event_datetime_input ?? null;
            if (! $rawDt) {
                continue;
            }
            $d = Carbon::parse($rawDt, 'America/New_York')->format('Y-m-d');
            $dates[$d] = ($dates[$d] ?? 0) + 1;
        }
        ksort($dates);

        return $dates;
    }

    /**
     * Generate inmate-exchange text for one league; retries with final scores when the first pass is empty.
     *
     * @return array{text: string, used_final_scores: bool}
     */
    protected function generateLeagueText(OddsController $oddsController, string $league, string $date, bool $includeFinalScore): array
    {
        $text = $oddsController->generateOddsText($league, $date, 158, $includeFinalScore);
        if (strpos($text, 'Unknown league') !== false) {
            return ['text' => '', 'used_final_scores' => $includeFinalScore];
        }
        if (self::hasOddsData($text)) {
            return ['text' => self::stripThanksAndBeSafe($text), 'used_final_scores' => $includeFinalScore];
        }
        if (! $includeFinalScore) {
            $withFinals = $oddsController->generateOddsText($league, $date, 158, true);
            if (strpos($withFinals, 'Unknown league') === false && self::hasOddsData($withFinals)) {
                return ['text' => self::stripThanksAndBeSafe($withFinals), 'used_final_scores' => true];
            }
        }

        return ['text' => '', 'used_final_scores' => $includeFinalScore];
    }

    protected function buildEmptyOddsNotice(array $leagues, string $date): string
    {
        $lines = ['No odds output was generated for ' . Carbon::parse($date)->format('m/d/Y') . '.'];
        foreach ($leagues as $league) {
            $dates = $this->availableOddsDatesForLeague($league);
            if ($dates === []) {
                $lines[] = strtoupper($league) . ': no odds loaded in the database (refresh via /odds).';
                continue;
            }
            $bits = [];
            foreach ($dates as $d => $cnt) {
                $bits[] = Carbon::parse($d)->format('m/d/Y') . " ({$cnt} games)";
            }
            $lines[] = strtoupper($league) . ' dates on file: ' . implode(', ', $bits) . '.';
        }
        $lines[] = 'Pick a date that has games loaded, or import odds for your target date first.';

        return implode(' ', $lines);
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
        // Overnight "Today" runs still need last night's finals. Do not prepend
        // when the operator already picked Yesterday (or any past day).
        $prependPriorDay = $isEarlyMorning
            && count($leagues) === count(self::allLeagues())
            && $selectedDate->equalTo($today);
        $lastDay = Carbon::parse($date, 'America/New_York')->subDay()->format('Y-m-d');
        $nextDate = $date;

        $parts = [];
        if ($prependPriorDay) {
            foreach ($leagues as $l) {
                $gen = $this->generateLeagueText($oddsController, $l, $lastDay, true);
                if ($gen['text'] !== '') {
                    $parts[] = $gen['text'];
                }
            }
        }
        foreach ($leagues as $l) {
            $gen = $this->generateLeagueText($oddsController, $l, $nextDate, $includeFinalScore);
            if ($gen['text'] !== '') {
                $parts[] = $gen['text'];
            }
        }
        $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';

        $wnbaSyncStats = null;
        if ($feedWnba4Core && in_array('WNBA', $leagues, true)) {
            $wnbaSyncStats = $this->syncWnba4Core($date, $prependPriorDay, $includeFinalScore);
        }

        $displayLeague = count($leagues) === count(self::allLeagues()) ? 'ALL' : implode(', ', $leagues);

        $flash = [
            'generated_text'    => $text,
            'generated_league'  => $displayLeague,
            'generated_leagues' => $leagues,
            'generated_date'    => $date,
            'wnba4core_sync'    => $wnbaSyncStats,
            'feed_wnba4core'    => $feedWnba4Core,
        ];
        if ($text === '') {
            $flash['ie_notice'] = $this->buildEmptyOddsNotice($leagues, $date);
        }

        return redirect()->route('inmate-exchange.index')->withInput()->with($flash);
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
            $gen = $this->generateLeagueText($oddsController, $l, $date, $includeFinalScore);
            if ($gen['text'] !== '') {
                $parts[] = $gen['text'];
            }
        }
        $text = count($parts) > 0 ? "MSG\n\n" . implode("\n\n", $parts) . "\n\nthanks and be safe" : '';
        if ($text === '') {
            return redirect()->route('inmate-exchange.index')
                ->withInput()
                ->with('ie_notice', $this->buildEmptyOddsNotice($leagues, $date));
        }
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
    protected function syncWnba4Core(string $date, bool $prependPriorDay, bool $includeFinalScore): array
    {
        $sync = app(WnbaInmateExchangeSyncService::class);
        $stats = ['inserted' => 0, 'updated' => 0, 'skipped' => 0, 'dates' => []];

        if ($prependPriorDay) {
            $lastDay = Carbon::parse($date, 'America/New_York')->subDay()->format('Y-m-d');
            $stats = $sync->mergeStats($stats, $sync->syncForDate($lastDay, true));
        }

        return $sync->mergeStats($stats, $sync->syncForDate($date, $includeFinalScore));
    }
}
