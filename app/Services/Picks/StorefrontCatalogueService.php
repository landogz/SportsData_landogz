<?php

namespace App\Services\Picks;

use App\Repositories\Picks\StorefrontCatalogueRepository;
use Illuminate\Support\Facades\Http;

class StorefrontCatalogueService
{
    public function __construct(
        private StorefrontCatalogueRepository $repository
    ) {}

    /**
     * @return array{
     *   source: string,
     *   solos: list<array<string, mixed>>,
     *   multis: array<string, list<array<string, mixed>>>,
     *   picks: list<array<string, mixed>>,
     *   pack_total_paw: float,
     *   pack_total_prepaid: float,
     *   report_rows: list<array<string, mixed>>
     * }
     */
    public function catalogue(): array
    {
        $raw = $this->repository->fetchCatalogue();
        $mapped = [];
        foreach ($raw['picks'] as $row) {
            $mapped[] = $this->mapPick($row);
        }

        $solos = [];
        $multis = [];
        foreach ($mapped as $pick) {
            if (($pick['type'] ?? 'SOLO') === 'MULTI' || ! empty($pick['group_key'])) {
                $key = (string) ($pick['group_key'] ?: ('MULTI-'.$pick['pick_id']));
                $multis[$key][] = $pick;
            } else {
                $solos[] = $pick;
            }
        }

        // Same-spot first on display.
        usort($solos, static function (array $a, array $b): int {
            return ((int) ! empty($b['same_spot'])) <=> ((int) ! empty($a['same_spot']));
        });

        $paw = 0.0;
        $prepaid = 0.0;
        foreach ($mapped as $pick) {
            $paw += (float) ($pick['price'] ?? 0);
            $prepaid += (float) ($pick['price_prepaid'] ?? 0);
        }

        return [
            'source' => (string) ($raw['source'] ?? 'sample'),
            'solos' => $solos,
            'multis' => $multis,
            'picks' => $mapped,
            'pack_total_paw' => $paw,
            'pack_total_prepaid' => $prepaid,
            'report_rows' => $this->reportRows($mapped),
        ];
    }

    /**
     * @param  array<string, mixed>  $row
     * @return array<string, mixed>
     */
    public function mapPick(array $row): array
    {
        $type = strtoupper((string) ($row['type'] ?? 'SOLO'));
        $price = (float) ($row['price'] ?? 0);
        $prepaid = array_key_exists('price_prepaid', $row)
            ? (float) $row['price_prepaid']
            : round($price * 0.70, 2);

        return [
            'pick_id' => $row['pick_id'] ?? null,
            'group_key' => $row['group_key'] ?? null,
            'type' => $type,
            'ticket_type' => $type === 'MULTI' ? 2 : 1,
            'sport' => strtoupper((string) ($row['sport'] ?? '')),
            'ecapper_id' => $row['expert'] ?? null,
            'expert_name' => (string) ($row['expert_name'] ?? ''),
            'expert_photo' => $this->resolveExpertPhoto($row),
            // Optional clip for Animal House media slot (empty = headshot).
            'video_url' => (string) ($row['video_url'] ?? ''),
            'title' => (string) ($row['title'] ?? ''),
            'teaser' => (string) ($row['teaser'] ?? ''),
            // Delivery page shows analysis only (Marc: no teaser on 2nd page).
            'analysis' => (string) ($row['analysis'] ?? $row['writeup'] ?? ''),
            'selection' => (string) ($row['selection'] ?? ''),
            'line' => (string) ($row['line'] ?? ($row['selection'] ?? '')),
            'price' => $price,
            'price_prepaid' => $prepaid,
            'rating_number' => (int) ($row['stars'] ?? $row['rating_number'] ?? 0),
            'rating_type' => (string) ($row['rating_type'] ?? ''),
            'same_spot' => (bool) ($row['same_spot'] ?? false),
            'tplay_designation' => ! empty($row['same_spot']) ? 'SAME SPOT' : ($row['tplay_designation'] ?? null),
            'event_datetime' => (string) ($row['kickoff'] ?? $row['event_datetime'] ?? ''),
            'expiration_date' => (string) ($row['lock_time'] ?? $row['expiration_date'] ?? ''),
            'status' => (string) ($row['status'] ?? 'PENDING'),
            'yday' => (string) ($row['yday'] ?? ''),
            'l10' => (string) ($row['l10'] ?? ''),
        ];
    }

    /**
     * Capper report inputs: times chosen, wins label, GBI floor (no dollar split).
     *
     * @param  list<array<string, mixed>>  $picks
     * @return list<array<string, mixed>>
     */
    public function reportRows(array $picks): array
    {
        $by = [];
        foreach ($picks as $pick) {
            $name = (string) ($pick['expert_name'] ?: ($pick['ecapper_id'] ?? 'Unknown'));
            if (! isset($by[$name])) {
                $by[$name] = [
                    'capper' => $name,
                    'ecapper_id' => $pick['ecapper_id'] ?? null,
                    'expert_photo' => (string) ($pick['expert_photo'] ?? ''),
                    'times_chosen' => 0,
                    'wins' => 0,
                    // null until Marc sets GBI floor — do not invent a dollar
                    'gbi_floor' => null,
                ];
            }
            if ($by[$name]['expert_photo'] === '' && ! empty($pick['expert_photo'])) {
                $by[$name]['expert_photo'] = (string) $pick['expert_photo'];
            }
            $by[$name]['times_chosen']++;
            if (strtoupper((string) ($pick['status'] ?? '')) === 'WIN') {
                $by[$name]['wins']++;
            }
        }

        return array_values($by);
    }

    /**
     * Record a full cart in one call (one HTTP hit under throttle:10,1).
     *
     * @param  list<array<string, mixed>>  $items
     * @return array{status: bool, message: string, data: array<string, mixed>}
     */
    public function recordPurchases(array $items, string $memberRef): array
    {
        $orders = [];
        $failed = 0;

        foreach ($items as $payload) {
            $payload['member_ref'] = $memberRef;
            $result = $this->recordPurchase($payload);
            $orders[] = $result['data'];
            if (! $result['status']) {
                $failed++;
            }
        }

        $ok = $failed === 0 && $orders !== [];

        return [
            'status' => $ok,
            'message' => $ok
                ? (count($orders) === 1 ? 'Purchase recorded.' : count($orders).' purchases recorded.')
                : ($failed === count($orders) ? 'Purchase failed.' : 'Some purchases failed.'),
            'data' => [
                'orders' => $orders,
                'recorded' => count($orders) - $failed,
                'failed' => $failed,
            ],
        ];
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array{status: bool, message: string, data: array<string, mixed>}
     */
    public function recordPurchase(array $payload): array
    {
        // order_ref is server-owned (see storeLocalPurchase). Client value is advisory only.
        $order = [
            'order_ref' => (string) ($payload['order_ref'] ?? ''),
            'member_ref' => (string) ($payload['member_ref'] ?? 'guest'),
            'pick_id' => $payload['pick_id'] ?? null,
            'group_key' => $payload['group_key'] ?? null,
            'purchase_type' => strtoupper((string) ($payload['purchase_type'] ?? 'PREPAID')),
            'amount_cents' => (int) ($payload['amount_cents'] ?? 0),
            'currency' => (string) ($payload['currency'] ?? 'USD'),
            'payment_ref' => (string) ($payload['payment_ref'] ?? ''),
            'channel' => (string) ($payload['channel'] ?? 'card'),
            'play' => (string) ($payload['play'] ?? ''),
            'rating_number' => (int) ($payload['rating_number'] ?? 0),
            'rating_type' => (string) ($payload['rating_type'] ?? ''),
            'bought_at' => (string) ($payload['bought_at'] ?? ''),
            'last_hour' => $payload['last_hour'] ?? null,
            'closing_line' => $payload['closing_line'] ?? null,
        ];

        if (! config('picks.storefront_api_active')) {
            $stored = $this->repository->storeLocalPurchase($order);

            return [
                'status' => true,
                'message' => 'Purchase recorded locally (API off).',
                'data' => array_merge($order, $stored, ['mode' => 'local']),
            ];
        }

        // shortcut: signs browser amount_cents/payment_ref until server-side payment confirm exists;
        // do not flip PICKS_API_ACTIVE until Ian records purchases only after confirmed pay.
        $base = rtrim((string) config('picks.sdxperts_api_base'), '/');
        $key = (string) config('picks.storefront_api_key', '');
        $secret = (string) config('picks.storefront_signing_secret', '');
        $body = json_encode($order, JSON_UNESCAPED_SLASHES);
        $ts = (string) time();
        $sig = hash_hmac('sha256', $ts."\nPOST\n".$body, $secret);

        try {
            $response = Http::timeout((int) config('picks.api_timeout', 8))
                ->withHeaders([
                    'Accept' => 'application/json',
                    'Content-Type' => 'application/json',
                    'X-API-KEY' => $key,
                    'X-SD-TIMESTAMP' => $ts,
                    'X-SD-SIGNATURE' => $sig,
                ])
                ->withBody($body, 'application/json')
                ->post($base.'/api/record_purchase');

            $json = $response->json() ?? [];

            return [
                'status' => $response->successful(),
                'message' => (string) ($json['message'] ?? ($response->successful() ? 'Purchase recorded.' : 'Purchase failed.')),
                'data' => is_array($json) ? $json : ['http' => $response->status()],
            ];
        } catch (\Throwable $e) {
            return [
                'status' => false,
                'message' => 'Purchase request failed.',
                'data' => ['error' => $e->getMessage()],
            ];
        }
    }

    /**
     * @param  array{name?: string, pick_id?: mixed, note?: string}  $payload
     */
    public function askForHelp(array $payload): array
    {
        $row = $this->repository->storeHelpRequest($payload);

        return [
            'status' => true,
            'message' => 'Help request saved.',
            'data' => $row,
        ];
    }

    /**
     * Prefer API photo; fall back to local /img/headshots map by id or name.
     *
     * @param  array<string, mixed>  $row
     */
    private function resolveExpertPhoto(array $row): string
    {
        $raw = trim((string) ($row['expert_photo'] ?? $row['photo_uri'] ?? $row['photo'] ?? ''));
        if ($raw !== '') {
            return $this->normalizePhotoPath($raw);
        }

        $map = (array) config('picks.headshots', []);
        $keys = [
            strtolower(trim((string) ($row['expert'] ?? ''))),
            strtolower(trim((string) ($row['expert_name'] ?? ''))),
            strtolower(trim((string) ($row['ecapper_id'] ?? ''))),
        ];

        foreach ($keys as $key) {
            if ($key !== '' && isset($map[$key]) && is_string($map[$key]) && $map[$key] !== '') {
                return $this->normalizePhotoPath($map[$key]);
            }
        }

        return '';
    }

    private function normalizePhotoPath(string $path): string
    {
        $path = trim($path);
        if ($path === '') {
            return '';
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://') || str_starts_with($path, '/')) {
            return $path;
        }
        if (str_starts_with($path, 'img/')) {
            return '/'.$path;
        }

        return '/img/headshots/'.ltrim($path, '/');
    }
}
