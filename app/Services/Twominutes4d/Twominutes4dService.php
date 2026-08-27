<?php

namespace App\Services\Twominutes4d;

use App\Repositories\Twominutes4d\Twominutes4dRepository;
use Carbon\Carbon;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use InvalidArgumentException;

class Twominutes4dService
{
    private const HEADERS = [
        'Rot', 'TC', 'Date', 'Team', 'MRT', 'Streak', '1-Loss', '2-loss', '3-Loss',
        'Type', 'Role', 'Current Line', 'AVG Line', 'AVG LD', 'This Year', 'Overall',
        'PCT', 'String', 'TY String', 'Criteria#', 'Criteria Code',
    ];

    public function __construct(
        private Twominutes4dRepository $repository,
        private Twominutes4dXlsxReader $xlsxReader
    ) {}

    public function pageMeta(?string $sport = 'nba'): array
    {
        $sport = strtolower(trim((string) $sport)) ?: 'nba';

        return [
            'sport' => $sport,
            'dates' => $this->repository->latestDates($sport)->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))->values()->all(),
            'total' => $this->repository->countForSport($sport),
        ];
    }

    public function datatable(array $request): array
    {
        $filters = [
            'sport' => $request['sport'] ?? 'nba',
            'game_date' => $request['game_date'] ?? null,
            'tc' => $request['tc'] ?? null,
            'team' => $request['team'] ?? null,
            'premium' => filter_var($request['premium'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ];

        $order = [
            'column' => (int) data_get($request, 'order.0.column', 0),
            'dir' => (string) data_get($request, 'order.0.dir', 'desc'),
        ];

        $result = $this->repository->datatable(
            $filters,
            (int) ($request['start'] ?? 0),
            (int) ($request['length'] ?? 25),
            trim((string) data_get($request, 'search.value', '')),
            $order
        );

        $data = [];
        foreach ($result['rows'] as $row) {
            $data[] = [
                'uuid' => $row->uuid,
                'game_date' => optional($row->game_date)->format('Y-m-d'),
                'rot' => $row->rot,
                'tc' => $row->tc,
                'team' => $row->team,
                'mrt' => $row->mrt,
                'streak' => $row->streak,
                'loss_1' => $row->loss_1,
                'loss_2' => $row->loss_2,
                'loss_3' => $row->loss_3,
                'type' => $row->type,
                'role' => $row->role,
                'current_line' => $row->current_line,
                'avg_line' => $row->avg_line,
                'avg_ld' => $row->avg_ld,
                'this_year' => $row->this_year,
                'overall' => $row->overall,
                'pct' => $row->pct,
                'ty_string' => $this->truncate((string) $row->ty_string, 80),
                'criteria_num' => $row->criteria_num,
                'criteria_code' => $row->criteria_code,
            ];
        }

        return [
            'draw' => (int) ($request['draw'] ?? 1),
            'recordsTotal' => $result['recordsTotal'],
            'recordsFiltered' => $result['recordsFiltered'],
            'data' => $data,
        ];
    }

    public function import(UploadedFile $file, string $sport = 'nba'): array
    {
        $sport = strtolower(trim($sport)) ?: 'nba';
        $ext = strtolower($file->getClientOriginalExtension() ?: '');
        if (! in_array($ext, ['txt', 'tsv', 'csv', 'xlsx', 'xls'], true)) {
            throw new InvalidArgumentException('Upload a daily 2Mins .txt / .csv or .xlsx export.');
        }

        if (in_array($ext, ['xlsx', 'xls'], true)) {
            [$header, $matrix] = $this->xlsxReader->read($file->getRealPath());
            $rows = $this->mapMatrixRows($header, $matrix);
        } else {
            $raw = file_get_contents($file->getRealPath());
            if ($raw === false || $raw === '') {
                throw new InvalidArgumentException('Import file is empty.');
            }
            $rows = $this->parseDelimited($raw);
        }

        if ($rows === []) {
            throw new InvalidArgumentException('No data rows found in import file.');
        }

        $gameDates = [];
        foreach ($rows as $row) {
            $d = $row['game_date'] ?? null;
            if ($d) {
                $gameDates[$d] = true;
            }
        }
        $gameDates = array_keys($gameDates);
        $gameDate = $rows[0]['game_date'] ?? null;
        $batch = (string) Str::uuid();
        $count = $this->repository->replaceImport(
            $sport,
            $gameDates,
            $rows,
            $batch,
            $file->getClientOriginalName()
        );

        return [
            'imported' => $count,
            'sport' => $sport,
            'game_date' => $gameDate,
            'game_dates' => $gameDates,
            'import_batch' => $batch,
            'filename' => $file->getClientOriginalName(),
        ];
    }

    /**
     * Polish Role (middle connection text) after import.
     *
     * @return array<string, mixed>
     */
    public function updateRole(string $uuid, ?string $role): array
    {
        $row = $this->repository->updateRole($uuid, $role);
        if (! $row) {
            throw new InvalidArgumentException('Record not found.');
        }

        return [
            'uuid' => $row->uuid,
            'team' => $row->team,
            'role' => $row->role,
            'sport' => $row->sport,
            'game_date' => optional($row->game_date)->format('Y-m-d'),
        ];
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function parseDelimited(string $raw): array
    {
        $text = str_replace(["\r\n", "\r"], "\n", $raw);
        $lines = preg_split("/\n/", $text) ?: [];
        $lines = array_values(array_filter($lines, fn ($l) => trim((string) $l) !== ''));
        if ($lines === []) {
            return [];
        }

        $delimiter = substr_count($lines[0], "\t") >= 5 ? "\t" : ',';
        $header = str_getcsv(array_shift($lines), $delimiter);
        $header = array_map(fn ($h) => trim((string) $h), $header);

        $matrix = [];
        foreach ($lines as $line) {
            $cols = str_getcsv($line, $delimiter);
            if (count($cols) < 5) {
                continue;
            }
            $matrix[] = $cols;
        }

        return $this->mapMatrixRows($header, $matrix);
    }

    /**
     * @param  list<string>  $header
     * @param  list<list<string>>  $matrix
     * @return list<array<string, mixed>>
     */
    private function mapMatrixRows(array $header, array $matrix): array
    {
        $map = $this->headerMap($header);
        $out = [];

        foreach ($matrix as $cols) {
            if (count($cols) < 5) {
                continue;
            }
            $get = fn (string $key) => trim((string) ($cols[$map[$key]] ?? ''));

            $team = $get('Team');
            if ($team === '') {
                continue;
            }

            $out[] = [
                'uuid' => (string) Str::uuid(),
                'rot' => $this->toInt($get('Rot')),
                'tc' => $get('TC') !== '' ? $get('TC') : null,
                'game_date' => $this->parseDate($get('Date')),
                'team' => $team,
                'mrt' => $this->nullable($get('MRT')),
                'streak' => $this->nullable($get('Streak')),
                'loss_1' => $this->nullable($get('1-Loss')),
                'loss_2' => $this->nullable($get('2-loss')),
                'loss_3' => $this->nullable($get('3-Loss')),
                'type' => $this->nullable($get('Type')),
                'role' => $this->nullable($get('Role')),
                'current_line' => $this->nullable($get('Current Line')),
                'avg_line' => $this->nullable($get('AVG Line')),
                'avg_ld' => $this->nullable($get('AVG LD')),
                'this_year' => $this->nullable($get('This Year')),
                'overall' => $this->nullable($get('Overall')),
                'pct' => $this->normalizePct($get('PCT')),
                'string_full' => $this->nullable($get('String')),
                'ty_string' => $this->nullable($get('TY String')),
                'criteria_num' => $this->toInt($get('Criteria#')),
                'criteria_code' => $this->nullable($get('Criteria Code')),
            ];
        }

        return $out;
    }

    /**
     * @param  list<string>  $header
     * @return array<string, int>
     */
    private function headerMap(array $header): array
    {
        $map = [];
        foreach (self::HEADERS as $needed) {
            $idx = array_search($needed, $header, true);
            if ($idx === false) {
                foreach ($header as $i => $h) {
                    if (strcasecmp(preg_replace('/\s+/', '', (string) $h), preg_replace('/\s+/', '', $needed)) === 0) {
                        $idx = $i;
                        break;
                    }
                }
            }
            if ($idx === false) {
                throw new InvalidArgumentException("Missing column: {$needed}");
            }
            $map[$needed] = (int) $idx;
        }

        return $map;
    }

    private function parseDate(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }

        // Excel serial date (e.g. 46103)
        if (is_numeric($value) && (float) $value > 20000 && (float) $value < 80000) {
            try {
                return Carbon::instance(
                    \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject((float) $value)
                )->format('Y-m-d');
            } catch (\Throwable $e) {
                // fall through
            }
        }

        try {
            if (preg_match('#^\d{1,2}/\d{1,2}/\d{2,4}$#', $value)) {
                return Carbon::createFromFormat(
                    strlen(explode('/', $value)[2] ?? '') === 2 ? 'n/j/y' : 'n/j/Y',
                    $value
                )->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function toInt(string $value): ?int
    {
        $value = trim($value);
        if ($value === '' || ! is_numeric($value)) {
            return null;
        }

        return (int) $value;
    }

    private function nullable(string $value): ?string
    {
        $value = trim($value);

        return $value === '' ? null : $value;
    }

    private function normalizePct(string $value): ?string
    {
        $value = trim($value);
        if ($value === '') {
            return null;
        }
        if (is_numeric($value) && (float) $value <= 1) {
            return rtrim(rtrim(number_format(((float) $value) * 100, 1, '.', ''), '0'), '.') . '%';
        }

        return $value;
    }

    private function truncate(string $value, int $len): string
    {
        if (mb_strlen($value) <= $len) {
            return $value;
        }

        return mb_substr($value, 0, $len) . '…';
    }
}
