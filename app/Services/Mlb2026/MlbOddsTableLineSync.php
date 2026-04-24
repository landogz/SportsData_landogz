<?php

namespace App\Services\Mlb2026;

use App\Models\MlbGame;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Pushes moneylines from the internal `odds` + `teams` tables (SportsData) into
 * `mlb_games`, keyed by event date and home/away team abbreviations.
 *
 * The `odds` feed can label `money_line` as run line; we prefer to_win and
 * sensible fallbacks. Map CHC/SD/SF/… via the same ABBR_MAP as the DonBest path.
 */
class MlbOddsTableLineSync
{
    private const ABBR_MAP = [
        'CHC' => 'CUB',
        'CHW' => 'CWS',
        'KC'  => 'KAN',
        'SD'  => 'SDG',
        'SF'  => 'SFO',
        'TB'  => 'TAM',
        'WSH' => 'WAS',
        'AZ'  => 'ARI',
        'ATH' => 'OAK',
    ];

    public function sync(): int
    {
        $leagueId = (int) config('services.mlb.internal_odds.league_id', 5);
        $sportId  = (int) config('services.mlb.internal_odds.sport_id', 3);
        $oddsType = (string) config('services.mlb.internal_odds.type', 'current');

        $rows = DB::table('odds as o')
            ->join('teams as t', function ($join) {
                $join->on('o.team_id', '=', 't.team_id');
            })
            ->where('o.league_id', $leagueId)
            ->where('o.sport_id', $sportId)
            ->where('t.league_id', $leagueId)
            ->where('t.sport_id', $sportId)
            ->where('o.type', $oddsType)
            ->whereIn('o.side', ['HOME', 'AWAY'])
            ->orderByDesc('o.id')
            ->select([
                'o.id',
                'o.event_id',
                'o.side',
                'o.event_datetime_input',
                'o.to_win',
                'o.money_line',
                'o.money_line_head',
                'o.first_half_money_line',
                'o.team_id',
                't.team_abbreviation',
            ])
            ->get();

        if ($rows->isEmpty()) {
            return 0;
        }

        $byEventSide = [];
        foreach ($rows as $r) {
            $k = (string) $r->event_id . '|' . (string) $r->side;
            if (! isset($byEventSide[$k])) {
                $byEventSide[$k] = $r;
            }
        }

        $byEvent = [];
        foreach ($byEventSide as $r) {
            $eid = (int) $r->event_id;
            if (! isset($byEvent[$eid])) {
                $byEvent[$eid] = ['HOME' => null, 'AWAY' => null];
            }
            $side = strtoupper((string) $r->side);
            if ($side === 'HOME' || $side === 'AWAY') {
                $byEvent[$eid][$side] = $r;
            }
        }

        $updated = 0;
        foreach ($byEvent as $eid => $sides) {
            $home = $sides['HOME'] ?? null;
            $away = $sides['AWAY'] ?? null;
            if (! $home || ! $away) {
                continue;
            }

            $homeAbbr = $this->normalizeMlbAbbr($home->team_abbreviation);
            $awayAbbr = $this->normalizeMlbAbbr($away->team_abbreviation);
            if (! $homeAbbr || ! $awayAbbr) {
                continue;
            }

            $date = $this->eventDateString($home->event_datetime_input ?: $away->event_datetime_input);
            if (! $date) {
                continue;
            }

            $mlByAbbr = [
                $homeAbbr => $this->pickMoneylineInt($home),
                $awayAbbr => $this->pickMoneylineInt($away),
            ];
            if ($mlByAbbr[$homeAbbr] === null && $mlByAbbr[$awayAbbr] === null) {
                continue;
            }

            if ($g = $this->findMlbGame($date, $homeAbbr, $awayAbbr)) {
                $mh = $mlByAbbr[$g->home_team_id] ?? null;
                $ma = $mlByAbbr[$g->away_team_id] ?? null;
                $g->update(array_filter(
                    [
                        'moneyline_home' => $mh,
                        'moneyline_away' => $ma,
                    ],
                    static fn ($v) => $v !== null
                ));
                $updated++;
            }
        }

        if ($updated > 0) {
            try {
                Log::info("[MlbOddsTableLineSync] updated {$updated} mlb_games from odds");
            } catch (\Throwable $e) {
            }
        }

        return $updated;
    }

    private function findMlbGame(string $date, string $homeAbbr, string $awayAbbr): ?MlbGame
    {
        if ($g = MlbGame::query()
            ->whereDate('game_date', $date)
            ->where('home_team_id', $homeAbbr)
            ->where('away_team_id', $awayAbbr)
            ->orderBy('game_time')
            ->first()
        ) {
            return $g;
        }

        return MlbGame::query()
            ->whereDate('game_date', $date)
            ->where('home_team_id', $awayAbbr)
            ->where('away_team_id', $homeAbbr)
            ->orderBy('game_time')
            ->first();
    }

    private function eventDateString(?string $raw): ?string
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }
        try {
            return Carbon::parse($raw)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function normalizeMlbAbbr(?string $abbr): ?string
    {
        if ($abbr === null) {
            return null;
        }
        $abbr = strtoupper(preg_replace('/\s+/', '', $abbr)) ?: '';
        if ($abbr === '' || $abbr === 'Z') {
            return null;
        }
        if (array_key_exists($abbr, self::ABBR_MAP)) {
            $abbr = self::ABBR_MAP[$abbr];
        }

        return $abbr;
    }

    private function pickMoneylineInt(object $o): ?int
    {
        if ($v = $this->parseAmericanOddsString($o->to_win ?? null)) {
            return $v;
        }
        $head = strtolower((string) ($o->money_line_head ?? ''));
        if (! empty($o->money_line) && $head === '') {
            if ($m = $this->parseAmericanOddsString($o->money_line)) {
                return $m;
            }
        }
        if (! empty($o->money_line) && ! str_contains($head, 'run')) {
            if ($m = $this->parseAmericanOddsString($o->money_line)) {
                return $m;
            }
        }
        if ($m = $this->parseAmericanOddsString($o->first_half_money_line ?? null)) {
            return $m;
        }
        if ($m = $this->parseAmericanOddsString($o->money_line ?? null)) {
            return $m;
        }

        return null;
    }

    private function parseAmericanOddsString(?string $s): ?int
    {
        if ($s === null) {
            return null;
        }
        $s = trim((string) $s);
        if ($s === '' || strcasecmp($s, 'N/A') === 0) {
            return null;
        }
        if (! is_numeric($s)) {
            $s = preg_replace('/^\+/', '', $s);
        }
        if (! is_numeric($s)) {
            return null;
        }
        $n = (int) round((float) $s);
        if ($n < -2000 || $n > 2000) {
            return null;
        }

        return $n;
    }
}
