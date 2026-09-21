<?php

namespace App\Console\Commands;

use App\Support\UpsertTouch;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Fills the NFL division "wing" panels in header_wings from played games.
 *
 * These panels were the last hand-maintained box on the 2026 page: every
 * column defaults to the string "0-0" and only ever changed when someone
 * typed into the admin screen, which is why they read 0-0 all season.
 *
 * Each header_wings row is a division, and its numbers are that division's
 * teams' combined records:
 *   - vs_divisions : one panel per opponent division, HF/RF/HD/RD. The list of
 *                    opponent divisions is whatever the row already carries, so
 *                    the yearly rotation stays admin-controlled.
 *   - non_div_*    : every game against a team outside the division.
 *   - su/ats/ou    : the division's straight-up, ATS and over/under records.
 *
 * Site and favourite/dog come from the role code (HFW = home favourite win),
 * the same source compute:situational-records uses. ATS is that role's result
 * letter; SU is the su column; OU is parsed from the ou column ("41' Und").
 */
class ComputeHeaderWings extends Command
{
    protected $signature = 'compute:header-wings
                            {--year= : Only this year, e.g. 2026}
                            {--dry-run : Show what would change without writing}';

    protected $description = 'Compute NFL division wing panels (vs-division, non-division, SU/ATS/OU) from played games';

    private const LEAGUE = 1;

    public function handle(): int
    {
        $dryRun = (bool) $this->option('dry-run');

        $rowsQuery = DB::table('header_wings');
        if ($this->option('year')) {
            $rowsQuery->where('year', (string) $this->option('year'));
        }
        $wingRows = $rowsQuery->get();

        if ($wingRows->isEmpty()) {
            $this->warn('No header_wings rows to compute.');

            return 0;
        }

        // team_id => "NFC East"
        $teamDivision = DB::table('teams')
            ->where('league_id', self::LEAGUE)
            ->whereNotNull('team_information')
            ->get(['team_id', 'team_information'])
            ->mapWithKeys(fn ($t) => [(int) $t->team_id => $this->normalizeDivision($t->team_information)])
            ->filter()
            ->all();

        $updated = 0;

        foreach ($wingRows->groupBy('year') as $year => $rowsForYear) {
            $games = $this->playedGames((string) $year);

            if ($games->isEmpty()) {
                $this->warn("  {$year}: no played games — leaving rows untouched.");
                continue;
            }

            foreach ($rowsForYear as $row) {
                $division = $this->normalizeDivision($row->division_name);
                if ($division === null) {
                    continue;
                }

                $payload = $this->computeDivision($division, $games, $teamDivision, $row->vs_divisions);

                if ($dryRun) {
                    $this->line(sprintf('  %-10s %-10s su=%-7s ats=%-7s ou=%-7s nonDiv HF %s / RF %s / HD %s / RD %s',
                        $year, $division, $payload['su'], $payload['ats'], $payload['ou'],
                        $payload['non_div_hf'], $payload['non_div_rf'],
                        $payload['non_div_hd'], $payload['non_div_rd']));
                    continue;
                }

                // $row is the full header_wings row; only write when the
                // computed wing differs, so a quiet week is a no-op.
                if (! UpsertTouch::differs($row, $payload)) {
                    continue;
                }

                DB::table('header_wings')->where('id', $row->id)->update(
                    $payload + ['updated_at' => now()]
                );
                $updated++;
            }
        }

        $this->info($dryRun
            ? 'Dry run complete — nothing written.'
            : "✅ header_wings updated ({$updated} rows).");

        return 0;
    }

    /** Completed games for a season, each with its opponent. */
    private function playedGames(string $season)
    {
        return DB::table('upcoming_events as ue1')
            ->leftJoin('upcoming_events as ue2', function ($join) {
                $join->on('ue1.event_id', '=', 'ue2.event_id')
                     ->whereColumn('ue1.team_id', '!=', 'ue2.team_id');
            })
            ->where('ue1.league', self::LEAGUE)
            ->where('ue1.season', $season)
            ->where('ue1.su', '!=', '')
            ->whereNotNull('ue1.event_id')
            ->get(['ue1.team_id', 'ue1.su', 'ue1.role', 'ue1.ou', 'ue2.team_id as opp_team_id']);
    }

    /**
     * @param  array<int,string>  $teamDivision
     * @return array<string,string>
     */
    private function computeDivision(string $division, $games, array $teamDivision, ?string $vsDivisionsJson): array
    {
        $memberIds = array_keys(array_filter($teamDivision, fn ($d) => $d === $division));

        $su = ['w' => 0, 'l' => 0];
        $ats = ['w' => 0, 'l' => 0];
        $ou = ['o' => 0, 'u' => 0];
        $nonDiv = $this->blankSplit();
        $perDivision = [];   // opponent division => split

        foreach ($games as $game) {
            if (! in_array((int) $game->team_id, $memberIds, true)) {
                continue;
            }

            $suResult = strtoupper(trim((string) $game->su));
            if ($suResult === 'W') {
                $su['w']++;
            } elseif ($suResult === 'L') {
                $su['l']++;
            }

            $ouResult = $this->parseOverUnder((string) $game->ou);
            if ($ouResult !== null) {
                $ou[$ouResult]++;
            }

            $parsed = $this->parseRole((string) $game->role);
            if ($parsed === null) {
                continue;
            }

            $key = $parsed['result'] === 'W' ? 'w' : 'l';
            $ats[$key]++;

            // HF/RF/HD/RD — a pick 'em belongs to no favourite/dog bucket.
            $bucket = match (true) {
                $parsed['favdog'] === 'F' => $parsed['site'] === 'H' ? 'hf' : 'rf',
                $parsed['favdog'] === 'D' => $parsed['site'] === 'H' ? 'hd' : 'rd',
                default => null,
            };
            if ($bucket === null || $parsed['site'] === 'N') {
                continue;
            }

            $oppDivision = $teamDivision[(int) $game->opp_team_id] ?? null;

            if ($oppDivision !== null && $oppDivision !== $division) {
                $nonDiv[$bucket][$key]++;
            }

            if ($oppDivision !== null) {
                $perDivision[$oppDivision] ??= $this->blankSplit();
                $perDivision[$oppDivision][$bucket][$key]++;
            }
        }

        // Keep whichever opponent divisions the row already lists.
        $configured = json_decode((string) $vsDivisionsJson, true);
        $vsDivisions = [];
        if (is_array($configured)) {
            foreach ($configured as $entry) {
                $name = $entry['division'] ?? null;
                if (! is_string($name)) {
                    continue;
                }
                $split = $perDivision[$this->normalizeDivision($name) ?? $name] ?? $this->blankSplit();
                $vsDivisions[] = [
                    'division' => $name,
                    'hf' => $this->record($split['hf']),
                    'rf' => $this->record($split['rf']),
                    'hd' => $this->record($split['hd']),
                    'rd' => $this->record($split['rd']),
                ];
            }
        }

        return [
            'non_div_hf' => $this->record($nonDiv['hf']),
            'non_div_rf' => $this->record($nonDiv['rf']),
            'non_div_hd' => $this->record($nonDiv['hd']),
            'non_div_rd' => $this->record($nonDiv['rd']),
            'su' => $su['w'].'-'.$su['l'],
            'ats' => $ats['w'].'-'.$ats['l'],
            'ou' => $ou['o'].'-'.$ou['u'],
            'vs_divisions' => json_encode($vsDivisions),
        ];
    }

    /** @return array<string,array{w:int,l:int}> */
    private function blankSplit(): array
    {
        return [
            'hf' => ['w' => 0, 'l' => 0],
            'rf' => ['w' => 0, 'l' => 0],
            'hd' => ['w' => 0, 'l' => 0],
            'rd' => ['w' => 0, 'l' => 0],
        ];
    }

    /** @param array{w:int,l:int} $pair */
    private function record(array $pair): string
    {
        return $pair['w'].'-'.$pair['l'];
    }

    /** "nfc - east", "NFC East" => "NFC East"; anything else (e.g. "nfl") => null. */
    private function normalizeDivision(?string $raw): ?string
    {
        $raw = strtolower(trim((string) $raw));
        if ($raw === '') {
            return null;
        }

        $raw = str_replace(['-', '_'], ' ', $raw);
        $parts = preg_split('/\s+/', $raw, -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) !== 2) {
            return null;
        }

        [$conference, $region] = $parts;
        if (! in_array($conference, ['afc', 'nfc'], true)
            || ! in_array($region, ['east', 'north', 'south', 'west'], true)) {
            return null;
        }

        return strtoupper($conference).' '.ucfirst($region);
    }

    /** "41' Und" => 'u', "45 OVR" => 'o'. */
    private function parseOverUnder(string $ou): ?string
    {
        $ou = strtoupper($ou);

        if (str_contains($ou, 'OVR') || str_contains($ou, 'OVER')) {
            return 'o';
        }
        if (str_contains($ou, 'UND') || str_contains($ou, 'UNDER')) {
            return 'u';
        }

        return null;
    }

    /** @return array{site:string,favdog:string,result:string}|null */
    private function parseRole(string $role): ?array
    {
        $role = trim($role);

        if (preg_match('/^([HRAN])([FDP])([WLPT])$/', $role, $m)) {
            return ['site' => $m[1] === 'R' ? 'A' : $m[1], 'favdog' => $m[2], 'result' => $m[3]];
        }

        // Pick 'em stored without the middle letter, e.g. "RW".
        if (preg_match('/^([HRAN])([WLPT])$/', $role, $m)) {
            return ['site' => $m[1] === 'R' ? 'A' : $m[1], 'favdog' => 'P', 'result' => $m[2]];
        }

        return null;
    }
}
