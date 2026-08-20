<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cfb_header_wings', function (Blueprint $table) {
            $table->string('display_code')->nullable()->after('display_title');
        });

        $defaults = [
            'First Four' => 'Top 1-4',
            'Knockin On The Door' => 'Top 5-8',
            'Best Of the Rest' => 'Top 9-12',
            'Dirty Dozen' => 'Top 13-18',
            'Dirty Dozen 2' => 'Top 19-24',
            'Sleeper Cell' => 'Sleeper Cell',
        ];

        foreach ($defaults as $categoryName => $code) {
            DB::table('cfb_header_wings')
                ->where('category_name', $categoryName)
                ->where(function ($query) {
                    $query->whereNull('display_code')->orWhere('display_code', '');
                })
                ->update(['display_code' => $code]);
        }
    }

    public function down(): void
    {
        Schema::table('cfb_header_wings', function (Blueprint $table) {
            $table->dropColumn('display_code');
        });
    }
};
