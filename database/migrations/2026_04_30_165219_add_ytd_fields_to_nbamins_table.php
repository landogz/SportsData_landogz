<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddYtdFieldsToNbaminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('nbamins', function (Blueprint $table) {
            $table->string('ytd_date')->nullable()->after('the_category');
            $table->string('ytd_win')->nullable()->after('ytd_date');
            $table->string('ytd_loss')->nullable()->after('ytd_win');
        });
    }

    public function down()
    {
        Schema::table('nbamins', function (Blueprint $table) {
            $table->dropColumn(['ytd_date', 'ytd_win', 'ytd_loss']);
        });
    }
}
