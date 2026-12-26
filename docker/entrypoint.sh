#!/usr/bin/env bash
set -e

cd /var/www/html

# Buat .env jika belum disediakan oleh platform
if [ ! -f .env ] && [ -f .env.example ]; then
    cp .env.example .env
fi

# Pastikan direktori storage dan database tersedia
mkdir -p storage/app/public/thumbnails \
         storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache \
         database

# Generate APP_KEY & JWT_SECRET otomatis jika belum diset di environment
if [ -z "$APP_KEY" ]; then
    php artisan key:generate --force
fi

if [ -z "$JWT_SECRET" ]; then
    php artisan jwt:secret --force
fi

# Jalankan bootstrap database (migrasi, seeding awal jika kosong, storage:link)
php artisan flipplay:bootstrap

# Cache config & route di production jika APP_KEY tersedia
php artisan config:clear || true
php artisan route:clear || true

PORT_TO_USE="${PORT:-8000}"
echo "Starting FlipPlay Backend API on 0.0.0.0:${PORT_TO_USE}"
exec php artisan serve --host=0.0.0.0 --port="${PORT_TO_USE}"
