FROM php:8.2-apache

# System packages: git/unzip for Composer, mysql client for loading seed data
RUN apt-get update \
    && apt-get install -y --no-install-recommends \
        git zip unzip libzip-dev libonig-dev libsodium-dev default-mysql-client curl \
    && rm -rf /var/lib/apt/lists/*

# PHP extensions the API needs
RUN docker-php-ext-install pdo pdo_mysql sodium zip

# Composer (installed once)
COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
# Composer runs as root in the container; allow its plugins (symfony/runtime, symfony/flex)
ENV COMPOSER_ALLOW_SUPERUSER=1

# Apache: serve Symfony's public/ folder and allow its .htaccess rewrites
RUN sed -i 's|/var/www/html|/var/www/html/public|g' /etc/apache2/sites-available/000-default.conf \
    && printf '<Directory /var/www/html/public>\n    Options -Indexes +FollowSymLinks\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-available/symfony.conf \
    && a2enconf symfony \
    && a2enmod rewrite

COPY api/docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

WORKDIR /var/www/html
ENTRYPOINT ["docker-entrypoint.sh"]
