#!/usr/bin/env bash
# Membuat proyek Laravel segar lalu menimpa dengan kode Trashpoint.
# Prasyarat: PHP 8.2+, Composer, MySQL.   Jalankan: bash scripts/install.sh [folder-tujuan]
set -euo pipefail

SRC="$(cd "$(dirname "$0")/.." && pwd)"
TARGET="${1:-$SRC/../trashpoint-app}"

composer create-project laravel/laravel "$TARGET"

for d in app database public resources routes tests scripts; do
  cp -R "$SRC/$d" "$TARGET/"
done
cp "$SRC/.env.example" "$TARGET/.env.example"
cp "$SRC/README.md" "$TARGET/README.md"

cd "$TARGET"
cp .env.example .env
php artisan key:generate

echo ">> Buat database 'trashpoint' di MySQL, cek DB_* di .env, lalu:"
echo "   php artisan migrate:fresh --seed && php artisan serve"
echo "   Login admin: admin@trashpoint.test / password"
