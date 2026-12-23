<?php

namespace App\Services\CbbScheduleBuilder;

/**
 * Marc CB-NEW_* dump (no header).
 * Cols: Team, Foe, Date, Line, Site, TScore, FScore, … TConf@9, FConf@10, Key@11, OULine@17
 */
class MarcDumpParser
{
    /**
     * @param  array<string, string>  $teams
     * @return list<array<string, mixed>>
     */
    public function parse(string $text, array $teams): array
    {
        $rows = [];
        foreach (preg_split("/\r\n|\n|\r/", $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            // Skip Diana MSG / Claude header lines
            if (preg_match('/^(MSG|CBB\b)/i', $line) || preg_match('/^Team\tFoe\t/i', $line)) {
                continue;
            }
            $parts = preg_split("/\t/", $line) ?: [];
            if (count($parts) < 5) {
                continue;
            }

            // Claude enriched: Team Foe Date Site Line OULine TScore FScore TConf FConf RVNG [Key]
            if ($this->isClaudeEnriched($parts)) {
                $rows[] = $this->fromClaudeEnriched($parts, $teams);
                continue;
            }

            $team = $this->normalizeName((string) $parts[0]);
            $foe = $this->normalizeName((string) $parts[1]);
            if ($team === '' || $foe === '') {
                continue;
            }

            $dateRaw = trim((string) $parts[2]);
            $date = ScheduleRowHelper::normalizeDate($dateRaw);
            if ($date === '') {
                continue;
            }

            $lineVal = ScheduleRowHelper::nullableFloat($parts[3] ?? null);
            $site = trim((string) ($parts[4] ?? 'H1'));
            $tScore = ScheduleRowHelper::nullableInt($parts[5] ?? null);
            $fScore = ScheduleRowHelper::nullableInt($parts[6] ?? null);
            $tConfRaw = strtoupper(trim((string) ($parts[9] ?? '')));
            $fConfRaw = strtoupper(trim((string) ($parts[10] ?? '')));
            $keyDump = trim((string) ($parts[11] ?? ''));
            $ou = ScheduleRowHelper::nullableFloat($parts[17] ?? null);

            $tConf = ScheduleRowHelper::resolveConf($tConfRaw, $team, $teams);
            $fConf = ScheduleRowHelper::resolveConf($fConfRaw, $foe, $teams);
            $key = $keyDump !== '' ? $keyDump : ScheduleRowHelper::makeKey($team, $date);

            $row = [
                'team' => $team,
                'foe' => $foe,
                'date' => $date,
                'site' => $site !== '' ? $site : 'H1',
                'line' => $lineVal,
                'ou_line' => $ou,
                't_score' => $tScore,
                'f_score' => $fScore,
                't_conf' => $tConf,
                'f_conf' => $fConf,
                'rvng' => 'Z0',
                'key' => $key,
                'source' => 'dump',
                'rot' => null,
            ];
            if (count($parts) >= 13) {
                $row['dump_35'] = array_map(static fn ($v) => (string) $v, array_slice(array_pad($parts, 17, ''), 0, 17));
            }
            $rows[] = $row;
        }

        return $rows;
    }

    public function looksLike(string $text): bool
    {
        $sample = '';
        foreach (preg_split("/\r\n|\n|\r/", $text) ?: [] as $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $sample = $line;
            break;
        }
        if ($sample === '') {
            return false;
        }
        if (preg_match('/^(MSG|CBB\b|Team\t)/i', $sample)) {
            return false;
        }
        if (preg_match('/^\d{3}\s+\S/', $sample)) {
            return false;
        }
        $parts = preg_split("/\t/", $sample) ?: [];

        return count($parts) >= 5 && ! preg_match('/^\d{1,2}\/\d{1,2}\/\d{2,4}$/', (string) ($parts[0] ?? ''));
    }

    private function normalizeName(string $name): string
    {
        $name = preg_replace('/\s+/', ' ', trim($name)) ?? '';
        if ($name === '') {
            return '';
        }
            if (($name[0] === 'z' || $name[0] === 'Z') && strlen($name) > 1 && $name[1] !== ' ') {
                return ScheduleRowHelper::listName('Z'.strtoupper(substr($name, 1)));
            }

            return ScheduleRowHelper::listName(strtoupper($name));
        }

    /** @param  list<string>  $parts */
    private function isClaudeEnriched(array $parts): bool
    {
        // Site at [3] looks like H1/A1/N and Line at [4] is numeric — Marc dump has Line at [3], Site at [4]
        $site = strtoupper(trim((string) ($parts[3] ?? '')));
        $maybeLine = $parts[4] ?? null;

        return (bool) preg_match('/^(H\d+|A\d+|N)$/', $site)
            && (is_numeric($maybeLine) || $maybeLine === '' || $maybeLine === null)
            && count($parts) >= 11;
    }

    /**
     * @param  list<string>  $parts
     * @param  array<string, string>  $teams
     * @return array<string, mixed>
     */
    private function fromClaudeEnriched(array $parts, array $teams): array
    {
        $team = $this->normalizeName((string) $parts[0]);
        $foe = $this->normalizeName((string) $parts[1]);
        $date = ScheduleRowHelper::normalizeDate(trim((string) $parts[2]));
        $site = trim((string) ($parts[3] ?? 'H1'));
        $lineVal = ScheduleRowHelper::nullableFloat($parts[4] ?? null);
        $ou = ScheduleRowHelper::nullableFloat($parts[5] ?? null);
        $tScore = ScheduleRowHelper::nullableInt($parts[6] ?? null);
        $fScore = ScheduleRowHelper::nullableInt($parts[7] ?? null);
        $tConf = ScheduleRowHelper::resolveConf((string) ($parts[8] ?? ''), $team, $teams);
        $fConf = ScheduleRowHelper::resolveConf((string) ($parts[9] ?? ''), $foe, $teams);
        $rvng = trim((string) ($parts[10] ?? 'Z0')) ?: 'Z0';
        $key = trim((string) ($parts[11] ?? ''));
        if ($key === '') {
            $key = ScheduleRowHelper::makeKey($team, $date);
        }

        return [
            'team' => $team,
            'foe' => $foe,
            'date' => $date,
            'site' => $site !== '' ? $site : 'H1',
            'line' => $lineVal,
            'ou_line' => $ou,
            't_score' => $tScore,
            'f_score' => $fScore,
            't_conf' => $tConf,
            'f_conf' => $fConf,
            'rvng' => $rvng,
            'key' => $key,
            'source' => 'dump',
            'rot' => null,
        ];
    }
}
