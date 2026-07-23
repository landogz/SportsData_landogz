<?php

namespace App\Services\Weather;

use Illuminate\Support\Facades\Http;

class WeatherApiService
{
    public function getCurrentWeatherByIp(string $ipAddress): array
    {
        $apiKey = env('WEATHERAPI_KEY');
        if (!$apiKey) {
            return [
                'tempC' => null,
                'desc' => '',
                'iconUrl' => null,
            ];
        }

        $baseUrl = env('WEATHERAPI_BASE_URL', 'https://api.weatherapi.com/v1');
        $url = rtrim($baseUrl, '/') . '/current.json';

        try {
            $resp = Http::timeout(8)->get($url, [
                'key' => $apiKey,
                'q' => $ipAddress,
                'aqi' => 'no',
            ]);

            $data = $resp->json() ?? [];
        } catch (\Throwable $e) {
            $data = [];
        }

        $current = $data['current'] ?? [];
        $location = $data['location'] ?? [];
        $condition = $current['condition'] ?? [];

        $tempC = $current['temp_c'] ?? null;
        $desc = is_string($condition['text'] ?? null) ? (string) $condition['text'] : '';

        $iconUrl = $condition['icon'] ?? null;
        if (is_string($iconUrl) && str_starts_with($iconUrl, '//')) {
            $iconUrl = 'https:' . $iconUrl;
        }

        $localHour = null;
        $tzId = isset($location['tz_id']) ? (string) $location['tz_id'] : null;
        $localtime = $location['localtime'] ?? null; // e.g. "2026-03-20 01:20"
        if (is_string($localtime) && $localtime !== '') {
            $dt = \DateTime::createFromFormat('Y-m-d H:i', $localtime);
            if ($dt !== false) {
                $localHour = (int) $dt->format('H');
            }
        }

        return [
            'tempC' => $tempC,
            'desc' => $desc,
            'iconUrl' => is_string($iconUrl) ? $iconUrl : null,
            'locationName' => isset($location['name']) ? trim((string) $location['name']) : null,
            'locationRegion' => isset($location['region']) ? trim((string) $location['region']) : null,
            'locationCountry' => isset($location['country']) ? trim((string) $location['country']) : null,
            'localHour' => $localHour,
            'tzId' => $tzId,
            'localtime' => is_string($localtime) ? $localtime : null,
        ];
    }
}

