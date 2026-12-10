<?php

namespace App\Services\Picks;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\Log;

/**
 * The server decides what a pick costs.
 *
 * Until now the browser sent amount_cents and the server wrote it down. That
 * is harmless while nothing is charged and a hole once a card is involved:
 * anyone can edit $28.00 to $0.28 before it leaves the page.
 *
 * Everything that takes money asks this class for the amount and ignores
 * whatever the request body claimed. The browser's figure is kept only so a
 * mismatch can be logged — a customer seeing one price and being charged
 * another is a support problem even when the server is right.
 *
 * Times are compared in New York. Game times and lock times are Eastern, and
 * the rest of this codebase already uses now('America/New_York'); PHP's own
 * default is UTC on these servers, which would expire picks five hours early.
 */
class PriceAuthority
{
    /** Buying a pick after it locks is not allowed, whatever the cart says. */
    public const REASON_EXPIRED = 'expired';

    public const REASON_NOT_FOUND = 'not_found';

    public const REASON_NO_PRICE = 'no_price';

    /**
     * The catalogue came from the bundled sample, not from api/get_picks.
     *
     * StorefrontCatalogueRepository falls back to the fixture on every failure
     * — switch off, bad key, 404, timeout, unparseable JSON — and says nothing.
     * That is fine for rendering a page and unacceptable for setting a price:
     * the fixture's numbers are made up, so charging from them would bill a
     * real card an invented amount.
     */
    public const REASON_NOT_LIVE = 'catalogue_not_live';

    /**
     * The catalogue costs an HTTP call to api/get_picks. A cart can hold 40
     * lines, so it is fetched once and reused — never once per line.
     *
     * @var array<string, mixed>|null
     */
    protected ?array $snapshot = null;

    public function __construct(
        protected StorefrontCatalogueService $catalogue
    ) {
    }

    /**
     * Drop the memo. Only needed by long-running processes (queue workers)
     * where one instance could outlive the prices it is holding.
     */
    public function forget(): void
    {
        $this->snapshot = null;
    }

    /**
     * @return array<string, mixed>
     */
    protected function catalogueOnce(): array
    {
        return $this->snapshot ??= $this->catalogue->catalogue();
    }

    /**
     * Prices are only ever taken from a live api/get_picks response.
     *
     * Set PICKS_ALLOW_SAMPLE_PRICING=true to price from the bundled fixture
     * while working offline. It defaults to false and must never be true
     * anywhere a real card can be charged.
     */
    protected function catalogueIsLive(): bool
    {
        if (config('picks.allow_sample_pricing', false)) {
            return true;
        }

        return (string) ($this->catalogueOnce()['source'] ?? '') === 'live';
    }

    /**
     * Authoritative price for one cart line.
     *
     * @param  string  $purchaseType  PREPAID (charge now) or PAW (pay after win)
     * @return array{ok: bool, amount_cents: int, reason: ?string, pick: array<string, mixed>}
     */
    public function resolve(?string $pickId, ?string $groupKey, string $purchaseType): array
    {
        if (! $this->catalogueIsLive()) {
            Log::error('picks.pricing_refused_not_live', [
                'source' => (string) ($this->catalogueOnce()['source'] ?? 'unknown'),
                'pick_id' => $pickId,
                'group_key' => $groupKey,
            ]);

            return $this->fail(self::REASON_NOT_LIVE);
        }

        $pick = $this->findSellable($pickId, $groupKey);

        if ($pick === null) {
            return $this->fail(self::REASON_NOT_FOUND);
        }

        if ($this->hasLocked($pick)) {
            return $this->fail(self::REASON_EXPIRED, $pick);
        }

        $amount = strtoupper($purchaseType) === 'PAW'
            ? (float) ($pick['price'] ?? 0)
            : (float) ($pick['price_prepaid'] ?? 0);

        $cents = (int) round($amount * 100);

        // A zero price is a data problem, not a free pick. Refuse rather than
        // send a $0.00 charge the gateway will reject anyway.
        if ($cents <= 0) {
            return $this->fail(self::REASON_NO_PRICE, $pick);
        }

        return [
            'ok' => true,
            'amount_cents' => $cents,
            'reason' => null,
            'pick' => $pick,
        ];
    }

    /**
     * Compare the server's figure with what the browser claimed.
     *
     * The server's number always wins. A mismatch is logged because it means
     * either a stale cart (the price changed while the page was open) or
     * someone editing the request — both worth seeing.
     */
    public function reconcile(int $serverCents, ?int $clientCents, array $context = []): void
    {
        if ($clientCents === null || $clientCents === $serverCents) {
            return;
        }

        Log::warning('picks.price_mismatch', array_merge($context, [
            'server_cents' => $serverCents,
            'client_cents' => $clientCents,
        ]));
    }

    /**
     * A package is priced off its lead leg, exactly as multi-section.blade.php
     * displays it. Solo picks are matched on pick_id.
     *
     * @return array<string, mixed>|null
     */
    protected function findSellable(?string $pickId, ?string $groupKey): ?array
    {
        $catalogue = $this->catalogueOnce();

        if ($groupKey !== null && $groupKey !== '') {
            foreach (($catalogue['multis'] ?? []) as $key => $legs) {
                if ((string) $key === $groupKey && $legs !== []) {
                    return $legs[0];
                }
            }
        }

        if ($pickId !== null && $pickId !== '') {
            foreach (($catalogue['picks'] ?? []) as $pick) {
                if ((string) ($pick['pick_id'] ?? '') === $pickId) {
                    return $pick;
                }
            }
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $pick
     */
    protected function hasLocked(array $pick): bool
    {
        $lock = trim((string) ($pick['expiration_date'] ?? ''));

        // No lock time means the pick never expires, not that it has expired.
        if ($lock === '') {
            return false;
        }

        try {
            $lockAt = CarbonImmutable::parse($lock, 'America/New_York');
        } catch (\Throwable) {
            // An unparseable lock time should not silently sell an old pick.
            return true;
        }

        return $lockAt->isPast();
    }

    /**
     * @param  array<string, mixed>  $pick
     * @return array{ok: bool, amount_cents: int, reason: string, pick: array<string, mixed>}
     */
    protected function fail(string $reason, array $pick = []): array
    {
        return [
            'ok' => false,
            'amount_cents' => 0,
            'reason' => $reason,
            'pick' => $pick,
        ];
    }
}
