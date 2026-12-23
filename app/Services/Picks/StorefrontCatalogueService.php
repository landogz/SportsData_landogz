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

        // A group_key on its own does not make a package. api/get_picks stamps
        // one on every pick and they are unique per row, so treating any
        // group_key as MULTI filed each solo into a "1-Game Package" of its
        // own. A pick is a package when it says so — the sample fixture's
        // 3-leg row carries type MULTI with its legs inside — or when two or
        // more picks genuinely share a group_key.
        $groupCounts = [];
        foreach ($mapped as $pick) {
            $groupKey = (string) ($pick['group_key'] ?? '');
            if ($groupKey !== '') {
                $groupCounts[$groupKey] = ($groupCounts[$groupKey] ?? 0) + 1;
            }
        }

        $solos = [];
        $multis = [];
        foreach ($mapped as $pick) {
            $groupKey = (string) ($pick['group_key'] ?? '');
            $isPackage = ($pick['type'] ?? 'SOLO') === 'MULTI'
                || ($groupKey !== '' && ($groupCounts[$groupKey] ?? 0) > 1);

            if ($isPackage) {
                $key = $groupKey !== '' ? $groupKey : ('MULTI-'.$pick['pick_id']);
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
        // The sample fixture says type=SOLO/MULTI; api/get_picks sends the
        // numeric ticket_type (2 = MULTI) plus a label. Accept either.
        if (isset($row['type'])) {
            $type = strtoupper((string) $row['type']);
        } elseif (isset($row['ticket_type_label'])) {
            $type = strtoupper((string) $row['ticket_type_label']);
        } else {
            $type = ((int) ($row['ticket_type'] ?? 1)) === 2 ? 'MULTI' : 'SOLO';
        }

        $price = (float) ($row['price'] ?? 0);
        $prepaid = array_key_exists('price_prepaid', $row)
            ? (float) $row['price_prepaid']
            : round($price * 0.70, 2);

        $selection = $this->selectionText($row['selection'] ?? null, $row);

        return [
            'pick_id' => $row['pick_id'] ?? null,
            'group_key' => $row['group_key'] ?? null,
            'type' => $type,
            'ticket_type' => $type === 'MULTI' ? 2 : 1,
            'sport' => strtoupper((string) ($row['sport'] ?? '')),
            'ecapper_id' => $row['expert'] ?? $row['ecapper_id'] ?? null,
            'expert_name' => (string) ($row['expert_name'] ?? $row['ecapper_name'] ?? ''),
            'expert_photo' => $this->resolveExpertPhoto($row),
            // Optional clip for Animal House media slot (empty = headshot).
            'video_url' => (string) ($row['video_url'] ?? ''),
            'title' => (string) ($row['title'] ?? ''),
            'teaser' => (string) ($row['teaser'] ?? ''),
            // Delivery page shows analysis only (Marc: no teaser on 2nd page).
            'analysis' => (string) ($row['analysis'] ?? $row['writeup'] ?? ''),
            'selection' => $selection,
            'line' => (string) ($row['line'] ?? $selection),
            'price' => $price,
            'price_prepaid' => $prepaid,
            'rating_number' => (int) ($row['stars'] ?? $row['rating_number'] ?? 0),
            'rating_type' => (string) ($row['rating_type'] ?? ''),
            'same_spot' => (bool) ($row['same_spot'] ?? false),
            'tplay_designation' => ! empty($row['same_spot']) ? 'SAME SPOT' : ($row['tplay_designation'] ?? null),
            'event_datetime' => (string) ($row['kickoff'] ?? $row['event_datetime'] ?? ''),
            'expiration_date' => (string) ($row['lock_time'] ?? $row['expiration_date'] ?? ''),
            'status' => (string) ($row['status'] ?? $row['outcome_wl'] ?? 'PENDING'),
            'yday' => (string) ($row['yday'] ?? ''),
            'l10' => (string) ($row['l10'] ?? ''),
        ];
    }

    /**
     * What the buyer is backing, as one line of text.
     *
     * The sample fixture carries this as a plain string. api/get_picks sends an
     * object instead ({type, element, value, team_name, side, description, …}),
     * so casting it blew up with "Array to string conversion". Take the shape
     * that arrived; fall back to the row's own selected_element/element_value,
     * which the live feed also sends at the top level.
     *
     * @param  mixed  $selection
     * @param  array<string, mixed>  $row
     */
    private function selectionText($selection, array $row): string
    {
        if (is_string($selection) && $selection !== '') {
            return $selection;
        }

        if (is_array($selection)) {
            $description = trim((string) ($selection['description'] ?? ''));
            if ($description !== '') {
                return $description;
            }

            $parts = array_filter([
                trim((string) ($selection['team_name'] ?? '')),
                trim((string) ($selection['element'] ?? '')),
                trim((string) ($selection['value'] ?? '')),
            ], static fn (string $part): bool => $part !== '');

            if ($parts !== []) {
                return implode(' ', $parts);
            }
        }

        $parts = array_filter([
            trim((string) ($row['team_name'] ?? '')),
            trim((string) ($row['selected_element'] ?? '')),
            trim((string) ($row['element_value'] ?? '')),
        ], static fn (string $part): bool => $part !== '');

        return $parts === [] ? '' : implode(' ', $parts);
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

        // What the capper earns on: cash and green only. Left off the request
        // entirely when the caller does not know the split (the legacy unpaid
        // route) - a zero would say no money came in.
        if (isset($payload['capper_basis_cents'])) {
            $order['capper_basis_cents'] = (int) $payload['capper_basis_cents'];
        }

        // Writing only. The catalogue is read under its own switch, so prices
        // can be live while sales are still recorded locally.
        if (! config('picks.purchase_api_active')) {
            $stored = $this->repository->storeLocalPurchase($order);

            return [
                'status' => true,
                'message' => 'Purchase recorded locally (upstream reporting off).',
                'data' => array_merge($order, $stored, ['mode' => 'local']),
            ];
        }

        // The warning that used to sit here said not to flip PICKS_API_ACTIVE
        // until purchases were recorded only after confirmed payment, because
        // this method signed whatever amount_cents and payment_ref the browser
        // sent. That was true of the only caller it had at the time — the
        // legacy record-purchase route.
        //
        // It is no longer true of the path that matters. CheckoutService
        // prices every line on the server, charges, and calls this only once
        // the gateway has confirmed, passing its own figures; the browser's
        // amount is advisory and only logged on a mismatch. The legacy route
        // still exists but closes itself whenever the gateway is enabled
        // (see picks.allow_unpaid_record), which is the same condition.
        //
        // So turning reporting on is now a go-live step rather than a hazard.
        // Left as a note instead of deleted because the old comment said the
        // opposite, in the exact place somebody checks before flipping it.
        $sent = $this->signedPost('record_purchase', $order);

        return [
            'status' => $sent['status'],
            'message' => (string) ($sent['data']['message'] ?? ($sent['status'] ? 'Purchase recorded.' : 'Purchase failed.')),
            'data' => $sent['data'],
        ];
    }

    /**
     * Tell the Experts app how a Pay After Win order finally settled.
     *
     * Capper share is computed upstream, by grouping sd_purchases on
     * ecapper_id (Admin::capper_sales). record_purchase writes a PAW order as
     * PENDING, because at sale time nobody owes anything yet — the card is
     * only authorised. Nothing has ever moved it off PENDING, so every PAW
     * order's full amount_cents has been counted in that report's gross
     * whether or not the play won. For a capper whose plays lose, that
     * overstates their share.
     *
     * This closes the loop: a captured hold becomes SETTLED, a released one
     * VOID, so gross less VOID is money actually collected. It is reported
     * only after the gateway has confirmed the capture or void — never
     * before, or the ledger would promise money we had not taken.
     *
     * Idempotent upstream by order_ref, so a retry after a half-failed run
     * cannot double-count a sale.
     *
     * @param  array<string, mixed>  $context
     * @return array{status: bool, message: string, data: array<string, mixed>}
     */
    public function settlePurchase(string $orderRef, string $memberRef, string $status, array $context = []): array
    {
        $status = strtoupper($status);

        if (! in_array($status, ['SETTLED', 'VOID'], true)) {
            return ['status' => false, 'message' => 'Unknown settlement status.', 'data' => []];
        }

        // Nothing upstream to update: if the sale was never reported there is
        // no sd_purchases row to settle. Not a failure.
        if (! config('picks.purchase_api_active')) {
            return [
                'status' => true,
                'message' => 'Settlement not reported (upstream reporting off).',
                'data' => ['mode' => 'local', 'order_ref' => $orderRef, 'status' => $status],
            ];
        }

        $sent = $this->signedPost('settle_purchase', array_merge([
            'order_ref' => $orderRef,
            'member_ref' => $memberRef,
            'status' => $status,
            'settled_at' => now('America/New_York')->toDateTimeString(),
        ], $context));

        return [
            'status' => $sent['status'],
            'message' => (string) ($sent['data']['message'] ?? ($sent['status'] ? 'Settlement reported.' : 'Settlement failed.')),
            'data' => $sent['data'],
        ];
    }

    /**
     * A signed POST to the Experts API.
     *
     * The scheme is fixed on their side (Api::_require_signed_request): HMAC
     * SHA-256 over timestamp \n METHOD \n raw body, under the signing secret,
     * inside a 300 second window. The signature covers the EXACT bytes sent,
     * so the encoded body is signed and then posted as-is — re-encoding it
     * would change the hash.
     *
     * A key whose api_keys row has no signing_secret is read-only there and
     * every write is refused with 403, which is the state today.
     *
     * @param  array<string, mixed>  $payload
     * @return array{status: bool, data: array<string, mixed>}
     */
    private function signedPost(string $endpoint, array $payload): array
    {
        $base = rtrim((string) config('picks.sdxperts_api_base'), '/');
        $key = (string) config('picks.storefront_api_key', '');
        $secret = (string) config('picks.storefront_signing_secret', '');
        $body = json_encode($payload, JSON_UNESCAPED_SLASHES);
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
                ->post($base.'/api/'.$endpoint);

            $json = $response->json();

            return [
                'status' => $response->successful(),
                'data' => is_array($json) ? $json : ['http' => $response->status()],
            ];
        } catch (\Throwable $e) {
            return [
                'status' => false,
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
