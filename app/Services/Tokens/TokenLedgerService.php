<?php

namespace App\Services\Tokens;

use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Reads and moves a member's token balances, and writes down every move.
 *
 * The three columns on users are the balance. This service is the only thing
 * that should change them: a balance written anywhere else leaves a ledger
 * that no longer explains it, and the first time a member disputes a
 * replenishment there is nothing to show them.
 *
 * Every mutation takes a row lock on the member and re-reads the balance
 * inside the transaction. A plan is worked out before the member confirms, so
 * by the time it is applied their balance may have moved — another tab, a
 * replenishment that just landed, an admin adjustment. Applying a stale plan
 * without re-checking is how a wallet goes negative.
 */
class TokenLedgerService
{
    public const REASON_ACQUIRE = 'acquire';

    public const REASON_SPEND = 'spend';

    public const REASON_REPLENISH = 'replenish';

    public const REASON_ADJUST = 'adjust';

    /** A spend handed straight back because the sale it paid for did not complete. */
    public const REASON_REVERSAL = 'reversal';

    public const REASONS = [
        self::REASON_ACQUIRE,
        self::REASON_SPEND,
        self::REASON_REPLENISH,
        self::REASON_ADJUST,
        self::REASON_REVERSAL,
    ];

    /**
     * Current balances, by colour.
     *
     * @return array<string,int>
     */
    public function balances(User $user): array
    {
        $out = [];
        foreach (TokenColour::ALL as $colour) {
            $out[$colour] = max(0, (int) $user->{TokenColour::column($colour)});
        }

        return $out;
    }

    /**
     * Spend a plan.
     *
     * Returns the ledger entries written. Throws if the member can no longer
     * afford it — the caller must treat that as a failed checkout, not as a
     * reason to charge the difference to a card without asking.
     *
     * @return array<int,TokenLedgerEntry>
     */
    public function apply(User $user, TokenSpendPlan $plan, ?string $ref = null, array $meta = []): array
    {
        if ($plan->totalTokens() === 0) {
            return [];
        }

        return DB::transaction(function () use ($user, $plan, $ref, $meta) {
            $fresh = User::query()->lockForUpdate()->findOrFail($user->getKey());

            foreach ($plan->allTokens() as $colour => $count) {
                if ($count > 0 && (int) $fresh->{TokenColour::column($colour)} < $count) {
                    throw new RuntimeException(sprintf(
                        'Not enough %s tokens: need %d, have %d.',
                        $colour,
                        $count,
                        (int) $fresh->{TokenColour::column($colour)}
                    ));
                }
            }

            $entries = [];
            foreach ($plan->allTokens() as $colour => $count) {
                if ($count <= 0) {
                    continue;
                }

                $entries[] = $this->move($fresh, $colour, -$count, self::REASON_SPEND, $ref, null, $meta);
            }

            $fresh->save();
            $this->syncInMemory($user, $fresh);

            return $entries;
        });
    }

    /**
     * Hand back exactly what a plan spent, because the sale failed.
     *
     * Tokens are spent before the card is charged, because they are the half
     * of the payment we control: if the card then declines, this puts them
     * back without anything having to be asked of the gateway. The other
     * order — card first — would mean a real charge for a sale that cannot
     * complete, and a refund to argue about.
     *
     * Deliberately a separate reason rather than a silent delete. The spend
     * happened and the member may well have seen it; a ledger that quietly
     * loses both halves cannot answer "where did my tokens go".
     *
     * @return array<int,TokenLedgerEntry>
     */
    public function reverse(User $user, TokenSpendPlan $plan, ?string $ref = null, array $meta = []): array
    {
        if ($plan->totalTokens() === 0) {
            return [];
        }

        return DB::transaction(function () use ($user, $plan, $ref, $meta) {
            $fresh = User::query()->lockForUpdate()->findOrFail($user->getKey());

            $entries = [];
            foreach ($plan->allTokens() as $colour => $count) {
                if ($count <= 0) {
                    continue;
                }

                $entries[] = $this->move($fresh, $colour, $count, self::REASON_REVERSAL, $ref, null, $meta);
            }

            $fresh->save();
            $this->syncInMemory($user, $fresh);

            return $entries;
        });
    }

    /**
     * Add tokens — a purchase, a bonus, or a replenishment after a loss.
     */
    public function credit(
        User $user,
        string $colour,
        int $tokens,
        string $reason,
        ?string $ref = null,
        ?int $actorId = null,
        array $meta = []
    ): TokenLedgerEntry {
        if ($tokens <= 0) {
            throw new RuntimeException('A credit must be for at least one token.');
        }

        return DB::transaction(function () use ($user, $colour, $tokens, $reason, $ref, $actorId, $meta) {
            $fresh = User::query()->lockForUpdate()->findOrFail($user->getKey());
            $entry = $this->move($fresh, $colour, $tokens, $reason, $ref, $actorId, $meta);
            $fresh->save();
            $this->syncInMemory($user, $fresh);

            return $entry;
        });
    }

    /**
     * Take tokens away outside a sale — an admin correction, say.
     */
    public function debit(
        User $user,
        string $colour,
        int $tokens,
        string $reason,
        ?string $ref = null,
        ?int $actorId = null,
        array $meta = []
    ): TokenLedgerEntry {
        if ($tokens <= 0) {
            throw new RuntimeException('A debit must be for at least one token.');
        }

        return DB::transaction(function () use ($user, $colour, $tokens, $reason, $ref, $actorId, $meta) {
            $fresh = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ((int) $fresh->{TokenColour::column($colour)} < $tokens) {
                throw new RuntimeException(sprintf('Not enough %s tokens to debit %d.', $colour, $tokens));
            }

            $entry = $this->move($fresh, $colour, -$tokens, $reason, $ref, $actorId, $meta);
            $fresh->save();
            $this->syncInMemory($user, $fresh);

            return $entry;
        });
    }

    /**
     * Recent movements, newest first.
     *
     * @return \Illuminate\Support\Collection<int,TokenLedgerEntry>
     */
    public function history(User $user, int $limit = 100)
    {
        return TokenLedgerEntry::query()
            ->where('user_id', $user->getKey())
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Does the ledger still explain the balance?
     *
     * Sums every entry per colour and compares with the column. They can only
     * drift if something wrote a balance without going through this service,
     * which is worth finding out about before a member does.
     *
     * @return array<string,array<string,int>> colour => [ledger, column]
     */
    public function reconcile(User $user): array
    {
        $sums = TokenLedgerEntry::query()
            ->where('user_id', $user->getKey())
            ->groupBy('colour')
            ->selectRaw('colour, SUM(delta) as total')
            ->pluck('total', 'colour');

        $out = [];
        foreach (TokenColour::ALL as $colour) {
            $out[$colour] = [
                'ledger' => (int) ($sums[$colour] ?? 0),
                'column' => (int) $user->{TokenColour::column($colour)},
            ];
        }

        return $out;
    }

    /**
     * Apply one delta to the locked user and write its ledger row.
     *
     * Does not save — the caller saves once, so a multi-colour spend is one
     * write and one transaction.
     */
    private function move(
        User $locked,
        string $colour,
        int $delta,
        string $reason,
        ?string $ref,
        ?int $actorId,
        array $meta
    ): TokenLedgerEntry {
        TokenColour::assertValid($colour);

        if (! in_array($reason, self::REASONS, true)) {
            throw new RuntimeException("Unknown ledger reason [{$reason}].");
        }

        $column = TokenColour::column($colour);
        $after = (int) $locked->{$column} + $delta;

        if ($after < 0) {
            throw new RuntimeException("Token balance cannot go negative on {$colour}.");
        }

        $locked->{$column} = $after;

        return TokenLedgerEntry::create([
            'user_id' => $locked->getKey(),
            'colour' => $colour,
            'delta' => $delta,
            'balance_after' => $after,
            'reason' => $reason,
            'ref' => $ref,
            'actor_id' => $actorId,
            'meta' => $meta ?: null,
        ]);
    }

    /**
     * Carry the new balances back to the caller's copy of the member.
     *
     * The locked row is a second instance. Without this the caller keeps
     * reading the balance it had before the spend, which reads as the spend
     * having silently done nothing.
     */
    private function syncInMemory(User $user, User $fresh): void
    {
        foreach (TokenColour::ALL as $colour) {
            $column = TokenColour::column($colour);
            $user->{$column} = (int) $fresh->{$column};
        }

        $user->syncOriginalAttributes(array_values(TokenColour::COLUMNS));
    }
}
