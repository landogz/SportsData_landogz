<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Settles the Status column on the NBA 4 Core board once games are final.
 *
 * It grades against the line written on the board, not the one the feed
 * carries. Marc's line is the one the play was made at, and the two can differ
 * by a point once the book has moved.
 *
 * Only ever writes Win, Loss or Push. Ghost, Rain and Rain1 are editorial -
 * they say something about the row rather than the result - so a row that
 * already carries a status is left exactly as it is.
 *
 * Runs before the rollover, while the games are still on the "today" board.
 *
 * Which slate that is depends on when you run it. The overnight run fires at
 * 2:30am, by which time Carbon::today() is the date of games that have not
 * been played yet - last night's games, the ones actually on the board, carry
 * yesterday's date. So the scheduled run passes --yesterday. Without it the
 * command looked for finals on a slate that had not started, found none, and
 * reported "nothing final yet" every single night.
 */
class NbaFourCoreGrade extends Command
{
    protected $signature = 'nba4core:grade
        {--date= : The slate to grade, Y-m-d; defaults to today}
        {--yesterday : Grade the previous day\'s slate - what an overnight run wants}
        {--board=today : Which board to settle, today or yesterday; yesterday backfills a night the 2:30 run missed}
        {--write : Apply; without it the command only reports}';

    protected $description = 'Settle Win / Loss / Push on the NBA 4 Core board from the final score';

    private const LEAGUE_ID = 3;

    public function handle(): int
    {
        $board = (string) $this->option('board');

        if (! in_array($board, ['today', 'yesterday'], true)) {
            $this->error("  --board must be today or yesterday, got \"{$board}\"");

            return self::FAILURE;
        }

        // The yesterday board holds yesterday's slate, so grading it without
        // naming a date means that one - not today's, which is the default
        // the scheduled run on the today board wants.
        $date = match (true) {
            (bool) $this->option('date') => Carbon::parse($this->option('date')),
            (bool) $this->option('yesterday') => Carbon::yesterday(),
            $board === 'yesterday' => Carbon::yesterday(),
            default => Carbon::today(),
        };
        $write = (bool) $this->option('write');

        // The board keys teams by teams.id; upcoming_events by teams.team_id.
        $idMap = DB::table('teams')->where('league_id', self::LEAGUE_ID)
            ->pluck('team_id', 'id');   // teams.id => teams.team_id

        $results = DB::table('upcoming_events')
            ->where('league', self::LEAGUE_ID)
            ->whereBetween('game_date', [
                $date->copy()->startOfDay()->toDateTimeString(),
                $date->copy()->endOfDay()->toDateTimeString(),
            ])
            ->whereNotIn(DB::raw('COALESCE(su, "")'), ['', 'Z'])
            ->get(['team_id', 'pf_pa'])
            ->keyBy('team_id');

        if ($results->isEmpty()) {
            $this->warn('  nothing final on '.$date->toDateString().' yet');

            return self::SUCCESS;
        }

        $rows = DB::table('nba4s')->where('game', $board)->get();

        $updates = [];
        $graded = ['Win' => 0, 'Loss' => 0, 'Push' => 0];
        $noPlay = 0;
        $alreadySet = 0;
        $notFinal = 0;
        $unreadable = 0;

        foreach ($rows as $row) {
            $teamFeedId = $idMap[$row->team_id] ?? null;

            if ($teamFeedId === null || in_array((int) $row->team_id, [0, -1], true)) {
                continue;   // the banner and totals rows are not teams
            }

            if (trim((string) $row->foe_play) === '') {
                $noPlay++;

                continue;
            }

            // Ghost, Rain, a result someone already entered - all theirs.
            $status = trim((string) $row->status);
            if ($status !== '' && $status !== 'today') {
                $alreadySet++;

                continue;
            }

            $result = $results->get($teamFeedId);
            if (! $result) {
                $notFinal++;

                continue;
            }

            [$teamScore, $foeScore] = $this->score($result->pf_pa);
            $line = $this->parseLine($row->line);

            if ($teamScore === null || $line === null) {
                $unreadable++;

                continue;
            }

            // foe_play holds teams.id, same space as nba4s.team_id, so the play
            // is on this row's team when the two match.
            $onThisTeam = (int) $row->foe_play === (int) $row->team_id;
            $margin = $onThisTeam ? $teamScore - $foeScore : $foeScore - $teamScore;
            $spread = $onThisTeam ? $line : -$line;

            $cover = $margin + $spread;
            $verdict = abs($cover) < 0.001 ? 'Push' : ($cover > 0 ? 'Win' : 'Loss');

            $updates[$row->id] = $verdict;
            $graded[$verdict]++;
        }

        $this->line(sprintf('  %s board · %s: %d final on the feed',
            $board, $date->toDateString(), $results->count()));
        $this->line(sprintf('  grade %d (W %d · L %d · P %d) / no play %d / already set %d / not final %d%s',
            count($updates), $graded['Win'], $graded['Loss'], $graded['Push'],
            $noPlay, $alreadySet, $notFinal,
            $unreadable ? ' / unreadable line or score '.$unreadable : ''));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        foreach ($updates as $id => $verdict) {
            DB::table('nba4s')->where('id', $id)->update(['status' => $verdict, 'updated_at' => now()]);
        }

        $this->info(sprintf('  wrote %d rows', count($updates)));

        return self::SUCCESS;
    }

    /** "129-125" => [129, 125] */
    private function score(?string $pfPa): array
    {
        return preg_match('/(\d+)\D+(\d+)/', (string) $pfPa, $m)
            ? [(int) $m[1], (int) $m[2]]
            : [null, null];
    }

    /**
     * Marc's notation to a number: "-3'" is -3.5, "+4" is 4.
     *
     * "+\- 1" and anything else freehand returns null - the row is reported as
     * unreadable rather than graded on a guess.
     */
    private function parseLine(?string $raw): ?float
    {
        $s = trim((string) $raw);

        if (! preg_match('/^([+-]?)(\d+)(\x27?)$/', $s, $m)) {
            return null;
        }

        $value = (float) $m[2] + ($m[3] !== '' ? 0.5 : 0.0);

        return $m[1] === '-' ? -$value : $value;
    }
}
