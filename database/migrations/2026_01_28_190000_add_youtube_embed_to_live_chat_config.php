<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->string('youtube_embed', 500)->nullable()->after('left_description');
        });
    }

    public function down(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->dropColumn('youtube_embed');
        });
    }
};
