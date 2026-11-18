<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * ATS · OU · SU on the golden 2 Mins ledger (/twominutes_overall).
 *
 * Existing 2mins rows become ATS (Marc's book). Other alltimes categories
 * stay null until a surface needs them.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('alltimes', function (Blueprint $table) {
            if (! Schema::hasColumn('alltimes', 'wager_type')) {
                $table->string('wager_type', 8)->nullable()->after('sport_name')->index();
            }
        });

        DB::table('alltimes')
            ->where('category', '2minutes')
            ->where('sport', '2minutes')
            ->where(function ($q) {
                $q->whereNull('wager_type')->orWhere('wager_type', '');
            })
            ->update(['wager_type' => 'ATS']);

        // Default for new ledger inserts that omit the column.
        if (Schema::hasColumn('alltimes', 'wager_type')) {
            DB::statement("ALTER TABLE alltimes MODIFY wager_type VARCHAR(8) NULL DEFAULT 'ATS'");
        }
    }

    public function down(): void
    {
        Schema::table('alltimes', function (Blueprint $table) {
            if (Schema::hasColumn('alltimes', 'wager_type')) {
                $table->dropColumn('wager_type');
            }
        });
    }
};
