<?php

namespace Tests\Feature\Tokens;

use App\Models\MemberOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Repositories\MemberCenter\MemberCenterRepository;
use App\Services\Payments\AuthorizeNetGateway;
use App\Services\Payments\PayPalClient;
use App\Services\Tokens\TokenLedgerService;
use App\Services\Tokens\TokenPurchaseService;
use App\Support\Tokens\TokenColour;
use InvalidArgumentException;
use Mockery;
use RuntimeException;

/**
 * Buying tokens with a card.
 *
 * The point of every test here is one rule: no capture, no tokens. A balance
 * is money - Green counts toward what a capper is paid - so a path that
 * credits without charging mints it.
 */
class TokenPurchaseServiceTest extends TokensDatabaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config(['member_center.token_packs' => [
            ['code' => 'tok_25', 'name' => 'Starter Pack', 'tokens' => 25, 'bonus' => 0, 'price' => 25],
            ['code' => 'tok_60', 'name' => 'Value Pack', 'tokens' => 50, 'bonus' => 10, 'price' => 50],
        ]]);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /**
     * @param  array<string, mixed>  $result
     */
    private function service(array $result = [], bool $ready = true, bool $expectCharge = true): TokenPurchaseService
    {
        $gateway = Mockery::mock(AuthorizeNetGateway::class);
        $gateway->shouldReceive('isReady')->andReturn($ready);

        $charge = $gateway->shouldReceive('charge');
        $expectCharge ? $charge->once() : $charge->never();

        // Lets one test see what had been written by the time the card was
        // touched, without a second gateway mock.
        $charge->andReturnUsing(function () use ($result) {
            if ($this->observeChargeTime) {
                $this->chargeTimeOrder = $this->lastOrder;
            }

            return array_merge([
            'ok' => true,
            'status' => 'captured',
            'transaction_id' => '80012345678',
            'auth_code' => 'ABC123',
            'response_code' => '1',
            'message' => 'Approved',
            'card_last4' => '1111',
                'card_brand' => 'Visa',
                'raw' => [],
            ], $result);
        });

        $repository = Mockery::mock(MemberCenterRepository::class);
        $repository->shouldReceive('createOrder')->andReturnUsing(function (array $data) {
            // What the row looked like when it was FIRST written. The card
            // path now writes it pending before charging, so this is the
            // pending row; $this->settledOrder is what it became.
            $this->lastOrder = $data;

            // The repository is typed to return a MemberOrder; nothing is
            // written, since the order row is not what these tests are about.
            // save() is intercepted so the settle step can be observed
            // without a database.
            $order = new class() extends MemberOrder
            {
                /** @var callable|null */
                public $onSave = null;

                public function save(array $options = [])
                {
                    if ($this->onSave !== null) {
                        ($this->onSave)($this->getAttributes());
                    }

                    return true;
                }
            };

            $order->forceFill($data + ['id' => 9001]);
            // Eloquent's update() returns false without saving when exists is
            // false, and a real createOrder() returns a saved row. Without
            // this the settle step would silently do nothing here while
            // working in production - the test would be lying, not the code.
            $order->exists = true;
            $order->onSave = function (array $attributes) {
                // meta has an array cast, so getAttributes() hands it back
                // JSON-encoded. Decoded here so the assertions read it the
                // way the rest of the app does.
                if (isset($attributes['meta']) && is_string($attributes['meta'])) {
                    $attributes['meta'] = json_decode($attributes['meta'], true) ?: [];
                }

                $this->settledOrder = $attributes;
            };

            return $order;
        });

        return new TokenPurchaseService(
            $gateway,
            app(TokenLedgerService::class),
            $repository,
            // These tests are about the card path; the PayPal client is never
            // reached, and a mock that would fail loudly proves it.
            Mockery::mock(PayPalClient::class)
        );
    }

    /** What had been written when charge() ran, for the ordering test. */
    /** @var array<string, mixed>|null */
    private $chargeTimeOrder = null;

    private bool $observeChargeTime = false;

    /** What the order row became after the charge settled it. */
    /** @var array<string, mixed>|null */
    private $settledOrder = null;

    /** @var array<string, mixed>|null */
    private $lastOrder = null;

    public function test_a_successful_charge_credits_green_and_yellow(): void
    {
        $user = $this->member();

        $out = $this->service()->purchase($user, 'tok_60', 'DESC', 'VALUE');

        $this->assertSame(50, (int) $user->fresh()->tokens_purchased);
        $this->assertSame(10, (int) $user->fresh()->tokens_bonus);
        $this->assertSame(0, (int) $user->fresh()->tokens_makeup);
        $this->assertSame(5000, $out['amount_cents']);
        $this->assertSame('80012345678', $out['transaction_id']);
    }

    public function test_a_declined_card_credits_nothing(): void
    {
        $user = $this->member();

        $service = $this->service([
            'ok' => false,
            'status' => 'declined',
            'transaction_id' => null,
            'message' => 'This transaction has been declined.',
        ]);

        try {
            $service->purchase($user, 'tok_60', 'DESC', 'VALUE');
            $this->fail('A declined card should not have been accepted.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('declined', strtolower($e->getMessage()));
        }

        $this->assertSame(0, (int) $user->fresh()->tokens_purchased);
        $this->assertSame(0, (int) $user->fresh()->tokens_bonus);
        $this->assertSame(0, TokenLedgerEntry::query()->count(), 'A refused card must leave no ledger entry.');
    }

    public function test_it_refuses_when_the_gateway_is_switched_off(): void
    {
        $user = $this->member();

        // Never falls back to a free grant - that was the original hole.
        $this->expectException(RuntimeException::class);

        try {
            $this->service([], false, false)->purchase($user, 'tok_60', 'DESC', 'VALUE');
        } finally {
            $this->assertSame(0, (int) $user->fresh()->tokens_purchased);
        }
    }

    public function test_an_unknown_pack_is_refused_before_any_charge(): void
    {
        $user = $this->member();

        $this->expectException(InvalidArgumentException::class);

        $this->service([], true, false)->purchase($user, 'tok_nope', 'DESC', 'VALUE');
    }

    public function test_the_price_comes_from_config_not_the_caller(): void
    {
        $user = $this->member();

        $out = $this->service()->purchase($user, 'tok_25', 'DESC', 'VALUE');

        // Starter is $25 in config; nothing the browser sends can change it.
        $this->assertSame(2500, $out['amount_cents']);
        $this->assertSame(25, (int) $user->fresh()->tokens_purchased);
    }

    public function test_the_acquisition_is_recorded_in_the_ledger(): void
    {
        $user = $this->member();

        $this->service()->purchase($user, 'tok_60', 'DESC', 'VALUE');

        $entries = TokenLedgerEntry::query()->orderBy('id')->get();

        $this->assertCount(2, $entries);
        $this->assertSame(TokenColour::GREEN, $entries[0]->colour);
        $this->assertSame(50, $entries[0]->delta);
        $this->assertSame(TokenLedgerService::REASON_ACQUIRE, $entries[0]->reason);
        $this->assertSame(TokenColour::YELLOW, $entries[1]->colour);
        $this->assertSame(10, $entries[1]->delta);

        // Both sides of the buy share the order ref, so a purchase can be
        // traced from the ledger back to the charge that paid for it.
        $this->assertSame($entries[0]->ref, $entries[1]->ref);
        $this->assertStringStartsWith('TOK-', (string) $entries[0]->ref);
    }

    public function test_a_pack_with_no_bonus_writes_only_a_green_entry(): void
    {
        $user = $this->member();

        $this->service()->purchase($user, 'tok_25', 'DESC', 'VALUE');

        $this->assertSame(1, TokenLedgerEntry::query()->count());
        $this->assertSame(TokenColour::GREEN, TokenLedgerEntry::query()->first()->colour);
    }

    public function test_the_balance_reconciles_with_the_ledger_after_a_buy(): void
    {
        $user = $this->member();

        $this->service()->purchase($user, 'tok_60', 'DESC', 'VALUE');

        // The old path wrote the columns directly and skipped the ledger, so
        // reconcile() reported a mismatch for anyone who had ever bought.
        $report = app(TokenLedgerService::class)->reconcile($user->fresh());

        foreach ($report as $colour => $pair) {
            $this->assertSame(
                $pair['column'],
                $pair['ledger'],
                "Balance and ledger disagree on {$colour} after a purchase."
            );
        }

        $this->assertSame(50, $report[TokenColour::GREEN]['ledger']);
        $this->assertSame(10, $report[TokenColour::YELLOW]['ledger']);
    }

    public function test_the_order_records_the_transaction_and_the_card(): void
    {
        $user = $this->member();

        $this->service()->purchase($user, 'tok_60', 'DESC', 'VALUE');

        $this->assertSame('token', $this->lastOrder['kind']);

        // Written pending BEFORE the card is charged, then settled to paid.
        // Eric, 2026-12-19: it used to be created only after a successful
        // charge, so a failure in between left a charged card with no row.
        $this->assertSame('pending', $this->lastOrder['status']);
        $this->assertSame('paid', $this->settledOrder['status'] ?? null);
        $this->assertSame(50.0, (float) $this->lastOrder['amount']);

        // The pending row already names the member, the pack and the
        // reference - which is the whole point of writing it first. What it
        // cannot know yet is what the gateway said.
        $this->assertSame('authorizenet', $this->lastOrder['meta']['gateway']);
        $this->assertSame('tok_60', $this->lastOrder['plan_code']);
        $this->assertArrayHasKey('order_ref', $this->lastOrder['meta']);
        $this->assertArrayNotHasKey('transaction_id', $this->lastOrder['meta']);

        // The card details arrive with the settle.
        $settled = $this->settledOrder['meta'] ?? [];
        $this->assertSame('80012345678', $settled['transaction_id'] ?? null);
        $this->assertSame('Visa', $settled['card_brand'] ?? null);
        $this->assertSame('1111', $settled['card_last4'] ?? null);
    }

    /**
     * The free grant is gone, not merely guarded.
     *
     * MemberCenterService::buyTokens() credited a pack and wrote the order
     * paid without charging anything, so any signed-in member could mint
     * spendable balance - and green counts toward what a capper is paid. It
     * was first replaced with a throwing stub; main then removed it outright,
     * which is the stronger answer, so this asserts absence rather than a
     * thrown exception.
     *
     * Kept as a test because the failure mode is somebody re-adding a
     * convenience method of that name, and nothing else would notice.
     */
    public function test_the_old_free_grant_path_is_gone(): void
    {
        $this->assertFalse(
            method_exists(\App\Services\MemberCenter\MemberCenterService::class, 'buyTokens'),
            'MemberCenterService::buyTokens() grants tokens without payment and must not exist. '
            .'Buying goes through TokenPurchaseService (card) or createTokenOrder + captureOrder (PayPal).'
        );
    }

    /** Every paid path must credit through the ledger, never a raw column write. */
    public function test_the_member_service_never_writes_a_balance_directly(): void
    {
        $source = file_get_contents(app_path('Services/MemberCenter/MemberCenterService.php'));

        foreach (['tokens_purchased', 'tokens_bonus', 'tokens_makeup'] as $column) {
            $this->assertStringNotContainsString(
                "increment('".$column."'",
                $source,
                $column.' is being incremented directly. Credit through TokenLedgerService '
                .'or reconcile() can no longer explain the balance.'
            );
            $this->assertStringNotContainsString(
                "decrement('".$column."'",
                $source,
                $column.' is being decremented directly. Debit through TokenLedgerService instead.'
            );
        }
    }

    // -----------------------------------------------------------------
    // The order exists before the card is charged
    //
    // Raised by Eric, 2026-12-19: the charge ran first and the order was
    // created only on success. A failure in between left a charged card with
    // no row naming the member, the pack or the reference - nothing to trace
    // and nothing to refund against.
    // -----------------------------------------------------------------

    public function test_the_order_is_written_before_the_gateway_is_called(): void
    {
        $user = $this->member();

        // lastOrder is captured by the repository mock the moment a row is
        // written, and the charge mock records what it saw. If the row were
        // still created after the charge, this would be null.
        $this->chargeTimeOrder = null;
        $this->observeChargeTime = true;

        $this->service()->purchase($user, 'tok_60', 'DESC', 'VALUE');

        $seenAtChargeTime = $this->chargeTimeOrder;

        $this->assertNotNull(
            $seenAtChargeTime,
            'There must already be a row when the gateway is called. Written afterwards, '
            .'a charge that succeeds while the save fails leaves money with no record.'
        );
        $this->assertSame('pending', $seenAtChargeTime['status']);
        $this->assertSame($user->id, $seenAtChargeTime['user_id']);
        $this->assertSame('tok_60', $seenAtChargeTime['plan_code']);
    }

    /** A declined card closes the row rather than leaving litter behind. */
    public function test_a_declined_card_marks_the_pending_order_failed(): void
    {
        $user = $this->member();

        try {
            $this->service(['ok' => false, 'status' => 'declined', 'response_code' => '2', 'message' => 'Declined', 'transaction_id' => null])->purchase($user, 'tok_60', 'DESC', 'VALUE');
            $this->fail('A declined card must throw.');
        } catch (RuntimeException $e) {
            // Expected.
        }

        $this->assertSame('pending', $this->lastOrder['status'], 'Written pending first.');
        $this->assertSame('failed', $this->settledOrder['status'] ?? null, 'Then closed.');
    }

    /**
     * An unresolved outcome is NOT closed.
     *
     * A timeout may still have taken the money, so the row stays pending with
     * the reason on it - the same distinction the picks checkout makes.
     */
    public function test_an_unresolved_charge_leaves_the_order_pending(): void
    {
        $user = $this->member();

        try {
            $this->service([
                'ok' => false,
                'status' => 'unreachable',
                'transaction_id' => null,
                'auth_code' => null,
                'response_code' => null,
                'message' => 'We could not reach the card network. Please try again.',
                'card_last4' => null,
                'card_brand' => null,
            ])->purchase($user, 'tok_60', 'DESC', 'VALUE');
            $this->fail('An unresolved charge must throw.');
        } catch (RuntimeException $e) {
            // Expected.
        }

        $this->assertSame(
            'pending',
            $this->settledOrder['status'] ?? null,
            'A timeout may have taken the money. Closing it would hide that.'
        );
        $this->assertSame('unreachable', $this->settledOrder['meta']['gateway_status'] ?? null);
    }

    /** No tokens are credited on any of those paths. */
    public function test_a_failed_charge_credits_nothing(): void
    {
        $user = $this->member();
        $before = (int) $user->fresh()->tokens_purchased;

        try {
            $this->service(['ok' => false, 'status' => 'declined', 'response_code' => '2', 'message' => 'Declined', 'transaction_id' => null])->purchase($user, 'tok_60', 'DESC', 'VALUE');
        } catch (RuntimeException $e) {
            // Expected.
        }

        $this->assertSame($before, (int) $user->fresh()->tokens_purchased);
    }
}
