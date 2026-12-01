FROM php:8.3-apache

COPY apache/portal-security.conf /etc/apache2/conf-available/portal-security.conf

RUN docker-php-ext-install pdo_mysql \
    && a2enconf portal-security

COPY . /var/www/html

RUN chown -R www-data:www-data /var/www/html
