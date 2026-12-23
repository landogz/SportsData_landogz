<?php

namespace App\Repositories\CbbScheduleBuilder;

class CbbScheduleBuilderRepository
{
    /** @return array{teams: array<string, string>, conferences: list<string>, default_conferences: list<string>} */
    public function meta(): array
    {
        $teams = $this->loadTeams();
        $fromTeams = array_values(array_unique(array_filter(array_values($teams))));
        sort($fromTeams);

        $all = config('cbb_schedule_builder.all_conferences', []);
        $merged = array_values(array_unique(array_merge($all, $fromTeams)));
        sort($merged);

        return [
            'teams' => $teams,
            'conferences' => $merged,
            'default_conferences' => array_values(config('cbb_schedule_builder.default_conferences', [])),
        ];
    }

    /** @return array<string, string> Team UPPER => Conf */
    public function loadTeams(): array
    {
        $path = (string) config('cbb_schedule_builder.teams_path', '');
        if ($path === '' || ! is_file($path)) {
            $fallback = resource_path('cbb-schedule-builder/CB_Teams.txt');
            $path = is_file($fallback) ? $fallback : '';
        }
        if ($path === '') {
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
            $name = strtoupper(trim((string) ($parts[0] ?? '')));
            if ($name === '' || ($i === 0 && $name === 'TEAM')) {
                continue;
            }
            if (str_starts_with($name, 'Z')) {
                continue;
            }
            $conf = strtoupper(trim((string) ($parts[1] ?? '')));
            if (in_array($conf, ['???', 'CONFERENCE'], true)) {
                $conf = '';
            }
            $out[$name] = $conf;
        }

        return $out;
    }
}
