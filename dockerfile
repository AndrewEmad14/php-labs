FROM php:8.2-apache
RUN echo "ServerName localhost" >> /etc/apache2/apache2.conf
RUN docker-php-ext-install mysqli
COPY ./src/php.ini /usr/local/etc/php/php.ini