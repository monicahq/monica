#!/usr/bin/env bash

# SPDX-FileCopyrightText: 2016-2027 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
# SPDX-License-Identifier: AGPL-3.0-or-later

set -euo pipefail

cd "$(dirname "$0")/.."

year=$(sed -nE 's/.*"header": "SPDX-FileCopyrightText: 2016-(20[0-9]{2}) Monica Team.*/\1/p' pint.json)

if [[ -z "$year" ]]; then
    echo "No licence year found in pint.json." >&2
    exit 1
fi

count=0

while IFS= read -r -d '' file; do
    if [[ ! -f "$file" || -L "$file" ]]; then
        continue
    fi

    outdated=$(grep -aE 'SPDX-FileCopyrightText: 2016-20[0-9]{2} Monica Team' "$file" | grep -avF "2016-$year " || true)

    if [[ -z "$outdated" ]]; then
        continue
    fi

    echo "Updating $file"
    YEAR="$year" perl -pi -e 's/(SPDX-FileCopyrightText: 2016-)20\d{2}(?= Monica Team)/$1$ENV{YEAR}/' "$file"
    count=$((count + 1))
done < <(
    git diff --name-only --diff-filter=d -z HEAD
    git ls-files --others --exclude-standard -z
)

echo "Licence year $year: $count file(s) updated."
