<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Provenance for the golden win-loss ledger.
 *
 * The alltimes rows behind /twominutes_overall already carry created_at and
 * updated_at, but those are row-level and last-write-only, and nothing records
 * WHO touched a figure. That makes "results are added, never edited"
 * unprovable. This table records the actor and the prior value per field, so
 * the claim becomes checkable going forward.
 *
 * Not retroactive: rows written before this ships have no trail.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('twomins_ledger_audit')) {
            return;
        }

        Schema::create('twomins_ledger_audit', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Nullable so a delete keeps its trail after the row is gone.
            $table->unsignedBigInteger('alltimes_id')->nullable();

            $table->string('action', 16);
            $table->date('entry_date')->nullable();
            $table->string('sport_name')->nullable();

            $table->string('field', 32)->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();

            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();

            $table->timestamps();

            $table->index(['alltimes_id', 'created_at']);
            $table->index(['action', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twomins_ledger_audit');
    }
};
