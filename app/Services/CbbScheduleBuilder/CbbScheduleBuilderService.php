<?php

namespace App\Services\CbbScheduleBuilder;

use App\Repositories\CbbScheduleBuilder\CbbScheduleBuilderRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class CbbScheduleBuilderService
{
    public function __construct(
        private CbbScheduleBuilderRepository $repository,
        private MarcDumpParser $marcDumpParser,
        private DianaMsgParser $dianaMsgParser,
        private EspnCbbEnricher $espnCbbEnricher,
        private EspnCbbScheduleBuilder $espnCbbScheduleBuilder,
    ) {}

    /** @return array{conferences: list<string>, default_conferences: list<string>, season_start: string, max_range_days_with_odds: int} */
    public function meta(): array
    {
        $m = $this->repository->meta();

        return [
            'conferences' => $m['conferences'],
            'default_conferences' => $m['default_conferences'],
            'season_start' => (string) config('cbb_schedule_builder.season_start', '2026-11-01'),
            'max_range_days_with_odds' => (int) config('cbb_schedule_builder.max_range_days_with_odds', 3),
        ];
    }

    /** Server-side limit: ESPN lines cost one call per game, so only short ranges may include them. */
    private function assertRangeAllowed(string $from, string $to, bool $withOdds): void
    {
        $max = (int) config('cbb_schedule_builder.max_range_days_with_odds', 3);
        if (! $withOdds || $max < 1) {
            return;
        }
        $a = Carbon::createFromFormat('Ymd', ScheduleRowHelper::dateToYmd($from));
        $b = Carbon::createFromFormat('Ymd', ScheduleRowHelper::dateToYmd($to));
        $days = (int) $a->startOfDay()->diffInDays($b->startOfDay(), true) + 1;
        if ($days > $max) {
            throw new \InvalidArgumentException(
                "ESPN lines are limited to {$max} days per request. Shorten the range or untick Include ESPN lines."
            );
        }
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>, mode: string, date?: string, date_from?: string, date_to?: string}
     */
    public function preview(
        array $files,
        array $conferences,
        bool $fillEspn,
        string $source = 'upload',
        ?string $date = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        bool $withOdds = true
    ): array {
        $built = $this->buildRows($files, $conferences, $fillEspn, $source, $date, $dateFrom, $dateTo, $withOdds);

        return [
            'rows' => array_map(
                static fn (array $r) => ScheduleRowHelper::toExportRow($r),
                $built['rows']
            ),
            'counts' => $built['counts'],
            'mode' => $built['mode'],
            'date' => $built['date'] ?? null,
            'date_from' => $built['date_from'] ?? null,
            'date_to' => $built['date_to'] ?? null,
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     * @return array{body: string, filename: string, content_type: string}
     */
    public function export(
        array $files,
        array $conferences,
        bool $fillEspn,
        string $source = 'upload',
        ?string $date = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        bool $withOdds = true
    ): array {
        $source = strtolower(trim($source)) ?: 'upload';

        if ($source === 'espn' && $dateFrom && $dateTo && ! $date) {
            return $this->exportRangeZip($dateFrom, $dateTo, $conferences, $withOdds);
        }

        $built = $this->buildRows($files, $conferences, $fillEspn, $source, $date, $dateFrom, $dateTo, $withOdds);
        $tsv = $this->rowsToTsv($built['rows']);

        $filename = 'cbb_schedule_export.txt';
        if ($source === 'espn' && ! empty($built['date'])) {
            $ymd = ScheduleRowHelper::dateToYmd((string) $built['date']);
            $filename = $ymd !== '' ? 'CBB_'.$ymd.'_schedule.txt' : $filename;
        } elseif ($files !== []) {
            $filename = $this->filenameFromUploads($files);
        }

        return [
            'body' => $tsv,
            'filename' => $filename,
            'content_type' => 'text/tab-separated-values; charset=UTF-8',
        ];
    }

    /**
     * @param  list<string>  $conferences
     * @return array{body: string, filename: string, content_type: string}
     */
    private function exportRangeZip(string $dateFrom, string $dateTo, array $conferences, bool $withOdds): array
    {
        $teams = $this->repository->loadTeams();
        $from = ScheduleRowHelper::normalizeDate($dateFrom);
        $to = ScheduleRowHelper::normalizeDate($dateTo);
        $this->assertRangeAllowed($from, $to, $withOdds);
        $range = $this->espnCbbScheduleBuilder->buildRange($from, $to, $teams, $withOdds);

        $tmp = tempnam(sys_get_temp_dir(), 'csb_zip_');
        if ($tmp === false) {
            throw new \RuntimeException('Could not create temp zip');
        }
        $zipPath = $tmp.'.zip';
        @unlink($tmp);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Could not open zip');
        }

        $selected = $this->normalizeConferences($conferences);
        foreach ($range['by_date'] as $mdY => $dayRows) {
            $filtered = $this->filterByConferences($dayRows, $selected);
            $ymd = ScheduleRowHelper::dateToYmd((string) $mdY);
            $name = $ymd !== '' ? 'CBB_'.$ymd.'_schedule.txt' : 'CBB_day_schedule.txt';
            $zip->addFromString($name, $this->rowsToTsv($filtered));
        }
        $zip->close();

        $body = (string) file_get_contents($zipPath);
        @unlink($zipPath);

        $fromYmd = ScheduleRowHelper::dateToYmd($from);
        $toYmd = ScheduleRowHelper::dateToYmd($to);

        return [
            'body' => $body,
            'filename' => 'CBB_'.$fromYmd.'_'.$toYmd.'_schedules.zip',
            'content_type' => 'application/zip',
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>, mode: string, date?: string, date_from?: string, date_to?: string}
     */
    private function buildRows(
        array $files,
        array $conferences,
        bool $fillEspn,
        string $source,
        ?string $date,
        ?string $dateFrom,
        ?string $dateTo,
        bool $withOdds
    ): array {
        $teams = $this->repository->loadTeams();
        $selected = $this->normalizeConferences($conferences);
        $source = strtolower(trim($source)) ?: 'upload';

        $all = [];
        $mode = 'upload';
        $metaDate = null;
        $metaFrom = null;
        $metaTo = null;

        if ($source === 'espn') {
            $mode = 'espn';
            if ($dateFrom && $dateTo) {
                $from = ScheduleRowHelper::normalizeDate($dateFrom);
                $to = ScheduleRowHelper::normalizeDate($dateTo);
                $metaFrom = $from;
                $metaTo = $to;
                $this->assertRangeAllowed($from, $to, $withOdds);
                $range = $this->espnCbbScheduleBuilder->buildRange($from, $to, $teams, $withOdds);
                $all = $range['all'];
            } else {
                $day = ScheduleRowHelper::normalizeDate((string) $date);
                if ($day === '') {
                    throw new \InvalidArgumentException('ESPN build requires a valid date');
                }
                $metaDate = $day;
                $siteCounters = null;
                $all = $this->espnCbbScheduleBuilder->buildDay($day, $teams, $siteCounters, $withOdds);
            }
        } else {
            foreach ($files as $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }
                $text = $this->readUpload($file);
                if (trim($text) === '') {
                    continue;
                }
                foreach ($this->parseFile($text, $teams) as $row) {
                    $all[] = $row;
                }
            }

            if ($fillEspn && $all !== []) {
                $all = $this->espnCbbEnricher->enrich($all);
            }
        }

        $filtered = $this->filterByConferences($all, $selected);

        usort($filtered, static function (array $a, array $b): int {
            $da = ScheduleRowHelper::dateToYmd((string) ($a['date'] ?? ''));
            $db = ScheduleRowHelper::dateToYmd((string) ($b['date'] ?? ''));
            if ($da !== $db) {
                return $da <=> $db;
            }

            return strcmp((string) ($a['team'] ?? ''), (string) ($b['team'] ?? ''));
        });

        return [
            'rows' => $filtered,
            'counts' => $this->countStats($filtered),
            'mode' => $mode,
            'date' => $metaDate,
            'date_from' => $metaFrom,
            'date_to' => $metaTo,
        ];
    }

    /** @param  list<string>  $conferences @return list<string> */
    private function normalizeConferences(array $conferences): array
    {
        $selected = array_values(array_unique(array_map(
            static fn ($c) => strtoupper(trim((string) $c)),
            $conferences
        )));

        return array_values(array_filter($selected, static fn ($c) => $c !== ''));
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    private function rowsToTsv(array $rows): string
    {
        $header = config('cbb_schedule_builder.export_header', []);
        $lines = [implode("\t", $header)];
        foreach ($rows as $row) {
            $export = ScheduleRowHelper::toExportRow($row);
            $cells = [];
            foreach ($header as $col) {
                $cells[] = (string) ($export[$col] ?? '');
            }
            $lines[] = implode("\t", $cells);
        }

        return implode("\n", $lines)."\n";
    }

    /** @param  list<UploadedFile>  $files */
    private function filenameFromUploads(array $files): string
    {
        $stems = [];
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            $base = pathinfo((string) $file->getClientOriginalName(), PATHINFO_FILENAME);
            $base = preg_replace('/[^A-Za-z0-9._-]+/', '_', (string) $base) ?: '';
            $base = trim($base, '._-');
            if ($base !== '') {
                $stems[] = $base;
            }
        }
        if ($stems === []) {
            return 'cbb_schedule_'.now()->format('Ymd_His').'.txt';
        }
        if (count($stems) === 1) {
            return $stems[0].'_schedule.txt';
        }

        return $stems[0].'_plus'.(count($stems) - 1).'_schedule.txt';
    }

    /**
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    private function parseFile(string $text, array $teams): array
    {
        if ($this->dianaMsgParser->looksLike($text)) {
            $rows = $this->dianaMsgParser->parse($text, $teams);
            if ($rows !== []) {
                return $rows;
            }
        }
        if ($this->marcDumpParser->looksLike($text)) {
            return $this->marcDumpParser->parse($text, $teams);
        }
        $marc = $this->marcDumpParser->parse($text, $teams);
        if ($marc !== []) {
            return $marc;
        }

        return $this->dianaMsgParser->parse($text, $teams);
    }

    private function readUpload(UploadedFile $file): string
    {
        $path = $file->getRealPath() ?: '';
        $raw = $path !== '' ? (string) file_get_contents($path) : (string) $file->get();
        $ext = strtolower($file->getClientOriginalExtension() ?: '');

        if ($ext === 'rtf' || str_contains($raw, '{\\rtf')) {
            $converted = $this->rtfToText($raw, $path);
            if ($converted !== '') {
                return $converted;
            }
        }

        return $raw;
    }

    private function rtfToText(string $raw, string $path): string
    {
        if ($path !== '' && is_executable('/usr/bin/textutil')) {
            $tmp = tempnam(sys_get_temp_dir(), 'cbb_rtf_');
            if ($tmp !== false) {
                @file_put_contents($tmp, $raw);
                $out = [];
                @exec('/usr/bin/textutil -convert txt -stdout '.escapeshellarg($tmp).' 2>/dev/null', $out);
                @unlink($tmp);
                $joined = trim(implode("\n", $out));
                if ($joined !== '') {
                    return $joined;
                }
            }
        }

        $text = preg_replace('/\\\\[a-z]+\d* ?/i', '', $raw) ?? $raw;
        $text = str_replace(['{', '}'], '', $text);

        return $text;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @param  list<string>  $selected
     * @return list<array<string, mixed>>
     */
    private function filterByConferences(array $rows, array $selected): array
    {
        if ($selected === [] || $this->isAllConferencesSelected($selected)) {
            return $rows;
        }
        $set = array_fill_keys($selected, true);
        $clean = [];
        foreach ($rows as $row) {
            $t = strtoupper((string) ($row['t_conf'] ?? ''));
            if ($t !== '' && isset($set[$t])) {
                $clean[] = $row;
            }
        }

        return $clean;
    }

    /** @param  list<string>  $selected */
    private function isAllConferencesSelected(array $selected): bool
    {
        $all = array_map('strtoupper', config('cbb_schedule_builder.all_conferences', []));
        if ($all === []) {
            return false;
        }
        $set = array_fill_keys($selected, true);
        foreach ($all as $c) {
            if (! isset($set[$c])) {
                return false;
            }
        }

        return true;
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, int>
     */
    private function countStats(array $rows): array
    {
        $total = count($rows);
        $scored = 0;
        $espnFilled = 0;
        $unscored = 0;
        $missingDate = 0;

        foreach ($rows as $row) {
            $date = (string) ($row['date'] ?? '');
            if ($date === '') {
                $missingDate++;
            }
            $ts = $row['t_score'] ?? null;
            $fs = $row['f_score'] ?? null;
            $both = ! ScheduleRowHelper::isBlankOrZeroInt(
                is_numeric($ts) ? (int) $ts : null
            ) && ! ScheduleRowHelper::isBlankOrZeroInt(
                is_numeric($fs) ? (int) $fs : null
            );

            if ($both) {
                $scored++;
            } else {
                $unscored++;
            }
            if (($row['source'] ?? '') === 'espn') {
                $espnFilled++;
            }
        }

        return [
            'total' => $total,
            'scored' => $scored,
            'espn_filled' => $espnFilled,
            'unscored' => $unscored,
            'missing_date' => $missingDate,
        ];
    }
}
