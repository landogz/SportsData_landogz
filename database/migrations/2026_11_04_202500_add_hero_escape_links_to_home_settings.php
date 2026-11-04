<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddHeroEscapeLinksToHomeSettings extends Migration
{
    public function up()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            $after = Schema::hasColumn('home_settings', 'Hero_Cta2_Url')
                ? 'Hero_Cta2_Url'
                : null;

            for ($i = 1; $i <= 4; $i++) {
                $label = "Hero_Escape{$i}_Label";
                $url = "Hero_Escape{$i}_Url";
                if (! Schema::hasColumn('home_settings', $label)) {
                    $col = $table->string($label, 80)->nullable();
                    if ($after) {
                        $col->after($after);
                    }
                    $after = $label;
                }
                if (! Schema::hasColumn('home_settings', $url)) {
                    $col = $table->string($url, 500)->nullable();
                    if ($after) {
                        $col->after($after);
                    }
                    $after = $url;
                }
            }
        });

        DB::table('home_settings')->where('ID', 1)->update([
            'Hero_Escape1_Label' => 'Login',
            'Hero_Escape1_Url' => '/login',
            'Hero_Escape2_Label' => 'Register',
            'Hero_Escape2_Url' => '/register',
            'Hero_Escape3_Label' => 'SDXperts',
            'Hero_Escape3_Url' => 'https://www.playbooksports.com/sdexperts/',
            'Hero_Escape4_Label' => 'Odds',
            'Hero_Escape4_Url' => '/odds',
        ]);
    }

    public function down()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            for ($i = 1; $i <= 4; $i++) {
                foreach (["Hero_Escape{$i}_Label", "Hero_Escape{$i}_Url"] as $col) {
                    if (Schema::hasColumn('home_settings', $col)) {
                        $table->dropColumn($col);
                    }
                }
            }
        });
    }
}
