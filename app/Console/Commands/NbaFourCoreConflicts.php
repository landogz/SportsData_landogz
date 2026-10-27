<?php

namespace App\Console\Commands;

use App\Support\FieldLanes;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Find the games where the 4 Core board contradicts itself, and ghost them.
 *
 * A game has two rows. If only one of them carries a Play On, the board is
 * saying one thing and the grader can settle it. If both carry one, the board
 * is recommending both sides of the same game - there is no bet that wins, and
 * no result worth grading. That is the conflict, and Marc's answer to it is the
 * ghost: on 2026-10-25 Brooklyn's row said play Indiana while Indiana's said
 * play Brooklyn, and he ghosted both by hand.
 *
 * Pairing is arithmetic, not name matching. The feed's rotation numbers are
 * consecutive per game and odd/even by side, so sorting the board by rot and
 * taking neighbours identifies the two rows of a game without reading a single
 * team name - which is the part that goes wrong elsewhere. Marc asked for
 * exactly this: "the odd/even ROT sequence needs to be baked in, not manual".
 *
 * It only ever writes Ghost, and only onto a row with no status. Win, Loss,
 * Push, Rain, Rain1 and Misc are left exactly as found - a row someone has
 * already settled is not a row to ghost.
 */
class NbaFourCoreConflicts extends Command
{
    protected $signature = 'nba4core:conflicts
        {--board=today : Which board to inspect, today or yesterday}
        {--write : Ghost the conflicted rows; without it the command only reports}';

    protected $description = 'Ghost 4 Core games where both sides carry a Play On';

    private const LEAGUE_ID = 3;

    public function handle(): int
    {
        $board = (string) $this->option('board');

        if (! in_array($board, ['today', 'yesterday'], true)) {
            $this->error("  --board must be today or yesterday, got \"{$board}\"");

            return self::FAILURE;
        }

        $write = (bool) $this->option('write');

        $names = DB::table('teams')->where('league_id', self::LEAGUE_ID)
            ->pluck('team_name', 'id');

        $rows = DB::table('nba4s')
            ->where('game', $board)
            ->whereNotIn('team_id', [0, -1])
            ->whereNotNull('rot')
            ->orderBy('rot')
            ->get();

        if ($rows->isEmpty()) {
            $this->warn("  no rows on the {$board} board carry a rot yet - run nba4core:fill first");

            return self::SUCCESS;
        }

        $byRot = [];
        foreach ($rows as $row) {
            $byRot[(int) $row->rot] = $row;
        }
        ksort($byRot);

        $pairs = $this->pairByRot($byRot);

        $conflicts = [];
        $alreadySet = 0;
        $alreadyGhost = 0;

        foreach ($pairs as [$a, $b]) {
            if (trim((string) $a->foe_play) === '' || trim((string) $b->foe_play) === '') {
                continue;   // at most one side is played - nothing to resolve
            }

            foreach ([$a, $b] as $row) {
                $status = trim((string) $row->status);

                if ($status === 'Ghost') {
                    $alreadyGhost++;

                    continue;
                }

                if ($status !== '' && $status !== 'today') {
                    $alreadySet++;   // someone already settled this row

                    continue;
                }

                $conflicts[$row->id] = $row;
            }

            $this->line(sprintf('  conflict: %s (rot %d) and %s (rot %d) are both played',
                $names[$a->team_id] ?? $a->team_id, $a->rot,
                $names[$b->team_id] ?? $b->team_id, $b->rot));
        }

        $this->line(sprintf('  %s board: %d rows, %d games paired by rot, %d unpaired',
            $board, $rows->count(), count($pairs), $rows->count() - count($pairs) * 2));
        $this->line(sprintf('  to ghost %d / already ghosted %d / already settled, left alone %d',
            count($conflicts), $alreadyGhost, $alreadySet));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        foreach ($conflicts as $id => $row) {
            DB::table('nba4s')->where('id', $id)->update([
                'status' => 'Ghost',
                'auto_fields' => FieldLanes::claim($row->auto_fields ?? null, ['status']),
                'updated_at' => now(),
            ]);
        }

        $this->info(sprintf('  ghosted %d row(s)', count($conflicts)));

        return self::SUCCESS;
    }

    /**
     * The two sides of a game are consecutive rotation numbers. Walk the sorted
     * list and take neighbours that differ by one, skipping anything already
     * taken so a missing mate cannot drag the next game into a false pair.
     *
     * @param  array<int, object>  $byRot
     * @return list<array{0:object,1:object}>
     */
    private function pairByRot(array $byRot): array
    {
        $rots = array_keys($byRot);
        $pairs = [];
        $used = [];

        for ($i = 0; $i < count($rots) - 1; $i++) {
            $a = $rots[$i];
            $b = $rots[$i + 1];

            if (isset($used[$a]) || isset($used[$b]) || $b !== $a + 1) {
                continue;
            }

            $pairs[] = [$byRot[$a], $byRot[$b]];
            $used[$a] = true;
            $used[$b] = true;
            $i++;
        }

        return $pairs;
    }
}
