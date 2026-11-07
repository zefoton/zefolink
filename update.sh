#!/usr/bin/env bash
#
# update.sh — Update mysrc.me setelah git pull.
#
# Alur:
#   1. Buat backup database otomatis sebelum update (./backup.sh)
#   2. Rebuild container Docker dengan kode terbaru (--build)
#   3. Jalankan container baru (up -d --wait)
#   4. Jalankan migrasi & refresh cache (otomatis di entrypoint app)
#   5. Verifikasi health check (/up -> 200)
#
set -euo pipefail

cd "$(dirname "$0")"

ENV_FILE=".env.docker"
GREEN=$'\033[32m'; YELLOW=$'\033[33m'; RED=$'\033[31m'; NC=$'\033[0m'
say() { echo "${GREEN}→${NC} $*"; }
warn() { echo "${YELLOW}⚠${NC} $*"; }
err() { echo "${RED}✗${NC} $*"; }

say "Memulai update mysrc.me..."

# 1. Cek docker
if ! command -v docker >/dev/null 2>&1; then
    err "Docker tidak ditemukan. Pastikan Docker terinstall."
    exit 1
fi

COMPOSE=(docker compose)
[ -f "$ENV_FILE" ] && COMPOSE=(docker compose --env-file "$ENV_FILE")

# 2. Backup database jika container db aktif
if [ -n "$("${COMPOSE[@]}" ps -q db 2>/dev/null)" ]; then
    say "Membuat backup database pengaman sebelum update..."
    ./backup.sh 2>/dev/null || warn "Backup otomatis dilewati / gagal, melanjutkan update..."
fi

# 3. Build & Up
say "Membangun ulang image dan menjalankan service..."
"${COMPOSE[@]}" up -d --build --remove-orphans

# 4. Ambil port
PORT=9090
if [ -f "$ENV_FILE" ]; then
    PORT_IN_ENV=$(grep -E '^[[:space:]]*PORT=' "$ENV_FILE" 2>/dev/null | cut -d= -f2- | tr -d ' "\r' || true)
    [ -n "$PORT_IN_ENV" ] && PORT="$PORT_IN_ENV"
fi

# 5. Health check
say "Memverifikasi aplikasi merespons di port ${PORT}..."
HEALTHY=false
for _ in $(seq 1 30); do
    code=$(curl -s -o /dev/null -w '%{http_code}' "http://127.0.0.1:${PORT}/up" 2>/dev/null || echo 000)
    if [ "$code" = "200" ]; then
        HEALTHY=true
        break
    fi
    sleep 2
done

if [ "$HEALTHY" = "true" ]; then
    say "Health check OK (/up → 200)."
    "${COMPOSE[@]}" exec -T app php artisan optimize:clear >/dev/null 2>&1 || true
    echo ""
    echo "✅ Update selesai! mysrc.me berhasil diperbarui dan berjalan normal."
    echo "   Lokal: http://127.0.0.1:${PORT}"
else
    err "Aplikasi belum merespons di http://127.0.0.1:${PORT}/up"
    warn "Periksa log dengan: docker compose logs -f app"
    exit 1
fi
