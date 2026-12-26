# Dockerfile Backend Production FlipPlay (Railway / Render / Fly.io / Koyeb)
FROM php:8.4-cli

# Install ekstensi PHP dan tools sistem yang dibutuhkan Laravel & Vite
RUN apt-get update && apt-get install -y \
    git \
    curl \
    unzip \
    libzip-dev \
    libsqlite3-dev \
    libpng-dev \
    libjpeg-dev \
    libwebp-dev \
    libonig-dev \
    libpq-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install pdo pdo_sqlite pdo_mysql pdo_pgsql mbstring zip gd \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Node.js 22 untuk build aset Vite saat deploy unified
RUN curl -fsSL https://deb.nodesource.com/setup_22.x | bash - \
    && apt-get install -y nodejs \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Salin file aplikasi
COPY . .

# Install dependency PHP & build Vite assets
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && npm ci --omit=dev || npm install \
    && npm run build \
    && rm -rf node_modules

# Pastikan direktori writable dan script entrypoint dapat dieksekusi
RUN mkdir -p storage/app/public/thumbnails storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache database \
    && chmod -R 775 storage bootstrap/cache database \
    && chmod +x docker/entrypoint.sh

EXPOSE 8000

CMD ["./docker/entrypoint.sh"]
