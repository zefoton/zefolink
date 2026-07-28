#!/usr/bin/env bash
#
# stop.sh — Hentikan server BeznLink yang dijalankan start.sh.
#
set -euo pipefail

cd "$(dirname "$0")"
PID_FILE="storage/beznlink.pid"

if [ -f "$PID_FILE" ]; then
    PID="$(cat "$PID_FILE")"
    if kill -0 "$PID" 2>/dev/null; then
        kill "$PID" 2>/dev/null || true
        sleep 1
        kill -9 "$PID" 2>/dev/null || true
        echo "🛑 BeznLink dihentikan (PID $PID)."
    else
        echo "ℹ️  Proses PID $PID tidak berjalan."
    fi
    rm -f "$PID_FILE"
else
    # Fallback: cari proses artisan serve.
    if pkill -f "artisan serve" 2>/dev/null; then
        echo "🛑 Proses 'artisan serve' dihentikan."
    else
        echo "ℹ️  Tidak ada server BeznLink yang berjalan."
    fi
fi
