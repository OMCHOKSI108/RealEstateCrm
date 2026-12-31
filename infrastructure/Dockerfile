FROM node:22-alpine AS frontend-build
WORKDIR /build/client
COPY client/package.json client/package-lock.json ./
RUN npm ci
COPY client/ ./
COPY shared-constants/ /build/shared-constants/
RUN npm run build

FROM php:8.2-fpm

# Arguments for user mapping
ARG user=www-data
ARG uid=1000

# Use HTTPS and bounded retries for transient repository/network failures.
# Fail on incomplete indexes instead of continuing with misleading missing-package errors.
RUN set -eux; \
    for source in /etc/apt/sources.list /etc/apt/sources.list.d/*.list /etc/apt/sources.list.d/*.sources; do \
        if [ -f "$source" ]; then \
            sed -i 's|http://deb.debian.org|https://deb.debian.org|g' "$source"; \
        fi; \
    done; \
    printf '%s\n' \
        'Acquire::Retries "3";' \
        'Acquire::http::Timeout "30";' \
        'Acquire::https::Timeout "30";' \
        > /etc/apt/apt.conf.d/80network-retries; \
    apt-get update -o APT::Update::Error-Mode=any \
    && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    libicu-dev \
    libpq-dev \
    postgresql-client \
    default-mysql-client \
    zip \
    unzip \
    supervisor \
    libfcgi-bin \
    gosu \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install \
        pdo_pgsql \
        pgsql \
        pdo_mysql \
        mbstring \
        exif \
        pcntl \
        bcmath \
        gd \
        zip \
        intl \
        opcache \
    && pecl install redis \
    && docker-php-ext-enable redis \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Set working directory
WORKDIR /var/www/server

# Copy composer files first for better layer caching
COPY server/composer.json server/composer.lock ./

# Install dependencies (no dev for production)
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

# Copy the rest of the application
COPY server/ /var/www/server/
COPY database/ /var/www/database/
COPY shared-constants/ /var/www/shared-constants/
COPY client/resources/ /var/www/client/resources/
COPY VERSION .env.example /var/www/

COPY --from=frontend-build /build/server/public/build /var/www/server/public/build

RUN mkdir -p storage/logs storage/framework/cache/data storage/framework/sessions storage/framework/views bootstrap/cache plugins

# Generate optimized autoload
RUN composer dump-autoload --optimize

# Match the developer UID without changing ownership of the source checkout.
RUN groupmod -g 1000 www-data && usermod -u 1000 -g 1000 www-data

# Set permissions
RUN chown -R www-data:www-data /var/www \
    && chmod -R 775 /var/www/server/storage \
    && chmod -R 775 /var/www/server/bootstrap/cache \
    && chmod -R 775 /var/www/server/plugins

# Copy PHP config
COPY infrastructure/docker/php/local.ini /usr/local/etc/php/conf.d/local.ini
COPY infrastructure/docker/php/entrypoint.sh /usr/local/bin/rrrgroupcrm-entrypoint
RUN chmod +x /usr/local/bin/rrrgroupcrm-entrypoint

COPY infrastructure/docker/backend/healthcheck.sh /usr/local/bin/backend-healthcheck
RUN chmod +x /usr/local/bin/backend-healthcheck \
    && rm -f /var/www/server/public/storage \
    && ln -s ../storage/app/public /var/www/server/public/storage
HEALTHCHECK --interval=10s --timeout=5s --start-period=30s --retries=10 CMD backend-healthcheck

# Bootstrap dependencies for a fresh source-mounted checkout without requiring host Composer.
RUN cp -a /var/www/server/vendor /opt/insulacrm-vendor

# Expose port 9000 for PHP-FPM
EXPOSE 9000

ENTRYPOINT ["rrrgroupcrm-entrypoint"]
CMD ["php-fpm"]
