FROM php:8.3-cli-bookworm

RUN apt-get update \\
    && apt-get install -y --no-install-recommends libicu-dev libonig-dev unzip \\
    && docker-php-ext-install intl mbstring mysqli pdo_mysql \\
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:2 /usr/bin/composer /usr/bin/composer
WORKDIR /var/www/html

COPY composer.json composer.lock ./
RUN composer install --no-dev --prefer-dist --no-interaction --no-progress --classmap-authoritative

COPY . .
RUN mkdir -p writable/cache writable/logs writable/session writable/uploads \
    && chown -R www-data:www-data writable \
    && chmod -R ug+rwX writable

ENV CI_ENVIRONMENT=production
EXPOSE 3000
USER www-data
CMD ["sh", "-c", "exec php -S 0.0.0.0:${PORT:-3000} -t public public/index.php"]
