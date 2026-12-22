<?php

namespace App\Services\Bobo;

use App\Repositories\Bobo\BoboRepository;
use App\Services\Insidescore\InmateExchangeExportService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use InvalidArgumentException;
use Throwable;

class BoboService
{
    public function __construct(
        private readonly BoboRepository $repository,
        private readonly BoboBoxScoreBackupService $boxScoreBackup
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function buildPage(): array
    {
        return $this->repository->pageMeta();
    }

    /**
     * @param  array{sport: string, date: string, markets: list<string>}  $input
     * @return array{text: string, sport: string, date: string, markets: list<string>, rows: int, mode: string}
     */
    public function generate(array $input): array
    {
        $sport = strtoupper(trim((string) ($input['sport'] ?? '')));
        $date = trim((string) ($input['date'] ?? ''));
        $markets = array_values(array_unique(array_filter(array_map('strval', $input['markets'] ?? []))));

        $sports = config('bobo.sports', []);
        if (! isset($sports[$sport])) {
            throw new InvalidArgumentException('Select a configured sport.');
        }
        if ($date === '' || ! preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            throw new InvalidArgumentException('Select a valid date.');
        }
        if ($markets === []) {
            throw new InvalidArgumentException('Select at least one market.');
        }

        $allowed = array_keys($sports[$sport]['markets'] ?? []);
        foreach ($markets as $marketKey) {
            if (! in_array($marketKey, $allowed, true) || ! isset($sports[$sport]['markets'][$marketKey])) {
                throw new InvalidArgumentException('Invalid market selection.');
            }
        }

        $isYesterday = $this->isYesterday($date);
        $dayName = strtoupper(Carbon::parse($date, 'America/New_York')->format('l'));
        $brand = (string) config('bobo.brand', 'bobos');
        $sections = [];
        $gradeRows = [];
        $rowCount = 0;
        $backupSources = [];

        $backupLookup = ['by_name' => [], 'sources' => [], 'count' => 0];
        // Basketball box-score backup is NBA/WNBA only — skip for NFL until a football grader exists.
        if ($isYesterday && in_array($sport, ['NBA', 'WNBA'], true)) {
            $wnbaGameUrls = array_values(array_filter(array_map(
                'strval',
                (array) config('bobo.wnba_boxscore_urls', [])
            )));
            $backupLookup = $this->boxScoreBackup->buildLookup($sport, $date, $wnbaGameUrls);
            $backupSources = $backupLookup['sources'] ?? [];
        }

        foreach ($markets as $marketKey) {
            $marketCfg = $sports[$sport]['markets'][$marketKey];
            $marketId = (string) ($marketCfg['id_combo'] ?? $marketCfg['id']);
            $targetMarketId = (int) $marketCfg['id'];
            $propSuffix = (string) $marketCfg['prop_suffix'];
            $sectionLabel = (string) $marketCfg['label'];

            try {
                $query = [
                    'sport' => $sport,
                    'market_id' => $marketId,
                    'date' => $date,
                ];

                // Past dates are closed on BettingPros — upcoming returns empty.
                if ($this->isTodayOrFuture($date)) {
                    $query['event_status'] = 'upcoming';
                }

                $payload = $this->repository->fetchAllProps($query);
            } catch (Throwable $e) {
                throw new InvalidArgumentException($e->getMessage(), 0, $e);
            }

            if ($isYesterday) {
                $mapped = $this->mapGradeProps(
                    $payload['props'],
                    $targetMarketId,
                    $propSuffix,
                    $marketKey,
                    $backupLookup['by_name'] ?? []
                );
                $gradeRows = array_merge($gradeRows, $mapped);
                $rowCount += count($mapped);
            } else {
                $rows = $this->mapProps($payload['props'], $targetMarketId, $propSuffix);
                $rowCount += count($rows);
                $sections[] = $this->formatSection($dayName, $brand, $sport, $sectionLabel, $rows);
            }
        }

        if ($isYesterday) {
            usort($gradeRows, static function (array $a, array $b): int {
                $cmp = abs($b['diff']) <=> abs($a['diff']);
                if ($cmp !== 0) {
                    return $cmp;
                }

                return strcasecmp($a['player'], $b['player']);
            });

            return [
                'text' => $this->formatGradeBoard($sport, $dayName, $gradeRows),
                'sport' => $sport,
                'date' => $date,
                'markets' => $markets,
                'rows' => $rowCount,
                'mode' => 'grade',
                'backup_sources' => $backupSources,
            ];
        }

        return [
            'text' => implode("\n\n", $sections),
            'sport' => $sport,
            'date' => $date,
            'markets' => $markets,
            'rows' => $rowCount,
            'mode' => 'projection',
        ];
    }

    /**
     * Same NFL board as generate(), written as Corrlinks TXT file(s) under storage/bobos/{date}.
     *
     * @param  array{sport: string, date: string, markets: list<string>}  $input
     * @return array<string, mixed>
     */
    public function generateNflFile(array $input): array
    {
        $result = $this->generate($input);
        $empty = ((int) ($result['rows'] ?? 0)) === 0;
        $full = (string) ($result['text'] ?? '');
        $relativeDir = 'bobos/'.$result['date'];
        $disk = Storage::disk('public');
        $disk->makeDirectory($relativeDir);

        foreach ($disk->files($relativeDir) as $old) {
            if (preg_match('/^nfl(_part\d+|_empty)?\.txt$/', basename($old))) {
                $disk->delete($old);
            }
        }

        $splitter = app(InmateExchangeExportService::class);
        $chunks = $empty ? [$full] : $splitter->splitByCharLimit($full, InmateExchangeExportService::MAX_CHARS);
        $files = [];
        $multi = ! $empty && count($chunks) > 1;

        foreach ($chunks as $i => $chunk) {
            $part = $i + 1;
            $filename = $empty
                ? 'nfl_empty.txt'
                : ($multi ? "nfl_part{$part}.txt" : 'nfl.txt');
            $relativePath = $relativeDir.'/'.$filename;
            $disk->put($relativePath, $chunk);
            $files[] = [
                'part' => $part,
                'filename' => $filename,
                'path' => 'storage/'.$relativePath,
                'url' => $disk->url($relativePath),
                'characters' => strlen($chunk),
            ];
            if ($empty) {
                break;
            }
        }

        $first = $files[0];

        return $result + [
            'empty' => $empty,
            'character_count' => strlen($full),
            'file_count' => count($files),
            'filename' => $first['filename'],
            'file' => $first['path'],
            'url' => $first['url'],
            'directory' => 'storage/'.$relativeDir,
            'directory_url' => $disk->url($relativeDir),
            'files' => $files,
        ];
    }

    /**
     * @param  list<array<string, mixed>>  $props
     * @return list<array{player: string, prop: string, proj: float, diff: float}>
     */
    private function mapProps(array $props, int $targetMarketId, string $propSuffix): array
    {
        $rows = [];

        foreach ($props as $prop) {
            $marketId = (int) ($prop['market_id'] ?? 0);
            if ($marketId !== $targetMarketId) {
                continue;
            }

            $player = trim((string) ($prop['participant']['name'] ?? ''));
            if ($player === '') {
                continue;
            }

            $line = $prop['over']['consensus_line'] ?? $prop['over']['line'] ?? $prop['under']['line'] ?? null;
            if ($line === null || $line === '') {
                continue;
            }

            $proj = $prop['projection']['value'] ?? null;
            $diff = $prop['projection']['diff'] ?? null;
            if ($proj === null || $diff === null) {
                continue;
            }

            $rows[] = [
                'player' => $player,
                'prop' => $this->formatOneDecimal((float) $line).' '.$propSuffix,
                'proj' => (float) $proj,
                'diff' => (float) $diff,
            ];
        }

        usort($rows, static function (array $a, array $b): int {
            $cmp = abs($b['diff']) <=> abs($a['diff']);
            if ($cmp !== 0) {
                return $cmp;
            }

            return strcasecmp($a['player'], $b['player']);
        });

        return $rows;
    }

    /**
     * @param  list<array<string, mixed>>  $props
     * @param  array<string, array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>  $backupByName
     * @return list<array{player: string, category: string, actual: string, line: string, grade: string, diff: float}>
     */
    private function mapGradeProps(
        array $props,
        int $targetMarketId,
        string $propSuffix,
        string $marketKey,
        array $backupByName = []
    ): array {
        $rows = [];

        foreach ($props as $prop) {
            $marketId = (int) ($prop['market_id'] ?? 0);
            if ($marketId !== $targetMarketId) {
                continue;
            }

            $player = trim((string) ($prop['participant']['name'] ?? ''));
            if ($player === '') {
                continue;
            }

            $lineRaw = $prop['over']['consensus_line'] ?? $prop['over']['line'] ?? $prop['under']['line'] ?? null;
            if ($lineRaw === null || $lineRaw === '') {
                continue;
            }

            $line = (float) $lineRaw;
            $diff = (float) ($prop['projection']['diff'] ?? 0);
            $side = strtolower(trim((string) ($prop['projection']['recommended_side'] ?? '')));
            if ($side === '' || ! in_array($side, ['over', 'under'], true)) {
                $side = $diff >= 0 ? 'over' : 'under';
            }

            $scoring = is_array($prop['scoring'] ?? null) ? $prop['scoring'] : [];
            $isScored = (bool) ($scoring['is_scored'] ?? false);
            $actualRaw = $scoring['actual'] ?? null;
            $isPush = (bool) ($scoring['is_push'] ?? false);

            // Backup: official WNBA.com / Basketball-Reference when BettingPros has no score yet.
            if ((! $isScored || $actualRaw === null || $actualRaw === '') && $backupByName !== []) {
                $backup = $this->boxScoreBackup->findPlayer($backupByName, $player);
                if ($backup !== null) {
                    $actualRaw = $marketKey === 'pra' ? $backup['pra'] : $backup['pts'];
                    $isScored = true;
                    $isPush = false;
                }
            }

            if (! $isScored || $actualRaw === null || $actualRaw === '') {
                continue;
            }

            $actual = (float) $actualRaw;
            if (! $isPush) {
                $isPush = abs($actual - $line) < 0.00001;
            }

            $grade = $isPush
                ? 'PUSH'
                : $this->gradeSide($side, $actual, $line);

            $lineText = $this->formatOneDecimal($line);

            $rows[] = [
                'player' => $player,
                'category' => $lineText.' '.$propSuffix,
                'actual' => $this->formatActual($actual),
                'line' => $lineText,
                'grade' => $grade,
                'diff' => $diff,
            ];
        }

        return $rows;
    }

    private function gradeSide(string $side, float $actual, float $line): string
    {
        if ($side === 'over') {
            return $actual > $line ? 'WIN' : 'LOSS';
        }

        return $actual < $line ? 'WIN' : 'LOSS';
    }

    /**
     * @param  list<array{player: string, prop: string, proj: float, diff: float}>  $rows
     */
    private function formatSection(string $dayName, string $brand, string $sport, string $sectionLabel, array $rows): string
    {
        $divider = str_repeat('-', 78);
        $lines = [];
        $lines[] = $dayName.'  '.$brand;
        $lines[] = $sport.' '.$sectionLabel;
        $lines[] = sprintf('%-28s%-28s%-8s%s', 'Player', 'Prop', 'Proj.', 'Proj. Diff');
        $lines[] = $divider;

        if ($rows === []) {
            $lines[] = 'No props found for this date.';
            $lines[] = $divider;

            return implode("\n", $lines);
        }

        foreach ($rows as $row) {
            $lines[] = sprintf(
                '%-28s%-28s%-8s%s',
                $this->clip($row['player'], 28),
                $this->clip($row['prop'], 28),
                $this->formatOneDecimal($row['proj']),
                $this->formatDiff($row['diff'])
            );
        }

        $lines[] = $divider;

        return implode("\n", $lines);
    }

    /**
     * @param  list<array{player: string, category: string, actual: string, line: string, grade: string, diff: float}>  $rows
     */
    private function formatGradeBoard(string $sport, string $dayName, array $rows): string
    {
        $lines = [];
        $lines[] = $sport.' PLAYER - PERFORMANCE GRADES ('.$dayName.')';
        $lines[] = sprintf(
            '%-23s | %-22s | %-6s | %-5s | %s',
            'PLAYER',
            'CATEGORY',
            'ACTUAL',
            'LINE',
            'GRADE'
        );

        if ($rows === []) {
            $lines[] = 'No scored props found for yesterday.';

            return implode("\n", $lines);
        }

        foreach ($rows as $row) {
            $lines[] = sprintf(
                '%-23s | %-22s | %-6s | %-5s | %s',
                $this->clip($row['player'], 23),
                $this->clip($row['category'], 22),
                $row['actual'],
                $row['line'],
                $row['grade']
            );
        }

        return implode("\n", $lines);
    }

    private function isTodayOrFuture(string $date): bool
    {
        $selected = Carbon::parse($date, 'America/New_York')->startOfDay();
        $today = Carbon::now('America/New_York')->startOfDay();

        return $selected->greaterThanOrEqualTo($today);
    }

    private function isYesterday(string $date): bool
    {
        $selected = Carbon::parse($date, 'America/New_York')->startOfDay();
        $yesterday = Carbon::now('America/New_York')->subDay()->startOfDay();

        return $selected->equalTo($yesterday);
    }

    private function formatOneDecimal(float $value): string
    {
        return number_format($value, 1, '.', '');
    }

    private function formatActual(float $value): string
    {
        if (abs($value - round($value)) < 0.00001) {
            return (string) (int) round($value);
        }

        return $this->formatOneDecimal($value);
    }

    private function formatDiff(float $diff): string
    {
        $rounded = round($diff, 1);
        if (abs($rounded) < 0.05) {
            return '0.0';
        }

        $body = number_format(abs($rounded), 1, '.', '');

        return $rounded > 0 ? '+'.$body : '-'.$body;
    }

    private function clip(string $value, int $width): string
    {
        if (mb_strlen($value) <= $width) {
            return $value;
        }

        return mb_substr($value, 0, max(1, $width - 1)).'…';
    }
}
