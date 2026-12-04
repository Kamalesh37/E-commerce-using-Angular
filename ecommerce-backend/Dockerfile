FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libpq-dev \
    && docker-php-ext-install pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite

ENV APACHE_DOCUMENT_ROOT=/app/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

RUN echo 'variables_order = "EGPCS"' > /usr/local/etc/php/conf.d/env.ini

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

RUN rm -f .env bootstrap/cache/*.php \
    && composer install --no-dev --optimize-autoloader \
    && mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

CMD sh -c '\
export APP_ENV="${APP_ENV:-production}" && \
export APP_DEBUG="${APP_DEBUG:-false}" && \
export LOG_CHANNEL="${LOG_CHANNEL:-stderr}" && \
if [ -z "$APP_KEY" ]; then export APP_KEY="$(php artisan key:generate --show)"; fi && \
sed -ri "s/^Listen .*/Listen ${PORT:-8000}/" /etc/apache2/ports.conf && \
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${PORT:-8000}>/" /etc/apache2/sites-available/000-default.conf && \
php artisan config:clear && \
php artisan route:clear && \
php artisan migrate --force && \
php artisan db:seed --class=ProductSeeder --force && \
apache2-foreground'
