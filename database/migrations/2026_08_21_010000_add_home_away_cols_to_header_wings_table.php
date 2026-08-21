<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('header_wings', function (Blueprint $table) {
            $table->string('h_favs')->default('0-0')->after('ou');
            $table->string('dd_hf')->default('0-0')->after('h_favs');
            $table->string('h_dogs')->default('0-0')->after('dd_hf');
            $table->string('r_favs')->default('0-0')->after('h_dogs');
            $table->string('r_dog')->default('0-0')->after('r_favs');
            $table->string('dd_rf')->default('0-0')->after('r_dog');
        });
    }

    public function down(): void
    {
        Schema::table('header_wings', function (Blueprint $table) {
            $table->dropColumn(['h_favs', 'dd_hf', 'h_dogs', 'r_favs', 'r_dog', 'dd_rf']);
        });
    }
};
