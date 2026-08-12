#!/usr/bin/env bash
#
# backup.sh — Backup manual database PostgreSQL BeznLink (on-demand).
#
# Backup otomatis harian sudah dijalankan oleh service `backup` di
# docker-compose.yml (lihat docker/php/backup-loop.sh). Script ini untuk
# backup sewaktu-waktu, misalnya sebelum deploy atau migrasi.
#
# Memakai `pg_dump -Fc` (custom format) lalu gzip. Restore: ./restore.sh <file>
#
# Pemakaian:
#   ./backup.sh                          # backup ke backups/
#   BACKUP_DIR=/data/backups ./backup.sh # pindah lokasi output
#   BACKUP_KEEP=5 ./backup.sh            # simpan 5 backup terbaru (default)
#
set -euo pipefail

cd "$(dirname "$0")"

BACKUP_DIR="${BACKUP_DIR:-backups}"
KEEP="${BACKUP_KEEP:-5}"

# compose memakai ${DB_PASSWORD} saat interpolasi — wajib lewat --env-file.
ENV_FILE=".env.docker"
[ -f "$ENV_FILE" ] || ENV_FILE=".env"
COMPOSE=(docker compose --env-file "$ENV_FILE")

if ! "${COMPOSE[@]}" ps db --status running >/dev/null 2>&1 \
    || [ -z "$("${COMPOSE[@]}" ps -q db 2>/dev/null)" ]; then
    echo "✗ Service 'db' tidak berjalan. Jalankan ./start.sh dulu." >&2
    exit 1
fi

mkdir -p "$BACKUP_DIR"

stamp="$(date +%Y%m%d-%H%M%S)"
out="${BACKUP_DIR}/beznlink-${stamp}.dump"

# pg_dump dijalankan di dalam container db. Kredensial dibaca langsung dari
# env file (deterministik) — tidak bergantung pada POSTGRES_DB yang baru
# dipakai saat inisialisasi volume pertama kali.
db_user="$(awk -F= '/^DB_USERNAME=/{print $2; exit}' "$ENV_FILE")"
db_name="$(awk -F= '/^DB_DATABASE=/{print $2; exit}' "$ENV_FILE")"
db_pw="$(awk -F= '/^DB_PASSWORD=/{print $2; exit}' "$ENV_FILE")"

"${COMPOSE[@]}" exec -T db sh -c \
    "PGPASSWORD=\"$db_pw\" pg_dump --format=custom --no-owner --no-privileges \
        -U \"$db_user\" -d \"$db_name\"" > "$out"

if [ ! -s "$out" ]; then
    echo "✗ Backup gagal / kosong: $out" >&2
    rm -f "$out"
    exit 1
fi

gzip -f "$out"
echo "✓ Backup selesai: ${out}.gz ($(du -h "${out}.gz" | cut -f1))"

# Prune: keep only the newest KEEP files (scheduled dumps AND the
# pre-restore safety dumps), deleting the rest in full — so backups/ always
# holds only the newest 5 files by default.
ls -1t "${BACKUP_DIR}"/*.dump.gz 2>/dev/null | tail -n +$((KEEP + 1)) | xargs -r rm -f || true
echo "✓ Menyimpan ${KEEP} backup terbaru di ${BACKUP_DIR}/"
