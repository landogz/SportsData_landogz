<?php

namespace App\Repositories;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RomperMarqueeRiskReturnRepository
{
    /**
     * Same source as /spotlight_alltime (route spotlight → alltimes.sport = spotlight).
     */
    public function allSpotlightRows(): Collection
    {
        return DB::table('alltimes')
            ->where('sport', 'spotlight')
            ->whereNotNull('date')
            ->orderBy('date')
            ->get(['id', 'date', 'win', 'loss', 'profit', 'category']);
    }
}
