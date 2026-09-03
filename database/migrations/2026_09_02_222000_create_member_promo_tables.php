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
        Schema::create('member_promo_codes', function (Blueprint $table) {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->string('code', 40)->unique();
            $table->string('label', 120);
            $table->text('description')->nullable();
            $table->string('benefit_type', 20)->default('subscription');
            $table->string('plan_code', 40)->nullable();
            $table->unsignedInteger('grant_days')->nullable();
            $table->unsignedInteger('tokens_bonus')->default(0);
            $table->string('entitled_sport', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->time('daily_start_time')->nullable();
            $table->time('daily_end_time')->nullable();
            $table->json('days_of_week')->nullable();
            $table->string('timezone', 64)->default('America/New_York');
            $table->unsignedInteger('max_redemptions_total')->nullable();
            $table->unsignedInteger('max_redemptions_per_user')->default(1);
            $table->unsignedInteger('redemption_count')->default(0);
            $table->boolean('new_users_only')->default(false);
            $table->json('allowed_user_ids')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->json('meta')->nullable();
            $table->timestamps();
        });

        Schema::create('member_promo_redemptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('promo_code_id')->constrained('member_promo_codes')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamp('redeemed_at');
            $table->uuid('order_uuid')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->boolean('admin_override')->default(false);
            $table->timestamps();
            $table->unique(['promo_code_id', 'user_id']);
        });

        $now = now();
        $promos = config('member_center.promos', []);
        foreach ($promos as $code => $promo) {
            if (! is_array($promo)) {
                continue;
            }
            $plan = $promo['plan'] ?? null;
            DB::table('member_promo_codes')->insert([
                'uuid' => (string) Str::uuid(),
                'code' => strtoupper($code),
                'label' => (string) ($promo['label'] ?? $code),
                'description' => (string) ($promo['label'] ?? ''),
                'benefit_type' => $plan ? 'subscription' : 'tokens',
                'plan_code' => $plan,
                'grant_days' => (int) ($promo['days'] ?? 1),
                'tokens_bonus' => (int) ($promo['tokens_bonus'] ?? 0),
                'is_active' => true,
                'timezone' => config('app.timezone', 'America/New_York'),
                'max_redemptions_per_user' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('member_promo_redemptions');
        Schema::dropIfExists('member_promo_codes');
    }
};
