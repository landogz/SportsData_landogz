<?php

namespace App\Services\FourCore;

use App\Repositories\FourCore\FourCoreRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Four Core win/loss records, read and rolled over by calendar year.
 *
 * Public boards (Results Center) use the America/New_York calendar year
 * (1/1–12/31). At year-end, live rows archive to LYear and the new year
 * opens at 0-0. Each admin row is that week's W–L–profit; a league's
 * year-to-date record is the sum of those weeks for the season.
 */
class FourCoreService
{
    /**
     * Display order and labels for the leagues Four Core tracks.
     */
    private const LEAGUE_LABELS = [
        'CFB' => 'CFB',
        'NFL' => 'NFL',
        'NBA' => 'NBA',
        'CBB' => 'CBB',
        'WNBA' => 'WNBA',
    ];

    /**
     * Leagues a new season always opens, even when the closing season never
     * had a row for them.
     *
     * Without this a league is only carried forward once someone has entered a
     * record for it, so a newly added board would sit out the whole next
     * season. CBB is deliberately absent: it has never been scored, so an
     * empty 0-0 row would just add noise to the lobby.
     */
    private const ALWAYS_OPEN = ['WNBA'];

    /**
     * Leagues to seed when the live bucket is empty for the calendar year.
     * CBB omitted for the same reason as ALWAYS_OPEN.
     */
    private const CALENDAR_OPEN = ['CFB', 'NFL', 'NBA', 'WNBA'];

    public function __construct(
        private FourCoreRepository $repository
    ) {}

    /**
     * Calendar year in ET, used as the default rollover target.
     */
    public function currentSeason(): int
    {
        return (int) Carbon::now('America/New_York')->year;
    }

    /**
     * Calendar year the public Results Center should show (always ET clock).
     */
    public function displaySeason(): int
    {
        return $this->currentSeason();
    }

    /**
     * Newest live-bucket season (admin / rollover UI). Falls back to the clock
     * when the live bucket is empty.
     */
    public function activeSeason(): int
    {
        return $this->repository->maxLiveSeason() ?? $this->currentSeason();
    }

    /**
     * Make sure the live bucket matches the current calendar year.
     *
     * If live data is still on a prior year, archive it via rollover and open
     * the clock year at 0-0. Public reads always target the clock year even
     * when live somehow sits ahead of the clock (skew / bad data).
     */
    public function ensureCurrentCalendarSeason(): int
    {
        $clock = $this->displaySeason();
        $live = $this->repository->maxLiveSeason();

        if ($live === null) {
            $this->repository->openSeason(self::CALENDAR_OPEN, $clock);

            return $clock;
        }

        if ($live < $clock) {
            $this->rollover($live, $clock);

            return $clock;
        }

        return $clock;
    }

    /**
     * @return array<int, int>
     */
    public function seasons(): array
    {
        return $this->repository->seasons();
    }

    /**
     * Season-to-date record per league, in display order.
     *
     * Each week row stores that week's W–L–profit; totals are the sum of
     * all weeks for the season. week_label / is_default come from the newest
     * row. Defaults to the current calendar year (after ensure), not max live.
     *
     * @return array<int, array<string, mixed>>
     */
    public function perLeague(?int $season = null): array
    {
        $season ??= $this->ensureCurrentCalendarSeason();
        $defaultSport = $this->repository->defaultSport();

        $totals = [];
        foreach ($this->repository->rowsForSeason($season) as $row) {
            $league = $this->leagueFromSport($row->sport);
            if ($league === null) {
                continue;
            }

            if (! isset($totals[$league])) {
                $totals[$league] = [
                    'league' => $league,
                    'label' => self::LEAGUE_LABELS[$league] ?? $league,
                    'season' => $season,
                    'win' => 0,
                    'loss' => 0,
                    'profit' => 0,
                    'week_label' => null,
                    'is_default' => false,
                    '_week_key' => '',
                ];
            }

            $totals[$league]['win'] += (int) ($row->win ?? 0);
            $totals[$league]['loss'] += (int) ($row->loss ?? 0);
            $totals[$league]['profit'] += (int) ($row->profit ?? 0);
            $weekKey = (string) ($row->date_week ?? '');
            // Prefer calendar week order over insert id (W47 > W30).
            if ($weekKey !== '' && $weekKey >= $totals[$league]['_week_key']) {
                $totals[$league]['_week_key'] = $weekKey;
                $totals[$league]['week_label'] = $this->weekLabel($row->date_week ?? null);
            }
            if ($defaultSport !== null && $defaultSport === $row->sport) {
                $totals[$league]['is_default'] = true;
            }
        }

        foreach ($totals as &$leagueTotal) {
            unset($leagueTotal['_week_key']);
        }
        unset($leagueTotal);

        return $this->inDisplayOrder($totals);
    }

    /**
     * Every league summed for a season.
     *
     * Defaults to the current calendar year (after ensure), not max live.
     *
     * @return array<string, mixed>
     */
    public function combined(?int $season = null): array
    {
        $season ??= $this->ensureCurrentCalendarSeason();
        $leagues = $this->perLeague($season);

        $win = 0;
        $loss = 0;
        $profit = 0;
        $defaultLeague = null;

        foreach ($leagues as $league) {
            $win += $league['win'];
            $loss += $league['loss'];
            $profit += $league['profit'];

            if ($league['is_default']) {
                $defaultLeague = $league['league'];
            }
        }

        $decided = $win + $loss;

        return [
            'season' => $season,
            'label' => '4 Core ' . $season,
            'win' => $win,
            'loss' => $loss,
            'profit' => $profit,
            'profit_display' => $this->formatProfit($profit),
            'record' => $win . '-' . $loss,
            'hit_rate' => $decided > 0 ? (int) round(($win / $decided) * 100) : 0,
            'default_league' => $defaultLeague,
            'leagues' => $leagues,
            'has_data' => $leagues !== [],
        ];
    }

    /**
     * The leagues a rollover would open for the next season, in board order.
     *
     * Shared by the rollover itself and the confirmation preview so the dialog
     * cannot promise a different set to the one that gets written.
     *
     * @return array<int, string>
     */
    public function leaguesToOpen(?int $season = null): array
    {
        $season ??= $this->activeSeason();

        $leagues = array_map(
            static fn (array $league) => $league['league'],
            $this->perLeague($season)
        );

        foreach (self::ALWAYS_OPEN as $league) {
            if (! in_array($league, $leagues, true)) {
                $leagues[] = $league;
            }
        }

        $ordered = [];
        foreach (array_keys(self::LEAGUE_LABELS) as $league) {
            if (in_array($league, $leagues, true)) {
                $ordered[] = $league;
            }
        }

        // Anything tracked outside the known list still opens, just at the end.
        foreach ($leagues as $league) {
            if (! in_array($league, $ordered, true)) {
                $ordered[] = $league;
            }
        }

        return $ordered;
    }

    /**
     * Label for a league key, for callers building copy.
     */
    public function leagueLabel(string $league): string
    {
        return self::LEAGUE_LABELS[$league] ?? $league;
    }

    /**
     * Close one season and open the next.
     *
     * The outgoing season's rows move to the prior-season bucket keeping their
     * season_year, then each league that was tracked gets a fresh 0-0 row for
     * the new season.
     *
     * @return array<string, mixed>
     */
    public function rollover(?int $from = null, ?int $to = null): array
    {
        $from ??= $this->activeSeason();
        $to ??= max($from + 1, $this->currentSeason());

        if ($to <= $from) {
            throw new \InvalidArgumentException(
                'The new season must be later than the one being closed.'
            );
        }

        return DB::transaction(function () use ($from, $to) {
            // A row written straight to the database would otherwise be left
            // behind by the season-scoped retag below.
            $this->repository->backfillMissingSeason($from);

            $leagues = $this->leaguesToOpen($from);

            $retagged = $this->repository->retagLiveToPrior($from);
            $opened = $this->repository->openSeason($leagues, $to);

            return [
                'from' => $from,
                'to' => $to,
                'leagues' => $leagues,
                'archived' => $retagged,
                'opened' => $opened,
            ];
        });
    }

    /**
     * "CFB" from "4core CFB", or null when the string has no league.
     */
    public function leagueFromSport(?string $sport): ?string
    {
        $parts = preg_split('/\s+/', trim((string) $sport)) ?: [];
        if (count($parts) < 2) {
            return null;
        }

        $league = strtoupper(end($parts));

        return $league !== '' ? $league : null;
    }

    public function formatProfit(int $profit): string
    {
        return $profit > 0 ? '+' . $profit : (string) $profit;
    }

    /**
     * @param  array<string, array<string, mixed>>  $latest
     * @return array<int, array<string, mixed>>
     */
    private function inDisplayOrder(array $latest): array
    {
        $ordered = [];

        foreach (array_keys(self::LEAGUE_LABELS) as $league) {
            if (isset($latest[$league])) {
                $ordered[] = $latest[$league];
                unset($latest[$league]);
            }
        }

        // Anything not in the known list still shows, just at the end.
        foreach ($latest as $league) {
            $ordered[] = $league;
        }

        return $ordered;
    }

    private function weekLabel(?string $dateWeek): ?string
    {
        $dateWeek = trim((string) $dateWeek);
        if ($dateWeek === '') {
            return null;
        }

        if (preg_match('/^(\d{4})-W(\d{1,2})$/i', $dateWeek, $m)) {
            return 'Week ' . (int) $m[2];
        }

        return null;
    }
}
