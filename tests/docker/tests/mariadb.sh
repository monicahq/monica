#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

dir="$(dirname "$(readlink -f "$BASH_SOURCE")")"
image="$1"

dbImage='mariadb:lts'
# ensure the dbImage is ready and available
if ! docker image inspect "$dbImage" &> /dev/null; then
  docker pull "$dbImage" > /dev/null
fi
dbPass="test-$RANDOM-password-$RANDOM-$$"
dbName="test-$RANDOM-db"
dbUsr="test-$RANDOM-db"

# Create an instance of the container-under-test
dbCid="$(docker run -d \
  -e MYSQL_RANDOM_ROOT_PASSWORD=true \
  -e MYSQL_DATABASE="$dbName" \
  -e MYSQL_USER="$dbUsr" \
  -e MYSQL_PASSWORD="$dbPass" \
  "$dbImage")"
trap "docker rm -vf $dbCid > /dev/null" EXIT

cid="$(docker run -d \
  --link "$dbCid":db \
  -e DB_HOST=db \
  -e DB_CONNECTION=mysql \
  -e DB_DATABASE="$dbName" \
  -e DB_USERNAME="$dbUsr" \
  -e DB_PASSWORD="$dbPass" \
  "$image")"
trap "docker rm -vf $cid $dbCid > /dev/null" EXIT

_artisan() {
  docker exec "$cid" php artisan "$@"
}

# returns success when all database migrations are finished
_migrate_done() {
  local status
  status="$(_artisan migrate:status)"
  if grep -q ' Ran' <<<"$status" && ! grep -q ' Pending' <<<"$status"; then
    return 0
  fi
  return 1
}

# check artisan command for specific output; print and error when not found
_artisan_test() {
  local match="$1"; shift
  output="$(_artisan "$@")"
  if ! grep -iq "$match" <<<"$output"; then
    echo "Match: '$match' not found in: $output"
    return 1
  fi
}

# Give some time to install
. "$dir/../retry.sh" 30 '_migrate_done'

# Check if installation is complete
_artisan db:show > /dev/null
. "$dir/../retry.sh" 5 _artisan_test 'No scheduled commands are ready to run.' schedule:run
