#!/usr/bin/env bash
#
# stop.sh — Hentikan semua container BeznLink
#           (db / app / nginx / worker / scheduler / backup).
#
# Data TETAP aman di volume:
#   beznlink_pgdata   → database PostgreSQL
#   beznlink_storage  → file publik/upload + APP_KEY
#   beznlink_backups  → arsip backup
#
# Untuk menghapus data sekaligus (DESTRUKTIF): ./start.sh --fresh
#
set -euo pipefail

cd "$(dirname "$0")"

ENV_FILE=".env.docker"

if [ ! -f docker-compose.yml ]; then
    echo "ℹ️  docker-compose.yml tidak ditemukan. Abort."
    exit 1
fi

if ! command -v docker >/dev/null 2>&1 || ! docker info >/dev/null 2>&1; then
    echo "ℹ️  Docker tidak tersedia / daemon tidak berjalan — tidak ada yang perlu dihentikan."
    exit 0
fi

# --env-file agar substitusi ${DB_PASSWORD} di compose tidak error saat parsing.
COMPOSE=(docker compose)
[ -f "$ENV_FILE" ] && COMPOSE=(docker compose --env-file "$ENV_FILE")

if [ -n "$("${COMPOSE[@]}" ps -q 2>/dev/null)" ]; then
    "${COMPOSE[@]}" down --remove-orphans
    echo "🛑 BeznLink dihentikan. Database & backup tetap aman di volume."
else
    echo "ℹ️  Tidak ada container BeznLink yang berjalan."
fi
