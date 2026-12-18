# syntax=docker/dockerfile:1

FROM dunglas/frankenphp:1-php8.4 AS base
WORKDIR /app
RUN install-php-extensions @composer opcache apcu intl zip pdo_pgsql redis
ENV SERVER_NAME=:8000
EXPOSE 8000
COPY Caddyfile /etc/frankenphp/Caddyfile

# Development: code mounted as a volume, workers restart on every change.
FROM base AS dev
ENV APP_ENV=local APP_DEBUG=true FRANKENPHP_WORKER_WATCH=watch
RUN cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

# Production: dependencies without dev tools, optimised autoloader, no root.
FROM base AS prod
ENV APP_ENV=production APP_DEBUG=false
RUN cp "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
COPY composer.json ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY . .
RUN composer dump-autoload --no-dev --classmap-authoritative \
    && useradd --no-create-home orbel \
    && chown -R orbel:orbel /data/caddy /config/caddy /app/storage
USER orbel
