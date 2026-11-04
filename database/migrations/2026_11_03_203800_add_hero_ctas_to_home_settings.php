<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddHeroCtasToHomeSettings extends Migration
{
    public function up()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            if (! Schema::hasColumn('home_settings', 'Hero_Cta1_Label')) {
                $table->string('Hero_Cta1_Label', 80)->nullable()->after('Hero_Jumbotron_Focal');
            }
            if (! Schema::hasColumn('home_settings', 'Hero_Cta1_Url')) {
                $table->string('Hero_Cta1_Url', 500)->nullable()->after('Hero_Cta1_Label');
            }
            if (! Schema::hasColumn('home_settings', 'Hero_Cta2_Label')) {
                $table->string('Hero_Cta2_Label', 80)->nullable()->after('Hero_Cta1_Url');
            }
            if (! Schema::hasColumn('home_settings', 'Hero_Cta2_Url')) {
                $table->string('Hero_Cta2_Url', 500)->nullable()->after('Hero_Cta2_Label');
            }
        });

        DB::table('home_settings')->where('ID', 1)->update([
            'Hero_Cta1_Label' => 'View Odds',
            'Hero_Cta1_Url' => '/odds',
            'Hero_Cta2_Label' => 'Explore Blog',
            'Hero_Cta2_Url' => '/blog',
        ]);
    }

    public function down()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            foreach (['Hero_Cta1_Label', 'Hero_Cta1_Url', 'Hero_Cta2_Label', 'Hero_Cta2_Url'] as $col) {
                if (Schema::hasColumn('home_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
