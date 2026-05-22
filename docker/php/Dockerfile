FROM php:8.3-fpm

# Системні залежності
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libonig-dev \
    libxml2-dev \
    curl \
    unzip \
    git \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_mysql \
    mbstring \
    zip \
    bcmath \
    xml

# SQLite
RUN apt-get update && apt-get install -y libsqlite3-dev \
    && docker-php-ext-install pdo_sqlite \
    && rm -rf /var/lib/apt/lists/*

# pcov (test coverage)
RUN pecl install pcov && docker-php-ext-enable pcov

# Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Права
RUN usermod -u 1000 www-data

WORKDIR /var/www/html

EXPOSE 9000
