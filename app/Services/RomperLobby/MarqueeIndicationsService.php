<?php

namespace App\Services\RomperLobby;

use App\Models\RomperMarqueeIndication;
use App\Repositories\RomperLobby\MarqueeIndicationsRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MarqueeIndicationsService
{
    public function __construct(
        private MarqueeIndicationsRepository $repository
    ) {}

    /**
     * Friday–Thursday week in America/New_York.
     *
     * @return array{week_start: Carbon, week_end: Carbon}
     */
    public function resolveWeek(?string $weekStart = null): array
    {
        $tz = 'America/New_York';

        if ($weekStart) {
            $start = Carbon::parse($weekStart, $tz)->startOfDay();
        } else {
            $start = Carbon::now($tz)->startOfDay();
        }

        // Snap to Friday of this sports week.
        // Carbon: 5 = Friday. If today is Fri–Thu cycle, go back to most recent Friday.
        while ((int) $start->dayOfWeek !== Carbon::FRIDAY) {
            $start->subDay();
        }

        $end = $start->copy()->addDays(6); // Friday → Thursday

        return [
            'week_start' => $start,
            'week_end' => $end,
        ];
    }

    /**
     * @return array{
     *   week_start: string,
     *   week_end: string,
     *   week_label: string,
     *   rows: array<int, array<string, mixed>>,
     *   kpis: array<string, mixed>
     * }
     */
    public function weekBoard(?string $weekStart = null): array
    {
        $week = $this->resolveWeek($weekStart);
        $rows = $this->repository->forDateRange($week['week_start'], $week['week_end']);
        $kpis = $this->aggregate($rows);

        return [
            'week_start' => $week['week_start']->toDateString(),
            'week_end' => $week['week_end']->toDateString(),
            'week_label' => $week['week_start']->format('M j') . ' – ' . $week['week_end']->format('M j, Y') . ' (ET)',
            'rows' => $rows->map(fn (RomperMarqueeIndication $r) => $this->present($r))->values()->all(),
            'kpis' => $kpis,
        ];
    }

    /**
     * Current Fri–Thu week KPIs for public lobby.
     * If this week has no picks yet, fall back to the most recent week that does.
     *
     * @return array<string, mixed>
     */
    public function lobbyKpis(): array
    {
        $board = $this->weekBoard(null);

        if ((int) ($board['kpis']['pick_count'] ?? 0) === 0) {
            $latest = $this->repository->latestGameDate();
            if ($latest) {
                $board = $this->weekBoard($latest);
            }
        }

        return array_merge($board['kpis'], [
            'week_start' => $board['week_start'],
            'week_end' => $board['week_end'],
            'week_label' => $board['week_label'],
        ]);
    }

    public function create(array $input): array
    {
        $row = $this->repository->create($this->normalizeInput($input));

        return $this->present($row);
    }

    public function update(string $uuid, array $input): ?array
    {
        $row = $this->repository->findByUuid($uuid);
        if (! $row) {
            return null;
        }

        $row = $this->repository->update($row, $this->normalizeInput($input, $row));

        return $this->present($row);
    }

    public function delete(string $uuid): bool
    {
        $row = $this->repository->findByUuid($uuid);
        if (! $row) {
            return false;
        }

        return $this->repository->delete($row);
    }

    /**
     * @param  Collection<int, RomperMarqueeIndication>  $rows
     * @return array<string, mixed>
     */
    public function aggregate(Collection $rows): array
    {
        $riskSum = 0.0;
        $potentialSum = 0.0;
        $actualSum = 0.0;
        $actualCount = 0;
        $pickCount = $rows->count();

        foreach ($rows as $row) {
            $riskSum += (float) $row->risk;
            $potentialSum += (float) $row->potential;
            if ($row->actual !== null && $row->actual_note === null) {
                $actualSum += (float) $row->actual;
                $actualCount++;
            } elseif ($row->actual !== null && is_numeric($row->actual)) {
                // numeric actual even if note present
                $actualSum += (float) $row->actual;
                $actualCount++;
            }
        }

        // Excel stores risk as negative stake; abs for display "risked".
        $riskAbs = abs($riskSum);
        $roi = $riskAbs > 0.00001 ? round(($actualSum / $riskAbs) * 100, 1) : 0.0;

        return [
            'risk' => $riskSum,
            'risk_abs' => $riskAbs,
            'risk_display' => '$' . $this->formatMoney($riskAbs),
            'potential' => $potentialSum,
            'potential_display' => '$' . $this->formatMoney($potentialSum),
            'actual' => $actualSum,
            'actual_display' => $this->formatSignedMoney($actualSum),
            'roi' => $roi,
            'roi_display' => $this->formatSignedPercent($roi),
            'pick_count' => $pickCount,
            'graded_count' => $actualCount,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function present(RomperMarqueeIndication $row): array
    {
        return [
            'uuid' => $row->uuid,
            'game_date' => $row->game_date?->toDateString(),
            'slot' => strtoupper((string) $row->slot),
            'capper' => $row->capper,
            'play' => $row->play,
            'risk' => (float) $row->risk,
            'potential' => (float) $row->potential,
            'actual' => $row->actual !== null ? (float) $row->actual : null,
            'actual_note' => $row->actual_note,
            'is_win' => $row->is_win,
            'is_loss' => $row->is_loss,
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    private function normalizeInput(array $input, ?RomperMarqueeIndication $existing = null): array
    {
        $slot = strtoupper(trim((string) ($input['slot'] ?? $existing?->slot ?? '1')));
        if (! in_array($slot, ['F', '1', '2', '3', '4'], true)) {
            $slot = '1';
        }

        $actualRaw = $input['actual'] ?? null;
        $actualNote = null;
        $actual = null;

        if (array_key_exists('actual', $input) || array_key_exists('actual_note', $input)) {
            $noteIn = trim((string) ($input['actual_note'] ?? ''));
            if ($noteIn !== '') {
                $actualNote = $noteIn;
                $actual = is_numeric($actualRaw) ? (float) $actualRaw : null;
            } elseif ($actualRaw === null || $actualRaw === '') {
                $actual = null;
                $actualNote = null;
            } elseif (is_numeric($actualRaw)) {
                $actual = (float) $actualRaw;
                $actualNote = null;
            } else {
                $actualNote = trim((string) $actualRaw);
                $actual = null;
            }
        } else {
            $actual = $existing?->actual;
            $actualNote = $existing?->actual_note;
        }

        $isWin = array_key_exists('is_win', $input) ? $this->toBoolOrNull($input['is_win']) : $existing?->is_win;
        $isLoss = array_key_exists('is_loss', $input) ? $this->toBoolOrNull($input['is_loss']) : $existing?->is_loss;

        // Infer win/loss from numeric actual vs risk when not provided.
        if ($isWin === null && $isLoss === null && $actual !== null && $actualNote === null) {
            if ($actual > 0) {
                $isWin = true;
                $isLoss = false;
            } elseif ($actual < 0) {
                $isWin = false;
                $isLoss = true;
            }
        }

        return [
            'game_date' => Carbon::parse((string) ($input['game_date'] ?? $existing?->game_date))->toDateString(),
            'slot' => $slot,
            'capper' => trim((string) ($input['capper'] ?? $existing?->capper ?? '')),
            'play' => trim((string) ($input['play'] ?? $existing?->play ?? '')),
            'risk' => (float) ($input['risk'] ?? $existing?->risk ?? 0),
            'potential' => (float) ($input['potential'] ?? $existing?->potential ?? 0),
            'actual' => $actual,
            'actual_note' => $actualNote,
            'is_win' => $isWin,
            'is_loss' => $isLoss,
        ];
    }

    private function toBoolOrNull($value): ?bool
    {
        if ($value === null || $value === '') {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    }

    private function formatMoney(float $n): string
    {
        if (abs($n - round($n)) < 0.001) {
            return number_format((int) round($n));
        }

        return number_format($n, 2);
    }

    private function formatSignedMoney(float $n): string
    {
        $sign = $n > 0 ? '+' : ($n < 0 ? '-' : '');
        return $sign . '$' . $this->formatMoney(abs($n));
    }

    private function formatSignedPercent(float $n): string
    {
        $sign = $n > 0 ? '+' : ($n < 0 ? '-' : '');

        return $sign . number_format(abs($n), 1) . '%';
    }
}
