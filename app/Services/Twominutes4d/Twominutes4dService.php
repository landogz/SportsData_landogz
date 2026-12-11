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
        private Twominutes4dXlsxReader $xlsxReader,
        private Twominutes4dQualifier $qualifier,
        private Twominutes4dWeekCalendar $weeks,
        private Twominutes4dGradingService $grading,
        private Twominutes4dTop24Sync $top24Sync,
        private MarcDumpScheduleConverter $marcDumpConverter
    ) {}

    public function pageMeta(?string $sport = 'nba'): array
    {
        $sport = strtolower(trim((string) $sport)) ?: 'nba';
        $meta = [
            'sport' => $sport,
            'dates' => $this->repository->latestDates($sport)->map(fn ($d) => Carbon::parse($d)->format('Y-m-d'))->values()->all(),
            'total' => $this->repository->countForSport($sport),
            'filenames' => $this->repository->distinctFilenames($sport),
            'weeks' => [],
        ];

        if (in_array($sport, ['cfb', 'nfl'], true)) {
            $meta['weeks'] = $this->weeks->recentWeeks($sport);
        }

        if ($sport === 'cfb') {
            $meta['top24'] = $this->top24Status(null);
        }

        return $meta;
    }

    /**
     * CFB Playoff Top 24 anchor status for admin UI.
     *
     * @return array{is_top24:?bool,team:?string,teams:list<string>,count:int}
     */
    public function top24Status(?string $team = null): array
    {
        $lookup = $this->top24Sync->top24Lookup();
        $teams = $this->top24Sync->publicTeamKeysList();
        sort($teams);

        $team = $team !== null ? trim($team) : null;
        $isTop24 = null;
        if ($team !== null && $team !== '') {
            $isTop24 = $this->top24Sync->teamIsTop24($team, $lookup);
        }

        return [
            'is_top24' => $isTop24,
            'team' => $team,
            'teams' => $teams,
            'count' => count($lookup),
        ];
    }

    public function datatable(array $request): array
    {
        $sport = strtolower(trim((string) ($request['sport'] ?? 'nba'))) ?: 'nba';
        $filters = [
            'sport' => $sport,
            'game_date' => $request['game_date'] ?? null,
            'tc' => $request['tc'] ?? null,
            'team' => $request['team'] ?? null,
            'sport_week' => $request['sport_week'] ?? null,
            'qualify_bucket' => $request['qualify_bucket'] ?? null,
            'surface' => $request['surface'] ?? null,
            'premium' => filter_var($request['premium'] ?? false, FILTER_VALIDATE_BOOLEAN),
        ];

        // Resolve Tue–Mon bounds so Week N matches by game_date (e.g. Week 2 → 2026-09-08..14).
        if ($filters['sport_week'] !== null && $filters['sport_week'] !== ''
            && in_array($sport, ['cfb', 'nfl'], true)
        ) {
            $bounds = $this->weeks->weekBounds($sport, (int) $filters['sport_week']);
            if ($bounds) {
                $filters['week_from'] = $bounds['from'];
                $filters['week_to'] = $bounds['to'];
            }
        }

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
            $gameDate = optional($row->game_date)->format('Y-m-d');
            $sportWeek = $row->sport_week;
            if ($sportWeek === null && $gameDate && in_array((string) $row->sport, ['cfb', 'nfl'], true)) {
                $sportWeek = $this->weeks->weekIndex((string) $row->sport, $gameDate);
            }

            $data[] = [
                'uuid' => $row->uuid,
                'game_date' => $gameDate,
                'sport_week' => $sportWeek,
                'rot' => $row->rot,
                'tc' => $row->tc,
                'team' => $row->team,
                'mrt' => $row->mrt,
                'streak' => $row->streak,
                'qualify_bucket' => $row->qualify_bucket,
                'is_national_tv' => (bool) $row->is_national_tv,
                'is_top24' => (bool) $row->is_top24,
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
                'su_grade' => $row->su_grade,
                'ats_grade' => $row->ats_grade,
                'ou_grade' => $row->ou_grade,
                'ty_string' => $this->truncate((string) $row->ty_string, 80),
                'criteria_num' => $row->criteria_num,
                'criteria_code' => $row->criteria_code,
                'source_filename' => $row->source_filename,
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

        $scheduleConverted = false;
        if (in_array($ext, ['xlsx', 'xls'], true)) {
            [$header, $matrix] = $this->xlsxReader->read($file->getRealPath());
            $rows = $this->mapMatrixRows($header, $matrix, $sport);
        } else {
            $raw = file_get_contents($file->getRealPath());
            if ($raw === false || $raw === '') {
                throw new InvalidArgumentException('Import file is empty.');
            }
            // Marc CB-NEW / Claude schedule dumps have no Rot — convert before headerMap.
            if ($this->marcDumpConverter->looksLikeScheduleDump($raw)) {
                $rows = $this->marcDumpConverter->convertRaw($raw, $sport, $this->weeks);
                $scheduleConverted = true;
            } else {
                $rows = $this->parseDelimited($raw, $sport);
            }
        }

        if ($rows === []) {
            throw new InvalidArgumentException(
                $scheduleConverted
                    ? 'Schedule dump had no non-Z subject rows to import.'
                    : 'No data rows found in import file.'
            );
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
        $filename = $file->getClientOriginalName();
        $result = $this->repository->replaceImport(
            $sport,
            $gameDates,
            $rows,
            $batch,
            $filename
        );

        return [
            'imported' => $result['imported'],
            'replaced' => $result['replaced'],
            'replace_mode' => $result['replace_mode'],
            'sport' => $sport,
            'game_date' => $gameDate,
            'game_dates' => $gameDates,
            'import_batch' => $batch,
            'filename' => $filename,
            'schedule_converted' => $scheduleConverted,
        ];
    }

    /**
     * @return list<array{name:string,logo:?string}>
     */
    public function teams(string $sport): array
    {
        return $this->repository->teamsForSport(strtolower(trim($sport)) ?: 'cfb');
    }

    /**
     * @return array<string, mixed>
     */
    public function updateRole(string $uuid, ?string $role): array
    {
        $row = $this->repository->updateRole($uuid, $role);
        if (! $row) {
            throw new InvalidArgumentException('Record not found.');
        }

        return $this->rowPayload($row);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function store(array $input): array
    {
        $sport = strtolower(trim((string) ($input['sport'] ?? 'nba'))) ?: 'nba';
        $streak = isset($input['streak']) ? trim((string) $input['streak']) : null;
        $enrich = $this->qualifier->enrichFromStreak($streak);
        $gameDate = $this->nullableDate($input['game_date'] ?? null);

        $attrs = [
            'uuid' => (string) Str::uuid(),
            'sport' => $sport,
            'rot' => isset($input['rot']) && $input['rot'] !== '' ? (int) $input['rot'] : null,
            'tc' => $this->nullableString($input['tc'] ?? null),
            'game_date' => $gameDate,
            'sport_week' => $this->weeks->weekIndex($sport, $gameDate),
            'team' => trim((string) ($input['team'] ?? '')),
            'mrt' => $this->nullableString($input['mrt'] ?? null),
            'streak' => $streak === '' ? null : $streak,
            'streak_wins' => $enrich['streak_wins'],
            'streak_losses' => $enrich['streak_losses'],
            'qualify_bucket' => $enrich['qualify_bucket'],
            'is_national_tv' => filter_var($input['is_national_tv'] ?? false, FILTER_VALIDATE_BOOLEAN),
            'is_top24' => array_key_exists('is_top24', $input)
                ? filter_var($input['is_top24'], FILTER_VALIDATE_BOOLEAN)
                : ($sport === 'cfb' && $this->top24Sync->teamIsTop24((string) ($input['team'] ?? ''))),
            'type' => $this->nullableString($input['type'] ?? null),
            'role' => $this->nullableString($input['role'] ?? null),
            'current_line' => $this->nullableString($input['current_line'] ?? null),
            'avg_line' => $this->nullableString($input['avg_line'] ?? null),
            'avg_ld' => $this->nullableString($input['avg_ld'] ?? null),
            'this_year' => $this->nullableString($input['this_year'] ?? null),
            'overall' => $this->nullableString($input['overall'] ?? null),
            'pct' => $this->nullableString($input['pct'] ?? null),
            'loss_1' => $this->nullableString($input['loss_1'] ?? null),
            'loss_2' => $this->nullableString($input['loss_2'] ?? null),
            'loss_3' => $this->nullableString($input['loss_3'] ?? null),
        ];

        if ($attrs['team'] === '') {
            throw new InvalidArgumentException('Team is required.');
        }

        $row = $this->repository->createRow($attrs);

        return $this->rowPayload($row);
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array<string, mixed>
     */
    public function update(string $uuid, array $input): array
    {
        $row = $this->repository->findByUuid($uuid);
        if (! $row) {
            throw new InvalidArgumentException('Record not found.');
        }

        $attrs = [];
        foreach ([
            'tc', 'team', 'mrt', 'streak', 'type', 'role', 'current_line', 'avg_line', 'avg_ld',
            'this_year', 'overall', 'pct', 'loss_1', 'loss_2', 'loss_3',
        ] as $key) {
            if (array_key_exists($key, $input)) {
                $attrs[$key] = $this->nullableString($input[$key]);
            }
        }
        if (array_key_exists('rot', $input)) {
            $attrs['rot'] = $input['rot'] === '' || $input['rot'] === null ? null : (int) $input['rot'];
        }
        if (array_key_exists('game_date', $input)) {
            $attrs['game_date'] = $this->nullableDate($input['game_date']);
            $attrs['sport_week'] = $this->weeks->weekIndex((string) $row->sport, $attrs['game_date']);
        }
        if (array_key_exists('is_national_tv', $input)) {
            $attrs['is_national_tv'] = filter_var($input['is_national_tv'], FILTER_VALIDATE_BOOLEAN);
        }
        if (array_key_exists('is_top24', $input)) {
            $attrs['is_top24'] = filter_var($input['is_top24'], FILTER_VALIDATE_BOOLEAN);
        }
        if (array_key_exists('streak', $input) || isset($attrs['streak'])) {
            $streak = $attrs['streak'] ?? $row->streak;
            $enrich = $this->qualifier->enrichFromStreak($streak);
            $attrs['streak_wins'] = $enrich['streak_wins'];
            $attrs['streak_losses'] = $enrich['streak_losses'];
            $attrs['qualify_bucket'] = $enrich['qualify_bucket'];
        }

        $updated = $this->repository->updateRow($uuid, $attrs);
        if (! $updated) {
            throw new InvalidArgumentException('Record not found.');
        }

        return $this->rowPayload($updated);
    }

    public function destroy(string $uuid): void
    {
        if (! $this->repository->deleteByUuid($uuid)) {
            throw new InvalidArgumentException('Record not found.');
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function grade(string $sport, ?int $week = null, ?string $gameDate = null): array
    {
        return $this->grading->gradeSportWeek($sport, $week, $gameDate);
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function parseDelimited(string $raw, string $sport): array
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

        return $this->mapMatrixRows($header, $matrix, $sport);
    }

    /**
     * @param  list<string>  $header
     * @param  list<list<string>>  $matrix
     * @return list<array<string, mixed>>
     */
    private function mapMatrixRows(array $header, array $matrix, string $sport): array
    {
        $map = $this->headerMap($header);
        $out = [];
        $top24Lookup = $sport === 'cfb' ? $this->top24Sync->top24Lookup() : [];

        foreach ($matrix as $cols) {
            if (count($cols) < 5) {
                continue;
            }
            $get = fn (string $key) => trim((string) ($cols[$map[$key]] ?? ''));

            $team = $get('Team');
            if ($team === '') {
                continue;
            }

            $streak = $this->nullable($get('Streak'));
            $enrich = $this->qualifier->enrichFromStreak($streak);
            $gameDate = $this->parseDate($get('Date'));
            $role = $this->nullable($get('Role'));
            $type = $this->nullable($get('Type'));
            $mrt = $this->nullable($get('MRT'));
            $stringFull = $this->nullable($get('String'));

            $out[] = [
                'uuid' => (string) Str::uuid(),
                'rot' => $this->toInt($get('Rot')),
                'tc' => $get('TC') !== '' ? $get('TC') : null,
                'game_date' => $gameDate,
                'sport_week' => $this->weeks->weekIndex($sport, $gameDate),
                'team' => $team,
                'mrt' => $mrt,
                'streak' => $streak,
                'streak_wins' => $enrich['streak_wins'],
                'streak_losses' => $enrich['streak_losses'],
                'qualify_bucket' => $enrich['qualify_bucket'],
                'is_national_tv' => $this->qualifier->looksLikeNationalTv($role, $mrt, $stringFull, $type) ? 1 : 0,
                'is_top24' => ($sport === 'cfb' && $this->top24Sync->teamIsTop24($team, $top24Lookup)) ? 1 : 0,
                'loss_1' => $this->nullable($get('1-Loss')),
                'loss_2' => $this->nullable($get('2-loss')),
                'loss_3' => $this->nullable($get('3-Loss')),
                'type' => $type,
                'role' => $role,
                'current_line' => $this->nullable($get('Current Line')),
                'avg_line' => $this->nullable($get('AVG Line')),
                'avg_ld' => $this->nullable($get('AVG LD')),
                'this_year' => $this->nullable($get('This Year')),
                'overall' => $this->nullable($get('Overall')),
                'pct' => $this->normalizePct($get('PCT')),
                'string_full' => $stringFull,
                'ty_string' => $this->nullable($get('TY String')),
                'criteria_num' => $this->toInt($get('Criteria#')),
                'criteria_code' => $this->nullable($get('Criteria Code')),
            ];
        }

        return $out;
    }

    /**
     * @param  \App\Models\Twominutes4dRecord  $row
     * @return array<string, mixed>
     */
    private function rowPayload($row): array
    {
        return [
            'uuid' => $row->uuid,
            'team' => $row->team,
            'role' => $row->role,
            'sport' => $row->sport,
            'game_date' => optional($row->game_date)->format('Y-m-d'),
            'sport_week' => $row->sport_week,
            'streak' => $row->streak,
            'qualify_bucket' => $row->qualify_bucket,
            'is_national_tv' => (bool) $row->is_national_tv,
            'is_top24' => (bool) $row->is_top24,
        ];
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

    private function nullableDate($value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }

        return $this->parseDate((string) $value);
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

    private function nullableString($value): ?string
    {
        if ($value === null) {
            return null;
        }
        $value = trim((string) $value);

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
