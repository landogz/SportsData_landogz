<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTwominutes4dRecordsTable extends Migration
{
    public function up()
    {
        Schema::create('twominutes_4d_records', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('sport', 16)->default('nba')->index();
            $table->unsignedInteger('rot')->nullable()->index();
            $table->string('tc', 64)->nullable()->index();
            $table->date('game_date')->nullable()->index();
            $table->string('team', 120)->nullable()->index();
            $table->string('mrt', 64)->nullable();
            $table->string('streak', 120)->nullable();
            $table->string('loss_1', 64)->nullable();
            $table->string('loss_2', 64)->nullable();
            $table->string('loss_3', 64)->nullable();
            $table->string('type', 32)->nullable();
            $table->string('role', 191)->nullable();
            $table->string('current_line', 32)->nullable();
            $table->string('avg_line', 32)->nullable();
            $table->string('avg_ld', 32)->nullable();
            $table->string('this_year', 64)->nullable();
            $table->string('overall', 64)->nullable();
            $table->string('pct', 32)->nullable();
            $table->longText('string_full')->nullable();
            $table->text('ty_string')->nullable();
            $table->unsignedInteger('criteria_num')->nullable()->index();
            $table->string('criteria_code', 120)->nullable()->index();
            $table->uuid('import_batch')->nullable()->index();
            $table->string('source_filename', 255)->nullable();
            $table->timestamps();

            $table->index(['sport', 'game_date']);
            $table->index(['sport', 'team', 'tc']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('twominutes_4d_records');
    }
}
