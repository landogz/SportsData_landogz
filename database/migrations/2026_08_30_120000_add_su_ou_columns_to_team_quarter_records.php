<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * SU and OU counterparts for the Qx card header.
 *
 * The existing columns hold the against-the-spread splits; these hold the same
 * four figures decided on the scoreline and on the total, so the banner can
 * follow the card's SU / ATS / OU toggle.
 */
return new class extends Migration
{
    private const BUCKETS = ['home', 'away', 'favs', 'dogs', 'picks'];

    private const PREFIXES = ['su_', 'ou_'];

    public function up(): void
    {
        Schema::table('team_quarter_records', function (Blueprint $table) {
            foreach (self::PREFIXES as $prefix) {
                foreach (self::BUCKETS as $bucket) {
                    foreach (['w', 'l'] as $outcome) {
                        $column = "{$prefix}{$bucket}_{$outcome}";
                        if (! Schema::hasColumn('team_quarter_records', $column)) {
                            $table->integer($column)->default(0);
                        }
                    }
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('team_quarter_records', function (Blueprint $table) {
            $columns = [];
            foreach (self::PREFIXES as $prefix) {
                foreach (self::BUCKETS as $bucket) {
                    foreach (['w', 'l'] as $outcome) {
                        $column = "{$prefix}{$bucket}_{$outcome}";
                        if (Schema::hasColumn('team_quarter_records', $column)) {
                            $columns[] = $column;
                        }
                    }
                }
            }
            if ($columns !== []) {
                $table->dropColumn($columns);
            }
        });
    }
};
