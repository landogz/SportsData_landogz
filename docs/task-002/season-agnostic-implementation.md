# Season-Agnostic NBA Fastbreak Implementation

## Schema Changes
- `nba4s`  
  - Add `season_year` INT NOT NULL DEFAULT 2025  
  - Add index on `(season_year, team_id)`
- `nba4s_test`  
  - Add `season_year` INT NOT NULL DEFAULT 2025  
  - Add index on `(season_year, team_id)`
- `teams`  
  - Only add `season_year` if team metadata differs by season (logos, colors, naming). Otherwise keep `teams` global.

## Route & Controller
- Route:
  - `/nbafastbreak/{season?}` (default to current season)
  - `/nbafastbreak2025` → redirect to `/nbafastbreak/2025`
- Controller:
  - Accept `$season` parameter
  - Filter every `nba4s` query by `season_year = $season`
  - Pass `$season` to view for header rendering

## Admin Panel (`/nba4`)
- Add season selector in admin UI
- All edits must be saved under the selected `season_year`
- Add “Clone last season” button to copy a previous season into a new season
- Add “Active season” setting used when `/nbafastbreak` is accessed without a year

## Data Flow
- Fetch team list from `nba4s` joined to `teams` using `team_id`, filtered by `season_year`
- Use DB for team logos/colors if available, otherwise fallback to config
- Keep blades unchanged; only input data changes

## QA Steps
- Seed 2026 data by cloning 2025
- Verify `/nbafastbreak/2025` and `/nbafastbreak/2026` show the same UI and correct data
- Verify admin updates don’t cross seasons
- Verify missing season data shows a safe fallback banner (no hard errors)

