FROM php:7.4-fpm

ARG uuid

# NOT important
RUN mkdir -p /var/www/html

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# To fix the problem of permissions
RUN usermod -u $uuid www-data

# Oracle extenstion, "if you don't use it remove it", This will take time for the first time
RUN apt-get update && apt-get install -y libaio1 zip && mkdir /opt/oracle \
    && curl --insecure 'https://download.oracle.com/otn_software/linux/instantclient/19600/instantclient-basic-linux.x64-19.6.0.0.0dbru.zip' --output /opt/oracle/instantclient-basic-linux.zip \
    && curl --insecure 'https://download.oracle.com/otn_software/linux/instantclient/19600/instantclient-sdk-linux.x64-19.6.0.0.0dbru.zip' --output /opt/oracle/instantclient-sdk-linux.zip \
    && unzip '/opt/oracle/instantclient-basic-linux.zip' -d /opt/oracle \
    && unzip '/opt/oracle/instantclient-sdk-linux.zip' -d /opt/oracle \
    && rm /opt/oracle/instantclient-*.zip \
    && mv /opt/oracle/instantclient_* /opt/oracle/instantclient \
    && docker-php-ext-configure oci8 --with-oci8=instantclient,/opt/oracle/instantclient \
    && docker-php-ext-install oci8 \
    && echo /opt/oracle/instantclient/ > /etc/ld.so.conf.d/oracle-insantclient.conf \
    && ldconfig

# Install ldap extenstion & git
RUN apt-get update && apt-get install -y libldap2-dev git ldap-utils

# Install Xdebug
RUN pecl install xdebug \
    && docker-php-ext-enable xdebug

RUN pecl install redis && docker-php-ext-enable redis

# Install some basic php exnentions
RUN docker-php-ext-install pdo pdo_mysql ldap

RUN apt-get install -y libicu-dev \
&& docker-php-ext-configure intl \
&& docker-php-ext-install intl

RUN echo insecure >> ~/.curlrc

# Server should be restarted after this config
# docker-composer restart php
#RUN echo "TLS_REQCERT never" >> /etc/ldap/ldap.conf

RUN chown $uuid /var/www/

USER $uuid
