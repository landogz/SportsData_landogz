<?php

namespace App\Repositories\Picks;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class StorefrontCatalogueRepository
{
    /**
     * @return array{status: bool, source: string, picks: list<array<string, mixed>>}
     */
    public function fetchCatalogue(): array
    {
        if (! config('picks.storefront_api_active')) {
            return $this->sampleCatalogue();
        }

        $base = rtrim((string) config('picks.sdxperts_api_base'), '/');
        $key = (string) config('picks.storefront_api_key', '');
        $timeout = (int) config('picks.api_timeout', 8);

        try {
            $response = Http::timeout($timeout)
                ->withHeaders(array_filter([
                    'Accept' => 'application/json',
                    'X-API-KEY' => $key !== '' ? $key : null,
                ]))
                ->get($base.'/api/get_picks');

            if (! $response->successful()) {
                return $this->sampleCatalogue();
            }

            $json = $response->json();
            if (! is_array($json)) {
                return $this->sampleCatalogue();
            }

            $picks = $json['picks'] ?? $json['data'] ?? $json;
            if (! is_array($picks)) {
                return $this->sampleCatalogue();
            }

            // Flat list vs wrapped.
            if (isset($picks['pick_id']) || isset($picks['group_key'])) {
                $picks = [$picks];
            }

            return [
                'status' => true,
                'source' => 'live',
                'picks' => array_values(array_filter($picks, 'is_array')),
            ];
        } catch (\Throwable) {
            return $this->sampleCatalogue();
        }
    }

    /**
     * @return array{status: bool, source: string, picks: list<array<string, mixed>>}
     */
    public function sampleCatalogue(): array
    {
        $path = (string) config('picks.storefront_sample_path', 'fixtures/picks/get_picks.sample.json');
        $raw = Storage::disk('local')->get($path);
        $json = json_decode($raw ?: '{}', true);
        if (! is_array($json)) {
            return ['status' => false, 'source' => 'sample', 'picks' => []];
        }

        $picks = $json['picks'] ?? [];

        return [
            'status' => (bool) ($json['status'] ?? true),
            'source' => (string) ($json['source'] ?? 'sample'),
            'picks' => is_array($picks) ? array_values(array_filter($picks, 'is_array')) : [],
        ];
    }

    /**
     * Local mirror while record_purchase API is off.
     *
     * @param  array<string, mixed>  $payload
     */
    public function storeLocalPurchase(array $payload): array
    {
        $dir = 'fixtures/picks/purchases';
        Storage::disk('local')->makeDirectory($dir);
        $orderRef = (string) ($payload['order_ref'] ?? ('SD-LOCAL-'.uniqid()));
        $payload['order_ref'] = $orderRef;
        $payload['recorded_at'] = now('America/New_York')->toDateTimeString();
        $filename = $dir.'/'.$orderRef.'.json';
        Storage::disk('local')->put($filename, json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return [
            'order_ref' => $orderRef,
            'path' => 'storage/app/'.$filename,
            'duplicate' => false,
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function storeHelpRequest(array $payload): array
    {
        $dir = 'fixtures/picks/help-requests';
        Storage::disk('local')->makeDirectory($dir);
        $id = 'HELP-'.uniqid();
        $row = [
            'id' => $id,
            'name' => (string) ($payload['name'] ?? 'Guest'),
            'pick_id' => $payload['pick_id'] ?? null,
            'note' => (string) ($payload['note'] ?? ''),
            // Triangulate a grade challenge: buy time · last hour · closing line
            'wedge' => [
                'play' => (string) ($payload['play'] ?? ''),
                'rating_number' => (int) ($payload['rating_number'] ?? 0),
                'rating_type' => (string) ($payload['rating_type'] ?? ''),
                'bought_at' => $payload['bought_at'] ?? null,
                'last_hour' => $payload['last_hour'] ?? null,
                'closing_line' => $payload['closing_line'] ?? null,
            ],
            'created_at' => now('America/New_York')->toDateTimeString(),
        ];
        Storage::disk('local')->put($dir.'/'.$id.'.json', json_encode($row, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));

        return $row;
    }
}
