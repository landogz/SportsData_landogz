<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('home_settings', 'Hero_Scoreboard_Logo_Position')) {
                $table->string('Hero_Scoreboard_Logo_Position', 16)
                    ->default('bottom')
                    ->after('Hero_Scoreboard_Logo');
            }
        });
    }

    public function down(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (Schema::hasColumn('home_settings', 'Hero_Scoreboard_Logo_Position')) {
                $table->dropColumn('Hero_Scoreboard_Logo_Position');
            }
        });
    }
};
