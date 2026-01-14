FROM php:8.5-cli

RUN apt-get update && apt-get install -y \
    git \
    unzip \
    libzip-dev \
    && docker-php-ext-install \
        pdo \
        pdo_mysql \
        sockets \
        zip

WORKDIR /var/www
COPY . .

CMD ["sh", "run.sh"]
