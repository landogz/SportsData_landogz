<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inmate_accounts', function (Blueprint $table) {
            $table->date('payment_date')->nullable()->after('remarks');
            $table->string('payment_method', 32)->nullable()->after('payment_date');
            $table->decimal('payment_amount', 10, 2)->nullable()->after('payment_method');
        });
    }

    public function down(): void
    {
        Schema::table('inmate_accounts', function (Blueprint $table) {
            $table->dropColumn(['payment_date', 'payment_method', 'payment_amount']);
        });
    }
};
