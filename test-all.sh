#!/usr/bin/env bash
#
# test-all.sh — Skrip pengujian otomatis menyeluruh untuk mysrc.me
#
# Menjalankan pengujian end-to-end langsung di dalam container produksi:
# 1. Database & Konektivitas
# 2. Halaman Publik (Guest)
# 3. Pemendek Tautan Anonim & Pelacak Klik (Clicks Tracking)
# 4. Sistem Autentikasi & OTP Email
# 5. Modul Biolink & Item Link
# 6. Halaman Dashboard User & Pemisahan Akses (Guard)
# 7. Modul Panel Admin (User, Link, Catatan Rilis, Laporan, Iklan, Analitik, Log, Pengaturan, Backup, Dokumen)
# 8. Mail Server & Fitur Uji Kirim Email
# 9. Pembersihan Otomatis Data Uji Coba
#
set -euo pipefail

cd "$(dirname "$0")"

CONTAINER="zefolink-app-1"

if ! docker ps --format '{{.Names}}' | grep -q "^${CONTAINER}$"; then
    echo "❌ Container ${CONTAINER} tidak sedang berjalan!"
    echo "   Jalankan ./start.sh terlebih dahulu."
    exit 1
fi

echo "→ Menyalin skrip dan konfigurasi terbaru ke container ${CONTAINER}..."
docker cp test-system.php "${CONTAINER}:/var/www/html/test-system.php"
docker cp config/sentry.php "${CONTAINER}:/var/www/html/config/sentry.php" 2>/dev/null || true
docker cp config/logging.php "${CONTAINER}:/var/www/html/config/logging.php" 2>/dev/null || true
docker cp app/Providers/AppServiceProvider.php "${CONTAINER}:/var/www/html/app/Providers/AppServiceProvider.php" 2>/dev/null || true
docker exec "${CONTAINER}" php artisan optimize:clear >/dev/null 2>&1 || true

KEY=$(docker exec "${CONTAINER}" cat /var/www/html/storage/.app_key 2>/dev/null || true)

echo "→ Menjalankan pengujian modul & fitur..."
docker exec -e APP_KEY="${KEY}" -t "${CONTAINER}" php test-system.php
