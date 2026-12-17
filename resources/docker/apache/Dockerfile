# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

FROM php:8.5-apache-trixie AS runtime

# Install required PHP extensions
RUN set -eux; \
    \
    savedAptMark="$(apt-mark showmanual)"; \
    \
    apt-get update; \
    apt-get install -y --no-install-recommends \
        libcurl4-openssl-dev \
        libfreetype6-dev \
        libgmp-dev \
        libicu-dev \
        libjpeg62-turbo-dev \
        liblz4-dev \
        libmemcached-dev \
        libpng-dev \
        libpq-dev \
        libssl-dev \
        libtool \
        libwebp-dev \
        libxml2-dev \
        libzip-dev \
        unzip \
    ; \
    \
    debMultiarch="$(dpkg-architecture --query DEB_BUILD_MULTIARCH)"; \
    if [ ! -e /usr/include/gmp.h ]; then ln -s /usr/include/$debMultiarch/gmp.h /usr/include/gmp.h; fi;\
    docker-php-ext-configure intl; \
    docker-php-ext-configure gd --with-jpeg --with-freetype --with-webp; \
    docker-php-ext-configure gmp; \
    docker-php-ext-install -j$(nproc) \
        bcmath \
        intl \
        gd \
        gmp \
        mysqli \
        pdo_mysql \
        pdo_pgsql \
        soap \
        zip \
    ; \
	curl --proto '=https' -fsSL https://github.com/php/pie/releases/download/1.6.4/pie.phar -o /tmp/pie.phar; \
	echo '16e87b4e3870dc3045690afaf0b6833dab4af23b418cebd121aedb96ffe1946d /tmp/pie.phar' | sha256sum --strict --check -; \
    \
    php /tmp/pie.phar install --no-cache \
        apcu/apcu:5.1.28 \
        php-memcached/php-memcached:3.4.0 \
        phpredis/phpredis:6.3.0 \
        --enable-redis-zstd --enable-redis-lz4 --with-liblz4=/usr \
    ; \
    rm -f /tmp/pie.phar; \
    docker-php-ext-enable \
        apcu \
        memcached \
        redis \
    ; \
    \
# reset apt-mark's "manual" list so that "purge --auto-remove" will remove all build dependencies
    apt-mark auto '.*' > /dev/null; \
    apt-mark manual $savedAptMark; \
    ldd "$(php -r 'echo ini_get("extension_dir");')"/*.so \
		| awk '/=>/ { so = $(NF-1); if (index(so, "/usr/local/") == 1) { next }; gsub("^/(usr/)?", "", so); printf "*%s\n", so }' \
        | sort -u \
        | xargs -r dpkg-query --search \
        | cut -d: -f1 \
        | sort -u \
        | xargs -rt apt-mark manual; \
    \
    apt-get purge -y --auto-remove -o APT::AutoRemove::RecommendsImportant=false; \
    apt-get distclean

# Opcache
ENV PHP_OPCACHE_VALIDATE_TIMESTAMPS="0" \
    PHP_OPCACHE_MAX_ACCELERATED_FILES="20000" \
    PHP_OPCACHE_MEMORY_CONSUMPTION="192" \
    PHP_OPCACHE_MAX_WASTED_PERCENTAGE="10"
# Limits
ENV PHP_MEMORY_LIMIT="512M" \
    PHP_UPLOAD_LIMIT="512M"
RUN set -eux; \
    \
    { \
        echo '[opcache]'; \
        echo 'opcache.enable=1'; \
        echo 'opcache.revalidate_freq=0'; \
        echo 'opcache.validate_timestamps=${PHP_OPCACHE_VALIDATE_TIMESTAMPS}'; \
        echo 'opcache.max_accelerated_files=${PHP_OPCACHE_MAX_ACCELERATED_FILES}'; \
        echo 'opcache.memory_consumption=${PHP_OPCACHE_MEMORY_CONSUMPTION}'; \
        echo 'opcache.max_wasted_percentage=${PHP_OPCACHE_MAX_WASTED_PERCENTAGE}'; \
        echo 'opcache.interned_strings_buffer=16'; \
        echo 'opcache.fast_shutdown=1'; \
    } > "${PHP_INI_DIR}/conf.d/opcache-recommended.ini"; \
    \
    echo 'apc.enable_cli=1' >> "${PHP_INI_DIR}/conf.d/docker-php-ext-apcu.ini"; \
    \
    { \
        echo 'memory_limit=${PHP_MEMORY_LIMIT}'; \
        echo 'upload_max_filesize=${PHP_UPLOAD_LIMIT}'; \
        echo 'post_max_size=${PHP_UPLOAD_LIMIT}'; \
    } > "${PHP_INI_DIR}/conf.d/limits.ini";

RUN set -eux; \
    \
    a2enmod headers rewrite remoteip; \
    { \
        echo RemoteIPHeader X-Real-IP; \
        echo RemoteIPTrustedProxy 10.0.0.0/8; \
        echo RemoteIPTrustedProxy 172.16.0.0/12; \
        echo RemoteIPTrustedProxy 192.168.0.0/16; \
    } > "${APACHE_CONFDIR}/conf-available/remoteip.conf"; \
    a2enconf remoteip

# set apache config LimitRequestBody
ENV APACHE_BODY_LIMIT=1073741824
RUN set -eux; \
    \
    { \
        echo 'LimitRequestBody ${APACHE_BODY_LIMIT}'; \
    } > "${APACHE_CONFDIR}/conf-available/apache-limits.conf"; \
    a2enconf apache-limits; \
    \
    APACHE_DOCUMENT_ROOT=/var/www/html/public; \
    sed -ri -e "s!/var/www/html!${APACHE_DOCUMENT_ROOT}!g" "${APACHE_CONFDIR}"/sites-available/*.conf; \
    sed -ri -e "s!/var/www/!${APACHE_DOCUMENT_ROOT}!g" "${APACHE_CONFDIR}/apache2.conf" "${APACHE_CONFDIR}"/conf-available/*.conf

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY resources/docker/*.sh /usr/local/bin/

WORKDIR /var/www/html

# The application, then the environment it runs on when nothing supplies one.
COPY . .
COPY --chown=www-data:www-data resources/docker/.env.docker .env
RUN set -eux; \
    \
    chown --recursive www-data:www-data storage bootstrap/cache; \
    ln -s $(pwd)/storage/app/public public/storage

RUN set -eux; \
    export COMPOSER_ALLOW_SUPERUSER=1; \
    \
    composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader; \
    composer dump-autoload --no-dev --no-interaction; \
    composer clear-cache

FROM runtime AS assets

COPY --from=oven/bun:1.4.5-debian /usr/local/bin/bun /usr/local/bin/bun
RUN set -eux; \
    \
    bun install --ignore-scripts --frozen-lockfile --silent; \
    bun run build

FROM runtime AS final

COPY --from=assets /var/www/html/public/build /var/www/html/public/build

USER www-data
RUN php artisan view:cache -vvv

ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
