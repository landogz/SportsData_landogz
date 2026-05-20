<?php

namespace App\Services\Wnba4Core;

use App\Http\Controllers\OddsController;
use App\Services\WnbaTeamService;
use Carbon\Carbon;

class Wnba4CoreOddsService
{
    public function __construct(
        protected OddsController $oddsController,
        protected WnbaTeamService $teamService,
        protected Wnba4CoreGradingService $grading
    ) {
    }

    /**
     * WNBA odds rows keyed by 4 Core team key (today / selected date).
     *
     * @return array<string, array{line: string, foe_key: ?string, foe_abbr: ?string, foe_logo: ?string, game_date: string, status: ?string, status_image: ?string}>
     */
    public function linesForDate(?string $date = null): array
    {
        $date = $date ?? Carbon::now('America/New_York')->toDateString();
        $now = Carbon::now('America/New_York');
        $selected = Carbon::parse($date, 'America/New_York')->startOfDay();
        $includeFinalScore = $selected->lt($now->copy()->startOfDay())
            || ($now->hour >= 1 && $now->hour < 6);

        [$pairs] = $this->oddsController->getFilteredOddsPairsForInmateExchange(
            'WNBA',
            $date,
            158,
            $includeFinalScore
        );

        $byKey = [];
        $logoByKey = [];
        foreach ($this->teamService->franchisesForBoard() as $franchise) {
            $logoByKey[$franchise['key']] = $franchise['logo'] ?? null;
        }

        foreach ($pairs as $pair) {
            if (count($pair) < 2) {
                continue;
            }

            foreach ($pair as $row) {
                $key = $this->teamService->keyFromTeamName((string) ($row->team_name ?? ''));
                if ($key === null) {
                    continue;
                }

                $other = $this->otherRow($row, $pair);
                $foeKey = $this->teamService->keyFromTeamName((string) ($other->team_name ?? ''));
                $foeAbbr = $foeKey
                    ? ($this->teamService->abbrevByKey()[$foeKey] ?? null)
                    : strtoupper(substr(preg_replace('/[^A-Za-z]/', '', (string) ($other->team_name ?? '')), 0, 3));

                $status = $this->grading->statusFromOddsRow($row);

                $byKey[$key] = [
                    'line' => $this->formatCurrentLine($row),
                    'foe_key' => $foeKey,
                    'foe_abbr' => $foeAbbr,
                    'foe_logo' => $foeKey ? ($logoByKey[$foeKey] ?? null) : null,
                    'game_date' => $date,
                    'status' => $status,
                    'status_image' => $this->grading->statusImage($status),
                ];
            }
        }

        return $byKey;
    }

    protected function otherRow(object $row, array $pair): object
    {
        foreach ($pair as $candidate) {
            if ($candidate !== $row) {
                return $candidate;
            }
        }

        return $pair[0];
    }

    /** Current column (same as Inmate Exchange / odds details). */
    protected function formatCurrentLine(object $row): string
    {
        $stripO = static fn ($v) => is_string($v) ? preg_replace('/^[ou]/i', '', $v) : $v;

        if (is_numeric($row->game ?? null) && (float) $row->game > 0) {
            $current = $row->ov_un ?? '';
        } else {
            $current = $row->game ?? '';
        }

        if ($current === null || $current === '' || $current === 'N/A') {
            $ml = $row->money_line ?? null;
            if ($ml !== null && $ml !== '' && $ml !== 'N/A') {
                return (string) $ml;
            }

            return '';
        }

        return (string) $stripO($current);
    }
}
