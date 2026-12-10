<?php

namespace Tests\Feature\Picks;

use App\Models\Picks\PicksOrder;
use App\Models\User;
use Illuminate\Support\Facades\Http;

/**
 * The Retry button on the sales ledger.
 *
 * It re-sends one sale to the Experts app and moves no money — the gateway is
 * long finished with any order that can appear as unreported. What it can
 * damage is the record of what still needs sending, which is the only reason
 * the gap is findable at all.
 *
 * The trap guarded here is the same one the settlement replay has: with
 * reporting switched off, recordPurchase answers success without sending
 * anything, because with no sale filed there is nothing to file. Taking that
 * as "reported" would clear the flag on a sale that never left the building.
 */
class PicksSalesRetryTest extends PicksDatabaseTestCase
{
    private function admin(): User
    {
        // The gate reads one property and the controller never touches the
        // user, so this needs no users table.
        $user = new User();
        $user->id = 1;
        $user->privilege = 'Admin';

        return $user;
    }

    private function member(): User
    {
        $user = new User();
        $user->id = 2;
        $user->privilege = 'User';

        return $user;
    }

    private function upstream(int $status): void
    {
        config(['picks.purchase_api_active' => true]);
        config(['picks.sdxperts_api_base' => 'https://experts.test']);
        config(['picks.storefront_signing_secret' => str_repeat('a', 64)]);

        Http::fake(['*record_purchase*' => Http::response(
            $status < 300
                ? ['status' => true, 'message' => 'Purchase recorded.']
                : ['message' => 'upstream down'],
            $status
        )]);
    }

    private function order(string $status = PicksOrder::STATUS_CAPTURED, array $meta = ['sale' => ['reported' => false]]): PicksOrder
    {
        return PicksOrder::create([
            'order_ref' => 'SD-1',
            'cart_ref' => 'CART-1',
            'member_ref' => 'm-1',
            'pick_id' => 1700,
            'purchase_type' => 'PREPAID',
            'status' => $status,
            'amount_cents' => 2500,
            'currency' => 'USD',
            'gateway' => 'authorizenet',
            'gateway_transaction_id' => 'txn-1',
            'channel' => 'card',
            'play' => 'Lakers -3.5',
            'bought_at' => now(),
            'meta' => $meta,
        ]);
    }

    private function retry(string $ref = 'SD-1')
    {
        return $this->postJson('/api/v1/picks-sales/'.$ref.'/report');
    }

    // -----------------------------------------------------------------
    // Who can press it
    // -----------------------------------------------------------------

    public function test_a_guest_cannot_press_it(): void
    {
        $this->order();

        $this->retry()->assertStatus(401);
        Http::assertNothingSent();
    }

    public function test_an_ordinary_member_cannot_press_it(): void
    {
        // The page lists every member's purchases and what they paid.
        $this->upstream(200);
        $order = $this->order();

        $this->actingAs($this->member())->retry()->assertStatus(403);

        Http::assertNothingSent();
        $this->assertFalse(data_get($order->fresh()->meta, 'sale.reported'));
    }

    // -----------------------------------------------------------------
    // The trap
    // -----------------------------------------------------------------

    public function test_it_refuses_while_upstream_reporting_is_off(): void
    {
        config(['picks.purchase_api_active' => false]);
        Http::fake();
        $order = $this->order();

        $this->actingAs($this->admin())->retry()
            ->assertStatus(409)
            ->assertJson(['status' => false]);

        Http::assertNothingSent();
        $this->assertFalse(
            data_get($order->fresh()->meta, 'sale.reported'),
            'Marking it reported here would erase the only record that it is not.'
        );
    }

    // -----------------------------------------------------------------
    // What it will and will not send
    // -----------------------------------------------------------------

    public function test_a_successful_retry_is_recorded(): void
    {
        $this->upstream(200);
        $order = $this->order();

        $this->actingAs($this->admin())->retry()
            ->assertStatus(200)
            ->assertJson(['status' => true, 'reported' => true]);

        $note = data_get($order->fresh()->meta, 'sale');
        $this->assertTrue($note['reported']);
        $this->assertTrue($note['retried']);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'record_purchase'));
    }

    public function test_a_failed_retry_stays_findable(): void
    {
        $this->upstream(500);
        $order = $this->order();

        $this->actingAs($this->admin())->retry()->assertStatus(502);

        $this->assertFalse(
            data_get($order->fresh()->meta, 'sale.reported'),
            'A failed retry must leave the sale in the list, not quietly drop it.'
        );
    }

    public function test_an_order_that_took_no_money_is_refused(): void
    {
        // Filing a sale for a declined payment would invent revenue and pay
        // commission on it.
        $this->upstream(200);
        $order = $this->order(PicksOrder::STATUS_FAILED);

        $this->actingAs($this->admin())->retry()
            ->assertStatus(422)
            ->assertJson(['status' => false]);

        Http::assertNothingSent();
    }

    public function test_a_pending_order_is_refused(): void
    {
        // Still unfinished. picks:reconcile-orders decides what happened to
        // these; reporting one as a sale would be a guess.
        $this->upstream(200);
        $this->order(PicksOrder::STATUS_PENDING);

        $this->actingAs($this->admin())->retry()->assertStatus(422);

        Http::assertNothingSent();
    }

    public function test_an_unknown_order_is_a_404(): void
    {
        $this->upstream(200);

        $this->actingAs($this->admin())->retry('SD-NOPE')->assertStatus(404);

        Http::assertNothingSent();
    }

    public function test_an_order_with_no_record_either_way_can_be_sent(): void
    {
        // The "unknown" rows — written before the flag. Upstream is idempotent
        // by order_ref, so re-sending one that did land is answered with
        // duplicate:true rather than a second sale.
        $this->upstream(200);
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['delivery' => ['analysis' => 'x']]);

        $this->actingAs($this->admin())->retry()->assertStatus(200);

        $fresh = $order->fresh();
        $this->assertTrue(data_get($fresh->meta, 'sale.reported'));
        // And the snapshot the buyer is served survives the write.
        $this->assertArrayHasKey('delivery', $fresh->meta);
    }

    // -----------------------------------------------------------------
    // The page itself
    // -----------------------------------------------------------------

    public function test_the_ledger_page_renders(): void
    {
        // A template can be broken in ways no service test touches: the view
        // calls gatesFor() on every row, builds pagination links and names a
        // route. This is the cheapest thing that would catch any of it.
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => false]]);

        $response = $this->actingAs($this->admin())->get('/picks-sales');

        $response->assertStatus(200);
        $response->assertSee('Picks Sales');
        $response->assertSee('SD-1');
        $response->assertSee('Sale not reported');
    }

    public function test_an_ordinary_member_is_sent_away_from_the_page(): void
    {
        $this->actingAs($this->member())->get('/picks-sales')->assertRedirect();
    }

    public function test_the_page_shows_every_gate_without_claiming_an_unknown_is_reported(): void
    {
        $this->order(PicksOrder::STATUS_CAPTURED, ['delivery' => ['analysis' => 'x']]);

        $response = $this->actingAs($this->admin())->get('/picks-sales');

        $response->assertStatus(200);
        $response->assertSee('unknown');
        $response->assertSee('no record either way');
    }

    public function test_the_page_warns_while_reporting_is_off(): void
    {
        // Without this banner the local pills look like an unexplained
        // problem, and Retry looks broken when it refuses.
        config(['picks.purchase_api_active' => false]);
        $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'local']]);

        $response = $this->actingAs($this->admin())->get('/picks-sales');

        $response->assertStatus(200);
        $response->assertSee('Upstream reporting is off');
        $response->assertSee('Stored, never sent');
    }

    public function test_a_retried_sale_is_marked_as_actually_sent(): void
    {
        $this->upstream(200);
        $order = $this->order(PicksOrder::STATUS_CAPTURED, ['sale' => ['reported' => true, 'mode' => 'local']]);

        $this->actingAs($this->admin())->retry()->assertStatus(200);

        $this->assertSame('upstream', data_get($order->fresh()->meta, 'sale.mode'));
    }
}
