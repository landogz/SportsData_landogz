<?php

namespace App\Services\TwominutesMatrix;

use App\Repositories\Twominutes4d\Twominutes4dRepository;
use App\Services\MemberAccess\MemberAccessService;
use App\Services\TwominutesComplex\TwominutesComplexPageService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * Public 2 Mins Matrix — MLB2026 chrome + Main / Matchup / SMoves over 4D imports.
 */
class TwominutesMatrixPageService
{
    public function __construct(
        private TwominutesComplexPageService $complex,
        private Twominutes4dRepository $repository,
        private TwominutesMatrixLogoResolver $logos,
        private MemberAccessService $memberAccess
    ) {}

    public function build(?string $sport = null, ?string $gameDate = null, ?string $boardType = null): array
    {
        $cfg = config('twominutes_matrix', []);
        $sport = strtolower(trim((string) ($sport ?? ($cfg['default_sport'] ?? 'cfb'))));
        $boardType = $this->normalizeBoardType($boardType);
        $page = $this->complex->build($sport, $gameDate);

        $accentMap = $cfg['accent'] ?? [];
        $accent = (string) ($accentMap[$sport] ?? $accentMap['all'] ?? '#7B4A2D');

        $premium = is_array($page['premium'] ?? null) ? $page['premium'] : [];
        $isPaid = ! empty($page['access']['is_paid']) || ! empty($page['access']['is_member']);
        $smoves = $this->groupSmoves($premium, $isPaid, $sport);

        $mainBoard = $this->buildMainBoard(
            $sport,
            $page['game_date'] ?? null,
            $isPaid,
            $boardType
        );
        $matchups = $this->buildMatchups($sport, $page['game_date'] ?? null, $isPaid);

        $access = is_array($page['access'] ?? null) ? $page['access'] : [];
        $access['can_overall_search'] = $this->canOverallSearch($isPaid);
        $access['is_premium'] = $access['can_overall_search'];
        $access['is_paid'] = $isPaid;
        $access['is_member'] = $isPaid;

        $header = is_array($page['header'] ?? null) ? $page['header'] : [];
        // Matrix scoreboard stays at 0–0 until a dedicated season ledger is wired.
        $header['season_wl'] = '0 · 0';

        return array_merge($page, [
            'access' => $access,
            'header' => $header,
            'surface' => 'matrix',
            'board_type' => $boardType,
            'side' => $boardType, // legacy alias for older JS
            'title' => (string) ($cfg['title'] ?? '2 Mins Matrix'),
            'subtitle' => (string) ($cfg['subtitle'] ?? '2 MINS MATRIX'),
            'accent' => $accent,
            'tabs' => $cfg['tabs'] ?? [],
            'smoves' => $smoves,
            'main_board' => $mainBoard,
            'matchups' => $matchups,
            'matrix_meta' => [
                'chrome' => 'mlb2026',
                'note' => 'Matrix chrome board · data from 2MINS FROM 4D',
            ],
        ]);
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function fileBoard(array $filters, int $page = 1, ?int $perPage = null): array
    {
        $scope = strtolower(trim((string) ($filters['scope'] ?? 'day')));
        $user = Auth::user();
        $isPaid = $this->memberAccess->canView($user, '2mins-matrix', 'full');
        $canOverall = $this->canOverallSearch($isPaid);

        if ($scope === 'overall') {
            if (! $canOverall) {
                return [
                    'rows' => [],
                    'total' => 0,
                    'page' => 1,
                    'per_page' => 0,
                    'has_more' => false,
                    'locked' => true,
                    'scope' => 'overall',
                    'premium_required' => true,
                    'tier' => $isPaid ? 'paid' : 'free',
                    'message' => 'Overall DB search is a premium feature.',
                    'filters' => $filters,
                ];
            }

            $sport = strtolower(trim((string) ($filters['sport'] ?? config('twominutes_matrix.default_sport', 'cfb'))));
            $filters['sport'] = $sport;
            unset($filters['game_date']);
            $perPage = $perPage ?? (int) config('twominutes_matrix.overall_search_per_page', 40);
            $perPage = max(1, min(100, $perPage));
            $page = max(1, $page);

            $result = $this->repository->fileBoard($filters, $page, $perPage);
            $rows = [];
            foreach ($result['rows'] as $row) {
                $rows[] = [
                    'uuid' => (string) ($row->uuid ?? ''),
                    'rot' => $row->rot,
                    'team' => (string) ($row->team ?? ''),
                    'tc' => (string) ($row->tc ?? '—'),
                    'role' => (string) ($row->role ?? ''),
                    'streak' => (string) ($row->streak ?? '—'),
                    'current_line' => (string) ($row->current_line ?? '—'),
                    'avg_line' => (string) ($row->avg_line ?? '—'),
                    'avg_ld' => (string) ($row->avg_ld ?? '—'),
                    'gap_vs_line' => '',
                    'pct' => (string) ($row->pct ?? '—'),
                    'game_date' => $row->game_date ? (string) $row->game_date : '',
                ];
            }

            $total = (int) $result['total'];

            return [
                'rows' => $rows,
                'total' => $total,
                'page' => $page,
                'per_page' => $perPage,
                'has_more' => ($page * $perPage) < $total,
                'locked' => false,
                'scope' => 'overall',
                'premium_required' => false,
                'tier' => 'premium',
                'filters' => [
                    'sport' => $sport,
                    'game_date' => null,
                    'tc' => $filters['tc'] ?? null,
                    'team' => $filters['team'] ?? null,
                    'q' => $filters['q'] ?? null,
                    'scope' => 'overall',
                ],
            ];
        }

        $data = $this->complex->fileBoard($filters, $page, $perPage);
        $data['scope'] = 'day';
        $data['premium_required'] = false;

        return $data;
    }

    private function canOverallSearch(bool $isPaid): bool
    {
        if (! $isPaid) {
            return false;
        }
        if (! config('twominutes_matrix.premium_overall_search', true)) {
            return $isPaid;
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    private function buildMainBoard(string $sport, ?string $gameDate, bool $isPaid, string $boardType = 'ats'): array
    {
        $isMlb = $sport === 'mlb';
        $layout = $isMlb ? 'mlb' : 'universal';

        $columns = $isMlb
            ? [
                'layout' => 'mlb',
                'headers' => ['Line', 'Day Week', 'Site Day', 'Misc', 'Series MRT', 'Series Site', 'Line', '+/-'],
                'funnel_keys' => ['line', 'day_week', 'site_day', 'misc', 'mid_right', 'far_right'],
            ]
            : [
                'layout' => 'universal',
                'headers' => ['MRT', 'One Loss', 'Two Loss', 'Type', 'The Good', 'YTD', 'Line', '+/-'],
                'funnel_keys' => ['mrt', 'one_loss', 'two_loss', 'type', 'the_good', 'ytd', 'line'],
            ];

        $emptyCounts = ['ats' => 0, 'ou' => 0, 'su' => 0];

        if (! $gameDate) {
            return [
                'layout' => $layout,
                'columns' => $columns,
                'groups' => [],
                'team_count' => 0,
                'capped' => false,
                'board_type' => $boardType,
                'side' => $boardType,
                'type_counts' => $emptyCounts,
            ];
        }

        $rows = $this->repository->premiumBoardRows(
            $sport === 'all' ? null : $sport,
            $gameDate,
            2500
        );

        $typeCounts = $emptyCounts;
        $byTeam = [];
        foreach ($rows as $row) {
            $team = strtoupper(trim((string) ($row->team ?? '')));
            if ($team === '') {
                continue;
            }
            $key = $this->boardTypeKey((string) ($row->type ?? ''));
            if ($key !== null) {
                $typeCounts[$key]++;
            }
            if (! $this->rowMatchesBoardType($row, $boardType)) {
                continue;
            }
            $byTeam[$team][] = $row;
        }

        $teams = [];
        foreach ($byTeam as $team => $list) {
            $teams[] = $this->aggregateTeamRow($team, collect($list), $isMlb, $sport);
        }

        usort($teams, static fn ($a, $b) => strcmp($a['team'], $b['team']));

        $cap = $isPaid ? 80 : 24;
        $capped = count($teams) > $cap;
        $teams = array_slice($teams, 0, $cap);

        return [
            'layout' => $layout,
            'columns' => $columns,
            'groups' => $this->groupTeamsForBoard($teams, $sport),
            'team_count' => count($teams),
            'capped' => $capped,
            'board_type' => $boardType,
            'side' => $boardType,
            'type_counts' => $typeCounts,
        ];
    }

    /**
     * Type picker: ATS | OU | SU (Marc). DB codes: ATS, OUATS, SU.
     * Legacy side=su maps to ATS (old “Su board”).
     */
    private function normalizeBoardType(?string $value): string
    {
        $v = strtolower(trim((string) $value));
        if (in_array($v, ['ou', 'ouats'], true)) {
            return 'ou';
        }
        if ($v === 'su') {
            return 'su';
        }
        // ats, side=ats, empty, or legacy junk → ATS default
        return 'ats';
    }

    /** @return 'ats'|'ou'|'su'|null */
    private function boardTypeKey(string $type): ?string
    {
        $t = strtoupper(trim($type));
        if ($t === '') {
            return null;
        }
        if ($t === 'OUATS' || (str_contains($t, 'OU') && $t !== 'ATS')) {
            return 'ou';
        }
        if ($t === 'SU') {
            return 'su';
        }
        if ($t === 'ATS' || str_contains($t, 'ATS')) {
            return 'ats';
        }

        return null;
    }

    private function displayTypeLabel(string $type): string
    {
        return match ($this->boardTypeKey($type)) {
            'ou' => 'OU',
            'su' => 'SU',
            'ats' => 'ATS',
            default => trim($type) !== '' ? strtoupper(trim($type)) : '—',
        };
    }

    private function rowMatchesBoardType(mixed $row, string $boardType): bool
    {
        $key = $this->boardTypeKey((string) ($row->type ?? ''));
        if ($key === null) {
            // Untyped rows stay on ATS so sparse files still show something.
            return $boardType === 'ats';
        }

        return $key === $boardType;
    }

    /**
     * @param  Collection<int, mixed>  $list
     * @return array<string, mixed>
     */
    private function aggregateTeamRow(string $team, Collection $list, bool $isMlb, string $sport): array
    {
        $primary = $this->pickRow($list, 'Overall', 'Currently')
            ?? $this->pickRow($list, 'Overall')
            ?? $list->first();

        $pct = $this->pctValue((string) ($primary->pct ?? ''));
        $conviction = $pct !== null ? (int) round($pct - 50) : null;
        $tone = $this->toneFromPct($pct);
        $logoUrl = $this->logos->url($sport, $team);
        $line = $this->displayLine((string) ($primary->current_line ?? ''));

        $base = [
            'team' => $team,
            'team_short' => Str::limit($team, 14, ''),
            'logo_url' => $logoUrl,
            'rot' => $primary->rot ?? null,
            'line' => $line,
            'conviction' => $conviction,
            'row_class' => $this->rowClassFromTone($tone, $conviction),
            'tone' => $tone,
            'pct' => $pct,
            'avg_line' => trim((string) ($primary->avg_line ?? '')) ?: '—',
            'avg_ld' => trim((string) ($primary->avg_ld ?? '')) ?: '—',
            'overall' => trim((string) ($primary->overall ?? '')) ?: '—',
            'layout' => $isMlb ? 'mlb' : 'universal',
        ];

        if ($isMlb) {
            $site = $this->pickRow($list, 'Site', 'Home')
                ?? $this->pickRow($list, 'Site', 'Away')
                ?? $this->pickRow($list, 'Site');
            $series = $this->pickRow($list, 'Series');
            $gameOne = $this->pickGameRow($list, true);

            $seriesMrt = $this->displayStreak($series);
            if ($seriesMrt === '—') {
                $seriesMrt = $this->pipeStreak($primary, $series);
            }

            $misc = $this->displayMisc($gameOne ?? $primary);

            return array_merge($base, [
                'day_week' => $this->displayStreak($primary),
                'site_day' => $this->displayStreak($site, true),
                'misc' => $misc,
                'mid_right' => $seriesMrt,
                'far_right' => $this->displayStreak($site),
                'the_good' => $misc,
            ]);
        }

        $best = $this->pickBestUniversalRow($list) ?? $primary;
        $canonical = trim((string) ($best->role ?? ''));
        $streak = trim((string) ($best->streak ?? ''));
        if ($canonical === '' || strcasecmp($canonical, 'Currently') === 0) {
            $canonical = $streak !== ''
                ? ($streak . ($canonical !== '' ? ' ' . $canonical : ''))
                : $this->displayMisc($best);
        }
        $canonical = trim($canonical) !== '' ? trim($canonical) : '—';

        return array_merge($base, [
            'mrt' => $this->nz($best->mrt ?? null),
            'one_loss' => $this->nz($best->loss_1 ?? null),
            'two_loss' => $this->nz($best->loss_2 ?? null),
            'type' => $this->displayTypeLabel((string) ($best->type ?? '')),
            'type_raw' => $this->nz($best->type ?? null),
            'the_good' => $canonical,
            'ytd' => $this->nz($best->this_year ?? null),
            'streak' => $this->nz($best->streak ?? null),
            'day_week' => $this->displayStreak($best),
            'site_day' => '—',
            'misc' => $canonical,
            'mid_right' => $this->nz($best->mrt ?? null),
            'far_right' => $this->nz($best->streak ?? null),
        ]);
    }

    /**
     * @param  Collection<int, mixed>  $list
     */
    private function pickBestUniversalRow(Collection $list): mixed
    {
        $scored = $list->map(function ($row) {
            $score = 0;
            foreach (['mrt', 'loss_1', 'loss_2', 'type', 'this_year', 'role', 'streak'] as $f) {
                if (trim((string) ($row->{$f} ?? '')) !== '') {
                    $score++;
                }
            }
            if (strtolower((string) ($row->tc ?? '')) === 'overall') {
                $score += 2;
            }

            return ['row' => $row, 'score' => $score];
        })->sortByDesc('score');

        $top = $scored->first();

        return $top['row'] ?? null;
    }

    /**
     * Side-by-side Matchup cards for the slate.
     *
     * @return array{cards:list,count:int}
     */
    private function buildMatchups(string $sport, ?string $gameDate, bool $isPaid): array
    {
        if (! $gameDate) {
            return ['cards' => [], 'count' => 0];
        }

        $rows = $this->repository->premiumBoardRows(
            $sport === 'all' ? null : $sport,
            $gameDate,
            2500
        );

        $byTeam = [];
        foreach ($rows as $row) {
            $team = strtoupper(trim((string) ($row->team ?? '')));
            if ($team === '') {
                continue;
            }
            $byTeam[$team][] = $row;
        }

        $teamMeta = [];
        foreach ($byTeam as $team => $list) {
            $col = collect($list);
            $agg = $this->aggregateTeamRow($team, $col, $sport === 'mlb', $sport);
            $teamMeta[$team] = [
                'agg' => $agg,
                'rows' => $col,
            ];
        }

        $pairs = $this->pairTeams(array_keys($teamMeta), $teamMeta);
        $cards = [];
        foreach ($pairs as $pair) {
            $away = $teamMeta[$pair[0]] ?? null;
            $home = $teamMeta[$pair[1]] ?? null;
            if (! $away || ! $home) {
                continue;
            }
            $cards[] = $this->buildMatchupCard($away, $home, $sport);
        }

        $cap = $isPaid ? 12 : 3;
        $cards = array_slice($cards, 0, $cap);

        return [
            'cards' => $cards,
            'count' => count($cards),
            'capped' => count($pairs) > $cap,
        ];
    }

    /**
     * @param  list<string>  $teams
     * @param  array<string, mixed>  $teamMeta
     * @return list<array{0:string,1:string}>
     */
    private function pairTeams(array $teams, array $teamMeta): array
    {
        $byRot = [];
        foreach ($teams as $team) {
            $rot = (int) ($teamMeta[$team]['agg']['rot'] ?? 0);
            if ($rot > 0) {
                $byRot[$rot] = $team;
            }
        }

        $pairs = [];
        $used = [];
        ksort($byRot);
        $rots = array_keys($byRot);
        for ($i = 0; $i < count($rots) - 1; $i++) {
            $a = $rots[$i];
            $b = $rots[$i + 1];
            if (isset($used[$a]) || isset($used[$b])) {
                continue;
            }
            // Consecutive rot numbers (451/452 style)
            if ($b === $a + 1) {
                $pairs[] = [$byRot[$a], $byRot[$b]];
                $used[$a] = true;
                $used[$b] = true;
                $i++;
            }
        }

        if ($pairs !== []) {
            return $pairs;
        }

        // Fallback: alphabetical pairs when rot is missing/zero
        sort($teams);
        for ($i = 0; $i + 1 < count($teams); $i += 2) {
            $pairs[] = [$teams[$i], $teams[$i + 1]];
        }

        return $pairs;
    }

    /**
     * @param  array{agg:array,rows:Collection}  $away
     * @param  array{agg:array,rows:Collection}  $home
     * @return array<string, mixed>
     */
    private function buildMatchupCard(array $away, array $home, string $sport): array
    {
        $a = $away['agg'];
        $h = $home['agg'];

        $statRows = $this->matchupStatRows($away['rows'], $home['rows'], $sport);
        $awayActives = $this->activeSingularities($away['rows'], $sport);
        $homeActives = $this->activeSingularities($home['rows'], $sport);
        $collision = $this->collisionLabels($awayActives, $homeActives);

        return [
            'away' => [
                'team' => $a['team'],
                'team_short' => $a['team_short'],
                'logo_url' => $a['logo_url'],
                'line' => $a['line'],
                'conviction' => $a['conviction'],
                'tone' => $a['tone'],
            ],
            'home' => [
                'team' => $h['team'],
                'team_short' => $h['team_short'],
                'logo_url' => $h['logo_url'],
                'line' => $h['line'],
                'conviction' => $h['conviction'],
                'tone' => $h['tone'],
            ],
            'headline' => ($a['team_short'] ?? $a['team']) . ' vs ' . ($h['team_short'] ?? $h['team'])
                . ' · ' . ($a['line'] ?? '—') . ' / ' . ($h['line'] ?? '—'),
            'stat_rows' => $statRows,
            'mrt_away' => $awayActives,
            'mrt_home' => $homeActives,
            'collision_labels' => $collision,
            'collision_label' => $collision === []
                ? 'No collision — separate rhythms'
                : ('Collision · ' . implode(' · ', array_slice($collision, 0, 3))),
            'has_collision' => $collision !== [],
        ];
    }

    /**
     * @param  Collection<int, mixed>  $awayRows
     * @param  Collection<int, mixed>  $homeRows
     * @return list<array{label:string,away:string,home:string,edge_side:?string,edge_mag:float}>
     */
    private function matchupStatRows(Collection $awayRows, Collection $homeRows, string $sport): array
    {
        $labels = $sport === 'mlb'
            ? [
                ['Site', 'Site'],
                ['Series', 'Series'],
                ['Game', 'Game'],
                ['Overall', 'Overall'],
            ]
            : [
                ['Overall', 'Overall'],
                ['Site', 'Site'],
                ['Game', 'Game One'],
                ['Series', 'MRT'],
            ];

        $out = [];
        foreach ($labels as [$tc, $label]) {
            $a = $this->pickRow($awayRows, $tc);
            $h = $this->pickRow($homeRows, $tc);
            $awayStreak = $this->displayStreak($a);
            $homeStreak = $this->displayStreak($h);
            $edge = $this->statEdgeMeta($awayStreak, $homeStreak);
            $out[] = [
                'label' => $label,
                'away' => $awayStreak,
                'home' => $homeStreak,
                'edge_side' => $edge['side'],
                'edge_mag' => $edge['mag'],
            ];
        }

        usort($out, static fn ($x, $y) => ($y['edge_mag'] <=> $x['edge_mag']));

        return $out;
    }

    /**
     * @return array{side:?string,mag:float}
     */
    private function statEdgeMeta(string $awayStreak, string $homeStreak): array
    {
        $aw = $this->wlPctFromStreak($awayStreak);
        $hw = $this->wlPctFromStreak($homeStreak);
        if ($aw === null || $hw === null) {
            return ['side' => null, 'mag' => 0.0];
        }
        $diff = $aw - $hw;
        if (abs($diff) <= 0.02) {
            return ['side' => null, 'mag' => abs($diff)];
        }

        return [
            'side' => $diff > 0 ? 'away' : 'home',
            'mag' => abs($diff),
        ];
    }

    private function wlPctFromStreak(string $streak): ?float
    {
        if (! preg_match('/(\d+)\s*-\s*(\d+)/', $streak, $m)) {
            return null;
        }
        $w = (int) $m[1];
        $l = (int) $m[2];
        $t = $w + $l;

        return $t > 0 ? $w / $t : 0.5;
    }

    /**
     * @param  list<array<string, mixed>>  $awayActives
     * @param  list<array<string, mixed>>  $homeActives
     * @return list<string>
     */
    private function collisionLabels(array $awayActives, array $homeActives): array
    {
        $norm = static function (string $label): string {
            $s = strtoupper(trim($label));
            $s = preg_replace('/\s+/', ' ', $s) ?? $s;

            return $s;
        };

        $awayKeys = [];
        foreach ($awayActives as $a) {
            $key = $norm((string) ($a['collision_key'] ?? $a['label'] ?? ''));
            if ($key !== '' && $key !== 'ACTIVE') {
                $awayKeys[$key] = (string) ($a['label'] ?? $key);
            }
        }

        $hits = [];
        foreach ($homeActives as $h) {
            $key = $norm((string) ($h['collision_key'] ?? $h['label'] ?? ''));
            if ($key !== '' && isset($awayKeys[$key])) {
                $hits[$key] = $awayKeys[$key];
            }
        }

        // Also collide on shared TC family tokens (SITE, SERIES, GAME, OVERALL)
        $families = ['SITE', 'SERIES', 'GAME', 'OVERALL', 'MRT', 'TUE', 'WED', 'THU', 'FRI', 'SAT', 'SUN', 'MON'];
        foreach ($awayActives as $a) {
            $al = $norm((string) ($a['label'] ?? ''));
            foreach ($homeActives as $h) {
                $hl = $norm((string) ($h['label'] ?? ''));
                foreach ($families as $fam) {
                    if (str_contains($al, $fam) && str_contains($hl, $fam)) {
                        $hits[$fam] = $fam;
                    }
                }
            }
        }

        return array_values($hits);
    }

    /**
     * @param  Collection<int, mixed>  $rows
     * @return list<array{streak:string,label:string,avg_line:string,avg_ld:string,pct:?float,rhythm:string,collision_key:string}>
     */
    private function activeSingularities(Collection $rows, string $sport): array
    {
        $actives = [];
        foreach ($rows as $row) {
            $streak = trim((string) ($row->streak ?? ''));
            $role = trim((string) ($row->role ?? ''));
            $tc = trim((string) ($row->tc ?? ''));
            if ($streak === '' && $role === '') {
                continue;
            }
            $pct = $this->pctValue((string) ($row->pct ?? ''));
            // Prefer stronger edges for "10-x" style
            if ($pct !== null && $pct < 50 && $pct > 45) {
                continue;
            }
            $label = $role !== '' ? $role : ($tc !== '' ? $tc : 'Active');
            $actives[] = [
                'streak' => $streak !== '' ? $streak : '—',
                'label' => $label,
                'collision_key' => $tc !== '' ? $tc : $label,
                'avg_line' => trim((string) ($row->avg_line ?? '')) ?: '—',
                'avg_ld' => trim((string) ($row->avg_ld ?? '')) ?: '—',
                'pct' => $pct,
                'rhythm' => $this->rhythmFromStreak($streak !== '' ? $streak : '—', $pct),
            ];
        }

        usort($actives, static function ($a, $b) {
            return ($b['pct'] ?? 0) <=> ($a['pct'] ?? 0);
        });

        return array_slice($actives, 0, 8);
    }

    private function rhythmFromStreak(string $streak, ?float $pct): string
    {
        $wl = $this->wlPctFromStreak($streak);
        $p = $pct !== null ? ($pct > 1 ? $pct / 100 : $pct) : $wl;
        if ($p === null) {
            return 'mid';
        }
        if ($p >= 0.7) {
            return 'in_rhythm';
        }
        if ($p <= 0.35) {
            return 'cold';
        }

        return 'mid';
    }

    /**
     * @param  list<array<string, mixed>>  $teams
     * @return list<array{name:string,teams:list}>
     */
    private function groupTeamsForBoard(array $teams, string $sport): array
    {
        if ($teams === []) {
            return [];
        }

        $buckets = [
            'Premium · Hot' => [],
            'On Deck' => [],
            'Playdough' => [],
            'Misc · Conflict' => [],
        ];

        foreach ($teams as $team) {
            $tone = (string) ($team['tone'] ?? 'watch');
            $conv = $team['conviction'];
            if ($tone === 'elite' || $tone === 'strong') {
                $buckets['Premium · Hot'][] = $team;
            } elseif ($tone === 'lean') {
                $buckets['On Deck'][] = $team;
            } elseif ($conv !== null && abs((int) $conv) <= 1) {
                $buckets['Misc · Conflict'][] = $team;
            } else {
                $buckets['Playdough'][] = $team;
            }
        }

        $groups = [];
        foreach ($buckets as $name => $list) {
            if ($list === []) {
                continue;
            }
            $groups[] = ['name' => $name, 'teams' => $list];
        }

        if ($groups === []) {
            $groups[] = ['name' => strtoupper($sport) . ' Slate', 'teams' => $teams];
        }

        return $groups;
    }

    /**
     * @param  Collection<int, mixed>  $list
     */
    private function pickRow(Collection $list, string $tc, ?string $roleContains = null): mixed
    {
        $tcLower = strtolower($tc);

        return $list->first(function ($row) use ($tcLower, $roleContains) {
            if (strtolower((string) ($row->tc ?? '')) !== $tcLower) {
                return false;
            }
            if ($roleContains === null) {
                return true;
            }

            return stripos((string) ($row->role ?? ''), $roleContains) !== false;
        });
    }

    /**
     * @param  Collection<int, mixed>  $list
     */
    private function pickGameRow(Collection $list, bool $preferGameOne): mixed
    {
        $gameRows = $list->filter(static fn ($row) => strtolower((string) ($row->tc ?? '')) === 'game');
        if ($gameRows->isEmpty()) {
            return null;
        }
        if ($preferGameOne) {
            $one = $gameRows->first(static fn ($row) => stripos((string) ($row->role ?? ''), 'Game 1') !== false);

            return $one ?? $gameRows->first();
        }

        return $gameRows->first(static fn ($row) => stripos((string) ($row->role ?? ''), 'Game 1') === false)
            ?? $gameRows->first();
    }

    private function nz(mixed $v): string
    {
        $s = trim((string) ($v ?? ''));

        return $s !== '' ? $s : '—';
    }

    private function displayLine(string $raw): string
    {
        $raw = trim($raw);
        if ($raw === '' || strtoupper($raw) === 'Z') {
            return '—';
        }

        return $raw;
    }

    private function displayStreak(mixed $row, bool $withRole = false): string
    {
        if (! $row) {
            return '—';
        }
        $streak = trim((string) ($row->streak ?? ''));
        $role = trim((string) ($row->role ?? ''));
        if ($streak === '' && $role === '') {
            return '—';
        }
        if ($withRole && $role !== '' && $streak !== '') {
            return $streak . ' ' . $role;
        }
        if ($streak !== '') {
            return $streak;
        }

        return $role !== '' ? $role : '—';
    }

    private function displayMisc(mixed $row): string
    {
        if (! $row) {
            return '—';
        }
        $streak = trim((string) ($row->streak ?? ''));
        $role = trim((string) ($row->role ?? ''));
        if ($streak !== '' && $role !== '') {
            return $streak . ' ' . $role;
        }

        return $streak !== '' ? $streak : ($role !== '' ? $role : '—');
    }

    private function pipeStreak(mixed $a, mixed $b): string
    {
        $left = $this->displayStreak($a);
        $right = $this->displayStreak($b);
        if ($left === '—' && $right === '—') {
            return '—';
        }
        if ($right === '—') {
            return $left;
        }
        if ($left === '—') {
            return $right;
        }

        return $left . ' | ' . $right;
    }

    private function pctValue(string $raw): ?float
    {
        $raw = trim(str_replace(['%', ','], '', $raw));
        if ($raw === '' || ! is_numeric($raw)) {
            return null;
        }

        return (float) $raw;
    }

    private function toneFromPct(?float $pct): string
    {
        if ($pct === null) {
            return 'watch';
        }
        if ($pct >= 54) {
            return 'elite';
        }
        if ($pct >= 52) {
            return 'strong';
        }
        if ($pct >= 50) {
            return 'lean';
        }

        return 'watch';
    }

    private function rowClassFromTone(string $tone, ?int $conviction): string
    {
        if ($tone === 'elite') {
            return 'row-green';
        }
        if ($tone === 'strong') {
            return 'row-orange';
        }
        if ($tone === 'lean') {
            return 'row-cream';
        }
        if ($conviction !== null && abs($conviction) <= 1) {
            return 'row-grey';
        }

        return 'row-off';
    }

    /**
     * PCT → Good / Bad / Ugly / Misc (MLB $Moves chrome; Misc ≈ Dirty White Balls).
     *
     * @param  list<array<string, mixed>>  $premium
     * @return array{good:list,bad:list,ugly:list,misc:list,free_hook:list,locked:bool}
     */
    private function groupSmoves(array $premium, bool $isPaid, string $sport): array
    {
        $good = [];
        $bad = [];
        $ugly = [];
        $misc = [];

        foreach ($premium as $row) {
            $enriched = $this->enrichSmovesRow($row, $sport);
            $tone = (string) ($enriched['grade_tone'] ?? 'watch');
            if ($tone === 'elite') {
                $good[] = $enriched;
            } elseif ($tone === 'strong') {
                $bad[] = $enriched;
            } elseif ($tone === 'lean') {
                $misc[] = $enriched;
            } else {
                $ugly[] = $enriched;
            }
        }

        $byPct = static function (array $a, array $b): int {
            return ($b['pct_value'] ?? 0) <=> ($a['pct_value'] ?? 0);
        };
        usort($good, $byPct);
        usort($bad, $byPct);
        usort($ugly, $byPct);
        usort($misc, $byPct);

        return [
            'good' => $good,
            'bad' => $bad,
            'ugly' => $ugly,
            'misc' => $misc,
            'free_hook' => array_slice($misc, 0, 9),
            'locked' => ! $isPaid,
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    private function enrichSmovesRow(array $row, string $sport): array
    {
        $team = trim((string) ($row['team'] ?? ''));
        if ($team !== '' && empty($row['logo_url'])) {
            $row['logo_url'] = $this->logos->url($sport, $team);
        }
        if ($team !== '' && empty($row['team_short'])) {
            $row['team_short'] = Str::limit($team, 14, '');
        }
        if (! isset($row['pct_value']) || $row['pct_value'] === null || $row['pct_value'] === '') {
            $row['pct_value'] = $this->pctValue((string) ($row['pct'] ?? ''));
        }

        return $row;
    }
}
