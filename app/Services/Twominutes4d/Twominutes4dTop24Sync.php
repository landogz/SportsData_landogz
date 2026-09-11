<?php

namespace App\Services\Twominutes4d;

use App\Models\Twominutes4dRecord;
use App\Services\CfbPlayoffs2026\CfbTop24Service;

/**
 * Auto-flag twominutes_4d_records.is_top24 from static CFB Playoff Top 24 slots.
 */
class Twominutes4dTop24Sync
{
    public function __construct(
        private CfbTop24Service $top24
    ) {}

    /**
     * Raw Top 24 team keys from the playoff page (active year).
     *
     * @return list<string>
     */
    public function publicTeamKeysList(?int $year = null): array
    {
        return array_values($this->top24->publicTeamKeys($year));
    }

    /**
     * Normalized lookup set for active-year Top 24 team keys.
     *
     * @return array<string, true>
     */
    public function top24Lookup(?int $year = null): array
    {
        $lookup = [];
        foreach ($this->top24->publicTeamKeys($year) as $key) {
            $norm = $this->normalizeName((string) $key);
            if ($norm !== '') {
                $lookup[$norm] = true;
            }
        }

        return $lookup;
    }

    public function teamIsTop24(string $team, ?array $lookup = null): bool
    {
        $lookup ??= $this->top24Lookup();
        $norm = $this->normalizeName($team);

        return $norm !== '' && isset($lookup[$norm]);
    }

    /**
     * Backfill is_top24 for CFB rows from Top 24 roster.
     *
     * @return array{scanned:int,flagged:int,cleared:int}
     */
    public function syncCfb(?int $year = null, bool $clearMissing = false): array
    {
        $lookup = $this->top24Lookup($year);
        $scanned = 0;
        $flagged = 0;
        $cleared = 0;

        Twominutes4dRecord::query()
            ->where('sport', 'cfb')
            ->orderBy('id')
            ->chunkById(200, function ($rows) use ($lookup, $clearMissing, &$scanned, &$flagged, &$cleared) {
                foreach ($rows as $row) {
                    $scanned++;
                    $in = $this->teamIsTop24((string) $row->team, $lookup);
                    if ($in && ! $row->is_top24) {
                        $row->is_top24 = true;
                        $row->save();
                        $flagged++;
                    } elseif ($clearMissing && ! $in && $row->is_top24) {
                        $row->is_top24 = false;
                        $row->save();
                        $cleared++;
                    }
                }
            });

        return compact('scanned', 'flagged', 'cleared');
    }

    public function normalizeName(string $name): string
    {
        $s = strtoupper(trim($name));
        $s = str_replace(['&', '.', ',', "'", '"'], ' ', $s);
        $s = str_replace(['-', '_'], ' ', $s);
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;
        // STATE ↔ ST so OHIO-STATE matches OHIO ST
        $s = preg_replace('/\bSTATE\b/', 'ST', $s) ?? $s;
        $s = preg_replace('/\bSAINT\b/', 'ST', $s) ?? $s;
        // Common 4D abbreviations
        $aliases = [
            'C FLORIDA' => 'CENTRAL FLORIDA',
            'CENTRAL FL' => 'CENTRAL FLORIDA',
            'UCF' => 'CENTRAL FLORIDA',
            'MIAMI FL' => 'MIAMI',
            'MIAMI FLORIDA' => 'MIAMI',
            'N CAROLINA' => 'NORTH CAROLINA',
            'S CAROLINA' => 'SOUTH CAROLINA',
            'BOSTON COLL' => 'BOSTON COLLEGE',
            'TEXAS A M' => 'TEXAS AM',
            'TEXAS A AND M' => 'TEXAS AM',
            'OLE MISS' => 'MISSISSIPPI',
            'SO MISS' => 'SOUTHERN MISS',
            'SOUTHERN MISSISSIPPI' => 'SOUTHERN MISS',
            'VA TECH' => 'VIRGINIA TECH',
            'WASHINGTON ST' => 'WASHINGTON STATE',
            'OKLAHOMA ST' => 'OKLAHOMA STATE',
            'KANSAS ST' => 'KANSAS STATE',
            'PENN ST' => 'PENN STATE',
            'OHIO ST' => 'OHIO STATE',
            'MICHIGAN ST' => 'MICHIGAN STATE',
            'FLORIDA ST' => 'FLORIDA STATE',
            'ARIZONA ST' => 'ARIZONA STATE',
            'OREGON ST' => 'OREGON STATE',
            'COLORADO ST' => 'COLORADO STATE',
            'SAN DIEGO ST' => 'SAN DIEGO STATE',
            'FRESNO ST' => 'FRESNO STATE',
            'IOWA ST' => 'IOWA STATE',
            'MISS ST' => 'MISSISSIPPI STATE',
            'MISSISSIPPI ST' => 'MISSISSIPPI STATE',
            'NC STATE' => 'NORTH CAROLINA STATE',
            'N CAROLINA ST' => 'NORTH CAROLINA STATE',
            'APPALACHIAN ST' => 'APPALACHIAN STATE',
            'GA TECH' => 'GEORGIA TECH',
            'LA TECH' => 'LOUISIANA TECH',
            'E MICHIGAN' => 'EASTERN MICHIGAN',
            'W MICHIGAN' => 'WESTERN MICHIGAN',
            'C MICHIGAN' => 'CENTRAL MICHIGAN',
            'N ILLINOIS' => 'NORTHERN ILLINOIS',
            'S ALABAMA' => 'SOUTH ALABAMA',
            'OLD DOMINION' => 'OLD DOMINION',
        ];
        // After ST normalization, map ST forms to STATE forms used by Top24 keys
        $s = preg_replace('/\bST\b/', 'STATE', $s) ?? $s;
        $s = preg_replace('/\s+/', ' ', $s) ?? $s;
        $s = trim($s);
        if (isset($aliases[$s])) {
            $s = $aliases[$s];
        }
        // Top24 keys stored as OHIO-STATE → normalize the same way
        $s = str_replace(' ', '', $s); // compare compacted: OHIOSTATE

        return $s;
    }
}
