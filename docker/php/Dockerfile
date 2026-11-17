# Development image: Apache + PHP, close to a typical shared-hosting setup.
# Set PHP_VERSION in .env to match the version selected at the hosting provider.
ARG PHP_VERSION=8.4
FROM php:${PHP_VERSION}-apache

# Helper that installs PHP extensions together with their system libraries.
COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/

# Keep this list to extensions that are also available in production.
RUN install-php-extensions pdo_mysql mysqli intl

# mod_rewrite and mod_headers so .htaccess rules behave as on shared hosting.
RUN a2enmod rewrite headers \
    && echo "ServerName localhost" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername \
    && cp "$PHP_INI_DIR/php.ini-development" "$PHP_INI_DIR/php.ini"

WORKDIR /var/www/html
