#!/usr/bin/env bash
# Membuat paket instalasi SMART SCHOOL:
#   1. database/smart_school.sql        (struktur + data contoh + akun per role)
#   2. database/smart_school_kosong.sql (struktur + akun admin saja)
#   3. dist/smart-school-v<versi>.zip   (siap diunggah ke aaPanel)
#
# Kebutuhan: php (pdo_mysql), mysql/mariadb client + server lokal, zip.
# Pemakaian: DB_USER=root DB_PASS= bash tools/build.sh
set -euo pipefail
cd "$(dirname "$0")/.."
ROOT="$(pwd)"
VERSI="$(php -r 'require "app/bootstrap.php"; echo APP_VERSION;' 2>/dev/null || grep -oP "APP_VERSION', '\K[^']+" app/bootstrap.php)"
DB_HOST="${DB_HOST:-127.0.0.1}"
DB_USER="${DB_USER:-root}"
DB_PASS="${DB_PASS:-}"
TMP="$(mktemp -d)"
trap 'rm -rf "$TMP"' EXIT

mysql_cmd() { mysql -h"$DB_HOST" -u"$DB_USER" ${DB_PASS:+-p"$DB_PASS"} "$@"; }

buat_sql() { # $1 = nama file, $2 = opsi tambahan install.php
    local db="ss_build_$$"
    mysql_cmd -e "DROP DATABASE IF EXISTS $db; CREATE DATABASE $db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    rm -rf "$TMP/app" && mkdir -p "$TMP/app"
    cp -r app database install.php config.sample.php "$TMP/app/"
    mkdir -p "$TMP/app/storage" "$TMP/app/assets"
    (cd "$TMP/app" && php install.php --db-host="$DB_HOST" --db-name="$db" --db-user="$DB_USER" --db-pass="$DB_PASS" \
        --admin-password=admin123 $2 >/dev/null)
    # Kata sandi admin123 diketahui umum: paksa admin menggantinya saat login pertama.
    mysql_cmd "$db" -e "UPDATE users SET wajib_ganti_password = 1 WHERE username = 'admin';"
    {
        echo "-- SMART SCHOOL v$VERSI - database siap impor (phpMyAdmin / aaPanel)"
        echo "-- Login awal: admin / admin123  (segera ganti setelah masuk)"
        echo
        mysqldump -h"$DB_HOST" -u"$DB_USER" ${DB_PASS:+-p"$DB_PASS"} --skip-comments --skip-dump-date \
            --single-transaction --no-tablespaces --skip-add-locks --skip-triggers "$db"
    } | sed -e 's/ DEFINER=[^ ]*//' -e '/enable the sandbox mode/d' > "database/$1"
    mysql_cmd -e "DROP DATABASE $db;"
    echo "  database/$1 ($(du -h "database/$1" | cut -f1))"
}

echo "Membuat file SQL..."
buat_sql smart_school.sql ""
buat_sql smart_school_kosong.sql "--tanpa-demo"

echo "Membuat paket ZIP..."
NAMA="smart-school"
mkdir -p "$TMP/pkg/$NAMA" dist
git ls-files -c -o --exclude-standard \
    | grep -v -E '^(config\.php|storage/installed\.lock|dist/|tools/|\.gitignore)' \
    | tar -cf - -T - | tar -xf - -C "$TMP/pkg/$NAMA"
rm -f "dist/$NAMA-v$VERSI.zip"
(cd "$TMP/pkg/$NAMA" && zip -qr9 "$ROOT/dist/$NAMA-v$VERSI.zip" .)
echo "  dist/$NAMA-v$VERSI.zip ($(du -h "dist/$NAMA-v$VERSI.zip" | cut -f1))"
