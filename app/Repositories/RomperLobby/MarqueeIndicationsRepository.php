<?php

namespace App\Repositories\RomperLobby;

use App\Models\RomperMarqueeIndication;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class MarqueeIndicationsRepository
{
    public function forDateRange(Carbon $start, Carbon $end): Collection
    {
        return RomperMarqueeIndication::query()
            ->whereDate('game_date', '>=', $start->toDateString())
            ->whereDate('game_date', '<=', $end->toDateString())
            ->orderBy('game_date')
            ->orderByRaw("FIELD(slot, 'F', 'f', '1', '2', '3', '4')")
            ->orderBy('id')
            ->get();
    }

    public function findByUuid(string $uuid): ?RomperMarqueeIndication
    {
        return RomperMarqueeIndication::query()->where('uuid', $uuid)->first();
    }

    public function create(array $data): RomperMarqueeIndication
    {
        return RomperMarqueeIndication::query()->create($data);
    }

    public function update(RomperMarqueeIndication $row, array $data): RomperMarqueeIndication
    {
        $row->fill($data);
        $row->save();

        return $row->fresh();
    }

    public function delete(RomperMarqueeIndication $row): bool
    {
        return (bool) $row->delete();
    }

    public function latestGameDate(): ?string
    {
        $date = RomperMarqueeIndication::query()->max('game_date');

        return $date ? Carbon::parse($date)->toDateString() : null;
    }
}
