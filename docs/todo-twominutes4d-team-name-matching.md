# TODO: `twominutes4d:grade` — ~10% of CFB rows never grade (team-name mismatch)

**For:** Ian · **From:** Eric, 2026-09-21 · **Surfaced by:** `docs/incident-2026-09-21-binlog-growth.md`
**Priority:** product-visible — the affected teams' 2 Mins streaks, buckets and P&L have been
stale all season. Not urgent in the sense of load or disk; those are fixed.

This document is written so a Claude Code session with the local DB can work it end to
end. Everything needed is in the repo plus the queries below; nothing depends on the
production server.

## The problem in one paragraph

`twominutes4d:grade` matches each `twominutes_4d_records` row to an `upcoming_events`
row by **team name + game date**, then copies SU/ATS/OU results across. Marc's spreadsheet
(the source of `twominutes_4d_records.team`) uses a shorthand — `N CAROLINA`, `LA TECH`,
`GEO SOUTHERN` — that the odds feed (`upcoming_events.team_name`) does not. When the
names do not match, the row is counted as `skipped` and is never graded. On 2026-09-21
the CFB run reported `Graded 0 · unchanged 5798 · skipped 618` for the last 10 days;
**598 of those 618 are 16 team names**, all for games that finished a week or more ago.

## Evidence (production, 2026-09-21)

Ungraded CFB rows in the 10-day window whose game is at least two days old:

```sql
SELECT team, COUNT(*) n, MIN(game_date) first, MAX(game_date) last
FROM twominutes_4d_records
WHERE sport = 'cfb' AND graded_at IS NULL
  AND game_date BETWEEN CURDATE() - INTERVAL 10 DAY AND CURDATE() - INTERVAL 2 DAY
GROUP BY team ORDER BY n DESC;
```

```text
+------------------+----+------------+------------+
| team             | n  | first      | last       |
+------------------+----+------------+------------+
| E CAROLINA       | 70 | 2026-09-12 | 2026-09-19 |
| GEO SOUTHERN     | 64 | 2026-09-12 | 2026-09-19 |
| LA LAFAYETTE     | 64 | 2026-09-12 | 2026-09-19 |
| LA TECH          | 58 | 2026-09-12 | 2026-09-19 |
| MID TENNESSEE ST | 49 | 2026-09-12 | 2026-09-19 |
| HAWAII           | 38 | 2026-09-12 | 2026-09-12 |
| S CAROLINA       | 35 | 2026-09-19 | 2026-09-19 |
| LA MONROE        | 32 | 2026-09-12 | 2026-09-12 |
| J MADISON        | 28 | 2026-09-19 | 2026-09-19 |
| N ILLINOIS       | 28 | 2026-09-19 | 2026-09-19 |
| NEW MEXICO ST    | 28 | 2026-09-12 | 2026-09-12 |
| C FLORIDA        | 27 | 2026-09-12 | 2026-09-12 |
| N CAROLINA       | 26 | 2026-09-19 | 2026-09-19 |
| MISSOURI         | 25 | 2026-09-12 | 2026-09-12 |
| S FLORIDA        | 24 | 2026-09-12 | 2026-09-12 |
| N DAKOTA ST      |  2 | 2026-09-12 | 2026-09-19 |
+------------------+----+------------+------------+
```

Run the same query locally first — a local DB copy may be older and show a different
set, but the shape will be the same.

## Where the code is

| What | Where |
|---|---|
| The matcher | `app/Services/Twominutes4d/Twominutes4dGradingService.php` — `normalizeTeam()`, `loadUpcomingEvents()`, `matchUpcomingEvent()` |
| Which rows a run visits | `app/Repositories/Twominutes4d/Twominutes4dRepository.php::rowsForGrading()` |
| The command | `app/Console/Commands/Twominutes4dGradeCommand.php` (`sport`, `--week`, `--date`, `--days`) |
| Scheduler | `app/Console/Kernel.php` — `odds-pipeline` closure calls `grade cfb` / `grade nfl` with `--days` from `config('twominutes_4d.grade_window_days')` |
| Config | `config/twominutes_4d.php` |
| Feed side | `app/Console/Commands/StoreUpcomingEvents.php` writes `upcoming_events.team_name` from the odds feed |

How matching works today (`matchUpcomingEvent`): both names go through `normalizeTeam()`
— uppercase, strip a leading `@`, strip `•` `.` `'`, collapse whitespace. Exact match
first; then a "soft contains" fallback (`str_contains` either way). **The comment on the
fallback says it handles `S FLORIDA` vs `SOUTH FLORIDA`. It does not** — `S FLORIDA` is
not a substring of `SOUTH FLORIDA` — which is why none of the 16 above were rescued.

## What the 16 names tell us

| Marc's name | Likely feed name | Rule |
|---|---|---|
| `N CAROLINA`, `S CAROLINA`, `E CAROLINA`, `S FLORIDA`, `C FLORIDA`, `N ILLINOIS` | `NORTH CAROLINA`, `SOUTH CAROLINA`, `EAST CAROLINA`, `SOUTH FLORIDA`, `CENTRAL FLORIDA` or `UCF`, `NORTHERN ILLINOIS` | single-letter direction prefix |
| `NEW MEXICO ST`, `N DAKOTA ST`, `MID TENNESSEE ST` | `NEW MEXICO STATE`, `NORTH DAKOTA STATE`, `MIDDLE TENNESSEE` | `ST` ↔ `STATE`, `MID` ↔ `MIDDLE` |
| `LA TECH`, `LA LAFAYETTE`, `LA MONROE` | `LOUISIANA TECH`, `LOUISIANA` / `UL LAFAYETTE`, `UL MONROE` / `LOUISIANA MONROE` | `LA` ↔ `LOUISIANA` / `UL` |
| `GEO SOUTHERN`, `J MADISON` | `GEORGIA SOUTHERN`, `JAMES MADISON` | ad-hoc |
| `HAWAII`, `MISSOURI` | unknown | each confined to one date — probably not a spelling problem (see below) |

"Likely" is a guess. **Step 1 is to replace the guesses with the feed's real spellings**:

```sql
-- the canonical list to match against (~130 names)
SELECT DISTINCT team_name FROM upcoming_events
WHERE league = 2 AND game_date BETWEEN '2026-09-11' AND '2026-09-20'
ORDER BY team_name;

-- Hawaii and Missouri: date shift, spelling, or absent from the feed?
SELECT team_name, DATE(game_date) d, su, role, ou FROM upcoming_events
WHERE league = 2 AND (team_name LIKE '%HAWAI%' OR team_name LIKE '%MISSOURI%')
  AND game_date BETWEEN '2026-09-11' AND '2026-09-20';
```

Hawaii's Sept 12 game ended after midnight ET; if the feed dates it Sept 13 the matcher
never looks there (it only searches the row's own date). Missouri may be the same, or the
feed may spell it differently that week. `N DAKOTA ST` is FCS and may simply not be in
the feed — a legitimate skip.

Then do the same for NFL (`league = 1`) — the NFL run was not inspected on the 21st.

## Proposed fix (two layers plus visibility)

**1. Canonicalise both sides in `normalizeTeam()`** so shorthand and long form collapse
to the same key, with no per-team config:

```text
NORTH | NORTHERN  -> N        WEST | WESTERN -> W        STATE   -> ST
SOUTH | SOUTHERN  -> S        CENTRAL        -> C        MIDDLE  -> MID
EAST  | EASTERN   -> E        GEORGIA        -> GEO      LOUISIANA | UL -> LA
```

Applied as whole-token replacements to *both* names. Collapsing `NORTH` and `NORTHERN`
together is safe for this data — no two FBS teams differ only by that — but say so in a
comment. Do **not** strip `ST`/`STATE` (Mississippi vs Mississippi State are different
teams). Consider dropping or tightening the "contains" fallback once the canonical form
exists: as written it can match `MISSOURI` to `MISSOURI ST` if only the latter played
that day.

**2. An alias map** in `config/twominutes_4d.php` for names no rule fixes
(`J MADISON => JAMES MADISON`, whatever `C FLORIDA` turns out to be, …), consulted after
canonicalisation. Keep it small; every entry should be one the rules genuinely cannot cover.

**3. `--explain-skips` on `twominutes4d:grade`**: for each skipped row print team, date,
reason (`no-event` / `no-results`), and the normalised feed names on that date, so next
season's new abbreviations take five minutes to find. This is the reusable part.

**Optional 4.** If Hawaii/Missouri prove to be a date shift, let the matcher also try
`game_date + 1 day` when the exact date has no candidates. Only if the data shows it.

## Verification

1. `php artisan twominutes4d:grade cfb --days=10 --explain-skips` locally: the 16 names
   should disappear from the skip list except any that are genuinely absent from the feed.
2. Run it twice: second run `Graded 0 · unchanged N` (the no-op guarantee from
   `6ff689ad` must hold — the matcher change must not make unchanged rows dirty).
3. Spot-check three of the newly graded teams against the feed by hand (SU / ATS / OU
   and the streak arithmetic in `applyGrades()`).
4. The scheduled path is unchanged in shape: still `--days`, still bounded. Do not widen
   the window to "fix" the backlog — the ungraded rows are inside the window already, and
   older ones are reached with a one-off manual `--week` run per affected week.

## Things to know

- **Marc will see numbers move.** ~600 CFB rows across 16 teams get streaks and buckets
  for the first time. Worth a heads-up before it deploys, not after.
- `graded_at` now means "grades last changed", not "grader last looked" (since `6ff689ad`).
  `Twominutes4dBananaSplitsService` filters on `whereNotNull('graded_at')` — newly graded
  rows will start appearing there.
- The scheduler runs as `apache`; if you test on the server by hand, run as `apache` or
  expect the `withoutOverlapping` lock and log files to fail on permissions
  (`docs/storage-permissions.md`).
- Review rules for anything touching scheduled commands are in `CLAUDE.md` →
  *Scheduled commands*. The matcher change is read-only on the write path, so mostly
  rule 5 applies (print counts).

## Acceptance

- [ ] Feed spellings confirmed for CFB and NFL; table above corrected
- [ ] `normalizeTeam()` canonicalises both sides; fallback comment fixed or fallback removed
- [ ] Alias map for the irregulars, each entry justified in a comment
- [ ] `--explain-skips` implemented
- [ ] Skips in the 10-day CFB window drop from ~618 to only genuinely feed-absent teams
- [ ] Second run is `Graded 0`
- [ ] Marc notified; one-off `--week` runs done for weeks before the window if he wants history
