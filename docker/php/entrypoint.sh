#!/bin/sh
#
# BeznLink container entrypoint.
#
# - prepares runtime directories (shared storage volume)
# - waits for PostgreSQL to accept connections
# - generates + persists APP_KEY in storage/.app_key (shared across containers)
# - runs migrations + SettingSeeder only when RUN_SETUP=true (the `app` service)
# - caches config/routes/views/events for production
# - execs the container command (php-fpm, queue:work, schedule:work, ...)
#
set -e

APP_DIR=/var/www/html
cd "$APP_DIR"

echo "[beznlink] boot: preparing runtime directories"
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         storage/app/public \
         storage/app/backups
chown -R www-data:www-data storage bootstrap/cache 2>/dev/null || true

# --- Wait for PostgreSQL --------------------------------------------------
# compose already gates on the db healthcheck, but worker/scheduler restarts
# can still race a reloading database — so every container waits here.
if [ "${DB_CONNECTION:-pgsql}" = "pgsql" ]; then
    PG_HOST="${DB_HOST:-db}"
    PG_PORT="${DB_PORT:-5432}"
    echo "[beznlink] boot: waiting for postgres at ${PG_HOST}:${PG_PORT}"
    tries=0
    until PGPASSWORD="${DB_PASSWORD:-}" pg_isready \
            -h "$PG_HOST" -p "$PG_PORT" \
            -U "${DB_USERNAME:-beznlink}" -d "${DB_DATABASE:-beznlink}" >/dev/null 2>&1; do
        tries=$((tries + 1))
        if [ "$tries" -ge 60 ]; then
            echo "[beznlink] boot: FATAL — postgres tidak siap setelah 60 percobaan." >&2
            exit 1
        fi
        sleep 2
    done
    echo "[beznlink] boot: postgres siap"
fi

# --- APP_KEY (stable across app/worker/scheduler via shared volume) ------
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then
    KEY_FILE="$APP_DIR/storage/.app_key"
    if [ -s "$KEY_FILE" ]; then
        APP_KEY="$(cat "$KEY_FILE")"
        export APP_KEY
        echo "[beznlink] boot: loaded APP_KEY from storage/.app_key"
    else
        APP_KEY="base64:$(php -r 'echo base64_encode(random_bytes(32));')"
        echo "$APP_KEY" > "$KEY_FILE"
        chown www-data:www-data "$KEY_FILE" 2>/dev/null || true
        export APP_KEY
        echo "[beznlink] boot: generated APP_KEY -> storage/.app_key"
    fi
fi

# --- DB setup (only on the `app` container; RUN_SETUP=true) --------------
RUN_SETUP="$(printf '%s' "${RUN_SETUP:-true}" | tr '[:upper:]' '[:lower:]')"
if [ "$RUN_SETUP" = "true" ]; then
    echo "[beznlink] boot: running migrations"
    php artisan migrate --force

    echo "[beznlink] boot: seeding system settings"
    php artisan db:seed --class='Database\Seeders\SettingSeeder' --force || \
        echo "[beznlink] boot: SettingSeeder skipped (non-fatal)"

    echo "[beznlink] boot: seeding admin account from env"
    php artisan db:seed --class='Database\Seeders\AdminSeeder' --force || \
        echo "[beznlink] boot: AdminSeeder skipped (non-fatal)"
else
    echo "[beznlink] boot: RUN_SETUP=false — skipping database setup"
fi

# --- Storage symlink for public uploads ----------------------------------
php artisan storage:link 2>/dev/null || true

# --- Publish built frontend assets to the shared storage volume -----------
# The nginx service has no code of its own and serves /build/ from here.
if [ -d "$APP_DIR/public/build" ]; then
    echo "[beznlink] boot: publishing build assets to shared volume"
    mkdir -p "$APP_DIR/storage/app/public/build"
    cp -rf "$APP_DIR/public/build/." "$APP_DIR/storage/app/public/build/"
fi

# --- Production caches -----------------------------------------------------
php artisan optimize:clear 2>/dev/null || true
php artisan config:cache 2>/dev/null || true
php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true
php artisan event:cache 2>/dev/null || true

echo "[beznlink] boot: ready."
exec "$@"
