<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Picks orders — the server's own record of a sale.
 *
 * Replaces the JSON files under storage/app/fixtures/picks/purchases, which
 * were fine while nothing was charged and are not fine once money moves.
 *
 * Two rules this table exists to enforce:
 *
 *  1. amount_cents is resolved on the SERVER from the pick, never taken from
 *     the browser. The old flow let the page name its own price.
 *
 *  2. A pick is delivered only when status reaches 'captured'. Anything else
 *     is an attempt, not a sale.
 *
 * Deliberately absent: card number, expiry, CVV. Accept.js tokenises the card
 * in the customer's browser and we never see it. The last four digits and the
 * card brand are kept because they are safe and make support possible.
 *
 * Run this one by name, per docs/server-rebuild-ubuntu-2026.md — never a bare
 * `php artisan migrate`, which would also pull in the four-migration backlog.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('picks_orders')) {
            return;
        }

        Schema::create('picks_orders', function (Blueprint $table) {
            $table->id();

            // Server-owned. Shown to the customer and sent as the invoice number.
            $table->string('order_ref', 40)->unique();

            // One card charge can cover several picks — the buyer pays once for
            // the cart. Every row from that cart shares a cart_ref and the same
            // gateway_transaction_id; order_ref stays unique per pick so a
            // single play can still be refunded or voided on its own.
            $table->string('cart_ref', 40)->nullable()->index();

            // Who bought. member_ref mirrors the existing session-bound value;
            // user_id is set when the buyer is logged in.
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('member_ref', 75)->index();

            // What was bought. group_key set for a multi-leg package.
            $table->string('pick_id', 64)->nullable()->index();
            $table->string('group_key', 64)->nullable()->index();

            // PREPAID = charge now. PAW = pay after win.
            $table->string('purchase_type', 16)->default('PREPAID');
            $table->string('channel', 16)->default('card');

            // Authoritative amount, resolved server-side. Integer cents only —
            // never a float, which cannot represent money exactly.
            $table->unsignedInteger('amount_cents');
            $table->char('currency', 3)->default('USD');

            // pending → authorized → captured, or failed / voided / refunded.
            $table->string('status', 24)->default('pending')->index();

            // Gateway side. Named generically so a processor change does not
            // need a migration, but populated by Authorize.Net today.
            $table->string('gateway', 24)->default('authorizenet');
            $table->string('gateway_transaction_id', 64)->nullable()->index();
            $table->string('gateway_auth_code', 16)->nullable();
            $table->string('gateway_response_code', 8)->nullable();
            $table->string('gateway_message', 255)->nullable();

            // Safe to store, useful for support. Nothing else from the card.
            $table->string('card_last4', 4)->nullable();
            $table->string('card_brand', 24)->nullable();

            // Stops a double-submit or a retried webhook charging twice.
            $table->string('idempotency_key', 64)->nullable()->unique();

            // Grade-challenge wedge (Marc): buy time · last hour · closing line.
            $table->string('play', 255)->nullable();
            $table->unsignedTinyInteger('rating_number')->nullable();
            $table->string('rating_type', 32)->nullable();
            $table->string('bought_at', 64)->nullable();
            $table->string('last_hour', 128)->nullable();
            $table->string('closing_line', 128)->nullable();

            $table->json('meta')->nullable();

            $table->timestamp('captured_at')->nullable();
            $table->timestamps();

            // The two questions asked most: what did this member buy, and what
            // sold today.
            $table->index(['member_ref', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('picks_orders');
    }
};
