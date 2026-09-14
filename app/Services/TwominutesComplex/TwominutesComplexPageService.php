<?php

namespace App\Services\TwominutesComplex;

use App\Repositories\Twominutes4d\Twominutes4dRepository;
use App\Services\MemberAccess\MemberAccessService;
use App\Services\Twominutes4d\Twominutes4dLossBands;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

/**
 * Public 2 Mins Complex — customer-facing premium grades from twominutes_4d_records only.
 * Scoreboard windows (Yday / 7D / 30D / Season) are graded signal tallies from 4D imports.
 * Deep / quantum analysis stays in admin.
 */
class TwominutesComplexPageService
{
    public function __construct(
        private Twominutes4dRepository $repository,
        private MemberAccessService $memberAccess,
        private Twominutes4dLossBands $lossBands
    ) {}

    public function build(?string $sport = null, ?string $gameDate = null, ?string $boardType = null): array
    {
        $cfg = config('twominutes_complex', []);
        $sport = $this->normalizeSport($sport ?? ($cfg['default_sport'] ?? 'cfb'));
        $boardType = $this->normalizeBoardType($boardType);
        $counts = $this->repository->countsBySport();
        $dates = $this->repository->latestDates($sport === 'all' ? 'cfb' : $sport, 14);
        if ($sport === 'all') {
            $extra = [];
            foreach (['nba', 'nfl', 'cbb', 'mlb'] as $s) {
                $extra = array_merge($extra, $this->repository->latestDates($s, 7)->all());
            }
            $dates = collect($dates->all())->merge($extra)->unique()->sortDesc()->values();
        }

        $dateList = $dates->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))->values()->all();
        if ($gameDate) {
            $gameDate = Carbon::parse($gameDate)->format('Y-m-d');
            if (! in_array($gameDate, $dateList, true) && $dateList !== []) {
                $gameDate = $dateList[0];
            }
        } else {
            $gameDate = $dateList[0] ?? ($sport === 'all'
                ? $this->repository->latestGameDate(null)
                : $this->repository->latestGameDate($sport));
        }

        $user = Auth::user();
        $isPaid = $this->memberAccess->canView($user, '2mins-complex', 'full');
        $premiumLimit = $isPaid
            ? (int) ($cfg['premium_limit'] ?? 24)
            : (int) ($cfg['free_premium_limit'] ?? 6);

        $perf = $this->performanceFromFourD($sport, $gameDate);
        $premium = $this->buildPremiumBoard($sport, $gameDate, $premiumLimit, $boardType);

        $seasonWl = $perf['season']['w'] . ' · ' . $perf['season']['l'];
        $day30Wl = $this->formatWl($perf['day30']);
        $last30Profit = (string) $perf['day30']['p'];

        $filePerPage = $isPaid
            ? (int) ($cfg['member_file_per_page'] ?? 50)
            : (int) ($cfg['free_file_per_page'] ?? 12);
        // Full-file Line Sequence lives on /2mins-matrix — keep Complex grades-only.
        $file = [
            'rows' => [],
            'total' => 0,
            'page' => 1,
            'per_page' => $filePerPage,
            'has_more' => false,
            'locked' => false,
            'tier' => $isPaid ? 'paid' : 'free',
            'filters' => [
                'sport' => $sport,
                'game_date' => $gameDate,
                'type' => $boardType,
            ],
        ];

        return [
            'title' => (string) ($cfg['title'] ?? '2 Mins Reports'),
            'subtitle' => (string) ($cfg['subtitle'] ?? 'Inside Scores · SportsData Odds'),
            'sport' => $sport,
            'board_type' => $boardType,
            'game_date' => $gameDate,
            'dates' => $dateList,
            'game_date_label' => $gameDate
                ? Carbon::parse($gameDate)->format('m/d/Y')
                : now('America/New_York')->format('m/d/Y'),
            'sports' => $this->sportTabs($counts, $sport),
            'classic_routes' => $cfg['classic_routes'] ?? [],
            'access' => [
                'tier' => $isPaid ? 'paid' : 'free',
                'is_member' => $isPaid,
                'is_paid' => $isPaid,
                'is_logged_in' => $user !== null,
                'login_url' => url('/login'),
                'subscribe_url' => url('/subscriptions?product=2mins-complex&redirect=' . urlencode(url('/2mins-complex'))),
                'cta' => $isPaid
                    ? null
                    : ($user ? 'Subscribe to unlock the full file table.' : 'Login to unlock the full file table.'),
            ],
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
                'capped' => ! $isPaid,
                'source' => 'twominutes_4d_records',
                'note' => 'All public numbers are graded from 2MINS FROM 4D imports.',
                'board_type' => $boardType,
            ],
            'file' => $file,
        ];
    }

    /**
     * Paginated full-file board for SPA filter UI.
     *
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function fileBoard(array $filters, int $page = 1, ?int $perPage = null): array
    {
        $cfg = config('twominutes_complex', []);
        $user = Auth::user();
        $isPaid = $this->memberAccess->canView($user, '2mins-complex', 'full');
        $sport = $this->normalizeSport($filters['sport'] ?? ($cfg['default_sport'] ?? 'cfb'));
        $filters['sport'] = $sport;
        $filters['type'] = $this->normalizeBoardType($filters['type'] ?? ($filters['board_type'] ?? null));

        if (empty($filters['game_date'])) {
            $filters['game_date'] = $sport === 'all'
                ? $this->repository->latestGameDate(null)
                : $this->repository->latestGameDate($sport);
        }

        $defaultPer = $isPaid
            ? (int) ($cfg['member_file_per_page'] ?? 50)
            : (int) ($cfg['free_file_per_page'] ?? 12);
        $perPage = $perPage ?? $defaultPer;

        return $this->buildFileBoard($filters, $page, $perPage, $isPaid);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    private function buildFileBoard(array $filters, int $page, int $perPage, bool $isPaid): array
    {
        $cfg = config('twominutes_complex', []);
        $freeCap = (int) ($cfg['free_file_per_page'] ?? 12);

        if (! $isPaid) {
            $page = 1;
            $perPage = min($perPage, $freeCap);
        }

        $result = $this->repository->fileBoard($filters, $page, $perPage);
        $rows = [];
        foreach ($result['rows'] as $row) {
            $rows[] = $this->mapFileRow($row);
        }

        $total = (int) $result['total'];
        $locked = ! $isPaid && $total > count($rows);

        return [
            'rows' => $rows,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'has_more' => $isPaid ? (($page * $perPage) < $total) : $locked,
            'locked' => $locked,
            'tier' => $isPaid ? 'paid' : 'free',
            'filters' => [
                'sport' => $filters['sport'] ?? null,
                'game_date' => $filters['game_date'] ?? null,
                'tc' => $filters['tc'] ?? null,
                'team' => $filters['team'] ?? null,
                'q' => $filters['q'] ?? null,
                'type' => $this->normalizeBoardType($filters['type'] ?? ($filters['board_type'] ?? null)),
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function mapFileRow(object $row): array
    {
        $lines = $this->lineSequence(
            (string) ($row->current_line ?? ''),
            (string) ($row->avg_line ?? ''),
            (string) ($row->avg_ld ?? '')
        );

        return [
            'uuid' => (string) ($row->uuid ?? ''),
            'rot' => $row->rot,
            'team' => (string) ($row->team ?? ''),
            'tc' => (string) ($row->tc ?? '—'),
            'role' => (string) ($row->role ?? ''),
            'streak' => (string) ($row->streak ?? '—'),
            'mrt' => (string) ($row->mrt ?? '—'),
            'current_line' => $lines['current_line'],
            'avg_line' => $lines['avg_line'],
            'avg_ld' => $lines['avg_ld'],
            'gap_vs_line' => $lines['gap_vs_line'],
            'gap_vs_line_pct' => $lines['gap_vs_line_pct'],
            'this_year' => (string) ($row->this_year ?? '—'),
            'overall' => (string) ($row->overall ?? '—'),
            'pct' => (string) ($row->pct ?? '—'),
            'criteria_num' => $row->criteria_num,
            'criteria_code' => (string) ($row->criteria_code ?? ''),
            'type' => $this->displayTypeLabel((string) ($row->type ?? '')),
            'type_raw' => (string) ($row->type ?? ''),
        ];
    }

    /**
     * Current Line → AVG Line → AVG LD + gap vs Line (Option 1 math).
     *
     * @return array{current_line:string,avg_line:string,avg_ld:string,gap_vs_line:string,gap_vs_line_pct:string}
     */
    private function lineSequence(string $current, string $avg, string $avgLd): array
    {
        $c = $this->parseLineNumber($current);
        $a = $this->parseLineNumber($avg);
        $gap = ($c !== null && $a !== null) ? round($a - $c, 2) : null;
        $pct = null;
        if ($gap !== null && $c !== null && abs($c) > 0.0001) {
            $pct = round(($gap / $c) * 100, 1);
        }

        return [
            'current_line' => $current !== '' ? $current : '—',
            'avg_line' => $avg !== '' ? $avg : '—',
            'avg_ld' => $avgLd !== '' ? $avgLd : '—',
            'gap_vs_line' => $gap === null ? '—' : (($gap > 0 ? '+' : '') . $gap),
            'gap_vs_line_pct' => $pct === null ? '—' : (($pct > 0 ? '+' : '') . $pct . '%'),
        ];
    }

    private function parseLineNumber(string $raw): ?float
    {
        $raw = trim(str_replace([',', ' '], '', $raw));
        if ($raw === '' || $raw === '—' || ! is_numeric($raw)) {
            return null;
        }

        return (float) $raw;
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
     * @return array{w:int|string,l:int|string,p:string}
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
    private function buildPremiumBoard(string $sport, ?string $gameDate, int $limit, string $boardType = 'ats'): array
    {
        if (! $gameDate) {
            return [];
        }

        $rows = $this->repository->premiumBoardRows(
            $sport === 'all' ? null : $sport,
            $gameDate,
            max($limit * 8, 80),
            $boardType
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
            if (! $this->lossBands->rowVisibleOnBoard(
                (string) ($row->streak ?? ''),
                isset($row->qualify_bucket) ? (string) $row->qualify_bucket : null
            )) {
                continue;
            }

            $key = strtolower($team . '|' . (string) ($row->rot ?? '') . '|' . $tc);
            if (isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;

            $pctRaw = $this->pctValue((string) ($row->pct ?? ''));
            $grade = $this->gradeForPct($pctRaw);
            $lines = $this->lineSequence(
                (string) ($row->current_line ?? ''),
                (string) ($row->avg_line ?? ''),
                (string) ($row->avg_ld ?? '')
            );

            $picked[] = [
                'uuid' => (string) ($row->uuid ?? ''),
                'rot' => $row->rot,
                'team' => $team,
                'tc' => $tc !== '' ? $tc : '—',
                'line' => $lines['current_line'],
                'current_line' => $lines['current_line'],
                'avg_line' => $lines['avg_line'],
                'avg_ld' => $lines['avg_ld'],
                'gap_vs_line' => $lines['gap_vs_line'],
                'gap_vs_line_pct' => $lines['gap_vs_line_pct'],
                'mrt' => $this->lossBands->displayMrt(isset($row->mrt) ? (string) $row->mrt : null),
                'streak' => (string) ($row->streak ?? '—'),
                'role' => (string) ($row->role ?? ''),
                'type' => $this->displayTypeLabel((string) ($row->type ?? '')),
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
            return (string) (config('twominutes_complex.default_sport') ?: 'cfb');
        }

        return $sport;
    }

    private function normalizeBoardType(?string $value): string
    {
        $v = strtolower(trim((string) $value));
        if (in_array($v, ['ou', 'ouats'], true)) {
            return 'ou';
        }
        if ($v === 'su') {
            return 'su';
        }

        return 'ats';
    }

    private function displayTypeLabel(string $type): string
    {
        $t = strtoupper(trim($type));
        if ($t === '') {
            return '—';
        }
        if ($t === 'OUATS' || (str_contains($t, 'OU') && $t !== 'ATS')) {
            return 'OU';
        }
        if ($t === 'SU') {
            return 'SU';
        }
        if ($t === 'ATS' || str_contains($t, 'ATS')) {
            return 'ATS';
        }

        return $t;
    }
}
