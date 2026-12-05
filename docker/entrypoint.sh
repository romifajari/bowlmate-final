#!/bin/sh
set -e

mkdir -p storage/app/public storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
php artisan config:clear
php artisan storage:link 2>/dev/null || true
until php artisan migrate --force; do echo "Menunggu database..."; sleep 2; done
php artisan db:seed --force
# Run the scheduler in the background. It resets stock after each outlet closes.
php artisan schedule:work >/dev/null 2>&1 &
exec php artisan serve --host=0.0.0.0 --port=3000
