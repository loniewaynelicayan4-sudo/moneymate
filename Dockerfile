# syntax=docker/dockerfile:1

# ---------- Stage 1: PHP dependencies (Composer) ----------
FROM php:8.4-cli-bookworm AS vendor

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Extensions Composer's platform check requires (Laravel: mbstring, xml, etc.)
RUN apt-get update && apt-get install -y --no-install-recommends \
        libonig-dev libxml2-dev libzip-dev libicu-dev unzip git \
    && docker-php-ext-install mbstring xml zip intl bcmath \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

WORKDIR /app
COPY composer.json composer.lock ./

RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

# ---------- Stage 2: Frontend assets (Vite) ----------
FROM node:22-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json ./

RUN npm ci --ignore-scripts

COPY . .
RUN npm run build

# ---------- Stage 3: Runtime (Apache + PHP-FPM style, php:8.4-apache) ----------
FROM php:8.4-apache-bookworm

# System libraries + PHP extensions Laravel needs
RUN apt-get update && apt-get install -y --no-install-recommends \
        git \
        unzip \
        ca-certificates \
        libpq-dev \
        libonig-dev \
        libxml2-dev \
        libzip-dev \
        libicu-dev \
    && docker-php-ext-install pdo_mysql pdo_pgsql pgsql mbstring bcmath xml zip intl opcache \
    && a2enmod rewrite headers \
    && apt-get clean && rm -rf /var/lib/apt/lists/*

# Apache should serve Laravel's public/ directory
ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/sites-available/*.conf
RUN sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Allow .htaccess (public/.htaccess ships with Laravel)
RUN printf '<Directory /var/www/html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' \
        > /etc/apache2/conf-available/laravel.conf \
    && a2enconf laravel

WORKDIR /var/www/html

# App code + production vendor + built assets
COPY . .
COPY --from=vendor /app/vendor ./vendor
COPY --from=assets /app/public/build ./public/build

# Generate the optimized autoloader now that the full tree is in place
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
RUN composer dump-autoload --optimize --no-interaction \
    && rm /usr/bin/composer

# Render injects $PORT (default 10000); Apache must listen on it at runtime.
# entrypoint.sh rewrites the port and runs migrations before starting Apache.
COPY docker/entrypoint.sh /entrypoint.sh
RUN chmod +x /entrypoint.sh \
    && mkdir -p storage/framework/cache/data storage/framework/sessions \
             storage/framework/views storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

EXPOSE 10000

ENTRYPOINT ["/entrypoint.sh"]
CMD ["apache2-foreground"]
