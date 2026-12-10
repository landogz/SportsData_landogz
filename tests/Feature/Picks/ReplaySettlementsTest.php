<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;

/**
 * Re-sending settlements the Experts app never received.
 *
 * Nothing here moves money — the gateway is already finished by the time a
 * row reaches this command. What is at stake is the upstream ledger that
 * capper share is computed from, and the record of which orders still need
 * sending. Both are easy to destroy quietly, which is what most of these
 * tests are about.
 */
class ReplaySettlementsTest extends PicksDatabaseTestCase
{
    private function upstream(int $status): void
    {
        config(['picks.purchase_api_active' => true]);
        config(['picks.sdxperts_api_base' => 'https://experts.test']);
        config(['picks.storefront_signing_secret' => str_repeat('a', 64)]);

        Http::fake(['*settle_purchase*' => Http::response(
            $status < 300 ? ['status' => true, 'message' => 'reported'] : ['message' => 'upstream down'],
            $status
        )]);
    }

    /** A settled order, with the note picks:collect-paw would have left on it. */
    private function settled(string $ref, string $status, array $note = []): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => $ref,
            'cart_ref' => 'CART-'.$ref,
            'member_ref' => 'm-1',
            'pick_id' => 1,
            'purchase_type' => 'PAW',
            'status' => $status,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => 'txn-'.$ref,
            'channel' => 'card',
            'bought_at' => now(),
            'meta' => ['settled' => array_merge([
                'verdict' => $status === PicksOrder::STATUS_CAPTURED ? 'capture' : 'void',
                'outcome' => $status === PicksOrder::STATUS_CAPTURED ? 'WIN' : 'LOSS',
                'reported' => false,
                'report_message' => 'connection timed out',
            ], $note)],
        ]);
    }

    /**
     * Run the command and keep what it printed.
     *
     * The output matters to these tests, not just the exit code: several of
     * them assert that nothing was sent, and "nothing was sent" is also true
     * of a command that refused to start. The summary line is what tells the
     * two apart.
     */
    private function replay(array $options = []): int
    {
        $code = Artisan::call('picks:replay-settlements', $options);
        $this->output = Artisan::output();

        return $code;
    }

    private string $output = '';

    private function assertSawNothingWaiting(): void
    {
        $this->assertStringContainsString(
            'nothing waiting',
            $this->output,
            'The command should have run and found no candidates. Output was: '.$this->output
        );
    }

    // -----------------------------------------------------------------
    // The guard
    // -----------------------------------------------------------------

    /**
     * The one that makes this command safe to own.
     *
     * settlePurchase() answers success when reporting is off, because with no
     * sale filed there is nothing to settle. A replay reads success as
     * "reported" and clears the flag — so running it in that state would mark
     * the entire backlog done without sending a byte, and the only record of
     * what still needed sending would be gone.
     */
    public function test_it_refuses_to_run_while_upstream_reporting_is_off(): void
    {
        config(['picks.purchase_api_active' => false]);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);

        $this->assertSame(1, $this->replay(), 'It must exit non-zero rather than appear to succeed.');
        $this->assertFalse(
            data_get($order->fresh()->meta, 'settled.reported'),
            'The backlog must survive a run made with reporting off.'
        );
    }

    public function test_a_dry_run_still_works_with_reporting_off(): void
    {
        // Listing what is waiting is the whole value of the command in that
        // state, and it sends nothing, so it stays allowed.
        config(['picks.purchase_api_active' => false]);
        Http::fake();
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);

        $this->replay(['--dry-run' => true]);

        Http::assertNothingSent();
        // It has to have got as far as the order, or this test would also
        // pass against a command that refused to start.
        $this->assertStringContainsString('[dry run] SD-1 → SETTLED', $this->output);
        $this->assertFalse(data_get($order->fresh()->meta, 'settled.reported'));
    }

    // -----------------------------------------------------------------
    // What it sends
    // -----------------------------------------------------------------

    public function test_a_captured_order_reports_as_settled(): void
    {
        $this->upstream(200);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);

        $this->assertSame(0, $this->replay());

        Http::assertSent(function ($request) {
            $body = json_decode($request->body(), true);

            return str_contains($request->url(), 'settle_purchase')
                && $body['order_ref'] === 'SD-1'
                && $body['status'] === 'SETTLED'
                && $body['replay'] === true;
        });

        $this->assertTrue(data_get($order->fresh()->meta, 'settled.reported'));
    }

    public function test_a_voided_order_reports_as_void(): void
    {
        $this->upstream(200);
        $this->settled('SD-2', PicksOrder::STATUS_VOIDED);

        $this->replay();

        Http::assertSent(fn ($r) => json_decode($r->body(), true)['status'] === 'VOID');
    }

    public function test_success_resets_the_counter_and_keeps_what_was_already_recorded(): void
    {
        $this->upstream(200);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED, ['replay_failures' => 3]);

        $this->replay();
        $note = data_get($order->fresh()->meta, 'settled');

        $this->assertTrue($note['reported']);
        $this->assertSame(0, $note['replay_failures']);
        $this->assertNotEmpty($note['replayed_at']);
        // The merge must not blow away the collector's own findings.
        $this->assertSame('WIN', $note['outcome']);
        $this->assertSame('capture', $note['verdict']);
    }

    // -----------------------------------------------------------------
    // What it leaves alone
    // -----------------------------------------------------------------

    public function test_an_already_reported_order_is_not_sent_again(): void
    {
        $this->upstream(200);
        $this->settled('SD-1', PicksOrder::STATUS_CAPTURED, ['reported' => true]);

        $this->replay();

        Http::assertNothingSent();
        $this->assertSawNothingWaiting();
    }

    public function test_an_unsettled_hold_is_not_reported(): void
    {
        // Still authorized: the gateway has not finished with it, so there is
        // no settlement to report. That is the collector's job, not this one's.
        $this->upstream(200);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);
        $order->update(['status' => PicksOrder::STATUS_AUTHORIZED]);

        $this->replay();

        Http::assertNothingSent();
        $this->assertSawNothingWaiting();
    }

    public function test_an_order_that_predates_reporting_is_left_alone(): void
    {
        // No settled note at all. Replaying it would file sales upstream
        // that nobody is expecting.
        $this->upstream(200);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);
        $order->update(['meta' => []]);

        $this->replay();

        Http::assertNothingSent();
        $this->assertSawNothingWaiting();
    }

    /**
     * The order says one thing and the collector's note says another, so one
     * of them is wrong about whether money moved. Upstream answers 409 to
     * SETTLED -> VOID either way; sending anything here makes it worse.
     */
    public function test_a_verdict_that_disagrees_with_the_status_is_skipped(): void
    {
        $this->upstream(200);
        $this->settled('SD-1', PicksOrder::STATUS_CAPTURED, ['verdict' => 'void']);

        $this->assertSame(1, $this->replay(), 'A skip must exit non-zero so a person looks at it.');
        Http::assertNothingSent();
    }

    // -----------------------------------------------------------------
    // Failure and parking
    // -----------------------------------------------------------------

    public function test_a_failure_is_counted_without_clearing_the_flag(): void
    {
        $this->upstream(500);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);

        $this->assertSame(1, $this->replay());
        $note = data_get($order->fresh()->meta, 'settled');

        $this->assertFalse($note['reported'], 'A failed replay must stay in the backlog.');
        $this->assertSame(1, $note['replay_failures']);
    }

    public function test_repeated_failures_park_the_order(): void
    {
        $this->upstream(500);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED, ['replay_failures' => 4]);

        $this->replay();
        $this->assertSame(5, data_get($order->fresh()->meta, 'settled.replay_failures'));

        // Parked: it stops consuming runs and starts being visible.
        Http::fake(['*settle_purchase*' => Http::response([], 500)]);
        $this->replay();
        Http::assertNothingSent();
        $this->assertSawNothingWaiting();
    }

    public function test_include_parked_picks_it_back_up(): void
    {
        $this->upstream(200);
        $order = $this->settled('SD-1', PicksOrder::STATUS_CAPTURED, ['replay_failures' => 9]);

        $this->replay(['--include-parked' => true]);

        Http::assertSent(fn ($r) => str_contains($r->url(), 'settle_purchase'));
        $this->assertTrue(data_get($order->fresh()->meta, 'settled.reported'));
    }

    // -----------------------------------------------------------------
    // Targeting
    // -----------------------------------------------------------------

    public function test_order_targets_exactly_one(): void
    {
        $this->upstream(200);
        $this->settled('SD-1', PicksOrder::STATUS_CAPTURED);
        $other = $this->settled('SD-2', PicksOrder::STATUS_CAPTURED);

        $this->replay(['--order' => 'SD-1']);

        Http::assertSentCount(1);
        $this->assertFalse(data_get($other->fresh()->meta, 'settled.reported'));
    }

    public function test_nothing_waiting_is_a_clean_exit(): void
    {
        $this->upstream(200);

        $this->assertSame(0, $this->replay());
        Http::assertNothingSent();
        $this->assertSawNothingWaiting();
    }
}
