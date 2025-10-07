# Laravel 11 + PHP 8.3 + PostgreSQL client + Node 20
FROM php:8.3-fpm

# Install dependencies
RUN apt-get update && apt-get install -y \
    git zip unzip curl libpq-dev nodejs npm \
    && docker-php-ext-install pdo_pgsql

WORKDIR /var/www/html

# Copy composer and install dependencies
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
COPY composer.json composer.lock ./

RUN composer install --no-interaction --prefer-dist --optimize-autoloader

# Copy app code
COPY . .

# Build assets (optional)
RUN npm install && npm run build || true

RUN chown -R www-data:www-data storage bootstrap/cache

CMD ["php-fpm"]
