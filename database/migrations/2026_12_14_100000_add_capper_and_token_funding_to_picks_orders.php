<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Who sold the pick, and what the buyer actually paid with.
 *
 * Both were missing. The capper was only ever in meta.expert as a display
 * name, and the funding split existed nowhere at all — an order recorded
 * amount_cents and nothing about whether that came from a card, from green
 * tokens, or from playbucks the house never received money for.
 *
 * Both matter for one reason: a capper's cut is worked out from cash and
 * green only. Yellow and blue are playbucks; no money came in for them, so
 * there is nothing to pass on. Without these columns that sum cannot be
 * computed after the fact, and a name is not something you can pay.
 *
 * ecapper_id is the upstream handle from sports_db.picks — varchar(32),
 * values like "biglou". It is denormalised onto the order on purpose: the
 * catalogue is a live feed and a pick leaves it once the game ends, so an
 * order settling days later cannot rely on joining back to find who to pay.
 *
 * Deploy order matters: run this before the code that writes ecapper_id.
 *
 * Run by name — see docs/server-rebuild-ubuntu-2026.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('picks_orders')) {
            return;
        }

        Schema::table('picks_orders', function (Blueprint $table) {
            if (! Schema::hasColumn('picks_orders', 'ecapper_id')) {
                $table->string('ecapper_id', 32)->nullable()->after('group_key');
            }

            // Whole tokens, by colour. One token is one dollar.
            foreach (['green', 'yellow', 'blue'] as $colour) {
                if (! Schema::hasColumn('picks_orders', 'tokens_'.$colour)) {
                    $table->unsignedInteger('tokens_'.$colour)->default(0)->after('amount_cents');
                }
            }

            // The part of amount_cents that arrived as money — card or cash.
            if (! Schema::hasColumn('picks_orders', 'cash_cents')) {
                $table->unsignedInteger('cash_cents')->default(0)->after('amount_cents');
            }
        });

        Schema::table('picks_orders', function (Blueprint $table) {
            // The capper report: what one capper sold, over a window.
            $table->index(['ecapper_id', 'created_at'], 'picks_orders_capper_time_idx');
            // Settlement: what is owed to whom, by order state.
            $table->index(['ecapper_id', 'status'], 'picks_orders_capper_status_idx');
        });

        // Every order that predates this column was a card sale — tokens did
        // not exist to spend. Left at zero they would read as "no money came
        // in", and their cappers would be owed nothing for sales that paid in
        // full. One bounded statement, and it can only touch rows that have
        // no funding recorded at all, so running it twice changes nothing.
        DB::table('picks_orders')
            ->where('cash_cents', 0)
            ->where('tokens_green', 0)
            ->where('tokens_yellow', 0)
            ->where('tokens_blue', 0)
            ->update(['cash_cents' => DB::raw('amount_cents')]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('picks_orders')) {
            return;
        }

        Schema::table('picks_orders', function (Blueprint $table) {
            foreach (['picks_orders_capper_time_idx', 'picks_orders_capper_status_idx'] as $index) {
                $table->dropIndex($index);
            }

            $table->dropColumn(['ecapper_id', 'tokens_green', 'tokens_yellow', 'tokens_blue', 'cash_cents']);
        });
    }
};
