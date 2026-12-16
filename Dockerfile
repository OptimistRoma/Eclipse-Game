FROM php:8.1-cli-bookworm

RUN apt-get update && apt-get install -y --no-install-recommends \
    git unzip libzip-dev libonig-dev libxml2-dev libcurl4-openssl-dev sqlite3 \
    && docker-php-ext-install pdo_mysql pdo_sqlite mbstring xml curl \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --prefer-dist --no-scripts --no-progress
COPY . .
RUN cp .env.example .env \
    && php artisan key:generate --force \
    && composer dump-autoload --optimize --no-interaction

ENV APP_ENV=production APP_DEBUG=false APP_URL=http://localhost:8000 \
    DB_CONNECTION=sqlite DB_DATABASE=/var/www/html/database/database.sqlite

RUN touch database/database.sqlite \
    && php artisan migrate --seed --force \
    && chmod -R 777 storage bootstrap/cache database/database.sqlite

EXPOSE 8000
CMD ["sh", "-c", "php artisan migrate --force && php artisan serve --host=0.0.0.0 --port=8000"]
