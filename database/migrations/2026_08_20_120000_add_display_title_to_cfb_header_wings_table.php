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
            $table->string('display_title')->nullable()->after('category_name');
        });

        DB::table('cfb_header_wings')
            ->whereNull('display_title')
            ->update([
                'display_title' => DB::raw('category_name'),
            ]);
    }

    public function down(): void
    {
        Schema::table('cfb_header_wings', function (Blueprint $table) {
            $table->dropColumn('display_title');
        });
    }
};
