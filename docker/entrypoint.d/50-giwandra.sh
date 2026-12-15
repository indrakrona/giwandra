#!/bin/sh
# Runs on container start (serversideup entrypoint.d): prepares the database, content and caches.
set -e
cd /var/www/html
[ "${GIWANDRA_ROLE:-web}" = "web" ] || exit 0

DB="${DB_DATABASE:-/var/www/html/database/runtime/database.sqlite}"
[ -f "$DB" ] || { mkdir -p "$(dirname "$DB")"; touch "$DB"; }

php artisan storage:link --force >/dev/null 2>&1 || true
php artisan migrate --force
# The seeder only fills empty tables, so CMS edits are never overwritten.
php artisan db:seed --force

# Create the first CMS account from the environment (only if that email has no account yet).
if [ -n "${ADMIN_EMAIL}" ] && [ -n "${ADMIN_PASSWORD}" ]; then
  php artisan cms:admin "${ADMIN_EMAIL}" --name="${ADMIN_NAME:-Admin}" --password="${ADMIN_PASSWORD}" --if-missing || true
fi

php artisan filament:assets >/dev/null 2>&1 || true
php artisan optimize
php artisan filament:optimize >/dev/null 2>&1 || true
