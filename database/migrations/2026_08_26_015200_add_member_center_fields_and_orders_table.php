<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMemberCenterFieldsAndOrdersTable extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'subscription_plan')) {
                $table->string('subscription_plan', 40)->nullable()->after('last_login_at');
            }
            if (!Schema::hasColumn('users', 'subscription_expires_at')) {
                $table->timestamp('subscription_expires_at')->nullable()->after('subscription_plan');
                $table->index('subscription_expires_at');
            }
            if (!Schema::hasColumn('users', 'tokens_purchased')) {
                $table->unsignedInteger('tokens_purchased')->default(0)->after('subscription_expires_at');
            }
            if (!Schema::hasColumn('users', 'tokens_bonus')) {
                $table->unsignedInteger('tokens_bonus')->default(0)->after('tokens_purchased');
            }
            if (!Schema::hasColumn('users', 'tokens_makeup')) {
                $table->unsignedInteger('tokens_makeup')->default(0)->after('tokens_bonus');
            }
        });

        if (!Schema::hasTable('member_orders')) {
            Schema::create('member_orders', function (Blueprint $table) {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('kind', 40); // subscription|token|promo
                $table->string('plan_code', 40)->nullable();
                $table->string('label');
                $table->decimal('amount', 10, 2)->default(0);
                $table->string('status', 20)->default('pending'); // pending|paid|cancelled|redeemed
                $table->json('meta')->nullable();
                $table->timestamps();

                $table->index(['user_id', 'created_at']);
                $table->index('status');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('member_orders');

        Schema::table('users', function (Blueprint $table) {
            foreach (['subscription_plan', 'subscription_expires_at', 'tokens_purchased', 'tokens_bonus', 'tokens_makeup'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    if ($col === 'subscription_expires_at') {
                        $table->dropIndex(['subscription_expires_at']);
                    }
                    $table->dropColumn($col);
                }
            }
        });
    }
}
