<?php

namespace App\Console\Commands;

use App\Support\UpsertTouch;
use Illuminate\Console\Command;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class StoreUpcomingEvents extends Command
{
    /**
     * The name and signature of the console command.
     *
     * Run with: php artisan store:upcoming_events
     */
    protected $signature = 'store:upcoming_events';

    /**
     * The console command description.
     */
    protected $description = 'Store odds and scores into upcoming_events table';

    /**
     * Leagues this sync covers (NFL, NCAAF).
     */
    /**
     * 1 = NFL, 2 = CFB, 3 = NBA.
     *
     * Basketball rides the same ingest because it is the same problem: the
     * 4 Core board needs home / away / favs / dogs records, which is what
     * compute:situational-records already works out for football from these
     * rows. Nothing here is sport-specific - the season rule (month >= 8)
     * happens to put an October-to-June season in the right year too.
     *
     * Checked before switching it on: no NBA team_id collides with an NFL
     * or CFB one, and every surface reading this table constrains by an
     * explicit team_id list or an explicit league, so football sees nothing
     * new. See docs/nba-4core-automation.md.
     */
    private const LEAGUES = [1, 2, 3];

    /**
     * Rows per upsert round-trip.
     */
    private const BATCH_SIZE = 500;

    /**
     * Columns refreshed on an existing row. Deliberately excludes id,
     * created_at and the manually maintained columns (is_manual, side,
     * ats_series, game_no_mrt, rvng) so this sync never clobbers them.
     *
     * rvng belongs on that list even though it looks like feed data. The feed
     * carries an rvng column but never fills it, so refreshing from it wrote
     * blank over every code within five minutes of it being set - by Marc's
     * import or by compute:revenge-flags alike. Feed fixtures kept losing
     * their revenge codes while authored ones held theirs, which is what gave
     * it away. New rows still take whatever the feed has on insert.
     */
    private const UPDATE_COLUMNS = [
        'team_name', 'su', 'pf_pa', 'line', 'ou', 'role', 'rot',
        'game_date', 'league', 'season',
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Fetching odds and scores...');

        $now = Carbon::now();
        $batch = [];
        $written = 0;

        // cursor() streams the result set instead of materialising every row in
        // memory the way get() did.
        foreach ($this->buildQuery()->cursor() as $record) {
            $gameDate = $record->event_datetime_input
                            ? Carbon::parse($record->event_datetime_input)
                            : null;

            $season = null;
            if ($gameDate) {
                $season = (string) ($gameDate->month >= 8 ? $gameDate->year : $gameDate->year - 1);
            }

            $batch[] = [
                'event_id'   => $record->event_id,
                'team_id'    => $record->team_id,
                'team_name'  => $record->team_name ?? '',
                'su'         => $record->straight_up_result ?? '',
                'pf_pa'      => $record->points_summary ?? '',
                'line'       => $record->game_line ?? '',
                'ou'         => $record->over_under_result ?? '',
                'role'       => ($record->RH ?? '') . ($record->DF ?? '') . ($record->WLP ?? ''),
                'game_date'  => $gameDate,
                'league'     => $record->league_id,
                'rot'        => $record->rot ?? null,
                'rvng'       => $record->rvng,
                'season'     => $season,
                'created_at' => $now,
                'updated_at' => $now,
            ];

            if (count($batch) >= self::BATCH_SIZE) {
                $written += $this->flush($batch);
                $batch = [];
            }
        }

        $written += $this->flush($batch);

        $this->info("✅ Upcoming events table updated successfully ({$written} rows).");

        return 0;
    }

    /**
     * How close a provisional row's date must be to a real row's date to be
     * considered "the same week" and therefore superseded. Mirrors the
     * window used by schedule:fill-from-prior-season.
     */
    private const PROVISIONAL_WEEK_WINDOW_DAYS = 4;

    /**
     * Write a batch in a single INSERT ... ON DUPLICATE KEY UPDATE, replacing
     * the previous per-row SELECT + UPDATE/INSERT (2 queries per record).
     *
     * Requires the unique index on upcoming_events (event_id, team_id) added by
     * 2026_07_20_100000_add_indexes_for_upcoming_events_sync.
     */
    private function flush(array $batch): int
    {
        if (empty($batch)) {
            return 0;
        }

        // updated_at moves only when a data column moves. Unchanged rows are
        // then a no-op for MySQL - no write, no binlog row image - which
        // matters at one full-league sync every five minutes.
        DB::table('upcoming_events')->upsert(
            $batch,
            ['event_id', 'team_id'],
            UpsertTouch::updateList(self::UPDATE_COLUMNS)
        );

        $this->clearSupersededProvisionalRows($batch);

        return count($batch);
    }

    /**
     * Once a real game lands for a team, any schedule:fill-from-prior-season
     * placeholder for that team in the same week is now known to be wrong
     * (or confirmed) and should be removed rather than shown alongside it.
     */
    private function clearSupersededProvisionalRows(array $batch): void
    {
        foreach ($batch as $record) {
            if (! $record['game_date'] || ! $record['team_id'] || ! $record['season']) {
                continue;
            }

            $from = (clone $record['game_date'])->subDays(self::PROVISIONAL_WEEK_WINDOW_DAYS);
            $to = (clone $record['game_date'])->addDays(self::PROVISIONAL_WEEK_WINDOW_DAYS);

            DB::table('upcoming_events')
                ->where('team_id', $record['team_id'])
                ->where('season', $record['season'])
                ->where('is_provisional', 1)
                ->whereBetween('game_date', [$from, $to])
                ->delete();
        }
    }

    /**
     * Odds + scores + opponent lookup. The result logic is unchanged from the
     * original; the over/under line is parsed once into `ou_line` by the inner
     * query instead of being CAST nine times inside the outer CASE.
     */
    private function buildQuery(): Builder
    {
        $inner = DB::table('odds as od1')
            ->leftJoin('scores as sc', 'od1.event_id', '=', 'sc.event_id')
            ->leftJoin('teams as t1', 'od1.team_id', '=', 't1.team_id')
            ->leftJoin('odds as od2', function ($join) {
                $join->on('od1.event_id', '=', 'od2.event_id')
                     ->on('od1.team_id', '!=', 'od2.team_id');
            })
            ->leftJoin('teams as t2', 'od2.team_id', '=', 't2.team_id')
            ->whereIn('od1.league_id', self::LEAGUES)
            ->select([
                'od1.team_id',
                'od1.event_id',
                'od1.event_datetime_input',
                'od1.league_id',
                // Carried through so the rotation number survives the game.
                // It lives only on odds, and clear:old_records deletes those
                // rows once a game is final - so a rot not copied here is
                // gone for good.
                'od1.rot',
                'od1.rvng',
                'od1.side',
                'od1.game',
                'sc.home_score',
                'sc.away_score',
                't1.team_name as t1_team_name',
                't1.team_information as t1_team_information',
                't2.team_information as t2_team_information',
                DB::raw('CAST(SUBSTRING(od1.ov_un, 2) AS DECIMAL(10,2)) AS ou_line'),
            ]);

        return DB::query()->fromSub($inner, 'e')->select([
            // TEAM NAME BUILDER
            DB::raw("
                CASE
                    WHEN e.side = 'HOME'
                        THEN CONCAT('@ ', e.t1_team_name,
                            CASE WHEN e.t1_team_information = e.t2_team_information THEN ' •' ELSE '' END
                        )
                    ELSE CONCAT(
                            UPPER(e.t1_team_name),
                            CASE WHEN e.t1_team_information = e.t2_team_information THEN ' •' ELSE '' END
                    )
                END AS team_name
            "),

            // SU
            DB::raw("
                CASE
                    -- no score / not played
                    WHEN e.home_score IS NULL
                      OR e.away_score IS NULL
                      OR (e.home_score = 0 AND e.away_score = 0)
                    THEN ''

                    -- This team won, so W. The rows used to be written from the
                    -- opponent's point of view, which put every result on the
                    -- wrong side: Pro-Football-Reference has Denver winning
                    -- 18-15 at Houston, while our Denver row read a 15-18 home
                    -- loss, which was Houston's game.
                    -- CAST is load bearing: scores.home_score and away_score
                    -- are varchar, so a bare comparison is lexicographic and
                    -- '34' > '6' is false. That silently lost every game where
                    -- a two figure score met a one figure one, while pf_pa and
                    -- role were unaffected because CONCAT and arithmetic
                    -- coerce to numbers.
                    WHEN e.side = 'HOME'
                        AND CAST(e.home_score AS SIGNED) > CAST(e.away_score AS SIGNED) THEN 'W'
                    WHEN e.side = 'AWAY'
                        AND CAST(e.away_score AS SIGNED) > CAST(e.home_score AS SIGNED) THEN 'W'
                    WHEN CAST(e.home_score AS SIGNED) = CAST(e.away_score AS SIGNED) THEN 'T'
                    ELSE 'L'
                END AS straight_up_result
            "),

            // PF-PA
            DB::raw("
                CASE
                    WHEN e.home_score IS NULL OR e.away_score IS NULL THEN ''
                    -- This team's score first, then the foe's. It was the other
                    -- way round, which is why every scoreline read as its own
                    -- mirror image against an outside record.
                    WHEN e.side = 'HOME' THEN CONCAT(e.home_score, '-', e.away_score)
                    WHEN e.side = 'AWAY' THEN CONCAT(e.away_score, '-', e.home_score)
                    ELSE ''
                END AS points_summary
            "),

            // Game line, exactly as the feed states it for this team.
            //
            // This used to be TRUNCATE(e.game * -1, 0), which did two wrong
            // things: it flipped the sign, so a road underdog at +6 was stored
            // as -6 and rendered with a favourite's role; and it truncated, so
            // -2.5 became -2 and every half-point was lost. Verified against
            // the market: for GB at DEN on 2026-08-21 the feed says +6 for
            // Green Bay, which matches the posted line.
            //
            // The CASE only guards a zero line so it prints "0" rather than
            // "-0" or "+0" for a pick 'em.
            DB::raw("CASE
                WHEN e.game IS NULL OR TRIM(e.game) = '' THEN ''
                WHEN e.game REGEXP '^[+-]?[0-9]+(\\\\.[0-9]+)?$'
                     AND CAST(e.game AS DECIMAL(10,2)) = 0 THEN '0'
                ELSE TRIM(e.game)
            END AS game_line"),

            // O/U RESULT — ou_line is parsed once by the inner query
            DB::raw("
                CASE
                    WHEN e.away_score IS NULL OR e.home_score IS NULL THEN ''
                    WHEN (e.away_score + e.home_score) > e.ou_line
                        THEN CONCAT(FLOOR(e.ou_line), CASE WHEN MOD(e.ou_line, 1) = 0 THEN '' ELSE CHAR(39) END, ' OVR')
                    WHEN (e.away_score + e.home_score) < e.ou_line
                        THEN CONCAT(FLOOR(e.ou_line), CASE WHEN MOD(e.ou_line, 1) = 0 THEN '' ELSE CHAR(39) END, ' Und')
                    WHEN (e.away_score + e.home_score) = e.ou_line
                        THEN CONCAT(FLOOR(e.ou_line), CASE WHEN MOD(e.ou_line, 1) = 0 THEN '' ELSE CHAR(39) END, ' Tie')
                    ELSE ''
                END AS over_under_result
            "),

            DB::raw("'' AS RH"),
            DB::raw("'' AS DF"),

            // WLP — the ROLE code, to Marc's rule:
            //   1st  R away, H home
            //   2nd  F when the line is < 0 (favourite), D when > 0 (dog),
            //        P when 0 or blank
            //   3rd  our score plus the line against the foe's: more is W,
            //        less is L, equal is P
            //
            // Every letter but the second used to be written from the
            // opponent's side, so an away winner showed as a home loss.
            DB::raw("
                CASE
                    WHEN e.home_score IS NULL OR e.away_score IS NULL THEN ''
                    -- Away dog that covered and won outright keeps its own
                    -- marker. A dog is a positive line, so the test is > 0.
                    WHEN e.side = 'AWAY'
                        AND e.game > 0
                        AND (e.away_score + e.game) > e.home_score
                        AND e.away_score > e.home_score
                    THEN 'ADW'
                    ELSE CONCAT(
                        CASE WHEN e.side = 'HOME' THEN 'H' ELSE 'R' END,
                        CASE
                            WHEN e.game IS NULL OR TRIM(e.game) = '' THEN 'P'
                            WHEN e.game < 0 THEN 'F'
                            WHEN e.game > 0 THEN 'D'
                            ELSE 'P'
                        END,
                        CASE
                            WHEN e.side = 'HOME' AND (e.home_score + e.game) > e.away_score THEN 'W'
                            WHEN e.side = 'HOME' AND (e.home_score + e.game) < e.away_score THEN 'L'
                            WHEN e.side = 'AWAY' AND (e.away_score + e.game) > e.home_score THEN 'W'
                            WHEN e.side = 'AWAY' AND (e.away_score + e.game) < e.home_score THEN 'L'
                            ELSE 'P'
                        END
                    )
                END AS WLP
            "),

            'e.team_id',
            'e.event_id',
            'e.event_datetime_input',
            'e.league_id',
            'e.rot',
            'e.rvng',
        ]);
    }
}
