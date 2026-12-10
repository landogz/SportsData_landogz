<?php

namespace App\Services\Picks;

use App\Models\Picks\PicksOrder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

/**
 * Who has paid for what, according to the server.
 *
 * Entitlement used to live in the buyer's browser: `writeDelivered()` put the
 * delivered list in localStorage, so paying on a phone showed nothing on a
 * laptop, clearing site data lost what you bought, and anyone could hand-write
 * the key and "own" picks they never paid for.
 *
 * The record of a sale is `picks_orders`, so that is what this reads. Nothing
 * a page sends is trusted; the member comes from the session.
 */
class PicksEntitlementService
{
    /**
     * Statuses that entitle a buyer to the write-up.
     *
     * AUTHORIZED counts. Pay After Win means the pick is handed over now and
     * the card is only captured if it wins — withholding the analysis until
     * capture would defeat the product.
     */
    public const ENTITLING = [
        PicksOrder::STATUS_AUTHORIZED,
        PicksOrder::STATUS_CAPTURED,
    ];

    /** Cheap memo: one page render asks about every pick on the board. */
    private array $memo = [];

    /**
     * The member reference used on orders. Session only — never a request field.
     */
    public function memberRef(): string
    {
        $user = Auth::user();

        return $user ? (string) ($user->id ?? $user->email ?? 'member') : 'guest';
    }

    /**
     * Keys this member has paid for, as a lookup set.
     *
     * @return array{pick_ids: array<string, true>, group_keys: array<string, true>}
     */
    public function keysFor(?string $memberRef = null): array
    {
        $memberRef = $memberRef ?? $this->memberRef();

        if (isset($this->memo[$memberRef])) {
            return $this->memo[$memberRef];
        }

        // A guest owns nothing. Short-circuit before touching the database.
        if ($memberRef === '' || $memberRef === 'guest') {
            return $this->memo[$memberRef] = ['pick_ids' => [], 'group_keys' => []];
        }

        $rows = PicksOrder::query()
            ->where('member_ref', $memberRef)
            ->whereIn('status', self::ENTITLING)
            ->get(['pick_id', 'group_key']);

        $pickIds = [];
        $groupKeys = [];

        foreach ($rows as $row) {
            if ($row->pick_id !== null && $row->pick_id !== '') {
                $pickIds[(string) $row->pick_id] = true;
            }
            if ($row->group_key !== null && $row->group_key !== '') {
                $groupKeys[(string) $row->group_key] = true;
            }
        }

        return $this->memo[$memberRef] = ['pick_ids' => $pickIds, 'group_keys' => $groupKeys];
    }

    /**
     * Has this member paid for this pick?
     *
     * A package is owned by its group_key, so every leg of a bought package
     * answers true.
     */
    public function owns(?string $pickId, ?string $groupKey, ?string $memberRef = null): bool
    {
        $keys = $this->keysFor($memberRef);

        if ($pickId !== null && $pickId !== '' && isset($keys['pick_ids'][(string) $pickId])) {
            return true;
        }

        return $groupKey !== null && $groupKey !== '' && isset($keys['group_keys'][(string) $groupKey]);
    }

    /**
     * What this member has bought, newest first — the server's answer to
     * "Your Picks", so it is the same on every device they sign in from.
     *
     * @return Collection<int, PicksOrder>
     */
    public function orders(?string $memberRef = null, int $limit = 40): Collection
    {
        $memberRef = $memberRef ?? $this->memberRef();

        if ($memberRef === '' || $memberRef === 'guest') {
            return collect();
        }

        return PicksOrder::query()
            ->where('member_ref', $memberRef)
            ->whereIn('status', self::ENTITLING)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * "Your Picks", built on the server.
     *
     * Each card comes from the snapshot stored on the order at purchase, so it
     * survives the pick dropping out of the live feed. Where an order predates
     * snapshots, the live catalogue fills the gaps and the card simply shows
     * less. Nothing here depends on the buyer's browser, so it is identical on
     * every device they sign in from.
     *
     * @param  array<string, mixed>  $catalogue  optional live catalogue for fallback
     * @return list<array<string, mixed>>
     */
    public function delivered(?string $memberRef = null, array $catalogue = [], int $limit = 40): array
    {
        $index = [];
        foreach (($catalogue['picks'] ?? []) as $pick) {
            foreach ([$pick['pick_id'] ?? null, $pick['group_key'] ?? null] as $key) {
                if ($key !== null && $key !== '') {
                    $index[(string) $key] = $pick;
                }
            }
        }

        $out = [];

        foreach ($this->orders($memberRef, $limit) as $order) {
            $snap = (array) (($order->meta['delivery'] ?? []) ?: []);
            $live = $index[(string) $order->pick_id] ?? $index[(string) $order->group_key] ?? [];

            $pick = static fn (string $key, $default = '') => $snap[$key]
                ?? $live[$key]
                ?? $live[$key === 'expert' ? 'expert_name' : $key]
                ?? $default;

            $out[] = [
                'id' => (string) ($order->pick_id ?: $order->group_key ?: $order->order_ref),
                'order_ref' => $order->order_ref,
                'pick_id' => $order->pick_id,
                'group_key' => $order->group_key,
                'title' => (string) $pick('title'),
                'line' => (string) ($snap['line'] ?? $order->play ?: $pick('line')),
                'sport' => (string) $pick('sport'),
                'expert' => (string) $pick('expert'),
                'expert_photo' => (string) $pick('expert_photo'),
                'video_url' => (string) $pick('video_url'),
                'stars' => (int) ($snap['stars'] ?? $order->rating_number ?? 0),
                'rating_type' => (string) ($snap['rating_type'] ?? $order->rating_type ?? ''),
                'analysis' => (string) $pick('analysis'),
                'event_datetime' => (string) $pick('event_datetime'),
                // What they actually paid, from the order — not the board price,
                // which may have moved since.
                'paid_cents' => (int) $order->amount_cents,
                'purchase_type' => (string) $order->purchase_type,
                'status' => (string) $order->status,
                'bought_at' => (string) ($order->bought_at ?? ''),
            ];
        }

        return $out;
    }

    /** Drop the memo. For long-running processes, and for tests. */
    public function forget(): void
    {
        $this->memo = [];
    }
}
