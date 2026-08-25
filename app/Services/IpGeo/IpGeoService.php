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

        $resolved = [];
        foreach (array_keys($unique) as $ip) {
            $resolved[$ip] = $this->resolve($ip);
        }

        foreach ($rows as $i => $row) {
            $ip = $this->normalizeIp((string) ($row['ip_address'] ?? ''));
            if ($ip === null) {
                $rows[$i]['ip_location'] = '';
                $rows[$i]['ip_location_full'] = '';
                continue;
            }
            $info = $resolved[$ip] ?? ['short' => '', 'full' => ''];
            $rows[$i]['ip_location'] = $info['short'];
            $rows[$i]['ip_location_full'] = $info['full'] !== '' ? $info['full'] : $info['short'];
        }

        return $rows;
    }

    public function labelFor(string $ipAddress): string
    {
        return $this->resolve($ipAddress)['short'];
    }

    /**
     * @return array{short:string,full:string}
     */
    public function resolve(string $ipAddress): array
    {
        $ip = $this->normalizeIp($ipAddress);
        if ($ip === null) {
            return ['short' => '', 'full' => ''];
        }

        if ($this->isLocalOrPrivate($ip)) {
            return ['short' => 'Local network', 'full' => 'Local network'];
        }

        $cacheKey = 'ipgeo:v2:' . $ip;

        try {
            $cached = Cache::remember($cacheKey, self::CACHE_TTL_SECONDS, function () use ($ip) {
                return $this->lookup($ip);
            });
        } catch (\Throwable $e) {
            $cached = $this->lookup($ip);
        }

        if (!is_array($cached)) {
            return ['short' => '', 'full' => ''];
        }

        return [
            'short' => (string) ($cached['short'] ?? ''),
            'full' => (string) ($cached['full'] ?? ''),
        ];
    }

    /**
     * @return array{short:string,full:string}
     */
    private function lookup(string $ip): array
    {
        try {
            $payload = $this->weatherApi->getCurrentWeatherByIp($ip);
        } catch (\Throwable $e) {
            return ['short' => '', 'full' => ''];
        }

        $city = $this->cleanPart($payload['locationName'] ?? null);
        $region = $this->cleanPart($payload['locationRegion'] ?? null);
        $country = $this->cleanPart($payload['locationCountry'] ?? null);

        // Deduplicate overlapping names (city == region, etc.)
        if ($city !== '' && $region !== '' && mb_strtolower($city) === mb_strtolower($region)) {
            $region = '';
        }
        if ($region !== '' && $country !== '' && mb_strtolower($region) === mb_strtolower($country)) {
            $region = '';
        }
        if ($city !== '' && $country !== '' && mb_strtolower($city) === mb_strtolower($country)) {
            $city = '';
        }

        $fullParts = array_values(array_filter([$city, $region, $country], static fn ($v) => $v !== ''));
        $full = implode(', ', $fullParts);

        $short = $this->shortLabel($city, $region, $country);

        return [
            'short' => $short,
            'full' => $full !== '' ? $full : $short,
        ];
    }

    private function shortLabel(string $city, string $region, string $country): string
    {
        if ($city !== '' && $country !== '') {
            return $city . ', ' . $country;
        }
        if ($city !== '' && $region !== '') {
            return $city . ', ' . $region;
        }
        if ($city !== '') {
            return $city;
        }
        if ($region !== '' && $country !== '') {
            return $region . ', ' . $country;
        }
        if ($region !== '') {
            return $region;
        }

        return $country;
    }

    private function cleanPart(mixed $value): string
    {
        if (!is_string($value)) {
            return '';
        }

        return trim($value);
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
