<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mlb2026_admin_panel_overrides', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('season_year')->default(2026);
            $table->string('period', 16);
            $table->string('scope_key', 16);
            $table->unsignedInteger('w')->default(0);
            $table->unsignedInteger('l')->default(0);
            $table->integer('dollars')->default(0);
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();

            $table->unique(['season_year', 'period', 'scope_key'], 'mlb2026_panel_override_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mlb2026_admin_panel_overrides');
    }
};
