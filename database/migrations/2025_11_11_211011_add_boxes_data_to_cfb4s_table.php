<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddBoxesDataToCfb4sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('cfb4s', function (Blueprint $table) {
            $table->text('BoxesData')->nullable()->after('GData');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('cfb4s', function (Blueprint $table) {
            $table->dropColumn('BoxesData');
        });
    }
}
