<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Edit history for the 2 Mins boards.
 *
 * The boards themselves cannot carry history: the nightly rollover hard-deletes
 * yesterday's rows, and the tables have no date column at all. So every
 * mutation is recorded here instead, one row per changed field, which is what
 * the Analyze panel reads to rank the quirks that keep coming back.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('twomins_admin_audit')) {
            return;
        }

        Schema::create('twomins_admin_audit', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sport', 8);
            $table->string('board', 8);
            $table->string('day', 12);

            // The board row this refers to. Not a foreign key: the row it points
            // at is routinely deleted by the rollover, and losing the audit with
            // it would defeat the point.
            $table->unsignedBigInteger('row_id')->nullable();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('team_name')->nullable();

            $table->string('action', 16);

            // Set for action = update.
            $table->string('field', 32)->nullable();
            $table->text('old_value')->nullable();
            $table->text('new_value')->nullable();

            // Set for action = move.
            $table->string('section_from', 32)->nullable();
            $table->string('section_to', 32)->nullable();

            $table->unsignedBigInteger('actor_id')->nullable();
            $table->string('actor_name')->nullable();

            $table->timestamps();

            $table->index(['sport', 'created_at']);
            $table->index(['sport', 'board', 'created_at']);
            $table->index(['team_id', 'created_at']);
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twomins_admin_audit');
    }
};
