FROM php:8.4-fpm-alpine

# Install system dependencies
RUN apk add --no-cache \
    git \
    unzip \
    libpq-dev \
    icu-dev \
    oniguruma-dev

# Install PHP extensions
RUN docker-php-ext-install \
    pdo \
    pdo_pgsql \
    intl \
    opcache

# Install Composer
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

WORKDIR /var/www/html

# Copy composer files first for layer caching
COPY composer.json composer.lock symfony.lock ./

# Install dependencies (no scripts, no autoloader yet)
RUN composer install --no-scripts --no-autoloader --prefer-dist --no-interaction

# Copy application files
COPY . .

# Generate autoloader and run scripts
RUN composer dump-autoload --optimize && \
    composer run-script post-install-cmd --no-interaction || true

# Set permissions
RUN chown -R www-data:www-data var/

EXPOSE 9000
CMD ["php-fpm"]
