
FROM php:8.3-apache

ENV PORT=10000

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    git unzip libpq-dev libzip-dev libonig-dev \
    libpng-dev libjpeg62-turbo-dev libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql pdo_pgsql mbstring exif pcntl bcmath gd zip \
    && a2enmod rewrite headers \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Laravel application directory
WORKDIR /var/www/html

# Copy project files
COPY . .

# Install Laravel dependencies
RUN composer install --no-dev --prefer-dist --no-interaction --optimize-autoloader

# Configure Apache and Laravel permissions
RUN echo "Listen 10000" > /etc/apache2/ports.conf \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Configure Apache
COPY docker/000-default.conf /etc/apache2/sites-available/000-default.conf

EXPOSE 10000

# Start Laravel and Apache directly without an entrypoint script
ENTRYPOINT ["/bin/sh", "-c", "cd /var/www/html && php artisan config:clear && php artisan route:clear && exec apache2-foreground"]
