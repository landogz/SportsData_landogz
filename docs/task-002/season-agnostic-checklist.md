# Season-Agnostic NBA Fastbreak Checklist

## Schema
- [ ] Add `season_year` to `nba4s`
- [ ] Add `season_year` to `nba4s_test` (if still used)
- [ ] Add indexes on `(season_year, team_id)`
- [ ] Decide if `teams` needs `season_year`

## Routes
- [ ] Add `/nbafastbreak/{season?}` route
- [ ] Add redirect from `/nbafastbreak2025` to `/nbafastbreak/2025`
- [ ] Validate season param (4-digit year)

## Controller
- [ ] Accept `$season` parameter
- [ ] Filter `nba4s` queries by `season_year`
- [ ] Pass `$season` to views
- [ ] Use DB team list by season

## Admin
- [ ] Add season selector in `/nba4`
- [ ] Save edits under `season_year`
- [ ] Add “Clone season” shortcut
- [ ] Add “Active season” setting

## Views
- [ ] Replace hardcoded year strings with `$season`
- [ ] Keep blade structure unchanged

## QA
- [ ] `/nbafastbreak/2025` renders correctly
- [ ] `/nbafastbreak/2026` renders correctly
- [ ] Admin edits only affect selected season
- [ ] Missing season data fails gracefully (banner or fallback)

