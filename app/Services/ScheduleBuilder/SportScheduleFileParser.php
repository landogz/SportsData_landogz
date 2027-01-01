<?php

namespace App\Services\ScheduleBuilder;

use App\Services\CbbScheduleBuilder\ScheduleRowHelper;

class SportScheduleFileParser
{
    public function __construct(
        private SportTeamMapper $mapper,
    ) {}

    /**
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    public function parse(string $sport, string $text, array $teams): array
    {
        $sport = strtolower(trim($sport));
        $text = $this->stripBom($text);
        $lines = preg_split("/\r\n|\n|\r/", $text) ?: [];
        $header = null;
        $rows = [];

        foreach ($lines as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $cells = $this->splitLine($line);
            if ($cells === []) {
                continue;
            }
            if ($header === null && $this->looksLikeHeader($cells)) {
                $header = $this->headerMap($cells);

                continue;
            }
            $mapped = $header !== null
                ? $this->rowFromHeader($cells, $header)
                : $this->rowFromPosition($sport, $cells);
            $row = $this->toBuilderRow($sport, $mapped, $teams);
            if ($row !== null) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    private function stripBom(string $text): string
    {
        if (str_starts_with($text, "\xEF\xBB\xBF")) {
            $text = substr($text, 3);
        }
        // Some NBA dumps start with a garbled BOM before Team.
        if (preg_match('/Team[,\\t]/', $text, $m, PREG_OFFSET_CAPTURE)) {
            $pos = (int) $m[0][1];
            if ($pos > 0 && $pos < 8) {
                $text = substr($text, $pos);
            }
        }

        return $text;
    }

    /** @return list<string> */
    private function splitLine(string $line): array
    {
        if (str_contains($line, "\t")) {
            $parts = explode("\t", $line);
        } else {
            $parts = str_getcsv($line) ?: [];
        }

        return array_map(static fn ($v) => trim((string) $v), $parts);
    }

    /** @param  list<string>  $cells */
    private function looksLikeHeader(array $cells): bool
    {
        $first = strtoupper($cells[0] ?? '');

        return $first === 'TEAM' || $first === 'TEAMNAME';
    }

    /**
     * @param  list<string>  $cells
     * @return array<string, int>
     */
    private function headerMap(array $cells): array
    {
        $map = [];
        foreach ($cells as $i => $name) {
            $key = strtolower(preg_replace('/[^a-z0-9]+/i', '', $name) ?? $name);
            if ($key === '' || isset($map[$key])) {
                continue;
            }
            $map[$key] = $i;
        }

        return $map;
    }

    /**
     * @param  list<string>  $cells
     * @param  array<string, int>  $header
     * @return array<string, string>
     */
    private function rowFromHeader(array $cells, array $header): array
    {
        $get = static function (array $keys) use ($cells, $header): string {
            foreach ($keys as $key) {
                if (isset($header[$key])) {
                    return (string) ($cells[$header[$key]] ?? '');
                }
            }

            return '';
        };

        return [
            'team' => $get(['team']),
            'foe' => $get(['foe', 'opponent']),
            'date' => $get(['date']),
            'site' => $get(['site']),
            'line' => $get(['line', 'spread']),
            'ou_line' => $get(['ouline', 'ou', 'total']),
            't_score' => $get(['tscore', 'score']),
            'f_score' => $get(['fscore']),
            'rvng' => $get(['rvng']),
        ];
    }

    /**
     * @param  list<string>  $cells
     * @return array<string, string>
     */
    private function rowFromPosition(string $sport, array $cells): array
    {
        $n = count($cells);
        if ($sport === 'nba' && $n >= 10 && $this->looksLikeDate($cells[2] ?? '')) {
            // Team,Foe,Date,TScore,FScore,SU,ATS,OULINE,OUATS,RVNG
            return [
                'team' => $cells[0] ?? '',
                'foe' => $cells[1] ?? '',
                'date' => $cells[2] ?? '',
                'site' => $n >= 12 ? ($cells[3] ?? '') : '',
                'line' => $n >= 12 ? ($cells[4] ?? '') : '',
                'ou_line' => $n >= 12 ? ($cells[5] ?? '') : ($cells[7] ?? ''),
                't_score' => $n >= 12 ? ($cells[6] ?? '') : ($cells[3] ?? ''),
                'f_score' => $n >= 12 ? ($cells[7] ?? '') : ($cells[4] ?? ''),
                'rvng' => $n >= 12 ? ($cells[11] ?? '') : ($cells[9] ?? ''),
            ];
        }
        if ($sport === 'cfb' && $n >= 9) {
            return [
                'team' => $cells[0] ?? '',
                'foe' => $cells[1] ?? '',
                'date' => '',
                'site' => $cells[2] ?? '',
                'line' => $cells[7] ?? '',
                'ou_line' => $cells[8] ?? '',
                't_score' => $cells[5] ?? '',
                'f_score' => $cells[6] ?? '',
                'rvng' => '',
            ];
        }
        if ($sport === 'nfl' && $n >= 8) {
            return [
                'team' => $cells[0] ?? '',
                'foe' => $cells[1] ?? '',
                'date' => $cells[4] ?? '',
                'site' => $cells[2] ?? '',
                'line' => $n >= 10 ? ($cells[8] ?? '') : '',
                'ou_line' => $n >= 10 ? ($cells[9] ?? '') : '',
                't_score' => $cells[6] ?? '',
                'f_score' => $cells[7] ?? '',
                'rvng' => $cells[3] ?? '',
            ];
        }

        return [
            'team' => $cells[0] ?? '',
            'foe' => $cells[1] ?? '',
            'date' => $cells[2] ?? '',
            'site' => '',
            'line' => '',
            'ou_line' => '',
            't_score' => '',
            'f_score' => '',
            'rvng' => '',
        ];
    }

    /**
     * @param  array<string, string>  $mapped
     * @param  array<string, string>  $teams
     * @return array<string, mixed>|null
     */
    private function toBuilderRow(string $sport, array $mapped, array $teams): ?array
    {
        $teamRaw = trim((string) ($mapped['team'] ?? ''));
        $foeRaw = trim((string) ($mapped['foe'] ?? ''));
        if ($teamRaw === '' || $foeRaw === '') {
            return null;
        }

        $team = $this->keepName($sport, $teamRaw, $teams);
        $foe = $this->keepName($sport, $foeRaw, $teams);
        $date = ScheduleRowHelper::normalizeDate((string) ($mapped['date'] ?? ''));
        $site = strtoupper(trim((string) ($mapped['site'] ?? '')));
        $rvng = trim((string) ($mapped['rvng'] ?? ''));

        return [
            'team' => $team,
            'foe' => $foe,
            'date' => $date,
            'site' => $site,
            'line' => ScheduleRowHelper::nullableFloat($mapped['line'] ?? null),
            'ou_line' => ScheduleRowHelper::nullableFloat($mapped['ou_line'] ?? null),
            't_score' => ScheduleRowHelper::nullableInt($mapped['t_score'] ?? null),
            'f_score' => ScheduleRowHelper::nullableInt($mapped['f_score'] ?? null),
            't_conf' => (string) ($teams[strtoupper($team)] ?? ''),
            'f_conf' => str_starts_with(strtoupper($foe), 'Z') ? '' : (string) ($teams[strtoupper($foe)] ?? ''),
            'rvng' => $rvng !== '' ? $rvng : 'Z0',
            'key' => $date !== '' ? ScheduleRowHelper::makeKey($team, $date) : ScheduleRowHelper::cleanKey($team),
            'source' => 'upload',
            'rot' => null,
        ];
    }

    /** @param  array<string, string>  $teams */
    private function keepName(string $sport, string $raw, array $teams): string
    {
        $raw = trim($raw);
        if ($raw === '') {
            return $raw;
        }
        // Keep Marc Z-prefixed non-list foes as written.
        if (str_starts_with(strtoupper($raw), 'Z') && ! isset($teams[strtoupper($raw)])) {
            return $raw;
        }
        $hit = $this->mapper->mapName($sport, $raw, $teams);

        return $hit['edit'] ? $hit['name'] : $raw;
    }

    private function looksLikeDate(string $raw): bool
    {
        return (bool) preg_match('/^\d{1,2}[\/.\-]\d{1,2}[\/.\-]\d{2,4}$/', trim($raw));
    }
}
