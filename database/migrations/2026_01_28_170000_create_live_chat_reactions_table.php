<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('live_chat_reactions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('live_chat_message_id');
            $table->string('user_identifier', 50);
            $table->timestamps();

            $table->unique(['live_chat_message_id', 'user_identifier']);
            $table->foreign('live_chat_message_id')->references('id')->on('live_chat_messages')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('live_chat_reactions');
    }
};
