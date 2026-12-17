<?php

namespace App\Http\Controllers;

use App\Http\Controllers\OddsController;
use App\Services\Insidescore\InmateExchangeEspn\InmateExchangeEspnClient;
use App\Services\Insidescore\InmateExchangeEspn\InmateExchangeEspnRowBuilder;
use App\Services\Insidescore\InmateExchangeExportService;
use App\Services\WnbaInmateExchange\WnbaInmateExchangeSyncService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class InmateExchangeController extends Controller
{
    /** Leagues ESPN can build a slate for (auto fallback when the odds feed has no games). */
    protected const ESPN_LEAGUES = InmateExchangeExportService::ESPN_LEAGUES;

    /** @var array<string, true> leagues filled from ESPN because the odds feed had nothing */
    protected array $espnFallbackLeagues = [];

    protected bool $espnFallbackTried = false;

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
        $generatedSwoop = session('generated_swoop');
        return view('auth.admin.insidescore.inmate-exchange.index', compact(
            'generatedText',
            'generatedLeague',
            'generatedLeagues',
            'generatedDate',
            'generatedSwoop'
        ));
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
    protected function generateLeagueText(OddsController $oddsController, string $league, string $date, bool $includeFinalScore, bool $useEspn = false): array
    {
        $gen = $this->generateLeagueTextFrom($oddsController, $league, $date, $includeFinalScore, $useEspn);
        // Odds feed (DonBest) down / empty for this league + date -> fall back to ESPN automatically.
        if ($gen['text'] === '' && ! $useEspn && InmateExchangeEspnClient::fallbackEnabled() && in_array($league, self::ESPN_LEAGUES, true)) {
            $this->espnFallbackTried = true;
            $espn = $this->generateLeagueTextFrom($oddsController, $league, $date, $includeFinalScore, true);
            if ($espn['text'] !== '') {
                $this->espnFallbackLeagues[$league] = true;

                return $espn;
            }
        }

        return $gen;
    }

    /** @return array{text: string, used_final_scores: bool} */
    protected function generateLeagueTextFrom(OddsController $oddsController, string $league, string $date, bool $includeFinalScore, bool $useEspn): array
    {
        $text = $oddsController->generateOddsText($league, $date, 158, $includeFinalScore, false, $useEspn);
        if (strpos($text, 'Unknown league') !== false) {
            return ['text' => '', 'used_final_scores' => $includeFinalScore];
        }
        if (self::hasOddsData($text)) {
            return ['text' => self::stripThanksAndBeSafe($text), 'used_final_scores' => $includeFinalScore];
        }
        if (! $includeFinalScore) {
            $withFinals = $oddsController->generateOddsText($league, $date, 158, true, false, $useEspn);
            if (strpos($withFinals, 'Unknown league') === false && self::hasOddsData($withFinals)) {
                return ['text' => self::stripThanksAndBeSafe($withFinals), 'used_final_scores' => true];
            }
        }

        return ['text' => '', 'used_final_scores' => $includeFinalScore];
    }

    /** Empty-result notice for ESPN mode: never touches the odds tables. */
    protected function buildEmptyEspnNotice(array $leagues, string $date): string
    {
        return 'No ESPN games found for '.Carbon::parse($date)->format('m/d/Y').' ('.implode(', ', $leagues).
            '). ESPN covers NFL, NCAAFB, NBA, NCAAB, WNBA, MLB and NHL only — try another date or turn off Use ESPN data.';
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
        if ($this->espnFallbackTried) {
            $lines[] = 'ESPN was tried automatically and had no games either.';
        }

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

    /**
     * Current slate week Tue–Mon (ET).
     * Mon rolls forward to tomorrow (new Tue). Tue = today. Wed–Sun = most recent Tue.
     * Shared by CFB weekly and NFL weekly.
     *
     * @return list<string>
     */
    protected function upcomingWeekDates(): array
    {
        // Same remaining-week slate as InmateExchangeExportService (drops past days).
        return app(InmateExchangeExportService::class)->upcomingWeekDates();
    }

    /** @deprecated Use upcomingWeekDates() */
    protected function cfbUpcomingWeekDates(): array
    {
        return $this->upcomingWeekDates();
    }

    /**
     * @return list<string>
     */
    protected function cfbBowlDates(): array
    {
        $now = Carbon::now('America/New_York');
        if ((int) $now->month >= 8) {
            $start = Carbon::create($now->year, 12, 15, 0, 0, 0, 'America/New_York')->toDateString();
            $end = Carbon::create($now->year + 1, 1, 20, 0, 0, 0, 'America/New_York')->toDateString();
        } else {
            $start = Carbon::create($now->year - 1, 12, 15, 0, 0, 0, 'America/New_York')->toDateString();
            $end = Carbon::create($now->year, 1, 20, 0, 0, 0, 'America/New_York')->toDateString();
        }

        $out = [];
        foreach (array_keys($this->availableOddsDatesForLeague('NCAAFB')) as $d) {
            if ($d >= $start && $d <= $end) {
                $out[] = $d;
            }
        }

        return $out;
    }

    /**
     * @param  list<string>  $dates
     */
    protected function stackLeagueDates(string $league, array $dates, bool $useEspn = false): string
    {
        $oddsController = app(OddsController::class);
        $parts = [];
        foreach ($dates as $date) {
            $gen = $this->generateLeagueText($oddsController, $league, $date, true, $useEspn);
            if ($gen['text'] !== '') {
                $parts[] = $gen['text'];
            }
        }

        if ($parts === []) {
            return '';
        }

        return "MSG\n\n".implode("\n\n", $parts)."\n\nthanks and be safe";
    }

    /**
     * @param  list<string>  $dates
     */
    protected function stackCfbDates(array $dates, bool $useEspn = false): string
    {
        return $this->stackLeagueDates('NCAAFB', $dates, $useEspn);
    }

    protected function resolveSwoop(Request $request): ?string
    {
        $swoop = strtolower(trim((string) $request->input('swoop', '')));

        return in_array($swoop, ['weekly', 'bowl', 'nfl-weekly'], true) ? $swoop : null;
    }

    /**
     * @return array{text: string, leagues: list<string>, date: string, swoop: string, notice: string|null}
     */
    protected function buildCfbSwoop(string $swoop, bool $useEspn = false): array
    {
        $dates = $swoop === 'bowl' ? $this->cfbBowlDates() : $this->upcomingWeekDates();
        $text = $this->stackLeagueDates('NCAAFB', $dates, $useEspn);
        $labelDate = $dates[0] ?? Carbon::now('America/New_York')->toDateString();
        $notice = null;
        if ($text === '') {
            if ($swoop === 'bowl') {
                $notice = 'No CFB bowl dates are loaded (Dec 15–Jan 20). Import odds via /odds first.';
            } else {
                $end = $dates[6] ?? $labelDate;
                $notice = 'No CFB odds for the upcoming week ('.
                    Carbon::parse($labelDate)->format('m/d/Y').
                    '–'.
                    Carbon::parse($end)->format('m/d/Y').
                    ').';
            }
        }

        return [
            'text' => $text,
            'leagues' => ['NCAAFB'],
            'date' => $labelDate,
            'swoop' => $swoop,
            'notice' => $notice,
        ];
    }

    /**
     * NFL weekly — same Tue–Mon week window as CFB Weekly Update.
     *
     * @return array{text: string, leagues: list<string>, date: string, swoop: string, notice: string|null}
     */
    protected function buildNflWeeklySwoop(bool $useEspn = false): array
    {
        $dates = $this->upcomingWeekDates();
        $text = $this->stackLeagueDates('NFL', $dates, $useEspn);
        $labelDate = $dates[0] ?? Carbon::now('America/New_York')->toDateString();
        $notice = null;
        if ($text === '') {
            $end = $dates[6] ?? $labelDate;
            $notice = 'No NFL odds for the upcoming week ('.
                Carbon::parse($labelDate)->format('m/d/Y').
                '–'.
                Carbon::parse($end)->format('m/d/Y').
                ').';
        }

        return [
            'text' => $text,
            'leagues' => ['NFL'],
            'date' => $labelDate,
            'swoop' => 'nfl-weekly',
            'notice' => $notice,
        ];
    }

    /**
     * @return array{text: string, leagues: list<string>, date: string, swoop: string, notice: string|null}
     */
    protected function buildSwoop(string $swoop, bool $useEspn = false): array
    {
        if ($swoop === 'nfl-weekly') {
            return $this->buildNflWeeklySwoop($useEspn);
        }

        return $this->buildCfbSwoop($swoop, $useEspn);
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
            'swoop'   => 'nullable|string|in:weekly,bowl,nfl-weekly',
            'feed_wnba4core' => 'nullable|boolean',
            'use_espn' => 'nullable|boolean',
        ]);
        $useEspn = $request->boolean('use_espn') && InmateExchangeEspnClient::fallbackEnabled();
        $swoop = $this->resolveSwoop($request);
        if ($swoop !== null) {
            $this->resetEspnTracking();
            $built = $this->buildSwoop($swoop, $useEspn);
            $flash = [
                'generated_text'    => $built['text'],
                'generated_league'  => $built['leagues'][0] ?? 'NCAAFB',
                'generated_leagues' => $built['leagues'],
                'generated_date'    => $built['date'],
                'generated_swoop'   => $built['swoop'],
                'use_espn'          => $useEspn,
            ];
            if ($built['notice'] !== null) {
                $flash['ie_notice'] = $built['notice'];
            }
            if (($espnInfo = $this->espnInfo($useEspn)) !== '') {
                $flash['ie_info'] = $espnInfo;
            }

            return redirect()->route('inmate-exchange.index')->withInput()->with($flash);
        }
        $leagues = $this->resolveLeagues($request);
        if (count($leagues) === 0) {
            return redirect()->route('inmate-exchange.index')->withInput()->withErrors(['league' => 'Please select at least one league.']);
        }
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        $feedWnba4Core = $request->boolean('feed_wnba4core');

        // Old MAIN always prints finals (FScore). Do not hide finished Today games.
        $includeFinalScore = true;
        $exportService = app(InmateExchangeExportService::class);
        // Same date windows as corrlinks-accounts API (early morning / evening tomorrow).
        $nowEt = Carbon::now('America/New_York');
        $requestDate = Carbon::parse($date, 'America/New_York')->toDateString();
        $todayEt = $nowEt->copy()->startOfDay()->toDateString();
        $exportDates = $exportService->resolveExportDates($date, $nowEt);
        $prependPriorDay = $exportService->isEarlyMorningWindow($nowEt) && $requestDate === $todayEt;
        $eveningTomorrow = $exportService->isEveningTomorrowWindow($nowEt) && $requestDate === $todayEt;

        $this->resetEspnTracking();
        $blocks = [];
        foreach ($exportDates as $exportDate) {
            foreach ($leagues as $l) {
                $gen = $this->generateLeagueText($oddsController, $l, $exportDate, $includeFinalScore, $useEspn);
                if ($gen['text'] !== '') {
                    $blocks[] = ['league' => $l, 'text' => $gen['text']];
                }
            }
        }

        $nflWeeklyAppended = false;
        $nhlOmitted = false;
        if (! $useEspn && ! isset($this->espnFallbackLeagues['NFL']) && $blocks !== [] && in_array('NFL', $leagues, true)) {
            [$blocks, $nflWeeklyAppended, $nhlOmitted] = $exportService->applyNflWeeklyAppend($blocks);
        }

        $parts = array_column($blocks, 'text');
        $text = count($parts) > 0 ? $exportService->composeMessage($parts) : '';

        $wnbaSyncStats = null;
        if ($feedWnba4Core && in_array('WNBA', $leagues, true)) {
            $wnbaSyncStats = $this->syncWnba4Core($date, $prependPriorDay, $includeFinalScore);
        }

        $displayLeague = count($leagues) === count(self::allLeagues()) ? 'ALL' : implode(', ', $leagues);
        $displayDate = $eveningTomorrow ? ($exportDates[0] ?? $date) : $date;

        $flash = [
            'generated_text'    => $text,
            'generated_league'  => $displayLeague,
            'generated_leagues' => $leagues,
            'generated_date'    => $displayDate,
            'generated_swoop'   => null,
            'wnba4core_sync'    => $wnbaSyncStats,
            'feed_wnba4core'    => $feedWnba4Core,
            'use_espn'          => $useEspn,
        ];
        if ($text === '') {
            $empty = $useEspn
                ? $this->buildEmptyEspnNotice($leagues, $displayDate)
                : $this->buildEmptyOddsNotice($leagues, $displayDate);
            if ($prependPriorDay) {
                $empty = 'Early morning (1–6 AM ET) tried yesterday + today, but no game rows were found. '.$empty;
            } elseif ($eveningTomorrow) {
                $empty = 'Evening (5:30–6:30 PM ET) used tomorrow’s slate ('.$displayDate.'), but no game rows were found. '.$empty;
            }
            $flash['ie_notice'] = $empty;
        } else {
            $infos = [];
            if ($prependPriorDay) {
                // Info only — not an error (UI used to toast this as "No odds generated").
                $infos[] = 'Early morning (1–6 AM ET): included yesterday + today ('.implode(' + ', $exportDates).').';
            } elseif ($eveningTomorrow) {
                $infos[] = 'Evening (5:30–6:30 PM ET): generating tomorrow’s games ('.$displayDate.').';
            }
            if ($nflWeeklyAppended && $nhlOmitted) {
                $infos[] = '7 AM–2 PM ET: NFL Weekly appended; NHL omitted to stay under '.number_format(InmateExchangeExportService::NFL_WEEKLY_APPEND_CHAR_LIMIT).' chars.';
            } elseif ($nflWeeklyAppended) {
                $infos[] = '7 AM–2 PM ET: NFL Weekly Update appended at the bottom (under '.number_format(InmateExchangeExportService::NFL_WEEKLY_APPEND_CHAR_LIMIT).' chars).';
            } elseif (! $useEspn && $exportService->isNflWeeklyAppendWindow() && in_array('NFL', $leagues, true)) {
                $infos[] = '7 AM–2 PM ET: NFL Weekly Update omitted (kept NHL; still over '.number_format(InmateExchangeExportService::NFL_WEEKLY_APPEND_CHAR_LIMIT).' chars, or no weekly games).';
            }
            if (($espnInfo = $this->espnInfo($useEspn)) !== '') {
                $infos[] = $espnInfo;
            }
            if ($infos !== []) {
                $flash['ie_info'] = implode(' ', $infos);
            }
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
            'swoop'   => 'nullable|string|in:weekly,bowl,nfl-weekly',
            'use_espn' => 'nullable|boolean',
        ]);
        $useEspn = $request->boolean('use_espn') && InmateExchangeEspnClient::fallbackEnabled();
        $this->resetEspnTracking();
        $swoop = $this->resolveSwoop($request);
        if ($swoop !== null) {
            $built = $this->buildSwoop($swoop, $useEspn);
            if ($built['text'] === '') {
                return redirect()->route('inmate-exchange.index')
                    ->withInput()
                    ->with('ie_notice', $built['notice']);
            }
            if ($swoop === 'bowl') {
                $filename = 'odds-ncaafb-bowl.txt';
            } elseif ($swoop === 'nfl-weekly') {
                $filename = 'odds-nfl-weekly-'.str_replace('-', '', $built['date']).'.txt';
            } else {
                $filename = 'odds-ncaafb-weekly-'.str_replace('-', '', $built['date']).'.txt';
            }

            return Response::make($built['text'], 200, [
                'Content-Type'        => 'text/plain; charset=UTF-8',
                'Content-Disposition' => 'attachment; filename="'.$filename.'"',
            ]);
        }
        $leagues = $this->resolveLeagues($request);
        if (count($leagues) === 0) {
            return redirect()->route('inmate-exchange.index')->withErrors(['league' => 'Please select at least one league.']);
        }
        $date = $validated['date'];
        $oddsController = app(OddsController::class);
        $includeFinalScore = true;
        $exportService = app(InmateExchangeExportService::class);
        // Same date windows as preview / corrlinks-accounts API.
        $nowEt = Carbon::now('America/New_York');
        $exportDates = $exportService->resolveExportDates($date, $nowEt);

        $blocks = [];
        foreach ($exportDates as $exportDate) {
            foreach ($leagues as $l) {
                $gen = $this->generateLeagueText($oddsController, $l, $exportDate, $includeFinalScore, $useEspn);
                if ($gen['text'] !== '') {
                    $blocks[] = ['league' => $l, 'text' => $gen['text']];
                }
            }
        }
        if (! $useEspn && ! isset($this->espnFallbackLeagues['NFL']) && $blocks !== [] && in_array('NFL', $leagues, true)) {
            [$blocks] = $exportService->applyNflWeeklyAppend($blocks);
        }
        $parts = array_column($blocks, 'text');
        $text = count($parts) > 0 ? $exportService->composeMessage($parts) : '';
        $fileDate = $exportDates[0] ?? $date;
        if ($text === '') {
            return redirect()->route('inmate-exchange.index')
                ->withInput()
                ->with('ie_notice', $useEspn
                    ? $this->buildEmptyEspnNotice($leagues, $fileDate)
                    : $this->buildEmptyOddsNotice($leagues, $fileDate));
        }
        $slug = count($leagues) === 1 ? $leagues[0] : 'multi';
        $dateSlug = count($exportDates) > 1
            ? str_replace('-', '', $exportDates[0]).'-'.str_replace('-', '', $exportDates[1])
            : str_replace('-', '', $fileDate);
        $filename = 'odds-' . preg_replace('/[^a-z0-9]/i', '-', $slug) . '-' . $dateSlug . '.txt';
        return Response::make($text, 200, [
            'Content-Type'        => 'text/plain; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    protected function resetEspnTracking(): void
    {
        InmateExchangeEspnRowBuilder::pullStats();
        $this->espnFallbackLeagues = [];
        $this->espnFallbackTried = false;
    }

    /** Info banner for the "Use ESPN data" toggle or the automatic ESPN fallback. */
    protected function espnInfo(bool $useEspn): string
    {
        $s = InmateExchangeEspnRowBuilder::pullStats();
        if (! $useEspn) {
            if ($this->espnFallbackLeagues === []) {
                return '';
            }

            return 'Odds feed had no games for '.implode(', ', array_keys($this->espnFallbackLeagues)).' — used ESPN automatically ('
                .$s['games'].' game(s), '.$s['finals'].' final). Rotation numbers are left blank.';
        }

        return 'ESPN data: built '.$s['games'].' game(s) ('.$s['finals'].' final) from ESPN — odds feed not used. Rotation numbers are left blank.';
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
