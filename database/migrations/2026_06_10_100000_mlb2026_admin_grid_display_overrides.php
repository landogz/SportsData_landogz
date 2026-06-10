<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mlb2026_admin_grid_entries', function (Blueprint $table) {
            $table->json('field_overrides')->nullable()->after('mrt_wl');
            $table->boolean('hidden')->default(false)->after('field_overrides');
        });
    }

    public function down(): void
    {
        Schema::table('mlb2026_admin_grid_entries', function (Blueprint $table) {
            $table->dropColumn(['field_overrides', 'hidden']);
        });
    }
};
