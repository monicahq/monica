#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

dir="$(dirname "$(readlink -f "$BASH_SOURCE")")"
image="$1"

cid="$(docker run -d "$image")"
trap "docker rm -vf $cid > /dev/null" EXIT

_request() {
  docker exec "$cid" curl -sS "$@"
}

# print and error when a page does not answer with the expected status and redirection
_status_test() {
  local path="$1"
  local expected="$2"
  local actual
  actual="$(_request --output /dev/null --write-out '%{http_code} %{redirect_url}' "http://localhost$path")"
  if [[ "$actual" != "$expected" ]]; then
    echo "$path answered '$actual' instead of '$expected'"
    return 1
  fi
}

# Make sure that FrankenPHP is listening and ready
. "$dir/../retry.sh" 30 '_request --fail --output /dev/null http://localhost/up'

# Check that the sign in page contains the pattern "Monica" somewhere
_request --fail http://localhost/login | grep -i "Monica" > /dev/null

# Check that Octane keeps the application loaded
docker exec "$cid" php artisan octane:status --server=frankenphp | grep -i "server is running" > /dev/null

# Check the rules that the Caddyfile takes over from public/.htaccess
_status_test /login/ '301 http://localhost/login'
_status_test /.htaccess '403 '
