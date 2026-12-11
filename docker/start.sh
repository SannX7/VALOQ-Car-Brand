#!/bin/sh
# Entrypoint container: siapkan env, database SQLite, migrasi, cache, lalu jalankan server.
set -e
cd /app

[ -f .env ] || cp .env.example .env
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
touch database/database.sqlite

# Kalau APP_KEY belum diset lewat environment hosting, buat otomatis (disarankan tetap set manual agar session stabil)
if [ -z "$APP_KEY" ] && ! grep -q '^APP_KEY=base64' .env; then
  php artisan key:generate --force
fi

php artisan migrate --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

exec php artisan serve --host=0.0.0.0 --port="${PORT:-8080}"
