<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->unsignedBigInteger('league_id')->nullable()->after('host_name');
            $table->foreign('league_id')->references('id')->on('leagues')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->dropForeign(['league_id']);
            $table->dropColumn('league_id');
        });
    }
};
