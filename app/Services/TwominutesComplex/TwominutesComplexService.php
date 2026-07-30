<?php

namespace App\Services\TwominutesComplex;

use App\Repositories\TwominutesComplex\TwominutesComplexRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class TwominutesComplexService
{
    /** @var array<string, array{key: string, label: string, icon: string, db: list<string>}> */
    private const SPORTS = [
        'MLB' => [
            'key' => 'MLB',
            'label' => 'MLB',
            'icon' => '⚾',
            'bg' => '#0f2a0f',
            'db' => ['MLB'],
        ],
        'NBA' => [
            'key' => 'NBA',
            'label' => 'NBA',
            'icon' => '🏀',
            'bg' => '#0f0f2a',
            'db' => ['NBA'],
        ],
        'NFL' => [
            'key' => 'NFL',
            'label' => 'NFL',
            'icon' => '🏈',
            'bg' => '#0f1e0f',
            'db' => ['NFL'],
        ],
        'CBB' => [
            'key' => 'CBB',
            'label' => 'CBB',
            'icon' => '🏀',
            'bg' => '#0f0f1e',
            'db' => ['NCAAB', 'CBB'],
        ],
        'CFB' => [
            'key' => 'CFB',
            'label' => 'CFB',
            'icon' => '🏈',
            'bg' => '#1e0f0f',
            'db' => ['NCAAF', 'CFB'],
        ],
        'ALL' => [
            'key' => 'ALL',
            'label' => 'All Time',
            'icon' => '📊',
            'bg' => '#1a1a1a',
            'db' => [],
        ],
    ];

    public function __construct(
        private TwominutesComplexRepository $repository
    ) {}

    /**
     * @return array{
     *   header: array<string, mixed>,
     *   sports: array<int, array<string, mixed>>,
     *   boards: array<string, array<string, mixed>>,
     *   reference_date: string|null
     * }
     */
    public function build(): array
    {
        $rows = $this->repository->allRows();
        $referenceDate = $this->latestDate($rows);

        $boards = [];
        $sports = [];

        foreach (self::SPORTS as $sportKey => $meta) {
            $scoped = $this->filterBySport($rows, $meta['db'], $sportKey === 'ALL');
            $board = $this->buildBoard($scoped, $referenceDate);
            $boards[$sportKey] = $board;
            $sports[] = [
                'key' => $meta['key'],
                'label' => $meta['label'],
                'icon' => $meta['icon'],
                'bg' => $meta['bg'],
                'rec' => $this->sportTabRec($board, $scoped->isEmpty()),
            ];
        }

        $allBoard = $boards['ALL'];

        return [
            'header' => [
                'season_wl' => $allBoard['season']['wins'] . ' · ' . $allBoard['season']['losses'],
                'last_30_profit' => $allBoard['last_30']['profit'],
                'last_30_wl' => $allBoard['last_30']['wins'] . ' · ' . $allBoard['last_30']['losses'],
                'status' => $referenceDate
                    ? '● Live ' . Carbon::parse($referenceDate)->format('m/d')
                    : '● No data',
                'status_date' => $referenceDate
                    ? Carbon::parse($referenceDate)->format('m/d/Y')
                    : null,
            ],
            'sports' => $sports,
            'boards' => $boards,
            'reference_date' => $referenceDate,
        ];
    }

    /**
     * @param  Collection<int, object>  $rows
     * @param  list<string>  $names
     * @return Collection<int, object>
     */
    private function filterBySport(Collection $rows, array $names, bool $all): Collection
    {
        if ($all) {
            return $rows;
        }

        $want = array_map('strtoupper', $names);

        return $rows->filter(function ($row) use ($want) {
            $name = strtoupper(trim((string) ($row->sport_name ?? '')));

            return $name !== '' && in_array($name, $want, true);
        })->values();
    }

    /**
     * @param  Collection<int, object>  $rows
     */
    private function latestDate(Collection $rows): ?string
    {
        $date = $rows->max('date');
        if (! $date) {
            return null;
        }

        return Carbon::parse((string) $date)->format('Y-m-d');
    }

    /**
     * @param  Collection<int, object>  $rows
     * @return array{
     *   yesterday: array{wins: int|string, losses: int|string, profit: string},
     *   last_7: array{wins: int|string, losses: int|string, profit: string},
     *   last_30: array{wins: int|string, losses: int|string, profit: string},
     *   season: array{wins: int|string, losses: int|string, profit: string},
     *   empty: bool
     * }
     */
    private function buildBoard(Collection $rows, ?string $referenceDate): array
    {
        if ($rows->isEmpty() || ! $referenceDate) {
            return $this->emptyBoard(true);
        }

        $ref = Carbon::parse($referenceDate)->startOfDay();
        $yday = $this->sumWindow($rows, $ref->copy(), $ref->copy());
        $w7 = $this->sumWindow($rows, $ref->copy()->subDays(6), $ref->copy());
        $w30 = $this->sumWindow($rows, $ref->copy()->subDays(29), $ref->copy());
        $season = $this->sumAll($rows);

        return [
            'yesterday' => $this->formatBucket($yday),
            'last_7' => $this->formatBucket($w7),
            'last_30' => $this->formatBucket($w30),
            'season' => $this->formatBucket($season),
            'empty' => false,
        ];
    }

    /**
     * @return array{wins: int, losses: int, profit: int}
     */
    private function sumWindow(Collection $rows, Carbon $from, Carbon $to): array
    {
        $fromStr = $from->format('Y-m-d');
        $toStr = $to->format('Y-m-d');

        $slice = $rows->filter(function ($row) use ($fromStr, $toStr) {
            $d = Carbon::parse((string) $row->date)->format('Y-m-d');

            return $d >= $fromStr && $d <= $toStr;
        });

        return $this->sumAll($slice);
    }

    /**
     * @param  Collection<int, object>  $rows
     * @return array{wins: int, losses: int, profit: int}
     */
    private function sumAll(Collection $rows): array
    {
        $wins = 0;
        $losses = 0;
        $profit = 0;

        foreach ($rows as $row) {
            $wins += (int) ($row->win ?? 0);
            $losses += (int) ($row->loss ?? 0);
            $profit += $this->parseProfit($row->profit ?? 0);
        }

        return compact('wins', 'losses', 'profit');
    }

    private function parseProfit(mixed $raw): int
    {
        if (is_int($raw) || is_float($raw)) {
            return (int) $raw;
        }

        $s = trim((string) $raw);
        if ($s === '' || $s === '—' || strcasecmp($s, 'TBD') === 0) {
            return 0;
        }
        $s = str_replace([',', ' '], '', $s);
        if (! preg_match('/^[+-]?\d+$/', $s)) {
            return (int) $s;
        }

        return (int) $s;
    }

    /**
     * @param  array{wins: int, losses: int, profit: int}  $bucket
     * @return array{wins: int, losses: int, profit: string}
     */
    private function formatBucket(array $bucket): array
    {
        return [
            'wins' => (int) $bucket['wins'],
            'losses' => (int) $bucket['losses'],
            'profit' => $this->formatProfit($bucket['profit']),
        ];
    }

    private function formatProfit(int $profit): string
    {
        if ($profit > 0) {
            return '+' . $profit;
        }

        return (string) $profit;
    }

    /**
     * @param  array{last_30: array{wins: int|string, losses: int|string, profit: string}, empty: bool}  $board
     */
    private function sportTabRec(array $board, bool $empty): string
    {
        if ($empty) {
            return 'No data';
        }

        $w = $board['last_30']['wins'];
        $l = $board['last_30']['losses'];
        $p = $board['last_30']['profit'];

        if ((int) $w === 0 && (int) $l === 0) {
            return 'No plays';
        }

        return $w . '-' . $l . ' · ' . $p;
    }

    /**
     * @return array{
     *   yesterday: array{wins: string, losses: string, profit: string},
     *   last_7: array{wins: string, losses: string, profit: string},
     *   last_30: array{wins: string, losses: string, profit: string},
     *   season: array{wins: string, losses: string, profit: string},
     *   empty: bool
     * }
     */
    private function emptyBoard(bool $empty): array
    {
        $dash = ['wins' => '—', 'losses' => '—', 'profit' => '—'];

        return [
            'yesterday' => $dash,
            'last_7' => $dash,
            'last_30' => $dash,
            'season' => $dash,
            'empty' => $empty,
        ];
    }
}
