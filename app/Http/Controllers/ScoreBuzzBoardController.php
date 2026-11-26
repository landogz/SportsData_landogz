<?php

namespace App\Http\Controllers;

use App\Models\ScoreBuzzSeries;
use App\Services\Nba\NbaBoardRoster;
use Illuminate\Support\Facades\DB;

/**
 * Marc's national Score Buzz board (/score-buzz): the current-season slate of
 * finals, filterable by conference and time, searchable by team/date.
 *
 * One board, three sports: CFB (/score-buzz), NFL (/nfl-score-buzz) and NBA
 * (/nba-score-buzz). Everything below is keyed off $sport / $league.
 *
 * Games come from score_buzz_series (the same table Score Buzz uses). Each game
 * is stored once per team's perspective, so we de-dupe to one row per matchup
 * and attach each side's current-2026 conference from the versioned maps.
 */
class ScoreBuzzBoardController extends Controller
{
    private const SEASON_START = '2026-08-01';

    /** Which league each board reads. */
    private const LEAGUES = ['cfb' => 2, 'nfl' => 1, 'nba' => 3];

    /** Division display labels + badge colors for the NFL board (By conf = divisions). */
    private const NFL_DIVISIONS = [
        'afc_east'  => ['AFC East',  '#0f4c81'],
        'afc_north' => ['AFC North', '#241773'],
        'afc_south' => ['AFC South', '#008e97'],
        'afc_west'  => ['AFC West',  '#e31837'],
        'nfc_east'  => ['NFC East',  '#003594'],
        'nfc_north' => ['NFC North', '#0b7a3b'],
        'nfc_south' => ['NFC South', '#d50a0a'],
        'nfc_west'  => ['NFC West',  '#855736'],
    ];

    public function index()
    {
        $sport = request('sport', request()->route('sport'));
        $sport = in_array($sport, ['nfl', 'nba'], true) ? $sport : 'cfb';
        $league = self::LEAGUES[$sport];

        $names = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');

        if ($sport === 'nfl') {
            // Divisions stand in for conferences; derive both maps from the
            // board's own division roster so the NFL board needs no JSON files.
            [$confMap, $foeConf, $confs] = $this->nflMaps($names);
        } elseif ($sport === 'nba') {
            [$confMap, $foeConf, $confs] = $this->nbaMaps($names);
        } else {
            $confMap = $this->json('conference_map.json');   // ourTeamId => conf
            $foeConf = $this->json('foe_conf_map.json');     // normalized name => conf
            $confs   = $this->cfbConfs();
        }

        $rows = ScoreBuzzSeries::where('league', $league)
            ->where('played', true)
            ->whereDate('game_date', '>=', self::SEASON_START)
            ->orderBy('game_date', 'desc')
            ->get();

        // Who was at home. score_buzz_series does not record it, so it comes
        // from the schedule, where a row's own team_name carries an "@" when
        // the game was at their place.
        $homeOn = $this->homeSides($league);

        // "This week" matches the ODDS page: a betting week runs Tuesday 2:00 AM
        // ET -> the next Tuesday 2:00 AM ET, so late Monday-night games stay in
        // the outgoing week. $weekAnchor is the most recent Tuesday 2 AM at or
        // before now; each game is then bucketed by how many such weeks ago it
        // fell (0 = this week, 1 = last week, ...). Mirrors OddsController.
        $nowEt = \Carbon\Carbon::now('America/New_York');
        $weekAnchor = $nowEt->copy()->startOfWeek()->addDay()->setTime(2, 0, 0);
        if ($nowEt->lt($weekAnchor)) {
            $weekAnchor->subWeek();
        }
        // Each sport's own art, behind one pathForOddsTeam() signature.
        $helmets = match ($sport) {
            'nfl' => app(\App\Services\NflHelmet\NflHelmetService::class),
            'nba' => app(\App\Services\Nba\NbaLogoService::class),
            default => app(\App\Services\CfbHelmet\CfbHelmetService::class),
        };
        $fallbackLogo = $sport === 'nba' ? 'img/logos/nba.png' : 'img/helmets/default.png';

        // The NBA cannot be read by name: `teams` calls both the Lakers and
        // the Clippers "Los Angeles", so a foe called "LOS ANGELES" is two
        // teams at once - and their head-to-head, which this slate has twice,
        // would render as "Los Angeles vs Los Angeles" with no way to pick a
        // logo. The schedule pairs both sides of a game under one event_id, so
        // the opponent's id is recoverable there: all 312 NBA rows resolve.
        // Football is left on the name path it has always used.
        $foeIds = $sport === 'nba' ? $this->opponentIds($league) : [];

        $seen = [];
        $games = [];
        foreach ($rows as $r) {
            $teamName = $names[$r->team_id] ?? ('Team '.$r->team_id);
            $teamKey  = $this->normKey($teamName);
            $foeKey   = $this->normKey($r->foe_name);
            $date     = optional($r->game_date)->toDateString();
            if (! $date) { continue; }

            // The opponent's id, where the schedule could give us one (NBA).
            $foeId   = $foeIds[$date.'|'.$r->team_id] ?? null;
            $foeName = $foeId !== null
                ? ($names[$foeId] ?? $this->displayFoe($r->foe_name))
                : $this->displayFoe($r->foe_name);

            if ($sport === 'nba') {
                $teamName = NbaBoardRoster::displayName((int) $r->team_id, $teamName);
                $foeName  = NbaBoardRoster::displayName($foeId, $foeName);
            }

            // One row per matchup regardless of which side we stored it under.
            // Ids where we have them: two teams sharing a name would otherwise
            // pair with themselves and drop a real game off the board.
            if ($foeId !== null) {
                $pair = [(int) $r->team_id, (int) $foeId];
                sort($pair);
                $key = $date.'|'.implode('~', $pair);
            } else {
                $pair = [$teamKey, $foeKey];
                sort($pair);
                $key = $date.'|'.implode('~', $pair);
            }
            if (isset($seen[$key])) { continue; }
            $seen[$key] = true;

            // Weeks ago under the ODDS Tuesday-2 AM window (0 = this week).
            $weeksAgo = (int) (-floor(($r->game_date->getTimestamp() - $weekAnchor->getTimestamp()) / (7 * 86400)));

            // H / A from whichever side the schedule marked home. Neither side
            // marked means a neutral-site game (or one we hold no schedule row
            // for), and it stays null rather than being guessed into "away" —
            // a bowl or a kickoff classic has no home team to credit.
            $site = null;
            if (isset($homeOn[$date.'|'.$teamKey])) {
                $site = 'H';
            } elseif (isset($homeOn[$date.'|'.$foeKey])) {
                $site = 'A';
            }

            $games[] = [
                'date'     => $date,
                'week'     => $weeksAgo,   // 0 = this week, 1 = last week, ... (ODDS weeks)
                'site'     => $site,
                'team'     => $teamName,
                'teamConf' => $confMap[(string) $r->team_id] ?? 'Ind',
                'foe'      => $foeName,
                'foeConf'  => ($foeId !== null ? ($confMap[(string) $foeId] ?? null) : null)
                    ?? $foeConf[$foeKey] ?? 'Ind',
                'ts'       => (int) $r->team_score,
                'fs'       => (int) $r->foe_score,
                'line'     => $r->line === null ? null : (float) $r->line,
                'oul'      => $r->ou_line === null ? null : (float) $r->ou_line,
                'su'       => $r->su,
                'ats'      => $r->ats,
                'ou'       => $r->ou_ats,
                'teamLogo' => asset($helmets->pathForOddsTeam((int) $r->team_id, $teamName, null) ?: $fallbackLogo),
                'foeLogo'  => asset($helmets->pathForOddsTeam($foeId, $r->foe_name, null) ?: $fallbackLogo),
            ];
        }

        // Week tabs (newest first). The most recent week with games is "This
        // Week"; the rest show their CFB week number.
        // Week tabs, this week first. filter() with a closure so week 0 (this
        // week) is kept; future weeks (negative) are dropped — the board is finals.
        $weeks = collect($games)->pluck('week')
            ->filter(fn ($w) => $w !== null && $w >= 0)
            ->unique()->sort()->values()->all();
        $currentWeek = $weeks[0] ?? null;

        // The two newest weeks are named from where the reader stands - this
        // week, last week - and everything behind them is named by its place in
        // the season, counting up from the opener. So the oldest week on the
        // board is 1st Week and the numbers run towards "Last Week", which is
        // how Marc reads a season: forwards.
        //
        // Labelling by the calendar instead ("4 Wks Ago") made the newest
        // football on the board look like history whenever a slate had not been
        // graded yet, which is most of the time.
        $weekCount = count($weeks);
        $weekLabels = [];
        foreach (array_keys($weeks) as $i) {
            $weekLabels[] = match ($i) {
                0 => 'This Week',
                1 => 'Last Week',
                default => $this->ordinal($weekCount - $i).' Week',
            };
        }

        // Per-team Score Buzz board (Results / By foe / 2026 Slate) — same
        // component as the team cards, team chosen via ?team.
        $sbTeams = DB::table('score_buzz_series as s')
            ->join('teams as t', function ($j) use ($league) {
                $j->on('t.team_id', '=', 's.team_id')->where('t.league_id', '=', $league);
            })
            ->where('s.league', $league)
            ->select('s.team_id', 't.team_name')
            ->distinct()
            ->orderBy('t.team_name')
            ->get()
            ->map(function ($t) use ($helmets, $fallbackLogo, $sport) {
                if ($sport === 'nba') {
                    $t->team_name = NbaBoardRoster::displayName((int) $t->team_id, $t->team_name);
                }
                $t->logo = $helmets->pathForOddsTeam((int) $t->team_id, $t->team_name, null) ?: $fallbackLogo;

                return $t;
            });

        // 56 is Ohio State, the CFB board's long-standing default; the other
        // boards fall through to their first team below.
        $teamId = (int) request('team', 56);
        if (! $sbTeams->firstWhere('team_id', $teamId)) {
            $teamId = (int) ($sbTeams->first()->team_id ?? 0);
        }
        $sbTeamName  = $names[$teamId] ?? ('Team '.$teamId);
        if ($sport === 'nba') {
            $sbTeamName = NbaBoardRoster::displayName($teamId, $sbTeamName);
        }
        $sbTeamLogo  = asset($helmets->pathForOddsTeam($teamId, $sbTeamName, null) ?: $fallbackLogo);
        $sbTeamBoard = ScoreBuzzSeries::where('team_id', $teamId)->where('league', $league)
            ->orderBy('game_date')
            ->get()
            ->map(fn ($r) => [
                'foe'    => $sport === 'nba'
                    ? NbaBoardRoster::displayName(
                        $foeIds[optional($r->game_date)->format('Y-m-d').'|'.$r->team_id] ?? null,
                        $names[$foeIds[optional($r->game_date)->format('Y-m-d').'|'.$r->team_id] ?? null] ?? $this->displayFoe($r->foe_name)
                      )
                    : $r->foe_name,
                'date'   => optional($r->game_date)->format('Y-m-d'),
                'line'   => $r->line,
                'ts'     => (int) $r->team_score,
                'fs'     => (int) $r->foe_score,
                'su'     => $r->su,
                'ats'    => $r->ats,
                'oul'    => $r->ou_line,
                'ou'     => $r->ou_ats,
                'played' => (bool) $r->played,
                'foeLogo'=> asset($helmets->pathForOddsTeam(
                    $foeIds[optional($r->game_date)->format('Y-m-d').'|'.$r->team_id] ?? null,
                    $r->foe_name,
                    null
                ) ?: $fallbackLogo),
            ])->values()->all();

        return view('pages.scorebuzz-board', [
            'games'       => $games,
            'weeks'       => $weeks,
            'weekLabels'  => $weekLabels,
            'currentWeek' => $currentWeek,
            'latestDate'  => $rows->first()?->game_date?->toDateString(),
            'sbTeams'     => $sbTeams,
            'sbTeamId'    => $teamId,
            'sbTeamName'  => $sbTeamName,
            'sbTeamLogo'  => $sbTeamLogo,
            'sbTeamBoard' => $sbTeamBoard,
            'sport'       => $sport,
            'leagueLabel' => strtoupper($sport),
            // CFB groups by conference; the other two group by division.
            'confWord'    => $sport === 'cfb' ? 'conference' : 'division',
            'defaultLogo' => $fallbackLogo,
            'confs'       => $confs,
            'boardUrl'    => match ($sport) {
                'nfl' => url('nfl-score-buzz'),
                'nba' => url('nba-score-buzz'),
                default => url('score-buzz'),
            },
        ]);
    }

    /**
     * Build the NFL conference maps + badge list from the division roster.
     *
     * @param  \Illuminate\Support\Collection<int,string>  $names
     * @return array{0:array<string,string>,1:array<string,string>,2:list<array<string,string>>}
     */
    private function nflMaps($names): array
    {
        $confMap = [];
        $foeConf = [];
        $confs   = [['code' => 'ALL', 'label' => 'All']];

        foreach (self::NFL_DIVISIONS as $divKey => [$label, $color]) {
            $confs[] = ['code' => $label, 'label' => $label, 'color' => $color];
            foreach (\App\Services\NflTouchdown\NflDivisionScoreboardService::DIVISION_TEAMS[$divKey] ?? [] as $tid) {
                $confMap[(string) $tid] = $label;
                if ($nm = ($names[$tid] ?? null)) {
                    $foeConf[$this->normKey($nm)] = $label;
                }
            }
        }
        $confs[] = ['code' => 'Ind', 'label' => 'Ind', 'color' => '#4a4a4a'];

        // Relocated franchises the division roster still lists under their old
        // city (Chargers = San Diego, Raiders = Oakland) but Score Buzz seeded
        // under modern team_ids / names — pin both to AFC West.
        foreach ([14369 => 'LAChargers', 21835 => 'Raiders'] as $tid => $nm) {
            $confMap[(string) $tid] = 'AFC West';
            $foeConf[$this->normKey($nm)] = 'AFC West';
        }

        return [$confMap, $foeConf, $confs];
    }

    /**
     * NBA division maps + badge list, the same shape nflMaps() returns.
     *
     * @param  \Illuminate\Support\Collection<int,string>  $names
     * @return array{0:array<string,string>,1:array<string,string>,2:list<array<string,string>>}
     */
    private function nbaMaps($names): array
    {
        $confMap = [];
        $foeConf = [];
        $confs   = [['code' => 'ALL', 'label' => 'All']];

        foreach (NbaBoardRoster::DIVISION_TEAMS as $division => $teamIds) {
            $confs[] = [
                'code'  => $division,
                'label' => $division,
                'color' => NbaBoardRoster::DIVISION_COLORS[$division] ?? '#4a4a4a',
            ];

            foreach ($teamIds as $teamId) {
                $confMap[(string) $teamId] = $division;

                // The name map is a fallback only. Both LA teams normalise to
                // the same key, so whichever is listed second would overwrite
                // the first - harmless here because they share a division, but
                // the id map above is what the board actually reads.
                if ($name = ($names[$teamId] ?? null)) {
                    $foeConf[$this->normKey($name)] = $division;
                }
            }
        }

        $confs[] = ['code' => 'Ind', 'label' => 'Ind', 'color' => '#4a4a4a'];

        return [$confMap, $foeConf, $confs];
    }

    /**
     * "date|team_id" => the opponent's team_id, from the schedule's own pairing.
     *
     * score_buzz_series records a foe by NAME only, which is enough for
     * football and not for basketball: `teams` calls both the Lakers and the
     * Clippers "Los Angeles". upcoming_events stores both sides of a game
     * under one event_id, so joining it to itself recovers the opponent as an
     * id - unambiguous, and no name matching involved.
     *
     * @return array<string,int>
     */
    private function opponentIds(int $league): array
    {
        $rows = DB::table('upcoming_events as a')
            ->join('upcoming_events as b', function ($j) {
                $j->on('a.event_id', '=', 'b.event_id')
                  ->whereColumn('a.team_id', '!=', 'b.team_id');
            })
            ->where('a.league', $league)
            ->whereNotNull('a.event_id')
            ->get(['a.team_id', 'a.game_date', 'b.team_id as foe_id']);

        $out = [];

        foreach ($rows as $row) {
            $out[substr((string) $row->game_date, 0, 10).'|'.$row->team_id] = (int) $row->foe_id;
        }

        return $out;
    }

    /** The CFB conference badges (kept identical to the long-standing board). */
    private function cfbConfs(): array
    {
        return [
            ['code' => 'ALL', 'label' => 'All'],
            ['code' => 'SEC', 'label' => 'SEC', 'color' => '#8a1538'],
            ['code' => 'Big Ten', 'label' => 'Big Ten', 'color' => '#0b1f4d'],
            ['code' => 'Big 12', 'label' => 'Big 12', 'color' => '#c8102e'],
            ['code' => 'ACC', 'label' => 'ACC', 'color' => '#013ca6'],
            ['code' => 'MWC', 'label' => 'MWC', 'color' => '#1f7a4d'],
            ['code' => 'AAC', 'label' => 'AAC', 'color' => '#0088ce'],
            ['code' => 'MAC', 'label' => 'MAC', 'color' => '#b5651d'],
            ['code' => 'Sun Belt', 'label' => 'Sun Belt', 'color' => '#d2492a'],
            ['code' => 'C-USA', 'label' => 'C-USA', 'color' => '#3d5a80'],
            ['code' => 'Pac-10', 'label' => 'Pac-10', 'color' => '#2d6a4f'],
            ['code' => 'Ind', 'label' => 'Ind', 'color' => '#4a4a4a'],
        ];
    }

    /**
     * The home side of every scheduled game, as "date|normalised team name".
     *
     * upcoming_events stores one row per team, and a row's own team_name wears
     * an "@" when that team is the host. Keyed by name rather than id because
     * the board only knows its opponent by name - score_buzz_series stores
     * foe_name, not a foe id.
     *
     * @return array<string,true>
     */
    private function homeSides(int $league): array
    {
        $rows = DB::table('upcoming_events as ue')
            ->join('teams as t', 't.team_id', '=', 'ue.team_id')
            ->where('ue.league', $league)
            ->where('ue.game_date', '>=', self::SEASON_START)
            ->where('ue.team_name', 'like', '@%')
            ->select(['t.team_name', 'ue.game_date'])
            ->get();

        $out = [];

        foreach ($rows as $r) {
            $out[substr((string) $r->game_date, 0, 10).'|'.$this->normKey($r->team_name)] = true;
        }

        return $out;
    }

    /** 3 -> "3rd". Used for the week tabs past "This Week" / "Last Week". */
    private function ordinal(int $n): string
    {
        if (in_array($n % 100, [11, 12, 13], true)) {
            return $n.'th';
        }

        return $n.(['th', 'st', 'nd', 'rd'][$n % 10] ?? 'th');
    }

    private function json(string $file): array
    {
        $path = database_path("manual/scorebuzz/{$file}");
        return is_file($path) ? (json_decode((string) file_get_contents($path), true) ?: []) : [];
    }

    private function displayFoe(string $name): string
    {
        // "OHIO STATE" -> "Ohio State", but keep short all-caps codes (USC, TCU, SMU...).
        $t = trim($name);
        return strlen($t) <= 4 ? $t : ucwords(strtolower($t));
    }

    /** Mirror of the JS normalizer used to build the conference maps. */
    private function normKey(?string $s): string
    {
        $s = strtolower(trim((string) $s));
        $s = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        $s = str_replace("'", '', $s);
        $s = str_replace('&', ' and ', $s);
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s) ?? $s;
        $s = trim($s);
        $s = preg_replace('/\bst\b/', 'state', $s) ?? $s;
        // Our teams table suffixes some names ("Pittsburgh U", "Cincinnati U");
        // the foe side doesn't, so drop a standalone "u"/"university" — without
        // this the same game shows twice (once per perspective) on the board.
        $s = preg_replace('/\b(u|university)\b/', '', $s) ?? $s;
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;
        return trim($s);
    }
}
