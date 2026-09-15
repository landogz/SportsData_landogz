<?php

namespace App\Services\Bobo;

use App\Repositories\Bobo\BasketballReferenceBoxScoreRepository;
use App\Repositories\Bobo\WnbaOfficialBoxScoreRepository;
use Illuminate\Support\Facades\Log;
use Throwable;

class BoboBoxScoreBackupService
{
    public function __construct(
        private readonly BasketballReferenceBoxScoreRepository $referenceRepository,
        private readonly WnbaOfficialBoxScoreRepository $wnbaRepository
    ) {
    }

    /**
     * Build a normalized player-stat lookup for grading backups.
     *
     * Priority for ACTUAL values:
     * 1) Explicit WNBA.com game URLs/IDs (official)
     * 2) Basketball-Reference day box scores (discovery + backup)
     *
     * @param  list<string>  $wnbaGameUrls
     * @return array{
     *   by_name: array<string, array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>,
     *   sources: list<string>,
     *   count: int
     * }
     */
    public function buildLookup(string $sport, string $date, array $wnbaGameUrls = []): array
    {
        $sport = strtoupper($sport);
        $byName = [];
        $sources = [];

        // Football (and anything non-basketball) has no box-score backup yet.
        if (! in_array($sport, ['NBA', 'WNBA'], true)) {
            return [
                'by_name' => [],
                'sources' => [],
                'count' => 0,
            ];
        }

        // 1) Official WNBA.com box scores when game URLs/IDs are known.
        if ($sport === 'WNBA') {
            foreach ($wnbaGameUrls as $urlOrId) {
                $urlOrId = trim((string) $urlOrId);
                if ($urlOrId === '') {
                    continue;
                }

                try {
                    $rows = str_starts_with($urlOrId, 'http')
                        ? $this->wnbaRepository->fetchByGameUrl($urlOrId)
                        : $this->wnbaRepository->fetchByGameId($urlOrId);

                    foreach ($rows as $row) {
                        $this->put($byName, $row);
                        $sources['wnba.com'] = 'wnba.com';
                    }
                } catch (Throwable $e) {
                    Log::warning('WNBA.com backup failed', [
                        'target' => $urlOrId,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        // 2) Basketball-Reference day scrape (always useful for discovery / fill gaps).
        try {
            $day = $this->referenceRepository->fetchDayPlayers($sport, $date);
            foreach ($day['players'] as $row) {
                $key = $this->normalizeName((string) ($row['name'] ?? ''));
                if ($key === '') {
                    continue;
                }
                // Do not overwrite official wnba.com rows.
                if (isset($byName[$key]) && ($byName[$key]['source'] ?? '') === 'wnba.com') {
                    continue;
                }
                $this->put($byName, $row);
                $sources['basketball-reference'] = 'basketball-reference';
            }
        } catch (Throwable $e) {
            Log::warning('Basketball-Reference backup failed', [
                'sport' => $sport,
                'date' => $date,
                'error' => $e->getMessage(),
            ]);
        }

        return [
            'by_name' => $byName,
            'sources' => array_values($sources),
            'count' => count($byName),
        ];
    }

    /**
     * @param  array<string, array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>  $byName
     * @param  array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}  $row
     */
    private function put(array &$byName, array $row): void
    {
        $key = $this->normalizeName((string) ($row['name'] ?? ''));
        if ($key === '') {
            return;
        }

        $byName[$key] = [
            'name' => (string) $row['name'],
            'pts' => (int) $row['pts'],
            'ast' => (int) $row['ast'],
            'reb' => (int) $row['reb'],
            'pra' => (int) ($row['pra'] ?? ((int) $row['pts'] + (int) $row['ast'] + (int) $row['reb'])),
            'source' => (string) ($row['source'] ?? 'backup'),
        ];
    }

    public function normalizeName(string $name): string
    {
        $name = mb_strtolower(trim($name));
        $name = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $name) ?: $name;
        $name = preg_replace('/[^a-z0-9\s\.\'-]/', '', $name) ?? $name;
        $name = preg_replace('/\s+/', ' ', $name) ?? $name;

        return trim($name);
    }

    /**
     * @param  array<string, array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}>  $byName
     * @return array{name: string, pts: int, ast: int, reb: int, pra: int, source: string}|null
     */
    public function findPlayer(array $byName, string $playerName): ?array
    {
        $key = $this->normalizeName($playerName);
        if ($key !== '' && isset($byName[$key])) {
            return $byName[$key];
        }

        // Fallback: unique last-name match.
        $parts = preg_split('/\s+/', $key) ?: [];
        $last = end($parts) ?: '';
        if ($last === '' || strlen($last) < 3) {
            return null;
        }

        $hits = [];
        foreach ($byName as $nameKey => $row) {
            $rowParts = preg_split('/\s+/', $nameKey) ?: [];
            $rowLast = end($rowParts) ?: '';
            if ($rowLast === $last) {
                $hits[] = $row;
            }
        }

        return count($hits) === 1 ? $hits[0] : null;
    }
}
