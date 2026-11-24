# Database changes — notes for Eric

**Date:** 24 November 2026
**Covers:** what the `main` merge of 24 Nov adds to the schema, and one finding
about the backlog of unrecorded migrations.

Everything below was checked against the production copy taken on **12 November
2026**, restored locally. Production has had deploys since (Phases 9–11, the
cutover, the 18–23 Nov work), so **confirm against the live database before
acting** — particularly the counts.

The deploy routine in `docs/server-rebuild-ubuntu-2026.md` already says to run
migrations one at a time by name and never a bare `php artisan migrate`. Nothing
here changes that. This is the "read it before you run it" step for the three
new ones.

---

## 1. New in this batch — three columns, one backfill

Three migrations arrived, all additive. None of the three columns exists in the
12 Nov copy, so all three are genuinely new.

| Migration | Table | Adds |
|---|---|---|
| `2026_11_18_224500_add_wager_type_to_alltimes_table` | `alltimes` | `wager_type` |
| `2026_11_19_211600_add_play_on_to_cfbmins_table` | `cfbmins` | `play_on` |
| `2026_11_19_214500_add_play_on_to_cbbmins_table` | `cbbmins` | `play_on` |

The tables are small, so none of this takes meaningful time or holds a
meaningful lock:

| Table | Rows | Size |
|---|---|---|
| `alltimes` | 2,651 | 0.3 MB |
| `cfbmins` | 76 | ~0 |
| `cbbmins` | 13 | ~0 |

### `alltimes.wager_type` — the only one worth reading twice

It does three things, not one:

```sql
-- 1. the column
ALTER TABLE alltimes
  ADD COLUMN wager_type VARCHAR(8) NULL AFTER sport_name,
  ADD INDEX (wager_type);

-- 2. a data backfill
UPDATE alltimes
   SET wager_type = 'ATS'
 WHERE category = '2minutes'
   AND sport    = '2minutes'
   AND (wager_type IS NULL OR wager_type = '');

-- 3. a default for new inserts
ALTER TABLE alltimes MODIFY wager_type VARCHAR(8) NULL DEFAULT 'ATS';
```

**The backfill touches 876 rows** in the 12 Nov copy — every `2minutes` row in
`alltimes`. It is an `UPDATE`, not a schema change, and it is the one part of
this batch that changes data that already exists. It only ever fills blanks, so
it cannot overwrite a value someone has set.

Two notes on the shape of it:

- The `ADD COLUMN` is guarded by `Schema::hasColumn`, so re-running is safe.
  **The `UPDATE` is not guarded.** Running the migration twice runs the backfill
  twice. That is harmless as written (the second pass matches nothing, because
  the first filled them), but it is worth knowing it is not a no-op by design.
- Step 3 is `MODIFY`, not `ALTER COLUMN … SET DEFAULT`. On MariaDB that can
  rebuild the table rather than change metadata in place. At 2,651 rows and
  0.3 MB that is nothing, but the same pattern on a large table would not be.

### The two `play_on` columns

Plain additive, guarded, nothing else:

```sql
ALTER TABLE cfbmins ADD COLUMN play_on VARCHAR(255) NULL AFTER line;
ALTER TABLE cbbmins ADD COLUMN play_on VARCHAR(255) NULL AFTER line;
```

Both are `Schema::hasColumn`-guarded and safe to re-run. 76 and 13 rows.

### Running them

Per the runbook, by name, in this order:

```bash
cd /var/www/sportsdata-odds
sudo -u www-data php artisan migrate --force --path=database/migrations/2026_11_18_224500_add_wager_type_to_alltimes_table.php
sudo -u www-data php artisan migrate --force --path=database/migrations/2026_11_19_211600_add_play_on_to_cfbmins_table.php
sudo -u www-data php artisan migrate --force --path=database/migrations/2026_11_19_214500_add_play_on_to_cbbmins_table.php
```

Afterwards the pending count should return to **23**:

```bash
sudo -u www-data php artisan migrate:status | grep -c '| No'
```

Until `wager_type` exists, the 2 Minutes Overall ledger pages that read it will
error, so run these straight after the deploy rather than leaving them.

---

## 2. A finding about the 23 unrecorded migrations

The runbook describes the backlog as old migrations whose changes were "already
made by hand", with the pending count sitting at 23 until it is reconciled. That
is true of most of them, but **not all**.

I checked the objects each one creates against the 12 Nov copy. Twenty of the
twenty-three are indeed already in place — `nfl4s` and its `foe` column,
`cfb4s.BoxesData`, `header_wings` with `season_type` and `year`,
`cfb_header_wings`, `upcoming_events.season`, `team_situational_records` with
its q3 and all 38 `tend_*` columns, and so on.

**Three of them were never applied, and eight tables are genuinely absent:**

| Migration | Tables it would create | State |
|---|---|---|
| `2026_01_28_170000_create_live_chat_reactions_table` | `live_chat_reactions` | missing |
| `2026_09_14_225500_create_job_jar_tables` | `job_jar_chat_messages`, `job_jar_chat_threads`, `job_jar_plans`, `job_jar_projects`, `job_jar_tickets` | missing |
| `2026_09_23_232600_job_jar_phase2_agents_money_pilots` | `job_jar_agent_runs`, `job_jar_money_ledger` | missing |

These are not part of the 24 Nov batch and nothing is waiting on them. The point
is only that the backlog is not uniformly inert: when it is reconciled, these
three will actually create objects rather than fail as duplicates, so they need
deciding on rather than marking as run.

In practice that means the Job Jar admin (`/starshiip-job-jar`) and the live
chat reactions have no storage in production. Whether that is intended is a
question for Ian and Marc, not a database problem.

---

## 3. Summary

- Three new columns, all nullable, all additive, on three small tables.
- One `UPDATE` touching **876 rows**, filling blanks only.
- One `MODIFY` that may rebuild `alltimes` — trivial at this size.
- Nothing is dropped, renamed or deleted in this batch.
- Separately: three of the twenty-three backlog migrations would create eight
  tables that do not exist, so the backlog cannot simply be marked as applied.

Counts are from the 12 Nov production copy. Re-check on live before relying on
the 876.
