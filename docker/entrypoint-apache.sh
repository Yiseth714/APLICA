#!/usr/bin/env bash
set -e

cd /var/www/html

# Directorios que Laravel necesita poder escribir (cache de vistas, logs, etc.)
mkdir -p storage/framework/{cache/data,sessions,views} storage/logs bootstrap/cache

# El enlace simbolico public/storage habilita asset('storage/...') para fotos de
# perfil. Los documentos se sirven por la ruta autenticada documentos.descargar,
# asi que el enlace no es imprescindible para verlos.
if [ ! -e public/storage ]; then
  echo "Creando enlace de storage publico..."
  php artisan storage:link >/dev/null 2>&1 || true
fi

# El disco persistente de Render se monta en /var/www/html/storage y puede quedar
# con permisos de root. Se cede a www-data para que la app pueda escribir.
echo "Ajustando permisos de storage..."
chown -R www-data:www-data storage bootstrap/cache || true
chmod -R ug+rwX storage bootstrap/cache || true

# Apache corre como www-data y lee DocumentRoot desde public/
echo "Arrancando Apache..."
exec apache2-foreground
