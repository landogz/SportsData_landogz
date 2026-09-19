<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Revenge streak code (Y1 / N3 / Z0 …) carried by the curated history feed.
 * ESPN does not supply it, so it is only populated for teams imported from the
 * curated files.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('score_buzz_series', function (Blueprint $table) {
            $table->string('rvng', 8)->nullable()->after('ou_ats');
        });
    }

    public function down(): void
    {
        Schema::table('score_buzz_series', function (Blueprint $table) {
            $table->dropColumn('rvng');
        });
    }
};
