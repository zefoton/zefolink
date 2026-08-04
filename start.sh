#!/usr/bin/env bash
#
# start.sh — Bootstrap lengkap + jalankan BeznLink di 0.0.0.0:<PORT>.
#
# Otomatis menangani (jika belum ada):
#   - instalasi PHP 8.3 + ekstensi + Node.js via apt (butuh sudo sekali)
#   - composer (fallback: composer.phar lokal)
#   - .env + APP_KEY + database/database.sqlite
#   - composer install + npm ci + npm run build
#   - migrasi + SettingSeeder (idempotent; "--fresh" untuk reset DB)
# Lalu menjalankan `php artisan serve` di background.
#
# Penggunaan:
#   ./start.sh [PORT] [--build] [--fresh]
#
set -euo pipefail

cd "$(dirname "$0")"

PORT="8000"
BUILD=false
FRESH=false
for arg in "$@"; do
    case "$arg" in
        --build) BUILD=true ;;
        --fresh) FRESH=true ;;
        *[0-9]*) PORT="$arg" ;;
    esac
done

HOST="0.0.0.0"
PID_FILE="storage/beznlink.pid"
LOG_FILE="storage/logs/serve.log"

GREEN=$'\033[32m'; YELLOW=$'\033[33m'; RED=$'\033[31m'; NC=$'\033[0m'
say() { echo "${GREEN}→${NC} $*"; }
warn() { echo "${YELLOW}⚠${NC} $*"; }
err() { echo "${RED}✗${NC} $*"; }

# Sudah berjalan?
if [ -f "$PID_FILE" ] && kill -0 "$(cat "$PID_FILE")" 2>/dev/null; then
    err "BeznLink sudah berjalan (PID $(cat "$PID_FILE")). Jalankan ./stop.sh dulu."
    exit 1
fi

mkdir -p storage/logs

# ---------------------------------------------------------------------------
# 1. Toolchain
# ---------------------------------------------------------------------------

# PHP >= 8.4 (composer.lock butuh symfony 8.1 → PHP 8.4.1+).
# Jika php8.4 belum ada, pasang PPA ondrej dulu lalu install php8.4.
if ! command -v php >/dev/null 2>&1 || ! php -r 'exit(version_compare(PHP_VERSION, "8.4.0", ">=") ? 0 : 1);'; then
    warn "PHP 8.4+ tidak ditemukan. Memasang PPA ondrej + php8.4 (butuh password sudo)…"
    if ! command -v add-apt-repository >/dev/null 2>&1; then
        sudo DEBIAN_FRONTEND=noninteractive apt-get install -y software-properties-common
    fi
    sudo add-apt-repository -y ppa:ondrej/php >/dev/null
    sudo apt-get update -qq
    sudo DEBIAN_FRONTEND=noninteractive apt-get install -y \
        php8.4-cli php8.4-sqlite3 php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath php8.4-fileinfo unzip
    sudo update-alternatives --set php /usr/bin/php8.4
fi

# Ekstensi PHP yang wajib ada.
PHP_EXT_MISSING=0
for ext in pdo_sqlite sqlite3 mbstring xml curl zip gd intl bcmath fileinfo; do
    php -m | grep -qi "^${ext}\$" || { warn "Ekstensi PHP '$ext' belum ada."; PHP_EXT_MISSING=1; }
done
if [ "$PHP_EXT_MISSING" = "1" ]; then
    warn "Memasang ekstensi PHP yang kurang (butuh sudo)…"
    sudo DEBIAN_FRONTEND=noninteractive apt-get install -y \
        php8.4-cli php8.4-sqlite3 php8.4-mbstring php8.4-xml php8.4-curl php8.4-zip php8.4-gd php8.4-intl php8.4-bcmath php8.4-fileinfo
fi

# Composer (pakai composer.phar lokal bila tidak terpasang global).
COMPOSER="$(command -v composer || true)"
if [ -z "$COMPOSER" ]; then
    if [ ! -f composer.phar ]; then
        say "Mengunduh composer.phar…"
        if command -v curl >/dev/null 2>&1; then
            curl -sS https://getcomposer.org/installer -o composer-setup.php
        else
            php -r 'copy("https://getcomposer.org/installer", "composer-setup.php");'
        fi
        php composer-setup.php
        rm -f composer-setup.php
    fi
    COMPOSER="php composer.phar"
fi

# Node.js + npm untuk frontend.
if ! command -v node >/dev/null 2>&1 || ! command -v npm >/dev/null 2>&1; then
    warn "Node.js/npm tidak ditemukan. Instalasi via apt akan butuh password sudo…"
    sudo DEBIAN_FRONTEND=noninteractive apt-get install -y nodejs npm
fi

# ---------------------------------------------------------------------------
# 2. .env / APP_KEY / database
# ---------------------------------------------------------------------------

[ -f .env ] || { say "Membuat .env dari .env.example"; cp .env.example .env; }
if [ "$(grep '^DB_CONNECTION=' .env | cut -d= -f2)" = "sqlite" ] && [ ! -f database/database.sqlite ]; then
    say "Membuat database/database.sqlite…"
    touch database/database.sqlite
fi
if [ "$(grep '^DB_CONNECTION=' .env | cut -d= -f2)" = "sqlite" ] && ! grep -q '^DB_DATABASE=.\+' .env; then
    say "Mengatur DB_DATABASE=database/database.sqlite…"
    sed -i 's|^DB_DATABASE=$|DB_DATABASE=database/database.sqlite|' .env
fi

# ---------------------------------------------------------------------------
# 3. Dependency
# ---------------------------------------------------------------------------

[ -d vendor ] || { say "composer install…"; $COMPOSER install --ignore-platform-req=ext-fileinfo; }

# APP_KEY dibuat setelah vendor terpasang (artisan butuh vendor/autoload.php).
if ! grep -q '^APP_KEY=base64:' .env; then
    say "Membuat APP_KEY…"
    php artisan key:generate --force
fi

[ -d node_modules ] || { say "npm ci…"; npm ci --ignore-scripts; }
if [ "$BUILD" = "true" ] || [ ! -f public/build/manifest.json ]; then
    say "npm run build…"
    npm run build
fi

# ---------------------------------------------------------------------------
# 4. Database
# ---------------------------------------------------------------------------

php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true

# Symlink storage untuk upload avatar biolink / file publik.
php artisan storage:link >/dev/null 2>&1 || true

if [ "$FRESH" = "true" ]; then
    say "migrate:fresh --seed…"
    php artisan migrate:fresh --seed
else
    say "migrate…"
    php artisan migrate --force
    say "SettingSeeder (domain sistem + pengaturan)…"
    php artisan db:seed --class='Database\Seeders\SettingSeeder' --force || warn "SettingSeeder dilewati."
    say "AdminSeeder (akun admin dari .env: ADMIN_EMAIL / ADMIN_PASSWORD)…"
    php artisan db:seed --class='Database\Seeders\AdminSeeder' --force || warn "AdminSeeder dilewati."
fi

# ---------------------------------------------------------------------------
# 5. Jalankan server
# ---------------------------------------------------------------------------

say "Menjalankan BeznLink di http://${HOST}:${PORT}"
nohup php artisan serve --host="${HOST}" --port="${PORT}" > "${LOG_FILE}" 2>&1 &
echo $! > "${PID_FILE}"
sleep 2

if kill -0 "$(cat "$PID_FILE")" 2>/dev/null; then
    IP=$(hostname -I 2>/dev/null | awk '{print $1}')
    echo ""
    echo "✅ BeznLink berjalan:"
    echo "   Lokal   : http://127.0.0.1:${PORT}"
    [ -n "${IP:-}" ] && echo "   Jaringan: http://${IP}:${PORT}"
    echo "   Log     : ${LOG_FILE}"
    echo "   Hentikan: ./stop.sh"
else
    err "Gagal start. Cek ${LOG_FILE}:"
    tail -n 20 "${LOG_FILE}" || true
    rm -f "${PID_FILE}"
    exit 1
fi
