#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

image="$1"

volume="$(docker volume create)"
trap "docker volume rm -f $volume > /dev/null" EXIT

# Give the storage to a user the image does not run as
docker run --rm --user root --entrypoint chown -v "$volume":/var/www/html/storage "$image" -R 1000:1000 storage

# Check that the container stops, and that it says why
if output="$(timeout 60 docker run --rm -v "$volume":/var/www/html/storage "$image" 2>&1)"; then
  echo "The container started with a storage it cannot write to" >&2
  exit 1
fi
echo "$output" | grep "Monica cannot write to /var/www/html/storage" > /dev/null
