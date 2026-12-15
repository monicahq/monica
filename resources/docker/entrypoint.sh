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

if [[ "$1" == apache* || "$1" == php-fpm ]]; then

    # Ensure storage directories are present
    mkdir -p storage/{logs,app/public,framework/views,framework/cache,framework/sessions}

    if [[ "${DB_CONNECTION:-sqlite}" == "sqlite" ]]; then
        database_path="${DB_DATABASE:-storage/database.sqlite}"
        if [[ ! -f "$database_path" ]]; then
            echo "Creating sqlite database at ${database_path} — make sure it will be saved in a persistent volume."
            touch "$database_path"
        fi
    fi

    if [[ -z "${APP_KEY:-}" ]]; then
        php artisan key:generate --no-interaction
        key=$(grep APP_KEY .env | cut -c 9-)
        echo "APP_KEY generated: $key — save it for later usage."
    else
        echo "APP_KEY already set."
    fi

    # compose waits for the healthcheck of the database before it starts this container. A plain
    # `docker run` does not, so wait here as well rather than fall over on the first query.
    attempt=1
    until out="$(php artisan db:show 2>&1)"; do
        if [[ "${attempt}" -ge 30 ]]; then
            echo "The database did not answer after ${attempt} attempts. Last error:"
            printf '%s\n' "$out"
            exit 1
        fi

        attempt=$((attempt + 1))
        sleep 2
    done

    # Run the Monica setup command to initialize the application.
    php artisan monica:setup --force -vvv

    # compare content of .monica_version file with config/.version file
    VERSION_FILE="storage/.monica_version"
    if [[ -f "$VERSION_FILE" ]]; then
        monica_version=$(< "$VERSION_FILE")
    else
        monica_version=""
    fi

    config_version=$(< config/.version)
    if [[ "$monica_version" != "$config_version" ]]; then
        php artisan db:seed --force -vvv
    fi

    cp -f config/.version "$VERSION_FILE"
fi

exec "$@"
