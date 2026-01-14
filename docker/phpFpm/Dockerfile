FROM php:8.5-fpm

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev libpng-dev libonig-dev libxml2-dev \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        sockets \
        zip

WORKDIR /var/www
COPY . .

COPY docker/phpFpm/www.conf /usr/local/etc/php-fpm.d/www.conf

CMD ["php-fpm"]
