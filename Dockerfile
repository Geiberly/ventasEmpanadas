# Stage 1: Composer dependencies
FROM composer:2.7 AS vendor
WORKDIR /app

ARG APP_ENV=production

# Copiamos composer.* primero por caché, pero NO instalamos aún
COPY composer.json composer.lock ./

# Ahora copiamos todo el código de la app (incluyendo app/helpers.php)
COPY . .

# Recién aquí hacemos composer install, cuando ya existe todo
RUN if [ "$APP_ENV" = "production" ]; then \
    composer install --no-dev --no-interaction --no-progress --optimize-autoloader --prefer-dist; \
    else \
    composer install --no-interaction --no-progress --prefer-dist; \
    fi


# Stage 2: Build frontend assets
FROM node:20-bookworm-slim AS node
WORKDIR /app

COPY package.json package-lock.json ./
RUN npm ci --no-audit --no-fund

COPY . .
RUN npm run build

# Stage 3: Production image
FROM php:8.2-apache

ARG APP_ENV=production
ENV APP_ENV=${APP_ENV} \
    APACHE_DOCUMENT_ROOT=/var/www/html/public

RUN apt-get update && apt-get install -y --no-install-recommends \
    git \
    unzip \
    libpq-dev \
    libzip-dev \
    libicu-dev \
    libjpeg62-turbo-dev \
    libpng-dev \
    libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql intl zip gd \
    && rm -rf /var/lib/apt/lists/*

RUN a2enmod rewrite \
    && sed -ri 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf \
    && sed -ri 's!/var/www/!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

WORKDIR /var/www/html

COPY --from=vendor /app /var/www/html
COPY --from=node /app/public/build /var/www/html/public/build

RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

CMD ["apache2-foreground"]
