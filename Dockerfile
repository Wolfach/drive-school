FROM php:8.2-fpm-alpine

# Установка зависимостей
RUN apk add --no-cache nginx supervisor postgresql-dev icu-dev oniguruma-dev libzip-dev zip unzip git \
    && docker-php-ext-install pdo pdo_pgsql pgsql mbstring bcmath intl zip opcache

# Копируем проект
WORKDIR /var/www/html
COPY . .

# Устанавливаем Composer зависимости
RUN composer install --no-dev --optimize-autoloader --no-interaction \
    && mkdir -p storage/framework/{cache,sessions,views} storage/logs bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Настройка Nginx (можно использовать стандартный конфиг, но для простоты часто берут готовые образы)
# Для простоты можно использовать готовый образ, например richarvey/nginx-php-fpm