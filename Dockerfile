FROM php:8.3-apache AS base

RUN apt-get update \
 && apt-get install -y libicu-dev libzip-dev unzip \
 && docker-php-ext-install intl mysqli pdo_mysql zip \
 && a2enmod rewrite \
 && rm -rf /var/lib/apt/lists/*

# Apache debe servir la carpeta public/
RUN sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/*.conf

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

# Desarrollo: el código se monta como volumen
FROM base AS dev

# Producción: el código va dentro de la imagen
FROM base AS prod
COPY . .
RUN composer install --no-dev --optimize-autoloader --no-interaction \
 && chown -R www-data:www-data writable