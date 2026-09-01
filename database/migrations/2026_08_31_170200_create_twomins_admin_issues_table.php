<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The issue log, mirroring mlb2026_admin_issues.
 *
 * A note against a team on a given day, so a recurring oddity can be described
 * in words rather than only inferred from the edit history. Analyze clusters
 * these alongside the audit rows.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('twomins_admin_issues')) {
            return;
        }

        Schema::create('twomins_admin_issues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('sport', 8);
            $table->string('board', 8);

            $table->unsignedBigInteger('row_id')->nullable();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('team_name')->nullable();
            $table->string('section', 32)->nullable();

            $table->date('issue_date');
            $table->text('description');

            // Whether the issue was logged as a display change, matching the MLB
            // admin's Display? column.
            $table->boolean('display_change')->default(false);

            $table->unsignedBigInteger('created_by')->nullable();
            $table->string('created_by_name')->nullable();

            $table->timestamps();

            $table->index(['sport', 'issue_date']);
            $table->index(['team_id', 'issue_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('twomins_admin_issues');
    }
};
