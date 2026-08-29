<?php

namespace App\Services\RomperLobby;

use Carbon\Carbon;

/**
 * Resolves which of the day's eight hue segments the lobby is currently in.
 *
 * The lobby tints its section headers by time of day. Each segment carries a
 * single HSL hue angle; the stylesheet fixes saturation and lightness per
 * role, so the palette is retuned by editing one number per segment in
 * config/romper_lobby.php.
 *
 * Three roles come out of this, matching the column layout: the skinny column
 * shows the current hue muted, the fat column shows it at full strength, and
 * the plump column leans toward the segment coming next.
 */
class RomperLobbyDaypartService
{
    private const TIMEZONE = 'America/New_York';

    private const FALLBACK = [
        ['key' => 'midnight', 'label' => 'Midnight', 'start' => 0, 'hue' => 222],
        ['key' => 'dawn', 'label' => 'Dawn', 'start' => 5, 'hue' => 276],
        ['key' => 'morning', 'label' => 'Morning', 'start' => 8, 'hue' => 33],
        ['key' => 'midday', 'label' => 'Midday', 'start' => 11, 'hue' => 43],
        ['key' => 'afternoon', 'label' => 'Afternoon', 'start' => 14, 'hue' => 18],
        ['key' => 'dusk', 'label' => 'Dusk', 'start' => 17, 'hue' => 0],
        ['key' => 'evening', 'label' => 'Evening', 'start' => 20, 'hue' => 315],
        ['key' => 'night', 'label' => 'Night', 'start' => 22, 'hue' => 240],
    ];

    /**
     * @return array<string, mixed>
     */
    public function current(?string $forcedKey = null): array
    {
        $segments = $this->segments();
        $index = $this->resolveIndex($segments, $forcedKey);
        $next = $segments[($index + 1) % count($segments)];
        $segment = $segments[$index];

        return [
            'key' => $segment['key'],
            'label' => $segment['label'],
            'hue' => $segment['hue'],
            'next_key' => $next['key'],
            'next_label' => $next['label'],
            'next_hue' => $next['hue'],
        ];
    }

    /**
     * Segment keys in clock order, for a preview or admin picker.
     *
     * @return array<int, string>
     */
    public function keys(): array
    {
        return array_column($this->segments(), 'key');
    }

    /**
     * Config segments, cleaned and sorted by start hour.
     *
     * @return array<int, array{key: string, label: string, start: int, hue: int}>
     */
    private function segments(): array
    {
        $configured = config('romper_lobby.dayparts');
        if (! is_array($configured) || $configured === []) {
            return self::FALLBACK;
        }

        $segments = [];
        foreach ($configured as $segment) {
            if (! is_array($segment) || ! isset($segment['key'])) {
                continue;
            }

            $segments[] = [
                'key' => (string) $segment['key'],
                'label' => (string) ($segment['label'] ?? ucfirst((string) $segment['key'])),
                'start' => max(0, min(23, (int) ($segment['start'] ?? 0))),
                // Hue is an angle, so it wraps rather than clamps.
                'hue' => ((int) ($segment['hue'] ?? 0) % 360 + 360) % 360,
            ];
        }

        if ($segments === []) {
            return self::FALLBACK;
        }

        usort($segments, static fn (array $a, array $b) => $a['start'] <=> $b['start']);

        return $segments;
    }

    /**
     * @param  array<int, array{key: string, label: string, start: int, hue: int}>  $segments
     */
    private function resolveIndex(array $segments, ?string $forcedKey): int
    {
        $forcedKey = strtolower(trim((string) $forcedKey));
        if ($forcedKey !== '') {
            foreach ($segments as $i => $segment) {
                if ($segment['key'] === $forcedKey) {
                    return $i;
                }
            }
        }

        $hour = (int) Carbon::now(self::TIMEZONE)->format('G');

        // Last segment whose start hour has passed. Before the first start,
        // the clock is still inside the final segment of the previous day.
        $index = count($segments) - 1;
        foreach ($segments as $i => $segment) {
            if ($segment['start'] > $hour) {
                $index = $i - 1;
                break;
            }
        }

        return $index < 0 ? count($segments) - 1 : $index;
    }
}
