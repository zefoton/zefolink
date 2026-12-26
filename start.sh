#!/usr/bin/env bash
#
# start.sh — Bootstrap lengkap + jalankan Zefolink (Docker + PostgreSQL).
#
# Di server baru cukup jalankan `./start.sh` — tidak perlu PHP, Composer, Node,
# atau npm di host. Semuanya dikerjakan di dalam Docker build:
#
#   - instalasi Docker (docker.io + compose plugin) via apt (butuh sudo sekali)
#   - .env.docker dari .env.docker.example, termasuk DB_PASSWORD acak
#   - `composer install --no-dev` + `npm ci` + `npm run build` (stage Dockerfile)
#   - build image + up semua service (db / app / nginx / worker / scheduler / backup)
#   - APP_KEY, migrasi, SettingSeeder, AdminSeeder, storage:link, cache produksi
#     (dijalankan entrypoint container app)
#   - health check ke /up sebelum melaporkan sukses
#
# Database mulai KOSONG: tanpa user selain admin dari .env, tanpa link, dan
# tanpa domain. Domain ditambahkan dari /admin/domains.
#
# Data PostgreSQL tersimpan di volume `zefolink_pgdata` — aman dari ./stop.sh.
# Backup harian otomatis oleh service `backup` (lihat docker/php/backup-loop.sh).
#
# Penggunaan:
#   ./start.sh [PORT] [--build] [--fresh]
#
#   PORT       port host untuk nginx (default 9090; override via env PORT).
#   --build    paksa rebuild image (bila tidak ada perubahan kode tidak perlu).
#   --fresh    reset total: stop + HAPUS volume (termasuk DATABASE) lalu up dari nol.
#
set -euo pipefail

cd "$(dirname "$0")"

ENV_FILE=".env.docker"
BUILD=false
FRESH=false
PORT_ARG=""
for arg in "$@"; do
    case "$arg" in
        --build) BUILD=true ;;
        --fresh) FRESH=true ;;
        *[0-9]*) PORT_ARG="$arg" ;;
    esac
done

GREEN=$'\033[32m'; YELLOW=$'\033[33m'; RED=$'\033[31m'; NC=$'\033[0m'
say() { echo "${GREEN}→${NC} $*"; }
warn() { echo "${YELLOW}⚠${NC} $*"; }
err() { echo "${RED}✗${NC} $*"; }

# ---------------------------------------------------------------------------
# 1. Docker
# ---------------------------------------------------------------------------

if ! command -v docker >/dev/null 2>&1; then
    warn "Docker tidak ditemukan. Memasang docker.io + compose plugin (butuh sudo sekali)…"
    sudo DEBIAN_FRONTEND=noninteractive apt-get update -qq
    sudo DEBIAN_FRONTEND=noninteractive apt-get install -y docker.io docker-compose-plugin
    sudo systemctl enable --now docker 2>/dev/null || true
fi

if ! docker info >/dev/null 2>&1; then
    err "Daemon Docker tidak berjalan."
    warn "Jalankan salah satu:"
    warn "    sudo systemctl start docker"
    warn "    sudo service docker start"
    exit 1
fi

# ---------------------------------------------------------------------------
# 2. File env (+ DB_PASSWORD wajib)
# ---------------------------------------------------------------------------

if [ ! -f "$ENV_FILE" ]; then
    say "Membuat ${ENV_FILE} dari ${ENV_FILE}.example"
    cp "${ENV_FILE}.example" "$ENV_FILE"
    chmod 600 "$ENV_FILE"
fi

# Postgres menolak start tanpa password, jadi buatkan yang acak bila kosong.
if grep -qE '^DB_PASSWORD=$' "$ENV_FILE"; then
    generated="$(head -c 32 /dev/urandom | base64 | tr -d '/+=' | head -c 32)"
    # BSD/GNU sed aman: tulis ulang lewat file sementara.
    tmp="$(mktemp)"
    sed "s|^DB_PASSWORD=$|DB_PASSWORD=${generated}|" "$ENV_FILE" > "$tmp"
    mv "$tmp" "$ENV_FILE"
    chmod 600 "$ENV_FILE"
    say "DB_PASSWORD acak dibuat dan disimpan di ${ENV_FILE}"
fi

# Port: argumen > PORT di env shell > nilai di .env.docker > 9090.
if [ -n "$PORT_ARG" ]; then
    PORT="$PORT_ARG"
else
    PORT="${PORT:-$(grep -E '^PORT=' "$ENV_FILE" 2>/dev/null | cut -d= -f2)}"
    PORT="${PORT:-9090}"
fi
export PORT

# compose hanya membaca ${VAR} dari --env-file / shell, bukan dari `env_file:`
# di dalam service. DB_PASSWORD dipakai di blok db, jadi wajib lewat sini.
COMPOSE=(docker compose --env-file "$ENV_FILE")

# ---------------------------------------------------------------------------
# 3. Up
# ---------------------------------------------------------------------------

if [ "$FRESH" = "true" ]; then
    warn "Mode --fresh akan MENGHAPUS volume termasuk DATABASE PostgreSQL."
    if [ -n "$(docker volume ls -q -f name=zefolink_pgdata 2>/dev/null)" ]; then
        printf "  Ketik 'ya' untuk konfirmasi: "
        read -r confirm
        [ "$confirm" = "ya" ] || { echo "Dibatalkan."; exit 1; }
        say "Membuat backup pengaman sebelum reset…"
        ./backup.sh 2>/dev/null || warn "Backup pengaman gagal (DB mungkin belum ada) — lanjut."
    fi
    "${COMPOSE[@]}" down -v --remove-orphans
fi

if [ "$BUILD" = "true" ] || ! docker image inspect zefolink:latest >/dev/null 2>&1; then
    say "Membangun image zefolink (bisa makan waktu beberapa menit)…"
    "${COMPOSE[@]}" up -d --build --wait
else
    say "Menjalankan service…"
    "${COMPOSE[@]}" up -d --wait
fi

# ---------------------------------------------------------------------------
# 4. Health check — pastikan situs benar-benar melayani request
# ---------------------------------------------------------------------------

say "Memverifikasi aplikasi merespons di port ${PORT}…"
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
else
    err "Aplikasi belum merespons di http://127.0.0.1:${PORT}/up"
    warn "Lihat log: docker compose logs -f app"
fi

# ---------------------------------------------------------------------------
# 5. Ringkasan
# ---------------------------------------------------------------------------

IP=$(hostname -I 2>/dev/null | awk '{print $1}')
echo ""
echo "✅ Zefolink berjalan (Docker + PostgreSQL):"
echo "   Lokal   : http://127.0.0.1:${PORT}"
[ -n "${IP:-}" ] && echo "   Jaringan: http://${IP}:${PORT}"
echo "   Service : $("${COMPOSE[@]}" ps --format '{{.Name}}: {{.Status}}' 2>/dev/null | tr '\n' ' | ')"
echo "   Log     : docker compose logs -f app"
echo "   Backup  : otomatis harian → ./backups/  (manual: ./backup.sh)"
echo "   Restore : ./restore.sh --list"
echo "   Hentikan: ./stop.sh"
echo ""

if grep -qE '^ADMIN_PASSWORD=$' "$ENV_FILE" 2>/dev/null || grep -qE '^ADMIN_EMAIL=$' "$ENV_FILE" 2>/dev/null; then
    warn "ADMIN_EMAIL/ADMIN_PASSWORD masih kosong di ${ENV_FILE}."
    warn "Login & pendaftaran dinonaktifkan (503); halaman depan + link publik tetap jalan."
    warn "Isi keduanya lalu jalankan: ./stop.sh && ./start.sh"
fi
