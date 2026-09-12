<?php

namespace App\Services\NflTouchdown;

use App\Repositories\NflTouchdown\NflBackpageRepository;

/**
 * NFL Touchdown volume backpage tallies (Last Week Home, YTD Dogs, etc.).
 * Stored per year in nfl4s (team_id=0, game=backpage_{year}).
 */
class NflBackpageService
{
    public const DEFAULT_YEAR = 2026;

    public const FIELD_KEYS = [
        'last_week_home',
        'ytd_home',
        'last_week_hfs',
        'ytd_home_favs',
        'last_week_dogs',
        'ytd_dogs',
        'last_week_hds',
        'ytd_home_dogs',
        'last_week_sufl',
        'ytd_su_fav_loss',
        'last_week_sudw',
        'ytd_su_dog_win',
    ];

    public function __construct(
        private readonly NflBackpageRepository $repo
    ) {
    }

    public function normalizeYear(int $year): int
    {
        if ($year < 2000 || $year > 2100) {
            return self::DEFAULT_YEAR;
        }

        return $year;
    }

    /**
     * @return list<int>
     */
    public function listYears(): array
    {
        $years = $this->repo->listStoredYears();
        foreach ([2025, self::DEFAULT_YEAR] as $seed) {
            if (! in_array($seed, $years, true)) {
                $years[] = $seed;
            }
        }
        // Legacy today row counts as 2025 until migrated.
        if ($this->repo->findLegacyToday() && ! in_array(2025, $years, true)) {
            $years[] = 2025;
        }
        sort($years);

        return array_values(array_unique($years));
    }

    /**
     * @return array{year:int,years:list<int>,fields:array<string,string>}
     */
    public function load(int $year = self::DEFAULT_YEAR): array
    {
        $year = $this->normalizeYear($year);
        $fields = $this->emptyFields();

        $row = $this->repo->findByYear($year);
        $decoded = $this->decodeFavs($row);

        // Fall back to legacy game=today for years that have no dedicated row yet
        // (historically all backpage lived on "today" — treat as 2025 source).
        if ($decoded === null && $year === 2025) {
            $decoded = $this->decodeFavs($this->repo->findLegacyToday());
        }

        if (is_array($decoded)) {
            foreach (self::FIELD_KEYS as $key) {
                $val = trim((string) ($decoded[$key] ?? ''));
                $fields[$key] = $val !== '' ? $val : '—';
            }
        }

        return [
            'year' => $year,
            'years' => $this->listYears(),
            'fields' => $fields,
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     * @return array{year:int,years:list<int>,fields:array<string,string>}
     */
    public function save(int $year, array $input): array
    {
        $year = $this->normalizeYear($year);
        $clean = $this->emptyFields();
        foreach (self::FIELD_KEYS as $key) {
            $val = trim((string) ($input[$key] ?? ''));
            if ($val === '' || $val === '—' || $val === '-') {
                $clean[$key] = '';
            } else {
                $clean[$key] = $val;
            }
        }

        $this->repo->upsert($year, json_encode($clean) ?: '{}');

        return $this->load($year);
    }

    /**
     * Ensure a year exists in the year list (creates empty row if missing).
     *
     * @return array{year:int,years:list<int>,fields:array<string,string>}
     */
    public function ensureYear(int $year): array
    {
        $year = $this->normalizeYear($year);
        if (! $this->repo->findByYear($year)) {
            $this->repo->upsert($year, json_encode($this->emptyFieldsForStorage()) ?: '{}');
        }

        return $this->load($year);
    }

    /**
     * @return array<string, string>
     */
    public function emptyFields(): array
    {
        $out = [];
        foreach (self::FIELD_KEYS as $key) {
            $out[$key] = '—';
        }

        return $out;
    }

    /**
     * @return array<string, string>
     */
    private function emptyFieldsForStorage(): array
    {
        $out = [];
        foreach (self::FIELD_KEYS as $key) {
            $out[$key] = '';
        }

        return $out;
    }

    private function decodeFavs(?object $row): ?array
    {
        if (! $row || empty($row->favs)) {
            return null;
        }
        $decoded = json_decode((string) $row->favs, true);

        return is_array($decoded) ? $decoded : null;
    }
}
