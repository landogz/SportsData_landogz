# Incident: MySQL binlog growth and odds-pipeline pileup (2026-09-21)

**Status:** resolved in code (`6ff689ad`, merged 2026-09-21); follow-ups listed at the end.
**Second occurrence.** A `my.cnf` comment dated 2024-03-04 records the same symptom
("high turnover in data was eating up a lot of disk space with binlogs") being handled
by cutting binlog retention from 30 to 7 days. Retention treats the symptom; this
document records the cause so the next occurrence is caught in review, not on disk.

## Summary

The `odds-pipeline` scheduler closure ran `twominutes4d:grade cfb` and `nfl` every
five minutes with no scope, so it visited **every `twominutes_4d_records` row for the
season** on every tick. The grader stamped `graded_at = now()` before `save()`, so
**every row was UPDATEd whether or not its grades had changed**. Under MySQL's default
`binlog_format=ROW` / `binlog_row_image=FULL`, each of those updates wrote the full
before- and after-image of a row that carries a `LONGTEXT` column.

Result: ~150 MB/h of binlog (~2.5 GB/day), `twominutes_4d_records` accounting for
**306,715 of ~350,000 row events** in one binlog file (27× the next table), a grading
run that took 700+ seconds because of a per-row `whereDate()` scan of `upcoming_events`,
concurrent pipeline runs contending for row locks, and load average above 2. The
pipeline had to be commented out on the server to stabilise it — which also stopped
`store:upcoming_events` and the four compute commands that follow it.

## Timeline

| When | What |
|---|---|
| 2024-03-04 | Earlier binlog disk pressure handled by `binlog_expire_logs_seconds = 604800` (7 days). Cause not identified at the time. |
| 2026-09-10 | `1a8be6a2` adds `twominutes4d:grade` to the `odds-pipeline` closure (two calls, no `--week`/`--date`). |
| 2026-09-10 → 09-21 | Every 5-minute tick rewrites the whole season's 4D rows for both sports. |
| 2026-09-21 (a.m.) | Binlog files rotating at 1 GB roughly every 7 hours. Load > 2. Pipeline runs overlapping. |
| 2026-09-21 | `odds-pipeline` commented out in the server's `Kernel.php`. Retention cut to 3 days (`binlog_expire_logs_seconds = 259200`). |
| 2026-09-21 | `mysqlbinlog` breakdown of `binlog.002647` identifies `twominutes_4d_records` as 87% of row events. |
| 2026-09-21 | Fix merged (`6ff689ad`), deployed, verified: `Graded 0 · unchanged 5798 · skipped 618` in **1.1 s**. Pipeline re-enabled. |

## Impact

- **Disk:** ~2.5 GB/day of binlog on `/var/lib/mysql`, purged only on 1 GB rotation.
- **Database:** ~300k full-row UPDATEs per binlog file against a table with a LONGTEXT
  column; with `sync_binlog=1`, one binlog fsync per graded row.
- **Load:** average above 2 from three concurrent copies of the pipeline contending for
  the same rows.
- **Product:** while the pipeline was disabled, `upcoming_events` stopped syncing and
  4D grading, revenge flags, situational/quarter records and header wings stopped
  updating.

## Root cause — three defects that compounded

### 1. Unbounded scope in the scheduler

`Kernel.php` called `Artisan::call('twominutes4d:grade', ['sport' => $sport])`.
With no week or date, `Twominutes4dRepository::rowsForGrading()` reduced to
`where('sport', $sport)` — the whole season. Games from weeks ago, whose results
cannot change, were re-graded 288 times a day.

### 2. Unconditional write in `applyGrades()`

```php
$row->qualify_bucket = $this->qualifier->bucket($wins, $losses);
$row->graded_at = now();   // always dirty
$row->save();              // therefore always an UPDATE
```

Eloquent skips `save()` when nothing is dirty. Setting `graded_at` unconditionally
defeated that, and dragged `updated_at` along with it. Under `binlog_row_image=FULL`
a two-timestamp change still logs the entire row twice.

### 3. N+1 lookup with a non-sargable predicate

`findUpcomingEvent()` ran one query per 4D row:

```php
DB::table('upcoming_events')->where('league', $leagueId)->whereDate('game_date', $date) …
```

`whereDate()` wraps the column in `DATE()`, so no index on `game_date` can be used.
Thousands of rows → thousands of scans of `upcoming_events` → 700+ seconds. That is
what made the run long enough to overlap itself; the writes were the binlog problem,
the lookups were the runtime problem.

### Why the safety net did not catch it

The `Kernel.php` comment explaining the absence of `withoutOverlapping()` on the
pipeline said the run "takes about five seconds" and "every write in it is an upsert,
so a rare overlap is harmless." Both were true when written and both became false
when `grade` — a read-modify-write — was added to the closure. Nothing forced the
comment or the decision to be revisited.

## Diagnosis — what actually settled it

Reasoning from the code pointed at the grader; two server commands confirmed it in
minutes and are worth keeping:

```bash
# Format, row image, retention, and growth rate from file timestamps
mysql -e "SHOW VARIABLES LIKE 'binlog_%'; SHOW VARIABLES LIKE 'log_bin%'; SHOW BINARY LOGS;"
ls -ltr /var/lib/mysql/binlog.*

# Which tables dominate one binlog file
sudo mysqlbinlog --base64-output=decode-rows -vv /var/lib/mysql/binlog.NNNNNN \
  | grep -E '^### (UPDATE|INSERT INTO|DELETE FROM)' | sort | uniq -c | sort -rn | head
```

Output on 2026-09-21 for `binlog.002647` (481 MB, ~5 h):

```text
 306715 ### UPDATE `sports_odds`.`twominutes_4d_records`
  11466 ### UPDATE `sports_odds`.`upcoming_events`
   6825 ### UPDATE `sports_odds`.`team_situational_records`
   6603 ### UPDATE `sports_odds`.`scores`
   ...
```

Not a batching problem: a multi-row `UPDATE … CASE WHEN` logs the same row images as
N single-row updates in ROW format. The only fix for binlog volume is not writing rows
that did not change.

## Resolution

### Code (`6ff689ad`, branch `fix/twominutes4d-grade-writes`)

| File | Change |
|---|---|
| `app/Services/Twominutes4d/Twominutes4dGradingService.php` | `applyGrades()` returns `false` without touching the DB when `isDirty()` is false after computing the new grades; `graded_at` is only stamped on a real change. Per-row lookup replaced by one `whereBetween` query over the rows' date range, grouped by day in PHP. |
| `app/Repositories/Twominutes4d/Twominutes4dRepository.php` | `rowsForGrading()` takes an optional inclusive date window (`whereBetween('game_date', …)`, index-friendly). |
| `app/Console/Commands/Twominutes4dGradeCommand.php` | `--days=N` option; output adds `unchanged N`. |
| `config/twominutes_4d.php` | `grade_window_days` (env `T4D_GRADE_WINDOW_DAYS`, default 10). |
| `app/Console/Kernel.php` | Pipeline passes `--days`; stale comments corrected. |

`graded_at` now means "grades last changed", not "grader last looked". The only other
reader (`Twominutes4dBananaSplitsService`) uses it as `whereNotNull`, unaffected.

### Server

- `binlog_expire_logs_seconds` 7 d → 3 d (interim).
- Decision: **disable binary logging** (`disable_log_bin` in `/etc/my.cnf`). Nothing
  consumes the binlog (no replica, no PITR), so it was a disk and fsync tax only.
  Purge before restarting (`PURGE BINARY LOGS TO 'binlog.NNNNNN'`); `PURGE` refuses to
  run once `log_bin` is OFF.
- Deploy sequence used: pull → `php artisan config:cache` (the server caches config;
  new keys are invisible without it) → hand-run `twominutes4d:grade cfb --days=10`
  twice → re-enable pipeline.

### Verification

```text
$ time php artisan twominutes4d:grade cfb --days=10
Graded 0 · unchanged 5798 · skipped 618 · discarded xx-3 0
real    0m1.144s
```

5,798 rows that were each a full-row UPDATE every five minutes are now zero writes.
Second run identical. Time is almost entirely PHP `user`; the database is no longer
a factor.

## Prevention — rules for scheduled commands in this repo

These are the checks that would have caught this in review.

1. **Bound every scheduled command's scope.** A command that runs on a timer must
   only visit rows that can still change. If the manual form is season-wide, the
   scheduled form takes a window (`--days`, `--week`), and the Kernel passes it.
2. **Write only what changed.** Never stamp `updated_at`, `graded_at`, `synced_at`
   or similar before deciding whether to write. With Eloquent, set the real
   attributes first and let `isDirty()` decide; with `upsert()` /
   `ON DUPLICATE KEY UPDATE`, MySQL already skips identical rows — putting
   `updated_at => now()` in the update column list forces a write for every row,
   every run. (`StoreUpcomingEvents`, `ComputeTeamSituationalRecords`,
   `ComputeTeamQuarterRecords` and `ComputeHeaderWings` all still do this — see
   follow-ups.)
3. **No query inside a per-row loop.** Prefetch the lookup set once and match in PHP.
4. **No `whereDate()` on hot paths.** It wraps the column in `DATE()` and disables
   index use. Use `whereBetween` with day boundaries.
5. **Every scheduled command reports counts and is timed.** `Graded / unchanged /
   skipped` made the fix verifiable in one line. A command that prints nothing hides
   this class of bug.
6. **Comments that justify skipping a safety net expire.** When a command is added
   to a shared closure, re-read the comment on that closure. If it claims a run time
   or a write pattern, re-verify it.
7. **Watch `/var/lib/mysql` and `SHOW BINARY LOGS`.** Binlog rotating faster than
   once a day on this workload is a signal, not a retention problem. Retention hides
   it for a while and then it returns — that is what happened between 2024 and 2026.

## Follow-ups

- [x] Make `updated_at` conditional in the other pipeline commands' upserts/updates
      (`App\Support\UpsertTouch`, branch `fix/pipeline-noop-upserts`). `upcoming_events`
      was #2 in the binlog breakdown at 11k updates per file. `ComputeTeamQuarterRecords`
      deliberately deletes and re-inserts its (small) table each run and was left as is.
- [x] `withoutOverlapping(10)` on the `odds-pipeline` closure (branch
      `fix/pipeline-noop-upserts`). Verified first: cron has run as `apache` since
      2026-07-31 and the file-store lock shards under `storage/framework/cache/data`
      are all `apache`-owned, so the locks `mlb:qualify` already relies on do work.
      Known hole: the hourly `cache:clear` in the same Kernel flushes that store.
- [ ] Review the 618 `skipped` rows — investigated 2026-09-21: 598 of them are 16 team
      names Marc abbreviates and the feed does not (`N CAROLINA`, `LA TECH`, …), for
      games long since final. Handed to Ian as
      `docs/todo-twominutes4d-team-name-matching.md`.
- [x] `disable_log_bin` confirmed in place 2026-09-21; leftover `binlog.002648` and
      `binlog.index` removed after the restart.

## Housekeeping done alongside: remote branch cleanup (2026-09-21)

Not part of the incident, recorded here because it happened in the same session and
the archive tags need explaining to whoever finds them.

Method: a branch is safe to delete when every commit is reachable from `main`
(`git branch -r --merged origin/main`) or when its patches are already in `main`
under other commits (`git cherry origin/main <branch>` shows only `-`). Anything with
genuinely unique commits was tagged before deletion so it can be restored with
`git branch <name> archive/<name>`.

| Branch | Action | Why |
|---|---|---|
| `landogz`, `rollback-50abfd11`, `header`, `ejkrollback1`, `timothy` | deleted | ancestors of `main`, zero unique commits |
| `Aris` | deleted | one commit, patch-identical to `main` |
| `aris-nba-clean` | tagged `archive/aris-nba-clean`, deleted | 21/22 commits already in `main`; the rest was one layout doc and three images |
| `jocel-v2` | tagged `archive/jocel-v2`, deleted | salvaged into `main` by `adcc8222` ("cherry-picked from jocel-v2 with fixes") |
| `Jocel` | tagged `archive/Jocel`, **kept** | season-awareness for `nba4s`/`cbb4s` (3 migrations) never landed; decision pending |
| `feat-insidescore-aris1` | tagged `archive/feat-insidescore-aris1`, **kept** | ~6k lines of InsideScore invites / Gmail inbox / automation, none in `main`; ask landogz before deleting |
| `master` | **kept** | the original 2023 default branch, not stale: ianzky still commits to it (last 2026-08-06) and merges to `main`. Deleting it would be recreated by their next push; coordinate first |
