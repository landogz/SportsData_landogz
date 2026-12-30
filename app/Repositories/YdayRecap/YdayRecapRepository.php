<?php

namespace App\Repositories\YdayRecap;

use App\Repositories\TwoMinsAdmin\TwoMinsAdminRepository;
use App\Services\CfbPlayoffs2026\CfbTop24Service;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class YdayRecapRepository
{
    public function __construct(
        private TwoMinsAdminRepository $twoMins,
        private CfbTop24Service $top24
    ) {}

    public function twoMinsRows(string $sport, string $board): Collection
    {
        return $this->twoMins->rows($sport, $board, 'yesterday');
    }

    public function twoMinsDate(string $sport, string $board): ?string
    {
        return $this->twoMins->sentinel($sport, $board, 'yesterday')->type ?? null;
    }

    public function fourCoreRows(string $sport): Collection
    {
        $query = DB::table(config("yday_recap.four_core.{$sport}.table"))
            ->where('game', 'yesterday')
            ->where('team_id', '>', 0)
            ->orderBy('id');

        $columns = ['id', 'team_id', 'line', 'home', 'away', 'favs', 'dogs', 'foe', 'foe_play', 'status', 'created_at', 'updated_at'];

        if ($sport !== 'cfb') {
            return $query->get($columns);
        }

        $ids = [];
        foreach ($this->top24->cfb4Groupings() as $group) {
            foreach ($group as $id) {
                $ids[] = (int) $id;
            }
        }
        $order = array_flip($ids);

        return $query->whereIn('team_id', $ids)->get($columns)
            ->sortBy(fn ($row) => $order[(int) $row->team_id])
            ->values();
    }

    public function fourCoreDate(string $sport): ?string
    {
        return DB::table(config("yday_recap.four_core.{$sport}.table"))
            ->where('game', 'yesterday')
            ->where('team_id', 0)
            ->value('home');
    }

    /** @return array<int, object> keyed by $key ('id' or 'team_id') */
    public function teams(array $ids, string $key = 'id'): array
    {
        if ($ids === []) {
            return [];
        }

        return DB::table('teams')
            ->whereIn($key, $ids)
            ->get(['id', 'team_id', 'team_name', 'team_fullname', 'logo'])
            ->keyBy($key)
            ->all();
    }
}
