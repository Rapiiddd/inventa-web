#!/bin/sh
set -e
cd /var/www/html

mkdir -p storage/app/public storage/framework/cache/data \
         storage/framework/sessions storage/framework/views storage/logs
chown -R www-data:www-data storage bootstrap/cache

php artisan package:discover --ansi
php artisan storage:link || true
php artisan migrate --force
php artisan config:cache
php artisan view:cache

exec apache2-foreground