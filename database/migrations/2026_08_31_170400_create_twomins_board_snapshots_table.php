<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * A copy of a board day, taken before the rollover destroys it.
 *
 * The legacy rollover deletes yesterday outright and promotes today in its
 * place, so the boards keep at most one day of history. Snapshotting first means
 * a past day can still be reconstructed, which the per-field audit alone cannot
 * do.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('twomins_board_snapshots')) {
            return;
        }

        Schema::create('twomins_board_snapshots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sport', 8);

            // The day being archived, resolved by the app: these tables have no
            // date column, so the label comes from the sentinel row or the clock.
            $table->date('snapshot_date');
            $table->string('day', 12);

            $table->unsignedInteger('row_count')->default(0);
            $table->json('payload');

            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();

            $table->timestamps();

            $table->unique(['sport', 'snapshot_date', 'day']);
            $table->index(['sport', 'snapshot_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twomins_board_snapshots');
    }
};
