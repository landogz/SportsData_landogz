<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('home_settings', 'Hero_Jumbotron')) {
                $table->string('Hero_Jumbotron', 500)->nullable()->after('Image');
            }
            if (! Schema::hasColumn('home_settings', 'Hero_Scoreboard_Logo')) {
                $table->string('Hero_Scoreboard_Logo', 500)->nullable()->after('Hero_Jumbotron');
            }
        });
    }

    public function down(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (Schema::hasColumn('home_settings', 'Hero_Scoreboard_Logo')) {
                $table->dropColumn('Hero_Scoreboard_Logo');
            }
            if (Schema::hasColumn('home_settings', 'Hero_Jumbotron')) {
                $table->dropColumn('Hero_Jumbotron');
            }
        });
    }
};
