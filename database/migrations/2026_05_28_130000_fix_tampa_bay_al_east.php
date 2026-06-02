<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('mlb_teams')
            ->whereIn('team_id', ['TAM', 'TBR', 'TB'])
            ->update([
                'division'     => 'AL East',
                'conference'   => 'AL',
                'abbreviation' => 'TB',
            ]);
    }

    public function down(): void
    {
        // Non-reversible — division was corrected for Matrix board.
    }
};
