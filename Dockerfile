# syntax=docker/dockerfile:1

# ---------------------------------------------------------------------------
# Zefolink — production image (php-fpm). Nginx, queue worker, scheduler and the
# backup job are separate compose services built on top of this image.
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
        --ignore-platform-req=ext-fileinfo \
        --ignore-platform-req=ext-gd

# ---------- Stage 3: runtime ----------
# composer.lock pulls symfony 8.1 (php >= 8.4.1), so the runtime base MUST be 8.4+.
FROM php:8.4-fpm-alpine AS app

# System deps + PHP extensions needed at runtime: PostgreSQL (pdo_pgsql),
# fileinfo, intl, opcache, queues (pcntl), QR generation (gd), and Sentry profiling (excimer).
# postgresql-client ships pg_dump/pg_restore for backup.sh / restore.sh.
RUN set -eux; \
    apk add --no-cache \
        postgresql-client \
        postgresql-dev \
        tzdata \
        icu-dev \
        oniguruma-dev \
        libxml2-dev \
        zip \
        freetype-dev \
        libjpeg-turbo-dev \
        libpng-dev \
    ; \
    apk add --no-cache --virtual .build-deps $PHPIZE_DEPS; \
    pecl install excimer; \
    docker-php-ext-enable excimer; \
    docker-php-ext-configure gd --with-freetype --with-jpeg; \
    docker-php-ext-install -j"$(nproc)" \
        pdo_pgsql \
        pgsql \
        mbstring \
        fileinfo \
        intl \
        pcntl \
        opcache \
        gd \
    ; \
    apk del --no-network .build-deps; \
    rm -rf /var/cache/apk/* /tmp/pear

# Container clock. Laravel reads APP_TIMEZONE, but the backup loop schedules
# with the shell `date`, so the OS clock has to match or BACKUP_AT drifts.
ENV TZ=Asia/Jakarta
RUN ln -snf "/usr/share/zoneinfo/$TZ" /etc/localtime && echo "$TZ" > /etc/timezone

# Optimized defaults for production (opcache etc.).
COPY docker/php/php.ini /usr/local/etc/php/conf.d/zefolink.ini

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

COPY docker/php/entrypoint.sh /usr/local/bin/zefolink-entrypoint
COPY docker/php/backup-loop.sh /usr/local/bin/zefolink-backup-loop
RUN chmod +x /usr/local/bin/zefolink-entrypoint /usr/local/bin/zefolink-backup-loop

EXPOSE 9000

ENTRYPOINT ["zefolink-entrypoint"]
CMD ["php-fpm"]
