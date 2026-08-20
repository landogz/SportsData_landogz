<?php

use App\Repositories\CfbPlayoffs2026\CfbConferenceRepository;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cfb_top24_slots', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->unsignedSmallInteger('year')->default(2026);
            $table->string('group_key', 32);
            $table->unsignedTinyInteger('slot');
            $table->string('team_key', 64)->nullable();
            $table->unsignedTinyInteger('rank')->nullable();
            $table->timestamps();

            $table->unique(['year', 'group_key', 'slot']);
            $table->unique(['year', 'team_key']);
            $table->index(['year', 'rank']);
        });

        $groups = CfbConferenceRepository::top24Groups();
        $teams = (new CfbConferenceRepository())->playoffTeams();
        $offset = 0;
        $now = now();

        foreach ($groups as $groupKey => $group) {
            $slotCount = (int) $group['slots'];
            $rankStart = $group['rank_start'] ?? null;

            for ($slot = 1; $slot <= $slotCount; $slot++) {
                $teamKey = $teams[$offset] ?? null;
                $offset++;

                DB::table('cfb_top24_slots')->insert([
                    'id' => (string) Str::uuid(),
                    'year' => 2026,
                    'group_key' => $groupKey,
                    'slot' => $slot,
                    'team_key' => $teamKey,
                    'rank' => $rankStart === null ? null : ($rankStart + $slot - 1),
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cfb_top24_slots');
    }
};
