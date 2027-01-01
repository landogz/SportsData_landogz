<?php

namespace App\Services\ScheduleBuilder;

use App\Repositories\ScheduleBuilder\SportScheduleBuilderRepository;
use App\Services\CbbScheduleBuilder\ScheduleRowHelper;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use ZipArchive;

class SportScheduleBuilderService
{
    public function __construct(
        private SportScheduleBuilderRepository $repository,
        private EspnSportScheduleBuilder $espn,
        private SportScheduleFileParser $parser,
    ) {}

    /** @return array<string, mixed> */
    public function meta(?string $sport = null): array
    {
        $sport = $this->normalizeSport($sport);
        $sports = [];
        foreach ($this->repository->sports() as $key) {
            $cfg = $this->repository->sportConfig($key);
            $sports[] = [
                'id' => $key,
                'label' => (string) ($cfg['label'] ?? strtoupper($key)),
                'season_start' => (string) ($cfg['season_start'] ?? ''),
            ];
        }
        array_unshift($sports, [
            'id' => 'cbb',
            'label' => 'CBB',
            'season_start' => (string) config('cbb_schedule_builder.season_start', '2026-11-01'),
        ]);

        if ($sport === 'cbb') {
            return [
                'sport' => 'cbb',
                'sports' => $sports,
                'conferences' => [],
                'default_conferences' => [],
                'season_start' => (string) config('cbb_schedule_builder.season_start', '2026-11-01'),
                'max_range_days_with_odds' => (int) config('cbb_schedule_builder.max_range_days_with_odds', 3),
            ];
        }

        $cfg = $this->repository->sportConfig($sport);

        return [
            'sport' => $sport,
            'sports' => $sports,
            'conferences' => [],
            'default_conferences' => [],
            'season_start' => (string) ($cfg['season_start'] ?? ''),
            'max_range_days_with_odds' => (int) config('schedule_builder.max_range_days_with_odds', 3),
        ];
    }

    /**
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>, mode: string, date?: string, date_from?: string, date_to?: string, sport: string}
     */
    /**
     * @param  list<UploadedFile>  $files
     */
    public function preview(
        string $sport,
        ?string $date = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        bool $withOdds = true,
        string $source = 'espn',
        array $files = [],
        bool $fillEspn = true
    ): array {
        $built = $this->buildRows($sport, $date, $dateFrom, $dateTo, $withOdds, $source, $files, $fillEspn);

        return [
            'rows' => array_map(
                fn (array $r) => ScheduleRowHelper::toExportRow($r),
                $built['rows']
            ),
            'counts' => $built['counts'],
            'mode' => $built['mode'],
            'date' => $built['date'] ?? null,
            'date_from' => $built['date_from'] ?? null,
            'date_to' => $built['date_to'] ?? null,
            'sport' => $built['sport'],
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return array{body: string, filename: string, content_type: string}
     */
    public function export(
        string $sport,
        ?string $date = null,
        ?string $dateFrom = null,
        ?string $dateTo = null,
        bool $withOdds = true,
        string $source = 'espn',
        array $files = [],
        bool $fillEspn = true
    ): array {
        $sport = $this->normalizeSport($sport);
        $source = strtolower(trim($source)) ?: 'espn';
        if ($source === 'espn' && $dateFrom && $dateTo && ! $date) {
            return $this->exportRangeZip($sport, $dateFrom, $dateTo, $withOdds);
        }

        $built = $this->buildRows($sport, $date, $dateFrom, $dateTo, $withOdds, $source, $files, $fillEspn);
        $body = $this->rowsToFile($sport, $built['rows']);
        $ymd = ScheduleRowHelper::dateToYmd((string) ($built['date'] ?? ''));
        $prefix = strtoupper($sport);
        $filename = $ymd !== '' ? $prefix.'_'.$ymd.'_schedule.txt' : strtolower($sport).'_schedule_export.txt';
        if ($sport === 'nba') {
            $filename = $ymd !== '' ? 'NBA_'.$ymd.'_logs.csv' : 'nba_logs.csv';
        }
        if ($source === 'upload' && $files !== []) {
            $filename = $this->filenameFromUploads($sport, $files);
        }

        return [
            'body' => $body,
            'filename' => $filename,
            'content_type' => $sport === 'nba'
                ? 'text/csv; charset=UTF-8'
                : 'text/tab-separated-values; charset=UTF-8',
        ];
    }

    /** @return array{body: string, filename: string, content_type: string} */
    private function exportRangeZip(string $sport, string $dateFrom, string $dateTo, bool $withOdds): array
    {
        $from = ScheduleRowHelper::normalizeDate($dateFrom);
        $to = ScheduleRowHelper::normalizeDate($dateTo);
        $this->assertRangeAllowed($from, $to, $withOdds);
        $teams = $this->repository->loadTeams($sport);
        $range = $this->espn->buildRange($sport, $from, $to, $teams, $withOdds);

        $tmp = tempnam(sys_get_temp_dir(), 'ssb_zip_');
        if ($tmp === false) {
            throw new \RuntimeException('Could not create temp zip');
        }
        $zipPath = $tmp.'.zip';
        @unlink($tmp);

        $zip = new ZipArchive;
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \RuntimeException('Could not open zip');
        }

        $prefix = strtoupper($sport);
        $ext = $sport === 'nba' ? 'csv' : 'txt';
        foreach ($range['by_date'] as $mdY => $dayRows) {
            $ymd = ScheduleRowHelper::dateToYmd((string) $mdY);
            $name = $ymd !== '' ? $prefix.'_'.$ymd.'_schedule.'.$ext : $prefix.'_day_schedule.'.$ext;
            $zip->addFromString($name, $this->rowsToFile($sport, $dayRows));
        }
        $zip->close();

        $body = (string) file_get_contents($zipPath);
        @unlink($zipPath);

        return [
            'body' => $body,
            'filename' => $prefix.'_'.ScheduleRowHelper::dateToYmd($from).'_'.ScheduleRowHelper::dateToYmd($to).'_schedules.zip',
            'content_type' => 'application/zip',
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>, mode: string, date?: string, date_from?: string, date_to?: string, sport: string}
     */
    private function buildRows(
        string $sport,
        ?string $date,
        ?string $dateFrom,
        ?string $dateTo,
        bool $withOdds,
        string $source = 'espn',
        array $files = [],
        bool $fillEspn = true
    ): array {
        $sport = $this->normalizeSport($sport);
        if ($sport === 'cbb') {
            throw new \InvalidArgumentException('Use the CBB builder for CBB');
        }
        $source = strtolower(trim($source)) ?: 'espn';
        $teams = $this->repository->loadTeams($sport);
        $metaDate = null;
        $metaFrom = null;
        $metaTo = null;
        $mode = $source === 'upload' ? 'upload' : 'espn';

        if ($source === 'upload') {
            $all = [];
            foreach ($files as $file) {
                if (! $file instanceof UploadedFile) {
                    continue;
                }
                $text = $this->readUpload($file);
                if (trim($text) === '') {
                    continue;
                }
                foreach ($this->parser->parse($sport, $text, $teams) as $row) {
                    $all[] = $row;
                }
            }
            if ($all === []) {
                throw new \InvalidArgumentException('No schedule rows found in the uploaded file.');
            }
            if ($fillEspn) {
                $all = $this->fillFromEspn($sport, $all, $teams);
            }
        } elseif ($dateFrom && $dateTo) {
            $from = ScheduleRowHelper::normalizeDate($dateFrom);
            $to = ScheduleRowHelper::normalizeDate($dateTo);
            $metaFrom = $from;
            $metaTo = $to;
            $this->assertRangeAllowed($from, $to, $withOdds);
            $all = $this->espn->buildRange($sport, $from, $to, $teams, $withOdds)['all'];
        } else {
            $day = ScheduleRowHelper::normalizeDate((string) $date);
            if ($day === '') {
                throw new \InvalidArgumentException('ESPN build requires a valid date');
            }
            $metaDate = $day;
            $all = $this->espn->buildDay($sport, $day, $teams, withOdds: $withOdds);
        }

        usort($all, static function (array $a, array $b): int {
            $da = ScheduleRowHelper::dateToYmd((string) ($a['date'] ?? ''));
            $db = ScheduleRowHelper::dateToYmd((string) ($b['date'] ?? ''));
            if ($da !== $db) {
                return $da <=> $db;
            }

            return strcmp((string) ($a['team'] ?? ''), (string) ($b['team'] ?? ''));
        });

        return [
            'rows' => $all,
            'counts' => $this->countStats($all, $mode),
            'mode' => $mode,
            'date' => $metaDate,
            'date_from' => $metaFrom,
            'date_to' => $metaTo,
            'sport' => $sport,
        ];
    }

    /**
     * Fill blank scores / Line / OU from ESPN. Rows without Date are left as uploaded.
     *
     * @param  list<array<string, mixed>>  $rows
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    private function fillFromEspn(string $sport, array $rows, array $teams): array
    {
        $byDate = [];
        foreach ($rows as $i => $row) {
            $ymd = ScheduleRowHelper::dateToYmd((string) ($row['date'] ?? ''));
            if ($ymd === '' || ! $this->needsFill($row)) {
                continue;
            }
            $byDate[$ymd][] = $i;
        }
        if ($byDate === []) {
            return $rows;
        }

        // shortcut: skip ESPN fill when the file spans more than 3 unique dates, same cap as the range builder. Split the file or Build from ESPN for a short window.
        $max = (int) config('schedule_builder.max_range_days_with_odds', 3);
        if (count($byDate) > max(1, $max)) {
            return $rows;
        }
        $withOdds = true;

        foreach ($byDate as $ymd => $indexes) {
            $mdY = Carbon::createFromFormat('Ymd', $ymd)->format('m/d/y');
            $espnRows = $this->espn->buildDay($sport, $mdY, $teams, withOdds: $withOdds);
            $index = [];
            foreach ($espnRows as $espnRow) {
                $key = strtoupper((string) ($espnRow['team'] ?? '')).'|'.strtoupper((string) ($espnRow['foe'] ?? ''));
                $index[$key] = $espnRow;
            }
            foreach ($indexes as $i) {
                $row = $rows[$i];
                $key = strtoupper((string) ($row['team'] ?? '')).'|'.strtoupper((string) ($row['foe'] ?? ''));
                $match = $index[$key] ?? null;
                if ($match === null) {
                    continue;
                }
                $filled = false;
                if (ScheduleRowHelper::isBlankOrZeroInt(is_numeric($row['t_score'] ?? null) ? (int) $row['t_score'] : null)
                    && isset($match['t_score']) && $match['t_score'] !== null) {
                    $row['t_score'] = $match['t_score'];
                    $filled = true;
                }
                if (ScheduleRowHelper::isBlankOrZeroInt(is_numeric($row['f_score'] ?? null) ? (int) $row['f_score'] : null)
                    && isset($match['f_score']) && $match['f_score'] !== null) {
                    $row['f_score'] = $match['f_score'];
                    $filled = true;
                }
                if (trim((string) ($row['site'] ?? '')) === '' && trim((string) ($match['site'] ?? '')) !== '') {
                    $row['site'] = $match['site'];
                    $filled = true;
                }
                if ($withOdds && ScheduleRowHelper::isBlankOrZero(
                    is_numeric($row['line'] ?? null) ? (float) $row['line'] : null
                ) && isset($match['line']) && $match['line'] !== null) {
                    $row['line'] = $match['line'];
                    $filled = true;
                }
                if ($withOdds && ScheduleRowHelper::isBlankOrZero(
                    is_numeric($row['ou_line'] ?? null) ? (float) $row['ou_line'] : null
                ) && isset($match['ou_line']) && $match['ou_line'] !== null) {
                    $row['ou_line'] = $match['ou_line'];
                    $filled = true;
                }
                if ($filled) {
                    $row['source'] = 'espn';
                }
                $rows[$i] = $row;
            }
        }

        return $rows;
    }

    /** @param  array<string, mixed>  $row */
    private function needsFill(array $row): bool
    {
        return ScheduleRowHelper::isBlankOrZeroInt(
            is_numeric($row['t_score'] ?? null) ? (int) $row['t_score'] : null
        ) || ScheduleRowHelper::isBlankOrZeroInt(
            is_numeric($row['f_score'] ?? null) ? (int) $row['f_score'] : null
        ) || ScheduleRowHelper::isBlankOrZero(
            is_numeric($row['line'] ?? null) ? (float) $row['line'] : null
        ) || ScheduleRowHelper::isBlankOrZero(
            is_numeric($row['ou_line'] ?? null) ? (float) $row['ou_line'] : null
        ) || trim((string) ($row['site'] ?? '')) === '';
    }

    private function readUpload(UploadedFile $file): string
    {
        $path = $file->getRealPath() ?: '';
        $raw = $path !== '' ? (string) file_get_contents($path) : (string) $file->get();
        $ext = strtolower($file->getClientOriginalExtension() ?: '');

        if ($ext === 'rtf' || str_contains($raw, '{\\rtf')) {
            $text = preg_replace('/\\\\[a-z]+\d* ?/i', '', $raw) ?? $raw;
            $text = str_replace(['{', '}'], '', $text);

            return $text;
        }

        return $raw;
    }

    /** @param  list<UploadedFile>  $files */
    private function filenameFromUploads(string $sport, array $files): string
    {
        $ext = $sport === 'nba' ? 'csv' : 'txt';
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
            return strtolower($sport).'_schedule_'.now()->format('Ymd_His').'.'.$ext;
        }
        if (count($stems) === 1) {
            return $stems[0].'_schedule.'.$ext;
        }

        return $stems[0].'_plus'.(count($stems) - 1).'_schedule.'.$ext;
    }

    private function assertRangeAllowed(string $from, string $to, bool $withOdds): void
    {
        $max = (int) config('schedule_builder.max_range_days_with_odds', 3);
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

    /** @param  list<array<string, mixed>>  $rows */
    private function rowsToFile(string $sport, array $rows): string
    {
        $cfg = $this->repository->sportConfig($sport);
        $header = (array) ($cfg['export_header'] ?? []);
        $format = (string) ($cfg['export_format'] ?? '');
        $sep = $sport === 'nba' ? ',' : "\t";
        $lines = [implode($sep, $header)];
        foreach ($rows as $row) {
            $lines[] = implode($sep, $this->exportCells($format, $row, $header));
        }
        $nl = $sport === 'nba' ? "\n" : "\n";

        return implode($nl, $lines).$nl;
    }

    /**
     * @param  array<string, mixed>  $row
     * @param  list<string>  $header
     * @return list<string>
     */
    private function exportCells(string $format, array $row, array $header): array
    {
        $preview = ScheduleRowHelper::toExportRow($row);
        $su = $this->su($row);
        $ats = $this->ats($row);
        $ouats = $this->ouats($row);
        $site = (string) ($preview['Site'] ?? '');
        $line = $preview['Line'] !== '' ? $preview['Line'] : '0';
        $ou = $preview['OULine'] !== '' ? $preview['OULine'] : '0';
        $ts = $preview['TScore'] !== '' ? $preview['TScore'] : '0';
        $fs = $preview['FScore'] !== '' ? $preview['FScore'] : '0';
        $date = (string) ($preview['Date'] ?? '');
        if ($format === 'nfl_schedule') {
            $ymd = ScheduleRowHelper::dateToYmd($date);
            if ($ymd !== '') {
                $date = Carbon::createFromFormat('Ymd', $ymd)->format('m/d/y');
            }
        }

        if ($format === 'cfb_schedule') {
            return [
                (string) $preview['Team'],
                (string) $preview['Foe'],
                $site,
                $site,
                $su,
                $ts,
                $fs,
                $line,
                $ou,
                $site,
            ];
        }

        if ($format === 'nfl_schedule') {
            return [
                (string) $preview['Team'],
                (string) $preview['Foe'],
                $site,
                (string) ($preview['RVNG'] ?? 'Z0'),
                $date,
                $su,
                $ts,
                $fs,
                $line,
                $ou,
            ];
        }

        // NBA logs: sample columns plus Line.
        $nba = [
            'Team' => (string) $preview['Team'],
            'Foe' => (string) $preview['Foe'],
            'Date' => $date,
            'Site' => $site,
            'Line' => $line,
            'OULine' => $ou,
            'TScore' => $ts,
            'FScore' => $fs,
            'SU' => $su,
            'ATS' => $ats,
            'OUATS' => $ouats,
            'RVNG' => (string) ($preview['RVNG'] ?? 'Z0'),
        ];
        $cells = [];
        foreach ($header as $col) {
            $cells[] = (string) ($nba[$col] ?? '');
        }

        return $cells;
    }

    /** @param  array<string, mixed>  $row */
    private function su(array $row): string
    {
        $ts = $row['t_score'] ?? null;
        $fs = $row['f_score'] ?? null;
        if (! is_numeric($ts) || ! is_numeric($fs) || ((int) $ts === 0 && (int) $fs === 0)) {
            return 'Z';
        }
        $ts = (int) $ts;
        $fs = (int) $fs;
        if ($ts > $fs) {
            return 'W';
        }
        if ($ts < $fs) {
            return 'L';
        }

        return 'T';
    }

    /** @param  array<string, mixed>  $row */
    private function ats(array $row): string
    {
        $ts = $row['t_score'] ?? null;
        $fs = $row['f_score'] ?? null;
        $line = $row['line'] ?? null;
        if (! is_numeric($ts) || ! is_numeric($fs) || ! is_numeric($line) || ((int) $ts === 0 && (int) $fs === 0)) {
            return 'Z';
        }
        $adj = (float) $ts + (float) $line;
        if ($adj > (float) $fs) {
            return 'W';
        }
        if ($adj < (float) $fs) {
            return 'L';
        }

        return 'T';
    }

    /** @param  array<string, mixed>  $row */
    private function ouats(array $row): string
    {
        $ts = $row['t_score'] ?? null;
        $fs = $row['f_score'] ?? null;
        $ou = $row['ou_line'] ?? null;
        if (! is_numeric($ts) || ! is_numeric($fs) || ! is_numeric($ou) || ((int) $ts === 0 && (int) $fs === 0)) {
            return 'Z';
        }
        $total = (float) $ts + (float) $fs;
        if ($total > (float) $ou) {
            return 'O';
        }
        if ($total < (float) $ou) {
            return 'U';
        }

        return 'T';
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     * @return array<string, int>
     */
    private function countStats(array $rows, string $mode = 'espn'): array
    {
        $total = count($rows);
        $scored = 0;
        $unscored = 0;
        $missingDate = 0;
        $espnFilled = 0;
        foreach ($rows as $row) {
            if ((string) ($row['date'] ?? '') === '') {
                $missingDate++;
            }
            $ts = $row['t_score'] ?? null;
            $fs = $row['f_score'] ?? null;
            $both = is_numeric($ts) && is_numeric($fs) && (int) $ts > 0 && (int) $fs > 0;
            if ($both) {
                $scored++;
            } else {
                $unscored++;
            }
            if ($mode === 'espn' || ($row['source'] ?? '') === 'espn') {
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

    public function normalizeSport(?string $sport): string
    {
        $sport = strtolower(trim((string) $sport));
        if ($sport === '' || $sport === 'cbb') {
            return 'cbb';
        }
        if (! $this->repository->isSport($sport) || $sport === 'cbb') {
            throw new \InvalidArgumentException('Unknown sport');
        }

        return $sport;
    }
}
