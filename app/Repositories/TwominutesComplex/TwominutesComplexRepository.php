<?php

namespace App\Repositories\TwominutesComplex;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TwominutesComplexRepository
{
    /**
     * Raw 2minutes overall rows (same source as /twominutes_overall admin).
     *
     * @return Collection<int, object>
     */
    public function allRows(): Collection
    {
        return DB::table('alltimes')
            ->where('sport', '2minutes')
            ->where('category', '2minutes')
            ->orderByDesc('date')
            ->get([
                'id',
                'date',
                'win',
                'loss',
                'profit',
                'sport_name',
                'default',
            ]);
    }
}
