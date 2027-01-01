<?php

namespace App\Repositories\ScheduleBuilder;

class SportScheduleBuilderRepository
{
    /** @return list<string> */
    public function sports(): array
    {
        return array_keys((array) config('schedule_builder.sports', []));
    }

    public function isSport(string $sport): bool
    {
        $sport = strtolower(trim($sport));

        return $sport === 'cbb' || isset(config('schedule_builder.sports')[$sport]);
    }

    /** @return array<string, mixed> */
    public function sportConfig(string $sport): array
    {
        $sport = strtolower(trim($sport));
        $cfg = config('schedule_builder.sports.'.$sport);
        if (! is_array($cfg)) {
            throw new \InvalidArgumentException('Unknown sport');
        }

        return $cfg;
    }

    /** @return array<string, string> Team UPPER => Conf */
    public function loadTeams(string $sport): array
    {
        $cfg = $this->sportConfig($sport);
        $path = (string) ($cfg['teams_path'] ?? '');
        if ($path === '' || ! is_file($path)) {
            return [];
        }

        $out = [];
        $lines = file($path, FILE_IGNORE_NEW_LINES) ?: [];
        foreach ($lines as $i => $line) {
            $line = trim($line);
            if ($line === '') {
                continue;
            }
            $parts = preg_split("/\t+/", $line) ?: [];
            $name = trim((string) ($parts[0] ?? ''));
            if ($name === '' || ($i === 0 && strtoupper($name) === 'TEAM')) {
                continue;
            }
            $conf = strtoupper(trim((string) ($parts[1] ?? '')));
            $out[strtoupper($name)] = $conf;
            // Keep Marc's spelling for export (NBA city names are title case).
            $out['_spell:'.strtoupper($name)] = $name;
        }

        return $out;
    }

    /** @param  array<string, string>  $teams */
    public function spell(array $teams, string $upper): string
    {
        return (string) ($teams['_spell:'.strtoupper($upper)] ?? $upper);
    }
}
