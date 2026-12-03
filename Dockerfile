FROM node:22-alpine AS frontend

WORKDIR /app

COPY . .

RUN npm install
RUN npm run build

FROM dunglas/frankenphp:1-php8.3

RUN install-php-extensions \
    pdo_pgsql \
    mbstring \
    bcmath \
    gd \
    intl \
    zip \
    opcache

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /app

COPY . .

COPY --from=frontend /app/public/build ./public/build

RUN composer install --no-dev --optimize-autoloader --no-interaction

RUN chmod -R 775 storage bootstrap/cache

EXPOSE 10000

CMD ["sh", "-c", "php artisan config:clear && php artisan migrate --force && frankenphp php-server --listen 0.0.0.0:${PORT:-10000} --root public"]
