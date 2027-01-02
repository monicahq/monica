#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -e

dir="$(dirname "$(readlink -f "$BASH_SOURCE")")"

_test() {
  local run="$1"
  local image="$2"
  echo -n "  ${run}: "
  if output=$($dir/tests/${run}.sh $image); then
    echo " passed"
  else
    echo " failed!"
    echo "$output"
    return 1
  fi
}

apache+=(
    apache
    mariadb
    storage
    scheduler
)
fpm+=(
    fpm
    mariadb
    storage
    scheduler
)
alpine+=(
    fpm
    mariadb
    storage
    scheduler
)
octane+=(
    octane-frankenphp
    mariadb
    storage
)

failed=0
for variant in apache fpm alpine octane; do
  case "$variant" in
    alpine)
      image="monica:fpm-alpine"
      ;;
    octane)
      image="monica:octane-frankenphp"
      ;;
    *)
      image="monica:$variant"
      ;;
  esac

  echo "$image"
  declare -n tests="$variant"
  for test in "${tests[@]}"; do
    if _test "$test" "$image"; then :; else failed=1; fi
  done
  echo ""
done

exit $failed
