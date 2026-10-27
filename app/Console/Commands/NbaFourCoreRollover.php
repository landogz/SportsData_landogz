<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Moves the NBA 4 Core board on a day: today becomes yesterday, and a fresh
 * today is opened.
 *
 * This is the scheduled version of the "Set this as Yesterday Data" button in
 * /nba4. That button does the same three steps outside a transaction, so a
 * failure part-way through leaves yesterday deleted, today relabelled and no
 * today at all - a lost board with nothing to roll back to. Here the three
 * steps are one transaction.
 *
 * What carries over and what does not:
 *
 *   cleared   line · foe · foe_play · status · day · Active
 *             These describe one night. The 6am fill puts line and foe back;
 *             a result and a play belong to the game that has just gone.
 *
 *   kept      home · favs · away · dogs · series and the stat blobs
 *             These are season-long. Clearing them would throw away the
 *             records the board exists to show.
 *
 * The button copies everything forward, which is why Marc clears cells each
 * morning. Pass --carry-all to reproduce that behaviour exactly.
 */
class NbaFourCoreRollover extends Command
{
    protected $signature = 'nba4core:rollover
        {--carry-all : Copy every column forward, as the admin button does}
        {--force : Roll again even if the board was already rolled today}
        {--write : Apply; without it the command only reports}';

    protected $description = 'Move the NBA 4 Core board on a day: today becomes yesterday';

    private const LEAGUE_ID = 3;

    /** Emptied on the new day unless --carry-all. */
    // auto_fields rides with them: it says which of these cells the
    // automation wrote, so clearing the cells without clearing the marker
    // would leave the next morning's fill thinking it still owned an empty
    // cell that Marc may since have claimed.
    private const PER_DAY = ['line', 'foe', 'rot', 'foe_play', 'status', 'day', 'Active', 'auto_fields'];

    /** Not teams: the banner and the running totals. */
    private const PSEUDO = [0, -1];

    public function handle(): int
    {
        $write = (bool) $this->option('write');
        $carryAll = (bool) $this->option('carry-all');

        // Rows that belong on the board: NBA teams, plus the banner. The totals
        // row is left where it is, as the button does.
        $today = DB::table('nba4s as n')
            ->leftJoin('teams as t', 't.id', '=', 'n.team_id')
            ->where('n.game', 'today')
            ->where('n.team_id', '<>', -1)
            ->where(function ($q) {
                $q->where('n.team_id', 0)->orWhere('t.league_id', self::LEAGUE_ID);
            })
            ->select('n.*')
            ->get();

        if ($today->isEmpty()) {
            $this->warn('  nothing on the today board to roll');

            return self::SUCCESS;
        }

        // Rolling twice in a day would discard a real day's board, and a
        // scheduler that fires late or twice must not be able to do that.
        $newest = $today->max('created_at');
        $alreadyRolled = $newest && Carbon::parse($newest)->isToday();

        if ($alreadyRolled && ! $this->option('force')) {
            $this->warn(sprintf('  already rolled today (newest row created %s) - use --force to roll again', $newest));

            return self::SUCCESS;
        }

        $this->line(sprintf('  %d rows to roll · yesterday holds %d · clearing %s',
            $today->count(),
            DB::table('nba4s')->where('game', 'yesterday')->count(),
            $carryAll ? 'nothing (--carry-all)' : implode(', ', self::PER_DAY)));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        $fresh = $today->map(function ($row) use ($carryAll) {
            $new = (array) $row;
            unset($new['id']);
            $new['game'] = 'today';
            $new['created_at'] = now();
            $new['updated_at'] = now();

            if (! $carryAll) {
                foreach (self::PER_DAY as $column) {
                    // The banner is not a team row; its columns carry the
                    // header text rather than a night's play.
                    if (! in_array((int) $row->team_id, self::PSEUDO, true)) {
                        $new[$column] = null;
                    }
                }
            }

            return $new;
        })->all();

        DB::transaction(function () use ($today, $fresh) {
            DB::table('nba4s')->where('game', 'yesterday')->delete();

            DB::table('nba4s')->whereIn('id', $today->pluck('id'))->update(['game' => 'yesterday']);

            foreach (array_chunk($fresh, 100) as $chunk) {
                DB::table('nba4s')->insert($chunk);
            }
        });

        $this->info(sprintf('  rolled %d rows; a fresh today is open', count($fresh)));

        return self::SUCCESS;
    }
}
