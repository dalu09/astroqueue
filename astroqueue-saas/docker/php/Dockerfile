FROM php:8.3-fpm-alpine

RUN apk add --no-cache \
    git \
    curl \
    libpng-dev \
    oniguruma-dev \
    libxml2-dev \
    postgresql-dev \
    zip \
    unzip \
    nodejs \
    npm \
    shadow

RUN docker-php-ext-install pdo pdo_pgsql mbstring exif pcntl bcmath gd

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Crear usuario con UID 1000 coincidiendo con el host Ubuntu
RUN useradd -u 1000 -m -s /bin/sh appuser \
    && sed -i 's/user = www-data/user = appuser/g' /usr/local/etc/php-fpm.d/www.conf \
    && sed -i 's/group = www-data/group = appuser/g' /usr/local/etc/php-fpm.d/www.conf

WORKDIR /var/www/html

USER appuser