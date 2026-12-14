<?php

namespace App\Services\CbbScheduleBuilder;

use App\Repositories\CbbScheduleBuilder\CbbScheduleBuilderRepository;
use Illuminate\Http\UploadedFile;

class CbbScheduleBuilderService
{
    public function __construct(
        private CbbScheduleBuilderRepository $repository,
        private MarcDumpParser $marcDumpParser,
        private DianaMsgParser $dianaMsgParser,
        private EspnCbbEnricher $espnCbbEnricher,
    ) {}

    /** @return array{conferences: list<string>, default_conferences: list<string>} */
    public function meta(): array
    {
        $m = $this->repository->meta();

        return [
            'conferences' => $m['conferences'],
            'default_conferences' => $m['default_conferences'],
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>}
     */
    public function preview(array $files, array $conferences, bool $fillEspn): array
    {
        $built = $this->buildRows($files, $conferences, $fillEspn);

        return [
            'rows' => array_map(
                static fn (array $r) => ScheduleRowHelper::toExportRow($r),
                $built['rows']
            ),
            'counts' => $built['counts'],
        ];
    }

    /**
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     */
    public function exportTsv(array $files, array $conferences, bool $fillEspn): string
    {
        $built = $this->buildRows($files, $conferences, $fillEspn);
        $header = config('cbb_schedule_builder.export_header', []);
        $lines = [implode("\t", $header)];

        foreach ($built['rows'] as $row) {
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
     * @param  list<UploadedFile>  $files
     * @param  list<string>  $conferences
     * @return array{rows: list<array<string, mixed>>, counts: array<string, int>}
     */
    private function buildRows(array $files, array $conferences, bool $fillEspn): array
    {
        $teams = $this->repository->loadTeams();
        $selected = array_values(array_unique(array_map(
            static fn ($c) => strtoupper(trim((string) $c)),
            $conferences
        )));
        $selected = array_filter($selected, static fn ($c) => $c !== '');

        $all = [];
        foreach ($files as $file) {
            if (! $file instanceof UploadedFile) {
                continue;
            }
            $text = $this->readUpload($file);
            if (trim($text) === '') {
                continue;
            }
            $rows = $this->parseFile($text, $teams);
            foreach ($rows as $row) {
                $all[] = $row;
            }
        }

        if ($fillEspn && $all !== []) {
            $all = $this->espnCbbEnricher->enrich($all);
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
        ];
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
        // Fallback: try Marc then Diana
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

        // crude fallback
        $text = preg_replace('/\\\\[a-z]+\d* ?/i', '', $raw) ?? $raw;
        $text = str_replace(['{', '}'], '', $text);

        return $text;
    }

    /**
     * Keep subject rows whose TConf is in the selected set (one row per selected-conf side).
     *
     * @param  list<array<string, mixed>>  $rows
     * @param  list<string>  $selected
     * @return list<array<string, mixed>>
     */
    private function filterByConferences(array $rows, array $selected): array
    {
        if ($selected === []) {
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
            $hasScore = ! ScheduleRowHelper::isBlankOrZeroInt(is_int($ts) || is_numeric($ts) ? (int) $ts : null)
                || ! ScheduleRowHelper::isBlankOrZeroInt(is_int($fs) || is_numeric($fs) ? (int) $fs : null);
            // Both scores present and non-zero preferred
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
