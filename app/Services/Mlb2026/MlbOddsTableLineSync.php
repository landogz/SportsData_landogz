<?php

namespace App\Services\Mlb2026;

use App\Models\MlbGame;
use App\Models\MlbQualifier;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Pushes moneylines from the internal `odds` + `teams` tables (SportsData) into
 * `mlb_games`, keyed by event date and home/away team abbreviations.
 *
 * Uses the same sportsbook (158) and MLB field rules as Inmate Exchange / odds board.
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
        $rows = $this->fetchOddsRows();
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
        foreach ($byEvent as $sides) {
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

            $date = $this->resolveEventDate($home, $away);
            if (! $date) {
                continue;
            }

            $mlByAbbr = [
                $homeAbbr => $this->pickMlbMoneylineInt($home),
                $awayAbbr => $this->pickMlbMoneylineInt($away),
            ];
            if ($mlByAbbr[$homeAbbr] === null && $mlByAbbr[$awayAbbr] === null) {
                continue;
            }

            if ($g = $this->findMlbGameForOddsEvent($date, $homeAbbr, $awayAbbr)) {
                $mh = $mlByAbbr[$g->home_team_id] ?? null;
                $ma = $mlByAbbr[$g->away_team_id] ?? null;
                $g->update(array_filter(
                    [
                        'moneyline_home' => $mh,
                        'moneyline_away' => $ma,
                    ],
                    static fn ($v) => $v !== null
                ));
                $g->refresh();
                $this->pushQualifierMoneylines($g);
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

    /**
     * @return \Illuminate\Support\Collection<int, object>
     */
    private function fetchOddsRows()
    {
        $leagueId = (int) config('services.mlb.internal_odds.league_id', 5);
        $sportId  = (int) config('services.mlb.internal_odds.sport_id', 3);
        $bookId   = config('services.mlb.internal_odds.sportsbook_id');
        $oddsType = config('services.mlb.internal_odds.type');

        $query = DB::table('odds as o')
            ->join('teams as t', function ($join) {
                $join->on('o.team_id', '=', 't.team_id');
            })
            ->where('o.league_id', $leagueId)
            ->where('o.sport_id', $sportId)
            ->where('t.league_id', $leagueId)
            ->where('t.sport_id', $sportId)
            ->whereIn('o.side', ['HOME', 'AWAY']);

        if ($bookId !== null && $bookId !== '') {
            $query->where('o.sportsbook', (int) $bookId);
        }
        if ($oddsType !== null && $oddsType !== '') {
            $query->where('o.type', (string) $oddsType);
        }

        return $query
            ->orderByDesc('o.id')
            ->select([
                'o.id',
                'o.event_id',
                'o.side',
                'o.event_date',
                'o.event_datetime_input',
                'o.to_win',
                'o.money_line',
                'o.money_line_head',
                'o.first_half_money_line',
                'o.game',
                'o.team_id',
                't.team_abbreviation',
            ])
            ->get();
    }

    /**
     * MLB moneyline — mirrors /odds details + Inmate Exchange "Current" for ML rows.
     * Home rows often carry the total in `game` (7.5, 8); ML is in to_win / first_half_money_line.
     */
    public function pickMlbMoneylineInt(object $o): ?int
    {
        if ($v = $this->parseAmericanOddsString($o->to_win ?? null)) {
            return $v;
        }

        if ($this->isMlbTotalRow($o)) {
            return $this->parseAmericanOddsString($o->first_half_money_line ?? null);
        }

        if ($v = $this->parseAmericanOddsString($o->first_half_money_line ?? null)) {
            return $v;
        }

        if ($this->looksLikeMoneylineField($o->game ?? null)) {
            if ($v = $this->parseAmericanOddsString($o->game ?? null)) {
                return $v;
            }
        }

        $head = strtolower((string) ($o->money_line_head ?? ''));
        if (! str_contains($head, 'run') && ! empty($o->money_line)) {
            if ($this->looksLikeMoneylineField($o->money_line)) {
                if ($m = $this->parseAmericanOddsString($o->money_line)) {
                    return $m;
                }
            }
        }

        return null;
    }

    /** @deprecated Use pickMlbMoneylineInt */
    private function pickMoneylineInt(object $o): ?int
    {
        return $this->pickMlbMoneylineInt($o);
    }

    public function isMlbTotalRow(object $o): bool
    {
        return $this->looksLikeTotalField($o->game ?? null);
    }

    public function looksLikeTotalField(mixed $game): bool
    {
        if ($game === null || ! is_numeric($game)) {
            return false;
        }
        $n = abs((float) $game);

        return $n >= 3 && $n <= 30;
    }

    public function looksLikeMoneylineField(mixed $value): bool
    {
        if ($value === null || ! is_numeric($value)) {
            return false;
        }
        $n = abs((float) $value);

        return $n >= 50;
    }

    /**
     * Match mlb_games by team pair. Prefer the odds event calendar day, then ±1 day.
     * Do not pick the latest future game in the window (that wrote lines to the wrong row).
     *
     * @return list<int>
     */
    public function gameDateOffsetDays(): array
    {
        return [0, 1, -1, 2];
    }

    private function findMlbGameForOddsEvent(string $date, string $homeAbbr, string $awayAbbr): ?MlbGame
    {
        $base = Carbon::parse($date, 'America/New_York')->startOfDay();
        foreach ($this->gameDateOffsetDays() as $offsetDays) {
            $try = $base->copy()->addDays($offsetDays)->format('Y-m-d');
            if ($g = $this->findMlbGameOnDate($try, $homeAbbr, $awayAbbr)) {
                return $g;
            }
        }

        return null;
    }

    private function findMlbGameOnDate(string $date, string $homeAbbr, string $awayAbbr): ?MlbGame
    {
        if ($g = MlbGame::query()
            ->whereDate('game_date', $date)
            ->where('home_team_id', $homeAbbr)
            ->where('away_team_id', $awayAbbr)
            ->orderByDesc('game_time')
            ->first()
        ) {
            return $g;
        }

        return MlbGame::query()
            ->whereDate('game_date', $date)
            ->where('home_team_id', $awayAbbr)
            ->where('away_team_id', $homeAbbr)
            ->orderByDesc('game_time')
            ->first();
    }

    /**
     * Copy synced mlb_games moneylines onto qualifier rows for the board Line column.
     */
    public function pushQualifierMoneylines(MlbGame $game): void
    {
        $game->refresh();
        MlbQualifier::query()
            ->where('game_id', $game->id)
            ->get()
            ->each(function (MlbQualifier $q) use ($game) {
                $ml = $q->site === 'home'
                    ? $game->moneyline_home
                    : $game->moneyline_away;
                if ($ml === null) {
                    return;
                }
                $ml = (int) $ml;
                if ((int) ($q->moneyline ?? 0) !== $ml) {
                    $q->forceFill(['moneyline' => $ml])->save();
                }
            });
    }

    /**
     * @param  object  $home
     * @param  object  $away
     */
    private function resolveEventDate(object $home, object $away): ?string
    {
        foreach ([$home->event_date ?? null, $away->event_date ?? null] as $label) {
            $fromLabel = $this->eventDateFromLabel($label);
            if ($fromLabel) {
                return $fromLabel;
            }
        }

        return $this->eventDateString($home->event_datetime_input ?? $away->event_datetime_input ?? null);
    }

    private function eventDateFromLabel(?string $eventDate): ?string
    {
        if ($eventDate === null || trim($eventDate) === '') {
            return null;
        }
        $s = trim($eventDate);
        if (preg_match('/([A-Za-z]+)\s+(\d{1,2})(?:st|nd|rd|th)?,?\s*(\d{4})/i', $s, $m)) {
            try {
                return Carbon::parse($m[1] . ' ' . $m[2] . ' ' . $m[3], 'America/New_York')->format('Y-m-d');
            } catch (\Throwable $e) {
                // fall through
            }
        }
        try {
            return Carbon::parse($s, 'America/New_York')->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function eventDateString(?string $raw): ?string
    {
        if ($raw === null || trim($raw) === '') {
            return null;
        }
        try {
            return Carbon::parse($raw, 'America/New_York')->format('Y-m-d');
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

    public function parseAmericanOddsString(?string $s): ?int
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
