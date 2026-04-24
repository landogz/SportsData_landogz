<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbTeamsTable extends Migration
{
    public function up()
    {
        Schema::create('mlb_teams', function (Blueprint $table) {
            $table->id();
            $table->string('team_id', 10)->unique();
            $table->string('name', 100);
            $table->string('abbreviation', 5);
            $table->string('logo_path', 255)->nullable();
            $table->string('division', 50)->nullable();
            $table->string('conference', 10)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down()
    {
        Schema::dropIfExists('mlb_teams');
    }
}
