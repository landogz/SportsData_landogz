<?php

namespace App\Console\Commands;

use App\Services\CfbPlayoffs2026\CfbTop24Service;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Folds cfb4s.Gdata into the columns /cfb-tendencies edits.
 *
 * The two screens grew apart: /cfb4/{id}/edit-tendencies writes a JSON blob on
 * cfb4s, while /cfb-tendencies writes team_situational_records.tend_*, and only
 * the latter is what cfb-matchup renders. Tendency text typed on the cfb4 side
 * was therefore invisible on the site. This copies it across so the tendencies
 * screen is the one place the lines are maintained.
 */
class SyncCfbTendencies extends Command
{
    protected $signature = 'sync:cfb-tendencies
                            {--write : Apply the changes; without it the command only reports}';

    protected $description = 'Copy cfb4s.Gdata tendency lines into team_situational_records.tend_*';

    public function handle(CfbTop24Service $top24): int
    {
        $teamIds = [];
        foreach ($top24->cfb4Groupings() as $group) {
            foreach ($group as $id) {
                $teamIds[] = (int) $id;
            }
        }
        $teamIds = array_values(array_unique(array_filter($teamIds, fn ($id) => $id > 0)));

        $names = DB::table('teams')->whereIn('team_id', $teamIds)->pluck('team_name', 'team_id');

        $rows = DB::table('cfb4s')
            ->where('game', 'today')
            ->whereIn('team_id', $teamIds)
            ->get();

        $write = (bool) $this->option('write');
        $touched = 0;
        $skipped = 0;

        foreach ($rows as $row) {
            $gdata = json_decode($row->Gdata ?? '', true);

            if (! is_array($gdata)) {
                $skipped++;

                continue;
            }

            $values = [];

            foreach (['g1', 'g2', 'g3'] as $group) {
                // Only the first three entries have a home; the editor pads to
                // three and the tendencies screen renders exactly three.
                $items = array_slice($gdata[$group] ?? [], 0, 3);

                foreach ($items as $i => $item) {
                    $text = trim((string) ($item['description'] ?? ''));

                    // Gdata wins, but an empty box is not an edit — leaving the
                    // blank out means a line typed on the tendencies screen is
                    // not wiped by a cfb4 row that was never filled in.
                    if ($text !== '') {
                        $values["tend_{$group}_line".($i + 1)] = $text;
                    }
                }
            }

            if (! $values) {
                $skipped++;

                continue;
            }

            $this->line(sprintf(
                '  %-20s %d line%s  %s',
                $names[$row->team_id] ?? $row->team_id,
                count($values),
                count($values) === 1 ? '' : 's',
                implode(' | ', array_slice(array_values($values), 0, 2))
            ));

            if ($write) {
                $values['updated_at'] = now();

                DB::table('team_situational_records')->updateOrInsert(
                    ['team_id' => $row->team_id, 'league' => 2],
                    $values
                );
            }

            $touched++;
        }

        $this->newLine();
        $this->info(sprintf(
            '%s %d team%s (%d cfb4 rows had nothing to copy).',
            $write ? 'Updated' : 'Would update',
            $touched,
            $touched === 1 ? '' : 's',
            $skipped
        ));

        if (! $write) {
            $this->comment('Dry run — re-run with --write to apply.');
        }

        return self::SUCCESS;
    }
}
