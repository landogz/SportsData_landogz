<?php

namespace App\Console\Commands;

use App\Support\GameOutcome;
use App\Support\UpsertTouch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Precomputes per-team situational ATS (against the spread) win-loss splits
 * into team_situational_records, read by the CFB/NFL 2026 pages instead of
 * the old hardcoded "ATS RESULTS VS ALL FOES" boxes.
 *
 * Site is derived from the role code's first letter:
 *   H = Home, R/A = Away, N = Neutral.
 * Favorite/Dog (F/D) and result (W/L/P/T) come from the last two letters.
 * Rows with malformed roles (~1.5%) are skipped.
 *
 * A hand edit is a starting point, not a freeze. Saving one on an admin screen
 * stamps baseline_through on the row; from then on this command stops deriving
 * that team from zero and instead credits only the games played after that
 * moment on top of the figures already there. Edit a team to 40-10 and the next
 * home win makes it 41-10, not whatever the games alone would say.
 *
 * This is not the old is_manual skip, which froze a team outright: one edit
 * held that team's numbers for good, the flag covered the whole row so editing
 * the division page also froze All Foes and the card boxes, and the team then
 * sat on stale figures through every later correction to its role codes. Here
 * the counts keep moving with the results; only the starting point is given.
 *
 * Two things follow from that. A team nobody has edited still rebuilds from the
 * games every run, so corrections reach it as they always did - this command
 * never creates a baseline, it only advances one an edit put there. And a
 * correction to a game sitting behind somebody's baseline will not reach them,
 * which is what --rebuild is for: it ignores every baseline and derives the lot
 * again, at the cost of discarding the edits.
 */
class ComputeTeamSituationalRecords extends Command
{
    protected $signature = 'compute:situational-records
                            {--rebuild : Ignore every baseline and derive all counts from the games again}';

    protected $description = 'Precompute per-team situational ATS splits (Home/Away/Fav/Dog/OffWin/FOE/Revenge)';

    /**
     * Marc's dates and the feed's drift by a day or two, so two rows this
     * close together in one team's schedule are the same fixture.
     */
    private const SAME_GAME_WINDOW_DAYS = 3;

    /**
     * Teams that must appear in a week before it counts as played. Thirty-two
     * teams less at most six byes still leaves twenty-six.
     */
    private const FULL_SLATE_TEAMS = 26;

    /** Rows per upsert. 260-odd columns each, so this stays far under 65,535. */
    private const UPSERT_CHUNK = 100;

    /** 1 = NFL, 2 = CFB, 3 = NBA. The football-only branches below all
     *  guard on league already, so basketball takes the generic path:
     *  home / away / fav / dog, which is exactly what the 4 Core board wants. */
    private const LEAGUES = [1, 2, 3];

    /**
     * "vs CFB Playoff Teams 2014" roster (CFB/league=2 only) — the same
     * curated 30-team list used throughout cfbplayoffs2026. A game counts
     * toward the playoff_* columns when the opponent's team_id is in here.
     */
    private const PLAYOFF_TEAM_IDS = [
        49, 57, 107, 56, 35, 117, 65, 137, 116, 97,
        111, 50, 133, 108, 43, 59, 121, 64, 58, 45,
        48, 113, 104, 99, 114, 60, 53, 123, 77, 37,
    ];

    public function handle(): int
    {
        foreach (self::LEAGUES as $league) {
            $this->computeForLeague($league, (bool) $this->option('rebuild'));
        }

        return 0;
    }

    private function computeForLeague(int $league, bool $rebuild = false): void
    {
        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->leftJoin('teams as t2', 'ue2.team_id', '=', 't2.team_id')
            ->where('ue1.league', $league)
            ->whereNotNull('ue1.event_id')
            ->where('ue1.su', '!=', '')
            // Preseason (game_type 'NFLx') carries results but must never feed
            // the rolling margin records, or it poisons the ATS/SU/OU counts.
            ->whereNull('ue1.game_type')
            ->orderBy('ue1.game_date')
            ->get([
                'ue1.team_id',
                'ue1.event_id',
                'ue1.game_date',
                'ue1.su',
                'ue1.pf_pa',
                'ue1.ou',
                'ue1.role',
                'ue1.team_name',
                'ue2.team_id as opp_team_id',
                't2.team_information as opp_conference_raw',
            ]);

        // Marc's Z games — college fixtures against FCS opponents. They carry
        // no line, so no ATS or OU, but they are real games: they occupy a
        // date in the schedule, and a win counts straight up. Without them the
        // sequence angles (2nd BB H, Hm off Away, Aw off Home) were computed
        // against a schedule with holes in it.
        $rows = $rows->merge($this->zGames($league, $rows))
            ->sortBy('game_date')
            ->values();

        $ownConferenceRaw = DB::table('teams')->whereIn('team_id', $rows->pluck('team_id')->unique())
            ->pluck('team_information', 'team_id');

        // Marc's second ask: bye weeks in the NFL rows. A bye is not stored
        // anywhere — it is a week the team simply has no game — so it is
        // derived from the schedule and hung on the game that follows it.
        $byeBefore = $this->byeWeeks($league, $rows);

        // Index every team's own chronological game list once, reused for
        // both "this team's previous game" and "the opponent's previous
        // game" lookups.
        $gamesByTeam = $rows->groupBy('team_id')
            ->map(fn ($games) => $games->sortBy('game_date')->values());

        // Rows carrying a baseline are not rebuilt from zero: the numbers they
        // already hold were put there by hand and stand as given, so only the
        // games played after that date get added on top.
        $baselines = $rebuild ? collect() : DB::table('team_situational_records')
            ->where('league', $league)
            ->whereNotNull('baseline_through')
            ->get()
            ->keyBy('team_id');

        $records = [];

        foreach ($gamesByTeam as $teamId => $games) {
            $base = $baselines[$teamId] ?? null;
            $baselineThrough = $base?->baseline_through;
            $creditedThrough = $baselineThrough;
            // Seeded families take their 4Core numbers from the row; the
            // derived families (revenge, foe-off, transitions, playoff) start
            // blank and are rebuilt from every game below, ignoring the baseline.
            $stats = $this->seed($base, '', $this->blankStats(), self::SEEDED_ALL);
            $suStats = $this->seed($base, 'su_', $this->blankStats(), self::SEEDED_ALL);
            $ouStats = $this->seed($base, 'ou_', $this->blankStats(), self::SEEDED_ALL);
            $confStats = $this->seed($base, 'conf_', $this->blankConfStats(), self::SEEDED_CONF);
            $suConfStats = $this->seed($base, 'su_conf_', $this->blankConfStats(), self::SEEDED_CONF);
            $ouConfStats = $this->seed($base, 'ou_conf_', $this->blankConfStats(), self::SEEDED_CONF);
            $playoffStats = $this->blankPlayoffStats();
            $suPlayoffStats = $this->blankPlayoffStats();
            $ouPlayoffStats = $this->blankPlayoffStats();
            $ownConf = $this->normalizeConference($ownConferenceRaw[$teamId] ?? '', $league);
            $prevSu = null;
            $prevSite = null; // 'H', 'A', or 'N'
            $seasonWins = 0;
            $seasonLosses = 0;

            foreach ($games as $idx => $game) {
                $hasResult = trim((string) $game->su) !== '';
                if ($hasResult) {
                    $su = trim((string) $game->su);
                    if ($su === 'W') $seasonWins++;
                    elseif ($su === 'L') $seasonLosses++;
                }

                $parsed = $this->parseRole((string) $game->role);
                if ($parsed === null) {
                    // The site is known even when the result is not — a Z game
                    // was still played at somebody's ground, and the next
                    // game's "off home" / "back to back" reading depends on it.
                    $prevSite = str_starts_with(trim((string) $game->team_name), '@') ? 'A' : 'H';
                    if ($hasResult) {
                        $prevSu = trim((string) $game->su);
                    }
                    continue;
                }

                // A game at or before the baseline is already inside the seeded
                // figures, so its SEEDED splits must not be credited again -
                // that would double them the moment somebody saves an edit. The
                // DERIVED splits (revenge, foe-off, transitions, playoff) are
                // never seeded, so they are always credited and rebuild from
                // the full game history regardless of the baseline.
                $creditSeeded = $baselineThrough === null || $game->game_date > $baselineThrough;

                if ($hasResult && $creditSeeded && $baselineThrough !== null) {
                    $creditedThrough = $game->game_date;
                }

                $site = $parsed['site']; // H, A, or N
                $isHome = $site === 'H';
                $isAway = $site === 'A';
                $isNeutral = $site === 'N';
                $isFav = $parsed['favdog'] === 'F';
                $win = $parsed['result'] === 'W';
                $loss = $parsed['result'] === 'L';

                if ($win || $loss) {
                    $key = $win ? 'w' : 'l';
                    $oppConf = $this->normalizeConference($game->opp_conference_raw ?? '', $league);
                    $sameConf = $ownConf !== '' && $oppConf !== '' && $ownConf === $oppConf;
                    $isPlayoffOpponent = $league === 2 && in_array((int) $game->opp_team_id, self::PLAYOFF_TEAM_IDS, true);

                    if ($isNeutral) {
                        if ($creditSeeded) {
                            $stats[$isFav ? 'nfav' : 'ndog'][$key]++;
                        }
                    } elseif ($isHome) {
                        if ($creditSeeded) {
                            $stats['home'][$key]++;
                            $stats[$isFav ? 'hfav' : 'hdog'][$key]++;
                            if ($sameConf) {
                                $confStats['home'][$key]++;
                                $confStats[$isFav ? 'hfav' : 'hdog'][$key]++;
                            }
                        }
                        if ($isPlayoffOpponent) {
                            $playoffStats['home'][$key]++;
                            $playoffStats[$isFav ? 'hfav' : 'hdog'][$key]++;
                        }
                    } else {
                        if ($creditSeeded) {
                            $stats['away'][$key]++;
                            $stats[$isFav ? 'afav' : 'adog'][$key]++;
                            if ($sameConf) {
                                $confStats['away'][$key]++;
                                $confStats[$isFav ? 'afav' : 'adog'][$key]++;
                            }
                        }
                        if ($isPlayoffOpponent) {
                            $playoffStats['away'][$key]++;
                            $playoffStats[$isFav ? 'afav' : 'adog'][$key]++;
                        }
                    }

                    if ($isPlayoffOpponent) {
                        $playoffStats[$sameConf ? 'vsconf' : 'nonconf'][$key]++;
                    }

                    // First game back from a bye. Independent of off-win /
                    // off-loss: the team still won or lost whatever it played
                    // before the bye, and both readings are worth having.
                    //
                    // Credited whatever the baseline says. This split is new,
                    // so no seeded figure contains it and skipping games
                    // behind a baseline would leave most teams on zero.
                    if (isset($byeBefore[$teamId][substr((string) $game->game_date, 0, 10)])) {
                        $stats['offbye'][$key]++;
                    }

                    if ($prevSu === 'W') {
                        if ($creditSeeded) {
                            $stats['offwin'][$key]++;
                        }
                        if ($isPlayoffOpponent) {
                            $playoffStats['offwin'][$key]++;
                        }
                    } elseif ($prevSu === 'L') {
                        if ($creditSeeded) {
                            $stats['offloss'][$key]++;
                        }
                        if ($isPlayoffOpponent) {
                            $playoffStats['offloss'][$key]++;
                        }
                    }

                    $transitionCat = null;
                    if ($isHome && $prevSite === 'A') {
                        $transitionCat = 'hmoffaway';
                    } elseif ($isAway && $prevSite === 'H') {
                        $transitionCat = 'awoffhome';
                    } elseif ($isHome && $prevSite === 'H') {
                        $transitionCat = 'bbhome';
                    } elseif ($isAway && $prevSite === 'A') {
                        $transitionCat = 'bbaway';
                    }
                    if ($transitionCat !== null) {
                        $stats[$transitionCat][$key]++;
                        if ($sameConf) {
                            $confStats[$transitionCat][$key]++;
                        }
                    }

                    $foePrevSu = $this->findPrevSu($gamesByTeam, $game->opp_team_id, $game->game_date);
                    if ($foePrevSu === 'W') {
                        $stats['foeoffwin'][$key]++;
                    } elseif ($foePrevSu === 'L') {
                        $stats['foeoffloss'][$key]++;
                    }

                    $priorMeetingSu = $this->findPriorMeetingSu($games, $idx, $game->opp_team_id);
                    if ($priorMeetingSu === 'L') {
                        $revengeCat = ($isHome || $isNeutral) ? 'hrvng' : 'arvng';
                        $stats[$revengeCat][$key]++;
                        if ($sameConf) {
                            $confStats[$revengeCat][$key]++;
                        }
                        if ($isPlayoffOpponent) {
                            $playoffStats[$revengeCat][$key]++;
                        }
                    }
                }

                // The all-foes box decided the other two ways. This sits
                // outside the ATS block above on purpose: that block only runs
                // on an ATS win or loss, and a game pushed against the spread
                // can still be won straight up or go over.
                $allContext = [
                    'isNeutral'  => $isNeutral,
                    'isHome'     => $isHome,
                    'isFav'      => $isFav,
                    'prevSu'     => $prevSu,
                    'prevSite'   => $prevSite,
                    'foePrevSu'  => $this->findPrevSu($gamesByTeam, $game->opp_team_id, $game->game_date),
                    'revenge'    => $this->findPriorMeetingSu($games, $idx, $game->opp_team_id) === 'L',
                    'offBye'     => isset($byeBefore[$teamId][substr((string) $game->game_date, 0, 10)]),
                ];

                $isPlayoffFoe = $league === 2
                    && in_array((int) $game->opp_team_id, self::PLAYOFF_TEAM_IDS, true);
                $playoffContext = $allContext + [
                    'sameConf' => $ownConf !== ''
                        && $this->normalizeConference($game->opp_conference_raw ?? '', $league) === $ownConf,
                ];

                $suAll = GameOutcome::straightUp($game);
                if ($suAll === 'W' || $suAll === 'L') {
                    $this->creditAll($suStats, $suAll === 'W' ? 'w' : 'l', $allContext, $creditSeeded);
                    if ($isPlayoffFoe) {
                        $this->creditPlayoff($suPlayoffStats, $suAll === 'W' ? 'w' : 'l', $playoffContext);
                    }
                }

                // Over lands in w, under in l, so the pair reads overs-unders.
                $ouAll = GameOutcome::overUnder($game);
                if ($ouAll === 'O' || $ouAll === 'U') {
                    $this->creditAll($ouStats, $ouAll === 'O' ? 'w' : 'l', $allContext, $creditSeeded);
                    if ($isPlayoffFoe) {
                        $this->creditPlayoff($ouPlayoffStats, $ouAll === 'O' ? 'w' : 'l', $playoffContext);
                    }
                }

                // The same division splits decided two other ways. Each gets
                // its own pass because a game can be an ATS push and still be
                // won straight up or go over, so the block above - which only
                // runs on an ATS win or loss - would miss it.
                $divisionFoe = ! $isNeutral && $ownConf !== ''
                    && $this->normalizeConference($game->opp_conference_raw ?? '', $league) === $ownConf;

                if ($divisionFoe) {
                    $context = [
                        'isHome'   => $isHome,
                        'isFav'    => $isFav,
                        'prevSite' => $prevSite,
                        'revenge'  => $this->findPriorMeetingSu($games, $idx, $game->opp_team_id) === 'L',
                    ];

                    $suResult = GameOutcome::straightUp($game);
                    if ($suResult === 'W' || $suResult === 'L') {
                        $this->creditDivision($suConfStats, $suResult === 'W' ? 'w' : 'l', $context, $creditSeeded);
                    }

                    // Over lands in the w column, under in the l column, so
                    // the pair reads overs-unders. An exact push counts in
                    // neither, as a tie does for SU.
                    $ouResult = GameOutcome::overUnder($game);
                    if ($ouResult === 'O' || $ouResult === 'U') {
                        $this->creditDivision($ouConfStats, $ouResult === 'O' ? 'w' : 'l', $context, $creditSeeded);
                    }
                }

                if ($hasResult) {
                    $prevSu = trim((string) $game->su);
                    $prevSite = $site;
                }
            }

            $records[] = array_merge(
                ['conference' => $ownConf !== '' ? strtoupper($ownConf) : null],
                ['wins' => $seasonWins, 'losses' => $seasonLosses],
                $this->flattenPrefixed($suStats, 'su_'),
                $this->flattenPrefixed($ouStats, 'ou_'),
                $this->flattenConf($confStats),
                $this->flattenSuConf($suConfStats),
                $this->flattenOuConf($ouConfStats),
                $this->flattenPlayoff($playoffStats),
                $this->flattenPlayoffPrefixed($suPlayoffStats, 'su_playoff_'),
                $this->flattenPlayoffPrefixed($ouPlayoffStats, 'ou_playoff_'),
                ['team_id' => $teamId, 'league' => $league, 'baseline_through' => $creditedThrough,
                    'created_at' => now(), 'updated_at' => now()],
                $this->flatten($stats)
            );
        }

        if (empty($records)) {
            return;
        }

        $dataColumns = array_merge(
            array_keys($this->flatten($this->blankStats())),
            array_keys($this->flattenPrefixed($this->blankStats(), 'su_')),
            array_keys($this->flattenPrefixed($this->blankStats(), 'ou_')),
            array_keys($this->flattenConf($this->blankConfStats())),
            array_keys($this->flattenSuConf($this->blankConfStats())),
            array_keys($this->flattenOuConf($this->blankConfStats())),
            array_keys($this->flattenPlayoff($this->blankPlayoffStats())),
            array_keys($this->flattenPlayoffPrefixed($this->blankPlayoffStats(), 'su_playoff_')),
            array_keys($this->flattenPlayoffPrefixed($this->blankPlayoffStats(), 'ou_playoff_')),
            ['conference', 'wins', 'losses', 'baseline_through']
        );

        // updated_at only moves when a stat moves; unchanged teams are a
        // no-op write. This runs every five minutes for the whole league.
        // One statement for 248 CFB teams at ~260 columns each ran into
        // MySQL's 65,535 placeholder ceiling the moment another split was
        // added. Chunked, the write stays well under it and is still a no-op
        // for unchanged rows.
        foreach (array_chunk($records, self::UPSERT_CHUNK) as $chunk) {
            DB::table('team_situational_records')->upsert(
                $chunk,
                ['team_id', 'league'],
                UpsertTouch::updateList($dataColumns)
            );
        }

        $this->info("✅ Situational records computed for league {$league} (" . count($records) . ' teams).');
    }

    /**
     * @return array{site: string, favdog: string, result: string}|null
     *   site: 'H' (home), 'A' (away/road), or 'N' (neutral)
     */
    private function parseRole(string $role): ?array
    {
        $role = trim($role);
        if ($role === '' || ! preg_match('/^([HRAN])([FD])([WLPT])$/', $role, $m)) {
            return null;
        }

        $site = $m[1] === 'R' ? 'A' : $m[1]; // normalize R → A

        return ['site' => $site, 'favdog' => $m[2], 'result' => $m[3]];
    }

    /**
     * The most recent straight-up result (W/L) a team posted strictly
     * before the given date, or null if none/unplayed.
     */
    private function findPrevSu($gamesByTeam, $teamId, $beforeDate): ?string
    {
        $games = $gamesByTeam[$teamId] ?? null;
        if ($games === null) {
            return null;
        }

        $last = null;
        foreach ($games as $g) {
            if ($g->game_date >= $beforeDate) {
                break;
            }
            $su = trim((string) $g->su);
            if ($su !== '') {
                $last = $su;
            }
        }

        return $last;
    }

    /**
     * Straight-up result of this team's most recent PRIOR meeting with the
     * same opponent (any earlier game in $games before $idx), or null if
     * they haven't played before.
     */
    private function findPriorMeetingSu($games, int $idx, $opponentTeamId): ?string
    {
        for ($i = $idx - 1; $i >= 0; $i--) {
            if ($games[$i]->opp_team_id == $opponentTeamId) {
                $su = trim((string) $games[$i]->su);
                return $su !== '' ? $su : null;
            }
        }

        return null;
    }

    /**
     * Marc's Z games: college fixtures against FCS opponents, which no
     * sportsbook lines and the odds feed does not carry.
     *
     * They live as synthetic rows (negative event_id) created by
     * import:marc-schedule. Only the ones with no feed row for the same team
     * on the same weekend are returned — every other synthetic row is the
     * mirror of a real game and including it would count that game twice.
     *
     * Shaped like the main query's rows so the caller cannot tell them apart.
     * role stays empty, so parseRole() declines them and no ATS or OU split is
     * credited; su is whatever the row holds, so the straight-up record starts
     * counting them the moment results are available.
     *
     * @param  \Illuminate\Support\Collection<int, object>  $feedRows
     * @return \Illuminate\Support\Collection<int, object>
     */
    private function zGames(int $league, $feedRows)
    {
        // CFB only — Marc's Z notation is a college thing.
        if ($league !== 2) {
            return collect();
        }

        // Dates already covered by a graded feed row, per team.
        $covered = [];
        foreach ($feedRows as $row) {
            $covered[(int) $row->team_id][] = strtotime((string) $row->game_date);
        }

        $rows = DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->leftJoin('teams as t2', 'ue2.team_id', '=', 't2.team_id')
            ->where('ue1.league', $league)
            ->where('ue1.event_id', '<', 0)
            // Played only. A future synthetic row is just a fixture the feed
            // has not published yet, not a Z game, and it has nothing to
            // contribute to a record.
            ->where('ue1.game_date', '<', now())
            ->whereNull('ue1.game_type')
            ->orderBy('ue1.game_date')
            ->get([
                'ue1.team_id',
                'ue1.event_id',
                'ue1.game_date',
                'ue1.su',
                'ue1.pf_pa',
                'ue1.ou',
                'ue1.role',
                'ue1.team_name',
                'ue2.team_id as opp_team_id',
                't2.team_information as opp_conference_raw',
            ]);

        return $rows->filter(function ($row) use ($covered) {
            $when = strtotime((string) $row->game_date);

            foreach ($covered[(int) $row->team_id] ?? [] as $feedWhen) {
                // Same weekend = the same game, already counted from the feed.
                if (abs($feedWhen - $when) <= self::SAME_GAME_WINDOW_DAYS * 86400) {
                    return false;
                }
            }

            return true;
        })->values();
    }
    /**
     * Bye weeks, as "the game that follows one".
     *
     * Nothing in the data marks a bye — it is a week the team has no game —
     * so it is inferred from the schedule: bucket every game into its NFL
     * week, and a team missing from a week that the rest of the league played
     * was on a bye.
     *
     * The trap is the current week. A week the feed has only half filled in
     * looks exactly like twenty byes, so only weeks with a real slate are
     * considered. With 32 teams and at most six byes in a week, 26 is the
     * floor for a complete one.
     *
     * NFL only. College byes are not a tradeable angle the same way, and
     * CFB schedules have too many open dates for the inference to hold.
     *
     * @param  \Illuminate\Support\Collection<int, object>  $rows
     * @return array<int, array<string, true>>  team_id => [game date => true]
     */
    private function byeWeeks(int $league, $rows): array
    {
        if ($league !== 1) {
            return [];
        }

        // An NFL week runs Tuesday to Monday, so anchor each game on its Tuesday.
        $weekOf = static function ($date): string {
            $c = \Carbon\Carbon::parse($date)->startOfDay();
            while ($c->dayOfWeek !== \Carbon\Carbon::TUESDAY) {
                $c->subDay();
            }

            return $c->toDateString();
        };

        $played = [];   // team => [week => first game date that week]
        $perWeek = [];  // week => teams playing

        foreach ($rows as $row) {
            $week = $weekOf($row->game_date);
            $teamId = (int) $row->team_id;

            if (! isset($played[$teamId][$week])) {
                $played[$teamId][$week] = substr((string) $row->game_date, 0, 10);
                $perWeek[$week] = ($perWeek[$week] ?? 0) + 1;
            }
        }

        $full = array_keys(array_filter($perWeek, fn ($n) => $n >= self::FULL_SLATE_TEAMS));
        sort($full);

        if (count($full) < 2) {
            return [];
        }

        $byes = [];

        foreach ($played as $teamId => $weeks) {
            // A team with barely any schedule on file is not a team on a bye
            // every other week — it is a thin row. San Diego carries five
            // games against a median of seventeen, being a duplicate of the
            // Chargers, and every gap in it would read as a bye.
            if (count($weeks) < count($full) / 2) {
                continue;
            }

            foreach ($full as $i => $week) {
                if (isset($weeks[$week]) || $i === 0) {
                    continue;   // played it, or it is the opener with nothing before
                }

                // The bye is only interesting because of the game after it.
                // Find this team's next played week and hang the flag there.
                for ($j = $i + 1; $j < count($full); $j++) {
                    if (isset($weeks[$full[$j]])) {
                        $byes[$teamId][$weeks[$full[$j]]] = true;
                        break;
                    }
                }
            }
        }

        return $byes;
    }
    private function blankStats(): array
    {
        $categories = ['home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'nfav', 'ndog', 'offwin', 'offloss', 'foeoffwin', 'foeoffloss', 'hrvng', 'arvng', 'hmoffaway', 'awoffhome', 'bbhome', 'bbaway', 'offbye'];

        return array_fill_keys($categories, ['w' => 0, 'l' => 0]);
    }

    /**
     * Start a group's tally from what the row already holds.
     *
     * Only rows carrying a baseline arrive here with anything; for everyone
     * else $row is null and the group starts at zero, which is how every team
     * behaved before edits could be kept.
     */
    private function seed(?object $row, string $prefix, array $blank, ?array $seededOnly = null): array
    {
        if ($row === null) {
            return $blank;
        }

        foreach ($blank as $category => $counts) {
            // Only the categories the 4Core file actually supplies are taken
            // from the row. Everything else (revenge, foe-off, the home/away
            // transitions, the whole playoff box) is left at zero so the game
            // loop rebuilds it from scratch every run, unaffected by the
            // baseline that protects the seeded numbers.
            if ($seededOnly !== null && ! in_array($category, $seededOnly, true)) {
                continue;
            }
            $blank[$category] = [
                'w' => (int) ($row->{"{$prefix}{$category}_w"} ?? 0),
                'l' => (int) ($row->{"{$prefix}{$category}_l"} ?? 0),
            ];
        }

        return $blank;
    }

    /** All-foes categories the 4Core seed supplies (baseline-protected). */
    private const SEEDED_ALL = ['home', 'away', 'hfav', 'hdog', 'afav', 'adog', 'nfav', 'ndog', 'offwin', 'offloss'];

    /** Conference categories the 4Core seed supplies (baseline-protected). */
    private const SEEDED_CONF = ['home', 'away', 'hfav', 'hdog', 'afav', 'adog'];

    private function flatten(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["{$category}_w"] = $counts['w'];
            $flat["{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /** The 18 all-foes categories under a column prefix ('su_' or 'ou_'). */
    private function flattenPrefixed(array $stats, string $prefix): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["{$prefix}{$category}_w"] = $counts['w'];
            $flat["{$prefix}{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /**
     * Credit one game to the 18 all-foes buckets.
     *
     * The ATS pass does this inline because it also feeds the division and
     * playoff boxes off the same branch. SU and OU only need these 18, and
     * they must group a game exactly as ATS does or the three tabs would
     * disagree about which bucket a game belongs in.
     *
     * @param  array<string,array{w:int,l:int}>  $stats
     * @param  array{isNeutral:bool,isHome:bool,isFav:bool,prevSu:?string,prevSite:?string,foePrevSu:?string,revenge:bool,offBye?:bool}  $context
     */
    private function creditAll(array &$stats, string $key, array $context, bool $creditSeeded = true): void
    {
        $isNeutral = $context['isNeutral'];
        $isHome = $context['isHome'];
        $isFav = $context['isFav'];
        $isAway = ! $isNeutral && ! $isHome;

        // Seeded splits (site, fav/dog, off-win/loss) are skipped for games
        // behind the baseline; the derived splits below always credit.
        if ($creditSeeded) {
            if ($isNeutral) {
                $stats[$isFav ? 'nfav' : 'ndog'][$key]++;
            } elseif ($isHome) {
                $stats['home'][$key]++;
                $stats[$isFav ? 'hfav' : 'hdog'][$key]++;
            } else {
                $stats['away'][$key]++;
                $stats[$isFav ? 'afav' : 'adog'][$key]++;
            }

            if ($context['prevSu'] === 'W') {
                $stats['offwin'][$key]++;
            } elseif ($context['prevSu'] === 'L') {
                $stats['offloss'][$key]++;
            }

        }

        // First game back from a bye, counted alongside off-win/off-loss
        // rather than instead of it — the team still won or lost whatever it
        // played before the break. Outside the seeded branch with the other
        // derived splits: nothing seeded ever carried this column.
        if (! empty($context['offBye'])) {
            $stats['offbye'][$key]++;
        }

        $transition = match (true) {
            $isHome && $context['prevSite'] === 'A'  => 'hmoffaway',
            $isAway && $context['prevSite'] === 'H'  => 'awoffhome',
            $isHome && $context['prevSite'] === 'H'  => 'bbhome',
            $isAway && $context['prevSite'] === 'A'  => 'bbaway',
            default => null,
        };
        if ($transition !== null) {
            $stats[$transition][$key]++;
        }

        if ($context['foePrevSu'] === 'W') {
            $stats['foeoffwin'][$key]++;
        } elseif ($context['foePrevSu'] === 'L') {
            $stats['foeoffloss'][$key]++;
        }

        if ($context['revenge']) {
            $stats[($isHome || $isNeutral) ? 'hrvng' : 'arvng'][$key]++;
        }
    }

    /**
     * The 12 categories shown in the "ATS Results vs {Conference} Foes" box:
     * same shape as blankStats() minus Off Win/Off Loss/Foe Off Win/Foe Off
     * Loss, which that box doesn't display.
     */
    private function blankConfStats(): array
    {
        $categories = ['home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng', 'hmoffaway', 'awoffhome', 'bbhome', 'bbaway'];

        return array_fill_keys($categories, ['w' => 0, 'l' => 0]);
    }

    private function flattenConf(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["conf_{$category}_w"] = $counts['w'];
            $flat["conf_{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /** Same twelve division categories, straight up rather than ATS. */
    private function flattenSuConf(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["su_conf_{$category}_w"] = $counts['w'];
            $flat["su_conf_{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /** Same twelve, as overs (w) and unders (l). */
    private function flattenOuConf(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["ou_conf_{$category}_w"] = $counts['w'];
            $flat["ou_conf_{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /**
     * Credit one game to the twelve division buckets.
     *
     * Which buckets a game belongs to is the same question whoever is asking -
     * site, favourite or dog, the home/away transition, and whether this is a
     * rematch after a loss. Only the column it lands in differs, so SU and OU
     * share this and cannot drift apart in how they group a game.
     *
     * @param  array<string,array{w:int,l:int}>  $stats
     * @param  array{isHome:bool,isFav:bool,prevSite:?string,revenge:bool}  $context
     */
    private function creditDivision(array &$stats, string $key, array $context, bool $creditSeeded = true): void
    {
        $isHome = $context['isHome'];

        // Seeded division splits (site, fav/dog) skip games behind the
        // baseline; the transition and revenge splits below always credit.
        if ($creditSeeded) {
            $stats[$isHome ? 'home' : 'away'][$key]++;
            $stats[$isHome
                ? ($context['isFav'] ? 'hfav' : 'hdog')
                : ($context['isFav'] ? 'afav' : 'adog')][$key]++;
        }

        $transition = match (true) {
            $isHome && $context['prevSite'] === 'A'  => 'hmoffaway',
            ! $isHome && $context['prevSite'] === 'H' => 'awoffhome',
            $isHome && $context['prevSite'] === 'H'  => 'bbhome',
            ! $isHome && $context['prevSite'] === 'A' => 'bbaway',
            default => null,
        };
        if ($transition !== null) {
            $stats[$transition][$key]++;
        }

        if ($context['revenge']) {
            $stats[$isHome ? 'hrvng' : 'arvng'][$key]++;
        }
    }

    /**
     * The 12 categories shown in the "vs CFB Playoff Teams 2014" box: same
     * shape as blankStats() minus Foe Off Win/Foe Off Loss/site-transition,
     * plus vsConf/NonConf (conference vs non-conference split among
     * playoff-roster opponents specifically).
     */
    private function blankPlayoffStats(): array
    {
        $categories = ['home', 'hfav', 'hdog', 'hrvng', 'away', 'afav', 'adog', 'arvng', 'offwin', 'offloss', 'vsconf', 'nonconf'];

        return array_fill_keys($categories, ['w' => 0, 'l' => 0]);
    }

    /** The 12 playoff categories under a column prefix. */
    private function flattenPlayoffPrefixed(array $stats, string $prefix): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["{$prefix}{$category}_w"] = $counts['w'];
            $flat["{$prefix}{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /**
     * Credit one game against a 2014 playoff team to the 12 playoff buckets.
     *
     * Mirrors the ATS playoff branch exactly, including the two quirks it has:
     * a neutral-site game lands in no site bucket at all, and its revenge
     * result is filed under hrvng rather than arvng.
     *
     * @param  array<string,array{w:int,l:int}>  $stats
     * @param  array{isNeutral:bool,isHome:bool,isFav:bool,prevSu:?string,revenge:bool,sameConf:bool}  $context
     */
    private function creditPlayoff(array &$stats, string $key, array $context): void
    {
        $isNeutral = $context['isNeutral'];
        $isHome = $context['isHome'];
        $isFav = $context['isFav'];

        if (! $isNeutral) {
            if ($isHome) {
                $stats['home'][$key]++;
                $stats[$isFav ? 'hfav' : 'hdog'][$key]++;
            } else {
                $stats['away'][$key]++;
                $stats[$isFav ? 'afav' : 'adog'][$key]++;
            }
        }

        $stats[$context['sameConf'] ? 'vsconf' : 'nonconf'][$key]++;

        if ($context['prevSu'] === 'W') {
            $stats['offwin'][$key]++;
        } elseif ($context['prevSu'] === 'L') {
            $stats['offloss'][$key]++;
        }

        if ($context['revenge']) {
            $stats[($isHome || $isNeutral) ? 'hrvng' : 'arvng'][$key]++;
        }
    }

    private function flattenPlayoff(array $stats): array
    {
        $flat = [];
        foreach ($stats as $category => $counts) {
            $flat["playoff_{$category}_w"] = $counts['w'];
            $flat["playoff_{$category}_l"] = $counts['l'];
        }

        return $flat;
    }

    /**
     * CFB (league=2): teams.team_information carries conference+division
     * (e.g. "sec east", "big 12 south", "acc atlantic"). Strip the division
     * suffix to get a comparable top-level conference name; may be stale for
     * realigned programs since this reflects whatever the teams table
     * currently has.
     *
     * NFL (league=1): team_information is already the exact division
     * grouping the "Division Data" box wants (e.g. "nfc - south") — no
     * stripping, just clean whitespace/case.
     */
    private function normalizeConference(?string $raw, int $league = 2): string
    {
        $raw = strtolower(trim((string) $raw));
        if ($raw === '') {
            return '';
        }

        if ($league === 1) {
            return $raw;
        }

        $suffixes = ['east', 'west', 'north', 'south', 'atlantic', 'coastal'];
        foreach ($suffixes as $suffix) {
            if (str_ends_with($raw, " {$suffix}")) {
                $raw = trim(substr($raw, 0, -strlen($suffix)));
                break;
            }
        }

        return $raw;
    }
}
