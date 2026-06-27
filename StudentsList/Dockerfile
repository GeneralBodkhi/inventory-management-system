FROM php:8.5-fpm-alpine

# Устанавливаем системные зависимости для Symfony (ICU для intl)
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    icu-dev

# Устанавливаем только intl и pdo_mysql
RUN docker-php-ext-configure intl \
    && docker-php-ext-install intl pdo_mysql

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

# Конфигурируем Composer для Symfony (отключаем плагины на этапе сборки образа, если нужно)
RUN composer install --no-interaction --no-scripts --prefer-dist

# Права на кэш и логи Symfony
RUN mkdir -p var/cache var/log && chmod -R 777 var/cache var/log

EXPOSE 8001

# Запускаем встроенный сервер, смотрящий на папку public
CMD ["php", "-S", "0.0.0.0:8001", "-t", "public"]
