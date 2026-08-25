<?php

namespace App\Services\IpGeo;

use App\Services\Weather\WeatherApiService;
use Illuminate\Support\Facades\Cache;

class IpGeoService
{
    private const CACHE_TTL_SECONDS = 60 * 60 * 24 * 30; // 30 days

    public function __construct(
        protected WeatherApiService $weatherApi
    ) {
    }

    /**
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    public function attachToRows(array $rows): array
    {
        $unique = [];
        foreach ($rows as $row) {
            $ip = $this->normalizeIp((string) ($row['ip_address'] ?? ''));
            if ($ip !== null) {
                $unique[$ip] = true;
            }
        }

        $labels = [];
        foreach (array_keys($unique) as $ip) {
            $labels[$ip] = $this->labelFor($ip);
        }

        foreach ($rows as $i => $row) {
            $ip = $this->normalizeIp((string) ($row['ip_address'] ?? ''));
            $rows[$i]['ip_location'] = $ip !== null ? ($labels[$ip] ?? '') : '';
        }

        return $rows;
    }

    public function labelFor(string $ipAddress): string
    {
        $ip = $this->normalizeIp($ipAddress);
        if ($ip === null) {
            return '';
        }

        if ($this->isLocalOrPrivate($ip)) {
            return 'Local network';
        }

        $cacheKey = 'ipgeo:v1:' . $ip;

        try {
            return (string) Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($ip) {
                return $this->lookupLabel($ip);
            });
        } catch (\Throwable $e) {
            return $this->lookupLabel($ip);
        }
    }

    private function lookupLabel(string $ip): string
    {
        try {
            $payload = $this->weatherApi->getCurrentWeatherByIp($ip);
        } catch (\Throwable $e) {
            return '';
        }

        $parts = array_values(array_filter([
            $payload['locationName'] ?? null,
            $payload['locationRegion'] ?? null,
            $payload['locationCountry'] ?? null,
        ], static fn ($v) => is_string($v) && trim($v) !== ''));

        if ($parts === []) {
            return '';
        }

        // Deduplicate e.g. city == region
        $deduped = [];
        foreach ($parts as $part) {
            $part = trim($part);
            $lower = mb_strtolower($part);
            if (in_array($lower, array_map('mb_strtolower', $deduped), true)) {
                continue;
            }
            $deduped[] = $part;
        }

        return implode(', ', $deduped);
    }

    private function normalizeIp(string $raw): ?string
    {
        $ip = trim($raw);
        if ($ip === '' || $ip === '—' || $ip === '-') {
            return null;
        }

        // Strip port if present (IPv4 only).
        if (preg_match('/^(\d{1,3}(?:\.\d{1,3}){3}):\d+$/', $ip, $m)) {
            $ip = $m[1];
        }

        if (filter_var($ip, FILTER_VALIDATE_IP) === false) {
            return null;
        }

        return $ip;
    }

    private function isLocalOrPrivate(string $ip): bool
    {
        if ($ip === '127.0.0.1' || $ip === '::1') {
            return true;
        }

        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
        ) === false;
    }
}
