#!/bin/bash

# SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

image="$1"

volume="$(docker volume create)"
trap "docker volume rm -f $volume > /dev/null" EXIT

# Leave the storage as a container running as another user does: every directory present, and owned by that user
docker run --rm --user root --entrypoint bash -v "$volume":/var/www/html/storage "$image" \
  -c 'mkdir -p storage/framework/sessions && chown -R 1000:1000 storage'

# Check that the container stops, and that it says why
if output="$(timeout 60 docker run --rm -v "$volume":/var/www/html/storage "$image" 2>&1)"; then
  echo "The container started with a storage it cannot write to" >&2
  exit 1
fi
echo "$output" | grep "Monica cannot write to storage" > /dev/null
