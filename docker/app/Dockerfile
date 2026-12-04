FROM php:8.4-cli

ARG WWWUSER=1000
ARG WWWGROUP=1000

RUN apt-get update \
    && apt-get install -y --no-install-recommends git unzip libpq-dev libzip-dev netcat-openbsd \
    && docker-php-ext-install pdo_pgsql pgsql zip bcmath \
    && apt-get clean

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer

RUN groupadd -o -g ${WWWGROUP} app \
    && useradd -o -m -u ${WWWUSER} -g ${WWWGROUP} -s /bin/bash app

COPY docker/app/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

WORKDIR /var/www/html
USER app
EXPOSE 8000
ENTRYPOINT ["entrypoint.sh"]
