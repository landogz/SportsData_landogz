<?php

namespace App\Services\Tokens;

use App\Support\Tokens\TokenColour;

/**
 * What a checkout would spend, worked out but not yet done.
 *
 * A plan touches nothing. It is produced by TokenSpendPlanner, shown to the
 * member ("you'll pay $68 on your card"), and only becomes real when
 * TokenLedgerService applies it. Keeping those apart is what lets the price
 * be shown and confirmed without a half-spent wallet if the member walks away.
 */
final class TokenSpendPlan
{
    /** @var array<string,int> colour => whole tokens spent */
    private array $tokens;

    private int $cardCents;

    private int $totalCents;

    /** @var array<int,array<string,mixed>> per-line allocation */
    private array $lines;

    /** @var array<int,string> lines that could not be fully paid and why */
    private array $shortfalls;

    /**
     * @param  array<string,int>  $tokens
     * @param  array<int,array<string,mixed>>  $lines
     * @param  array<int,string>  $shortfalls
     */
    public function __construct(array $tokens, int $cardCents, int $totalCents, array $lines, array $shortfalls = [])
    {
        foreach (TokenColour::ALL as $colour) {
            $this->tokens[$colour] = (int) ($tokens[$colour] ?? 0);
        }

        $this->cardCents = $cardCents;
        $this->totalCents = $totalCents;
        $this->lines = $lines;
        $this->shortfalls = $shortfalls;
    }

    public function tokens(string $colour): int
    {
        return $this->tokens[TokenColour::assertValid($colour)];
    }

    /** @return array<string,int> */
    public function allTokens(): array
    {
        return $this->tokens;
    }

    public function totalTokens(): int
    {
        return array_sum($this->tokens);
    }

    /** What the card still has to cover. Zero means the wallet paid for everything. */
    public function cardCents(): int
    {
        return $this->cardCents;
    }

    public function totalCents(): int
    {
        return $this->totalCents;
    }

    public function needsCard(): bool
    {
        return $this->cardCents > 0;
    }

    /**
     * Real dollars, in cents: card plus green.
     *
     * This is the figure that caps what cappers can be paid. Yellow and blue
     * are playbucks — the house never received money for them, so there is
     * nothing to pass on. Example 7 in Marc's rules is the case that makes
     * this visible: a $270 sale funded almost entirely by blue pays its six
     * cappers out of $11, not out of $130.
     */
    public function realMoneyCents(): int
    {
        $green = 0;
        foreach (TokenColour::REAL_MONEY as $colour) {
            $green += $this->tokens[$colour];
        }

        return $this->cardCents + ($green * 100);
    }

    /** Yellow and blue, in whole tokens — Marc's "playbucks". */
    public function playbucks(): int
    {
        $sum = 0;
        foreach ($this->tokens as $colour => $count) {
            if (! TokenColour::isRealMoney($colour)) {
                $sum += $count;
            }
        }

        return $sum;
    }

    /** @return array<int,array<string,mixed>> */
    public function lines(): array
    {
        return $this->lines;
    }

    /** @return array<int,string> */
    public function shortfalls(): array
    {
        return $this->shortfalls;
    }

    /**
     * Can this plan be carried out as it stands?
     *
     * False means some line could not be covered by any means the member has
     * — a blue-only balance against a store item blue may not buy, say. The
     * caller must not fall back to charging the difference without saying so.
     */
    public function isSatisfiable(): bool
    {
        return $this->shortfalls === [];
    }

    /** @return array<string,mixed> */
    public function toArray(): array
    {
        return [
            'tokens' => $this->tokens,
            'tokens_total' => $this->totalTokens(),
            'card_cents' => $this->cardCents,
            'total_cents' => $this->totalCents,
            'real_money_cents' => $this->realMoneyCents(),
            'lines' => $this->lines,
            'shortfalls' => $this->shortfalls,
            'satisfiable' => $this->isSatisfiable(),
        ];
    }
}
