<?php

namespace Tests\Feature\Tokens;

use App\Models\Tokens\TokenLedgerEntry;
use App\Services\Tokens\TokenLedgerService;
use App\Services\Tokens\TokenSpendPlanner;
use App\Support\Tokens\TokenColour;
use RuntimeException;

class TokenLedgerServiceTest extends TokensDatabaseTestCase
{
    private TokenLedgerService $ledger;

    private TokenSpendPlanner $planner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->ledger = new TokenLedgerService();
        $this->planner = new TokenSpendPlanner();
    }

    private function picks(array $dollars): array
    {
        $lines = [];
        foreach ($dollars as $i => $d) {
            $lines[] = ['ref' => 'P'.($i + 1), 'amount_cents' => $d * 100, 'blue_eligible' => true];
        }

        return $lines;
    }

    public function test_balances_read_the_three_columns(): void
    {
        $user = $this->member(28, 10, 4);

        $this->assertSame([
            TokenColour::GREEN => 28,
            TokenColour::YELLOW => 10,
            TokenColour::BLUE => 4,
        ], $this->ledger->balances($user));
    }

    public function test_applying_a_plan_moves_every_colour_it_spends(): void
    {
        $user = $this->member(28, 10, 4);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([25, 50, 15, 20]));

        $this->ledger->apply($user, $plan, 'CART-1');

        $this->assertSame(0, (int) $user->fresh()->tokens_purchased);
        $this->assertSame(0, (int) $user->fresh()->tokens_bonus);
        $this->assertSame(0, (int) $user->fresh()->tokens_makeup);
    }

    public function test_the_callers_copy_of_the_member_sees_the_new_balance(): void
    {
        $user = $this->member(50, 0, 0);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([20]));

        $this->ledger->apply($user, $plan, 'CART-2');

        // Not $user->fresh() — the instance the caller is holding.
        $this->assertSame(30, (int) $user->tokens_purchased, 'a stale copy reads as the spend having done nothing');
    }

    public function test_every_colour_spent_leaves_a_ledger_row(): void
    {
        $user = $this->member(28, 10, 4);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([110]));

        $this->ledger->apply($user, $plan, 'CART-3');

        // Ordered explicitly: an unordered select has no promised order, so
        // asserting on one tests whatever the driver happened to do.
        $rows = TokenLedgerEntry::query()->where('user_id', $user->id)->orderBy('id')->get();
        $this->assertCount(3, $rows, 'green, yellow and blue each move');
        $this->assertSame([-28, -10, -4], $rows->pluck('delta')->all());
        $this->assertTrue($rows->every(fn ($r) => $r->reason === TokenLedgerService::REASON_SPEND));
        $this->assertTrue($rows->every(fn ($r) => $r->ref === 'CART-3'));
    }

    public function test_a_colour_that_was_not_spent_leaves_no_row(): void
    {
        $user = $this->member(50, 10, 10);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([20]));

        $this->ledger->apply($user, $plan, 'CART-4');

        $rows = TokenLedgerEntry::query()->where('user_id', $user->id)->get();
        $this->assertCount(1, $rows);
        $this->assertSame(TokenColour::GREEN, $rows->first()->colour);
    }

    public function test_balance_after_records_what_the_balance_became(): void
    {
        $user = $this->member(50, 0, 0);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([20]));

        $this->ledger->apply($user, $plan, 'CART-5');

        $this->assertSame(30, (int) TokenLedgerEntry::query()->first()->balance_after);
    }

    public function test_a_plan_the_member_can_no_longer_afford_is_refused(): void
    {
        $user = $this->member(50, 0, 0);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([40]));

        // They spend elsewhere before confirming.
        $user->forceFill(['tokens_purchased' => 10])->save();

        $this->expectException(RuntimeException::class);
        $this->ledger->apply($user, $plan, 'CART-6');
    }

    public function test_a_refused_plan_moves_nothing_at_all(): void
    {
        $user = $this->member(50, 20, 0);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([70]));

        $user->forceFill(['tokens_purchased' => 1])->save();

        try {
            $this->ledger->apply($user, $plan, 'CART-7');
        } catch (RuntimeException $e) {
            // expected
        }

        $this->assertSame(1, (int) $user->fresh()->tokens_purchased);
        $this->assertSame(20, (int) $user->fresh()->tokens_bonus, 'yellow is untouched, not half-spent');
        $this->assertSame(0, TokenLedgerEntry::query()->count(), 'and nothing was written down');
    }

    public function test_a_plan_that_spends_nothing_writes_nothing(): void
    {
        $user = $this->member(0, 0, 0);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([25]));

        $this->assertSame([], $this->ledger->apply($user, $plan, 'CART-8'));
        $this->assertSame(0, TokenLedgerEntry::query()->count());
    }

    public function test_crediting_adds_tokens_and_records_why(): void
    {
        $user = $this->member(0, 0, 0);

        $this->ledger->credit($user, TokenColour::BLUE, 35, TokenLedgerService::REASON_REPLENISH, 'ORD-9');

        $this->assertSame(35, (int) $user->fresh()->tokens_makeup);
        $entry = TokenLedgerEntry::query()->first();
        $this->assertSame(35, $entry->delta);
        $this->assertSame(TokenLedgerService::REASON_REPLENISH, $entry->reason);
        $this->assertSame('ORD-9', $entry->ref);
    }

    public function test_a_credit_of_zero_is_refused(): void
    {
        $this->expectException(RuntimeException::class);
        $this->ledger->credit($this->member(), TokenColour::GREEN, 0, TokenLedgerService::REASON_ACQUIRE);
    }

    public function test_a_debit_cannot_take_more_than_is_there(): void
    {
        $user = $this->member(5, 0, 0);

        $this->expectException(RuntimeException::class);
        $this->ledger->debit($user, TokenColour::GREEN, 6, TokenLedgerService::REASON_ADJUST);
    }

    public function test_a_balance_cannot_be_driven_negative(): void
    {
        $user = $this->member(5, 0, 0);

        try {
            $this->ledger->debit($user, TokenColour::GREEN, 6, TokenLedgerService::REASON_ADJUST);
        } catch (RuntimeException $e) {
            // expected
        }

        $this->assertSame(5, (int) $user->fresh()->tokens_purchased);
    }

    public function test_an_unknown_reason_is_refused(): void
    {
        $this->expectException(RuntimeException::class);
        $this->ledger->credit($this->member(), TokenColour::GREEN, 5, 'whatever');
    }

    public function test_an_unknown_colour_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->ledger->credit($this->member(), 'purple', 5, TokenLedgerService::REASON_ACQUIRE);
    }

    public function test_an_admin_adjustment_records_who_made_it(): void
    {
        $user = $this->member(0, 0, 0);

        $this->ledger->credit($user, TokenColour::GREEN, 10, TokenLedgerService::REASON_ADJUST, null, 77, ['why' => 'goodwill']);

        $entry = TokenLedgerEntry::query()->first();
        $this->assertSame(77, $entry->actor_id);
        $this->assertSame(['why' => 'goodwill'], $entry->meta);
    }

    public function test_history_comes_back_newest_first(): void
    {
        $user = $this->member(0, 0, 0);
        $this->ledger->credit($user, TokenColour::GREEN, 5, TokenLedgerService::REASON_ACQUIRE, 'A');
        $this->ledger->credit($user, TokenColour::GREEN, 5, TokenLedgerService::REASON_ACQUIRE, 'B');

        $this->assertSame(['B', 'A'], $this->ledger->history($user)->pluck('ref')->all());
    }

    public function test_one_members_history_does_not_show_anothers(): void
    {
        $a = $this->member(0, 0, 0);
        $b = $this->member(0, 0, 0);
        $this->ledger->credit($a, TokenColour::GREEN, 5, TokenLedgerService::REASON_ACQUIRE, 'MINE');
        $this->ledger->credit($b, TokenColour::GREEN, 5, TokenLedgerService::REASON_ACQUIRE, 'THEIRS');

        $this->assertSame(['MINE'], $this->ledger->history($a)->pluck('ref')->all());
    }

    public function test_reconcile_agrees_when_everything_went_through_the_service(): void
    {
        $user = $this->member(0, 0, 0);
        $this->ledger->credit($user, TokenColour::GREEN, 50, TokenLedgerService::REASON_ACQUIRE);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([20]));
        $this->ledger->apply($user, $plan, 'CART-R');

        $check = $this->ledger->reconcile($user->fresh());
        $this->assertSame(30, $check[TokenColour::GREEN]['ledger']);
        $this->assertSame(30, $check[TokenColour::GREEN]['column']);
    }

    public function test_reconcile_shows_the_gap_when_something_wrote_a_balance_behind_its_back(): void
    {
        $user = $this->member(0, 0, 0);
        $this->ledger->credit($user, TokenColour::GREEN, 50, TokenLedgerService::REASON_ACQUIRE);

        // Exactly what this check exists to catch.
        $user->forceFill(['tokens_purchased' => 999])->save();

        $check = $this->ledger->reconcile($user->fresh());
        $this->assertSame(50, $check[TokenColour::GREEN]['ledger']);
        $this->assertSame(999, $check[TokenColour::GREEN]['column']);
        $this->assertNotSame($check[TokenColour::GREEN]['ledger'], $check[TokenColour::GREEN]['column']);
    }

    public function test_marcs_example_1_end_to_end_through_the_wallet(): void
    {
        $user = $this->member(28, 10, 4);
        $plan = $this->planner->plan($this->ledger->balances($user), $this->picks([25, 50, 15, 20]));

        $this->assertSame(6800, $plan->cardCents(), '$68 to the card');
        $this->ledger->apply($user, $plan, 'CART-EX1');

        $this->assertSame(0, $user->fresh()->tokensTotal(), 'the wallet is emptied');
        $this->assertSame(42, (int) TokenLedgerEntry::query()->sum('delta') * -1, '42 tokens left the wallet');
    }
}
