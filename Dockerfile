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

# Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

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
