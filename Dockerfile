# Imagen de la tienda: Apache + PHP 8.3 con la extensión para MySQL
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql

COPY . /var/www/html/

# Apache tiene que poder guardar las imágenes que se suben desde el panel
RUN chown -R www-data:www-data /var/www/html/imagenes
