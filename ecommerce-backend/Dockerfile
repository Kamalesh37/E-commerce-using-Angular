FROM php:8.2-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN composer install --no-dev --optimize-autoloader

RUN mkdir -p storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

RUN chmod -R 775 storage bootstrap/cache

CMD sh -c '\
php artisan optimize:clear && \
rm -f bootstrap/cache/config.php && \
php artisan migrate --force && \
php artisan db:seed --class=ProductSeeder --force && \
php artisan serve --host=0.0.0.0 --port=${PORT:-8000}'