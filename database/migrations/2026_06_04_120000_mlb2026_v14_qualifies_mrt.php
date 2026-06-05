<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            if (! Schema::hasColumn('mlb_qualifiers', 'qualifies_core')) {
                $table->boolean('qualifies_core')->default(false)->after('qualifies');
            }
            if (! Schema::hasColumn('mlb_qualifiers', 'qualifies_mrt')) {
                $table->boolean('qualifies_mrt')->default(false)->after('qualifies_core');
            }
        });

        DB::statement('ALTER TABLE mlb_qualifiers MODIFY day_record VARCHAR(24) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY day_site_record VARCHAR(32) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY game_number_record VARCHAR(32) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY series_site_record VARCHAR(32) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY mrt_dual_display VARCHAR(48) NULL');
    }

    public function down(): void
    {
        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            if (Schema::hasColumn('mlb_qualifiers', 'qualifies_mrt')) {
                $table->dropColumn('qualifies_mrt');
            }
            if (Schema::hasColumn('mlb_qualifiers', 'qualifies_core')) {
                $table->dropColumn('qualifies_core');
            }
        });

        DB::statement('ALTER TABLE mlb_qualifiers MODIFY day_record VARCHAR(10) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY day_site_record VARCHAR(15) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY game_number_record VARCHAR(20) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY series_site_record VARCHAR(20) NULL');
        DB::statement('ALTER TABLE mlb_qualifiers MODIFY mrt_dual_display VARCHAR(40) NULL');
    }
};
