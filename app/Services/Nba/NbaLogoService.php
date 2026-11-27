<?php

namespace App\Services\Nba;

use Illuminate\Support\Facades\DB;

/**
 * NBA team logos, with the same shape as the NFL and CFB helmet services so
 * the Score Buzz board can take whichever one its sport needs.
 *
 * Football keeps its helmets in a repository of filenames. The NBA has no such
 * map and does not need one: `teams.logo` already holds a usable path for 201
 * of the 205 basketball rows, and for all 30 teams the board can reach.
 *
 * Two teams are both named "Los Angeles" in `teams`, so a name lookup cannot
 * separate the Lakers from the Clippers. That is why the id is tried first and
 * the name is only a fallback for a side we could not resolve to an id; see
 * NbaBoardRoster::DISPLAY_NAMES for the other half of the same problem.
 */
class NbaLogoService
{
    private const LEAGUE = 3;

    /** @var array<int,string>|null  teams.team_id => logo path */
    private ?array $byId = null;

    /** @var array<string,string>|null  normalised name => logo path */
    private ?array $byName = null;

    /**
     * asset()-ready path (no leading slash), or null when nothing is known.
     *
     * $abbr is accepted and ignored: it exists so this is a drop-in for the
     * helmet services, which do use it.
     */
    public function pathForOddsTeam(?int $teamId, ?string $teamName = null, ?string $abbr = null): ?string
    {
        $this->load();

        if ($teamId !== null && isset($this->byId[$teamId])) {
            return $this->byId[$teamId];
        }

        $key = self::normalise($teamName);

        return $key === '' ? null : ($this->byName[$key] ?? null);
    }

    private function load(): void
    {
        if ($this->byId !== null) {
            return;
        }

        $this->byId = [];
        $this->byName = [];

        $rows = DB::table('teams')
            ->where('league_id', self::LEAGUE)
            ->whereNotNull('logo')
            ->where('logo', '<>', '')
            ->orderBy('id')
            ->get(['team_id', 'team_name', 'logo']);

        foreach ($rows as $row) {
            $logo = ltrim(trim((string) $row->logo), '/');
            if ($logo === '' || $row->team_id === null) {
                continue;
            }

            $this->byId[(int) $row->team_id] = $logo;

            // First row wins, so the ambiguous "Los Angeles" resolves the same
            // way every load rather than however the rows come back. Anything
            // that needs the right one of the two must pass an id.
            $key = self::normalise($row->team_name);
            if ($key !== '' && ! isset($this->byName[$key])) {
                $this->byName[$key] = $logo;
            }
        }
    }

    /** Foe names arrive upper-cased from the feed ("SAN ANTONIO"). */
    private static function normalise(?string $name): string
    {
        $name = strtolower(trim((string) $name));
        $name = preg_replace('/[^a-z0-9]+/', ' ', $name) ?? $name;

        return trim((string) $name);
    }
}
