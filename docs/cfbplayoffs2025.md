# CFB Playoffs 2025 — Page & Final Score Automation

**URL:** `/cfbplayoffs2025`  
**Route:** `GET /cfbplayoffs2025` → `cfbtouchdownController@index2025`  
**View:** `resources/views/pages/cfbplayoffs2025.blade.php`

---

## Overview

The **CFB Playoffs 2025** page is the main college football playoffs publication for 2025. It shows category headers (First Four, Knockin On The Door, Best Of the Rest, etc.), team tabs with schedule, past results including **final scores**, tendencies, boxes, injuries, margins, and 4 Core record. Final scores for completed games come from the `scores` table, which is **filled automatically** by the same scheduled job that feeds NFL Touchdown and the Odds page (API fetch + upsert into `scores`).

---

## Routes

| Method | URL | Action | Purpose |
|--------|-----|--------|---------|
| GET | `/cfbplayoffs2025` | `cfbtouchdownController@index2025` | Main CFB Playoffs 2025 page (team tabs, scores, 4 Core, etc.) |

Related year routes (same controller):

- `/cfbplayoffs` → `index` (4 Core CFB)
- `/cfbplayoffs2024` → `index2024`
- `/cfbplayoffs2023` → `index2023`

---

## How Final Scores Are Shown (Data Source)

- **Completed games with scores**  
  The page shows final scores (e.g. “24–17”) and derived results (SU, O/U, ATS) for games that **already have a row in the `scores` table** with `period = 'FINAL'` (and non-null `home_score` / `away_score`).

- **Where the page gets scores**  
  The controller builds a “team stats” query per team that:
  1. Starts from **odds** (games involving that team).
  2. **Joins `scores`** on `odds.event_id = scores.event_id`.
  3. Filters to **completed** games: only rows where `scores` has final score data (and `scores.period = 'FINAL'` in the logic).
  4. Selects `scores.home_score`, `scores.away_score`, and computes SU, points summary, O/U result, and ATS (W/L/P) from those scores and the odds lines.

So **every final score you see on the page comes from the `scores` table**. That table is **not** manually updated per game; it is kept up to date by the **automation** described below.

---

## Automation: How Final Scores Get Into the System

Final scores are **fetched automatically** and written to the `scores` table so that `/cfbplayoffs2025` (and other features like Odds and NFL Touchdown) can display them without manual entry.

### 1. Scheduled command: `oddsscores:store`

- **Command:** `php artisan oddsscores:store`
- **Class:** `App\Console\Commands\StoreOddsDetails`
- **Schedule:** In `app/Console/Kernel.php` it runs **every minute** in the background:
  - `$schedule->command('oddsscores:store')->everyMinute()->runInBackground();`

Each run of `oddsscores:store` does (among other things):

1. **Fetch scores from the external API**
   - Uses `getSportsScores()`:
     - Gets an access token via `RequestResponse::get_access_token()`.
     - Calls the scores endpoint: `GET {host}{GET_SPORT_SCORE}` (URL from `.env`).
   - Returns a list of score objects (all sports/leagues the API provides, including CFB).

2. **Normalize and upsert into `scores`**
   - `storeScoresDetails($this->getSportsScores()->data)`:
     - Maps each API item to a row: `event_id`, `league_id`, `away_rot`, `home_rot`, `away_score`, `home_score`, `description`, `period`, `period_summary`, etc.
     - Uses `Scores::upsert(..., ['event_id', 'league_id'], [...])` so that new games are **inserted** and existing games are **updated** when the API sends final or corrected scores.

So: **final scores are pulled from the API on a schedule and written to `scores`; the CFB Playoffs 2025 page only reads from `scores`.** No manual score entry is required as long as the scheduler is running and the API returns CFB finals.

### 2. Optional: standalone score fetch

- **Command:** `php artisan fetch:scores`
- **Class:** `App\Console\Commands\FetchScores`
- **Purpose:** Same idea — calls `getSportsScores()` and `storeScoresDetails()` to refresh the `scores` table. Can be run manually or on a custom schedule.

### 3. Summary flow (automation)

```
Scheduler (every minute) → oddsscores:store
    → getSportsScores() (API: GET_SPORT_SCORE)
    → storeScoresDetails() → Scores::upsert()
        → scores table (event_id, league_id, away_score, home_score, period = 'FINAL', …)
            → /cfbplayoffs2025 reads odds + scores, shows final score and SU/O/U/ATS
```

**In short:** Final scores on `/cfbplayoffs2025` are **automatic** because the same job that feeds NFL Touchdown runs every minute, calls the scores API, and upserts into `scores`; the page just reads from `scores`.

---

## Page Data (index2025)

The controller loads:

| Data | Source | Purpose |
|------|--------|---------|
| **fourcore*** | `alltimes` (sport = LYear CFB, category = 4core) | 4 Core YTD win/loss/profit and week label |
| **weatherData** | (currently unused/empty) | Weather per team |
| **injuriesData** | `injuries` (team, Active=yes, sport=CFB) | Active injuries per team |
| **marginsData** | `margins` (CFB, Active=1) | Margin write-ups per team |
| **games** | `odds` + `upcoming_events` | Next/upcoming games per team |
| **teamStats** | `odds` + **`scores`** + `upcoming_events` | Past results (with **final scores** from `scores`), points summary, SU, O/U, ATS; plus next game line |
| **tendenciesData** | `cfb4s` (Gdata, Gtendy) | Tendencies per team |
| **boxesData** | `cfb4s` (BoxesData) | Box data per team |
| **rushingStatsData** | `cfb4s` (RushingStats) | Rushing stats per team |
| **cfbHeaderWingsData** | `cfb_header_wings` (season_type, year) | Category headers (First Four, Knockin On The Door, Best Of the Rest, Dirty Dozen, Dirty Dozen 2, Sleeper Cell) |

Team list is a fixed map of slug → team_id (e.g. `TEXAS` → 49, `PENN-ST` → 57, `GEORGIA` → 107, …). One override: `OLE-MISS` uses internal ID 4580 instead of 114 when querying `cfb4s`/related data.

---

## Views & Assets

- **Main view:** `resources/views/pages/cfbplayoffs2025.blade.php`  
  Includes category headers from `cfbHeaderWingsData`, team sub-tables, 4 Core block, tendencies, boxes, injuries, margins.
- **Layout:** Typically `layouts.default` (check view for any CFB-specific CSS).

---

## Useful Commands

| Command | Purpose |
|---------|---------|
| `php artisan oddsscores:store` | Fetch odds + **scores** from API and store (scheduled every minute). |
| `php artisan fetch:scores` | Fetch only scores from API and upsert into `scores`. |

---

## Quick Reference

- **Open the page:** `GET /cfbplayoffs2025`.
- **Final scores:** Come from the `scores` table; populated automatically by `oddsscores:store` (and optionally `fetch:scores`) via the external scores API.
- **To get final scores automatically:** Ensure the Laravel scheduler is running (`php artisan schedule:work` or a cron that runs `schedule:run` every minute) so `oddsscores:store` runs and keeps `scores` updated for all sports, including CFB.
