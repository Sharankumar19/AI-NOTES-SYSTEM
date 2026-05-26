#!/bin/bash
set -e

if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate --force
fi

php artisan migrate --force
php artisan config:cache
php artisan route:cache

exec "$@"
