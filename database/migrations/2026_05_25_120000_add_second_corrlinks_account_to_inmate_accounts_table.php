<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('inmate_accounts', function (Blueprint $table) {
            $table->foreignId('second_corrlinks_account_id')
                ->nullable()
                ->after('corrlinks_account_id')
                ->constrained('corrlinks_accounts')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('inmate_accounts', function (Blueprint $table) {
            $table->dropForeign(['second_corrlinks_account_id']);
            $table->dropColumn('second_corrlinks_account_id');
        });
    }
};
