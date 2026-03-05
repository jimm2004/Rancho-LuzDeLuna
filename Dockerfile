# PHP 8.1 con Apache (compatible con Laravel 6)
FROM php:8.1-apache

# Instalamos dependencias necesarias para Laravel
RUN apt-get update && apt-get install -y \
    git \
    unzip \
    zip \
    curl \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_mysql \
        mbstring \
        gd \
        bcmath \
        zip

# Activamos mod_rewrite (Laravel lo necesita)
RUN a2enmod rewrite

# Definimos carpeta de trabajo
WORKDIR /var/www/html

# Copiamos composer desde imagen oficial (más rápido)
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

# Copiamos el proyecto
COPY . .

# Instalamos dependencias de Laravel
RUN composer install --no-dev --optimize-autoloader

# Cambiamos el DocumentRoot de Apache a /public
ENV APACHE_DOCUMENT_ROOT /var/www/html/public

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/sites-available/*.conf

RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' \
    /etc/apache2/apache2.conf \
    /etc/apache2/conf-available/*.conf

# Permitimos .htaccess (necesario para rutas Laravel)
RUN echo "<Directory /var/www/html/public>" >> /etc/apache2/apache2.conf \
    && echo "AllowOverride All" >> /etc/apache2/apache2.conf \
    && echo "Require all granted" >> /etc/apache2/apache2.conf \
    && echo "</Directory>" >> /etc/apache2/apache2.conf

# Permisos correctos para Laravel
RUN chown -R www-data:www-data storage bootstrap/cache \
    && chmod -R 775 storage bootstrap/cache

# Limpiamos caches por si Laravel se rompió en build
RUN php artisan config:clear || true
RUN php artisan cache:clear || true
RUN php artisan route:clear || true
RUN php artisan view:clear || true

# Puerto de Apache
EXPOSE 80

CMD ["apache2-foreground"]
