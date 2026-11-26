<?php

namespace App\Services\ScoreBuzz;

use Illuminate\Support\Facades\DB;

/**
 * Standard wagering metrics for a slate of graded Score Buzz games.
 *
 * score_buzz_series stores one row per TEAM, so a game normally appears twice
 * (once from each side). Every slate metric here is per GAME, so the slate is
 * de-duped to one row per matchup; whichever side survives is read from that
 * team's perspective and converted to the favourite's (or the home team's),
 * which is how Marc reads a slate.
 *
 * Conventions in the table:
 *   line      the row team's spread. Negative = that team is the favourite.
 *   ats/su    graded from the row team's perspective (W / L / T; X suffix seen).
 *   ou_ats    O / U / T — a property of the game, not of either side.
 *
 * Pushes are never counted as wins or losses: they are reported separately and
 * excluded from every percentage, so a 40-game slate can read 19-20-1.
 */
class SlateMetrics
{
    /** Default look-back, in games, for the homepage pulse. */
    public const DEFAULT_SLATE = 40;

    /** Where the season starts, for the YTD figures beside the slate. */
    public const SEASON_START = '2026-08-01';

    /**
     * A one-score game in Marc's terms: a touchdown and a two-point try still
     * ties it, so eight points is the ceiling.
     *
     * Football only. On a basketball board eight points is a comfortable
     * margin, not a close game, and counting it that way would have reported
     * most of an NBA slate as "one score". A possession there is three, so
     * that is the ceiling for league 3.
     *
     * Three is a reading of Marc's own term rather than a number he has given
     * us for basketball - if he wants the NBA tile at five, this constant and
     * the tile's wording are the only two places to change.
     */
    public const ONE_SCORE = 8;

    /** Margin that still counts as one score, by league. */
    private const ONE_SCORE_BY_LEAGUE = [
        1 => 8,   // NFL
        2 => 8,   // CFB
        3 => 3,   // NBA - one possession
    ];

    /** The one-score ceiling for a league, defaulting to the football one. */
    public static function oneScoreFor(int $league): int
    {
        return self::ONE_SCORE_BY_LEAGUE[$league] ?? self::ONE_SCORE;
    }

    /**
     * score_buzz_series carries no home/away flag, but upcoming_events marks a
     * team's own row with "@" when the game is AT their place — so the prefix
     * means home, not away. Checked against the scores table: of 146 rows with
     * a box score, every "@" row's points match home_score and every plain row
     * matches away_score, with no counterexample. Its dates drift from the
     * series feed by a day or two, so match on the nearest date in this window.
     */
    private const SITE_DATE_SLACK = 2;

    /**
     * A streak is only "active" if the team has played recently; otherwise a
     * team that stopped playing would hold the record forever.
     */
    private const STREAK_STALE_DAYS = 45;

    /**
     * @return array<string,mixed>
     */
    public function forLeague(int $league, int $games = self::DEFAULT_SLATE): array
    {
        $slate = $this->slate($league, $games);

        return $this->fromRows($slate, $league) + ['streak' => $this->longestStreak($league)];
    }

    /**
     * The same metric set over the whole season, to sit beside the slate.
     *
     * No streak: the longest run of the season is not a comparison against
     * this week, it is the same number read twice.
     *
     * @return array<string,mixed>
     */
    public function forSeason(int $league, string $since = self::SEASON_START): array
    {
        return $this->fromRows($this->slate($league, PHP_INT_MAX, $since), $league);
    }

    /**
     * The most recent graded games for a league, one row per matchup, each
     * carrying a display name for its team and which side was at home.
     *
     * @return array<int,object>
     */
    public function slate(int $league, int $games = self::DEFAULT_SLATE, ?string $since = null): array
    {
        if (! DB::getSchemaBuilder()->hasTable('score_buzz_series')) {
            return [];
        }

        $names = DB::table('teams')->where('league_id', $league)->pluck('team_name', 'team_id');

        $rows = DB::table('score_buzz_series')
            ->where('league', $league)
            ->where('played', true)
            ->whereNotNull('game_date')
            ->orderByDesc('game_date')
            ->orderBy('row_order')
            // A season read takes everything from its start; a slate read
            // takes the last N games, with headroom because most games are
            // in this table twice, once per side.
            ->when($since !== null, fn ($q) => $q->where('game_date', '>=', $since))
            ->when($since === null, fn ($q) => $q->limit(max($games, 1) * 4))
            ->get();

        $seen = [];
        $slate = [];

        foreach ($rows as $r) {
            $r->team_label = $names[$r->team_id] ?? ('Team ' . $r->team_id);

            $pair = [self::normKey($r->team_label), self::normKey($r->foe_name)];
            sort($pair);
            $key = substr((string) $r->game_date, 0, 10) . '|' . implode('~', $pair);

            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $slate[] = $r;

            if (count($slate) >= $games) {
                break;
            }
        }

        $this->attachSite($slate, $league);

        return $slate;
    }

    /**
     * Mark each slate row home (true), away (false) or unknown (null) by
     * finding the same team's fixture in upcoming_events.
     *
     * @param  array<int,object>  $slate
     */
    private function attachSite(array $slate, int $league): void
    {
        foreach ($slate as $r) {
            $r->is_home = null;
        }

        if ($slate === [] || ! DB::getSchemaBuilder()->hasTable('upcoming_events')) {
            return;
        }

        $dates = array_map(static fn ($r) => substr((string) $r->game_date, 0, 10), $slate);

        $fixtures = DB::table('upcoming_events')
            ->where('league', $league)
            ->whereIn('team_id', array_unique(array_map(static fn ($r) => (int) $r->team_id, $slate)))
            ->whereBetween('game_date', [
                date('Y-m-d 00:00:00', strtotime(min($dates) . ' -' . self::SITE_DATE_SLACK . ' days')),
                date('Y-m-d 23:59:59', strtotime(max($dates) . ' +' . self::SITE_DATE_SLACK . ' days')),
            ])
            ->get(['team_id', 'game_date', 'team_name']);

        $byTeam = [];
        foreach ($fixtures as $f) {
            $byTeam[(int) $f->team_id][] = $f;
        }

        foreach ($slate as $r) {
            $want = strtotime(substr((string) $r->game_date, 0, 10));
            $best = null;
            $bestGap = null;

            foreach ($byTeam[(int) $r->team_id] ?? [] as $f) {
                $gap = abs(strtotime(substr((string) $f->game_date, 0, 10)) - $want);
                if ($gap <= self::SITE_DATE_SLACK * 86400 && ($bestGap === null || $gap < $bestGap)) {
                    $best = $f;
                    $bestGap = $gap;
                }
            }

            if ($best !== null) {
                $r->is_home = str_starts_with(trim((string) $best->team_name), '@');
            }
        }
    }

    /**
     * @param  iterable<object>  $slate  de-duped score_buzz_series rows
     * @return array<string,mixed>
     */
    public function fromRows(iterable $slate, int $league = 2): array
    {
        $atsW = $atsL = $atsP = 0;
        $suW = $suL = 0;
        $over = $under = $ouP = 0;
        $homeW = $homeL = $homeP = $homeKnown = 0;
        $oneScore = 0;
        $decided = 0;
        $oneScoreMax = self::oneScoreFor($league);

        $points = $posted = $ouGames = 0.0;
        $margins = $numbers = 0.0;
        $spreadGames = 0;
        $games = 0;

        $high = $low = null;

        foreach ($slate as $r) {
            $games++;

            $line = $r->line === null ? null : (float) $r->line;
            // A pick'em has no favourite, so it cannot say anything about how
            // favourites did. It still counts as a graded game.
            $hasFav = $line !== null && abs($line) > 0.0;
            $teamIsFav = $hasFav && $line < 0;

            $ats = strtoupper(substr((string) $r->ats, 0, 1));
            $su = strtoupper(substr((string) $r->su, 0, 1));
            $ou = strtoupper(substr((string) $r->ou_ats, 0, 1));

            // --- Favourites against the spread ---
            if ($hasFav && ($ats === 'W' || $ats === 'L')) {
                // The row is graded for its own team. The favourite covered
                // when the row team is the favourite and won ATS, or is the
                // dog and lost ATS.
                $teamIsFav === ($ats === 'W') ? $atsW++ : $atsL++;
            } elseif ($ats === 'T') {
                $atsP++;
            }

            // --- Favourites straight up (the upset count is its mirror) ---
            if ($hasFav && ($su === 'W' || $su === 'L')) {
                $teamIsFav === ($su === 'W') ? $suW++ : $suL++;
            }

            // --- Home teams against the spread ---
            $isHome = $r->is_home ?? null;
            if ($isHome !== null) {
                $homeKnown++;
                if ($ats === 'W' || $ats === 'L') {
                    $isHome === ($ats === 'W') ? $homeW++ : $homeL++;
                } elseif ($ats === 'T') {
                    $homeP++;
                }
            }

            // --- Over / under ---
            if ($ou === 'O') {
                $over++;
            } elseif ($ou === 'U') {
                $under++;
            } elseif ($ou === 'T') {
                $ouP++;
            }

            $teamScore = (int) $r->team_score;
            $foeScore = (int) $r->foe_score;
            $combined = $teamScore + $foeScore;

            // --- Highest and lowest scoring games on the slate ---
            $game = [
                'points' => $combined,
                'date' => substr((string) $r->game_date, 0, 10),
                // Whichever side survived the de-dupe is arbitrary, so read
                // the score out winner-first the way a result is spoken.
                'label' => $foeScore > $teamScore
                    ? sprintf(
                        '%s %d-%d %s',
                        self::titleFoe((string) $r->foe_name),
                        $foeScore,
                        $teamScore,
                        $r->team_label ?? ('Team ' . $r->team_id)
                    )
                    : sprintf(
                        '%s %d-%d %s',
                        $r->team_label ?? ('Team ' . $r->team_id),
                        $teamScore,
                        $foeScore,
                        self::titleFoe((string) $r->foe_name)
                    ),
            ];
            if ($high === null || $combined > $high['points']) {
                $high = $game;
            }
            if ($low === null || $combined < $low['points']) {
                $low = $game;
            }

            // --- One-score games: how often the slate stayed in reach ---
            $margin = abs($teamScore - $foeScore);
            if ($margin > 0) {
                $decided++;
                if ($margin <= $oneScoreMax) {
                    $oneScore++;
                }
            }

            // --- Scoring against the posted total ---
            if ($r->ou_line !== null && (float) $r->ou_line > 0.0) {
                $points += $combined;
                $posted += (float) $r->ou_line;
                $ouGames++;
            }

            // --- Cover margin: how much the favourite beat its number by ---
            if ($hasFav) {
                $favMargin = $teamIsFav ? $teamScore - $foeScore : $foeScore - $teamScore;
                $margins += $favMargin;
                $numbers += abs($line);
                $spreadGames++;
            }
        }

        $avgPoints = $ouGames > 0 ? $points / $ouGames : 0.0;
        $avgTotal = $ouGames > 0 ? $posted / $ouGames : 0.0;
        $avgMargin = $spreadGames > 0 ? $margins / $spreadGames : 0.0;
        $avgLine = $spreadGames > 0 ? $numbers / $spreadGames : 0.0;

        return [
            'games' => $games,
            'ats' => [
                'w' => $atsW, 'l' => $atsL, 'p' => $atsP,
                'pct' => self::pct($atsW, $atsL),
                'record' => self::record($atsW, $atsL, $atsP),
            ],
            'su' => [
                'w' => $suW, 'l' => $suL,
                'pct' => self::pct($suW, $suL),
                'record' => self::record($suW, $suL, 0),
                'upsets' => $suL, // a favourite loss IS the dog's outright win
            ],
            'home' => [
                'w' => $homeW, 'l' => $homeL, 'p' => $homeP,
                'pct' => self::pct($homeW, $homeL),
                'record' => self::record($homeW, $homeL, $homeP),
                'known' => $homeKnown, // games we could place; the rest are neutral/unmatched
            ],
            'ou' => [
                'o' => $over, 'u' => $under, 'p' => $ouP,
                'pct' => self::pct($over, $under),
                'record' => self::record($over, $under, $ouP),
            ],
            'oneScore' => [
                // The view says "decided by N or less", so the ceiling travels
                // with the count instead of being written into the template -
                // it is 8 for football and 3 for basketball.
                'within' => $oneScoreMax,
                'n' => $oneScore,
                'of' => $decided,
                'pct' => $decided > 0 ? (int) round($oneScore / $decided * 100) : 0,
            ],
            'high' => $high,
            'low' => $low,
            'scoring' => [
                'avgPoints' => round($avgPoints, 1),
                'avgTotal' => round($avgTotal, 1),
                'edge' => round($avgPoints - $avgTotal, 1), // + = slate out-scoring the number
                'games' => $ouGames,
            ],
            'spread' => [
                'avgLine' => round($avgLine, 1),
                'avgMargin' => round($avgMargin, 1),
                'edge' => round($avgMargin - $avgLine, 1), // + = favourites beating the number
                'games' => $spreadGames,
            ],
        ];
    }

    /**
     * The longest run of straight-up wins still alive, league-wide.
     *
     * This reads the whole game log, not the slate: a streak is a team's story
     * over months, and it carries across seasons — a team that closed last year
     * on five and has won two this year is on seven.
     *
     * @return array{team:string,n:int,since:?string}|null
     */
    public function longestStreak(int $league): ?array
    {
        if (! DB::getSchemaBuilder()->hasTable('score_buzz_series')) {
            return null;
        }

        $rows = DB::table('score_buzz_series')
            ->where('league', $league)
            ->where('played', true)
            ->whereNotNull('game_date')
            ->whereIn('su', ['W', 'L'])
            ->orderBy('team_id')
            ->orderByDesc('game_date')
            ->get(['team_id', 'game_date', 'su']);

        if ($rows->isEmpty()) {
            return null;
        }

        $newest = 0;
        foreach ($rows as $r) {
            $newest = max($newest, strtotime((string) $r->game_date));
        }
        $cutoff = $newest - self::STREAK_STALE_DAYS * 86400;

        $best = null;
        foreach ($rows->groupBy('team_id') as $teamId => $log) {
            $latest = strtotime((string) $log->first()->game_date);
            if ($latest < $cutoff) {
                continue; // idle team — whatever it last did is not "running"
            }

            $n = 0;
            $since = null;
            foreach ($log as $g) { // already newest-first
                if (strtoupper(substr((string) $g->su, 0, 1)) !== 'W') {
                    break;
                }
                $n++;
                $since = substr((string) $g->game_date, 0, 10);
            }

            if ($n > 0 && ($best === null || $n > $best['n'])) {
                $best = ['team_id' => (int) $teamId, 'n' => $n, 'since' => $since];
            }
        }

        if ($best === null) {
            return null;
        }

        $name = DB::table('teams')->where('team_id', $best['team_id'])->value('team_name');

        return [
            'team' => $name ?: ('Team ' . $best['team_id']),
            'n' => $best['n'],
            'since' => $best['since'],
        ];
    }

    /** Win percentage with pushes already excluded, as a whole number. */
    public static function pct(int $w, int $l): int
    {
        $n = $w + $l;

        return $n > 0 ? (int) round($w / $n * 100) : 0;
    }

    public static function record(int $w, int $l, int $p): string
    {
        return $p > 0 ? "{$w}-{$l}-{$p}" : "{$w}-{$l}";
    }

    /** Feed foe names are shouted ("GEORGIA SOUTHERN"); short ones are acronyms. */
    public static function titleFoe(string $name): string
    {
        $t = trim($name);

        return strlen($t) <= 4 ? $t : ucwords(strtolower($t));
    }

    /**
     * Our teams table suffixes some names ("Pittsburgh U"); the feed's foe
     * names do not. Normalise both ends so a matchup de-dupes to one row.
     */
    public static function normKey(?string $s): string
    {
        $s = strtolower(trim((string) $s));
        $s = (string) @iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $s);
        $s = str_replace("'", '', $s);
        $s = str_replace('&', ' and ', $s);
        $s = preg_replace('/[^a-z0-9]+/', ' ', $s) ?? $s;
        $s = trim($s);
        $s = preg_replace('/\bst\b/', 'state', $s) ?? $s;
        $s = preg_replace('/\b(u|university)\b/', '', $s) ?? $s;
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;

        return trim($s);
    }
}
