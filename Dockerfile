FROM php:8.2-apache

# Instala extensões do PHP necessárias para MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# Copia seu código PHP para o container (opcional,
# pois já estamos mapeando a pasta com volumes)
COPY . /var/www/html
