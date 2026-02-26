<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_chat_config', function (Blueprint $table) {
            $table->id();
            $table->string('title', 100)->default('SportsData Interactive');
            $table->string('host_name', 100)->default('Host');
            $table->boolean('is_live')->default(true);
            $table->timestamps();
        });

        Schema::create('live_chat_messages', function (Blueprint $table) {
            $table->id();
            $table->string('user_identifier', 50)->nullable();
            $table->string('user_name', 100)->nullable();
            $table->text('message');
            $table->boolean('is_pinned')->default(false);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();
        });

        \Illuminate\Support\Facades\DB::table('live_chat_config')->insert([
            'title' => 'SportsData Interactive',
            'host_name' => 'Marc Lawrence Jr',
            'is_live' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('live_chat_messages');
        Schema::dropIfExists('live_chat_config');
    }
};
