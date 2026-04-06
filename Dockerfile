FROM php:8.2-apache

RUN apt-get update && apt-get install -y \
    libonig-dev \
    && docker-php-ext-install mysqli mbstring \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

WORKDIR /var/www/html