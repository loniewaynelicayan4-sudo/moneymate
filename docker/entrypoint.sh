#!/bin/sh
set -e

# Render injects $PORT (default 10000). Point Apache at it.
PORT="${PORT:-10000}"
export APACHE_PORT="$PORT"
# php:*-apache images include ports.conf + the default vhost; rewrite each.
if [ -f /etc/apache2/ports.conf ]; then
  # shellcheck disable=SC2016
  sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
fi
if [ -f /etc/apache2/sites-available/000-default.conf ]; then
  sed -i "s/<VirtualHost \*:.*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
fi

# Sensible production defaults that don't require dashboard changes.
export APP_ENV="${APP_ENV:-production}"
export APP_TIMEZONE="${APP_TIMEZONE:-Asia/Manila}"
export APP_DEBUG="${APP_DEBUG:-false}"
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}"
export CACHE_STORE="${CACHE_STORE:-file}"
export SESSION_DRIVER="${SESSION_DRIVER:-cookie}"
export QUEUE_CONNECTION="${QUEUE_CONNECTION:-database}"

# Run pending migrations. Migrations are idempotent, so re-running on
# every deploy/restart is safe.
php artisan config:clear || true
php artisan migrate --force
php artisan optimize --no-interaction

# Cache for production. If APP_KEY is missing, config:cache would bake in
# broken values, so only cache when a key exists.
if [ -n "${APP_KEY:-}" ]; then
  php artisan config:cache --no-interaction || true
  php artisan route:cache --no-interaction || true
  php artisan view:cache --no-interaction || true
fi

# Recreate the public storage symlink (filesystem is ephemeral per deploy).
php artisan storage:link --no-interaction || true

exec "$@"
