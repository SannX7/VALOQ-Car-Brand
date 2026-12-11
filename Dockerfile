# VALOQ — Laravel 13 (PHP 8.3). Cocok untuk Render / Railway / Fly.io / VPS (docker).
FROM php:8.3-cli-alpine

RUN apk add --no-cache git unzip sqlite

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app
COPY composer.json composer.lock* ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction

COPY . .
RUN composer dump-autoload --optimize --no-dev \
 && php artisan package:discover --ansi \
 && chmod +x docker/start.sh \
 && chmod -R 775 storage bootstrap/cache database

ENV APP_ENV=production APP_DEBUG=false PORT=8080
EXPOSE 8080
CMD ["sh", "docker/start.sh"]
