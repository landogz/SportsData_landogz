# NFL Touchdown 2025 — Page & Final Score Automation

**URL:** `/nfltouchdown2025`  
**Route:** `GET /nfltouchdown2025` → `nfltouchdownController@index2025_reg`  
**View:** `resources/views/pages/nfltouchdown-2025_reg.blade.php`

---

## Overview

The **NFL Touchdown 2025** page is the main NFL “regular season” publication for 2025. It shows division headers, team pages (schedule, past results with **final scores**, tendencies, boxes, injuries, margins, 4 Core record), and backpage data. Final scores for completed games are read from the `scores` table, which is **filled automatically** by a scheduled job that calls an external API and upserts results.

---

## Routes

| Method | URL | Action | Purpose |
|--------|-----|--------|---------|
| GET | `/nfltouchdown2025` | `nfltouchdownController@index2025_reg` | Main NFL Touchdown 2025 page (team tabs, scores, 4 Core, etc.) |

Related year/playoff routes (same controller):

- `/nfltouchdown2024` → `index2024`
- `/nfltouchdown2023` → `indexTwo`
- `/nfltouchdown` → `index2025` (playoffs-style view)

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

So **every final score you see on the page comes from the `scores` table**. That table is **not** typed in by hand for each game; it is kept up to date by the **automation** described below.

---

## Automation: How Final Scores Get Into the System

Final scores are **fetched automatically** and written to the `scores` table so that `/nfltouchdown2025` (and other features like Odds) can display them without manual entry.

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
   - Returns a list of score objects (all sports/leagues the API provides).

2. **Normalize and upsert into `scores`**
   - `storeScoresDetails($this->getSportsScores()->data)`:
     - Maps each API item to a row: `event_id`, `league_id`, `away_rot`, `home_rot`, `away_score`, `home_score`, `away_score_ext`, `home_score_ext`, `description`, `time`, `period`, `period_id`, `period_summary`, `created_at`.
     - Uses `Scores::upsert(..., ['event_id', 'league_id'], [...])` so that:
       - New games are **inserted**.
       - Existing games are **updated** when the API sends new or corrected scores (e.g. when a game goes final).

So: **final scores are pulled from the API on a schedule and written to `scores`; the NFL Touchdown 2025 page only reads from `scores`.** No manual score entry is required for the page to show final scores, as long as the scheduler is running and the API returns NFL finals.

### 2. Optional: standalone score fetch

- **Command:** `php artisan fetch:scores`
- **Class:** `App\Console\Commands\FetchScores`
- **Purpose:** Same idea as above — calls `getSportsScores()` and `storeScoresDetails()` to refresh the `scores` table from the API. Can be run manually or on a custom schedule if you don’t rely only on `oddsscores:store`.

### 3. Configuration

- **API base URL and path:** `.env` must define the score endpoint used by the app (e.g. `GET_SPORT_SCORE`). The actual request is built in `StoreOddsDetails::getSportsScores()` as `$get_token_details->host . env('GET_SPORT_SCORE')`.
- **Auth:** The API is called with a bearer token from `RequestResponse::get_access_token()`.

### 4. Summary flow (automation)

```
┌─────────────────────────────────────────────────────────────────┐
│  Scheduler (every minute)                                        │
│  php artisan oddsscores:store                                    │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│  StoreOddsDetails                                                │
│  • getSportsScores() → HTTP GET {host}{GET_SPORT_SCORE}          │
│  • storeScoresDetails(data) → Scores::upsert(...)                 │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│  Database: scores                                                │
│  (event_id, league_id, away_score, home_score, period, …)       │
│  period = 'FINAL' → game treated as final                       │
└─────────────────────────────┬───────────────────────────────────┘
                              │
                              ▼
┌─────────────────────────────────────────────────────────────────┐
│  /nfltouchdown2025                                               │
│  nfltouchdownController@index2025_reg                            │
│  • Joins odds + scores by event_id                               │
│  • Shows final score (e.g. 24-17) and SU/O/U/ATS                 │
└─────────────────────────────────────────────────────────────────┘
```

**In short:** Final scores on `/nfltouchdown2025` are **automatic** because a job runs every minute, calls the scores API, and upserts into `scores`; the page just reads from `scores`.

---

## Page Data (index2025_reg)

The controller loads:

| Data | Source | Purpose |
|------|--------|---------|
| **fourcore*** | `alltimes` (sport = LYear NFL, category = 4core) | 4 Core YTD win/loss/profit and week label |
| **weatherData** | (currently unused/empty) | Weather per team |
| **injuriesData** | `injuries` (team, Active=yes, sport=NFL) | Active injuries per team |
| **marginsData** | `margins` (NFL, Active=1) | Margin write-ups per team |
| **games** | `odds` + `upcoming_events` | Next/upcoming games per team |
| **teamStats** | `odds` + **`scores`** + `upcoming_events` | Past results (with **final scores** from `scores`), points summary, SU, O/U, ATS; plus next game line |
| **tendenciesData** | `nfl4s` (Gdata, Gtendy) | Tendencies per team |
| **boxesData** | `nfl4s` (BoxesData) | Box data per team |
| **rushingStatsData** | `nfl4s` (RushingStats) | Rushing stats per team |
| **headerWingsData** | `header_wings` (season_type, year) | Division headers (NFC/AFC East/North/South/West) |
| **backpageData** | `nfl4s` (team_id=0, game=today, favs) | Backpage favs content |

Team list is a fixed map of slug → team_id (e.g. `dallas-cowboys` → 3, `ny-giants` → 4, …). For some IDs the controller uses an internal mapping (e.g. Chargers/Raiders) when reading from `nfl4s`.

---

## Views & Assets

- **Main view:** `resources/views/pages/nfltouchdown-2025_reg.blade.php`  
  Includes division headers, team sub-tables (often included from `resources/views/pages/sub-tables-2025_reg/`), 4 Core block, and backpage.
- **Layout:** `layouts.default` (with `nfltouchdown2.css`).
- **Navigation:** Links to `/nfltouchdown2025` appear in `layouts/navigation.blade.php` and in year links on other NFL Touchdown views.

---

## Useful Commands

| Command | Purpose |
|---------|---------|
| `php artisan oddsscores:store` | Fetch odds + **scores** from API and store (scheduled every minute). |
| `php artisan fetch:scores` | Fetch only scores from API and upsert into `scores`. |

---

## Quick Reference

- **Open the page:** `GET /nfltouchdown2025`.
- **Final scores:** Come from the `scores` table; populated automatically by `oddsscores:store` (and optionally `fetch:scores`) via the external scores API.
- **To get final scores automatically:** Ensure the Laravel scheduler is running (`php artisan schedule:work` or a cron that runs `schedule:run` every minute) so `oddsscores:store` runs and keeps `scores` updated.
