<?php

namespace App\Services\ScoreBuzz;

use Illuminate\Support\Facades\DB;

/**
 * Standard wagering metrics for a slate of graded Score Buzz games.
 *
 * score_buzz_series stores one row per TEAM, so a game normally appears twice
 * (once from each side). Every metric here is per GAME, so the slate is
 * de-duped to one row per matchup first; whichever side survives is read from
 * that team's perspective and converted to the favourite's perspective, which
 * is how Marc reads a slate.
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

    /**
     * @return array<string,mixed>
     */
    public function forLeague(int $league, int $games = self::DEFAULT_SLATE): array
    {
        return $this->fromRows($this->slate($league, $games));
    }

    /**
     * The most recent graded games for a league, one row per matchup.
     *
     * @return array<int,object>
     */
    public function slate(int $league, int $games = self::DEFAULT_SLATE): array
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
            ->limit(max($games, 1) * 4) // headroom: most games are in here twice
            ->get();

        $seen = [];
        $slate = [];

        foreach ($rows as $r) {
            $pair = [
                self::normKey($names[$r->team_id] ?? ('team ' . $r->team_id)),
                self::normKey($r->foe_name),
            ];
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

        return $slate;
    }

    /**
     * @param  iterable<object>  $slate  de-duped score_buzz_series rows
     * @return array<string,mixed>
     */
    public function fromRows(iterable $slate): array
    {
        $atsW = $atsL = $atsP = 0;
        $suW = $suL = 0;
        $over = $under = $ouP = 0;

        $points = $posted = $ouGames = 0.0;
        $margins = $numbers = 0.0;
        $spreadGames = 0;
        $games = 0;

        foreach ($slate as $r) {
            $games++;

            $line = $r->line === null ? null : (float) $r->line;
            // A pick'em has no favourite, so it cannot say anything about how
            // favourites did. It still counts as a graded game.
            $hasFav = $line !== null && abs($line) > 0.0;
            $teamIsFav = $hasFav && $line < 0;

            // --- Favourites against the spread ---
            $ats = strtoupper(substr((string) $r->ats, 0, 1));
            if ($hasFav && ($ats === 'W' || $ats === 'L')) {
                // The row is graded for its own team. The favourite covered
                // when the row team is the favourite and won ATS, or is the
                // dog and lost ATS.
                $teamIsFav === ($ats === 'W') ? $atsW++ : $atsL++;
            } elseif ($ats === 'T') {
                $atsP++;
            }

            // --- Favourites straight up (the upset count is its mirror) ---
            $su = strtoupper(substr((string) $r->su, 0, 1));
            if ($hasFav && ($su === 'W' || $su === 'L')) {
                $teamIsFav === ($su === 'W') ? $suW++ : $suL++;
            }

            // --- Over / under ---
            $ou = strtoupper(substr((string) $r->ou_ats, 0, 1));
            if ($ou === 'O') {
                $over++;
            } elseif ($ou === 'U') {
                $under++;
            } elseif ($ou === 'T') {
                $ouP++;
            }

            // --- Scoring against the posted total ---
            $combined = (int) $r->team_score + (int) $r->foe_score;
            if ($r->ou_line !== null && (float) $r->ou_line > 0.0) {
                $points += $combined;
                $posted += (float) $r->ou_line;
                $ouGames++;
            }

            // --- Cover margin: how much the favourite beat its number by ---
            if ($hasFav) {
                $favMargin = $teamIsFav
                    ? (int) $r->team_score - (int) $r->foe_score
                    : (int) $r->foe_score - (int) $r->team_score;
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
            'ou' => [
                'o' => $over, 'u' => $under, 'p' => $ouP,
                'pct' => self::pct($over, $under),
                'record' => self::record($over, $under, $ouP),
            ],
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
