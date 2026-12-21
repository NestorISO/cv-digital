# Imagen base: PHP 8.3 con el servidor web Apache ya incluido.
FROM php:8.3-apache

# 1. Instalar programas del sistema y extensiones de PHP que necesita Laravel.
#    pdo_mysql = permite a PHP conectarse a MySQL.
RUN apt-get update \
    && apt-get install -y git unzip libzip-dev \
    && docker-php-ext-install pdo_mysql zip \
    && rm -rf /var/lib/apt/lists/*

# 2. Activar mod_rewrite de Apache (Laravel lo usa para sus rutas /api/...).
RUN a2enmod rewrite

# 3. Configuración de Apache: la carpeta pública del sitio es /var/www/html/public
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf

# 4. Copiar Composer (gestor de paquetes de PHP) desde su imagen oficial.
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# 5. Copiar el código del proyecto dentro del contenedor.
WORKDIR /var/www/html
COPY . .

# 6. Instalar las dependencias de PHP (Laravel, JWT, etc.) -> crea la carpeta vendor/
RUN composer install --no-dev --optimize-autoloader --no-interaction

# 7. Dar permisos a Apache para escribir logs y caché.
RUN chown -R www-data:www-data storage bootstrap/cache

# 8. Script que se ejecuta cada vez que arranca el contenedor.
COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN sed -i 's/\r$//' /usr/local/bin/entrypoint.sh && chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
