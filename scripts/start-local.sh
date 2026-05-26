#!/bin/bash
set -e
cd "$(dirname "$0")/.."

echo "Starting MySQL (Docker)..."
docker compose up -d mysql

echo "Waiting for MySQL..."
for i in {1..30}; do
  if php artisan db:show 2>/dev/null | grep -q ai_notes; then
    break
  fi
  sleep 2
done

php artisan config:clear
php artisan migrate --force
echo ""
echo "Ready! Run: php artisan serve"
echo "Open: http://127.0.0.1:8000"
