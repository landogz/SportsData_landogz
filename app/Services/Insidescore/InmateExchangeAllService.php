<?php

namespace App\Services\Insidescore;

use Carbon\Carbon;

class InmateExchangeAllService
{
    public function __construct(
        private InmateExchangeExportService $export
    ) {}

    /**
     * Generate All leagues (same as /insidescore/inmate-exchange All) and
     * return the history-friendly payload: date + file.
     *
     * @return array{date: string, file: string, url: string, filename: string, empty: bool, dates: list<string>, early_morning_window: bool, evening_tomorrow_window: bool}
     */
    public function generate(?string $date = null): array
    {
        $date = Carbon::parse(
            $date ?: Carbon::now('America/New_York')->toDateString(),
            'America/New_York'
        )->toDateString();

        $this->export->resetCache();
        $result = $this->export->exportAll($date);

        return [
            'date' => $result['date'],
            'file' => $result['file'],
            'url' => $result['url'],
            'filename' => $result['filename'],
            'empty' => $result['empty'],
            'dates' => $result['dates'],
            'early_morning_window' => $result['early_morning_window'],
            'evening_tomorrow_window' => $result['evening_tomorrow_window'],
        ];
    }

    /**
     * @return list<array{date: string, file: string, url: string, filename: string}>
     */
    public function history(): array
    {
        return $this->export->listAllHistory();
    }
}
