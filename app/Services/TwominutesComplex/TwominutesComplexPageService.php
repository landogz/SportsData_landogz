<?php

namespace App\Services\TwominutesComplex;

use App\Repositories\Twominutes4d\Twominutes4dRepository;
use Carbon\Carbon;

/**
 * Public 2 Mins Complex — customer-facing premium grades from twominutes_4d_records only.
 * Scoreboard windows (Yday / 7D / 30D / Season) are graded signal tallies from 4D imports.
 * Deep / quantum analysis stays in admin.
 */
class TwominutesComplexPageService
{
    public function __construct(
        private Twominutes4dRepository $repository
    ) {}

    public function build(?string $sport = 'nba'): array
    {
        $cfg = config('twominutes_complex', []);
        $sport = $this->normalizeSport($sport);
        $counts = $this->repository->countsBySport();
        $gameDate = $sport === 'all'
            ? $this->repository->latestGameDate(null)
            : $this->repository->latestGameDate($sport);

        $perf = $this->performanceFromFourD($sport, $gameDate);
        $premium = $this->buildPremiumBoard($sport, $gameDate, (int) ($cfg['premium_limit'] ?? 24));

        $seasonWl = $perf['season']['w'] . ' · ' . $perf['season']['l'];
        $day30Wl = $this->formatWl($perf['day30']);
        $last30Profit = (string) $perf['day30']['p'];

        return [
            'title' => (string) ($cfg['title'] ?? '2 Mins Reports'),
            'subtitle' => (string) ($cfg['subtitle'] ?? 'Inside Scores · SportsData Odds'),
            'sport' => $sport,
            'game_date' => $gameDate,
            'game_date_label' => $gameDate
                ? Carbon::parse($gameDate)->format('m/d/Y')
                : now('America/New_York')->format('m/d/Y'),
            'sports' => $this->sportTabs($counts, $sport),
            'header' => [
                'season_wl' => $seasonWl,
                'last_30' => $last30Profit,
                'day30_wl' => $day30Wl,
                'status' => $gameDate
                    ? '● Live ' . Carbon::parse($gameDate)->format('m/d')
                    : '● Live',
                'status_pos' => true,
                'profit_pos' => str_starts_with($last30Profit, '+'),
            ],
            'scoreboard' => [
                'yesterday' => $perf['yesterday'],
                'week7' => $perf['week7'],
                'day30' => $perf['day30'],
            ],
            'premium' => $premium,
            'premium_meta' => [
                'count' => count($premium),
                'source' => 'twominutes_4d_records',
                'note' => 'All public numbers are graded from 2MINS FROM 4D imports.',
            ],
        ];
    }

    /**
     * @param  array<string, int>  $counts
     * @return list<array<string, mixed>>
     */
    private function sportTabs(array $counts, string $active): array
    {
        $sports = config('twominutes_complex.sports', []);
        $tabs = [];
        foreach ($sports as $key => $meta) {
            $key = (string) ($meta['key'] ?? $key);
            $dbCount = $key === 'all'
                ? array_sum($counts)
                : (int) ($counts[$key] ?? 0);
            $empty = $meta['empty'] ?? null;

            $latest = $key === 'all'
                ? $this->repository->latestGameDate(null)
                : $this->repository->latestGameDate($key);
            $perf = $this->performanceFromFourD($key, $latest);
            $hasRecord = is_numeric($perf['season']['w'])
                && ((int) $perf['season']['w'] + (int) $perf['season']['l']) > 0;

            if ($hasRecord) {
                $rec = $perf['season']['w'] . '-' . $perf['season']['l'] . ' · ' . $perf['season']['p'];
            } elseif ($dbCount > 0) {
                $rec = number_format($dbCount) . ' signals';
            } else {
                $rec = (string) ($empty ?? 'No data');
            }

            $tabs[] = [
                'key' => $key,
                'label' => (string) ($meta['label'] ?? strtoupper($key)),
                'icon' => (string) ($meta['icon'] ?? '📊'),
                'icon_bg' => (string) ($meta['icon_bg'] ?? '#1a1a1a'),
                'rec' => $rec,
                'has_data' => $dbCount > 0 || $hasRecord,
                'active' => $key === $active,
            ];
        }

        return $tabs;
    }

    /**
     * Scoreboard from 4D graded signals only.
     * Wins = Elite+Strong (A/B), Loss = Watch (D), Profit = edge points Σ(PCT−50).
     *
     * @return array{
     *   yesterday: array{w:int|string,l:int|string,p:string},
     *   week7: array{w:int|string,l:int|string,p:string},
     *   day30: array{w:int|string,l:int|string,p:string},
     *   season: array{w:int|string,l:int|string,p:string}
     * }
     */
    private function performanceFromFourD(string $sport, ?string $latestDate): array
    {
        if (! $latestDate) {
            return [
                'yesterday' => $this->dashBucket(),
                'week7' => $this->dashBucket(),
                'day30' => $this->dashBucket(),
                'season' => $this->dashBucket(),
            ];
        }

        $preferredTc = config('twominutes_complex.preferred_tc', ['Overall', 'Site', 'Series', 'Situational']);
        $anchor = Carbon::parse($latestDate);
        $sportKey = $sport === 'all' ? null : $sport;

        $seasonRows = $this->repository->scoreboardRows($sportKey, null, null, $preferredTc);
        $day30Rows = $this->repository->scoreboardRows(
            $sportKey,
            $anchor->copy()->subDays(29)->format('Y-m-d'),
            $latestDate,
            $preferredTc
        );
        $week7Rows = $this->repository->scoreboardRows(
            $sportKey,
            $anchor->copy()->subDays(6)->format('Y-m-d'),
            $latestDate,
            $preferredTc
        );
        $ydayRows = $this->repository->scoreboardRows($sportKey, $latestDate, $latestDate, $preferredTc);

        return [
            'yesterday' => $this->tallyGrades($ydayRows),
            'week7' => $this->tallyGrades($week7Rows),
            'day30' => $this->tallyGrades($day30Rows),
            'season' => $this->tallyGrades($seasonRows),
        ];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, mixed>  $rows
     * @return array{w:int,l:int,p:string}
     */
    private function tallyGrades($rows): array
    {
        $seen = [];
        $wins = 0;
        $losses = 0;
        $edge = 0.0;
        $any = false;

        foreach ($rows as $row) {
            $team = trim((string) ($row->team ?? ''));
            if ($team === '') {
                continue;
            }
            $key = strtolower($team . '|' . (string) ($row->rot ?? '') . '|' . (string) ($row->tc ?? ''));
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $any = true;

            $pct = $this->pctValue((string) ($row->pct ?? ''));
            $grade = $this->gradeForPct($pct);
            $edge += ($pct - 50);

            if (in_array($grade['letter'], ['A', 'B'], true)) {
                $wins++;
            } elseif ($grade['letter'] === 'D') {
                $losses++;
            }
        }

        if (! $any) {
            return $this->dashBucket();
        }

        return [
            'w' => $wins,
            'l' => $losses,
            'p' => $this->formatEdge((int) round($edge)),
        ];
    }

    private function formatEdge(int $edge): string
    {
        if ($edge > 0) {
            return '+' . $edge;
        }

        return (string) $edge;
    }

    /** @param array{w:int|string,l:int|string,p:string} $bucket */
    private function formatWl(array $bucket): string
    {
        return (string) ($bucket['w'] ?? '—') . ' · ' . (string) ($bucket['l'] ?? '—');
    }

    /** @return array{w:string,l:string,p:string} */
    private function dashBucket(): array
    {
        return ['w' => '—', 'l' => '—', 'p' => '—'];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function buildPremiumBoard(string $sport, ?string $gameDate, int $limit): array
    {
        if (! $gameDate) {
            return [];
        }

        $rows = $this->repository->premiumBoardRows(
            $sport === 'all' ? null : $sport,
            $gameDate,
            max($limit * 8, 80)
        );

        $preferredTc = config('twominutes_complex.preferred_tc', ['Overall', 'Site', 'Series', 'Situational']);
        $picked = [];
        $seen = [];

        foreach ($rows as $row) {
            $tc = (string) ($row->tc ?? '');
            if ($preferredTc !== [] && ! in_array($tc, $preferredTc, true)) {
                continue;
            }

            $team = trim((string) ($row->team ?? ''));
            if ($team === '') {
                continue;
            }

            $key = strtolower($team . '|' . (string) ($row->rot ?? '') . '|' . $tc);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $pctRaw = $this->pctValue((string) ($row->pct ?? ''));
            $grade = $this->gradeForPct($pctRaw);

            $picked[] = [
                'uuid' => (string) ($row->uuid ?? ''),
                'rot' => $row->rot,
                'team' => $team,
                'tc' => $tc !== '' ? $tc : '—',
                'line' => (string) ($row->current_line ?? '—'),
                'mrt' => (string) ($row->mrt ?? '—'),
                'streak' => (string) ($row->streak ?? '—'),
                'role' => (string) ($row->role ?? ''),
                'pct' => (string) ($row->pct ?? '—'),
                'pct_value' => $pctRaw,
                'criteria_code' => (string) ($row->criteria_code ?? ''),
                'grade' => $grade['letter'],
                'grade_label' => $grade['label'],
                'grade_tone' => $grade['tone'],
            ];

            if (count($picked) >= $limit) {
                break;
            }
        }

        usort($picked, static function (array $a, array $b) {
            $toneRank = ['elite' => 0, 'strong' => 1, 'lean' => 2, 'watch' => 3];
            $ra = $toneRank[$a['grade_tone']] ?? 9;
            $rb = $toneRank[$b['grade_tone']] ?? 9;
            if ($ra !== $rb) {
                return $ra <=> $rb;
            }
            if (($b['pct_value'] ?? 0) !== ($a['pct_value'] ?? 0)) {
                return ($b['pct_value'] ?? 0) <=> ($a['pct_value'] ?? 0);
            }

            return ((int) ($a['rot'] ?? 0)) <=> ((int) ($b['rot'] ?? 0));
        });

        return $picked;
    }

    private function gradeForPct(float $pct): array
    {
        $grades = config('twominutes_complex.grades', []);
        foreach (['A', 'B', 'C', 'D'] as $letter) {
            $rule = $grades[$letter] ?? null;
            if (! is_array($rule)) {
                continue;
            }
            if ($pct >= (float) ($rule['min'] ?? 0)) {
                return [
                    'letter' => $letter,
                    'label' => (string) ($rule['label'] ?? $letter),
                    'tone' => (string) ($rule['tone'] ?? 'watch'),
                ];
            }
        }

        return ['letter' => 'D', 'label' => 'Watch', 'tone' => 'watch'];
    }

    private function pctValue(string $pct): float
    {
        $pct = trim(str_replace('%', '', $pct));
        if ($pct === '' || ! is_numeric($pct)) {
            return 0.0;
        }
        $n = (float) $pct;
        if ($n > 0 && $n <= 1) {
            $n *= 100;
        }

        return $n;
    }

    private function normalizeSport(?string $sport): string
    {
        $sport = strtolower(trim((string) $sport));
        $keys = array_keys(config('twominutes_complex.sports', []));
        if ($sport === '' || ! in_array($sport, $keys, true)) {
            return 'nba';
        }

        return $sport;
    }
}
