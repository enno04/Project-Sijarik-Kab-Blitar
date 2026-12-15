#!/usr/bin/env bash
set -e

# Render provides PORT dynamically (defaults to 10000)
export PORT="${PORT:-10000}"

# Configure Apache to listen on $PORT
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/\${PORT}/${PORT}/g" /etc/apache2/sites-available/000-default.conf

# Ensure storage symlink exists
php artisan storage:link --force || true

# Clear file-based caches before running migrations (do not touch database cache yet)
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run database migrations
echo "Running database migrations..."
php artisan migrate --force

# Auto-seed initial data only if users table is empty (or RUN_SEEDER=true)
USER_COUNT=$(php -r '
require "vendor/autoload.php";
$app = require_once "bootstrap/app.php";
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
echo \App\Models\User::count();
' 2>/dev/null || echo "error")

if [ "$USER_COUNT" = "0" ] || [ "${RUN_SEEDER:-false}" = "true" ]; then
    echo "Seeding initial database..."
    php artisan db:seed --force
fi

# Cache configuration, routes, and views for production performance
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ensure writable permissions
chown -R www-data:www-data storage bootstrap/cache

echo "Starting Apache on port ${PORT}..."
exec apache2-foreground
