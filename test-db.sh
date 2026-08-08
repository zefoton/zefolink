#!/usr/bin/env bash
#
# Ephemeral PostgreSQL 17 for the test suite (see phpunit.xml).
# Production and tests share the same engine — SQLite is not supported.
#
#   ./test-db.sh up     start (and wait for) the test database
#   ./test-db.sh down   remove it
#
set -euo pipefail

CONTAINER=beznlink-test-pg
PORT=55432

case "${1:-up}" in
    up)
        if [ -n "$(docker ps -q -f name="^${CONTAINER}$")" ]; then
            echo "Test database sudah jalan di port ${PORT}."
            exit 0
        fi

        docker rm -f "$CONTAINER" >/dev/null 2>&1 || true

        docker run -d --name "$CONTAINER" \
            -p "${PORT}:5432" \
            -e POSTGRES_USER=beznlink \
            -e POSTGRES_PASSWORD=testpass \
            -e POSTGRES_DB=beznlink_test \
            -e POSTGRES_INITDB_ARGS='--encoding=UTF8 --locale=C' \
            postgres:17-alpine >/dev/null

        printf 'Menunggu database siap'
        for _ in $(seq 1 60); do
            if docker exec "$CONTAINER" pg_isready -U beznlink -d beznlink_test >/dev/null 2>&1; then
                echo " — siap di port ${PORT}."
                exit 0
            fi
            printf '.'
            sleep 1
        done

        echo
        echo "Database tidak siap dalam 60 detik. Cek: docker logs ${CONTAINER}" >&2
        exit 1
        ;;
    down)
        docker rm -f "$CONTAINER" >/dev/null 2>&1 || true
        echo "Test database dihapus."
        ;;
    *)
        echo "Usage: $0 {up|down}" >&2
        exit 1
        ;;
esac
