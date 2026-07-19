<?php

namespace App\Services\Bobo;

use App\Repositories\Bobo\BoboRepository;
use Carbon\Carbon;
use InvalidArgumentException;
use Throwable;

class BoboService
{
    public function __construct(
        private readonly BoboRepository $repository
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function buildPage(): array
    {
        return $this->repository->pageMeta();
    }

    /**
     * @param  array{sport: string, date: string, markets: list<string>}  $input
     * @return array{text: string, sport: string, date: string, markets: list<string>, rows: int}
     */
    public function generate(array $input): array
    {
        $sport = strtoupper(trim((string) ($input['sport'] ?? '')));
        $date = trim((string) ($input['date'] ?? ''));
        $markets = array_values(array_unique(array_filter(array_map('strval', $input['markets'] ?? []))));

        $sports = config('bobo.sports', []);
        if (! isset($sports[$sport])) {
            throw new InvalidArgumentException('Select NBA or WNBA.');
        }
        if ($date === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new InvalidArgumentException('Select a valid date.');
        }
        if ($markets === []) {
            throw new InvalidArgumentException('Select at least one market: Pts only and/or Pts + Ast + Reb.');
        }

        $allowed = ['pts', 'pra'];
        foreach ($markets as $marketKey) {
            if (! in_array($marketKey, $allowed, true) || ! isset($sports[$sport]['markets'][$marketKey])) {
                throw new InvalidArgumentException('Invalid market selection.');
            }
        }

        $dayName = strtoupper(Carbon::parse($date)->format('l'));
        $brand = (string) config('bobo.brand', 'bobos');
        $sections = [];
        $rowCount = 0;

        foreach ($markets as $marketKey) {
            $marketCfg = $sports[$sport]['markets'][$marketKey];
            $marketId = (string) ($marketCfg['id_combo'] ?? $marketCfg['id']);
            $targetMarketId = (int) $marketCfg['id'];
            $propSuffix = (string) $marketCfg['prop_suffix'];
            $sectionLabel = (string) $marketCfg['label'];

            try {
                $query = [
                    'sport' => $sport,
                    'market_id' => $marketId,
                    'date' => $date,
                ];

                // Past dates are closed on BettingPros — upcoming returns empty.
                if ($this->isTodayOrFuture($date)) {
                    $query['event_status'] = 'upcoming';
                }

                $payload = $this->repository->fetchAllProps($query);
            } catch (Throwable $e) {
                throw new InvalidArgumentException($e->getMessage(), 0, $e);
            }

            $rows = $this->mapProps($payload['props'], $targetMarketId, $propSuffix);
            $rowCount += count($rows);
            $sections[] = $this->formatSection($dayName, $brand, $sport, $sectionLabel, $rows);
        }

        return [
            'text' => implode("\n\n", $sections),
            'sport' => $sport,
            'date' => $date,
            'markets' => $markets,
            'rows' => $rowCount,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $props
     * @return list<array{player: string, prop: string, proj: float, diff: float}>
     */
    private function mapProps(array $props, int $targetMarketId, string $propSuffix): array
    {
        $rows = [];

        foreach ($props as $prop) {
            $marketId = (int) ($prop['market_id'] ?? 0);
            if ($marketId !== $targetMarketId) {
                continue;
            }

            $player = trim((string) ($prop['participant']['name'] ?? ''));
            if ($player === '') {
                continue;
            }

            $line = $prop['over']['consensus_line'] ?? $prop['over']['line'] ?? $prop['under']['line'] ?? null;
            if ($line === null || $line === '') {
                continue;
            }

            $proj = $prop['projection']['value'] ?? null;
            $diff = $prop['projection']['diff'] ?? null;
            if ($proj === null || $diff === null) {
                continue;
            }

            $rows[] = [
                'player' => $player,
                'prop' => $this->formatOneDecimal((float) $line).' '.$propSuffix,
                'proj' => (float) $proj,
                'diff' => (float) $diff,
            ];
        }

        usort($rows, static function (array $a, array $b): int {
            $cmp = abs($b['diff']) <=> abs($a['diff']);
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcasecmp($a['player'], $b['player']);
        });

        return $rows;
    }

    /**
     * @param  list<array{player: string, prop: string, proj: float, diff: float}>  $rows
     */
    private function formatSection(string $dayName, string $brand, string $sport, string $sectionLabel, array $rows): string
    {
        $divider = str_repeat('-', 78);
        $lines = [];
        $lines[] = $dayName.'  '.$brand;
        $lines[] = $sport.' '.$sectionLabel;
        $lines[] = sprintf('%-28s%-28s%-8s%s', 'Player', 'Prop', 'Proj.', 'Proj. Diff');
        $lines[] = $divider;

        if ($rows === []) {
            $lines[] = 'No props found for this date.';
            $lines[] = $divider;

            return implode("\n", $lines);
        }

        foreach ($rows as $row) {
            $lines[] = sprintf(
                '%-28s%-28s%-8s%s',
                $this->clip($row['player'], 28),
                $this->clip($row['prop'], 28),
                $this->formatOneDecimal($row['proj']),
                $this->formatDiff($row['diff'])
            );
        }

        $lines[] = $divider;

        return implode("\n", $lines);
    }

    private function isTodayOrFuture(string $date): bool
    {
        $selected = Carbon::parse($date, 'America/New_York')->startOfDay();
        $today = Carbon::now('America/New_York')->startOfDay();

        return $selected->greaterThanOrEqualTo($today);
    }

    private function formatOneDecimal(float $value): string
    {
        return number_format($value, 1, '.', '');
    }

    private function formatDiff(float $diff): string
    {
        $rounded = round($diff, 1);
        if (abs($rounded) < 0.05) {
            return '0.0';
        }

        $body = number_format(abs($rounded), 1, '.', '');

        return $rounded > 0 ? '+'.$body : '-'.$body;
    }

    private function clip(string $value, int $width): string
    {
        if (mb_strlen($value) <= $width) {
            return $value;
        }

        return mb_substr($value, 0, max(1, $width - 1)).'…';
    }
}
