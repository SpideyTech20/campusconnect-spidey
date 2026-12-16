#!/bin/sh
set -e

cd /var/www/html

php artisan config:clear
php artisan route:clear

exec apache2-foreground