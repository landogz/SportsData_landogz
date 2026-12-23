<?php

namespace Tests\Feature\Tokens;

use App\Models\Tokens\TokenLedgerEntry;
use App\Services\Tokens\TokenLedgerService;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\Artisan;

/**
 * Balances that existed before the ledger did.
 *
 * Asked for by Eric, 2026-12-19, before the MR merges. Until every balance has
 * an entry behind it, reconcile() reports a mismatch for every pre-ledger
 * member - permanently, and in exactly the same way it would report a real
 * bug. A check that is always red is not a check.
 */
class OpeningBalancesTest extends TokensDatabaseTestCase
{
    private function runOpening(bool $write = false): int
    {
        return Artisan::call('tokens:opening-balances'.($write ? ' --write' : ''));
    }

    // -----------------------------------------------------------------
    // What it writes
    // -----------------------------------------------------------------

    public function test_a_pre_ledger_balance_gets_an_opening_entry(): void
    {
        $user = $this->member(green: 58, yellow: 20);

        $this->runOpening(write: true);

        $entries = TokenLedgerEntry::where('user_id', $user->id)
            ->where('reason', TokenLedgerService::REASON_OPENING)
            ->pluck('delta', 'colour');

        $this->assertSame(58, (int) $entries[TokenColour::GREEN]);
        $this->assertSame(20, (int) $entries[TokenColour::YELLOW]);
        $this->assertArrayNotHasKey(TokenColour::BLUE, $entries->all(), 'Nothing held, nothing to explain.');
    }

    public function test_the_balance_itself_is_never_changed(): void
    {
        $user = $this->member(green: 58, yellow: 20, blue: 5);

        $this->runOpening(write: true);

        $fresh = $user->fresh();
        $this->assertSame(58, (int) $fresh->tokens_purchased);
        $this->assertSame(20, (int) $fresh->tokens_bonus);
        $this->assertSame(5, (int) $fresh->tokens_makeup);
    }

    public function test_the_ledger_reconciles_afterwards(): void
    {
        $user = $this->member(green: 58, yellow: 20);

        $this->runOpening(write: true);

        foreach (app(TokenLedgerService::class)->reconcile($user->fresh()) as $colour => $row) {
            $this->assertSame(
                $row['column'],
                $row['ledger'],
                $colour.' must add up once an opening entry exists.'
            );
        }
    }

    // -----------------------------------------------------------------
    // What it leaves alone
    // -----------------------------------------------------------------

    public function test_running_it_twice_writes_one_entry(): void
    {
        $user = $this->member(green: 58);

        $this->runOpening(write: true);
        $this->runOpening(write: true);

        $this->assertSame(
            1,
            TokenLedgerEntry::where('user_id', $user->id)
                ->where('reason', TokenLedgerService::REASON_OPENING)
                ->count()
        );
        $this->assertSame(58, (int) $user->fresh()->tokens_purchased);
    }

    /**
     * It writes the difference, so it is still correct after real activity.
     *
     * A member who bought 40 through the ledger and held 58 is short 18 - not
     * 58, and not nothing.
     */
    public function test_it_only_covers_what_the_ledger_does_not_explain(): void
    {
        $user = $this->member(green: 18);

        app(TokenLedgerService::class)->credit(
            $user,
            TokenColour::GREEN,
            40,
            TokenLedgerService::REASON_ACQUIRE,
            'TOK-REAL'
        );

        $this->runOpening(write: true);

        $opening = TokenLedgerEntry::where('user_id', $user->fresh()->id)
            ->where('reason', TokenLedgerService::REASON_OPENING)
            ->first();

        $this->assertSame(
            18,
            $opening->delta,
            'The 40 already has an entry. Only the 18 that predates it needs one.'
        );
    }

    public function test_nothing_is_written_without_the_write_flag(): void
    {
        $user = $this->member(green: 58);

        $code = $this->runOpening(write: false);

        $this->assertSame(0, $code);
        $this->assertSame(0, TokenLedgerEntry::count(), 'A reporting run must write nothing.');
        $this->assertStringContainsString('Re-run with --write', Artisan::output());
    }

    public function test_a_member_with_nothing_gets_no_entry(): void
    {
        $this->member(green: 0);

        $this->runOpening(write: true);

        $this->assertSame(0, TokenLedgerEntry::count());
    }

    // -----------------------------------------------------------------
    // What it refuses to paper over
    // -----------------------------------------------------------------

    /**
     * A ledger ahead of the column is a real discrepancy, not an opening
     * balance, so it is reported and nothing is written for it.
     */
    public function test_a_ledger_ahead_of_the_column_is_reported_not_fixed(): void
    {
        $user = $this->member(green: 40);

        app(TokenLedgerService::class)->credit(
            $user,
            TokenColour::GREEN,
            40,
            TokenLedgerService::REASON_ACQUIRE,
            'TOK-REAL'
        );

        // Now take the balance away behind the ledger's back, as a stray
        // column write would.
        $fresh = $user->fresh();
        $fresh->tokens_purchased = 10;
        $fresh->save();

        $code = $this->runOpening(write: true);
        $output = Artisan::output();

        $this->assertSame(1, $code, 'A real discrepancy must make the run fail.');
        $this->assertStringContainsString('LEDGER says more than the column holds', $output);
        $this->assertSame(
            0,
            TokenLedgerEntry::where('user_id', $fresh->id)
                ->where('reason', TokenLedgerService::REASON_OPENING)
                ->count(),
            'Writing an opening entry here would hide the bug, not explain it.'
        );
    }
}
