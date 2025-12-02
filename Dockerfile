FROM php:8.2-fpm

# Dependencias para Laravel
RUN apt-get update && apt-get install -y \
    zip unzip curl git libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install pdo pdo_mysql zip

# Instalar Composer
COPY --from=composer:2.6 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copiar código (en despliegue)
COPY . /var/www/html

# Crear directorios necesarios
RUN mkdir -p storage/framework/cache storage/logs bootstrap/cache

# Permisos (no crítico en Windows, pero ayuda en Linux)
RUN chown -R www-data:www-data storage bootstrap/cache

EXPOSE 9000
CMD ["php-fpm"]
