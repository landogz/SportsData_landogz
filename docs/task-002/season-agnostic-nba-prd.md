# Season-Agnostic NBA Fastbreak View

## Overview
Make the existing NBA Fastbreak blades reusable across seasons so that we no longer create a separate `/nbafastbreak{year}` view for each release. The same UI, components, and team blades should survive 2025, 2026, 2027, etc., while the data comes from the correct season simply by switching the queried year and any admin-configured team list.

## Why
- Today the route, controller, and view are named for 2025 and query season-specific records, forcing us to duplicate blades each year.
- That duplication is expensive and fragile (we already see dozens of blades with year in their name).
- The admin panel (`/nba4`) already stores season/team metadata; pulling from there keeps configuration centralized.

## Goals
1. Parameterize the NBA Fastbreak controller and routes so a single view can request any season’s data.
2. Drive team lists, logo references, color assignments, and schedules from the DB and admin settings instead of hardcoding them in new blades.
3. Keep the front-end markup intact; the change lives behind the scenes in the controller/service layer plus admin data.

## Approach
1. **Routing & controller**  
   - Provide a route such as `/nbafastbreak/{season?}` with a default that falls back to the current season (2025 until updated).  
   - Update the controller to accept the season parameter, use it to filter all database queries (nba4s, days of week, boxes, etc.), and pass the season to the view.

2. **Data layer**  
   - Ensure the `nba4s` records include a season column or use an existing field (e.g., `year`).  
   - When the admin adds/updates team configs for a new season, the controller uses those entries for the team roster, logo paths, and color schemes.

3. **Admin workflow**  
   - Expose a season selector or a `season_id` column in `/nba4` so admins can mark which teams/data belong to the current season.  
   - When the season changes, the admin updates the team rows (metadatas and day records) instead of adding new blades.

4. **View**  
   - Keep the blade names and includes untouched; they just receive different data.  
   - Optionally, display the active season (e.g., `{{ $season }}`) in the header.

## Requirements
- The controller must read `season` from the URL (or default) and use it for all queries (boxes, teams, days-of-week, etc.).
- The admin panel should store team metadata keyed by season so the controller can build the roster dynamically.
- No new blades or routes per season; the same blade names stay constant.
- Document the workflow for updating a season inside `docs/` so the team knows how to configure the admin settings for the next year.

## Success Metrics
- Deploying the same blade for 2025 and 2026 without renaming or copying files.
- Admin panel now hosts the full season configuration (team list + colors + logos + schedules) hidden from view code.
- QA: hitting `/nbafastbreak/2026` loads the exact same UI with 2026 season data.

## Risks & Mitigations
- **Data gaps** – new season data might be missing; fallback to default rows or show a “season not ready” banner.  
- **Admin misconfiguration** – validate `season` rows and surface warnings when no active season exists.  
- **Cache** – ensure caching layers respect the season parameter, especially for logos or boxes.

## Next Steps
1. Update the controller/route to accept the season parameter and use it when querying the database.  
2. Enhance `/nba4` so each row includes the season and expose toggles for the active season.  
3. Write or update docs describing how to roll the next season (season entry in admin + route).  
4. QA by visiting `/nbafastbreak/2025` and `/nbafastbreak/2026` with seeded data to ensure the same blades render.

## Implementation Plan (Detailed)
1. **Schema & Data Model**
   - Confirm which table(s) hold season-specific NBA data: `nba4s`, boxes, days-of-week, and any team metadata table(s).
   - Add a `season_year` (INT) column to `nba4s` and `nba4s_test`.
   - Consider `season_year` on `teams` only if logos/colors or names vary per season.
   - Index on `season_year` and `team_id` for query performance.
   - Decide the source of truth for team list per season (likely `nba4s` + `teams`).

2. **Routing**
   - Add a route: `/nbafastbreak/{season?}` with a default to current season.
   - Keep `/nbafastbreak2025` as a redirect to `/nbafastbreak/2025`.
   - Validate season input (e.g., 4 digits, known seasons) and return 404 or fallback.

3. **Controller Refactor**
   - Update `nbatouchdownController@index2025_reg` to accept `$season` or create a new `indexSeason($season)`.
   - Centralize season logic in a helper/service: `resolveSeason(request)` and `getTeamsForSeason($season)`.
   - Filter all queries by `season_year`:
     - `nba4s` records
     - `scheduled_games`, `next games`
     - `DaysOfWeek`, `BoxesData`, `RushingStats`
   - Ensure the controller builds a consistent `teamStats` structure regardless of season.

4. **Admin Panel Updates (`/nba4`)**
   - Add season selector/dropdown in the admin UI.
   - Save updates with the selected `season_year`.
   - Allow cloning of last season into a new season (one-click seed).
   - Add a flag `is_active_season` or a settings table so the app knows the default season.

5. **View Updates**
   - Keep all blade file names and includes the same.
   - Replace any hardcoded year text with `{{ $season }}` or a helper.
   - Ensure the header shows the active season from controller.
   - No changes to team blade markup; only data input changes.

6. **Data Flow & Configuration**
   - Build a config map for team assets if needed (logos/colors), but allow DB overrides.
   - Use DB values first, fall back to config only if missing.
   - Prevent hardcoded IDs by using `team_id` lookups tied to the season’s team list.

7. **Backward Compatibility**
   - Keep 2025 working with no admin changes by defaulting to `season_year = 2025`.
   - Provide fallbacks if season data is incomplete: show “Season not ready” banners.

8. **Testing & QA**
   - Seed or copy `2025` → `2026` data for test.
   - Visit `/nbafastbreak/2025` and `/nbafastbreak/2026` and compare.
   - Confirm admin changes update the correct season without breaking other seasons.
   - Run a regression check on `/nba4` updates.

9. **Docs**
   - Add a “Roll Season” checklist to docs:
     - Create new season in admin
     - Clone previous season data
     - Validate days-of-week and boxes data
     - Activate season for default URL
