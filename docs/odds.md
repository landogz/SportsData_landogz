# Odds — One-Page Documentation

**URL:** `/odds`  
**Route name:** `odds.index`  
**Controller:** `App\Http\Controllers\OddsController`

---

## Overview

The **Odds** page shows game-day betting lines and scores for multiple sports. Users pick a sport and time range (e.g. Today, Yesterday, Tomorrow, or for football: Last/Current/Next week). Content is loaded dynamically via `/odds/get-odds`; the main page is a shell with filters and a container that gets HTML from the server.

---

## Routes

| Method | URL | Action | Purpose |
|--------|-----|--------|---------|
| GET | `/odds` | `OddsController@index` | Main odds page (sport tabs + week filters + empty content area) |
| GET or POST | `/odds/get-odds` | `OddsController@getOddsData` | Returns HTML fragment for the selected sport/league/week |

---

## Main Page: GET `/odds`

- **View:** `resources/views/pages/odds.blade.php`
- **Data passed:**
  - `sports` — from `getSports()` (all sports, e.g. Football, Basketball, Baseball, Hockey, etc.)
  - `default_sport` — from `getDefaultLeague()` (league with `default = 1` in `leagues` table)

**UI elements:**

- **Left:** Sport tabs — “TODAY” (all sports, `sport_id=0`) plus one tab per sport from `$sports`.
- **Top right:** Week links — **Yesterday** · **Today** · **Tomorrow** (for `sport_id=0`); football uses **Last** / **Current** / **Next** week (Tuesday-to-Tuesday).
- **Buttons:** **Refresh** (reload page), **Game**, **1stHalf**, **MLine**, **Scores** (odds type filters).
- **Content area:** `#odds-details` — filled by AJAX calling `/odds/get-odds` with selected `sport_id`, `league`, and `week`.

**Front end:** `public/css/odds.css`, `public/js/functions/odds.js`; jQuery. The JS triggers requests to `get-odds` and injects the returned HTML.

---

## Data Endpoint: GET or POST `/odds/get-odds`

**Parameters (query or body):**

| Parameter | Type | Description |
|-----------|------|-------------|
| `sport_id` | int/string | `0` = all sports (default league), `1` = Football, `2` = Basketball, etc. |
| `league` | string | Optional. `NFL`, `NCAAF`, `NBA`, `NCAAB`, `WNBA`, `finals`, `finals_nhl`, or `null` |
| `week` | string | `yesterday`, `today`, `tomorrow`, `last`, `current`, `next` |
| `default` | bool | If true, filter by league where `default = 1` |
| `selected_date` | string | Used for finals views (e.g. date picker) |

**Week semantics (America/New_York):**

- **yesterday** — Previous calendar day (9:00 AM that day → 3:00 AM next day).
- **today** — Current day (9:00 AM → 3:00 AM next day).
- **tomorrow** — Next day (9:00 AM next day → 3:00 AM day after).
- **last** — Previous week: Tuesday midnight (two weeks ago) → Tuesday midnight (last week).
- **current** — Current week: last Tuesday midnight → next Tuesday midnight.
- **next** — Next week: next Tuesday midnight → Tuesday after that.

**Response:** HTML (Blade partial), not JSON. Which view is rendered depends on `sport_id` and `league`:

| sport_id | league | View |
|----------|--------|------|
| 0 | null | `pages.odds.details` |
| 1 | null | `pages.odds.details_football` |
| 1 | NFL | `pages.odds.details_football_nfl` |
| 1 | NCAAF | `pages.odds.details_football_ncaaf` |
| 2 | null | `pages.odds.details_basketball` |
| 2 | NBA | `pages.odds.details_basketball_nba` |
| 2 | NCAAB | `pages.odds.details_basketball_ncaab` |
| 2 | WNBA | `pages.odds.details_basketball_wnba` |
| any | finals | `pages.odds.finals` |
| any | finals_nhl | `pages.odds.finals_nhl` |
| other | — | `pages.odds.details_old` |

**Data for all views:** `displayOddsDetails(null, (int)$sport_id, null, $request->default)` returns a structured list of odds (pairs of rows per matchup), with open/live lines, scores, period info, ATS/O/U results for finished games, etc. Football/basketball views also receive `startOfWeek` and `endOfWeek` (Carbon) for the selected week.

---

## Back-End Data Flow

1. **getOddsData(Request)**  
   Reads `sport_id`, `league`, `week`, `default`, computes `startOfWeek`/`endOfWeek` when relevant, then calls `displayOddsDetails(null, (int)$sport_id, null, $request->default)`.

2. **displayOddsDetails($league_id, $sport_id, $sportsbook_id, $default)**  
   Calls `getCompleteOddsDetails()` then loops the result to add display fields (formatted dates, open/last-hour/current views, period scores, ATS/O/U for finals, NHL/MLB-specific logic, etc.). Returns an array of **grouped odds** (pairs for each matchup).

3. **getCompleteOddsDetails($league_id, $sport_id, $sportsbook_id, $default)**  
   Builds a query joining:
   - `odds` (main table)
   - `open_odds` (open line)
   - `last_hour`
   - `scores` (live/final score, period, period_summary)
   - `teams`, `sports_book`, `leagues`
   - Optional “flagged” subquery (e.g. for steam moves)

   Filters: `league_id`, `sport_id`, `sportsbook_id` (all optional); if `$default` true, restricts to the sport of the default league. Only active leagues. Results ordered by sportsbook, league, rot, event datetime.

4. **Models/tables:** `Odds`, `OpenOdds`, `Scores`, `SportsBook`, `Leagues`, `Teams`, `Sports` (and config `config/staticdata.php` → `sports_list` for sport_id/league_id mapping).

---

## How the odds table is displayed

The detail views (e.g. `details_basketball_ncaab` for CBK) render one **event block** per game. Each block has a **header row** and **two data rows** (away team, then home team). The layout matches the example you gave:

### Header row (one per game)

| Column | Source | Description |
|--------|--------|-------------|
| **ROT \| TIME** | Label only | Section title. |
| **Time** | `$odd[0]->time_input` | Game time (e.g. `6:00 PM EST`). From `odds` (or derived from `event_datetime_input`). |
| **Date** | `$odd[0]->event_date_formatted` | Set in controller from `event_datetime_input` → Carbon `'l m/j'` (e.g. `Tuesday 02/17`). |
| **League** | `$odd[0]->logo_one`, `league_abbreviation` | League logo and abbreviation (e.g. **CBK**). From `leagues` via join. |
| **Game Scores** | Label | Section for half/final scores. |
| **Open** | Label | Open line column. |
| **Last Hour** | Label | Last-hour line column. |
| **Current** | Label | Current (live) line column. |
| **1st Half** | Label | First-half line column. |
| **M Line** | Label | Money line column. |
| **HT** | `$odd[0]->previous_period` or `'HT'` | Halftime or last period label (from `scores.period_summary` or default `HT`). |
| **FNL / Gm FNL** | Logic on `final_score`, `current_period`, `league_id` | Shows when game is final (or blank if live). |
| **ATS** | Label | Against-the-spread result column (shown when game has result). |

### Team rows (two per game: away, then home)

Each of the two rows is one **rot** (rotation) from the `$odd` pair. Data comes from `$odd_team_data` (each element of the pair).

| Column | Source | Description |
|--------|--------|-------------|
| **ROT** | `$odd_team_data->rot` | Rotation number (e.g. **601**, **602**). From `odds.rot`. |
| **Logo + team** | `$odd_team_data->logo`, `team_abbreviation`, `team_name` | From `teams` (e.g. **BCO** / Boston College, **FSU** / Florida State). |
| **Game Scores (half)** | `$odd_team_data->half_time_score` | First-half (or HT) score. Set in controller from `scores.period_summary` (e.g. `process_halftime_score`). |
| **Game Scores (final/current)** | `$odd_team_data->final_score` or `current_score` / `current_period` | Final score when game is over; otherwise live score or period label. From `scores` + controller logic. |
| **ATS** | `$odd_team_data->ats`, `game_result`, `ovun_result` | ATS result (e.g. “W”, “Ovr 148”, “Und 148”). Computed in `displayOddsDetails()` from scores and spread/total. |
| **Open** | `open_ov_un` or `open_game` | **Totals (game > 0):** `open_odds.ov_un` (e.g. **o148**). **Spread (game ≤ 0):** `open_odds.game`, or `'pk'` when ±0. From `open_odds` join. |
| **Last Hour** | `last_hour_value` | From `last_hour.last_hour_value` join. Shown as-is (e.g. **o148**); empty/±0 shown as `0`. |
| **Current** | `game` or `ov_un` | **Totals:** `odds.ov_un` (e.g. **o148**). **Spread:** `odds.game` (e.g. **-11.5**, **-12**). Side (away/home) and ±0 handled in Blade. |
| **1st Half** | `first_half_ov_un` or `first_half_game` | **Totals:** substring of `first_half_ov_un` (e.g. **o148**). **Spread:** `first_half_game` (e.g. **-7**). |
| **M Line** | `money_line` | From `odds.money_line` (e.g. **+586**, **-850**). `+0` shown as `0` for some leagues. |

### Where the values come from

- **Controller** (`displayOddsDetails`): For each raw row from `getCompleteOddsDetails()`, the controller adds:
  - `event_date_formatted` (e.g. `Tuesday 02/17`), `event_date_formatted_mobile`, `event_date_formatted_finals`
  - `open_view`: open spread (`open_game`) or open total (`open_ov_un`); `'pk'` when ±0
  - Placeholders for `lasthour_view`, `current_view`, `1h_view`, `mline_view` (views may use DB fields directly)
  - Score/period fields: `final_score`, `half_time_score`, `current_score`, `current_period`, `period_summary`, etc., via `process_halftime_score()` and `get_current_score()`
  - ATS/O/U result: `ats`, `game_result`, `ovun_result` (from final score vs spread/total)
- **Query** (`getCompleteOddsDetails`): Selects from `odds` and joins `open_odds` (`open_game`, `open_ov_un`), `last_hour` (`last_hour_value`), `scores` (scores, period, `period_summary`), `teams` (logo, name, abbreviation), `leagues` (logo, abbreviation), `sports_book`. Results are grouped by sportsbook and rot; the controller then groups every **two** rows into one matchup (away + home).
- **View**: The Blade partial loops over `$odds` (array of pairs). For each pair `$odd`, it uses `$odd[0]` for game-level info (time, date, league, HT/FNL/ATS header) and loops `$odd` as `$odd_team_data` to render the two rows and the five odds columns (Open, Last Hour, Current, 1H, M Line) using the fields above. “ODDS Presented By : Consensus Lines” (or similar) is typically tied to a fixed `sportsbook_id` (e.g. 158) so only one book’s lines are shown in that block.

So: **ROT/time/date/league** and **Game Scores / HT / ATS** come from the controller-enriched odds + scores; **Open / Last Hour / Current / 1H / M Line** come from `open_odds`, `last_hour`, and `odds` (game, ov_un, first_half_*, money_line), with display logic in the view for spread vs total and away vs home.

---

## Sport / League IDs (reference)

From `config/staticdata.php` and usage:

- **Football:** sport_id `1` — NFL (league_id 1), NCAAF (2), etc.
- **Basketball:** sport_id `2` — NBA (3), NCAAB (4), WNBA (8), etc.
- **Baseball:** sport_id `3` / MLB (5)
- **Hockey:** sport_id `4` / NHL (7), etc.

Default league is the one with `default = 1` in `leagues`.

---

## Useful Controller Methods

| Method | Purpose |
|--------|---------|
| `index()` | Main odds page; returns view with `sports`, `default_sport` |
| `getOddsData(Request)` | Handles `/odds/get-odds`; returns the correct Blade partial with `odds` (+ week/finals data) |
| `displayOddsDetails(...)` | Enriches raw odds with display fields and groups into matchup pairs |
| `getCompleteOddsDetails(...)` | Builds joined query for odds, open odds, scores, books, teams, leagues |
| `getSports($sport_id)` | List sports (from `sports` table) |
| `getDefaultLeague()` | Default league (from `leagues` where `default = 1`) |
| `getSportsBooks($sportsbook_id)` | List sportsbooks |

---

## Views (Blade)

- **Main:** `resources/views/pages/odds.blade.php` — layout, sport tabs, week links, buttons, `#odds-details`.
- **Partials (in `resources/views/pages/odds/`):**  
  `details`, `details_football`, `details_football_nfl`, `details_football_ncaaf`, `details_basketball`, `details_basketball_nba`, `details_basketball_ncaab`, `details_basketball_wnba`, `finals`, `finals_nhl`, `details_old`.

---

## Related Routes

- **Finals (standalone):** `/finalscore` → `OddsController@index_finals` (view: `pages.final_score`).
- **All odds (different feature):** `/allodds` → `FinalsController@index`.

---

## Quick Reference

- **Open the odds page:** `GET /odds`.
- **Load content for “Today”, all sports:** request to `/odds/get-odds` with `sport_id=0`, `week=today` (and optional `default=1`).
- **Load NFL current week:** `sport_id=1`, `league=NFL`, `week=current`.
- **Load NBA today:** `sport_id=2`, `league=NBA`, `week=today`.
- **Finals:** `league=finals` or `league=finals_nhl` (plus `selected_date` if used).

All dates/times for week ranges use **America/New_York**.
