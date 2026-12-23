<?php

namespace App\Support\Tokens;

use InvalidArgumentException;

/**
 * The colours of a member's token wallet.
 *
 * READ THIS BEFORE COMPARING A COLOUR TO ANYTHING.
 *
 * There are two unrelated colour vocabularies in this product and they share
 * every word. In grading (see the tokens matrix), green means a pick won and
 * blue means a prepaid pick lost. Here, green means a redeemable token and
 * blue means a reusable one. A green in a wallet and a green on an order row
 * have nothing to do with each other.
 *
 * They are kept in separate classes on purpose, with no shared base and no
 * shared constant, so that a colour from one vocabulary can never be passed
 * where the other is expected without it being obvious in the diff. This
 * codebase has already lost time to one silent vocabulary collision (WIN/W
 * against the picks grader); this is the same shape of bug waiting to happen.
 *
 * One token is one dollar. Marc's worked examples write a green balance as
 * "$28 Green" and the yellow and blue balances as bare counts, and then add
 * green to cash to reach "real dollars" — so the rate is 1:1 by definition,
 * not by configuration.
 */
final class TokenColour
{
    /** Real money. Redeemable, spendable anywhere. Column: users.tokens_purchased. */
    public const GREEN = 'green';

    /** Bonus. Not redeemable for cash, but spendable anywhere. Column: users.tokens_bonus. */
    public const YELLOW = 'yellow';

    /**
     * Reusable — what a member is replenished with after a loss.
     * Not redeemable, and NOT spendable everywhere: picks always, store only
     * on category 3 and PKG. Column: users.tokens_makeup.
     */
    public const BLUE = 'blue';

    /**
     * Spend order, most valuable first.
     *
     * This is Marc's stated order (Tokens#3, "order of use"). Note it spends
     * the member's most valuable tokens first, which is worse for the member
     * than the reverse would be. That is the spec, so it is what this does;
     * it is not an oversight to be tidied up.
     */
    public const SPEND_ORDER = [self::GREEN, self::YELLOW, self::BLUE];

    /** Every colour that is a spendable token. Purple (store points) and orange (staff remedy) are not. */
    public const ALL = [self::GREEN, self::YELLOW, self::BLUE];

    /** Which column on users holds each colour. */
    public const COLUMNS = [
        self::GREEN => 'tokens_purchased',
        self::YELLOW => 'tokens_bonus',
        self::BLUE => 'tokens_makeup',
    ];

    /** Colours that count as real money when working out what a capper may be paid. */
    public const REAL_MONEY = [self::GREEN];

    public static function assertValid(string $colour): string
    {
        if (! in_array($colour, self::ALL, true)) {
            throw new InvalidArgumentException("Unknown token colour [{$colour}].");
        }

        return $colour;
    }

    public static function column(string $colour): string
    {
        return self::COLUMNS[self::assertValid($colour)];
    }

    /** Is this colour real money for capper-compensation purposes? */
    public static function isRealMoney(string $colour): bool
    {
        return in_array(self::assertValid($colour), self::REAL_MONEY, true);
    }

    /** Human label, for admin screens. */
    public static function label(string $colour): string
    {
        return [
            self::GREEN => 'Green (real)',
            self::YELLOW => 'Yellow (bonus)',
            self::BLUE => 'Blue (reusable)',
        ][self::assertValid($colour)];
    }
}
