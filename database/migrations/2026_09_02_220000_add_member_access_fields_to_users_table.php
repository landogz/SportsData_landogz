<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (! Schema::hasColumn('users', 'permission_level')) {
                $table->unsignedTinyInteger('permission_level')->default(0)->after('subscription_expires_at');
            }
            if (! Schema::hasColumn('users', 'entitled_sports')) {
                $table->json('entitled_sports')->nullable()->after('permission_level');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'entitled_sports')) {
                $table->dropColumn('entitled_sports');
            }
            if (Schema::hasColumn('users', 'permission_level')) {
                $table->dropColumn('permission_level');
            }
        });
    }
};
