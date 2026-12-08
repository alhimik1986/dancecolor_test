FROM php:8.2-fpm

RUN apt update && apt -y install unzip

COPY --from=mlocati/php-extension-installer /usr/bin/install-php-extensions /usr/local/bin

RUN install-php-extensions \
    opcache \
    mbstring \
    intl \
    dom \
    ctype \
    curl \
    phar \
    openssl \
    xml \
    xmlwriter \
    simplexml \
    pdo \
    zip \
    pcntl \
    gd \
    xdebug \
    exif \
    gmp

RUN docker-php-ext-enable xdebug

COPY --from=composer/composer:latest-bin /composer /usr/bin/composer


WORKDIR /var/www
