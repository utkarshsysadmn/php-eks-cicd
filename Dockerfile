FROM php:8.3-apache

WORKDIR /var/www/html

COPY index.php .
COPY health.php .

ENV APP_ENV=Development
ENV APP_VERSION=1.0.0

EXPOSE 80
