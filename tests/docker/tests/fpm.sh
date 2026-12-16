#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

dir="$(dirname "$(readlink -f "$BASH_SOURCE")")"
image="$1"

# Build a client image with cgi-fcgi for testing
clientImage='librarytest/monica-fpm-run:fcgi-client'
if ! error="$(docker build -t "$clientImage" - 2>&1 <<-'EOF'
  FROM debian:trixie-slim

  RUN set -x && apt-get update && apt-get install -y --no-install-recommends libfcgi-bin && apt-get dist-clean

  ENTRYPOINT ["cgi-fcgi"]
EOF
)"; then
  echo "$error" >&2
  exit 1
fi

cid="$(docker run -d "$image")"
trap "docker rm -vf $cid > /dev/null" EXIT

fcgi-request() {
  local method="$1"

  local url="$2"
  local requestUri="$3"
  local queryString=
  if [[ "$url" == *\?* ]]; then
    queryString="${url#*\?}"
    url="${url%%\?*}"
  fi

  docker run --rm -i --link "$cid":fpm \
    -e REQUEST_METHOD="$method" \
    -e SCRIPT_NAME="$url" \
    -e SCRIPT_FILENAME=/var/www/html/public/"${url#/}" \
    -e QUERY_STRING="$queryString" \
    -e REQUEST_URI="$requestUri" \
    "$clientImage" \
    -bind -connect fpm:9000
}

# Make sure that PHP-FPM is listening and ready
. "$dir/../retry.sh" 30 'fcgi-request GET /index.php' > /dev/null 2>&1

# Check that we can request /register and that it contains the pattern "Monica" somewhere
fcgi-request GET '/index.php' register | grep -i "Monica" > /dev/null
