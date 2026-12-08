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
    memcached \
    xdebug \
    exif \
    gmp

# Установка imagick для старого Yii 2
RUN apt-get update && apt-get install -y --no-install-recommends \
        libmagickwand-dev \
    && pecl install imagick \
    && docker-php-ext-enable imagick \
    && rm -rf /var/lib/apt/lists/*

RUN docker-php-ext-enable xdebug

COPY --from=composer/composer:latest-bin /composer /usr/bin/composer


WORKDIR /var/www
