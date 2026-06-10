<?php

namespace App\Repositories\Mlb2026Admin;

use App\Models\Mlb2026AdminGridEntry;
use App\Models\Mlb2026AdminIssue;
use App\Models\Mlb2026AdminPanelOverride;
use Illuminate\Support\Collection;

class Mlb2026AdminGridRepository
{
    /**
     * @return Collection<int, Mlb2026AdminGridEntry>
     */
    public function entriesBetween(string $from, string $to): Collection
    {
        return Mlb2026AdminGridEntry::query()
            ->whereBetween('entry_date', [$from, $to])
            ->orderByDesc('entry_date')
            ->orderBy('team_id')
            ->get();
    }

    /**
     * @return Collection<int, Mlb2026AdminGridEntry>
     */
    public function entriesForDate(string $date): Collection
    {
        return Mlb2026AdminGridEntry::query()
            ->whereDate('entry_date', $date)
            ->orderBy('section')
            ->orderBy('team_id')
            ->get();
    }

    public function findEntry(string $id): ?Mlb2026AdminGridEntry
    {
        return Mlb2026AdminGridEntry::query()->find($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createEntry(array $data): Mlb2026AdminGridEntry
    {
        return Mlb2026AdminGridEntry::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function updateEntry(Mlb2026AdminGridEntry $entry, array $data): Mlb2026AdminGridEntry
    {
        $entry->fill($data)->save();

        return $entry->fresh();
    }

    public function deleteEntry(Mlb2026AdminGridEntry $entry): void
    {
        $entry->delete();
    }

    /**
     * @return Collection<int, Mlb2026AdminIssue>
     */
    public function issuesBetween(string $from, string $to): Collection
    {
        return Mlb2026AdminIssue::query()
            ->whereBetween('issue_date', [$from, $to])
            ->orderByDesc('issue_date')
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @return Collection<int, Mlb2026AdminIssue>
     */
    public function issuesForDate(string $date): Collection
    {
        return Mlb2026AdminIssue::query()
            ->whereDate('issue_date', $date)
            ->orderByDesc('created_at')
            ->get();
    }

    public function findIssue(string $id): ?Mlb2026AdminIssue
    {
        return Mlb2026AdminIssue::query()->find($id);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function createIssue(array $data): Mlb2026AdminIssue
    {
        return Mlb2026AdminIssue::query()->create($data);
    }

    public function deleteIssue(Mlb2026AdminIssue $issue): void
    {
        $issue->delete();
    }

    public function findPanelOverride(int $seasonYear, string $period, string $scopeKey): ?Mlb2026AdminPanelOverride
    {
        return Mlb2026AdminPanelOverride::query()
            ->where('season_year', $seasonYear)
            ->where('period', $period)
            ->where('scope_key', $scopeKey)
            ->first();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function upsertPanelOverride(int $seasonYear, string $period, string $scopeKey, array $data): Mlb2026AdminPanelOverride
    {
        return Mlb2026AdminPanelOverride::query()->updateOrCreate(
            [
                'season_year' => $seasonYear,
                'period'      => $period,
                'scope_key'   => $scopeKey,
            ],
            $data
        );
    }
}
