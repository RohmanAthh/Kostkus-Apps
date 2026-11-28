#!/usr/bin/env bash
set -euo pipefail

cd /var/www/html

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs storage/app/private bootstrap/cache
chmod -R 775 storage bootstrap/cache

php artisan storage:link >/dev/null 2>&1 || true

# Cache config, routes, and views using runtime environment variables
php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_DEMO_SEED:-false}" = "true" ]; then
    php artisan db:seed --class=DemoSeeder --force
fi

cd /var/www/html/public
exec php -S "0.0.0.0:${PORT:-8000}" ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php
