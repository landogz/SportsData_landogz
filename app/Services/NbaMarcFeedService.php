<?php

namespace App\Services;

use App\Repositories\NbaMarcFeedRepository;
use App\Support\SpreadsheetRows;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class NbaMarcFeedService
{
    public function __construct(private NbaMarcFeedRepository $repo)
    {
    }

    public function divisionSplits(): array
    {
        return $this->repo->getDivisionSplits();
    }

    public function saveDivisionSplitsFromUpload(UploadedFile $file): array
    {
        $rows = SpreadsheetRows::assocRows($file);
        $payload = $this->rowsToDivisionSplits($rows);
        $this->repo->putDivisionSplits($payload);

        return [
            'divisions' => count($payload),
            'rows' => count($rows),
        ];
    }

    public function saveDivisionSplitsPayload(array $payload): array
    {
        $this->repo->putDivisionSplits($payload);

        return ['divisions' => count($payload)];
    }

    /**
     * Excel columns: team_id|team, mon..sun, optional *_2020, status, status_2020.
     */
    public function importDaysOfWeek(UploadedFile $file): array
    {
        $rows = SpreadsheetRows::assocRows($file);
        $written = 0;
        $skipped = 0;
        $unmatched = [];

        foreach ($rows as $row) {
            $pk = $this->resolveNba4TeamPk($row);
            if (! $pk) {
                $skipped++;
                $unmatched[] = $row['team'] ?? ($row['team_id'] ?? '');
                continue;
            }
            $dow = [];
            foreach (['mon', 'tue', 'wed', 'thu', 'fri', 'sat', 'sun'] as $d) {
                if (isset($row[$d]) && $row[$d] !== '') {
                    $dow[$d] = $row[$d];
                }
                $alt = $d . '_2020';
                if (isset($row[$alt]) && $row[$alt] !== '') {
                    $dow[$alt] = $row[$alt];
                }
            }
            foreach (['status', 'status_2020', 'atlantic', 'central', 'seast', 'nwest', 'pacific', 'swest', 'active_division'] as $extra) {
                if (isset($row[$extra]) && $row[$extra] !== '') {
                    $dow[$extra] = $row[$extra];
                }
            }
            if ($dow === []) {
                $skipped++;
                continue;
            }
            if ($this->repo->updateDaysOfWeek($pk, $dow)) {
                $written++;
            } else {
                $skipped++;
            }
        }

        return [
            'written' => $written,
            'unchanged_or_skipped' => $skipped,
            'unmatched' => array_values(array_filter($unmatched)),
        ];
    }

    private function rowsToDivisionSplits(array $rows): array
    {
        $base = config('nba_division_splits', []);
        $out = $base;
        $touched = [];

        foreach ($rows as $row) {
            $div = strtolower(trim((string) ($row['division'] ?? $row['div'] ?? '')));
            $div = str_replace([' division', ' '], ['', ''], $div);
            if ($div === '' || ! isset($base[$div])) {
                continue;
            }
            $group = strtolower(trim((string) ($row['group'] ?? '')));
            if (! in_array($group, ['home', 'away', 'role'], true)) {
                continue;
            }
            $situation = trim((string) ($row['situation'] ?? $row['sit'] ?? $row['row'] ?? ''));
            if ($situation === '') {
                continue;
            }
            $record = [
                $situation,
                $row['east_ats'] ?? $row['vs east ats'] ?? '',
                $row['east_ou'] ?? $row['vs east ou'] ?? '',
                $row['west_ats'] ?? $row['vs west ats'] ?? '',
                $row['west_ou'] ?? $row['vs west ou'] ?? '',
            ];
            if (! isset($touched[$div])) {
                $out[$div]['groups'] = ['home' => [], 'away' => [], 'role' => []];
                $touched[$div] = true;
            }
            $out[$div]['groups'][$group][] = $record;
            if (! empty($row['season'])) {
                $out[$div]['season'] = $row['season'];
            }
        }

        if ($touched === []) {
            throw new InvalidArgumentException('No division rows matched. Need columns: division, group, situation, east_ats, east_ou, west_ats, west_ou.');
        }

        foreach ($base as $key => $meta) {
            if (! isset($out[$key]['title'])) {
                $out[$key]['title'] = $meta['title'];
            }
            if (! isset($out[$key]['colors'])) {
                $out[$key]['colors'] = $meta['colors'];
            }
        }

        return $out;
    }

    private function resolveNba4TeamPk(array $row): ?int
    {
        $rawId = trim((string) ($row['team_id'] ?? $row['id'] ?? ''));
        $name = trim((string) ($row['team'] ?? $row['team_name'] ?? ''));

        if ($rawId !== '' && ctype_digit($rawId)) {
            $id = (int) $rawId;
            $byPk = DB::table('nba4s')->where('team_id', $id)->where('game', 'today')->first();
            if ($byPk) {
                return $id;
            }
            $team = DB::table('teams')->where('team_id', $id)->orWhere('id', $id)->first();
            if ($team) {
                $nba = DB::table('nba4s')->where('team_id', $team->id)->where('game', 'today')->first();
                if ($nba) {
                    return (int) $nba->team_id;
                }
            }
        }

        if ($name === '') {
            return null;
        }
        $slug = strtoupper(str_replace([' ', '.'], ['-', ''], $name));
        $team = DB::table('teams')
            ->where('league_id', 3)
            ->where(function ($q) use ($name, $slug) {
                $q->where('team_name', $name)
                    ->orWhere('team_fullname', $name)
                    ->orWhere('team_abbreviation', $name)
                    ->orWhereRaw('UPPER(REPLACE(team_fullname, " ", "-")) = ?', [$slug]);
            })
            ->first();
        if (! $team) {
            return null;
        }
        $nba = DB::table('nba4s')->where('team_id', $team->id)->where('game', 'today')->first();

        return $nba ? (int) $nba->team_id : null;
    }
}
