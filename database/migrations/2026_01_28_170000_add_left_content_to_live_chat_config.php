<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->string('left_title', 200)->nullable()->after('host_name');
            $table->text('left_description')->nullable()->after('left_title');
        });
    }

    public function down(): void
    {
        Schema::table('live_chat_config', function (Blueprint $table) {
            $table->dropColumn(['left_title', 'left_description']);
        });
    }
};
