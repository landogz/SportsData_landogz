<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mail_message_recipients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mail_message_id')->constrained('mail_messages')->cascadeOnDelete();
            $table->foreignId('inmate_account_id')->constrained('inmate_accounts')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['mail_message_id', 'inmate_account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mail_message_recipients');
    }
};
