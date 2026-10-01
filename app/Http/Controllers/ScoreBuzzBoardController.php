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

    public function index()
    {
        $league   = 2;
        $confMap  = $this->json('conference_map.json');   // ourTeamId => conf
        $foeConf  = $this->json('foe_conf_map.json');     // normalized name => conf
        $names    = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');

        $rows = ScoreBuzzSeries::where('league', $league)
            ->where('played', true)
            ->whereDate('game_date', '>=', self::SEASON_START)
            ->orderBy('game_date', 'desc')
            ->get();

        $cal = app(\App\Services\Twominutes4d\Twominutes4dWeekCalendar::class);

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

            $weekIdx = $cal->weekIndex('cfb', $date);   // 0-based, null if unknown

            $games[] = [
                'date'     => $date,
                'week'     => $weekIdx === null ? null : $weekIdx + 1,   // Marc: Week 1 = first week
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
            ];
        }

        // Week tabs (newest first). The most recent week with games is "This
        // Week"; the rest show their CFB week number.
        $weeks = collect($games)->pluck('week')->filter()->unique()->sortDesc()->values()->all();
        $currentWeek = $weeks[0] ?? null;

        // Per-team Score Buzz board (Results / By foe / 2026 Slate) — same
        // component as the team cards, team chosen via ?team.
        $helmets = app(\App\Services\CfbHelmet\CfbHelmetService::class);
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
                $t->logo = $helmets->pathForOddsTeam((int) $t->team_id, $t->team_name, null) ?: 'img/football.png';

                return $t;
            });

        $teamId = (int) request('team', 56);
        if (! $sbTeams->firstWhere('team_id', $teamId)) {
            $teamId = (int) ($sbTeams->first()->team_id ?? 0);
        }
        $sbTeamName  = $names[$teamId] ?? ('Team '.$teamId);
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
            ])->values()->all();

        return view('pages.scorebuzz-board', [
            'games'       => $games,
            'weeks'       => $weeks,
            'currentWeek' => $currentWeek,
            'latestDate'  => $rows->first()?->game_date?->toDateString(),
            'sbTeams'     => $sbTeams,
            'sbTeamId'    => $teamId,
            'sbTeamName'  => $sbTeamName,
            'sbTeamBoard' => $sbTeamBoard,
        ]);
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
