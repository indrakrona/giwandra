# Giwandra Capital website + CMS — production image (Laravel 13 + Filament 5).
# Built on the Hostinger VPS from this public repo by the `giwandra-builder` project
# (deploy/hostinger/builder-compose.yml) and run behind Traefik.
FROM serversideup/php:8.3-fpm-nginx
USER root
RUN install-php-extensions intl gd exif
ENV PHP_OPCACHE_ENABLE=1 \
    PHP_MEMORY_LIMIT=256M \
    PHP_UPLOAD_MAX_FILE_SIZE=32M \
    PHP_POST_MAX_SIZE=32M \
    NGINX_CLIENT_MAX_BODY_SIZE=32M \
    AUTORUN_ENABLED=false \
    SSL_MODE=off
WORKDIR /var/www/html
COPY --chown=www-data:www-data composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist --no-interaction
COPY --chown=www-data:www-data . .
RUN mkdir -p database/runtime storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache \
    && rm -f .env public/hot \
    && composer dump-autoload --optimize --no-dev \
    && chown -R www-data:www-data database storage bootstrap/cache public
COPY --chmod=755 docker/entrypoint.d/ /etc/entrypoint.d/
USER www-data
