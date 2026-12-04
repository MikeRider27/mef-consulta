#!/usr/bin/env bash
set -e
cd /var/www/html

# 1. Archivo .env
[ -f .env ] || { echo ">> Creando .env desde .env.example"; cp .env.example .env; }

# 2. Dependencias PHP
if [ ! -f vendor/autoload.php ]; then
    echo ">> Instalando dependencias (composer install)"
    composer install --no-interaction --prefer-dist --no-progress
fi

# 3. Carpetas de escritura
mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# 4. APP_KEY
if ! grep -q '^APP_KEY=.\+' .env; then
    echo ">> Generando APP_KEY"
    php artisan key:generate --force
fi

# 5. Esperar a la base de datos
echo ">> Esperando a ${DB_HOST}:${DB_PORT}"
until nc -z "${DB_HOST}" "${DB_PORT}"; do sleep 1; done

# 6. Migraciones
php artisan config:clear >/dev/null
php artisan migrate --force

echo ">> Listo: http://localhost:${FORWARD_APP_PORT:-8089}"
exec php artisan serve --host=0.0.0.0 --port=8000
