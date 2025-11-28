FROM webdevops/php-apache:7.1

ENV WEB_DOCUMENT_ROOT=/app/public
WORKDIR /app

# Use Composer v1 for legacy Laravel 5.2
COPY --from=composer:1 /usr/bin/composer /usr/bin/composer

COPY composer.lock composer.json ./
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist --no-dev --no-progress --no-scripts --ignore-platform-reqs || true

COPY . .
RUN COMPOSER_ALLOW_SUPERUSER=1 composer install --no-interaction --prefer-dist --no-dev --no-progress --ignore-platform-reqs || true

EXPOSE 80


