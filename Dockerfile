# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# BeznLink — production image (php-fpm). Nginx, queue worker and scheduler are
# separate compose services built on top of this image.
# ---------------------------------------------------------------------------

# ---------- Stage 1: frontend assets (Vite build) ----------
FROM node:20-alpine AS frontend
WORKDIR /build
COPY package.json package-lock.json ./
RUN npm ci --ignore-scripts
COPY . .
RUN npm run build

# ---------- Stage 2: composer dependencies (no dev deps) ----------
FROM composer:2 AS composer-deps
WORKDIR /build
COPY composer.json composer.lock ./
RUN composer install \
        --no-dev \
        --no-scripts \
        --no-interaction \
        --prefer-dist \
        --optimize-autoloader \
        --ignore-platform-req=php+ \
        --ignore-platform-req=ext-fileinfo

# ---------- Stage 3: runtime ----------
FROM php:8.3-fpm-alpine AS app

# System deps + PHP extensions needed at runtime (SQLite, queues, fileinfo).
RUN set -eux; \
    apk add --no-cache \
        sqlite-dev \
        icu-dev \
        oniguruma-dev \
        libxml2-dev \
        zip \
    ; \
    docker-php-ext-install -j"$(nproc)" \
        pdo_sqlite \
        sqlite3 \
        mbstring \
        fileinfo \
        intl \
        pcntl \
        opcache \
    ; \
    rm -rf /var/cache/apk/*

# Optimized defaults for production (opcache etc.).
COPY docker/php/php.ini /usr/local/etc/php/conf.d/beznlink.ini

# php-fpm pool: listen on all interfaces (reachable from the nginx service)
# and keep the container environment visible to workers (clear_env=no) so
# compose `env_file` values reach Laravel without a .env file.
COPY docker/php/www.conf /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/html

# App code (storage/, vendor/, node_modules/, .env are excluded via .dockerignore).
COPY . .

# Production vendor + built frontend from the earlier stages.
COPY --from=composer-deps /build/vendor /var/www/html/vendor
COPY --from=frontend /build/public/build /var/www/html/public/build

# Writability + a `.env` placeholder so artisan does not warn.
RUN set -eux; \
    mkdir -p storage/framework/cache/data \
             storage/framework/sessions \
             storage/framework/views \
             storage/logs \
             storage/app/public \
             bootstrap/cache; \
    touch storage/logs/laravel.log; \
    chown -R www-data:www-data storage bootstrap/cache public; \
    chmod -R ug+rwX storage bootstrap/cache public

# Discover service providers so cached config/route/views work at first boot.
RUN composer dump-autoload --no-dev --optimize --ignore-platform-req=php+ --ignore-platform-req=ext-fileinfo \
    && php artisan package:discover --ansi || true

COPY docker/php/entrypoint.sh /usr/local/bin/beznlink-entrypoint
RUN chmod +x /usr/local/bin/beznlink-entrypoint

EXPOSE 9000

ENTRYPOINT ["beznlink-entrypoint"]
CMD ["php-fpm"]
