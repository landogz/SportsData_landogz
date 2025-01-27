<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCbbminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('cbbmins', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('category');
            $table->string('mrt');
            $table->string('one_loss');
            $table->string('two_loss');
            $table->string('type');
            $table->string('the_category');
            $table->string('line');
            $table->string('avg_line');
            $table->string('avg_ldiff');
            $table->string('ytd');
            $table->string('game')->default('today'); // Default value set to "today"
            $table->string('status');
            $table->string('Game_Number');
            $table->timestamps();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('cbbmins');
    }
}
