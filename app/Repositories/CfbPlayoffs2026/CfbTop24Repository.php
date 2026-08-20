<?php

namespace App\Repositories\CfbPlayoffs2026;

use App\Models\CfbTop24Setting;
use App\Models\CfbTop24Slot;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CfbTop24Repository
{
    public function __construct(
        protected CfbConferenceRepository $conferences
    ) {
    }

    public function yearSlots(int $year): array
    {
        $this->seedYearIfEmpty($year);

        return CfbTop24Slot::query()
            ->where('year', $year)
            ->orderBy('group_key')
            ->orderBy('slot')
            ->get()
            ->map(function (CfbTop24Slot $slot) {
                return [
                    'id' => $slot->id,
                    'year' => (int) $slot->year,
                    'group_key' => $slot->group_key,
                    'slot' => (int) $slot->slot,
                    'team_key' => $slot->team_key,
                    'rank' => $slot->rank !== null ? (int) $slot->rank : null,
                ];
            })
            ->all();
    }

    /**
     * @param array<int, array{group_key:string,slot:int,team_key:?string,rank:?int}> $slots
     */
    public function replaceYear(int $year, array $slots): void
    {
        DB::transaction(function () use ($year, $slots) {
            CfbTop24Slot::query()->where('year', $year)->delete();

            $now = now();
            $rows = [];
            foreach ($slots as $slot) {
                $teamKey = isset($slot['team_key']) && $slot['team_key'] !== ''
                    ? (string) $slot['team_key']
                    : null;

                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'year' => $year,
                    'group_key' => $slot['group_key'],
                    'slot' => (int) $slot['slot'],
                    'team_key' => $teamKey,
                    'rank' => $slot['rank'] !== null && $slot['rank'] !== ''
                        ? (int) $slot['rank']
                        : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }

            if ($rows !== []) {
                CfbTop24Slot::query()->insert($rows);
            }
        });
    }

    /**
     * Read slots for a year without creating a new season copy.
     *
     * @return array<int, array<string, mixed>>
     */
    public function existingYearSlots(int $year): array
    {
        return CfbTop24Slot::query()
            ->where('year', $year)
            ->orderBy('group_key')
            ->orderBy('slot')
            ->get()
            ->map(function (CfbTop24Slot $slot) {
                return [
                    'id' => $slot->id,
                    'year' => (int) $slot->year,
                    'group_key' => $slot->group_key,
                    'slot' => (int) $slot->slot,
                    'team_key' => $slot->team_key,
                    'rank' => $slot->rank !== null ? (int) $slot->rank : null,
                ];
            })
            ->all();
    }

    public function activeYear(): int
    {
        $row = CfbTop24Setting::query()->first();
        $year = $row ? (int) $row->active_year : 2026;

        return $year > 0 ? $year : 2026;
    }

    public function setActiveYear(int $year): int
    {
        $row = CfbTop24Setting::query()->first();
        if (!$row) {
            $row = CfbTop24Setting::query()->create(['active_year' => $year]);
        } else {
            $row->active_year = $year;
            $row->save();
        }

        return (int) $row->active_year;
    }

    /**
     * Display titles from /cfb-header-wings for Top 24 group cards / public badges.
     *
     * @return array<string, array{label:string,card_title:string}>
     */
    public function groupTitlesFromHeaderWings(int $year, string $seasonType = 'regseason'): array
    {
        $map = CfbConferenceRepository::headerWingsCategoryByGroup();
        $defaults = CfbConferenceRepository::defaultHeaderWingsCodes();
        $groups = CfbConferenceRepository::top24Groups();

        $rows = DB::table('cfb_header_wings')
            ->where('season_type', $seasonType)
            ->where('year', (string) $year)
            ->get()
            ->keyBy('category_name');

        if ($rows->isEmpty()) {
            $fallbackYear = DB::table('cfb_header_wings')
                ->where('season_type', $seasonType)
                ->orderBy('year', 'desc')
                ->value('year');
            if ($fallbackYear) {
                $rows = DB::table('cfb_header_wings')
                    ->where('season_type', $seasonType)
                    ->where('year', (string) $fallbackYear)
                    ->get()
                    ->keyBy('category_name');
            }
        }

        $out = [];
        foreach ($map as $groupKey => $categoryName) {
            $meta = $groups[$groupKey] ?? [];
            $row = $rows->get($categoryName);
            $label = $row && trim((string) ($row->display_title ?? '')) !== ''
                ? trim((string) $row->display_title)
                : ($meta['label'] ?? $categoryName);
            $cardTitle = $row && trim((string) ($row->display_code ?? '')) !== ''
                ? trim((string) $row->display_code)
                : ($defaults[$categoryName] ?? ($meta['card_title'] ?? $label));

            $out[$groupKey] = [
                'label' => $label,
                'card_title' => $cardTitle,
            ];
        }

        return $out;
    }

    /**
     * @return array<int, int>
     */
    public function savedYears(): array
    {
        return CfbTop24Slot::query()
            ->select('year')
            ->distinct()
            ->orderBy('year')
            ->pluck('year')
            ->map(function ($year) {
                return (int) $year;
            })
            ->all();
    }

    public function seedYearIfEmpty(int $year): void
    {
        if (CfbTop24Slot::query()->where('year', $year)->exists()) {
            return;
        }

        $previous = CfbTop24Slot::query()
            ->where('year', $year - 1)
            ->orderBy('group_key')
            ->orderBy('slot')
            ->get();

        $now = now();
        $rows = [];

        if ($previous->isNotEmpty()) {
            foreach ($previous as $slot) {
                $rows[] = [
                    'id' => (string) Str::uuid(),
                    'year' => $year,
                    'group_key' => $slot->group_key,
                    'slot' => (int) $slot->slot,
                    'team_key' => $slot->team_key,
                    'rank' => $slot->rank !== null ? (int) $slot->rank : null,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            }
        } else {
            $teams = $this->conferences->playoffTeams();
            $offset = 0;

            foreach (CfbConferenceRepository::top24Groups() as $groupKey => $group) {
                $slotCount = (int) $group['slots'];
                $rankStart = $group['rank_start'] ?? null;

                for ($slot = 1; $slot <= $slotCount; $slot++) {
                    $rows[] = [
                        'id' => (string) Str::uuid(),
                        'year' => $year,
                        'group_key' => $groupKey,
                        'slot' => $slot,
                        'team_key' => $teams[$offset] ?? null,
                        'rank' => $rankStart === null ? null : ($rankStart + $slot - 1),
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                    $offset++;
                }
            }
        }

        if ($rows !== []) {
            CfbTop24Slot::query()->insert($rows);
        }
    }
}
