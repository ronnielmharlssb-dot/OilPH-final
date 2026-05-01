#!/usr/bin/env sh
set -e

touch database/database.sqlite

php artisan key:generate --force
php artisan migrate:fresh --seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

php artisan serve --host=0.0.0.0 --port="${PORT:-10000}"
