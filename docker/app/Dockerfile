FROM php:8.2.29-fpm-alpine3.21

WORKDIR /var/www/html
COPY . /var/www/html

# Install composer.
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

RUN apk --no-cache add git neovim pcre-dev icu-dev ${PHPIZE_DEPS} linux-headers autoconf \
    && pecl install xdebug \
    && docker-php-ext-enable xdebug \
    && docker-php-ext-install pdo pdo_mysql intl \
    && apk del pcre-dev ${PHPIZE_DEPS}

COPY xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini
COPY xdebug.ini /usr/local/etc/php/conf.d/docker-php-ext-xdebug.ini

EXPOSE 9304 8304

# Add entrypoint for container to run without stopping.
CMD ["php-fpm", "-F"]

