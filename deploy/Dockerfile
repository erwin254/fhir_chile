FROM php:8.5-apache-bookworm

RUN apt-get update \
 && apt-get install -y --no-install-recommends git unzip libzip-dev curl \
 && docker-php-ext-install pdo_mysql zip \
 && a2enmod rewrite headers remoteip \
 && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer

WORKDIR /var/www/html

COPY . /var/www/html

RUN printf 'APP_ENV=local\nAPP_KEY=base64:%s\n' "$(php -r 'echo base64_encode(random_bytes(32));')" > .env \
 && composer install --no-dev --no-interaction --prefer-dist --optimize-autoloader \
 && rm -f .env \
 && mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
 && chmod -R a+rX /var/www/html \
 && chown -R www-data:www-data storage bootstrap/cache \
 && chmod -R ug+rwx storage bootstrap/cache

COPY deploy/apache.conf /etc/apache2/sites-available/000-default.conf
COPY deploy/php.ini /usr/local/etc/php/conf.d/zz-fhirchile.ini
