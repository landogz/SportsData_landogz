<?php

namespace App\Http\Controllers;

use App\Models\ScoreBuzzSeries;
use Illuminate\Support\Facades\DB;

/**
 * Marc's national Score Buzz board (/score-buzz): the current-season CFB slate
 * of finals, filterable by conference and time, searchable by team/date.
 *
 * Games come from score_buzz_series (the same table Score Buzz uses). Each game
 * is stored once per team's perspective, so we de-dupe to one row per matchup
 * and attach each side's current-2026 conference from the versioned maps.
 */
class ScoreBuzzBoardController extends Controller
{
    private const SEASON_START = '2026-08-01';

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
        // The same board drives CFB (/score-buzz) and NFL (/nfl-score-buzz or
        // ?sport=nfl). Everything below is keyed off $sport / $league.
        $sport = request('sport', request()->route('sport'));
        $sport = $sport === 'nfl' ? 'nfl' : 'cfb';
        $league = $sport === 'nfl' ? 1 : 2;

        $names = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');

        if ($sport === 'nfl') {
            // Divisions stand in for conferences; derive both maps from the
            // board's own division roster so the NFL board needs no JSON files.
            [$confMap, $foeConf, $confs] = $this->nflMaps($names);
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
        $helmets = $sport === 'nfl'
            ? app(\App\Services\NflHelmet\NflHelmetService::class)
            : app(\App\Services\CfbHelmet\CfbHelmetService::class);

        $seen = [];
        $games = [];
        foreach ($rows as $r) {
            $teamName = $names[$r->team_id] ?? ('Team '.$r->team_id);
            $teamKey  = $this->normKey($teamName);
            $foeKey   = $this->normKey($r->foe_name);
            $date     = optional($r->game_date)->toDateString();
            if (! $date) { continue; }

            // One row per matchup regardless of which side we stored it under.
            $pair = [$teamKey, $foeKey];
            sort($pair);
            $key = $date.'|'.implode('~', $pair);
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
                'foe'      => $this->displayFoe($r->foe_name),
                'foeConf'  => $foeConf[$foeKey] ?? 'Ind',
                'ts'       => (int) $r->team_score,
                'fs'       => (int) $r->foe_score,
                'line'     => $r->line === null ? null : (float) $r->line,
                'oul'      => $r->ou_line === null ? null : (float) $r->ou_line,
                'su'       => $r->su,
                'ats'      => $r->ats,
                'ou'       => $r->ou_ats,
                'teamLogo' => asset($helmets->pathForOddsTeam((int) $r->team_id, $teamName, null) ?: 'img/helmets/default.png'),
                'foeLogo'  => asset($helmets->pathForOddsTeam(null, $r->foe_name, null) ?: 'img/helmets/default.png'),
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
            ->map(function ($t) use ($helmets) {
                $t->logo = $helmets->pathForOddsTeam((int) $t->team_id, $t->team_name, null) ?: 'img/helmets/default.png';

                return $t;
            });

        $teamId = (int) request('team', 56);
        if (! $sbTeams->firstWhere('team_id', $teamId)) {
            $teamId = (int) ($sbTeams->first()->team_id ?? 0);
        }
        $sbTeamName  = $names[$teamId] ?? ('Team '.$teamId);
        $sbTeamLogo  = asset($helmets->pathForOddsTeam($teamId, $sbTeamName, null) ?: 'img/helmets/default.png');
        $sbTeamBoard = ScoreBuzzSeries::where('team_id', $teamId)->where('league', $league)
            ->orderBy('game_date')
            ->get()
            ->map(fn ($r) => [
                'foe'    => $r->foe_name,
                'date'   => optional($r->game_date)->format('Y-m-d'),
                'line'   => $r->line,
                'ts'     => (int) $r->team_score,
                'fs'     => (int) $r->foe_score,
                'su'     => $r->su,
                'ats'    => $r->ats,
                'oul'    => $r->ou_line,
                'ou'     => $r->ou_ats,
                'played' => (bool) $r->played,
                'foeLogo'=> asset($helmets->pathForOddsTeam(null, $r->foe_name, null) ?: 'img/helmets/default.png'),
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
            'leagueLabel' => $sport === 'nfl' ? 'NFL' : 'CFB',
            'confs'       => $confs,
            'boardUrl'    => $sport === 'nfl' ? url('score-buzz').'?sport=nfl' : url('score-buzz'),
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
        foreach ([14369 => 'LAChargers', 21835 => 'Las Vegas'] as $tid => $nm) {
            $confMap[(string) $tid] = 'AFC West';
            $foeConf[$this->normKey($nm)] = 'AFC West';
        }

        return [$confMap, $foeConf, $confs];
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
