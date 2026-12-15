#!/bin/bash

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

sudo apache2ctl restart

ROOT=$(cd -P -- "$(dirname -- "$0")/.." && /bin/pwd -P)
nohup meilisearch --master-key=devcontainer-master-key --db-path="$ROOT/storage/meilisearch" --no-analytics > "$ROOT/storage/logs/meilisearch.log" 2>&1 &
