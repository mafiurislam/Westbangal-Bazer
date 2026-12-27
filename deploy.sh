#!/usr/bin/env bash
set -e

echo "==> Starting West Bengal Bazar Hostinger Deployment..."

mkdir -p bootstrap/cache storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs
chmod -R 775 bootstrap/cache storage

if [ ! -f .env ]; then
  cp .env.example .env
fi

if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
fi
chmod 775 database
chmod 664 database/database.sqlite

if command -v composer >/dev/null 2>&1; then
  composer install --no-dev --optimize-autoloader --no-interaction
fi

php artisan key:generate --force --no-interaction || true
php artisan migrate --force --no-interaction

# Seed only if markets table is empty
MARKET_COUNT=$(php artisan tinker --execute="echo \App\Models\Market::count();" 2>/dev/null || echo "0")
if [ "$MARKET_COUNT" = "0" ]; then
  php artisan db:seed --force --no-interaction
fi

php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> West Bengal Bazar Deployment Complete!"
