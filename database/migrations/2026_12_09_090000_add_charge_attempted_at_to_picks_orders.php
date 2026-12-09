<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tell apart a cart that was never charged from one whose answer was lost.
 *
 * Checkout writes its rows `pending` before calling the gateway, so that a
 * charge which succeeds while the response is lost still leaves a record. It
 * does — but the record is ambiguous. A `pending` row can mean the request
 * died before any money was asked for, which is harmless litter, or that the
 * card was charged and we never wrote the answer down, which means somebody
 * paid for picks they cannot see. `pending` does not entitle anyone to
 * anything, so the second case is silent.
 *
 * Nothing could separate them: the gateway wrapper has charge, capture and
 * void, and no way to look a transaction up. This column separates them with
 * no gateway call at all. It is stamped immediately before the charge request,
 * so on a stranded row its presence means the gateway was definitely reached
 * and its absence means the charge definitely never happened.
 *
 * Read by picks:reconcile-orders.
 *
 * Run this one by name, per docs/server-rebuild-ubuntu-2026.md — never a bare
 * `php artisan migrate`, which would also pull in the migration backlog.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('picks_orders') || Schema::hasColumn('picks_orders', 'charge_attempted_at')) {
            return;
        }

        Schema::table('picks_orders', function (Blueprint $table) {
            $table->timestamp('charge_attempted_at')->nullable()->after('captured_at');

            // The reconcile query is "pending, attempted, older than a few
            // minutes", and it runs over the whole table.
            $table->index(['status', 'charge_attempted_at'], 'picks_orders_status_attempted_idx');
        });
    }

    public function down(): void
    {
        if (! Schema::hasColumn('picks_orders', 'charge_attempted_at')) {
            return;
        }

        Schema::table('picks_orders', function (Blueprint $table) {
            $table->dropIndex('picks_orders_status_attempted_idx');
            $table->dropColumn('charge_attempted_at');
        });
    }
};
