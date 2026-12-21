# Stage 1: Install dependensi PHP via Composer (tanpa dev dependencies)
FROM composer:2 AS builder
WORKDIR /app
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --prefer-dist --optimize-autoloader

# Stage 2: Runtime PHP 8.4 + Apache
FROM php:8.4-apache
WORKDIR /var/www/html

# Arahkan DocumentRoot Apache ke folder public/ Laravel dan aktifkan mod_rewrite + AllowOverride All
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri -e 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf \
    && sed -ri -e 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && a2enmod rewrite

# Salin source code aplikasi dan vendor hasil Stage 1
COPY . .
COPY --from=builder /app/vendor ./vendor

# Siapkan .env produksi (tanpa DB), rebuild cache package tanpa dev, & permission untuk www-data
RUN rm -f bootstrap/cache/*.php \
    && cp -n .env.example .env || true \
    && php artisan package:discover --ansi \
    && php artisan key:generate --force \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 80
