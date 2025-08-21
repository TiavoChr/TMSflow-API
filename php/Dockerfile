FROM php:7.4-apache

RUN apt-get update && apt-get install -y \
    git unzip zip libzip-dev \
    && docker-php-ext-install zip pdo pdo_mysql mysqli \
    && a2enmod rewrite

COPY ./src/ /var/www/html/


COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html
