FROM php:8.1-fpm-alpine
RUN apk add --no-cache bash git openssh libzip-dev zip unzip oniguruma-dev autoconf build-base icu-dev
RUN docker-php-ext-install pdo_mysql mbstring tokenizer xml ctype json
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
USER root
