<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * score_buzz_series.su was varchar(3), and the schedule records an overtime
 * result as "W OT" / "L OT" - four characters.
 *
 * The connection runs with strict mode off (config/database.php), so MySQL
 * truncated those to "W O" without complaint. scorebuzz:generate then rebuilt
 * "W OT", compared it against the stored "W O", decided the row had changed and
 * wrote it again - every run, forever. Four NFL rows could never settle, which
 * is precisely the write-on-every-run pattern behind
 * docs/incident-2026-09-21-binlog-growth.md.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Raw, not Doctrine: changing a column type through the schema builder
        // needs doctrine/dbal, which this app does not carry.
        DB::statement('ALTER TABLE `score_buzz_series` MODIFY `su` VARCHAR(6) NULL');

        // Repair what was already clipped. "W O" is not a value anything
        // produces; it only exists as a truncated "W OT".
        DB::table('score_buzz_series')->where('su', 'W O')->update(['su' => 'W OT']);
        DB::table('score_buzz_series')->where('su', 'L O')->update(['su' => 'L OT']);
    }

    public function down(): void
    {
        DB::table('score_buzz_series')->where('su', 'W OT')->update(['su' => 'W O']);
        DB::table('score_buzz_series')->where('su', 'L OT')->update(['su' => 'L O']);
        DB::statement('ALTER TABLE `score_buzz_series` MODIFY `su` VARCHAR(3) NULL');
    }
};
