<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_matrix_prefs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->index();
            $table->string('sport', 16)->index();
            $table->date('game_date')->nullable()->index();
            $table->string('team', 120);
            $table->string('pref_key', 64)->default('criteria');
            $table->text('pref_value')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'sport', 'game_date', 'team', 'pref_key'], 'user_matrix_prefs_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_matrix_prefs');
    }
};
