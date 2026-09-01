<<<<<<< HEAD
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
=======
FROM php:8.2-apache

# Extensiones PHP requeridas: PostgreSQL, zip/gd/bcmath (Excel y PDF)
RUN apt-get update && apt-get install -y \
        libpq-dev \
        libzip-dev \
        libpng-dev \
        libjpeg-dev \
        libfreetype6-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_pgsql zip gd bcmath \
    && a2enmod rewrite \
    && rm -rf /var/lib/apt/lists/*
>>>>>>> Despliegue_render

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

<<<<<<< HEAD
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
=======
# VirtualHost con DocumentRoot en public/, AllowOverride y logs hacia stderr/stdout
RUN { \
      echo '<VirtualHost *:80>'; \
      echo '    DocumentRoot /var/www/html/public'; \
      echo '    <Directory /var/www/html/public>'; \
      echo '        AllowOverride All'; \
      echo '        Require all granted'; \
      echo '    </Directory>'; \
      echo '    ErrorLog /dev/stderr'; \
      echo '    CustomLog /dev/stdout combined'; \
      echo '</VirtualHost>'; \
    } > /etc/apache2/sites-available/000-default.conf

WORKDIR /var/www/html

# Defaults de entorno: visibles en logs y conexion PostgreSQL por defecto.
# Los secretos (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_KEY)
# se establecen en el dashboard de Render y tienen prioridad sobre estos.
ENV LOG_CHANNEL=stderr \
    DB_CONNECTION=pgsql \
    DB_PORT=6543 \
    DB_SSLMODE=require

# Limites PHP adecuados para subir archivos DF-14 (Excel pesados) y ejectar la importacion
RUN echo "upload_max_filesize=50M" > /usr/local/etc/php/conf.d/99-aplica.ini \
    && echo "post_max_size=60M" >> /usr/local/etc/php/conf.d/99-aplica.ini \
    && echo "memory_limit=512M" >> /usr/local/etc/php/conf.d/99-aplica.ini \
    && echo "max_execution_time=300" >> /usr/local/etc/php/conf.d/99-aplica.ini \
    && echo "max_input_time=300" >> /usr/local/etc/php/conf.d/99-aplica.ini

# Capa de dependencias separada para aprovechar cache de Docker
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Codigo completo de la aplicacion
COPY . .

RUN php artisan package:discover \
    && php artisan storage:link || true \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
>>>>>>> Despliegue_render
