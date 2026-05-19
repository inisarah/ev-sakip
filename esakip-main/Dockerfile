FROM php:7.3-fpm
COPY . /code
RUN docker-php-ext-install mysqli && docker-php-ext-enable mysqli
RUN addgroup -g ${GID} --system ci
RUN adduser -G ci --system -D -s /bin/sh -u ${UID} ci

RUN sed -i "s/user = www-data/user = ci/g" /usr/local/etc/php-fpm.d/www.conf
RUN sed -i "s/group = www-data/group = ci/g" /usr/local/etc/php-fpm.d/www.conf