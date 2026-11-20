<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CBB 2 Mins Play On — foe team id (teams.id), same as cfbmins/nbamins.play_on.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('cbbmins', 'play_on')) {
            Schema::table('cbbmins', function (Blueprint $table) {
                $table->string('play_on')->nullable()->after('line');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('cbbmins', 'play_on')) {
            Schema::table('cbbmins', function (Blueprint $table) {
                $table->dropColumn('play_on');
            });
        }
    }
};
