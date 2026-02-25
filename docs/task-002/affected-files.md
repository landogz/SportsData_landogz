# Affected Files (Season-Agnostic NBA Fastbreak)

This is the expected touch list if the season‑agnostic changes are implemented fully.

## Routes
- `routes/web.php`

## Controllers
- `app/Http/Controllers/nbatouchdownController.php`
- `app/Http/Controllers/AdminController.php`
- `app/Http/Controllers/Nba4s.php`
- `app/Http/Controllers/TestAdminController.php`
- `app/Http/Controllers/NBAmins.php`
- `app/Http/Controllers/ExpertsController.php`
- `app/Http/Controllers/EmailSenderController.php`

## Console / Jobs
- `app/Console/Commands/NbaFetchGames.php`

## Admin Views
- `resources/views/auth/admin/nba4.blade.php`

## Public Views
- `resources/views/pages/nbatouchdown-2025_reg.blade.php`
- `resources/views/pages/sub-tables-nba-2025_reg/*.blade.php` (only for header year display, not structure)

## Database
- `nba4s` (add `season_year`)
- `nba4s_test` (add `season_year`)
- `teams` (optional, only if season-specific metadata is needed)

