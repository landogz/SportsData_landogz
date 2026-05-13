<?php

namespace App\Services\Mlb2026;

use App\Models\MlbMrt;
use App\Models\MlbTeamStats;

/**
 * v1.1 data-integrity corrections (spec May 2026) applied in-memory — does not mutate DB.
 */
class Mlb2026StatOverrides
{
    /** @var array<string, array<string, int>> */
    private const TEAM_STATS_PATCHES = [
        // St. Louis — G2 should read 6-3 not 6-2
        'STL' => ['g2_w' => 6, 'g2_l' => 3],
        // Mets — G1 0-5 / overall slice per spec (g1 record)
        'NYM' => ['g1_w' => 0, 'g1_l' => 5],
        // Detroit — Aw G1 audit (spec May 2026)
        'DET' => ['g1_aw_w' => 1, 'g1_aw_l' => 6],
    ];

    /** @var array<string, array<string, array{w:int,l:int}>> */
    private const MRT_PATCHES = [
        'CHC' => [
            'g1_hm' => ['w' => 5, 'l' => 1],
            'g1_aw' => ['w' => 5, 'l' => 1],
        ],
    ];

    public static function applyToTeamStats(?MlbTeamStats $stats): ?MlbTeamStats
    {
        if (! $stats) {
            return null;
        }
        $tid = $stats->team_id;
        if (! isset(self::TEAM_STATS_PATCHES[$tid])) {
            return $stats;
        }
        foreach (self::TEAM_STATS_PATCHES[$tid] as $col => $val) {
            if (array_key_exists($col, $stats->getAttributes())) {
                $stats->setAttribute($col, $val);
            }
        }

        return $stats;
    }

    public static function patchMrtRow(MlbMrt $mrt): MlbMrt
    {
        $tid = $mrt->team_id;
        $metric = $mrt->metric;
        if (! isset(self::MRT_PATCHES[$tid][$metric])) {
            return $mrt;
        }
        $p = self::MRT_PATCHES[$tid][$metric];
        $mrt->wins = $p['w'];
        $mrt->losses = $p['l'];

        return $mrt;
    }
}
