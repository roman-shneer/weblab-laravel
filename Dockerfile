#syntax=docker/dockerfile:1


FROM php:8.4-apache
RUN apt-get update
RUN docker-php-ext-install pdo pdo_mysql 
#intl
RUN apt-get install -y \
	libfreetype6-dev \
	libjpeg-dev \
	libpng-dev \
	libwebp-dev \
	libjpeg62-turbo-dev \
	libpng-dev \
	zip \
	npm \
	libicu-dev \
	&& docker-php-ext-install -j$(nproc) gd \
	&& docker-php-ext-configure gd --with-freetype --with-jpeg
#&& docker-php-ext-install libicu-dev intl zip git mariadb-client npm
RUN pecl install xdebug \
	&& docker-php-ext-enable xdebug
RUN pecl install mongodb \
	&& docker-php-ext-enable mongodb
COPY ./docker-files/xdebug.ini /usr/local/etc/php/conf.d/
# Your PHP application may require additional PHP extensions to be installed
# manually. For detailed instructions for installing extensions can be found, see
# https://github.com/docker-library/docs/tree/master/php#how-to-install-more-php-extensions
# The following code blocks provide examples that you can edit and use.
#
# Add core PHP extensions, see
# https://github.com/docker-library/docs/tree/master/php#php-core-extensions
# This example adds the apt packages for the 'gd' extension's dependencies and then
# installs the 'gd' extension. For additional tips on running apt-get:
# https://docs.docker.com/go/dockerfile-aptget-best-practices/

# Use the default production configuration for PHP runtime arguments, see
# https://github.com/docker-library/docs/tree/master/php#configuration
RUN mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini"
RUN a2enmod rewrite
#RUN apt-get update && apt-get install -y zip git mariadb-client npm
COPY --from=composer:latest /usr/bin/composer /usr/local/bin/composer

COPY . /var/www/html
COPY .htaccess /var/www/html/.htaccess
WORKDIR /var/www/html
RUN npm update npm
RUN npm install && npm run build
#RUN npm run dev
RUN chown -R www-data /var/www/html/ && chgrp -R www-data /var/www/html/

USER www-data
RUN composer install
USER root
RUN php artisan storage:link && php artisan route:clear
USER www-data
EXPOSE 80