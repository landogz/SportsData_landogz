<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inmate_accounts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('inmate_id')->nullable();
            $table->string('sub_options')->nullable();
            $table->date('sub_exp_date')->nullable();
            $table->string('sms_number')->nullable();
            $table->date('sms_exp_date')->nullable();
            $table->foreignId('inmate_facility_id')->nullable()->constrained('inmate_facilities')->nullOnDelete();
            $table->foreignId('corrlinks_account_id')->nullable()->constrained('corrlinks_accounts')->nullOnDelete();
            $table->text('remarks')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inmate_accounts');
    }
};
