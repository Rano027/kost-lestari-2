#!/bin/sh
set -e

PORT="${PORT:-8080}"

# Configure Apache to listen on Railway's assigned PORT
sed -ri "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Ensure runtime directories exist and are writable by Apache
mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache public/images
chown -R www-data:www-data storage bootstrap/cache public/images

# Clear & rebuild Laravel caches with runtime environment variables
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage symlink if not present
if [ ! -L public/storage ]; then
    php artisan storage:link || true
fi

# Wait briefly for MySQL private network to become reachable, then migrate
echo "Running database migrations..."
attempt=1
max_attempts=15
until php artisan migrate --force; do
    if [ "$attempt" -ge "$max_attempts" ]; then
        echo "Migrations failed after ${max_attempts} attempts. Exiting."
        exit 1
    fi
    echo "Database not ready yet (attempt ${attempt}/${max_attempts}). Retrying in 2s..."
    attempt=$((attempt + 1))
    sleep 2
done

# Seed initial 21 rooms only if the rooms table is currently empty
ROOM_COUNT=$(php -r 'require "vendor/autoload.php"; $app = require "bootstrap/app.php"; $app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap(); try { echo App\Models\Room::count(); } catch (Throwable $e) { echo "-1"; }' 2>/dev/null || echo "-1")
if [ "$ROOM_COUNT" = "0" ]; then
    echo "Rooms table is empty — running initial RoomSeeder..."
    php artisan db:seed --class=RoomSeeder --force
fi

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
