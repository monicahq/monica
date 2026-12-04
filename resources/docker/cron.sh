#!/bin/sh

# SPDX-FileCopyrightText: 2016-2026 Monica Team and contributors <https://github.com/monicahq/monica/graphs/contributors>
#
# SPDX-License-Identifier: AGPL-3.0-or-later

set -eu

exec busybox crond -f -l 0 -L /proc/1/fd/1
