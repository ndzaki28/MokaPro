# Tahap 1: Build Frontend React
FROM node:20-alpine AS frontend-builder
WORKDIR /app/frontend
COPY frontend/package*.json ./
RUN npm ci
COPY frontend/ ./
ENV VITE_API_URL=https://mokapro-production.up.railway.app
RUN npm run build

# Tahap 2: Jalankan Backend Laravel + Hasil Build Frontend
FROM php:8.3-cli

RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libsqlite3-dev \
    && docker-php-ext-install pdo pdo_pgsql pdo_sqlite zip \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
COPY backend/ ./

# Salin aset gambar frontend agar ProductSeeder bisa menemukannya
COPY frontend/src/assets /var/www/frontend/src/assets

# Salin hasil build React ke dalam Laravel
COPY --from=frontend-builder /app/frontend/dist /tmp/dist
RUN cp /tmp/dist/index.html ./resources/views/app.blade.php \
    && rm /tmp/dist/index.html \
    && cp -r /tmp/dist/* ./public/ 2>/dev/null || true \
    && rm -rf /tmp/dist

RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 8080

CMD rm -rf public/storage \
    && php artisan storage:link \
    && php artisan config:cache \
    && php artisan route:cache \
    && php artisan migrate --force \
    && php artisan db:seed --force \
    && exec php artisan serve --host=0.0.0.0 --port=${PORT:-8080}