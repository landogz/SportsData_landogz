<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddHeroEscapeEnabledToHomeSettings extends Migration
{
    public function up()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            for ($i = 1; $i <= 4; $i++) {
                $col = "Hero_Escape{$i}_Enabled";
                if (! Schema::hasColumn('home_settings', $col)) {
                    $after = "Hero_Escape{$i}_Url";
                    $blueprint = $table->boolean($col)->default(true);
                    if (Schema::hasColumn('home_settings', $after)) {
                        $blueprint->after($after);
                    }
                }
            }
        });

        DB::table('home_settings')->where('ID', 1)->update([
            'Hero_Escape1_Enabled' => true,
            'Hero_Escape2_Enabled' => true,
            'Hero_Escape3_Enabled' => true,
            'Hero_Escape4_Enabled' => true,
        ]);
    }

    public function down()
    {
        Schema::table('home_settings', function (Blueprint $table) {
            for ($i = 1; $i <= 4; $i++) {
                $col = "Hero_Escape{$i}_Enabled";
                if (Schema::hasColumn('home_settings', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
}
