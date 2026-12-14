# Stages:
#   base       PHP 8.3 FPM with the extensions the app needs, plus Composer
#   dev        local development; docker-compose.yml mounts the source code
#   assets     builds the Vue SPA with Vite
#   production self-contained image pushed to ghcr.io by CI

FROM php:8.3-fpm-alpine AS base

RUN apk add --no-cache icu-libs libzip \
    && apk add --no-cache --virtual .build-deps $PHPIZE_DEPS icu-dev libzip-dev linux-headers \
    && docker-php-ext-install bcmath intl opcache pcntl pdo_mysql zip \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apk del .build-deps

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
COPY docker/php/php.ini "$PHP_INI_DIR/conf.d/zz-app.ini"

WORKDIR /var/www/html

FROM base AS dev

FROM node:22-alpine AS assets

WORKDIR /app
COPY package.json package-lock.json ./
RUN npm ci
COPY vite.config.ts tsconfig.json ./
COPY resources ./resources
RUN npm run build

FROM base AS production

ARG APP_RELEASE=dev
ENV APP_RELEASE=${APP_RELEASE}

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
COPY --from=assets /app/public/build ./public/build

RUN echo 'opcache.validate_timestamps = 0' > "$PHP_INI_DIR/conf.d/zz-production.ini" \
    && composer dump-autoload --optimize --no-dev \
    && php artisan package:discover --ansi \
    && chown -R www-data:www-data storage bootstrap/cache

USER www-data
