<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cfb_top24_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('active_year')->default(2026);
            $table->timestamps();
        });

        DB::table('cfb_top24_settings')->insert([
            'id' => (string) Str::uuid(),
            'active_year' => 2026,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('cfb_top24_settings');
    }
};
