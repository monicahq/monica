FROM php:8.5-fpm-alpine

# opencontainers annotations https://github.com/opencontainers/image-spec/blob/master/annotations.md
LABEL org.opencontainers.image.authors="Alexis Saettler <alexis@saettler.org>" \
      org.opencontainers.image.title="MonicaHQ, the Personal Relationship Manager" \
      org.opencontainers.image.description="This is MonicaHQ, your personal memory! MonicaHQ is like a CRM but for the friends, family, and acquaintances around you." \
      org.opencontainers.image.url="https://monicahq.com" \
      org.opencontainers.image.source="https://github.com/monicahq/docker" \
      org.opencontainers.image.vendor="Monica"

# entrypoint.sh dependencies
RUN set -ex; \
    \
    apk add --no-cache \
        bash \
        coreutils \
        libatomic \
        libgcc \
        libstdc++ \
        shadow \
    ; \
    rm -rf /etc/apk/cache/*

COPY --from=composer:2 /usr/bin/composer /usr/local/bin/composer
COPY --from=node:26-alpine /usr/local/bin/node /usr/local/bin/node
COPY --from=oven/bun:1.4.5-alpine /usr/local/bin/bun /usr/local/bin/bun
RUN ln -s bun /usr/local/bin/bunx

# Install required PHP extensions
RUN set -ex; \
    \
    apk add --no-cache --virtual .build-deps \
        $PHPIZE_DEPS \
        autoconf \
        freetype-dev \
        gmp-dev \
        icu-dev \
        libjpeg-turbo-dev \
        libpng-dev \
        libpq-dev \
        libmemcached-dev \
        libwebp-dev \
        libxml2-dev \
        libzip-dev \
        lz4-dev \
        postgresql-dev \
    ; \
    \
    docker-php-ext-configure intl; \
    docker-php-ext-configure gd --with-jpeg --with-freetype --with-webp; \
    docker-php-ext-configure gmp; \
    docker-php-ext-install -j "$(nproc)" \
        bcmath \
        gd \
        gmp \
        intl \
        mysqli \
        pdo_mysql \
        pdo_pgsql \
        soap \
        zip \
    ; \
# pecl will claim success even if one install fails, so we need to perform each install separately
    pecl install APCu; \
    pecl install memcached; \
    pecl install --configureoptions 'enable-redis-zstd="yes" enable-redis-lz4="yes"' \
        redis; \
    \
    docker-php-ext-enable \
        apcu \
        memcached \
        redis \
    ; \
    rm -r /tmp/pear; \
    \
    runDeps="$( \
        scanelf --needed --nobanner --format '%n#p' --recursive /usr/local/lib/php/extensions \
            | tr ',' '\n' \
            | sort -u \
            | awk 'system("[ -e /usr/local/lib/" $1 " ]") == 0 { next } { print "so:" $1 }' \
    )"; \
    apk add --no-network --virtual .monica-phpext-rundeps $runDeps; \
    apk del --no-network .build-deps; \
    rm -rf /etc/apk/cache/*

# Set crontab for schedules
RUN set -ex; \
    \
    mkdir -p /var/spool/cron/crontabs; \
    rm -f /var/spool/cron/crontabs/root; \
    echo '* * * * * php /var/www/html/artisan schedule:run -v' > /var/spool/cron/crontabs/www-data

# Opcache
ENV PHP_OPCACHE_VALIDATE_TIMESTAMPS="0" \
    PHP_OPCACHE_MAX_ACCELERATED_FILES="20000" \
    PHP_OPCACHE_MEMORY_CONSUMPTION="192" \
    PHP_OPCACHE_MAX_WASTED_PERCENTAGE="10"
# Limits
ENV PHP_MEMORY_LIMIT="512M" \
    PHP_UPLOAD_LIMIT="512M"
RUN set -ex; \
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
    } > ${PHP_INI_DIR}/conf.d/opcache-recommended.ini; \
    \
    echo 'apc.enable_cli=1' >> ${PHP_INI_DIR}/conf.d/docker-php-ext-apcu.ini; \
    \
    { \
        echo 'memory_limit=${PHP_MEMORY_LIMIT}'; \
        echo 'upload_max_filesize=${PHP_UPLOAD_LIMIT}'; \
        echo 'post_max_size=${PHP_UPLOAD_LIMIT}'; \
    } > ${PHP_INI_DIR}/conf.d/limits.ini;

# Development mounts the checkout over the application, so the container writes vendor,
# node_modules, storage and .env into it. Matching the identifiers of the user outside leaves
# those files theirs. A group already carrying the identifier is left as it is, since all the
# user needs is to belong to it.
ARG UID=1000
ARG GID=1000
RUN set -ex; \
    \
    groupadd --gid "${GID}" monica || true; \
    useradd --uid "${UID}" --gid "${GID}" --create-home monica; \
    mkdir --parents /var/www/html; \
    chown monica:monica /var/www/html;
ENV HOME=/home/monica

COPY resources/docker/*.sh \
    /usr/local/bin/

WORKDIR /var/www/html
USER monica

# Each manifest and its lock file on their own first, so editing the application does not
# reinstall its dependencies on the next build. The autoloader is left for below, because the
# scripts that generate it read the application. The image carries what the application needs to
# serve and nothing else, so the test suite and the tooling are not in it: docker-entrypoint.sh
# adds them where a development checkout asks for them.
COPY --chown=monica:monica composer.json composer.lock ./
RUN composer install --no-dev --no-interaction --no-progress --no-scripts --no-autoloader

COPY --chown=monica:monica package.json bun.lock ./
RUN bun install --ignore-scripts --frozen-lockfile --silent

# The application, then the environment it runs on when nothing supplies one.
COPY --chown=monica:monica . .
RUN cp resources/docker/.env.docker .env

RUN set -ex; \
    \
    composer dump-autoload --no-dev --no-interaction; \
    bun run build

ENTRYPOINT ["entrypoint.sh"]
CMD ["php-fpm"]
