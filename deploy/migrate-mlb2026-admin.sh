#!/usr/bin/env bash
# Run only MLB 2026 admin / grading migrations (skips older pending migrations like nfl4s).
#
# From project root on the server:
#   sudo bash deploy/fix-laravel-permissions.sh www-data
#   sudo -u www-data bash deploy/migrate-mlb2026-admin.sh
#
# Or as ec2-user after permissions are fixed:
#   bash deploy/migrate-mlb2026-admin.sh

set -euo pipefail

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
cd "${APP_DIR}"

MIGRATIONS=(
  "database/migrations/2026_06_04_120000_mlb2026_v14_qualifies_mrt.php"
  "database/migrations/2026_06_04_140000_mlb2026_admin_grid.php"
  "database/migrations/2026_06_04_150000_mlb2026_admin_panel_overrides.php"
  "database/migrations/2026_06_10_100000_mlb2026_admin_grid_display_overrides.php"
)

echo "MLB 2026 admin migrations only (project: ${APP_DIR})"
echo ""

for rel in "${MIGRATIONS[@]}"; do
  if [[ ! -f "${rel}" ]]; then
    echo "Missing migration file: ${rel}" >&2
    exit 1
  fi
  echo "==> php artisan migrate --path=${rel} --force"
  php artisan migrate --path="${rel}" --force
  echo ""
done

echo "Done. Verify with: php artisan migrate:status | grep mlb2026"
