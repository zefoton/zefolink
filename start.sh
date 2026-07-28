#!/usr/bin/env bash
#
# start.sh — Jalankan BeznLink pada 0.0.0.0:<PORT> (default 8000).
# Penggunaan: ./start.sh [PORT]
#
set -euo pipefail

cd "$(dirname "$0")"

PORT="${1:-8000}"
HOST="0.0.0.0"
PID_FILE="storage/beznlink.pid"
LOG_FILE="storage/logs/serve.log"

# Sudah berjalan?
if [ -f "$PID_FILE" ] && kill -0 "$(cat "$PID_FILE")" 2>/dev/null; then
    echo "⚠️  BeznLink sudah berjalan (PID $(cat "$PID_FILE")). Jalankan ./stop.sh dulu."
    exit 1
fi

# Setup pertama kali bila perlu.
[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64:' .env || php artisan key:generate --force
[ -f database/database.sqlite ] || { [ "$(grep '^DB_CONNECTION=' .env)" = "DB_CONNECTION=sqlite" ] && touch database/database.sqlite; }

# Bersihkan cache konfigurasi/route agar perubahan terbaca.
php artisan config:clear >/dev/null 2>&1 || true
php artisan route:clear >/dev/null 2>&1 || true

echo "🚀 Menjalankan BeznLink di http://${HOST}:${PORT}"
nohup php artisan serve --host="${HOST}" --port="${PORT}" > "${LOG_FILE}" 2>&1 &
echo $! > "${PID_FILE}"
sleep 2

if kill -0 "$(cat "$PID_FILE")" 2>/dev/null; then
    IP=$(hostname -I 2>/dev/null | awk '{print $1}')
    echo "✅ Berjalan (PID $(cat "$PID_FILE"))."
    echo "   Lokal   : http://127.0.0.1:${PORT}"
    [ -n "${IP:-}" ] && echo "   Jaringan: http://${IP}:${PORT}"
    echo "   Log     : ${LOG_FILE}"
else
    echo "❌ Gagal start. Cek ${LOG_FILE}:"
    tail -n 20 "${LOG_FILE}" || true
    rm -f "${PID_FILE}"
    exit 1
fi
