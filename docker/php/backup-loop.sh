#!/bin/sh
#
# BeznLink automatic backup loop (compose service `backup`).
#
# Sleeps until BACKUP_AT (HH:MM, container clock) every day, runs pg_dump in
# the custom format (-Fc, restorable with pg_restore), gzips it, mirrors it to
# the host bind mount and prunes so that only the newest BACKUP_KEEP files
# survive (default 5) — the oldest are deleted in full every run.
#
# Env: DB_HOST DB_PORT DB_DATABASE DB_USERNAME DB_PASSWORD
#      BACKUP_AT (02:00) BACKUP_KEEP (5) BACKUP_DIR (/backups)
#      BACKUP_MIRROR_DIR (/backups/host) BACKUP_ON_START (false)
#
set -eu

DB_HOST="${DB_HOST:-db}"
DB_PORT="${DB_PORT:-5432}"
DB_NAME="${DB_DATABASE:-beznlink}"
DB_USER="${DB_USERNAME:-beznlink}"
BACKUP_AT="${BACKUP_AT:-02:00}"
KEEP="${BACKUP_KEEP:-5}"
DIR="${BACKUP_DIR:-/backups}"
MIRROR="${BACKUP_MIRROR_DIR:-}"

export PGPASSWORD="${DB_PASSWORD:-}"

log() { echo "[beznlink-backup] $(date '+%Y-%m-%d %H:%M:%S') $*"; }

run_backup() {
    stamp="$(date +%Y%m%d-%H%M%S)"
    out="${DIR}/beznlink-${stamp}.dump"

    mkdir -p "$DIR"

    if ! pg_dump --format=custom --no-owner --no-privileges \
            -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USER" -d "$DB_NAME" -f "$out"; then
        log "GAGAL: pg_dump error — backup dilewati kali ini."
        rm -f "$out"
        return 1
    fi

    gzip -f "$out"
    log "OK: ${out}.gz ($(du -h "${out}.gz" | cut -f1))"

    # Mirror to the host bind mount so backups survive `docker volume rm`.
    if [ -n "$MIRROR" ] && [ -d "$MIRROR" ]; then
        cp -f "${out}.gz" "$MIRROR/" 2>/dev/null \
            && log "OK: dicerminkan ke ${MIRROR}/" \
            || log "PERINGATAN: gagal menyalin ke ${MIRROR} (cek izin tulis)."
    fi

    # Prune: keep only the newest KEEP files (scheduled dumps AND the
    # pre-restore safety dumps from restore.sh) in both locations, deleting the
    # rest in full — the folder always holds the newest KEEP files only.
    for d in "$DIR" "$MIRROR"; do
        [ -n "$d" ] && [ -d "$d" ] || continue
        # shellcheck disable=SC2012
        ls -1t "$d"/*.dump.gz 2>/dev/null | tail -n +$((KEEP + 1)) | while read -r old; do
            rm -f "$old" && log "prune: $(basename "$old")"
        done
    done
}

# Seconds until the next occurrence of BACKUP_AT.
seconds_until() {
    target_h="${BACKUP_AT%%:*}"
    target_m="${BACKUP_AT##*:}"
    now_h="$(date +%-H)"
    now_m="$(date +%-M)"
    now_s="$(date +%-S)"

    target=$(( target_h * 3600 + target_m * 60 ))
    now=$(( now_h * 3600 + now_m * 60 + now_s ))

    diff=$(( target - now ))
    [ "$diff" -le 0 ] && diff=$(( diff + 86400 ))
    echo "$diff"
}

log "mulai — jadwal harian ${BACKUP_AT}, simpan ${KEEP} terakhir di ${DIR}"

# Wait for the database to accept connections before the first scheduled run.
until pg_isready -h "$DB_HOST" -p "$DB_PORT" -U "$DB_USER" -d "$DB_NAME" >/dev/null 2>&1; do
    log "menunggu database…"
    sleep 3
done

if [ "$(printf '%s' "${BACKUP_ON_START:-false}" | tr '[:upper:]' '[:lower:]')" = "true" ]; then
    log "BACKUP_ON_START=true — backup awal"
    run_backup || true
fi

while true; do
    wait_for="$(seconds_until)"
    log "backup berikutnya dalam ${wait_for}s (${BACKUP_AT})"
    sleep "$wait_for"
    run_backup || true
    # Guard against clock drift re-triggering within the same minute.
    sleep 61
done
