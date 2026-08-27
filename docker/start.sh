#!/usr/bin/env bash
set -e

echo "Resolviendo puerto para Nginx..."
NGINX_PORT="${PORT:-8080}"
export NGINX_PORT
envsubst '${NGINX_PORT}' < /usr/local/etc/nginx-template.conf > /etc/nginx/nginx.conf

echo "Inicializando Laravel..."
cd /var/www/html

if [ -f artisan ]; then
    echo "Creando enlace de storage publico..."
    php artisan storage:link >/dev/null 2>&1 || true

    echo "Caché de config y rutas..."
    php artisan config:cache 2>/dev/null || true
    php artisan route:cache 2>/dev/null || true
fi

echo "Iniciando PHP-FPM..."
php-fpm -D

echo "Iniciando Nginx en el puerto ${NGINX_PORT}..."
nginx -g 'daemon off;'
