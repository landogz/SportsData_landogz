<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('nbamins', 'play_on')) {
            Schema::table('nbamins', function (Blueprint $table) {
                $table->string('play_on')->nullable()->after('line');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('nbamins', 'play_on')) {
            Schema::table('nbamins', function (Blueprint $table) {
                $table->dropColumn('play_on');
            });
        }
    }
};

