#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -Eeo pipefail

# set environment variables with docker secrets in /run/secrets/*
supportedSecrets=( "DB_PASSWORD"
                   "DATABASE_URL"
                   "APP_KEY"
                   "MAIL_PASSWORD"
                   "REDIS_PASSWORD"
                   "AWS_ACCESS_KEY_ID"
                   "AWS_SECRET_ACCESS_KEY"
                   "AWS_KEY"
                   "AWS_SECRET"
                  )

for secret in "${supportedSecrets[@]}"; do
    envFile="${secret}_FILE"
    if [[ -n "${!envFile}" ]] && [[ -f "${!envFile}" ]]; then
        val="$(< "${!envFile}")"
        export "${secret}"="$val"
        echo "${secret} environment variable was set by secret ${envFile}"
    fi
done

if [[ "$1" == apache* || "$1" == php-fpm || "$*" == *octane:frankenphp* ]]; then

    # Ensure storage directories are present and writable. A volume keeps the owner of its files, so one
    # filled by an image that ran as another user is not.
    for directory in storage storage/{logs,app/public,framework/views,framework/cache,framework/sessions}; do
        if ! mkdir -p "$directory" || [[ ! -w "$directory" ]]; then
            {
                echo "Monica cannot write to $(pwd)/${directory}: it runs as user $(id -u), group $(id -g)."
                echo "The files of this volume probably belong to the user of an earlier image."
                echo "With Docker Compose, change their owner, then start Monica again:"
                echo "  docker compose stop app"
                echo "  docker compose run --rm --no-deps --user root --entrypoint chown app -R $(id -u):$(id -g) storage"
                echo "  docker compose up -d"
            } >&2
            exit 1
        fi
    done

    if [[ -z "${APP_KEY:-}" ]]; then
        php artisan key:generate --no-interaction
        key=$(grep APP_KEY .env | cut -c 9-)
        echo "APP_KEY generated: $key — save it for later usage."
    else
        echo "APP_KEY already set."
    fi

    # Run the Monica setup command to initialize the application.
    php artisan monica:setup --force -vvv
fi

exec "$@"
