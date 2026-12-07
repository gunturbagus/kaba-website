FROM php:8.4-cli-alpine
COPY --from=mlocati/php-extension-installer:latest /usr/bin/install-php-extensions /usr/local/bin/
RUN install-php-extensions intl zip pdo_mysql pdo_pgsql gd bcmath
COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
