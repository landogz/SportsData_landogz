<?php

namespace App\Services\Twominutes4d;

use App\Models\Twominutes4dRecord;
use App\Repositories\Twominutes4d\Twominutes4dRepository;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Grade 4D rows from Odds tech (upcoming_events su / role / ou).
 * Marc: SU = scoreboard; ATS = Odds role cover; OU soar/sore.
 */
class Twominutes4dGradingService
{
    public function __construct(
        private Twominutes4dRepository $repository,
        private Twominutes4dQualifier $qualifier,
        private Twominutes4dWeekCalendar $weeks
    ) {}

    /**
     * Grade rows for a sport. With no week/date/recentDays this is the whole
     * season; the scheduler passes $recentDays so a 5-minute tick only visits
     * games that can still change.
     *
     * Only rows whose grades or streak actually differ are written. This ran
     * every five minutes over the full season and stamped graded_at on every
     * row each time, so ~300k full-row UPDATEs a day hit a table with a
     * LONGTEXT column - it was the bulk of the server's binlog volume.
     *
     * @return array{graded:int,unchanged:int,skipped:int,discarded:int,errors:list<string>}
     */
    public function gradeSportWeek(
        string $sport,
        ?int $week = null,
        ?string $gameDate = null,
        ?int $recentDays = null
    ): array {
        $sport = strtolower(trim($sport));
        $leagueId = (int) config('twominutes_4d.league_ids.' . $sport, 0);
        if ($leagueId < 1) {
            return [
                'graded' => 0,
                'unchanged' => 0,
                'skipped' => 0,
                'discarded' => 0,
                'errors' => ['Grading is available for CFB and NFL only.'],
            ];
        }

        $weekFrom = null;
        $weekTo = null;
        if ($week !== null) {
            $bounds = $this->weeks->weekBounds($sport, $week);
            if ($bounds) {
                $weekFrom = $bounds['from'];
                $weekTo = $bounds['to'];
            }
        }

        $recentFrom = null;
        $recentTo = null;
        if ($recentDays !== null && $recentDays >= 0) {
            $recentTo = Carbon::today()->format('Y-m-d');
            $recentFrom = Carbon::today()->subDays($recentDays)->format('Y-m-d');
        }

        $rows = $this->repository->rowsForGrading(
            $sport, $week, $gameDate, $weekFrom, $weekTo, $recentFrom, $recentTo
        );

        // One query for every event the rows could match, instead of one
        // whereDate() scan of upcoming_events per row.
        $eventsByDate = $this->loadUpcomingEvents($leagueId, $rows);

        $graded = 0;
        $unchanged = 0;
        $skipped = 0;
        $discarded = 0;
        $errors = [];

        foreach ($rows as $row) {
            try {
                $event = $this->matchUpcomingEvent($eventsByDate, $row);
                if (! $event) {
                    $skipped++;
                    continue;
                }

                $su = $this->normalizeSu((string) ($event->su ?? ''));
                $ats = $this->normalizeAts((string) ($event->role ?? ''));
                $ou = $this->normalizeOu((string) ($event->ou ?? ''));

                if ($su === null && $ats === null && $ou === null) {
                    $skipped++;
                    continue;
                }

                if (! $this->applyGrades($row, $su, $ats, $ou)) {
                    $unchanged++;
                    continue;
                }
                if ($row->qualify_bucket === Twominutes4dQualifier::DISCARD) {
                    $discarded++;
                }
                $graded++;
            } catch (\Throwable $e) {
                $errors[] = ($row->team ?? 'row') . ': ' . $e->getMessage();
            }
        }

        return compact('graded', 'unchanged', 'skipped', 'discarded', 'errors');
    }

    /**
     * Returns false, without touching the database, when the row already
     * carries these grades. graded_at therefore records the last time the
     * grades changed, not the last time the grader looked.
     */
    private function applyGrades(
        Twominutes4dRecord $row,
        ?string $su,
        ?string $ats,
        ?string $ou
    ): bool {
        if (! $row->pre_grade_streak) {
            $row->pre_grade_streak = $row->streak;
        }

        $base = $this->qualifier->parseWl($row->pre_grade_streak);
        $wins = $base['wins'] ?? 0;
        $losses = $base['losses'] ?? 0;

        $resultForType = $this->resultForBoardType((string) $row->type, $su, $ats, $ou);
        if ($resultForType === 'W') {
            $wins++;
        } elseif ($resultForType === 'L') {
            $losses++;
        }

        $row->su_grade = $su;
        $row->ats_grade = $ats;
        $row->ou_grade = $ou;
        $row->streak_wins = $wins;
        $row->streak_losses = $losses;
        $row->streak = $this->qualifier->formatWl($wins, $losses);
        $row->qualify_bucket = $this->qualifier->bucket($wins, $losses);

        if (! $row->isDirty()) {
            return false;
        }

        $row->graded_at = now();
        $row->save();

        return true;
    }

    private function resultForBoardType(string $type, ?string $su, ?string $ats, ?string $ou): ?string
    {
        $t = strtoupper(trim($type));
        if ($t === 'SU') {
            return $su;
        }
        if (str_contains($t, 'OU')) {
            return $ou;
        }

        return $ats ?? $su;
    }

    /**
     * Fetch every graded upcoming_events row the given 4D rows could match,
     * in one query, grouped by game date (Y-m-d) with the team name already
     * normalised. game_date on upcoming_events carries a time, so the range
     * is bracketed to whole days.
     *
     * @param  \Illuminate\Support\Collection<int, Twominutes4dRecord>  $rows
     * @return array<string, list<array{key:string,event:object}>>
     */
    private function loadUpcomingEvents(int $leagueId, $rows): array
    {
        $dates = $rows->map(fn (Twominutes4dRecord $r) => $r->game_date
                ? Carbon::parse($r->game_date)->format('Y-m-d')
                : null)
            ->filter()
            ->values();

        if ($dates->isEmpty()) {
            return [];
        }

        $candidates = DB::table('upcoming_events')
            ->where('league', $leagueId)
            ->whereBetween('game_date', [$dates->min() . ' 00:00:00', $dates->max() . ' 23:59:59'])
            ->where(function ($q) {
                $q->whereNotNull('su')->where('su', '!=', '')
                    ->orWhere(function ($inner) {
                        $inner->whereNotNull('role')->where('role', '!=', '');
                    })
                    ->orWhere(function ($inner) {
                        $inner->whereNotNull('ou')->where('ou', '!=', '');
                    });
            })
            ->orderBy('id')
            ->get(['id', 'team_name', 'su', 'role', 'ou', 'game_date']);

        $byDate = [];
        foreach ($candidates as $c) {
            $day = substr((string) $c->game_date, 0, 10);
            $byDate[$day][] = [
                'key' => $this->normalizeTeam((string) $c->team_name),
                'event' => $c,
            ];
        }

        return $byDate;
    }

    /**
     * @param  array<string, list<array{key:string,event:object}>>  $eventsByDate
     */
    private function matchUpcomingEvent(array $eventsByDate, Twominutes4dRecord $row): ?object
    {
        if (! $row->game_date) {
            return null;
        }

        $date = Carbon::parse($row->game_date)->format('Y-m-d');
        $teamKey = $this->normalizeTeam((string) $row->team);
        $candidates = $eventsByDate[$date] ?? [];

        foreach ($candidates as $c) {
            if ($c['key'] === $teamKey) {
                return $c['event'];
            }
        }

        // Soft contains match (e.g. "S FLORIDA" vs "SOUTH FLORIDA")
        if ($teamKey !== '') {
            foreach ($candidates as $c) {
                $n = $c['key'];
                if ($n !== '' && (str_contains($n, $teamKey) || str_contains($teamKey, $n))) {
                    return $c['event'];
                }
            }
        }

        return null;
    }

    private function normalizeTeam(string $name): string
    {
        $name = strtoupper(trim($name));
        $name = preg_replace('/^@\s*/', '', $name) ?? $name;
        $name = str_replace(['•', '.', "'"], '', $name);
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return trim($name);
    }

    private function normalizeSu(string $raw): ?string
    {
        $raw = strtoupper(trim($raw));
        if ($raw === '') {
            return null;
        }
        if (str_starts_with($raw, 'W')) {
            return 'W';
        }
        if (str_starts_with($raw, 'L')) {
            return 'L';
        }
        if (str_starts_with($raw, 'T') || str_starts_with($raw, 'P')) {
            return 'P';
        }

        return null;
    }

    private function normalizeAts(string $role): ?string
    {
        $role = strtoupper(trim($role));
        if ($role === '') {
            return null;
        }
        // WLP last letter, or ADW
        if ($role === 'ADW') {
            return 'W';
        }
        $last = substr($role, -1);
        if (in_array($last, ['W', 'L', 'P'], true)) {
            return $last;
        }

        return null;
    }

    /**
     * Marc: soar = Over (W), sore = Under (L).
     */
    private function normalizeOu(string $ou): ?string
    {
        $ou = strtoupper(trim($ou));
        if ($ou === '') {
            return null;
        }
        if (str_contains($ou, 'OVR') || str_contains($ou, 'OVER') || str_contains($ou, 'SOAR')) {
            return 'W';
        }
        if (str_contains($ou, 'UND') || str_contains($ou, 'UNDER') || str_contains($ou, 'SORE')) {
            return 'L';
        }
        if (str_contains($ou, 'TIE') || str_contains($ou, 'PUSH')) {
            return 'P';
        }

        return null;
    }
}
