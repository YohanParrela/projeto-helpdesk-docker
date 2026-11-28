FROM php:8.2-apache

RUN docker-php-ext-install pdo_mysql

COPY index.php style.css /var/www/html/
