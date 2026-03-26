<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('corrlinks_accounts', 'google_password')) {
            Schema::table('corrlinks_accounts', function (Blueprint $table) {
                $table->string('google_password')->nullable()->after('password');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('corrlinks_accounts', 'google_password')) {
            Schema::table('corrlinks_accounts', function (Blueprint $table) {
                $table->dropColumn('google_password');
            });
        }
    }
};
