<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

/**
 * Settles the Status column on the NBA 4 Core board once games are final.
 *
 * Which line settles a play depends on whose it is. A line Marc typed is the
 * number the play was made at, so it grades on that. A line the automation
 * wrote - nba4core:fill, once a morning at 6am, lane marker still in
 * auto_fields - is only where the book opened, and it grades on the feed's
 * closing line instead, which is also stamped back onto the board so the
 * number shown is the number it settled at.
 *
 * That split exists because the board and the odds page disagreed in public.
 * Boston closed -4.5 on 2026-11-11 and won by 5: a cover on /nba-odds, a Loss
 * here, because the board still held the -7 that 6am had written.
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
            ->get(['team_id', 'pf_pa', 'line'])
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
        $relined = 0;
        $lines = [];

        foreach ($rows as $row) {
            $teamFeedId = $idMap[$row->team_id] ?? null;

            if ($teamFeedId === null || in_array((int) $row->team_id, [0, -1], true)) {
                continue;   // the banner and totals rows are not teams
            }

            $result = $results->get($teamFeedId);

            // Whose line is this? auto_fields still naming "line" means nobody
            // has touched the cell since the 6am fill wrote it, so it is the
            // morning number and the book has had all day to move off it. Marc
            // saving the cell drops it from the lane, and from then on his
            // number is the one the play was made at, and nothing here is
            // allowed near it.
            $ours = \App\Support\FieldLanes::owns($row->auto_fields ?? null, 'line');
            $closing = ($result && $ours) ? $this->parseFeedLine($result->line) : null;

            // The game is over, so show the number it closed at - on every row
            // of it, not just the side carrying the play. Both sides of a game
            // sit on this board; relining one and not the other left Boston at
            // -4' facing a Toronto still at +7.
            if ($closing !== null && $this->toMarc($closing) !== trim((string) $row->line)) {
                $lines[$row->id] = $this->toMarc($closing);
                $relined++;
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

            if (! $result) {
                $notFinal++;

                continue;
            }

            [$teamScore, $foeScore] = $this->score($result->pf_pa);

            // A line that is ours settles at the close; one that is Marc's
            // settles at his number.
            $line = $closing ?? $this->parseLine($row->line);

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
        $this->line(sprintf('  grade %d (W %d · L %d · P %d) / no play %d / already set %d / not final %d%s%s',
            count($updates), $graded['Win'], $graded['Loss'], $graded['Push'],
            $noPlay, $alreadySet, $notFinal,
            $relined ? ' / closed off the 6am line '.$relined : '',
            $unreadable ? ' / unreadable line or score '.$unreadable : ''));

        if (! $write) {
            $this->comment('  Dry run - re-run with --write to apply.');

            return self::SUCCESS;
        }

        // One write per row, whether it is taking a verdict, a closing line,
        // or both.
        $writes = [];

        foreach ($lines as $id => $line) {
            $writes[$id]['line'] = $line;
        }

        foreach ($updates as $id => $verdict) {
            $writes[$id]['status'] = $verdict;
        }

        foreach ($writes as $id => $set) {
            DB::table('nba4s')->where('id', $id)->update($set + ['updated_at' => now()]);
        }

        $this->info(sprintf('  wrote %d rows', count($writes)));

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

    /**
     * The feed's notation to a number: "-4.5" is -4.5, "0" is a pick'em.
     *
     * Unsigned is positive, the same reading nba4core:fill gives it on the way
     * in. Anything else returns null and the board's own line settles the row.
     */
    private function parseFeedLine(?string $raw): ?float
    {
        $s = trim((string) $raw);

        if (! preg_match('/^([+-]?)(\d+)(\.5)?$/', $s, $m)) {
            return null;
        }

        $value = (float) $m[2] + (($m[3] ?? '') !== '' ? 0.5 : 0.0);

        return $m[1] === '-' ? -$value : $value;
    }

    /** A number back into Marc's notation: -4.5 is "-4'", 3.0 is "+3", 0 is "0". */
    private function toMarc(float $line): string
    {
        if (abs($line) < 0.001) {
            return '0';
        }

        $whole = (int) abs($line);
        $half = abs(abs($line) - $whole - 0.5) < 0.001;

        return ($line < 0 ? '-' : '+').$whole.($half ? "'" : '');
    }
}
