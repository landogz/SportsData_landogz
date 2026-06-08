<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mlb2026_admin_grid_entries', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->date('entry_date');
            $table->string('team_id', 12);
            $table->string('section', 32);
            $table->string('tab', 24);
            $table->string('core_wl', 24)->nullable();
            $table->string('mrt_wl', 24)->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->index(['entry_date', 'team_id']);
            $table->index('section');
        });

        Schema::create('mlb2026_admin_issues', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('grid_entry_id')->nullable();
            $table->date('issue_date');
            $table->string('team_id', 12);
            $table->string('section', 32);
            $table->string('tab', 24);
            $table->string('core_wl', 24)->nullable();
            $table->string('mrt_wl', 24)->nullable();
            $table->text('description')->nullable();
            $table->boolean('display_change')->default(false);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();

            $table->foreign('grid_entry_id')
                ->references('id')
                ->on('mlb2026_admin_grid_entries')
                ->nullOnDelete();
            $table->index('issue_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mlb2026_admin_issues');
        Schema::dropIfExists('mlb2026_admin_grid_entries');
    }
};
