<?php

namespace App\Services\TwoMinutesOverall;

use App\Repositories\TwoMinutesOverall\TwoMinutesOverallRepository;
use App\Services\TwoMinsAdmin\TwoMinsLedgerService;
use Carbon\Carbon;
use RuntimeException;

/**
 * Public ledger surface for /twominutes_overall — search, verify and edit W-L.
 */
class TwoMinutesOverallService
{
    /** @var array<int, string> */
    public const SPORTS = ['NBA', 'NFL', 'NCAAF', 'NCAAB', 'MLB'];

    /** Marc wager types — ATS · OU · SU. @var array<int, string> */
    public const TYPES = ['ATS', 'OU', 'SU'];

    public function __construct(
        private TwoMinutesOverallRepository $repository,
        private TwoMinsLedgerService $ledger
    ) {}

    public function index(?string $sport = null, ?int $season = null, ?string $type = null): array
    {
        $sport = $this->normaliseSportFilter($sport);
        $type = $this->normaliseTypeFilter($type);
        $summary = $this->repository->summary(
            $sport === 'all' ? null : $sport,
            $season,
            $type === 'all' ? null : $type
        );

        return [
            'entries' => $this->repository->list(
                $sport === 'all' ? null : $sport,
                $season,
                $type === 'all' ? null : $type
            )
                ->map(fn ($row) => $this->formatEntry($row))
                ->values()
                ->all(),
            'summary' => $this->formatSummary($summary),
            'default_sport' => $this->repository->defaultSport() ?? 'all',
            'seasons' => $this->repository->seasons(),
            'sports' => self::SPORTS,
            'types' => self::TYPES,
            'filters' => [
                'sport' => $sport,
                'season' => $season,
                'type' => $type,
            ],
        ];
    }

    public function show(int $id): array
    {
        $row = $this->repository->find($id);

        if (! $row) {
            throw new RuntimeException('Ledger entry not found.');
        }

        return $this->formatEntry($row);
    }

    public function store(array $data): array
    {
        $row = $this->ledger->create([
            'date' => $data['date'],
            'win' => $data['win'],
            'loss' => $data['loss'],
            'profit' => $data['profit'],
            'sport_name' => $data['sport_name'],
            'wager_type' => $data['wager_type'] ?? 'ATS',
        ]);

        return $this->formatEntry($row);
    }

    public function update(int $id, array $data): array
    {
        $row = $this->ledger->update($id, [
            'date' => $data['date'],
            'win' => $data['win'],
            'loss' => $data['loss'],
            'profit' => $data['profit'],
            'sport_name' => $data['sport_name'],
            'wager_type' => $data['wager_type'] ?? 'ATS',
        ]);

        return $this->formatEntry($row);
    }

    public function destroy(int $id): void
    {
        $this->ledger->delete($id);
    }

    public function defaultSport(): array
    {
        return [
            'sport' => $this->repository->defaultSport() ?? 'all',
            'options' => array_merge(['all'], self::SPORTS),
        ];
    }

    public function saveDefaultSport(?string $sport): array
    {
        $sport = $this->normaliseSportFilter($sport);
        $this->repository->setDefaultSport($sport === 'all' ? null : $sport);

        return $this->defaultSport();
    }

    private function formatEntry(object $row): array
    {
        $profit = (int) ($row->profit ?? 0);
        $wagerType = strtoupper((string) ($row->wager_type ?? 'ATS')) ?: 'ATS';
        if (! in_array($wagerType, self::TYPES, true)) {
            $wagerType = 'ATS';
        }

        return [
            'id' => (int) $row->id,
            'date' => $row->date,
            'date_label' => $row->date ? Carbon::parse($row->date)->format('m/d/Y') : '—',
            'win' => (int) ($row->win ?? 0),
            'loss' => (int) ($row->loss ?? 0),
            'profit' => $profit,
            'profit_display' => $this->formatProfit($profit),
            'sport_name' => (string) ($row->sport_name ?? ''),
            'sport_label' => $row->sport_name ? (string) $row->sport_name : '—',
            'wager_type' => $wagerType,
            'type_label' => $wagerType,
            'is_default' => (int) ($row->default ?? 0) === 1,
            'season_year' => $row->season_year ? (int) $row->season_year : null,
        ];
    }

    /**
     * @param array{win: int, loss: int, profit: int, entries: int} $summary
     */
    private function formatSummary(array $summary): array
    {
        $decided = $summary['win'] + $summary['loss'];

        return [
            'win' => $summary['win'],
            'loss' => $summary['loss'],
            'profit' => $summary['profit'],
            'profit_display' => $this->formatProfit($summary['profit']),
            'entries' => $summary['entries'],
            'hit_rate' => $decided > 0 ? round($summary['win'] / $decided * 100, 1) : 0,
        ];
    }

    private function formatProfit(int $profit): string
    {
        $sign = $profit > 0 ? '+$' : ($profit < 0 ? '-$' : '$');

        return $sign . number_format(abs($profit));
    }

    private function normaliseSportFilter(?string $sport): string
    {
        if (! $sport || $sport === 'all') {
            return 'all';
        }

        return in_array($sport, self::SPORTS, true) ? $sport : 'all';
    }

    private function normaliseTypeFilter(?string $type): string
    {
        if (! $type || $type === 'all') {
            return 'all';
        }

        $type = strtoupper(trim($type));

        return in_array($type, self::TYPES, true) ? $type : 'all';
    }
}
