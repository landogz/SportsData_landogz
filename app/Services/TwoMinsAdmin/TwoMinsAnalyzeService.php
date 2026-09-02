<?php

namespace App\Services\TwoMinsAdmin;

use App\Models\TwoMins\TwoMinsAdminAudit;
use App\Repositories\TwoMinsAdmin\TwoMinsAdminRepository;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * The weekly review behind the Analyze button.
 *
 * It answers one question: what do we keep correcting? A team dragged out of
 * The Good week after week, or a column fixed every night, is a quirk worth
 * solving at the source rather than by hand each day.
 *
 * Read-only. It never touches the boards.
 */
class TwoMinsAnalyzeService
{
    public function __construct(
        private TwoMinsAdminRepository $repository
    ) {}

    public function analyze(string $sport, ?int $weeks = null, ?string $board = null): array
    {
        $weeks = $this->clampWeeks($weeks);
        $since = Carbon::today()->subWeeks($weeks)->startOfDay();

        $audit = $this->repository->auditSince($sport, $since->toDateTimeString(), $board);
        $issues = $this->repository->issuesSince($sport, $since->toDateString(), $board);

        $minRepeats = (int) config('twomins_admin.analyze.min_repeats', 2);

        return [
            'sport' => $sport,
            'board' => $board,
            'weeks' => $weeks,
            'since' => $since->toDateString(),
            'totals' => [
                'edits' => $audit->count(),
                'moves' => $audit->where('action', TwoMinsAdminAudit::ACTION_MOVE)->count(),
                'display' => $audit->where('action', TwoMinsAdminAudit::ACTION_DISPLAY)->count(),
                'issues' => $issues->count(),
                'teams_touched' => $audit->pluck('team_id')->filter()->unique()->count(),
            ],
            'repeat_moves' => $this->repeatMoves($audit, $minRepeats),
            'corrected_fields' => $this->correctedFields($audit),
            'repeat_display' => $this->repeatDisplay($audit, $minRepeats),
            'issue_clusters' => $this->issueClusters($issues, $minRepeats),
            'has_data' => $audit->isNotEmpty() || $issues->isNotEmpty(),
        ];
    }

    /**
     * Teams moved between sections more than once, worst first. The landing
     * section is included because "always ends up in Misc" is the actionable
     * part, not just the fact that it moved.
     */
    private function repeatMoves(Collection $audit, int $minRepeats): array
    {
        return $audit
            ->where('action', TwoMinsAdminAudit::ACTION_MOVE)
            ->groupBy(fn ($row) => (int) $row->team_id)
            ->map(function (Collection $rows) {
                $destinations = $rows->pluck('section_to')->filter()->countBy()->sortDesc();

                return [
                    'team_id' => (int) $rows->first()->team_id,
                    'team_name' => $rows->first()->team_name,
                    'moves' => $rows->count(),
                    'most_common_destination' => $destinations->keys()->first(),
                    'destinations' => $destinations->all(),
                    'last_moved' => $rows->max('created_at')?->toDateTimeString(),
                ];
            })
            ->filter(fn (array $row) => $row['moves'] >= $minRepeats)
            ->sortByDesc('moves')
            ->values()
            ->all();
    }

    /**
     * Which columns absorb the most hand-correction, overall and per team.
     */
    private function correctedFields(Collection $audit): array
    {
        $updates = $audit->whereIn('action', [
            TwoMinsAdminAudit::ACTION_UPDATE,
            TwoMinsAdminAudit::ACTION_MOVE,
        ])->filter(fn ($row) => ! empty($row->field));

        return $updates
            ->groupBy('field')
            ->map(function (Collection $rows, string $field) {
                $teams = $rows->groupBy(fn ($r) => (int) $r->team_id)
                    ->map(fn (Collection $t) => [
                        'team_id' => (int) $t->first()->team_id,
                        'team_name' => $t->first()->team_name,
                        'edits' => $t->count(),
                    ])
                    ->sortByDesc('edits')
                    ->take(5)
                    ->values()
                    ->all();

                return [
                    'field' => $field,
                    'edits' => $rows->count(),
                    'top_teams' => $teams,
                ];
            })
            ->sortByDesc('edits')
            ->values()
            ->all();
    }

    /**
     * Teams repeatedly hidden or ghosted -- usually a sign the row should not be
     * generated at all.
     */
    private function repeatDisplay(Collection $audit, int $minRepeats): array
    {
        return $audit
            ->where('action', TwoMinsAdminAudit::ACTION_DISPLAY)
            ->groupBy(fn ($row) => (int) $row->team_id)
            ->map(function (Collection $rows) {
                $hidden = $rows->where('field', 'hidden')
                    ->filter(fn ($r) => (string) $r->new_value === '1')
                    ->count();
                $ghosted = $rows->where('field', 'status')
                    ->filter(fn ($r) => (string) $r->new_value === 'Ghost')
                    ->count();

                return [
                    'team_id' => (int) $rows->first()->team_id,
                    'team_name' => $rows->first()->team_name,
                    'hidden' => $hidden,
                    'ghosted' => $ghosted,
                    'total' => $hidden + $ghosted,
                    'last_changed' => $rows->max('created_at')?->toDateTimeString(),
                ];
            })
            ->filter(fn (array $row) => $row['total'] >= $minRepeats)
            ->sortByDesc('total')
            ->values()
            ->all();
    }

    private function issueClusters(Collection $issues, int $minRepeats): array
    {
        return $issues
            ->groupBy(fn ($issue) => (int) $issue->team_id)
            ->map(function (Collection $rows) {
                return [
                    'team_id' => (int) $rows->first()->team_id,
                    'team_name' => $rows->first()->team_name,
                    'issues' => $rows->count(),
                    'sections' => $rows->pluck('section')->filter()->unique()->values()->all(),
                    'latest' => $rows->first()->description,
                    'latest_date' => $rows->first()->issue_date?->toDateString(),
                ];
            })
            ->filter(fn (array $row) => $row['issues'] >= $minRepeats)
            ->sortByDesc('issues')
            ->values()
            ->all();
    }

    private function clampWeeks(?int $weeks): int
    {
        $default = (int) config('twomins_admin.analyze.default_weeks', 4);
        $max = (int) config('twomins_admin.analyze.max_weeks', 26);

        $weeks = $weeks ?: $default;

        return max(1, min($max, $weeks));
    }
}
