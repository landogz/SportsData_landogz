<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Which quarter the manual override describes.
 *
 * The admin screens only ever edited one quarter, so the columns were named
 * q3_*. The quarter is now chosen per row ("Qx Info"), and the game range is
 * derived from it via SeasonQuarters rather than typed — free text produced
 * values like "Games8-199".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->unsignedTinyInteger('q3_quarter')->nullable()->after('conference');
        });
    }

    public function down(): void
    {
        Schema::table('team_situational_records', function (Blueprint $table) {
            $table->dropColumn('q3_quarter');
        });
    }
};
