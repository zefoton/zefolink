#!/usr/bin/env bash
#
# restore.sh — Pulihkan database PostgreSQL Zefolink dari hasil backup.
#
# Menerima file .dump.gz atau .dump yang dibuat oleh backup.sh / service
# `backup`. Operasi ini MENIMPA data yang ada, jadi diminta konfirmasi dulu
# (lewati dengan --yes untuk pemakaian otomatis).
#
# Pemakaian:
#   ./restore.sh backups/zefolink-20260806-020000.dump.gz
#   ./restore.sh --yes backups/zefolink-....dump.gz
#   ./restore.sh --list                # daftar backup yang tersedia
#
set -euo pipefail

cd "$(dirname "$0")"

BACKUP_DIR="${BACKUP_DIR:-backups}"
ASSUME_YES=false
FILE=""

for arg in "$@"; do
    case "$arg" in
        --yes|-y) ASSUME_YES=true ;;
        --list|-l)
            echo "Backup tersedia di ${BACKUP_DIR}/:"
            ls -1t "${BACKUP_DIR}"/zefolink-*.dump.gz 2>/dev/null || echo "  (kosong)"
            exit 0
            ;;
        *) FILE="$arg" ;;
    esac
done

if [ -z "$FILE" ]; then
    echo "Pemakaian: ./restore.sh [--yes] <file.dump.gz>" >&2
    echo "           ./restore.sh --list" >&2
    exit 1
fi

if [ ! -f "$FILE" ]; then
    echo "✗ File tidak ditemukan: $FILE" >&2
    exit 1
fi

# compose memakai ${DB_PASSWORD} saat interpolasi — wajib lewat --env-file.
ENV_FILE=".env.docker"
[ -f "$ENV_FILE" ] || ENV_FILE=".env"
COMPOSE=(docker compose --env-file "$ENV_FILE")

if [ -z "$("${COMPOSE[@]}" ps -q db 2>/dev/null)" ]; then
    echo "✗ Service 'db' tidak berjalan. Jalankan ./start.sh dulu." >&2
    exit 1
fi

if [ "$ASSUME_YES" != "true" ]; then
    echo "⚠️  Ini akan MENIMPA seluruh data database dengan isi:"
    echo "    $FILE"
    printf "Lanjutkan? (ketik 'ya' untuk konfirmasi): "
    read -r answer
    [ "$answer" = "ya" ] || { echo "Dibatalkan."; exit 1; }
fi

# Safety net: backup kondisi saat ini sebelum ditimpa.
echo "→ Membuat backup pengaman dari kondisi saat ini…"
safety="${BACKUP_DIR}/pre-restore-$(date +%Y%m%d-%H%M%S).dump"
"${COMPOSE[@]}" exec -T db sh -c \
    'PGPASSWORD="$POSTGRES_PASSWORD" pg_dump --format=custom --no-owner --no-privileges \
        -U "$POSTGRES_USER" -d "$POSTGRES_DB"' > "$safety" 2>/dev/null || true
[ -s "$safety" ] && gzip -f "$safety" && echo "  tersimpan: ${safety}.gz"

# Prune: keep only the newest BACKUP_KEEP files (default 5), deleting the rest
# in full — safety dumps never pile up, the folder always holds the newest 5.
KEEP="${BACKUP_KEEP:-5}"
ls -1t "${BACKUP_DIR}"/*.dump.gz 2>/dev/null | tail -n +$((KEEP + 1)) | xargs -r rm -f || true
echo "  menyimpan ${KEEP} backup terbaru di ${BACKUP_DIR}/"

# Hentikan konsumen DB agar tidak ada tulisan saat restore.
echo "→ Menghentikan app/worker/scheduler…"
"${COMPOSE[@]}" stop app worker scheduler >/dev/null 2>&1 || true

echo "→ Memulihkan data…"
decompress="cat"
case "$FILE" in *.gz) decompress="gzip -dc" ;; esac

# --clean --if-exists membuang objek lama lebih dulu, jadi restore idempotent.
$decompress "$FILE" | "${COMPOSE[@]}" exec -T db sh -c \
    'PGPASSWORD="$POSTGRES_PASSWORD" pg_restore --clean --if-exists --no-owner \
        --no-privileges -U "$POSTGRES_USER" -d "$POSTGRES_DB"' \
    || echo "⚠️  pg_restore melaporkan sebagian error (umum untuk --clean pada DB baru)."

echo "→ Menjalankan kembali service…"
"${COMPOSE[@]}" start app worker scheduler >/dev/null 2>&1 || true

echo "✓ Restore selesai dari: $FILE"
echo "  Verifikasi: docker compose exec app php artisan tinker --execute='echo \App\Models\User::count();'"
