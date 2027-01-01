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
        bool $withOdds = true,
        bool $format35 = false
    ): array {
        $built = $this->buildRows($files, $conferences, $fillEspn, $source, $date, $dateFrom, $dateTo, $withOdds, $format35);

        return [
            'rows' => array_map(
                fn (array $r) => $format35 ? $this->to35PreviewRow($r) : ScheduleRowHelper::toExportRow($r),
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
        bool $withOdds = true,
        bool $format35 = false
    ): array {
        $source = strtolower(trim($source)) ?: 'upload';

        if ($source === 'espn' && $dateFrom && $dateTo && ! $date) {
            return $this->exportRangeZip($dateFrom, $dateTo, $conferences, $withOdds, $format35);
        }

        $built = $this->buildRows($files, $conferences, $fillEspn, $source, $date, $dateFrom, $dateTo, $withOdds, $format35);
        $tsv = $this->rowsToTsv($built['rows'], $format35);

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
    private function exportRangeZip(string $dateFrom, string $dateTo, array $conferences, bool $withOdds, bool $format35 = false): array
    {
        $teams = $this->repository->loadTeams();
        $from = ScheduleRowHelper::normalizeDate($dateFrom);
        $to = ScheduleRowHelper::normalizeDate($dateTo);
        $this->assertRangeAllowed($from, $to, $withOdds);
        $range = $this->espnCbbScheduleBuilder->buildRange($from, $to, $teams, $withOdds, $format35);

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
            $filtered = $this->filterByConferences($dayRows, $selected, $format35);
            $ymd = ScheduleRowHelper::dateToYmd((string) $mdY);
            $name = $ymd !== '' ? 'CBB_'.$ymd.'_schedule.txt' : 'CBB_day_schedule.txt';
            $zip->addFromString($name, $this->rowsToTsv($filtered, $format35));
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
        bool $withOdds,
        bool $format35 = false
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
                $range = $this->espnCbbScheduleBuilder->buildRange($from, $to, $teams, $withOdds, $format35);
                $all = $range['all'];
            } else {
                $day = ScheduleRowHelper::normalizeDate((string) $date);
                if ($day === '') {
                    throw new \InvalidArgumentException('ESPN build requires a valid date');
                }
                $metaDate = $day;
                $siteCounters = null;
                $all = $this->espnCbbScheduleBuilder->buildDay($day, $teams, $siteCounters, $withOdds, $format35);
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

        $filtered = $this->filterByConferences($all, $selected, $format35);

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
    private function rowsToTsv(array $rows, bool $format35 = false): string
    {
        if ($format35) {
            $lines = [];
            foreach ($rows as $row) {
                $lines[] = implode("\t", $this->to35Cells($row));
            }

            // Mac OS 9 CB 3.5 files: no header, CR line endings.
            return $lines === [] ? '' : implode("\r", $lines)."\r";
        }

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

    /**
     * CB 3.5 layout: Team, Foe, M/D/YYYY, Line, Site, TScore, FScore, hasLine, True, TConf, FConf, Key, sameConf, '', '', 0, 0, OU.
     *
     * @param  array<string, mixed>  $row
     * @return list<string>
     */
    private function to35Cells(array $row): array
    {
        $team = $this->name35((string) ($row['team'] ?? ''));
        $foe = $this->name35((string) ($row['foe'] ?? ''));
        $ymd = ScheduleRowHelper::dateToYmd((string) ($row['date'] ?? ''));
        $date = $ymd !== '' ? Carbon::createFromFormat('Ymd', $ymd)->format('n/j/Y') : (string) ($row['date'] ?? '');
        $line = $this->num35($row['line'] ?? null);
        $ou = $this->num35($row['ou_line'] ?? null);
        $site = (string) ($row['site'] ?? '');
        $tScore = (string) (int) ($row['t_score'] ?? 0);
        $fScore = (string) (int) ($row['f_score'] ?? 0);
        $tConf = $this->conf35((string) ($row['t_conf'] ?? ''), $team);
        $fConf = $this->conf35((string) ($row['f_conf'] ?? ''), $foe);

        $cells = [
            $team,
            $foe,
            $date,
            $line,
            $site,
            $tScore,
            $fScore,
            ((float) $line) != 0.0 ? 'True' : 'False',
            'True',
            $tConf,
            $fConf,
            $team.$ymd,
            $tConf === $fConf ? 'True' : 'False',
            '',
            '',
            '0',
            '0',
            $ou,
        ];

        // Uploaded CB 3.5 rows keep Marc's own names, conferences and flags.
        $dump = $row['dump_35'] ?? null;
        if (is_array($dump) && count($dump) >= 13) {
            foreach ([0, 1, 7, 8, 9, 10, 11, 12, 13, 14, 15, 16] as $i) {
                $cells[$i] = (string) ($dump[$i] ?? $cells[$i]);
            }
            if ($dump[3] !== '' && is_numeric($dump[3]) && (float) $dump[3] == (float) $line) {
                $cells[3] = (string) $dump[3];
            } elseif ((float) $line != 0.0) {
                $cells[7] = 'True';
            }
            $dumpOu = (string) ($dump[17] ?? '');
            if ((float) $ou == 0.0 && $dumpOu !== '' && is_numeric($dumpOu) && (float) $dumpOu != 0.0) {
                $cells[17] = $this->num35($dumpOu);
            }
        }

        return $cells;
    }

    /** @return array<string, mixed> */
    private function to35PreviewRow(array $row): array
    {
        $c = $this->to35Cells($row);

        return [
            'Team' => $c[0],
            'Foe' => $c[1],
            'Date' => $c[2],
            'Site' => $c[4],
            'Line' => $c[3],
            'OULine' => $c[17] ?? '0',
            'TScore' => $c[5],
            'FScore' => $c[6],
            'TConf' => $c[9],
            'FConf' => $c[10],
            'RVNG' => '',
            'Key' => $c[11],
            'source' => (string) ($row['source'] ?? ''),
        ];
    }

    private function name35(string $name): string
    {
        static $aliases = null;
        if ($aliases === null) {
            $aliases = [];
            $map = (array) config('cbb_schedule_builder.format_35_names', []);
            foreach ($map as $value) {
                $aliases[strtoupper((string) $value)] = (string) $value;
            }
            foreach ($map as $key => $value) {
                $aliases[strtoupper((string) $key)] = (string) $value;
            }
        }

        return ScheduleRowHelper::listName((string) ($aliases[strtoupper($name)] ?? $name));
    }

    private function isZ(string $name): bool
    {
        return $name !== '' && strtoupper($name[0]) === 'Z';
    }

    private function conf35(string $conf, string $name): string
    {
        if ($this->isZ($name)) {
            return 'ZZZ';
        }

        $confs = (array) config('cbb_schedule_builder.format_35_confs', []);
        $key = strtoupper($name);
        if (array_key_exists($key, $confs)) {
            return (string) $confs[$key];
        }

        return $conf !== '' ? $conf : '???';
    }

    private function num35(mixed $v): string
    {
        if ($v === null || $v === '' || ! is_numeric($v)) {
            return '0';
        }
        $f = (float) $v;
        if (abs($f - round($f)) < 0.00001) {
            return (string) (int) round($f);
        }

        return rtrim(rtrim(number_format($f, 2, '.', ''), '0'), '.');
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
    private function filterByConferences(array $rows, array $selected, bool $format35 = false): array
    {
        if ($selected === [] || $this->isAllConferencesSelected($selected)) {
            return $rows;
        }
        $set = array_fill_keys($selected, true);
        $clean = [];
        foreach ($rows as $row) {
            $t = strtoupper((string) ($row['t_conf'] ?? ''));
            $f = strtoupper((string) ($row['f_conf'] ?? ''));
            if ($t !== '' && isset($set[$t])) {
                $clean[] = $row;
            } elseif ($format35 && $this->isZ((string) ($row['team'] ?? '')) && ($f === '' || isset($set[$f]))) {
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
