<?php

namespace App\Services\CfbPlayoffs2026;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use App\Repositories\CfbPlayoffs2026\CfbTeamIdMap;
use App\Repositories\CfbPlayoffs2026\CfbTop24Repository;
use Throwable;

class CfbTop24Service
{
    public const YEAR = 2026;

    public function __construct(
        protected CfbTop24Repository $repository,
        protected CfbConferenceRepository $conferences
    ) {
    }

    public function bundle(?int $year = null): array
    {
        $year = $this->resolveYear($year);
        $saved = $this->repository->yearSlots($year);
        $byGroup = [];
        foreach ($saved as $row) {
            $byGroup[$row['group_key']][$row['slot']] = $row;
        }

        $groups = [];
        foreach (CfbConferenceRepository::top24Groups() as $key => $meta) {
            $slots = [];
            for ($slot = 1; $slot <= (int) $meta['slots']; $slot++) {
                $existing = $byGroup[$key][$slot] ?? null;
                $slots[] = [
                    'slot' => $slot,
                    'team_key' => $existing['team_key'] ?? null,
                    'rank' => $existing['rank'] ?? ($meta['required'] ? ($meta['rank_start'] + $slot - 1) : null),
                ];
            }

            $titles = $this->repository->groupTitlesFromHeaderWings($year);
            $titleMeta = $titles[$key] ?? [];

            $groups[] = [
                'key' => $key,
                'label' => $titleMeta['label'] ?? $meta['label'],
                'card_title' => $titleMeta['card_title'] ?? ($meta['card_title'] ?? $meta['label']),
                'slots_count' => (int) $meta['slots'],
                'rank_start' => $meta['rank_start'],
                'required' => (bool) $meta['required'],
                'slots' => $slots,
            ];
        }

        return [
            'year' => $year,
            'years' => $this->availableYears(),
            'active_year' => $this->activeYear(),
            'groups' => $groups,
            'catalog' => $this->conferences->teamCatalog(),
        ];
    }

    public function resolveYear(?int $year = null): int
    {
        if ($year === null || $year === 0) {
            $year = $this->activeYear();
        }
        if (!self::isAllowedYear($year)) {
            return $this->activeYear();
        }

        return $year;
    }

    public function activeYear(): int
    {
        $year = $this->repository->activeYear();
        if (!self::isAllowedYear($year)) {
            return self::YEAR;
        }

        return $year;
    }

    public function setActiveYear(int $year): array
    {
        $year = $this->resolveYear($year);
        $this->repository->setActiveYear($year);

        return $this->bundle($year);
    }

    public static function minYear(): int
    {
        return self::YEAR;
    }

    public static function maxYear(): int
    {
        return (int) date('Y') + 2;
    }

    public static function isAllowedYear(int $year): bool
    {
        return $year >= self::minYear() && $year <= self::maxYear();
    }

    /**
     * @return array<int, int>
     */
    public function availableYears(): array
    {
        $years = array_values(array_unique(array_merge(
            [self::minYear()],
            $this->repository->savedYears()
        )));
        sort($years);
        $next = (int) max($years) + 1;
        if ($next <= self::maxYear()) {
            $years[] = $next;
        }

        return array_values(array_unique($years));
    }

    /**
     * @param array<int, array<string, mixed>> $slots
     */
    public function save(array $slots, ?int $year = null): array
    {
        $year = $this->resolveYear($year);
        $normalized = $this->normalizeSlots($slots);
        $this->repository->replaceYear($year, $normalized);

        return $this->bundle($year);
    }

    /**
     * @param array<int, array<string, mixed>> $slots
     * @return array<int, array{group_key:string,slot:int,team_key:?string,rank:?int}>
     */
    public function normalizeSlots(array $slots): array
    {
        $byGroup = [];
        foreach ($slots as $row) {
            $groupKey = (string) ($row['group_key'] ?? '');
            $slot = (int) ($row['slot'] ?? 0);
            $byGroup[$groupKey][$slot] = $row;
        }

        $normalized = [];
        foreach (CfbConferenceRepository::top24Groups() as $groupKey => $meta) {
            for ($slot = 1; $slot <= (int) $meta['slots']; $slot++) {
                $row = $byGroup[$groupKey][$slot] ?? [];
                $teamKey = isset($row['team_key']) ? trim((string) $row['team_key']) : '';
                $rank = $row['rank'] ?? null;

                $normalized[] = [
                    'group_key' => $groupKey,
                    'slot' => $slot,
                    'team_key' => $teamKey === '' ? null : $teamKey,
                    'rank' => $meta['required'] && $rank !== null && $rank !== ''
                        ? (int) $rank
                        : null,
                ];
            }
        }

        return $normalized;
    }

    /**
     * Public /cfbplayoffs2026 Top 24 board: groups + filled team keys for the active year.
     * Empty Sleeper Cell is omitted (no 6th header).
     *
     * @return array{year:int,active_year:int,groups:array<int,array<string,mixed>>}
     */
    public function publicBoard(?int $year = null): array
    {
        $year = $this->resolveYear($year);
        $bundle = $this->bundle($year);
        $wingsMap = [
            'first_four' => 'one',
            'knockin' => 'two',
            'best_of_rest' => 'three',
            'dirty_dozen' => 'four',
            'dirty_dozen_2' => 'five',
            'sleeper_cell' => 'six',
        ];

        $groups = [];
        foreach ($bundle['groups'] as $group) {
            $teamKeys = [];
            foreach ($group['slots'] as $slot) {
                $key = isset($slot['team_key']) ? trim((string) $slot['team_key']) : '';
                if ($key !== '') {
                    $teamKeys[] = $key;
                }
            }

            if ($group['key'] === 'sleeper_cell' && $teamKeys === []) {
                continue;
            }

            $groups[] = [
                'key' => $group['key'],
                'label' => $group['label'],
                'card_title' => $group['card_title'] ?? $group['label'],
                'wings_key' => $wingsMap[$group['key']] ?? 'one',
                'team_keys' => $teamKeys,
            ];
        }

        return [
            'year' => $year,
            'active_year' => $this->activeYear(),
            'groups' => $groups,
        ];
    }

    /**
     * Flat Top 24 team keys (active year), including filled sleepers.
     *
     * @return array<int, string>
     */
    public function publicTeamKeys(?int $year = null): array
    {
        $keys = [];
        foreach ($this->publicBoard($year)['groups'] as $group) {
            foreach ($group['team_keys'] as $key) {
                $keys[] = $key;
            }
        }

        return $keys;
    }

    /**
     * Labels match /cfb4. Ranked 1–24 plus filled sleeper team_ids.
     *
     * @return array<string, array<int, int>>
     */
    public function cfb4Groupings(?int $year = null): array
    {
        try {
            $year = $this->resolveYear($year);
            $slots = $this->repository->existingYearSlots($year);
            $byGroup = [];
            foreach ($slots as $row) {
                $byGroup[$row['group_key']][$row['slot']] = $row;
            }

            $labels = [
                'first_four' => 'Teams Ranked 1-4',
                'knockin' => 'Teams Ranked 5-8',
                'best_of_rest' => 'Teams Ranked 9-12',
                'dirty_dozen' => 'Teams Ranked 13-18',
                'dirty_dozen_2' => 'Teams Ranked 19-24',
            ];

            $groupings = [];
            $rankedIds = [];
            foreach ($labels as $groupKey => $label) {
                $ids = $this->mappedIdsFromGroup($byGroup[$groupKey] ?? []);
                $groupings[$label] = $ids;
                foreach ($ids as $id) {
                    $rankedIds[] = $id;
                }
            }

            if ($rankedIds === []) {
                return self::fallbackCfb4Groupings();
            }

            $groupings['Teams Ranked 25-30'] = $this->mappedIdsFromGroup($byGroup['sleeper_cell'] ?? []);

            return $groupings;
        } catch (Throwable $e) {
            return self::fallbackCfb4Groupings();
        }
    }

    /**
     * @return array<string, array<int, int>>
     */
    public static function fallbackCfb4Groupings(): array
    {
        return [
            'Teams Ranked 1-4' => [49, 57, 107, 56],
            'Teams Ranked 5-8' => [35, 117, 65, 137],
            'Teams Ranked 9-12' => [116, 97, 111, 50],
            'Teams Ranked 13-18' => [133, 108, 43, 59, 121, 64],
            'Teams Ranked 19-24' => [58, 45, 48, 113, 104, 99],
            'Teams Ranked 25-30' => [4580, 60, 53, 550, 77, 37],
        ];
    }

    /**
     * @param array<int, array<string, mixed>> $slotsBySlot
     * @return array<int, int>
     */
    protected function mappedIdsFromGroup(array $slotsBySlot): array
    {
        ksort($slotsBySlot);
        $ids = [];
        foreach ($slotsBySlot as $row) {
            $key = isset($row['team_key']) ? trim((string) $row['team_key']) : '';
            if ($key === '') {
                continue;
            }
            $id = CfbTeamIdMap::id($key);
            if ($id !== null) {
                $ids[] = $id;
            }
        }

        return $ids;
    }
}
