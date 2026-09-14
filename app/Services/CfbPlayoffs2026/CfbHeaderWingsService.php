<?php

namespace App\Services\CfbPlayoffs2026;

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class CfbHeaderWingsService
{
    /**
     * Default insert payload for a new cfb_header_wings row.
     *
     * @return array<string, mixed>
     */
    public function defaultRowPayload(string $categoryName, string $seasonType, string $year): array
    {
        $defaults = CfbConferenceRepository::defaultHeaderWingsCodes();
        $confMeta = CfbConferenceRepository::headerWingsConferenceCategories()[$categoryName] ?? null;
        $displayTitle = $confMeta['label'] ?? $categoryName;
        $displayCode = $defaults[$categoryName] ?? ($confMeta['short'] ?? $categoryName);

        return [
            'category_name' => $categoryName,
            'display_title' => $displayTitle,
            'display_code' => $displayCode,
            'season_type' => $seasonType,
            'year' => $year,
            'favs' => '0-0',
            'h_favs' => '0-0',
            'dd_hf' => '0-0',
            'h_dogs' => '0-0',
            'su' => '0-0',
            'ats' => '0-0',
            'ou' => '0-0',
            'dogs' => '0-0',
            'r_dog' => '0-0',
            'dd_rf' => '0-0',
            'r_favs' => '0-0',
            'created_at' => now(),
            'updated_at' => now(),
        ];
    }

    /**
     * Ensure Top 24 + conference rows exist for season/year; create any missing.
     *
     * @return Collection<int, object>
     */
    public function ensureRows(string $seasonType, string $year): Collection
    {
        $allNames = array_merge(
            CfbConferenceRepository::headerWingsTop24CategoryNames(),
            CfbConferenceRepository::headerWingsConferenceCategoryNames()
        );

        $existing = DB::table('cfb_header_wings')
            ->where('season_type', $seasonType)
            ->where('year', $year)
            ->pluck('category_name')
            ->all();

        foreach ($allNames as $catName) {
            if (in_array($catName, $existing, true)) {
                continue;
            }
            DB::table('cfb_header_wings')->insert(
                $this->defaultRowPayload($catName, $seasonType, $year)
            );
        }

        return DB::table('cfb_header_wings')
            ->where('season_type', $seasonType)
            ->where('year', $year)
            ->get();
    }

    /**
     * Load Top 24 wings keyed by file key (one…six).
     *
     * When $allowYearFallback is false (public /cfbplayoffs2026), use the
     * preferred year only — same rows as /cfb-header-wings for that year.
     *
     * @return array{year:string,by_key:array<string,object|null>,by_category:Collection}
     */
    public function loadTop24ForPublic(
        string $preferredYear,
        string $seasonType = 'regseason',
        bool $allowYearFallback = true
    ): array {
        $preferredYear = (string) $preferredYear;
        $year = $allowYearFallback
            ? $this->resolveYearWithRecords($preferredYear, $seasonType, true)
            : $preferredYear;

        $this->ensureRows($seasonType, $year);
        $rows = $this->rowsForYear($seasonType, $year)->keyBy('category_name');

        $map = [
            'one' => 'First Four',
            'two' => 'Knockin On The Door',
            'three' => 'Best Of the Rest',
            'four' => 'Dirty Dozen',
            'five' => 'Dirty Dozen 2',
            'six' => 'Sleeper Cell',
        ];

        $byKey = [];
        foreach ($map as $key => $categoryName) {
            $byKey[$key] = $rows->get($categoryName);
        }

        return [
            'year' => $year,
            'by_key' => $byKey,
            'by_category' => $rows,
        ];
    }

    /**
     * Conference wings keyed by conference id (acc, big10, …).
     *
     * @return array<string, array<string, string|null>>
     */
    public function loadConferenceStatsForPublic(
        string $preferredYear,
        string $seasonType = 'regseason',
        bool $allowYearFallback = true
    ): array {
        $preferredYear = (string) $preferredYear;
        $year = $allowYearFallback
            ? $this->resolveYearWithRecords($preferredYear, $seasonType, false)
            : $preferredYear;

        $this->ensureRows($seasonType, $year);
        $rows = $this->rowsForYear($seasonType, $year)->keyBy('category_name');
        $out = [];

        foreach (CfbConferenceRepository::headerWingsConferenceCategories() as $categoryName => $meta) {
            $id = $meta['id'];
            $row = $rows->get($categoryName);
            $out[$id] = $this->publicStatPayload($row);
        }

        return $out;
    }

    /**
     * @param  object|null  $row
     * @return array<string, string|null>
     */
    public function publicStatPayload($row): array
    {
        return [
            'su' => optional($row)->su,
            'ats' => optional($row)->ats,
            'ou' => optional($row)->ou,
            'h_favs' => optional($row)->h_favs,
            'dd_hf' => optional($row)->dd_hf,
            'h_dogs' => optional($row)->h_dogs,
            'r_favs' => optional($row)->r_favs,
            'dd_rf' => optional($row)->dd_rf,
            'r_dog' => optional($row)->r_dog,
            'display_title' => optional($row)->display_title,
            'display_code' => optional($row)->display_code,
            'category_name' => optional($row)->category_name,
        ];
    }

    /**
     * Prefer preferred year when it has usable Top 24 SU (or any conference rows
     * when $requireTop24Su is false). Otherwise newest year with real Top 24 SU.
     */
    public function resolveYearWithRecords(string $preferredYear, string $seasonType, bool $requireTop24Su): string
    {
        $preferredYear = (string) $preferredYear;
        $preferredRows = $this->rowsForYear($seasonType, $preferredYear);

        if ($preferredRows->isNotEmpty()) {
            if (!$requireTop24Su || $this->hasUsableTop24Su($preferredRows)) {
                return $preferredYear;
            }
        }

        $years = DB::table('cfb_header_wings')
            ->where('season_type', $seasonType)
            ->select('year')
            ->distinct()
            ->orderBy('year', 'desc')
            ->pluck('year');

        foreach ($years as $year) {
            $year = (string) $year;
            if ($year === $preferredYear) {
                continue;
            }
            $rows = $this->rowsForYear($seasonType, $year);
            if ($rows->isEmpty()) {
                continue;
            }
            if ($requireTop24Su && !$this->hasUsableTop24Su($rows)) {
                continue;
            }

            return $year;
        }

        return $preferredYear;
    }

    /**
     * @return Collection<int, object>
     */
    protected function rowsForYear(string $seasonType, string $year): Collection
    {
        return DB::table('cfb_header_wings')
            ->where('season_type', $seasonType)
            ->where('year', $year)
            ->get();
    }

    protected function hasUsableTop24Su(Collection $rows): bool
    {
        $names = CfbConferenceRepository::headerWingsTop24CategoryNames();
        foreach ($rows as $row) {
            if (!in_array($row->category_name, $names, true)) {
                continue;
            }
            $su = trim((string) ($row->su ?? ''));
            if ($su !== '' && $su !== '0-0' && $su !== '—' && $su !== '-') {
                return true;
            }
        }

        return false;
    }
}
