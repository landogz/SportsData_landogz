<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('home_settings', 'Hero_Jumbotron_Fit')) {
                $table->string('Hero_Jumbotron_Fit', 20)
                    ->default('cover')
                    ->after('Hero_Jumbotron');
            }
            if (! Schema::hasColumn('home_settings', 'Hero_Jumbotron_Focal')) {
                $table->string('Hero_Jumbotron_Focal', 20)
                    ->default('center')
                    ->after('Hero_Jumbotron_Fit');
            }
        });
    }

    public function down(): void
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (Schema::hasColumn('home_settings', 'Hero_Jumbotron_Focal')) {
                $table->dropColumn('Hero_Jumbotron_Focal');
            }
            if (Schema::hasColumn('home_settings', 'Hero_Jumbotron_Fit')) {
                $table->dropColumn('Hero_Jumbotron_Fit');
            }
        });
    }
};
