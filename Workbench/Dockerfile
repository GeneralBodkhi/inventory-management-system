FROM php:8.5-fpm-alpine

# Устанавливаем системные зависимости
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    libxml2-dev

# Устанавливаем расширения для Laravel
RUN docker-php-ext-install pdo pdo_mysql bcmath pcntl

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

COPY . .

# Устанавливаем зависимости Laravel
RUN composer install --no-interaction --no-scripts --prefer-dist

# Накатываем права на папки, куда Laravel пишет логи, кэш и сессии
RUN mkdir -p storage bootstrap/cache && chmod -R 777 storage bootstrap/cache

EXPOSE 8000

# Запускаем встроенный сервер, смотрящий на папку public
CMD ["php", "-S", "0.0.0.0:8000", "-t", "public"]
