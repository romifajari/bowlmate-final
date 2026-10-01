#!/bin/sh
set -e

mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
php artisan config:clear
php artisan storage:link 2>/dev/null || true
until php artisan migrate --force; do echo "Menunggu database..."; sleep 2; done
php artisan db:seed --force
exec php artisan serve --host=0.0.0.0 --port=8000
