<?php

namespace Tests\Feature\Tokens;

use App\Models\MemberOrder;
use App\Models\Tokens\TokenLedgerEntry;
use App\Models\User;
use App\Services\MemberCenter\MemberCenterService;
use App\Support\Tokens\TokenColour;
use Illuminate\Support\Facades\Schema;
use Mockery;

/**
 * The PayPal member-order path, credited through the ledger.
 *
 * This path arrived from main, where it credited with
 * $user->increment('tokens_purchased', ...) and wrote no ledger row at all.
 * Run alongside the picks spend path - which does write rows - that leaves
 * TokenLedgerService::reconcile() permanently out of balance for every
 * buyer, and once that is normal a genuine discrepancy is invisible.
 *
 * These tests pin the fix: capture credits through the ledger, a refund
 * debits through it, and a member who already spent the tokens is recorded
 * as a shortfall rather than driven negative.
 */
class MemberOrderLedgerTest extends TokensDatabaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::connection(self::CONNECTION)->create('member_orders', function ($table) {
            $table->bigIncrements('id');
            $table->uuid('uuid')->unique();
            $table->unsignedBigInteger('user_id');
            $table->string('kind')->default('token');
            $table->string('plan_code')->nullable();
            $table->string('label')->nullable();
            $table->decimal('amount', 10, 2)->default(0);
            $table->string('status')->default('pending');
            $table->text('meta')->nullable();
            $table->timestamps();
        });
    }

    private function service(): MemberCenterService
    {
        // Only the ledger is real. The rest is wiring this path never reaches.
        return new MemberCenterService(
            app(\App\Repositories\MemberCenter\MemberCenterRepository::class),
            Mockery::mock(\App\Services\MemberAccess\MemberAccessService::class),
            Mockery::mock(\App\Repositories\Insidescore\Checkout\CheckoutOrderRepository::class),
            // Real client on purpose: the webhook path only calls
            // captureIds(), which reads the payload and makes no HTTP call.
            app(\App\Services\Payments\PayPalClient::class),
            app(\App\Services\Tokens\TokenLedgerService::class),
        );
    }

    private function pendingOrder(User $user, int $tokens, int $bonus, float $amount, string $paypalId): MemberOrder
    {
        return MemberOrder::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => 'tok_60',
            'label' => 'Value Pack',
            'amount' => $amount,
            'status' => 'pending',
            // findPaypalOrder() matches on this - an order without it is
            // invisible to the webhook, which is the whole recovery path.
            'meta' => ['tokens' => $tokens, 'bonus' => $bonus, 'gateway' => 'paypal', 'paypal_order_id' => $paypalId],
        ]);
    }

    /** A COMPLETED capture of the right amount credits both colours, and the ledger explains it. */
    public function test_a_completed_capture_credits_through_the_ledger(): void
    {
        $user = $this->member();
        $order = $this->pendingOrder($user, 50, 10, 50.00, 'PPORDER1');

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-1',
                'status' => 'COMPLETED',
                'amount' => ['value' => '50.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER1']],
            ],
        ]);

        $user->refresh();
        $this->assertSame(50, (int) $user->tokens_purchased);
        $this->assertSame(10, (int) $user->tokens_bonus);
        $this->assertSame('paid', (string) $order->fresh()->status);

        $ref = 'MO-'.$order->uuid;
        $entries = TokenLedgerEntry::query()->where('ref', $ref)->get();
        $this->assertCount(2, $entries, 'Both colours must leave a ledger row.');
        $this->assertSame(50, (int) $entries->firstWhere('colour', TokenColour::GREEN)->delta);
        $this->assertSame(10, (int) $entries->firstWhere('colour', TokenColour::YELLOW)->delta);
    }

    /** The whole point: the ledger and the columns must agree afterwards. */
    public function test_the_balance_reconciles_after_a_paypal_buy(): void
    {
        $user = $this->member();
        $this->pendingOrder($user, 50, 10, 50.00, 'PPORDER2');

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-2',
                'status' => 'COMPLETED',
                'amount' => ['value' => '50.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER2']],
            ],
        ]);

        foreach (app(\App\Services\Tokens\TokenLedgerService::class)->reconcile($user->fresh()) as $colour => $sides) {
            $this->assertSame(
                $sides['ledger'],
                $sides['column'],
                $colour.' ledger and column disagree - the audit trail no longer explains the balance.'
            );
        }
    }

    /** A capture for the wrong amount credits nothing at all. */
    public function test_a_short_capture_credits_nothing(): void
    {
        $user = $this->member();
        $order = $this->pendingOrder($user, 50, 10, 50.00, 'PPORDER3');

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-3',
                'status' => 'COMPLETED',
                'amount' => ['value' => '1.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER3']],
            ],
        ]);

        $user->refresh();
        $this->assertSame(0, (int) $user->tokens_purchased);
        $this->assertSame('pending', (string) $order->fresh()->status);
        $this->assertSame(0, TokenLedgerEntry::query()->count());
    }

    /** The same event twice must not credit twice. */
    public function test_the_same_capture_cannot_credit_twice(): void
    {
        $user = $this->member();
        $this->pendingOrder($user, 50, 10, 50.00, 'PPORDER4');

        $event = [
            'event_type' => 'PAYMENT.CAPTURE.COMPLETED',
            'resource' => [
                'id' => 'CAP-4',
                'status' => 'COMPLETED',
                'amount' => ['value' => '50.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER4']],
            ],
        ];

        $this->service()->handlePaypalEvent($event);
        $this->service()->handlePaypalEvent($event);

        $user->refresh();
        $this->assertSame(50, (int) $user->tokens_purchased);
        $this->assertSame(10, (int) $user->tokens_bonus);
        $this->assertCount(2, TokenLedgerEntry::query()->get());
    }

    /** A refund takes the tokens back, and the ledger records the clawback. */
    public function test_a_refund_debits_through_the_ledger(): void
    {
        $user = $this->member(50, 10);
        $order = MemberOrder::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => 'tok_60',
            'label' => 'Value Pack',
            'amount' => 50.00,
            'status' => 'paid',
            'meta' => ['tokens' => 50, 'bonus' => 10, 'paypal_capture_id' => 'CAP-5', 'paypal_order_id' => 'PPORDER5'],
        ]);

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.REFUNDED',
            'resource' => [
                'id' => 'REF-1',
                'amount' => ['value' => '50.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER5']],
            ],
        ]);

        $user->refresh();
        $this->assertSame(0, (int) $user->tokens_purchased);
        $this->assertSame(0, (int) $user->tokens_bonus);
        $this->assertSame('refunded', (string) $order->fresh()->status);

        $debits = TokenLedgerEntry::query()->where('ref', 'MO-'.$order->uuid.'-refunded')->get();
        $this->assertCount(2, $debits);
        $this->assertSame(-50, (int) $debits->firstWhere('colour', TokenColour::GREEN)->delta);
    }

    /** Tokens already spent cannot be taken back - record the shortfall, never go negative. */
    public function test_a_refund_after_spending_records_a_shortfall(): void
    {
        $user = $this->member(10, 0);
        $order = MemberOrder::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => 'tok_60',
            'label' => 'Value Pack',
            'amount' => 50.00,
            'status' => 'paid',
            'meta' => ['tokens' => 50, 'bonus' => 0, 'paypal_capture_id' => 'CAP-6', 'paypal_order_id' => 'PPORDER6'],
        ]);

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.REFUNDED',
            'resource' => [
                'id' => 'REF-2',
                'amount' => ['value' => '50.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER6']],
            ],
        ]);

        $user->refresh();
        $this->assertSame(0, (int) $user->tokens_purchased, 'A balance must never go negative.');
        $this->assertSame(40, (int) $order->fresh()->meta['tokens_already_spent']);
    }

    /** A partial refund is left for a human rather than guessed at. */
    public function test_a_partial_refund_takes_nothing_back(): void
    {
        $user = $this->member(50, 10);
        $order = MemberOrder::query()->create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'user_id' => $user->id,
            'kind' => 'token',
            'plan_code' => 'tok_60',
            'label' => 'Value Pack',
            'amount' => 50.00,
            'status' => 'paid',
            'meta' => ['tokens' => 50, 'bonus' => 10, 'paypal_capture_id' => 'CAP-7', 'paypal_order_id' => 'PPORDER7'],
        ]);

        $this->service()->handlePaypalEvent([
            'event_type' => 'PAYMENT.CAPTURE.REFUNDED',
            'resource' => [
                'id' => 'REF-3',
                'amount' => ['value' => '5.00', 'currency_code' => 'USD'],
                'supplementary_data' => ['related_ids' => ['order_id' => 'PPORDER7']],
            ],
        ]);

        $user->refresh();
        $this->assertSame(50, (int) $user->tokens_purchased);
        $this->assertSame('paid', (string) $order->fresh()->status);
    }
}
