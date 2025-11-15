#syntax=docker/dockerfile:1

# Comments are provided throughout this file to help you get started.
# If you need more help, visit the Dockerfile reference guide at
# https://docs.docker.com/go/dockerfile-reference/

# Want to help us make this template better? Share your feedback here: https://forms.gle/ybq9Krt8jtBL3iCk7

################################################################################

# The example below uses the PHP Apache image as the foundation for running the app.
# By specifying the "8.4-apache" tag, it will also use whatever happens to be the
# most recent version of that tag when you build your Dockerfile.
# If reproducibility is important, consider using a specific digest SHA, like
# php@sha256:99cede493dfd88720b610eb8077c8688d3cca50003d76d1d539b0efc8cca72b4.

### ADD SSHD ###
#FROM ubuntu:16.04

#RUN apt-get update && apt-get install -y openssh-server
#RUN mkdir /var/run/sshd

#RUN echo 'root:root' | chpasswd
#RUN sed -i 's/PermitRootLogin prohibit-password/PermitRootLogin yes/' /etc/ssh/sshd_config
#RUN sed 's@session\s*required\s*pam_loginuid.so@session optional pam_loginuid.so@g' -i /etc/pam.d/sshd

#EXPOSE 22

#CMD ["/usr/sbin/sshd", "-D"]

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
#		freetype2 \
#		git \
	&& docker-php-ext-install -j$(nproc) gd \
	&& docker-php-ext-configure gd --with-freetype --with-jpeg
	#&& docker-php-ext-install libicu-dev intl zip git mariadb-client npm
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug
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
# Switch to a non-privileged user (defined in the base image) that the app will run under.
# See https://docs.docker.com/go/dockerfile-user-best-practices/
USER www-data
RUN composer install
USER root
RUN php artisan storage:link && php artisan route:clear
USER www-data
EXPOSE 80