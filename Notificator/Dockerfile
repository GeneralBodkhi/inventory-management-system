FROM php:8.5-fpm-alpine

# Устанавливаем системные зависимости, необходимые для сборки расширений
RUN apk add --no-cache \
    bash \
    git \
    unzip \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev

# Устанавливаем PHP расширения (Yii2 часто требует PDO и GD)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql gd

# Копируем Composer из официального образа
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

WORKDIR /var/www

# Копируем исходники проекта
COPY . .

# Устанавливаем зависимости (если вендоры еще не подтянуты)
RUN composer install --no-interaction --no-plugins --no-scripts --prefer-dist

# Проверяем и создаем права на папки runtime и web/assets, так как Yii2 туда пишет
RUN mkdir -p runtime web/assets && chmod -R 777 runtime web/assets

EXPOSE 8080

# Запускаем встроенный сервер, смотрящий на папку web
CMD ["php", "-S", "0.0.0.0:8080", "-t", "web"]
