<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Every movement of a member's tokens, one row per colour per event.
 *
 * The three balance columns on users stay the fast path that checkout reads.
 * This table is the record of how they got that way: without it, a balance is
 * a number nobody can explain, and a replenishment dispute has no answer.
 *
 * balance_after is stored rather than derived. Deriving it means summing the
 * member's whole history on every read, and it would silently disagree with
 * the users column the moment anything writes a balance without a ledger row.
 * Stored, the two can be compared, and a mismatch is a bug you can see.
 *
 * Run by name, like the picks tables — see docs/server-rebuild-ubuntu-2026.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('token_ledger_entries')) {
            return;
        }

        Schema::create('token_ledger_entries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('user_id');

            // green | yellow | blue — App\Support\Tokens\TokenColour.
            $table->string('colour', 16);

            // Signed, in whole tokens. One token is one dollar.
            $table->integer('delta');

            // The colour's balance once this entry was applied.
            $table->unsignedInteger('balance_after');

            // acquire | spend | replenish | adjust — TokenLedgerService::REASONS.
            $table->string('reason', 24);

            // cart_ref or order_ref, so a movement can be traced to its sale.
            $table->string('ref', 64)->nullable();

            // Who did it, when a human did. Null for anything automatic.
            $table->unsignedBigInteger('actor_id')->nullable();

            $table->text('note')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at'], 'token_ledger_user_time_idx');
            $table->index(['ref'], 'token_ledger_ref_idx');
            $table->index(['user_id', 'colour'], 'token_ledger_user_colour_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('token_ledger_entries');
    }
};
