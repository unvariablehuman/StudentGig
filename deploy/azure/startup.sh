#!/bin/bash
# Startup command Azure App Service (Linux, PHP 8.3):
#   bash /home/site/wwwroot/deploy/azure/startup.sh
# Dijalankan setiap container start, termasuk setelah setiap deploy dan setelah App Settings diubah.
# Seeder TIDAK dijalankan di sini (hanya sekali secara manual, lihat docs/deploy-azure.md).

APP_DIR=/home/site/wwwroot
cd "$APP_DIR" || exit 1

# 1. nginx: document root ke /public
cp "$APP_DIR/deploy/azure/nginx.conf" /etc/nginx/sites-available/default
service nginx reload || service nginx restart

# 2. Folder upload persisten di /home (di luar wwwroot, tidak tersentuh deploy)
if [ -n "$PUBLIC_STORAGE_PATH" ]; then
    mkdir -p "$PUBLIC_STORAGE_PATH/foto-profil" "$PUBLIC_STORAGE_PATH/logo-perusahaan"
fi
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# 3. Laravel. Cache dibuat di sini (bukan di GitHub Actions) karena nilai App Settings
#    baru tersedia sebagai environment variable di dalam container.
php artisan config:clear
php artisan migrate --force || echo "[startup] migrate gagal, cek koneksi database dan App Settings DB_*"
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "[startup] selesai"
