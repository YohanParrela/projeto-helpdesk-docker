FROM php:8.2-apache

# Instala os drivers necessários para o PHP conversar com o MySQL
RUN docker-php-ext-install mysqli pdo_mysql

# Copia os arquivos do projeto para a pasta pública do Apache no contêiner
COPY . /var/www/html/

EXPOSE 80
