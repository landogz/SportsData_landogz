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
        $charge->andReturn(array_merge([
            'ok' => true,
            'status' => 'captured',
            'transaction_id' => '80012345678',
            'auth_code' => 'ABC123',
            'response_code' => '1',
            'message' => 'Approved',
            'card_last4' => '1111',
            'card_brand' => 'Visa',
            'raw' => [],
        ], $result));

        $repository = Mockery::mock(MemberCenterRepository::class);
        $repository->shouldReceive('createOrder')->andReturnUsing(function (array $data) {
            $this->lastOrder = $data;

            // The repository is typed to return a MemberOrder; nothing is
            // written, since the order row is not what these tests are about.
            return (new MemberOrder())->forceFill($data + ['id' => 9001]);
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
        $this->assertSame('paid', $this->lastOrder['status']);
        $this->assertSame(50.0, (float) $this->lastOrder['amount']);
        $this->assertSame('authorizenet', $this->lastOrder['meta']['gateway']);
        $this->assertSame('80012345678', $this->lastOrder['meta']['transaction_id']);
        $this->assertSame('Visa', $this->lastOrder['meta']['card_brand']);
        $this->assertSame('1111', $this->lastOrder['meta']['card_last4']);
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
}
