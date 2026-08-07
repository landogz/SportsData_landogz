<?php

namespace App\Repositories\Bobo;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class BoboRepository
{
    /**
     * @return array{title: string, subtitle: string, status: string, sports: array<string, mixed>}
     */
    public function pageMeta(): array
    {
        return [
            'title' => "BOBO's",
            'subtitle' => 'Player props board',
            'status' => 'ready',
            'sports' => config('bobo.sports', []),
        ];
    }

    /**
     * Fetch all props pages for a sport/market/date.
     *
     * @param  array<string, mixed>  $query
     * @return array{props: list<array<string, mixed>>, markets: list<array<string, mixed>>, events: list<array<string, mixed>>}
     */
    public function fetchAllProps(array $query): array
    {
        $base = (string) config('bobo.api_base', 'https://api.bettingpros.com/v3/props');
        $limit = max(1, (int) config('bobo.page_limit', 100));
        $defaults = (array) config('bobo.request', []);

        $allProps = [];
        $markets = [];
        $events = [];
        $page = 1;
        $totalPages = 1;

        do {
            $params = array_merge($defaults, $query, [
                'limit' => $limit,
                'page' => $page,
            ]);

            $apiKey = trim((string) config('bobo.api_key', ''));
            if ($apiKey === '') {
                throw new RuntimeException('BettingPros API key is not configured (BETTINGPROS_API_KEY).');
            }

            $response = Http::timeout(25)
                ->withHeaders([
                    'Accept' => 'application/json',
                    'User-Agent' => 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36',
                    'Origin' => 'https://www.bettingpros.com',
                    'Referer' => 'https://www.bettingpros.com/',
                    'x-api-key' => $apiKey,
                ])
                ->get($base, $params);

            if (! $response->successful()) {
                Log::warning('Bobo BettingPros props request failed', [
                    'status' => $response->status(),
                    'body' => mb_substr($response->body(), 0, 500),
                    'params' => $params,
                ]);

                throw new RuntimeException('BettingPros props request failed (HTTP '.$response->status().').');
            }

            $json = $response->json();
            if (! is_array($json)) {
                throw new RuntimeException('BettingPros returned an invalid response.');
            }

            $pageProps = $json['props'] ?? [];
            if (is_array($pageProps)) {
                foreach ($pageProps as $prop) {
                    if (is_array($prop)) {
                        $allProps[] = $prop;
                    }
                }
            }

            if ($page === 1) {
                $markets = $this->normalizeList($json['markets'] ?? []);
                $events = $this->normalizeList($json['events'] ?? []);
            } else {
                $events = array_merge($events, $this->normalizeList($json['events'] ?? []));
            }

            $pagination = is_array($json['_pagination'] ?? null) ? $json['_pagination'] : [];
            $totalPages = max(1, (int) ($pagination['total_pages'] ?? 1));
            $page++;
        } while ($page <= $totalPages && $page <= 30);

        return [
            'props' => $allProps,
            'markets' => $markets,
            'events' => $this->uniqueEvents($events),
        ];
    }

    /**
     * @param  mixed  $value
     * @return list<array<string, mixed>>
     */
    private function normalizeList(mixed $value): array
    {
        if (! is_array($value)) {
            return [];
        }

        // Single market object
        if (isset($value['id']) && ! array_is_list($value)) {
            return [$value];
        }

        $out = [];
        foreach ($value as $row) {
            if (is_array($row)) {
                $out[] = $row;
            }
        }

        return $out;
    }

    /**
     * @param  list<array<string, mixed>>  $events
     * @return list<array<string, mixed>>
     */
    private function uniqueEvents(array $events): array
    {
        $seen = [];
        $out = [];
        foreach ($events as $event) {
            $id = (string) ($event['id'] ?? '');
            if ($id === '' || isset($seen[$id])) {
                continue;
            }
            $seen[$id] = true;
            $out[] = $event;
        }

        return $out;
    }
}
