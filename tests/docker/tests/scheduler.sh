#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eo pipefail

dir="$(dirname "$(readlink -f "$BASH_SOURCE")")"

second=$((10#$(date +%S)))
if [[ "$second" -lt 52 ]]; then
  sleep $((52 - second))
elif [[ "$second" -gt 55 ]]; then
  sleep $((112 - second))
fi

image="$1"

container="$(docker run --detach --env CACHE_STORE=array "$image" cron.sh)"
trap 'docker rm --force "$container" > /dev/null 2>&1 || true' EXIT

. "$dir/../retry.sh" 10 "docker top '$container' | grep --fixed-strings --quiet 'artisan schedule:work'"
# docker top "$container" | grep --fixed-strings 'artisan schedule:work'

invocations=0
for attempt in $(seq 1 40); do
  logs="$(docker logs "$container" 2>&1 || true)"
  empty_count="$(printf '%s\n' "$logs" | grep -c 'No scheduled commands are ready to run' || true)"
  due_count="$(printf '%s\n' "$logs" | grep -c 'Running \[' || true)"
  invocations="$empty_count"
  if [[ "$due_count" -gt 0 ]]; then
    invocations=$((invocations + 1))
  fi
  if [[ "$invocations" -ge 2 ]]; then
    break
  fi
  echo >&2 -n .
  sleep 2
done

if [[ "$invocations" -lt 2 ]]; then
  docker logs "$container"
  echo 'schedule:work did not invoke schedule:run in two minutes'
  exit 1
fi

echo " passed"
