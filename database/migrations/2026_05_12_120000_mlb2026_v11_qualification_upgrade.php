<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mlb_teams', function (Blueprint $table) {
            $table->boolean('audit_public')->default(true)->after('logo_path');
            $table->boolean('public_board_visible')->default(true)->after('audit_public');
        });

        Schema::table('mlb_mrt', function (Blueprint $table) {
            $table->unsignedTinyInteger('streak_w')->default(0)->after('losses');
            $table->unsignedTinyInteger('streak_l')->default(0)->after('streak_w');
        });

        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            $table->boolean('recertify_flag')->default(false)->after('qualifies');
            $table->string('ratio_trend', 8)->nullable()->after('recertify_flag');
            $table->decimal('ratio_trend_delta', 5, 2)->nullable()->after('ratio_trend');
            $table->string('tabulation_display', 48)->nullable()->after('ratio_trend_delta');
            $table->string('mrt_dual_display', 40)->nullable()->after('series_mrt_record');
        });

        Schema::create('mlb2026_scoreboard', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('season_year')->default(2026);
            $table->unsignedInteger('yesterday_w')->default(0);
            $table->unsignedInteger('yesterday_l')->default(0);
            $table->decimal('yesterday_units', 10, 2)->default(0);
            $table->unsignedInteger('season_w')->default(0);
            $table->unsignedInteger('season_l')->default(0);
            $table->decimal('season_units', 10, 2)->default(0);
            $table->decimal('season_win_pct', 5, 3)->nullable();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
        });

        DB::table('mlb2026_scoreboard')->insert([
            'season_year' => 2026,
            'yesterday_w' => 0,
            'yesterday_l' => 0,
            'yesterday_units' => 0,
            'season_w' => 0,
            'season_l' => 0,
            'season_units' => 0,
            'season_win_pct' => null,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('mlb2026_scoreboard');

        Schema::table('mlb_qualifiers', function (Blueprint $table) {
            $table->dropColumn([
                'recertify_flag',
                'ratio_trend',
                'ratio_trend_delta',
                'tabulation_display',
                'mrt_dual_display',
            ]);
        });

        Schema::table('mlb_mrt', function (Blueprint $table) {
            $table->dropColumn(['streak_w', 'streak_l']);
        });

        Schema::table('mlb_teams', function (Blueprint $table) {
            $table->dropColumn(['audit_public', 'public_board_visible']);
        });
    }
};
