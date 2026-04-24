<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMlbTeamStatsTable extends Migration
{
    public function up()
    {
        Schema::create('mlb_team_stats', function (Blueprint $table) {
            $table->id();
            $table->string('team_id', 10);
            $table->year('season_year')->default(2026);

            foreach (['mon','tue','wed','thu','fri','sat','sun'] as $d) {
                $table->tinyInteger("{$d}_w")->default(0);
                $table->tinyInteger("{$d}_l")->default(0);
                $table->tinyInteger("{$d}_hm_w")->default(0);
                $table->tinyInteger("{$d}_hm_l")->default(0);
                $table->tinyInteger("{$d}_aw_w")->default(0);
                $table->tinyInteger("{$d}_aw_l")->default(0);
            }

            foreach (['g1','g2','g3'] as $g) {
                $table->tinyInteger("{$g}_w")->default(0);
                $table->tinyInteger("{$g}_l")->default(0);
                $table->tinyInteger("{$g}_hm_w")->default(0);
                $table->tinyInteger("{$g}_hm_l")->default(0);
                $table->tinyInteger("{$g}_aw_w")->default(0);
                $table->tinyInteger("{$g}_aw_l")->default(0);
            }

            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->unique(['team_id', 'season_year'], 'unique_team_season');
        });
    }

    public function down()
    {
        Schema::dropIfExists('mlb_team_stats');
    }
}
