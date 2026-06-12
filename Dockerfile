FROM php:8.4-cli
RUN apt-get update && apt-get install -y libicu-dev libzip-dev unzip git sqlite3 \
    libpng-dev libjpeg-dev libfreetype6-dev libwebp-dev \
    && docker-php-ext-configure intl \
    && docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
    && docker-php-ext-install intl zip pdo pdo_mysql gd exif
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

