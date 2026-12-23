<?php

namespace App\Services\Tokens;

use App\Support\Tokens\TokenColour;

/**
 * Works out which tokens pay for a cart, and what is left for the card.
 *
 * Spend order is green, then yellow, then blue (Tokens#3, "order of use").
 *
 * The one thing this does that the order alone does not describe: lines that
 * blue may NOT buy are paid first. Blue is the restricted colour — picks
 * always, store only on category 3 and PKG — so spending green on a
 * blue-eligible line while a blue-ineligible line waits can strand blue the
 * member could otherwise have used, and sends them to the card for money they
 * did not need to spend. Paying the restricted lines first is the only
 * ordering that never does that.
 *
 * On a picks-only cart every line takes blue, so the restricted pass is empty
 * and this reduces to plain green, yellow, blue — which is what Marc's worked
 * examples show.
 *
 * A member may cap a colour (see $caps) to hold some of it back - spend the
 * yellow, keep the green, say. Caps only lower what is reachable; the order
 * within what remains is unchanged, and no cap can spend a token that is not
 * there.
 *
 * Worth knowing what a cap means beyond the arithmetic: in Marc's rules the
 * mix decides the payment method and who gets paid. Cappers are compensated
 * from cash and green only, and a cart paid with yellow and blue alone is
 * treated as pre-paid. So holding green back is not a neutral preference - it
 * changes what the cappers on that sale earn.
 *
 * Nothing here writes. See TokenLedgerService::apply() for that.
 */
class TokenSpendPlanner
{
    /** One token is one dollar. */
    public const CENTS_PER_TOKEN = 100;

    /**
     * @param  array<string,int>  $balances  colour => whole tokens available
     * @param  array<int,array<string,mixed>>  $lines  each: ref, amount_cents, blue_eligible
     * @param  array<string,int|null>  $caps  colour => most the member will
     *                                        spend of it; absent or null means
     *                                        no cap. A cap never raises a
     *                                        balance, only lowers what is
     *                                        reachable.
     */
    public function plan(array $balances, array $lines, array $caps = []): TokenSpendPlan
    {
        $available = [];
        foreach (TokenColour::ALL as $colour) {
            $have = max(0, (int) ($balances[$colour] ?? 0));
            $cap = $caps[$colour] ?? null;

            // A cap is the member's own ceiling on a colour - it can only hold
            // tokens back, never conjure them. The spend order within whatever
            // is left is still Marc's: green, then yellow, then blue.
            $available[$colour] = $cap === null
                ? $have
                : min($have, max(0, (int) $cap));
        }

        $spent = array_fill_keys(TokenColour::ALL, 0);
        $allocated = [];
        $shortfalls = [];
        $cardCents = 0;
        $totalCents = 0;

        // Restricted lines first — see the class comment.
        $ordered = $this->restrictedFirst($lines);

        foreach ($ordered as $line) {
            $amount = max(0, (int) ($line['amount_cents'] ?? 0));
            $totalCents += $amount;

            $blueOk = (bool) ($line['blue_eligible'] ?? false);
            $remaining = $amount;
            $lineSpend = array_fill_keys(TokenColour::ALL, 0);

            foreach (TokenColour::SPEND_ORDER as $colour) {
                if ($remaining <= 0 || $available[$colour] <= 0) {
                    continue;
                }

                if ($colour === TokenColour::BLUE && ! $blueOk) {
                    continue;
                }

                // Tokens are whole. A line of $12.50 takes 12 tokens; the 50c
                // goes to the card rather than consuming a whole token for it.
                $wanted = intdiv($remaining, self::CENTS_PER_TOKEN);
                $take = min($wanted, $available[$colour]);

                if ($take <= 0) {
                    continue;
                }

                $available[$colour] -= $take;
                $spent[$colour] += $take;
                $lineSpend[$colour] += $take;
                $remaining -= $take * self::CENTS_PER_TOKEN;
            }

            $cardCents += $remaining;

            $allocated[] = [
                'ref' => $line['ref'] ?? null,
                'amount_cents' => $amount,
                'blue_eligible' => $blueOk,
                'tokens' => $lineSpend,
                'card_cents' => $remaining,
            ];
        }

        return new TokenSpendPlan($spent, $cardCents, $totalCents, $allocated, $shortfalls);
    }

    /**
     * The same plan, but the member may not use the card to make up a shortfall.
     *
     * Marc's example 6 is this case: the member checks out with tokens, comes
     * up short, and the question of what to do is still open. Until it is
     * answered, this reports the shortfall rather than inventing an answer.
     *
     * @param  array<string,int>  $balances
     * @param  array<int,array<string,mixed>>  $lines
     */
    public function planTokensOnly(array $balances, array $lines, array $caps = []): TokenSpendPlan
    {
        $plan = $this->plan($balances, $lines, $caps);

        if (! $plan->needsCard()) {
            return $plan;
        }

        $shortfalls = [];
        foreach ($plan->lines() as $line) {
            if (($line['card_cents'] ?? 0) > 0) {
                $shortfalls[] = sprintf(
                    'Line %s is short %s with tokens alone.',
                    (string) ($line['ref'] ?? '?'),
                    '$'.number_format($line['card_cents'] / 100, 2)
                );
            }
        }

        return new TokenSpendPlan(
            $plan->allTokens(),
            $plan->cardCents(),
            $plan->totalCents(),
            $plan->lines(),
            $shortfalls
        );
    }

    /**
     * Lines blue cannot buy, first.
     *
     * Stable within each group, so a cart's own order still decides ties and
     * the same cart always plans the same way.
     *
     * @param  array<int,array<string,mixed>>  $lines
     * @return array<int,array<string,mixed>>
     */
    private function restrictedFirst(array $lines): array
    {
        $restricted = [];
        $eligible = [];

        foreach ($lines as $line) {
            if ((bool) ($line['blue_eligible'] ?? false)) {
                $eligible[] = $line;
            } else {
                $restricted[] = $line;
            }
        }

        return array_merge($restricted, $eligible);
    }
}
