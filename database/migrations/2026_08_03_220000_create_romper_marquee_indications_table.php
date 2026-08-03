<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRomperMarqueeIndicationsTable extends Migration
{
    public function up()
    {
        Schema::create('romper_marquee_indications', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->date('game_date')->index();
            $table->string('slot', 8)->default('1'); // F, 1, 2, 3, 4
            $table->string('capper', 120)->nullable();
            $table->string('play', 255)->nullable();
            $table->decimal('risk', 12, 2)->default(0);
            $table->decimal('potential', 12, 2)->default(0);
            $table->decimal('actual', 12, 2)->nullable();
            $table->string('actual_note', 64)->nullable();
            $table->boolean('is_win')->nullable();
            $table->boolean('is_loss')->nullable();
            $table->timestamps();

            $table->index(['game_date', 'slot']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('romper_marquee_indications');
    }
}
