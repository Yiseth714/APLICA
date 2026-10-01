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

# Configuracion de PHP: limites de carga de archivos. Sin esto, la imagen
# php:8.2-apache usa upload_max_filesize=2M y los PDF mas grandes fallan.
COPY docker/php.ini /usr/local/etc/php/conf.d/zz-app.ini

# Defaults de entorno: visibles en logs y conexion PostgreSQL por defecto.
# Los secretos (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_KEY)
# se establecen en el dashboard de Render y tienen prioridad sobre estos.
ENV LOG_CHANNEL=stderr \
    DB_CONNECTION=pgsql \
    DB_PORT=6543 \
    DB_SSLMODE=require

# Capa de dependencias separada para aprovechar cache de Docker
COPY composer.json composer.lock ./
RUN composer install --no-dev --optimize-autoloader --no-interaction --no-scripts

# Codigo completo de la aplicacion
COPY . .

RUN php artisan package:discover

# El enlace public/storage y los permisos de storage/app/public se resuelven
# en tiempo de ejecucion (docker/entrypoint-apache.sh) porque el disco
# persistente de Render se monta despues del build.
COPY docker/entrypoint-apache.sh /usr/local/bin/entrypoint-apache.sh
RUN chmod +x /usr/local/bin/entrypoint-apache.sh \
    && mkdir -p storage/app/public/uploads/documentos \
    && chown -R www-data:www-data storage bootstrap/cache

EXPOSE 80

ENTRYPOINT ["/usr/local/bin/entrypoint-apache.sh"]
