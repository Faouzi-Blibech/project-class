FROM php:8.3-apache
COPY public/ /var/www/html/
COPY includes/ /var/www/includes/
RUN mkdir -p /var/www/data && chown -R www-data:www-data /var/www/data
