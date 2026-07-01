#!/usr/bin/env bash
# Fix Laravel storage / cache permissions on Linux servers.
# Usage (from project root on server):
#   sudo bash deploy/fix-laravel-permissions.sh
#   sudo bash deploy/fix-laravel-permissions.sh www-data

set -euo pipefail

APP_DIR="$(cd "$(dirname "$0")/.." && pwd)"
WEB_USER="${1:-www-data}"

echo "Fixing permissions in ${APP_DIR} for user ${WEB_USER}..."

chown -R "${WEB_USER}:${WEB_USER}" "${APP_DIR}/storage" "${APP_DIR}/bootstrap/cache"
chmod -R ug+rwx "${APP_DIR}/storage" "${APP_DIR}/bootstrap/cache"

if command -v php >/dev/null 2>&1; then
    echo "Clearing Laravel caches..."
    (cd "${APP_DIR}" && php artisan view:clear && php artisan config:clear) || true
fi

echo "Done. storage/ and bootstrap/cache/ are writable by ${WEB_USER}."
