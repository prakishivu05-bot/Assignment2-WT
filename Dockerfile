FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.php style.css main.js ./
COPY assets/ ./assets/

RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf \
    && chown -R www-data:www-data /var/www/html

EXPOSE 80
