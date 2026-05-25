<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inmate_account_payment_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('inmate_account_id')->constrained('inmate_accounts')->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('payment_date')->nullable();
            $table->string('payment_method', 32)->nullable();
            $table->decimal('payment_amount', 10, 2)->nullable();
            $table->string('payee_name')->nullable();
            $table->string('payee_email')->nullable();
            $table->string('payee_mobile', 50)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['inmate_account_id', 'created_at'], 'inmate_acct_pay_hist_acct_created_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inmate_account_payment_histories');
    }
};
