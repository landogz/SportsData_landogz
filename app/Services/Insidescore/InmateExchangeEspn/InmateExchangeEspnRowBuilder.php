<?php

namespace App\Services\Insidescore\InmateExchangeEspn;

use App\Models\Odds;
use Illuminate\Support\Collection;

/**
 * Inmate Exchange "Use ESPN data": builds odds-shaped rows (AWAY then HOME per game) straight from ESPN,
 * so the existing displayOddsDetails ATS / FScore / 1HSc logic and the league text layouts run unchanged.
 * The odds feed is not queried.
 *
 * ESPN has no rotation numbers: rot is kept only to order/pair games; rot_blank makes the text output leave it empty. Open / current lines come from ESPN core odds.
 */
class InmateExchangeEspnRowBuilder
{
    /** @var array{games: int, finals: int} */
    private static array $stats = ['games' => 0, 'finals' => 0];

    public function __construct(private InmateExchangeEspnClient $client) {}

    /** Counts since the last call (for the page info banner). @return array{games: int, finals: int} */
    public static function pullStats(): array
    {
        $s = self::$stats;
        self::$stats = ['games' => 0, 'finals' => 0];

        return $s;
    }

    /** @return Collection<int, Odds> */
    public function rows(int $leagueId, string $date): Collection
    {
        $cfg = config("inmate_exchange_espn.leagues.{$leagueId}");
        $rows = new Collection();
        if (! is_array($cfg)) {
            return $rows;
        }

        $rot = (int) $cfg['rot_start'];
        foreach ($this->client->events($leagueId, $date) as $e) {
            $eventId = (int) preg_replace('/\D/', '', $e['id']) ?: crc32($e['id']);
            $start = $e['start'];
            $line = $e['line'] ?? null;
            $final = $e['completed'] && $e['away_score'] !== null && $e['home_score'] !== null;

            $base = [
                'league_id' => $leagueId,
                'league_abbreviation' => (string) $cfg['abbr'],
                'event_id' => $eventId,
                'event_date' => null,
                // Day = requested slate; event_datetime_input has no AM/PM in the feed, time_input carries it.
                'event_datetime_input' => $date.' '.($start ? $start->format('H:i:s') : '00:00:00'),
                'time_input' => $start ? ltrim($start->format('g:i A'), '0').' EST' : '',
                'first_half_game' => '',
                'first_half_ov_un' => '',
                'total' => null,
                'team_id' => null,
            ];

            foreach (['away', 'home'] as $i => $side) {
                $isAway = $side === 'away';
                $name = in_array($leagueId, [2, 4], true) ? $e[$side.'_name'] : $e[$side.'_display'];
                $row = $base + [
                    'rot' => (string) ($rot + $i),
                    'rot_blank' => true,
                    'side' => strtoupper($side),
                    'team_name' => $name !== '' ? $name : $e[$side.'_display'],
                    'team_abbreviation' => $e[$side.'_abbr'],
                    'pitcher_full_name' => $e[$side.'_pitcher'],
                    'pitcher_name' => $e[$side.'_pitcher'],
                ];
                $row += $this->lineFields($line, $isAway);
                $model = (new Odds())->forceFill($row);
                if ($final) {
                    $this->fillFinal($model, $leagueId, $e, $eventId, $rot);
                }
                $rows->push($model);
            }

            $rot += 2;
            self::$stats['games']++;
            self::$stats['finals'] += $final ? 1 : 0;
        }

        return $rows;
    }

    /**
     * @param  array<string, mixed>|null  $line
     * @return array<string, string>
     */
    private function lineFields(?array $line, bool $isAway): array
    {
        $out = ['game' => '', 'game_price' => '', 'ov_un' => '', 'money_line' => '', 'open_game' => '', 'open_ov_un' => ''];
        if (! $line) {
            return $out;
        }

        $side = $line[$isAway ? 'away' : 'home'];
        $out['game'] = (string) ($side['game'] ?? '');
        $out['game_price'] = (string) ($side['price'] ?? '');
        $out['money_line'] = (string) ($side['ml'] ?? '');
        $out['open_game'] = (string) ($side['open_game'] ?? '');
        if ($line['total'] !== null) {
            $out['ov_un'] = ($isAway ? 'o' : 'u').$line['total'];
        }
        $openTotal = $line['open_total'] ?? $line['total'];
        if ($openTotal !== null) {
            $out['open_ov_un'] = ($isAway ? 'o' : 'u').$openTotal;
        }

        return $out;
    }

    /**
     * Same shape the `scores` join gives displayOddsDetails, so FScore / ATS / 1HSc come out of the existing code.
     *
     * @param  array<string, mixed>  $e
     */
    private function fillFinal(Odds $row, int $leagueId, array $e, int $eventId, int $rot): void
    {
        $awayScore = (int) $e['away_score'];
        $homeScore = (int) $e['home_score'];
        $game = (float) ($row->game ?? 0);
        $side = $row->side;

        $row->forceFill([
            'score_event_id' => $eventId,
            'score_period' => 'FINAL',
            'game_period' => 'FINAL',
            'score_period_id' => 0,
            'description' => 'FINAL',
            'away_rot' => (string) $rot,
            'home_rot' => (string) ($rot + 1),
            'away_score' => (string) $awayScore,
            'home_score' => (string) $homeScore,
            'period_summary' => json_encode($this->periodSummary($leagueId, $e)),
            // Mirrors the SQL CASE in OddsController::getCompleteOddsDetails (NHL puck-line ATS).
            'away_score_nhlats' => ($game < 0 && $side === 'AWAY') ? $awayScore - 1.5 : $awayScore,
            'home_score_nhlats' => ($game < 0 && $side === 'HOME') ? $homeScore - 1.5 : $homeScore,
        ]);
    }

    /**
     * Same shape as scores.period_summary: [{name, period_id, away_score, home_score}, ...].
     *
     * @param  array<string, mixed>  $event
     * @return list<array<string, string>>
     */
    private function periodSummary(int $leagueId, array $event): array
    {
        $cfg = config("inmate_exchange_espn.leagues.{$leagueId}");
        $kind = (string) ($cfg['periods'] ?? 'quarter');
        $firstId = (int) ($cfg['first_period_id'] ?? 1);
        $aw = $event['away_periods'];
        $hm = $event['home_periods'];
        $out = [];
        $entry = fn (string $name, int $i, int $a, int $h): array => [
            'name' => $name,
            'description' => 'END-',
            'time' => '',
            'period_id' => (string) ($firstId + $i),
            'away_score' => (string) $a,
            'home_score' => (string) $h,
        ];

        if ($kind === 'inning') {
            foreach ($aw as $i => $a) {
                $n = $this->ordinal($i + 1);
                $out[] = $entry('TOP '.$n, $i * 2, $a, 0);
                if (array_key_exists($i, $hm)) {
                    $out[] = $entry('BOT '.$n, $i * 2 + 1, 0, $hm[$i]);
                }
            }

            return $out;
        }

        $regulation = ['quarter' => 4, 'half' => 2, 'period' => 3][$kind] ?? 4;
        $label = ['quarter' => 'Q', 'half' => 'H', 'period' => 'P'][$kind] ?? 'Q';
        $count = max(count($aw), count($hm));
        // NHL: ESPN may append a shootout line — only keep through the first OT.
        if ($kind === 'period') {
            $count = min($count, $regulation + 1);
        }
        for ($i = 0; $i < $count; $i++) {
            if ($i < $regulation) {
                $name = $this->ordinal($i + 1).' '.$label;
            } else {
                $n = $i - $regulation + 1;
                $name = $n === 1 ? 'OT' : $n.'OT';
            }
            $out[] = $entry($name, $i, (int) ($aw[$i] ?? 0), (int) ($hm[$i] ?? 0));
        }

        return $out;
    }

    private function ordinal(int $n): string
    {
        $suffix = match (true) {
            $n % 100 >= 11 && $n % 100 <= 13 => 'th',
            $n % 10 === 1 => 'st',
            $n % 10 === 2 => 'nd',
            $n % 10 === 3 => 'rd',
            default => 'th',
        };

        return $n.$suffix;
    }

    private function num(float $v): string
    {
        return rtrim(rtrim(number_format($v, 2, '.', ''), '0'), '.');
    }
}
