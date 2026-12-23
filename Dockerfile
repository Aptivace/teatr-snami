FROM composer:2 AS composer
FROM php:8.4-fpm-alpine
WORKDIR /var/www/html
RUN docker-php-ext-install pdo_mysql \
    && printf 'upload_max_filesize=10M\npost_max_size=64M\n' > "$PHP_INI_DIR/conf.d/uploads.ini"
COPY --from=composer /usr/bin/composer /usr/local/bin/composer
COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction --no-progress
COPY . .
RUN mkdir -p bootstrap/cache \
    && mkdir -p storage/app/public storage/framework/views storage/framework/sessions storage/framework/cache/data storage/logs \
    && composer dump-autoload --no-dev --optimize --no-interaction \
    && chmod -R a+rX app bootstrap config database lang public resources routes artisan \
    && chown -R www-data:www-data storage bootstrap/cache
USER www-data
CMD ["php-fpm"]
