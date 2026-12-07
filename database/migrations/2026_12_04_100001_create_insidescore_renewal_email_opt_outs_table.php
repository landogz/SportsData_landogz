<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('insidescore_renewal_email_opt_outs')) {
            return;
        }

        Schema::create('insidescore_renewal_email_opt_outs', function (Blueprint $table) {
            $table->id();
            $table->string('email')->unique();
            $table->timestamp('opted_out_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insidescore_renewal_email_opt_outs');
    }
};
