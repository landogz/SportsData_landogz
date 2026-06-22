<?php

namespace App\Repositories\Picks;

use Illuminate\Support\Facades\DB;

class PicksRepository
{
    private const CONNECTION = 'sports_db';

    /**
     * @param  array{sport?: string, expert?: string, type?: string}  $filters
     * @return list<array<string, mixed>>
     */
    public function activePicks(array $filters, string $now): array
    {
        $query = DB::connection(self::CONNECTION)
            ->table('picks2 as p')
            ->leftJoin('ecappers as e', 'e.ecapper_id', '=', 'p.ecapper_id')
            ->select([
                'p.pick_id',
                'p.ecapper_id',
                'e.name_text as expert_name',
                'e.photo_uri as expert_photo',
                'p.title',
                'p.teaser',
                'p.sport',
                'p.ticket_type',
                'p.active_date',
                'p.expiration_date',
                'p.event_datetime',
                'p.price',
                'p.rating_type',
                'p.rating_number',
                'p.tplay_designation',
                'p.tplay_title',
                'p.team_name',
                'p.selected_element',
                'p.element_value',
                'p.group_key',
                'p.outcome_wl',
                'p.is_done',
            ])
            ->where('p.is_released', 'Y')
            ->where('p.is_expired', 0)
            ->where('p.active_date', '<=', $now)
            ->where(function ($q) use ($now) {
                $q->whereNull('p.expiration_date')
                    ->orWhere('p.expiration_date', '>=', $now);
            });

        $sport = strtoupper((string) ($filters['sport'] ?? 'ALL'));
        if ($sport !== '' && $sport !== 'ALL') {
            $query->where('p.sport', $sport);
        }

        $expert = (string) ($filters['expert'] ?? 'ALL');
        if ($expert !== '' && $expert !== 'ALL') {
            $query->where('p.ecapper_id', $expert);
        }

        $type = strtoupper((string) ($filters['type'] ?? 'ALL'));
        if ($type === 'SOLO') {
            $query->where('p.ticket_type', 1);
        } elseif ($type === 'MULTI') {
            $query->where('p.ticket_type', 2);
        }

        return $query
            ->orderByDesc('p.tplay_designation')
            ->orderByDesc('p.rating_number')
            ->orderByDesc('p.active_date')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    /**
     * @return list<array{ecapper_id: string, name_text: string|null}>
     */
    public function filterExperts(): array
    {
        return DB::connection(self::CONNECTION)
            ->table('ecappers as e')
            ->join('picks2 as p', 'p.ecapper_id', '=', 'e.ecapper_id')
            ->where('p.is_released', 'Y')
            ->where('p.is_expired', 0)
            ->select('e.ecapper_id', 'e.name_text')
            ->distinct()
            ->orderBy('e.name_text')
            ->get()
            ->map(fn ($row) => (array) $row)
            ->all();
    }

    public function connectionHealthy(): bool
    {
        try {
            DB::connection(self::CONNECTION)->getPdo();

            return true;
        } catch (\Throwable) {
            return false;
        }
    }
}
