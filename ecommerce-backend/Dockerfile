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

RUN mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && touch database/database.sqlite \
    && chmod -R 775 storage bootstrap/cache

CMD sh -c 'export APP_ENV="${APP_ENV:-production}" && export APP_DEBUG="${APP_DEBUG:-false}" && export LOG_CHANNEL="${LOG_CHANNEL:-stderr}" && if [ -z "$APP_KEY" ]; then export APP_KEY="$(php artisan key:generate --show)"; fi && php artisan config:clear && php artisan route:clear && php artisan migrate --force && php artisan db:seed --class=ProductSeeder --force && php artisan serve --host=0.0.0.0 --port="${PORT:-8000}"'