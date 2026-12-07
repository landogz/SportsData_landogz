<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('insidescore_checkout_orders')) {
            return;
        }

        Schema::create('insidescore_checkout_orders', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('inmate_account_id')->nullable()->constrained('inmate_accounts')->nullOnDelete();
            $table->string('inmate_number', 32);
            $table->string('inmate_name', 120);
            $table->foreignId('inmate_facility_id')->nullable()->constrained('inmate_facilities')->nullOnDelete();
            $table->string('membership_code', 32)->nullable();
            $table->string('package_code', 32)->nullable();
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');
            $table->string('status', 32)->default('created');
            $table->string('paypal_order_id', 64)->nullable()->unique();
            $table->string('paypal_capture_id', 64)->nullable()->unique();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('activated_at')->nullable();
            $table->timestamp('membership_expires_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index(['status', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('insidescore_checkout_orders');
    }
};
