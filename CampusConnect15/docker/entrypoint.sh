
#!/bin/sh
set -e

cd /var/www/html

# Create Laravel storage link
php artisan storage:link || true

# Prepare Laravel production caches
php artisan config:cache
php artisan view:cache

# Start Apache
exec apache2-foreground
