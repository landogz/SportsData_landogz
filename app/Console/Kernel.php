<?php

namespace App\Console;

use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Console\Kernel as ConsoleKernel;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;

class Kernel extends ConsoleKernel
{
    /**
     * The Artisan commands provided by your application.
     *
     * @var array
     */
 protected $commands = [
    Commands\StoreOddsDetails::class,
    Commands\ClearOldRecords::class,
    Commands\StoreUpcomingEvents::class,
    Commands\TestSUNFL::class,
    Commands\MlbScrapeSchedule::class,
    Commands\MlbUpdateResults::class,
    Commands\MlbQualify::class,
    Commands\MlbSyncDonbest::class,
    Commands\MlbSyncOddsTableLines::class,
    Commands\Twominutes4dGradeCommand::class,
    Commands\Twominutes4dBackfillWeeksCommand::class,
    // Commands\NbaFetchGames::class,
];
    //dsfsdfs
    /**
     * Define the application's command schedule.
     *
     * @param  \Illuminate\Console\Scheduling\Schedule  $schedule
     * @return void
     */
    protected function schedule(Schedule $schedule)
    {
        // $schedule->command('inspire')->hourly();
        $schedule->command('oddsscores:store')->everyMinute()->runInBackground();
        $schedule->command('clear:old_records')->twiceDaily(4, 10)->runInBackground();
        $schedule->command('cache:clear')->hourly()->runInBackground();
        // The odds pipeline, in order.
        //
        // Everything after the sync reads what the sync writes. These used to
        // be five separate everyFiveMinutes entries, which fire in the same
        // minute and run in parallel - so the four readers saw the previous
        // tick's rows and a finished game took two cycles to reach the cards.
        // A comment claimed they followed the sync; nothing made them.
        //
        // Run sequentially instead. The whole pipeline should take seconds,
        // and cron starts a fresh schedule:run each minute, so holding this
        // slot does not delay anything else.
        //
        // One command failing does not stop the rest: the sync talks to an
        // external feed and can fail on its own, and the readers still have
        // the previous sync's rows to work from.
        $schedule->call(function () {
            foreach ([
                'store:upcoming_events',
                'compute:revenge-flags',
                'compute:situational-records',
                'compute:quarter-records',
                'compute:header-wings',
            ] as $command) {
                try {
                    Artisan::call($command);
                } catch (\Throwable $e) {
                    Log::error("Odds pipeline: {$command} failed", ['error' => $e->getMessage()]);
                }
            }
            // Bounded to recent games: without --days this graded the whole
            // season every tick, which is what made the run take minutes and
            // what filled the binlog (see Twominutes4dGradingService).
            $gradeDays = (int) config('twominutes_4d.grade_window_days', 10);
            foreach (['cfb', 'nfl'] as $sport) {
                try {
                    Artisan::call('twominutes4d:grade', ['sport' => $sport, '--days' => $gradeDays]);
                } catch (\Throwable $e) {
                    Log::error("Odds pipeline: twominutes4d:grade {$sport} failed", ['error' => $e->getMessage()]);
                }
            }
            // Score Buzz series, from the rows the sync just wrote. Until now
            // this was run by hand, so the board sat a month behind whenever
            // nobody remembered it.
            //
            // Same two rules as the rest of the pipeline: bounded to games that
            // can still change, and it compares every row against what is on
            // file before writing, so a tick with no new results reports
            // "changed 0" and touches nothing. Ten runs in a row moved no
            // updated_at at all. Roughly 0.3s per league, which keeps the
            // "whole pipeline should take seconds" above honest.
            // 3 (NBA) joined on 26 Nov 2026, for the homepage Score Buzz
            // pulse. It is the smallest of the three - 30 teams and ~300 games
            // a season against CFB's thousands - and it holds to the same two
            // rules: the first full backfill of 312 rows ran in 0.35s, the
            // repeat reported "new 0 / changed 0 / unchanged 312" in 0.17s,
            // and the bounded call the schedule actually makes is 0.15s. So
            // the 0.3s per league above still covers it.
            foreach ([1, 2, 3] as $league) {
                try {
                    Artisan::call('scorebuzz:generate', ['--league' => $league, '--days' => 10]);
                } catch (\Throwable $e) {
                    Log::error("Odds pipeline: scorebuzz:generate league {$league} failed", ['error' => $e->getMessage()]);
                }
            }
        })->everyFiveMinutes()
          ->name('odds-pipeline')
          // Overlap guard. This was left off while cron ran as root/ec2-user
          // and could not write the file cache store under storage/; cron
          // has run as apache since 2026-07-31 (see the apache crontab), the
          // same user that already holds the mlb:qualify and nba:fetch-games
          // locks there. name() must come first: a closure event needs it
          // for the lock key. The 10-minute expiry means a run that dies
          // without releasing cannot wedge the pipeline for the default day.
          //
          // Two things to know: running this by hand as ec2-user while the
          // scheduler is live will fail on the lock (storage-permissions.md);
          // and the hourly cache:clear above flushes this store, so a lock
          // held at the top of the hour is dropped - a small, known hole.
          //
          // Why it matters now: twominutes4d:grade is a read-modify-write,
          // not an upsert, so two copies racing is not harmless the way the
          // original all-upsert pipeline was (incident-2026-09-21).
          ->withoutOverlapping(10);
        $schedule->command('sunfl:test')->hourly()->everyFiveMinutes()->runInBackground();
        $schedule->command('nba:fetch-games')->everyMinute()->withoutOverlapping()->runInBackground();
        // The NBA 4 Core day, in order. Tip-offs run to about 10:40pm ET, so
        // the last game is final by 1:15am.
        //
        //   2:30  grade      settle Win/Loss/Push while the games are still
        //                    on the today board. --yesterday because at
        //                    2:30am the board holds games that carry
        //                    yesterday's date; without it it graded nothing.
        //   5:55  rollover   today becomes yesterday; a clean today opens
        //   6:00  fill       tonight's line and foe land on it
        //   6:05  records    the qualifying splits
        //
        // The order matters: the fill writes into whatever is labelled today,
        // so without the rollover ahead of it tonight's lines would land on
        // last night's games.
        //
        // Flags are passed as bare positional values, NOT ['--write' => true].
        // Laravel 8's Schedule::compileParameters() has no is_bool branch (it
        // arrived in 9), so a keyed true renders as --write=1 and Symfony
        // rejects a value on a flag: the command dies with "The --write option
        // does not accept a value" before it does anything. All four of these
        // failed that way, every night, until 2026-10-23. A keyed true leaves
        // no trace on the board, so the only symptom is a board that silently
        // never updates - check schedule:list renders the flag bare.
        $schedule->command('nba4core:grade', ['--write', '--yesterday'])
            ->dailyAt('02:30')
            ->timezone('America/New_York')
            ->withoutOverlapping(10)
            ->runInBackground();
        // Inmate Exchange All TXT for generation history (API + disk).
        // 2:00 AM ET sits inside the 1–6 AM window, so yesterday + today are
        // written into storage/insidescore/inmate-exchange/{date}/all.txt.
        // 3:30 AM ET overwrites the same all.txt once late finals are in.
        $schedule->command('insidescore:inmate-exchange-all')
            ->dailyAt('02:00')
            ->timezone('America/New_York')
            ->withoutOverlapping(15)
            ->runInBackground();
        $schedule->command('insidescore:inmate-exchange-all')
            ->dailyAt('03:30')
            ->timezone('America/New_York')
            ->withoutOverlapping(15)
            ->runInBackground();
        // Refuses to run twice in a day on its own: rolling a second time
        // would discard a real board, and a scheduler that fires late or
        // twice must not be able to do that.
        $schedule->command('nba4core:rollover', ['--write'])
            ->dailyAt('05:55')
            ->timezone('America/New_York')
            ->withoutOverlapping(10)
            ->runInBackground();
        // Tonight's line and foe onto the 4 Core board, once a morning.
        // 6am ET because the feed publishes a night's games the afternoon
        // before, so the board is ready before anyone opens it. The app runs
        // on New York time already; the timezone is named anyway so this does
        // not move if that ever changes.
        //
        // One run a day means the board holds the morning line, and nothing
        // follows the book during the day - see the note on nba4core:records.
        // What does catch up is the 2:30 grade: once a game is final it
        // settles on the closing line and writes that number onto the board,
        // for any row whose line the lane still says is ours. So the board
        // reads as the 6am line all day and as the closing line afterwards.
        $schedule->command('nba4core:fill', ['--write'])
            ->dailyAt('06:00')
            ->timezone('America/New_York')
            ->withoutOverlapping(8)
            ->runInBackground();
        // The qualifying Core records, from what compute:situational-records
        // worked out on the pipeline above. Records only move when a game
        // finishes, and those finish overnight, so a morning run is the right
        // shape for this one - it is the fill above that pays for being daily.
        $schedule->command('nba4core:records', ['--write'])
            ->dailyAt('06:05')
            ->timezone('America/New_York')
            ->withoutOverlapping(8)
            ->runInBackground();

        // Pay After Win: settle holds as soon as the plays have graded.
        //
        // This one MOVES MONEY. It captures the card of anyone whose PAW pick
        // won, and releases the hold on everyone else. Read CollectPawHolds
        // before changing the timing or the window.
        //
        // Every fifteen minutes. Grading is not on this schedule and not in
        // this app: devexperts runs sdx-grading.sh every 10 minutes, so
        // outcomes land continuously. Polling at a similar cadence means a
        // card is captured, or a hold released, within about a quarter of an
        // hour of the play grading instead of at the next morning's sweep.
        //
        // That gap is worth closing because card authorisations EXPIRE. The
        // longer the wait between "the play graded" and "the card is
        // captured", the more holds are lost to expiry — and the longer a
        // buyer sits on a pending charge for a play that already lost.
        //
        // ONE schedule entry, deliberately. The obvious alternative was a
        // frequent run narrowed to holds a pick.graded webhook had flagged,
        // plus this one as a daily backstop. That is unsafe: the overlap
        // mutex is sha1($expression.$command) (Scheduling\Event::mutexName),
        // so two entries for the same command hold DIFFERENT locks and can
        // run at once — both selecting the same 'authorized' hold and both
        // capturing it. Polling everything every fifteen minutes needs no
        // second entry and cannot race itself.
        //
        // The webhook therefore does not decide anything here. Whether a card
        // is charged still comes from picks.outcome_wl gated on is_done, read
        // fresh each run. Two sources of truth for that is how money goes
        // wrong; the webhook's recorded outcome is for visibility.
        //
        // Cost of running 96 times a day instead of once. Measured
        // 2026-12-04, warm: an idle run is ONE query on the default
        // connection and 0.001s; seven holds is still ONE query there plus a
        // single prefetch of every outcome on the picks connection, 0.002s.
        // Never one query per hold. At this cadence the real per-run cost is
        // the framework boot the cron pays anyway, not this command, and the
        // real cost at scale is the gateway call per settling hold.
        //
        // --days=21 bounds it to holds that can still be collected; card
        // authorisations do not survive much longer, and an older one needs a
        // human, not another attempt.
        //
        // Safe to repeat: a settled hold is no longer 'authorized', so the
        // next run cannot pick it up again and reports "captured 0 / voided
        // 0".
        //
        // A capture that FAILS is left 'authorized' on purpose, so the next
        // tick retries it — which absorbs a transient outage. But a hold that
        // can NEVER settle would be retried 96 times a day forever, so the
        // command parks one after MAX_FAILURES consecutive failures and
        // reports it every run instead. Parked is not resolved; it is the
        // point where a person, not a retry, is what is missing.
        // --include-parked picks them up again once the cause is fixed.
        //
        // Grading is done in the Experts app, so the outcome is read from the
        // picks connection — which must point at the database that app grades
        // into (see the command's own note; locally it does not).
        //
        // Nothing is charged while ANET_ENABLED is false — the command stops
        // with "Gateway not configured" before it reaches the gateway.
        $schedule->command('picks:collect-paw')
            ->everyFifteenMinutes()
            ->withoutOverlapping(30)
            ->runInBackground();

        // Find checkouts that never finished.
        //
        // Checkout writes its rows 'pending', charges, then records the
        // answer. If the request dies between the charge and that write, the
        // rows stay 'pending' — and 'pending' entitles the buyer to nothing,
        // so a cart that WAS charged leaves someone who paid and got no
        // picks. The webhook cannot rescue it either: it matches on
        // gateway_transaction_id, the field the dead request never wrote.
        //
        // Hourly, not every fifteen minutes. A row is not even considered
        // until it is 15 minutes old — an Accept.js token expires in about
        // that long, so anything younger may still legitimately be
        // mid-charge — and these are rare. Checking four times as often would
        // find nothing four times as often.
        //
        // READ-ONLY as scheduled. The write path is --abandon, which is
        // deliberately not passed here: it closes out rows that provably
        // never reached the gateway, and that judgement belongs to a person
        // looking at the list, not to a timer. So a repeat run writes
        // nothing, every run prints "at risk N / abandoned N / marked 0", and
        // the whole table is one bounded query — no query per row.
        //
        // Exits non-zero while anything is at risk, which is the point: money
        // may be unaccounted for and a clean-looking run would hide it.
        $schedule->command('picks:reconcile-orders')
            ->hourly()
            ->withoutOverlapping(30)
            ->runInBackground();

        // MLB 2026 pipeline
        $schedule->command('mlb:update-results')->dailyAt('06:00')->runInBackground();
        // Persist qualifiers to mlb_qualifiers for today’s board (non-final games only, automatic refresh)
        $schedule->command('mlb:qualify')
            ->everyTenMinutes()
            ->withoutOverlapping(8)
            ->runInBackground();
        // One full pass on the previous calendar day (including finals) for history, Y’Day, admin.
        // Bare flag, not ['--yesterday' => true] - see the note on the NBA block
        // above. Keyed, it rendered as --yesterday=1 and Symfony rejected the
        // value, so this pass had never once run. Caught 2026-10-23 while
        // chasing the same bug on nba4core; the every-ten-minutes pass above
        // takes no parameters, which is why only this one was affected and
        // why today's board always looked fine.
        $schedule->command('mlb:qualify', ['--yesterday'])
            ->dailyAt('10:00')
            ->withoutOverlapping(60)
            ->runInBackground();
        $schedule->command('mlb:update-results')
            ->everyFiveMinutes()
            ->between('19:00', '02:00')
            ->runInBackground();
        $schedule->command('mlb:sync-donbest')
            ->everyFifteenMinutes()
            ->runInBackground();
        $schedule->command('mlb:sync-odds-table-lines')
            ->everyTenMinutes()
            ->runInBackground();

        // Four Core calendar-year reset (1/1–12/31 ET). Archives prior live
        // season and opens the clock year at 0-0 without waiting on traffic.
        $schedule->command('fourcore:ensure-calendar-season')
            ->dailyAt('00:05')
            ->timezone('America/New_York')
            ->runInBackground();

        // InsideScore renewal notices — 24th 09:00 ET.
        // Bound window: sub_exp_date in [run−14d, run+37d]; payee_email required.
        // Writes: mail queue only (opt-out table on unsubscribe). No inmate row writes.
        $schedule->command('insidescore:send-renewal-notices')
            ->monthlyOn(24, '09:00')
            ->timezone('America/New_York')
            ->withoutOverlapping(30);
    }

    /**
     * Register the commands for the application.
     *
     * @return void
     */
    protected function commands()
    {
        $this->load(__DIR__.'/Commands');

        require base_path('routes/console.php');
    }
}
