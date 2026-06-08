# MLB 2026 Matrix v1.4 — Core / MRT Two-Room Engine

Phase 1 implements the v1.4 qualification engine on `/mlb2026` for Core verification and 2-Mins win-loss grading. The Matrix SPA on `/mlb2mins-test` continues as the MRT UI sandbox until display is validated.

See also: [mlb2026-matrix-v1.3.md](mlb2026-matrix-v1.3.md) (if present) for prior waterfall behavior.

## Architecture

```
mlb_team_stats (YTD) ──► Core display → day_record, day_site_record, game_number_record, series_site_record
mlb_mrt (window + sequence) ──► MRT waterfall → category_mrt_json[*].display
                                                      └─► Series MRT column: Core | MRT (mrt_dual_display)
```

### Two rooms (MRT waterfall only)

1. **Goal Room** — peak hunt on MRT sequence (≥2.5:1, min 5 GP). Sets `qualifies_mrt` when no Core qualifier.
2. **Knockin' Room** (display only, never play):
   - **KNOCK** — last-5 flat 4-0/4-1 or 0-4/1-4 (window-first)
   - **STRING** — clean 3-0/2-0 or 0-3/0-2 only
   - **SOLO** — 1-0 / 0-1 from most recent game

### Qualification flags

| Column | Meaning |
|--------|---------|
| `qualifies_core` | YTD Core congruence (four categories, Goal Room on raw stats) |
| `qualifies_mrt` | MRT Goal Room when **no** Core qualifier (e.g. Cubs Series Site 6-2) |
| `qualifies` | Play flag: `qualifies_core OR qualifies_mrt` (minus −225 ML gate) |

`direction = 'pure'` is persisted as `misc` (DB enum: good, bad, misc).

## Board columns (`/mlb2026`)

| Column | Source |
|--------|--------|
| Day Week | `day_record` (Core YTD) |
| Site Day | `day_site_record` (Core YTD + Hm/Aw) |
| Game Number | `game_number_record` (Core YTD) |
| Series Site | `series_site_record` (Core YTD + site suffix) |
| Series MRT | `mrt_dual_display` → `{coreW-coreL} \| {mrtDisplay}` |

Public header shows **season Win-Loss** only. Full P&L (units, yesterday, grading) remains on `/mlb2026/admin`.

## Worked examples (spec §3)

### Cubs

- Core Series Site: **6-3** (YTD, not MRT peak)
- Series MRT pipe: **6-3 \| 6-2** (Core \| MRT Goal Room)
- Game Number MRT knock: **1-4** (display only, no negative play from knock)

### Twins

- Series Site **8-2** qualifies in both Core and MRT Goal Room.

### Knock window-first

Sequence `L,W,W,W,W` (newest first) → flat **4-1**, not 0-1 from solo.

## Commands

```bash
php artisan migrate
php artisan mlb:qualify                # syncs odds lines, then qualifies
php artisan mlb:qualify --date=2026-06-04
```

`mlb:qualify` now runs `mlb:sync-odds-table-lines` and DonBest sync **before** qualifying so the **Line** column is populated. If Line still shows `—`, run manually:

```bash
php artisan mlb:sync-odds-table-lines
php artisan mlb:sync-donbest
php artisan mlb:qualify
```

## Verification checklist

1. Run `mlb:qualify` for today.
2. On `/mlb2026`, category columns show YTD Core (e.g. Cubs Series Site **6-3**).
3. Series MRT shows **6-3 \| 6-2** for Cubs.
4. Public header: season W-L only; admin retains full P&L.
5. `/mlb2mins-test` MRT toggle reads `category_mrt_json` after re-qualify.

## Deferred (Phase 2+)

- Promote Matrix SPA from `/mlb2mins-test` to `/mlb2026`
- Core \| MRT toggle on all tabs
- Admin team edit panel
