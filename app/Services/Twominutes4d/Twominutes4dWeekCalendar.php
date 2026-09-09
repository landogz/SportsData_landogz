<?php

namespace App\Services\Twominutes4d;

use Carbon\Carbon;

/**
 * Marc: Tuesday through Monday = 1 week — CFB and NFL.
 */
class Twominutes4dWeekCalendar
{
    public function weekIndex(string $sport, ?string $gameDate): ?int
    {
        $sport = strtolower(trim($sport));
        if (! in_array($sport, ['cfb', 'nfl'], true) || ! $gameDate) {
            return null;
        }

        $anchor = $this->week0Tuesday($sport);
        if (! $anchor) {
            return null;
        }

        try {
            $date = Carbon::parse($gameDate, 'America/New_York')->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }

        $weekStart = $this->tuesdayStartContaining($date);
        $days = $anchor->diffInDays($weekStart, false);
        if ($days < 0) {
            return null;
        }

        return (int) floor($days / 7);
    }

    /**
     * @return array{from:string,to:string}|null
     */
    public function weekBounds(string $sport, int $week): ?array
    {
        $anchor = $this->week0Tuesday(strtolower(trim($sport)));
        if (! $anchor || $week < 0) {
            return null;
        }

        $from = $anchor->copy()->addWeeks($week)->startOfDay();
        $to = $from->copy()->addDays(6)->endOfDay();

        return [
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
        ];
    }

    /**
     * @return list<array{week:int,from:string,to:string,label:string}>
     */
    public function recentWeeks(string $sport, int $limit = 16): array
    {
        $sport = strtolower(trim($sport));
        $anchor = $this->week0Tuesday($sport);
        if (! $anchor) {
            return [];
        }

        $today = Carbon::now('America/New_York')->startOfDay();
        $currentStart = $this->tuesdayStartContaining($today);
        $current = (int) floor($anchor->diffInDays($currentStart, false) / 7);
        if ($current < 0) {
            $current = 0;
        }

        $out = [];
        for ($w = $current; $w >= 0 && count($out) < $limit; $w--) {
            $bounds = $this->weekBounds($sport, $w);
            if (! $bounds) {
                continue;
            }
            $out[] = [
                'week' => $w,
                'from' => $bounds['from'],
                'to' => $bounds['to'],
                'label' => 'Week ' . $w . ' · ' . $bounds['from'] . ' → ' . $bounds['to'],
            ];
        }

        return $out;
    }

    private function week0Tuesday(string $sport): ?Carbon
    {
        $raw = config('twominutes_4d.season_week0_tuesday.' . $sport);
        if (! is_string($raw) || trim($raw) === '') {
            return null;
        }

        try {
            $c = Carbon::parse($raw, 'America/New_York')->startOfDay();
        } catch (\Throwable $e) {
            return null;
        }

        // Normalize to Tuesday if misconfigured.
        if ((int) $c->dayOfWeekIso !== 2) {
            $c = $this->tuesdayStartContaining($c);
        }

        return $c;
    }

    private function tuesdayStartContaining(Carbon $date): Carbon
    {
        $d = $date->copy()->timezone('America/New_York')->startOfDay();
        // ISO: Mon=1 … Sun=7. Tuesday = 2.
        $iso = (int) $d->dayOfWeekIso;
        if ($iso >= 2) {
            return $d->copy()->subDays($iso - 2);
        }

        // Monday → previous Tuesday
        return $d->copy()->subDays(6);
    }
}
