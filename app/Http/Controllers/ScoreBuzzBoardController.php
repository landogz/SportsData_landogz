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

            $games[] = [
                'date'     => $date,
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

        return view('pages.scorebuzz-board', [
            'games'      => $games,
            'latestDate' => $rows->first()?->game_date?->toDateString(),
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
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;
        return trim($s);
    }
}
