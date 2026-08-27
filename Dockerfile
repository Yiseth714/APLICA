FROM php:8.2-fpm-alpine

# Entorno no interactivo para composer/apk
ENV COMPOSER_ALLOW_SUPERUSER=1

# Dependencias del sistema, incluyendo libpq para PostgreSQL
RUN apk add --no-cache \
    nginx \
    supervisor \
    gettext \
    curl \
    git \
    zip \
    unzip \
    libpq-dev \
    libzip-dev \
    libpng-dev \
    libjpeg-turbo-dev \
    freetype-dev \
    icu-dev \
    oniguruma-dev \
    bash

# Extensiones PHP necesarias (pgsql + phpspreadsheet)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_pgsql \
        pgsql \
        pdo \
        mbstring \
        zip \
        gd \
        intl \
        exif \
        opcache \
        bcmath

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Configuracion de PHP para subida de archivos y memoria
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini
COPY docker/php-fpm.conf /usr/local/etc/php-fpm.d/zz-app.conf

# Aplicacion
WORKDIR /var/www/html
COPY . .

# Instalar dependencias y optimizar Laravel (sin dev en produccion)
RUN composer install --no-dev --no-interaction --no-progress --prefer-dist --optimize-autoloader

# Permitir que PHP lea/escriba en storage y bootstrap/cache
RUN mkdir -p storage/framework/{sessions,views,cache} bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache \
    && chown -R www-data:www-data storage bootstrap/cache

# Configuracion de Nginx (template; el puerto se resuelve en runtime)
COPY docker/nginx.conf /usr/local/etc/nginx-template.conf

# Script de arranque
COPY docker/start.sh /usr/local/bin/start.sh
RUN chmod +x /usr/local/bin/start.sh

EXPOSE 8080

CMD ["/usr/local/bin/start.sh"]
