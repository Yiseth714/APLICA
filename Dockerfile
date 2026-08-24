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

# Logs de Laravel hacia stderr para que sean visibles en Render
ENV LOG_CHANNEL=stderr

# Capa de dependencias separada para aprovechar cache de Docker
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Codigo completo de la aplicacion
COPY . .

RUN php artisan package:discover \
    && php artisan storage:link || true \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80
