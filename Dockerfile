FROM php:8.5.13-cli
RUN apt-get update && apt-get install -y --no-install-recommends git unzip libzip-dev libonig-dev libxml2-dev libsqlite3-dev libcurl4-openssl-dev \
    && docker-php-ext-install mbstring xml zip pdo_sqlite bcmath curl \
    && rm -rf /var/lib/apt/lists/*
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html
