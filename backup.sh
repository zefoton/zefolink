#!/usr/bin/env bash
#
# backup.sh — Backup SQLite database BeznLink secara aman.
#
# Menggunakan sqlite3 `.backup` (online backup API) agar aman walau server
# sedang berjalan (tidak ada race/korupsi), lalu mengompres dengan gzip dan
# menyisakan KEEP backup terbaru.
#
# Pemakaian:
#   ./backup.sh                          # backup default ke backups/
#   BACKUP_DIR=/data/backups ./backup.sh # pindah lokasi output
#   BACKUP_KEEP=30 ./backup.sh           # simpan 30 backup terakhir
#
# Cron harian (contoh, jam 02:00):
#   0 2 * * * cd /var/www/beznlink && ./backup.sh >> storage/logs/backup.log 2>&1
#
# Docker: database berada di volume bernama `beznlink_storage`. Jalankan
# backup dari dalam container:
#   docker compose exec app ./backup.sh
#
set -euo pipefail

cd "$(dirname "$0")"

BACKUP_DIR="${BACKUP_DIR:-backups}"
KEEP="${BACKUP_KEEP:-14}"

DB_LOCAL="database/database.sqlite"
DB_DOCKER="storage/database.sqlite"

mkdir -p "$BACKUP_DIR"

stamp="$(date +%Y%m%d-%H%M%S)"
out="${BACKUP_DIR}/beznlink-${stamp}.sqlite"

src=""
[ -f "$DB_LOCAL" ] && src="$DB_LOCAL"
[ -z "$src" ] && [ -f "$DB_DOCKER" ] && src="$DB_DOCKER"

if [ -z "$src" ]; then
    echo "✗ Database tidak ditemukan (cek ${DB_LOCAL} / ${DB_DOCKER})." >&2
    exit 1
fi

if command -v sqlite3 >/dev/null 2>&1; then
    sqlite3 "$src" ".backup '${out}'"
else
    # Fallback: copy langsung bila sqlite3 CLI tidak tersedia.
    cp "$src" "$out"
fi

gzip -f "$out"
echo "✓ Backup selesai: ${out}.gz"

# Prune: simpan hanya KEEP backup terbaru.
ls -1t "${BACKUP_DIR}"/beznlink-*.sqlite.gz 2>/dev/null | tail -n +$((KEEP + 1)) | xargs -r rm -f
echo "✓ Menyimpan ${KEEP} backup terakhir di ${BACKUP_DIR}/"
