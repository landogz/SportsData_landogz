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
        // Reading only. Reporting a purchase has its own switch — see
        // config/picks.php, "Storefront API switches".
        if (! config('picks.catalogue_api_active')) {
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

            $picks = array_values(array_filter($picks, 'is_array'));

            // A live board with nothing on it is a quiet day, not a failure,
            // so the empty state is the honest answer. On a dev box that
            // leaves nothing to click, which is what the switch is for.
            if ($picks === [] && config('picks.sample_when_empty')) {
                return $this->sampleCatalogue();
            }

            return [
                'status' => true,
                'source' => 'live',
                'picks' => $picks,
            ];
        } catch (\Throwable) {
            return $this->sampleCatalogue();
        }
    }

    /**
     * Tracked sample under resources/fixtures — never Storage::disk('local') (gitignored).
     *
     * @return array{status: bool, source: string, picks: list<array<string, mixed>>}
     */
    public function sampleCatalogue(): array
    {
        $empty = ['status' => false, 'source' => 'sample', 'picks' => []];
        $relative = (string) config('picks.storefront_sample_path', 'fixtures/picks/get_picks.sample.json');
        $path = resource_path($relative);

        if (! is_readable($path)) {
            return $empty;
        }

        $raw = @file_get_contents($path);
        if ($raw === false || $raw === '') {
            return $empty;
        }

        $json = json_decode($raw, true);
        if (! is_array($json)) {
            return $empty;
        }

        $picks = $json['picks'] ?? [];

        return [
            'status' => (bool) ($json['status'] ?? true),
            'source' => (string) ($json['source'] ?? 'sample'),
            'picks' => $this->freshenSample(
                is_array($picks) ? array_values(array_filter($picks, 'is_array')) : []
            ),
        ];
    }

    /**
     * Move the fixture's lock times forward so the sample board is usable.
     *
     * The dates in the file are whenever it was captured, so every sample
     * pick reads as expired within days of it being written and the board
     * shows plays nobody can buy. Staggering them a few hours ahead keeps the
     * fixture a fixed artifact while letting it behave like today's slate.
     *
     * This changes no price and sells nothing on its own: pricing still
     * refuses a sample catalogue unless PICKS_ALLOW_SAMPLE_PRICING is on, so
     * in production these stay unbuyable however fresh they look.
     *
     * @param  list<array<string, mixed>>  $picks
     * @return list<array<string, mixed>>
     */
    private function freshenSample(array $picks): array
    {
        $now = now('America/New_York');

        foreach ($picks as $i => $pick) {
            // Two hours apart, so the board has an order to it rather than
            // every play locking at the same instant.
            $lock = $now->copy()->addHours(2 + ($i * 2));

            foreach (['lock_time', 'expiration_date'] as $field) {
                if (array_key_exists($field, $pick)) {
                    $picks[$i][$field] = $lock->format('Y-m-d H:i:s');
                }
            }

            foreach (['event_datetime', 'event_date', 'game_date'] as $field) {
                if (array_key_exists($field, $pick) && $pick[$field]) {
                    $picks[$i][$field] = $lock->copy()->addHour()->format('Y-m-d H:i:s');
                }
            }
        }

        return $picks;
    }

    /**
     * Local mirror while record_purchase API is off.
     * File names are server-generated only — never use client order_ref as a path.
     *
     * @param  array<string, mixed>  $payload
     */
    public function storeLocalPurchase(array $payload): array
    {
        $dir = 'fixtures/picks/purchases';
        Storage::disk('local')->makeDirectory($dir);
        // Server-owned id (safe path segment). Client order_ref is advisory only.
        $orderRef = 'SD-'.now('America/New_York')->format('YmdHis').'-'.bin2hex(random_bytes(4));
        $payload['client_order_ref'] = (string) ($payload['order_ref'] ?? '');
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
        $id = 'HELP-'.now('America/New_York')->format('YmdHis').'-'.bin2hex(random_bytes(4));
        $row = [
            'id' => $id,
            'name' => (string) ($payload['name'] ?? 'Guest'),
            'member_ref' => (string) ($payload['member_ref'] ?? ''),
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
