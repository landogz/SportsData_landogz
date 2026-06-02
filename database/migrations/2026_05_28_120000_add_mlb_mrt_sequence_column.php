<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mlb_mrt', function (Blueprint $table) {
            $table->json('sequence')->nullable()->after('streak_direction');
        });

        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            $table->json('category_mrt_json')->nullable()->after('mrt_dual_display');
        });
    }

    public function down(): void
    {
        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            $table->dropColumn('category_mrt_json');
        });

        Schema::table('mlb_mrt', function (Blueprint $table) {
            $table->dropColumn('sequence');
        });
    }
};
