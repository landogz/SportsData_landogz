<?php

namespace App\Services\Insidescore;

class InmateExchangeWeeklyService
{
    public function __construct(
        private InmateExchangeExportService $export
    ) {}

    /**
     * NFL + CFB Weekly Updates for inmate automation (Bowl excluded).
     * Same Tue–Mon window as /insidescore/inmate-exchange Weekly buttons.
     *
     * @param  list<string>|null  $leagues  Optional filter: NFL, NCAAFB/CFB
     * @return array{
     *   week_start: string,
     *   week_end: string,
     *   week_dates: list<string>,
     *   updates: list<array{league: string, label: string, date: string, file: string, url: string, filename: string, empty: bool, dates: list<string>, week_start: string, week_end: string}>
     * }
     */
    public function generate(?array $leagues = null): array
    {
        $this->export->resetCache();
        $payload = $this->export->exportWeeklyUpdates($leagues);

        $updates = [];
        foreach ($payload['updates'] as $row) {
            $updates[] = [
                'league' => $row['league'],
                'label' => $row['label'],
                'date' => $row['date'],
                'dates' => $row['dates'],
                'week_start' => $row['week_start'],
                'week_end' => $row['week_end'],
                'empty' => $row['empty'],
                'filename' => $row['filename'],
                'file' => $row['file'],
                'url' => $row['url'],
            ];
        }

        return [
            'week_start' => $payload['week_start'],
            'week_end' => $payload['week_end'],
            'week_dates' => $payload['week_dates'],
            'updates' => $updates,
        ];
    }
}
