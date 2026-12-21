#!/bin/sh
# Este script se ejecuta cada vez que se inicia el contenedor de la aplicación.
set -e
cd /var/www/html

# 1. Crear el archivo .env a partir del ejemplo (si no existe).
if [ ! -f .env ]; then
    cp .env.example .env
fi

# 2. Generar la clave de Laravel (APP_KEY) si aún no tiene una.
if ! grep -q "^APP_KEY=base64" .env; then
    php artisan key:generate --force
fi

# 3. Generar la clave secreta para firmar los tokens JWT si aún no tiene una.
if ! grep -q "^JWT_SECRET=." .env; then
    php artisan jwt:secret --force
fi

# 4. Ejecutar las migraciones. Si MySQL todavía está arrancando, reintenta cada 3 segundos.
until php artisan migrate --force; do
    echo "Esperando a que la base de datos esté lista..."
    sleep 3
done

# 5. Cargar los 3 usuarios iniciales (el seeder no duplica si ya existen).
php artisan db:seed --force

# 6. Permisos para Apache.
chown -R www-data:www-data storage bootstrap/cache

# 7. Iniciar Apache (el comando CMD del Dockerfile).
exec "$@"
